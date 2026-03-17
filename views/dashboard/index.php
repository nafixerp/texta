<?php
/**
 * Dashboard View
 */
use App\Helpers\Helper;
use App\Helpers\Auth;

$todaySales = $todaySales ?? 0;
$todayPurchases = $todayPurchases ?? 0;
$cashBalance = $cashBalance ?? 0;
$outstandingReceivables = $outstandingReceivables ?? 0;
$lowStockCount = $lowStockCount ?? 0;
$pendingPayments = $pendingPayments ?? 0;
$recentSales = $recentSales ?? [];
$lowStockItems = $lowStockItems ?? [];
?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Today Sales</div>
        <div class="stat-value"><?= Helper::formatCurrency($todaySales) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Today Purchases</div>
        <div class="stat-value"><?= Helper::formatCurrency($todayPurchases) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Cash Balance</div>
        <div class="stat-value"><?= Helper::formatCurrency($cashBalance) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Outstanding Receivables</div>
        <div class="stat-value"><?= Helper::formatCurrency($outstandingReceivables) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Low Stock Items</div>
        <div class="stat-value"><?= (int) $lowStockCount ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending Payments</div>
        <div class="stat-value"><?= Helper::formatCurrency($pendingPayments) ?></div>
    </div>
</div>

<!-- Recent Sales -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Sales</h3>
        <a href="/sales" class="btn btn-sm btn-outline">View All</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentSales)): ?>
                    <tr>
                        <td colspan="6" class="text-center">No sales found today.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentSales as $sale): ?>
                        <tr>
                            <td>
                                <a href="/sales/view/<?= (int) $sale['id'] ?>">
                                    <?= htmlspecialchars($sale['invoice_number'] ?? '') ?>
                                </a>
                            </td>
                            <td><?= Helper::formatDate($sale['sale_date'] ?? '') ?></td>
                            <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in') ?></td>
                            <td><?= Helper::formatCurrency($sale['total_amount'] ?? 0) ?></td>
                            <td><?= htmlspecialchars(ucfirst($sale['payment_method'] ?? '')) ?></td>
                            <td>
                                <span class="badge badge-<?= ($sale['payment_status'] ?? '') === 'paid' ? 'success' : (($sale['payment_status'] ?? '') === 'partial' ? 'warning' : 'danger') ?>">
                                    <?= htmlspecialchars(ucfirst($sale['payment_status'] ?? '')) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Low Stock Alerts -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Low Stock Alerts</h3>
        <a href="/inventory/stock" class="btn btn-sm btn-outline">View Stock</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Current Stock</th>
                    <th>Reorder Level</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lowStockItems)): ?>
                    <tr>
                        <td colspan="5" class="text-center">No low stock alerts.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lowStockItems as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($item['sku'] ?? '') ?></td>
                            <td>
                                <span class="text-danger"><?= (int) ($item['current_stock'] ?? 0) ?></span>
                            </td>
                            <td><?= (int) ($item['reorder_level'] ?? 0) ?></td>
                            <td>
                                <a href="/purchases/create?product_id=<?= (int) $item['id'] ?>" class="btn btn-sm btn-primary">
                                    Reorder
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
