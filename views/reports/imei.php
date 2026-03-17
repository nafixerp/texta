<?php
/**
 * IMEI Report
 */
use App\Helpers\Helper;

$report = $report ?? [];
$products = $products ?? [];
$status = $status ?? '';
$productId = $productId ?? '';
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$pageTitle = $pageTitle ?? 'IMEI Report';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>IMEI Report</h3>
    </div>
</div>

<div class="form-card" style="margin-bottom: 20px;">
    <form method="GET" action="/reports/imei" class="form-row">
        <div class="form-group col-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="in_stock" <?= $status === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                <option value="sold" <?= $status === 'sold' ? 'selected' : '' ?>>Sold</option>
                <option value="defective" <?= $status === 'defective' ? 'selected' : '' ?>>Defective</option>
                <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Returned</option>
            </select>
        </div>
        <div class="form-group col-3">
            <label for="product_id" class="form-label">Product</label>
            <select id="product_id" name="product_id" class="form-control">
                <option value="">All Products</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int)$product['id'] ?>" <?= (int)$productId === (int)$product['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($product['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-2">
            <label for="date_from" class="form-label">From Date</label>
            <input type="date" id="date_from" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="form-group col-2">
            <label for="date_to" class="form-label">To Date</label>
            <input type="date" id="date_to" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <div class="form-group col-2" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="/reports/imei" class="btn btn-outline" style="margin-left: 10px;">Clear</a>
        </div>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>IMEI</th>
                <th>Product</th>
                <th>Status</th>
                <th>Purchase Date</th>
                <th>Sale Date</th>
                <th>Customer</th>
                <th>Warranty</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report)): ?>
                <tr>
                    <td colspan="7" class="text-center">No IMEI records found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($report as $row): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($row['imei1'] ?? '') ?></code></td>
                        <td><?= htmlspecialchars($row['product_name'] ?? '') ?></td>
                        <td>
                            <?php
                                $imeiStatus = $row['status'] ?? 'in_stock';
                                $imeiStatusClass = match($imeiStatus) {
                                    'in_stock' => 'badge-success',
                                    'sold' => 'badge-info',
                                    'defective' => 'badge-danger',
                                    'returned' => 'badge-warning',
                                    default => 'badge-secondary'
                                };
                            ?>
                            <span class="badge <?= $imeiStatusClass ?>"><?= ucfirst(str_replace('_', ' ', htmlspecialchars($imeiStatus))) ?></span>
                        </td>
                        <td><?= !empty($row['purchase_date']) ? htmlspecialchars(Helper::formatDate($row['purchase_date'])) : '-' ?></td>
                        <td><?= !empty($row['sale_date']) ? htmlspecialchars(Helper::formatDate($row['sale_date'])) : '-' ?></td>
                        <td><?= htmlspecialchars($row['customer_name'] ?? '-') ?></td>
                        <td><?= !empty($row['warranty_end']) ? htmlspecialchars(Helper::formatDate($row['warranty_end'])) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
