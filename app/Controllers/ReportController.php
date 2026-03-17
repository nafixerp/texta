<?php
/**
 * Report Controller
 * Generates various business reports
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class ReportController
{
    public function sales(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $fromDate = Helper::sanitize($_GET['from'] ?? date('Y-m-01'));
        $toDate = Helper::sanitize($_GET['to'] ?? date('Y-m-d'));

        $sales = $db->fetchAll(
            "SELECT s.*, c.name as customer_name, u.name as created_by_name
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             WHERE s.company_id = ? AND DATE(s.sale_date) BETWEEN ? AND ?
             ORDER BY s.sale_date DESC",
            [$companyId, $fromDate, $toDate]
        );

        $summary = $db->fetch(
            "SELECT COUNT(*) as total_count,
                    COALESCE(SUM(total_amount), 0) as total_amount,
                    COALESCE(SUM(paid_amount), 0) as total_paid,
                    COALESCE(SUM(discount_amount), 0) as total_discount
             FROM sales
             WHERE company_id = ? AND DATE(sale_date) BETWEEN ? AND ?",
            [$companyId, $fromDate, $toDate]
        );

        View::render('reports.sales', [
            'pageTitle' => 'Sales Report',
            'sales'     => $sales,
            'summary'   => $summary,
            'fromDate'  => $fromDate,
            'toDate'    => $toDate,
        ]);
    }

    public function purchase(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $fromDate = Helper::sanitize($_GET['from'] ?? date('Y-m-01'));
        $toDate = Helper::sanitize($_GET['to'] ?? date('Y-m-d'));

        $purchases = $db->fetchAll(
            "SELECT p.*, s.name as supplier_name
             FROM purchases p
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.company_id = ? AND DATE(p.purchase_date) BETWEEN ? AND ?
             ORDER BY p.purchase_date DESC",
            [$companyId, $fromDate, $toDate]
        );

        $summary = $db->fetch(
            "SELECT COUNT(*) as total_count,
                    COALESCE(SUM(total_amount), 0) as total_amount,
                    COALESCE(SUM(paid_amount), 0) as total_paid
             FROM purchases
             WHERE company_id = ? AND DATE(purchase_date) BETWEEN ? AND ?",
            [$companyId, $fromDate, $toDate]
        );

        View::render('reports.purchase', [
            'pageTitle'  => 'Purchase Report',
            'purchases'  => $purchases,
            'summary'    => $summary,
            'fromDate'   => $fromDate,
            'toDate'     => $toDate,
        ]);
    }

    public function stock(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $products = $db->fetchAll(
            "SELECT p.*, c.name as category_name, b.name as brand_name,
                    (p.stock_quantity * p.purchase_price) as stock_value
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN brands b ON p.brand_id = b.id
             WHERE p.company_id = ?
             ORDER BY p.name ASC",
            [$companyId]
        );

        $summary = $db->fetch(
            "SELECT COUNT(*) as total_products,
                    COALESCE(SUM(stock_quantity), 0) as total_quantity,
                    COALESCE(SUM(stock_quantity * purchase_price), 0) as total_value,
                    COUNT(CASE WHEN stock_quantity <= reorder_level THEN 1 END) as low_stock_count,
                    COUNT(CASE WHEN stock_quantity = 0 THEN 1 END) as out_of_stock_count
             FROM products WHERE company_id = ?",
            [$companyId]
        );

        View::render('reports.stock', [
            'pageTitle' => 'Stock Report',
            'products'  => $products,
            'summary'   => $summary,
        ]);
    }

    public function profit(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $fromDate = Helper::sanitize($_GET['from'] ?? date('Y-m-01'));
        $toDate = Helper::sanitize($_GET['to'] ?? date('Y-m-d'));

        $profitData = $db->fetchAll(
            "SELECT si.product_id, p.name as product_name, p.sku,
                    SUM(si.quantity) as total_qty,
                    SUM(si.total_price) as total_revenue,
                    SUM(si.quantity * p.purchase_price) as total_cost,
                    SUM(si.total_price) - SUM(si.quantity * p.purchase_price) as profit
             FROM sale_items si
             JOIN sales s ON si.sale_id = s.id
             JOIN products p ON si.product_id = p.id
             WHERE s.company_id = ? AND DATE(s.sale_date) BETWEEN ? AND ?
             GROUP BY si.product_id, p.name, p.sku
             ORDER BY profit DESC",
            [$companyId, $fromDate, $toDate]
        );

        $totals = $db->fetch(
            "SELECT COALESCE(SUM(si.total_price), 0) as total_revenue,
                    COALESCE(SUM(si.quantity * p.purchase_price), 0) as total_cost
             FROM sale_items si
             JOIN sales s ON si.sale_id = s.id
             JOIN products p ON si.product_id = p.id
             WHERE s.company_id = ? AND DATE(s.sale_date) BETWEEN ? AND ?",
            [$companyId, $fromDate, $toDate]
        );

        View::render('reports.profit', [
            'pageTitle'    => 'Profit Report',
            'profitData'   => $profitData,
            'totalRevenue' => (float) $totals['total_revenue'],
            'totalCost'    => (float) $totals['total_cost'],
            'netProfit'    => (float) $totals['total_revenue'] - (float) $totals['total_cost'],
            'fromDate'     => $fromDate,
            'toDate'       => $toDate,
        ]);
    }

    public function imei(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $status = Helper::sanitize($_GET['status'] ?? '');
        $search = Helper::sanitize($_GET['q'] ?? '');

        $where = 'i.company_id = ?';
        $params = [$companyId];

        if ($status) {
            $where .= ' AND i.status = ?';
            $params[] = $status;
        }
        if ($search) {
            $where .= ' AND (i.imei_number LIKE ? OR p.name LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $imeiRecords = $db->fetchAll(
            "SELECT i.*, p.name as product_name, p.sku
             FROM imei_stock i
             LEFT JOIN products p ON i.product_id = p.id
             WHERE $where
             ORDER BY i.id DESC",
            $params
        );

        $summary = $db->fetch(
            "SELECT COUNT(*) as total,
                    COUNT(CASE WHEN status = 'in_stock' THEN 1 END) as in_stock,
                    COUNT(CASE WHEN status = 'sold' THEN 1 END) as sold,
                    COUNT(CASE WHEN status = 'returned' THEN 1 END) as returned
             FROM imei_stock WHERE company_id = ?",
            [$companyId]
        );

        View::render('reports.imei', [
            'pageTitle'   => 'IMEI Report',
            'imeiRecords' => $imeiRecords,
            'summary'     => $summary,
            'status'      => $status,
            'search'      => $search,
        ]);
    }
}
