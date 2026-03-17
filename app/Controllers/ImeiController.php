<?php
/**
 * IMEI Controller
 * Manages IMEI tracking for mobile devices
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class ImeiController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $status = Helper::sanitize($_GET['status'] ?? '');
        $productId = (int) ($_GET['product_id'] ?? 0);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $where = 'i.company_id = ?';
        $params = [$companyId];

        if ($status) {
            $where .= ' AND i.status = ?';
            $params[] = $status;
        }
        if ($productId) {
            $where .= ' AND i.product_id = ?';
            $params[] = $productId;
        }

        $total = $db->fetch("SELECT COUNT(*) as cnt FROM imei_stock i WHERE $where", $params);
        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $imeiList = $db->fetchAll(
            "SELECT i.*, p.name as product_name, p.sku
             FROM imei_stock i
             LEFT JOIN products p ON i.product_id = p.id
             WHERE $where
             ORDER BY i.id DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $pagination['offset']])
        );

        $products = $db->fetchAll(
            "SELECT id, name FROM products WHERE company_id = ? AND has_imei = 1 ORDER BY name ASC",
            [$companyId]
        );

        View::render('imei.index', [
            'pageTitle'  => 'IMEI Management',
            'imeiList'   => $imeiList,
            'products'   => $products,
            'pagination' => $pagination,
            'status'     => $status,
            'productId'  => $productId,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/imei', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $productId = (int) ($_POST['product_id'] ?? 0);
            $purchaseId = (int) ($_POST['purchase_id'] ?? 0) ?: null;
            $imeiNumbers = $_POST['imei_numbers'] ?? '';

            if (empty($imeiNumbers) || empty($productId)) {
                Helper::redirect('/imei', 'Product and IMEI numbers are required.', 'error');
            }

            // Support both textarea (newline-separated) and comma-separated
            $imeis = preg_split('/[\n,]+/', $imeiNumbers);
            $added = 0;

            foreach ($imeis as $imei) {
                $imei = trim($imei);
                if (empty($imei)) continue;

                // Check for duplicate
                $existing = $db->fetch(
                    "SELECT id FROM imei_stock WHERE imei_number = ? AND company_id = ?",
                    [$imei, $companyId]
                );

                if ($existing) continue;

                $db->insert('imei_stock', [
                    'imei_number'    => $imei,
                    'product_id'     => $productId,
                    'purchase_id'    => $purchaseId,
                    'status'         => 'in_stock',
                    'warranty_start' => Helper::sanitize($_POST['warranty_start'] ?? date('Y-m-d')),
                    'warranty_end'   => Helper::sanitize($_POST['warranty_end'] ?? ''),
                    'company_id'     => $companyId,
                    'created_by'     => Auth::id(),
                ]);

                $added++;
            }

            $db->commit();
            Helper::redirect('/imei', "$added IMEI number(s) added successfully.");
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/imei', 'Error adding IMEI numbers: ' . $e->getMessage(), 'error');
        }
    }

    public function warranty(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $imei = $db->fetch(
            "SELECT i.*, p.name as product_name, p.sku, p.brand_id,
                    b.name as brand_name
             FROM imei_stock i
             LEFT JOIN products p ON i.product_id = p.id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE i.id = ? AND i.company_id = ?",
            [$id, $companyId]
        );

        if (!$imei) {
            Helper::redirect('/imei', 'IMEI record not found.', 'error');
        }

        // Get sale info if sold
        $saleInfo = null;
        if ($imei['sale_id']) {
            $saleInfo = $db->fetch(
                "SELECT s.*, c.name as customer_name, c.phone as customer_phone
                 FROM sales s
                 LEFT JOIN customers c ON s.customer_id = c.id
                 WHERE s.id = ?",
                [$imei['sale_id']]
            );
        }

        $warrantyActive = false;
        if (!empty($imei['warranty_end'])) {
            $warrantyActive = strtotime($imei['warranty_end']) >= time();
        }

        View::render('imei.warranty', [
            'pageTitle'      => 'Warranty Details - ' . $imei['imei_number'],
            'imei'           => $imei,
            'saleInfo'       => $saleInfo,
            'warrantyActive' => $warrantyActive,
        ]);
    }
}
