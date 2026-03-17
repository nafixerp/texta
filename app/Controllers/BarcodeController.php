<?php
/**
 * Barcode Controller
 * Generates barcodes, prints labels, and handles barcode scanning
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\Product;

class BarcodeController
{
    private Product $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    public function generate(int $productId): void
    {
        Auth::requireLogin();

        $product = $this->product->find($productId);
        if (!$product) {
            Helper::redirect('/products', 'Product not found.', 'error');
        }

        if (empty($product['barcode'])) {
            $barcode = Helper::generateBarcode();
            $this->product->update($productId, ['barcode' => $barcode]);
            $product['barcode'] = $barcode;
        }

        View::render('barcodes.generate', [
            'pageTitle' => 'Barcode - ' . $product['name'],
            'product'   => $product,
        ]);
    }

    public function printLabels(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $productIds = $_GET['products'] ?? [];
        $quantity = max(1, (int) ($_GET['qty'] ?? 1));

        if (empty($productIds)) {
            $products = $db->fetchAll(
                "SELECT id, name, sku, barcode, selling_price FROM products WHERE company_id = ? AND barcode IS NOT NULL AND barcode != '' ORDER BY name ASC",
                [$companyId]
            );
        } else {
            if (!is_array($productIds)) {
                $productIds = [$productIds];
            }
            $placeholders = implode(',', array_fill(0, count($productIds), '?'));
            $products = $db->fetchAll(
                "SELECT id, name, sku, barcode, selling_price FROM products WHERE company_id = ? AND id IN ($placeholders)",
                array_merge([$companyId], $productIds)
            );
        }

        $company = $db->fetch("SELECT * FROM companies WHERE id = ?", [$companyId]);

        View::render('barcodes.print', [
            'pageTitle' => 'Print Barcode Labels',
            'products'  => $products,
            'quantity'  => $quantity,
            'company'   => $company,
        ]);
    }

    public function scan(): void
    {
        Auth::requireLogin();

        $barcode = Helper::sanitize($_POST['barcode'] ?? $_GET['barcode'] ?? '');

        if (empty($barcode)) {
            Helper::jsonResponse(['success' => false, 'message' => 'Barcode is required.'], 400);
        }

        $product = $this->product->getByBarcode($barcode);

        if (!$product) {
            // Try searching in IMEI stock
            $db = Database::getInstance();
            $imei = $db->fetch(
                "SELECT i.*, p.name as product_name, p.sku, p.selling_price, p.stock_quantity
                 FROM imei_stock i
                 JOIN products p ON i.product_id = p.id
                 WHERE i.imei_number = ? AND i.company_id = ? AND i.status = 'in_stock'",
                [$barcode, Auth::companyId()]
            );

            if ($imei) {
                Helper::jsonResponse([
                    'success' => true,
                    'type'    => 'imei',
                    'product' => [
                        'id'             => $imei['product_id'],
                        'name'           => $imei['product_name'],
                        'sku'            => $imei['sku'],
                        'selling_price'  => (float) $imei['selling_price'],
                        'stock_quantity' => (int) $imei['stock_quantity'],
                        'imei_number'    => $imei['imei_number'],
                    ],
                ]);
            }

            Helper::jsonResponse(['success' => false, 'message' => 'Product not found.'], 404);
        }

        Helper::jsonResponse([
            'success' => true,
            'type'    => 'product',
            'product' => [
                'id'             => $product['id'],
                'name'           => $product['name'],
                'sku'            => $product['sku'],
                'barcode'        => $product['barcode'],
                'selling_price'  => (float) $product['selling_price'],
                'wholesale_price'=> (float) ($product['wholesale_price'] ?? 0),
                'stock_quantity' => (int) $product['stock_quantity'],
                'has_imei'       => (bool) ($product['has_imei'] ?? false),
            ],
        ]);
    }
}
