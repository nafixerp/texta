<?php
/**
 * Dashboard Controller
 * Displays overview metrics and summaries
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\Product;

class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $today = date('Y-m-d');

        $todaySales = $db->fetch(
            "SELECT COALESCE(SUM(total_amount), 0) as total
             FROM sales
             WHERE company_id = ? AND DATE(sale_date) = ?",
            [$companyId, $today]
        );

        $todayPurchases = $db->fetch(
            "SELECT COALESCE(SUM(total_amount), 0) as total
             FROM purchases
             WHERE company_id = ? AND DATE(purchase_date) = ?",
            [$companyId, $today]
        );

        $cashBalance = $db->fetch(
            "SELECT COALESCE(SUM(CASE WHEN type = 'debit' THEN amount ELSE -amount END), 0) as balance
             FROM journal_entries
             WHERE company_id = ? AND account_id = (
                 SELECT id FROM accounts WHERE company_id = ? AND name = 'Cash' LIMIT 1
             )",
            [$companyId, $companyId]
        );

        $product = new Product();
        $lowStockItems = $db->fetchAll(
            "SELECT * FROM products
             WHERE company_id = ? AND stock_quantity <= reorder_level
             ORDER BY stock_quantity ASC LIMIT 10",
            [$companyId]
        );

        $recentSales = $db->fetchAll(
            "SELECT s.*, c.name as customer_name
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             WHERE s.company_id = ?
             ORDER BY s.id DESC LIMIT 10",
            [$companyId]
        );

        $pendingPayments = $db->fetch(
            "SELECT COUNT(*) as cnt
             FROM sales
             WHERE company_id = ? AND payment_status = 'pending'",
            [$companyId]
        );

        View::render('dashboard.index', [
            'pageTitle'        => 'Dashboard',
            'todaySales'       => (float) $todaySales['total'],
            'todayPurchases'   => (float) $todayPurchases['total'],
            'cashBalance'      => (float) ($cashBalance['balance'] ?? 0),
            'lowStockItems'    => $lowStockItems,
            'recentSales'      => $recentSales,
            'pendingPayments'  => (int) $pendingPayments['cnt'],
        ]);
    }
}
