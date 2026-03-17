<?php
/**
 * Inventory Controller
 * Manages stock summary, IMEI tracking, adjustments, and transfers
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class InventoryController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $categoryId = (int) ($_GET['category_id'] ?? 0);
        $brandId = (int) ($_GET['brand_id'] ?? 0);
        $stockFilter = Helper::sanitize($_GET['stock'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $where = 'p.company_id = ?';
        $params = [$companyId];

        if ($categoryId) {
            $where .= ' AND p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($brandId) {
            $where .= ' AND p.brand_id = ?';
            $params[] = $brandId;
        }
        if ($stockFilter === 'low') {
            $where .= ' AND p.stock_quantity <= p.reorder_level';
        } elseif ($stockFilter === 'out') {
            $where .= ' AND p.stock_quantity = 0';
        }

        $total = $db->fetch("SELECT COUNT(*) as cnt FROM products p WHERE $where", $params);
        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $products = $db->fetchAll(
            "SELECT p.*, c.name as category_name, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE $where
             ORDER BY p.name ASC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $pagination['offset']])
        );

        $categories = $db->fetchAll("SELECT id, name FROM categories WHERE company_id = ? ORDER BY name", [$companyId]);
        $brands = $db->fetchAll("SELECT id, name FROM brands WHERE company_id = ? ORDER BY name", [$companyId]);

        View::render('inventory.index', [
            'pageTitle'   => 'Stock Summary',
            'products'    => $products,
            'categories'  => $categories,
            'brands'      => $brands,
            'pagination'  => $pagination,
            'filters'     => ['category_id' => $categoryId, 'brand_id' => $brandId, 'stock' => $stockFilter],
        ]);
    }

    public function imeiStock(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $status = Helper::sanitize($_GET['status'] ?? 'in_stock');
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

        View::render('inventory.imei', [
            'pageTitle'  => 'IMEI Stock',
            'imeiList'   => $imeiList,
            'pagination' => $pagination,
            'status'     => $status,
            'productId'  => $productId,
        ]);
    }

    public function variantStock(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $variants = $db->fetchAll(
            "SELECT pv.*, p.name as product_name, p.sku as product_sku
             FROM product_variants pv
             JOIN products p ON pv.product_id = p.id
             WHERE p.company_id = ? AND p.has_variants = 1
             ORDER BY p.name ASC, pv.variant_name ASC",
            [$companyId]
        );

        View::render('inventory.variants', [
            'pageTitle' => 'Variant-wise Stock',
            'variants'  => $variants,
        ]);
    }

    public function adjustment(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $products = $db->fetchAll(
            "SELECT id, name, sku, stock_quantity FROM products WHERE company_id = ? AND is_active = 1 ORDER BY name ASC",
            [$companyId]
        );

        View::render('inventory.adjustment', [
            'pageTitle' => 'Stock Adjustment',
            'products'  => $products,
        ]);
    }

    public function storeAdjustment(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/inventory', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $productId = (int) ($_POST['product_id'] ?? 0);
            $adjustmentType = Helper::sanitize($_POST['adjustment_type'] ?? 'add');
            $quantity = (int) ($_POST['quantity'] ?? 0);
            $reason = Helper::sanitize($_POST['reason'] ?? '');

            if ($quantity <= 0) {
                Helper::redirect('/inventory/adjustment', 'Quantity must be greater than zero.', 'error');
            }

            $db->insert('stock_adjustments', [
                'product_id'      => $productId,
                'adjustment_type' => $adjustmentType,
                'quantity'         => $quantity,
                'reason'           => $reason,
                'adjusted_by'      => Auth::id(),
                'adjustment_date'  => date('Y-m-d H:i:s'),
                'company_id'       => $companyId,
            ]);

            $operator = $adjustmentType === 'add' ? '+' : '-';
            $db->query(
                "UPDATE products SET stock_quantity = stock_quantity $operator ? WHERE id = ? AND company_id = ?",
                [$quantity, $productId, $companyId]
            );

            $db->commit();
            Helper::redirect('/inventory', 'Stock adjustment applied successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/inventory/adjustment', 'Error processing adjustment: ' . $e->getMessage(), 'error');
        }
    }

    public function transfer(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $products = $db->fetchAll(
            "SELECT id, name, sku, stock_quantity FROM products WHERE company_id = ? AND is_active = 1 ORDER BY name ASC",
            [$companyId]
        );

        $branches = $db->fetchAll(
            "SELECT id, name FROM branches WHERE company_id = ? ORDER BY name ASC",
            [$companyId]
        );

        View::render('inventory.transfer', [
            'pageTitle' => 'Stock Transfer',
            'products'  => $products,
            'branches'  => $branches,
        ]);
    }

    public function storeTransfer(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/inventory', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $productId = (int) ($_POST['product_id'] ?? 0);
            $fromBranch = (int) ($_POST['from_branch_id'] ?? 0);
            $toBranch = (int) ($_POST['to_branch_id'] ?? 0);
            $quantity = (int) ($_POST['quantity'] ?? 0);
            $notes = Helper::sanitize($_POST['notes'] ?? '');

            if ($quantity <= 0) {
                Helper::redirect('/inventory/transfer', 'Quantity must be greater than zero.', 'error');
            }

            $db->insert('stock_transfers', [
                'product_id'     => $productId,
                'from_branch_id' => $fromBranch,
                'to_branch_id'   => $toBranch,
                'quantity'       => $quantity,
                'notes'          => $notes,
                'transferred_by' => Auth::id(),
                'transfer_date'  => date('Y-m-d H:i:s'),
                'company_id'     => $companyId,
            ]);

            $db->commit();
            Helper::redirect('/inventory', 'Stock transfer recorded successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/inventory/transfer', 'Error processing transfer: ' . $e->getMessage(), 'error');
        }
    }
}
