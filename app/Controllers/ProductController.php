<?php
/**
 * Product Controller
 * Manages product catalog including variants
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;

class ProductController
{
    private Product $product;
    private ProductVariant $variant;

    public function __construct()
    {
        $this->product = new Product();
        $this->variant = new ProductVariant();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $search = Helper::sanitize($_GET['q'] ?? '');
        $type = Helper::sanitize($_GET['type'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $where = 'p.company_id = ?';
        $params = [$companyId];

        if ($search) {
            $where .= ' AND (p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($type) {
            $where .= ' AND p.product_type = ?';
            $params[] = $type;
        }

        $total = $db->fetch(
            "SELECT COUNT(*) as cnt FROM products p WHERE $where",
            $params
        );

        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $products = $db->fetchAll(
            "SELECT p.*, c.name as category_name, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE $where
             ORDER BY p.id DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $pagination['offset']])
        );

        View::render('products.index', [
            'pageTitle'  => 'Products',
            'products'   => $products,
            'pagination' => $pagination,
            'search'     => $search,
            'type'       => $type,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        $category = new Category();
        $brand = new Brand();

        View::render('products.create', [
            'pageTitle'   => 'Add Product',
            'categories'  => $category->all('name ASC'),
            'brands'      => $brand->all('name ASC'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/products', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            $data = [
                'name'           => Helper::sanitize($_POST['name'] ?? ''),
                'sku'            => Helper::sanitize($_POST['sku'] ?? ''),
                'barcode'        => Helper::sanitize($_POST['barcode'] ?? ''),
                'category_id'    => (int) ($_POST['category_id'] ?? 0),
                'brand_id'       => (int) ($_POST['brand_id'] ?? 0),
                'product_type'   => Helper::sanitize($_POST['product_type'] ?? 'general'),
                'purchase_price' => (float) ($_POST['purchase_price'] ?? 0),
                'selling_price'  => (float) ($_POST['selling_price'] ?? 0),
                'wholesale_price'=> (float) ($_POST['wholesale_price'] ?? 0),
                'stock_quantity' => (int) ($_POST['stock_quantity'] ?? 0),
                'reorder_level'  => (int) ($_POST['reorder_level'] ?? 5),
                'unit'           => Helper::sanitize($_POST['unit'] ?? 'pcs'),
                'has_variants'   => isset($_POST['has_variants']) ? 1 : 0,
                'has_imei'       => isset($_POST['has_imei']) ? 1 : 0,
                'is_active'      => 1,
                'company_id'     => Auth::companyId(),
            ];

            if (empty($data['barcode'])) {
                $data['barcode'] = Helper::generateBarcode();
            }

            $productId = $this->product->create($data);

            if (!empty($_POST['has_variants']) && !empty($_POST['variants'])) {
                foreach ($_POST['variants'] as $v) {
                    $this->variant->create([
                        'product_id'     => $productId,
                        'variant_name'   => Helper::sanitize($v['name'] ?? ''),
                        'variant_value'  => Helper::sanitize($v['value'] ?? ''),
                        'sku'            => Helper::sanitize($v['sku'] ?? ''),
                        'purchase_price' => (float) ($v['purchase_price'] ?? 0),
                        'selling_price'  => (float) ($v['selling_price'] ?? 0),
                        'stock_quantity' => (int) ($v['stock_quantity'] ?? 0),
                    ]);
                }
            }

            $db->commit();
            Helper::redirect('/products', 'Product created successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/products/create', 'Error creating product: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $product = $this->product->find($id);
        if (!$product) {
            Helper::redirect('/products', 'Product not found.', 'error');
        }

        $category = new Category();
        $brand = new Brand();

        View::render('products.edit', [
            'pageTitle'   => 'Edit Product',
            'product'     => $product,
            'variants'    => $this->variant->getByProduct($id),
            'categories'  => $category->all('name ASC'),
            'brands'      => $brand->all('name ASC'),
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/products', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            $data = [
                'name'           => Helper::sanitize($_POST['name'] ?? ''),
                'sku'            => Helper::sanitize($_POST['sku'] ?? ''),
                'barcode'        => Helper::sanitize($_POST['barcode'] ?? ''),
                'category_id'    => (int) ($_POST['category_id'] ?? 0),
                'brand_id'       => (int) ($_POST['brand_id'] ?? 0),
                'product_type'   => Helper::sanitize($_POST['product_type'] ?? 'general'),
                'purchase_price' => (float) ($_POST['purchase_price'] ?? 0),
                'selling_price'  => (float) ($_POST['selling_price'] ?? 0),
                'wholesale_price'=> (float) ($_POST['wholesale_price'] ?? 0),
                'reorder_level'  => (int) ($_POST['reorder_level'] ?? 5),
                'unit'           => Helper::sanitize($_POST['unit'] ?? 'pcs'),
                'has_variants'   => isset($_POST['has_variants']) ? 1 : 0,
                'has_imei'       => isset($_POST['has_imei']) ? 1 : 0,
            ];

            $this->product->update($id, $data);

            if (!empty($_POST['has_variants']) && !empty($_POST['variants'])) {
                $db->delete('product_variants', 'product_id = ?', [$id]);
                foreach ($_POST['variants'] as $v) {
                    $this->variant->create([
                        'product_id'     => $id,
                        'variant_name'   => Helper::sanitize($v['name'] ?? ''),
                        'variant_value'  => Helper::sanitize($v['value'] ?? ''),
                        'sku'            => Helper::sanitize($v['sku'] ?? ''),
                        'purchase_price' => (float) ($v['purchase_price'] ?? 0),
                        'selling_price'  => (float) ($v['selling_price'] ?? 0),
                        'stock_quantity' => (int) ($v['stock_quantity'] ?? 0),
                    ]);
                }
            }

            $db->commit();
            Helper::redirect('/products', 'Product updated successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect("/products/$id/edit", 'Error updating product: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/products', 'Invalid request.', 'error');
        }

        try {
            $this->product->delete($id);
            Helper::redirect('/products', 'Product deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/products', 'Error deleting product: ' . $e->getMessage(), 'error');
        }
    }
}
