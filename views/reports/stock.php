<?php
/**
 * Stock Report
 */
use App\Helpers\Helper;

$report = $report ?? [];
$categories = $categories ?? [];
$brands = $brands ?? [];
$category = $category ?? '';
$brand = $brand ?? '';
$lowStock = $lowStock ?? '';
$pageTitle = $pageTitle ?? 'Stock Report';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Stock Report</h3>
    </div>
</div>

<div class="form-card" style="margin-bottom: 20px;">
    <form method="GET" action="/reports/stock" class="form-row">
        <div class="form-group col-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-control">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= (int)$category === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-3">
            <label for="brand" class="form-label">Brand</label>
            <select id="brand" name="brand" class="form-control">
                <option value="">All Brands</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= (int)$b['id'] ?>" <?= (int)$brand === (int)$b['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-3">
            <label class="form-label">&nbsp;</label>
            <div class="form-check">
                <input type="checkbox" id="low_stock" name="low_stock" value="1" class="form-check-input" <?= $lowStock ? 'checked' : '' ?>>
                <label for="low_stock" class="form-check-label">Low Stock Only</label>
            </div>
        </div>
        <div class="form-group col-3" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="/reports/stock" class="btn btn-outline" style="margin-left: 10px;">Clear</a>
        </div>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Code</th>
                <th>Category</th>
                <th>Brand</th>
                <th class="text-right">Stock</th>
                <th class="text-right">Value</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report)): ?>
                <tr>
                    <td colspan="6" class="text-center">No stock data found.</td>
                </tr>
            <?php else: ?>
                <?php $totalValue = 0; ?>
                <?php foreach ($report as $row): ?>
                    <?php
                        $stock = (int)($row['stock_quantity'] ?? 0);
                        $purchasePrice = (float)($row['purchase_price'] ?? 0);
                        $value = $stock * $purchasePrice;
                        $totalValue += $value;
                        $reorder = (int)($row['reorder_level'] ?? 5);
                        $stockClass = $stock <= 0 ? 'text-danger' : ($stock <= $reorder ? 'text-warning' : '');
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['sku'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['category_name'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($row['brand_name'] ?? '-') ?></td>
                        <td class="text-right <?= $stockClass ?>"><?= $stock ?></td>
                        <td class="text-right"><?= Helper::formatCurrency($value) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold; border-top: 2px solid #333;">
                    <td colspan="5" class="text-right">Total Stock Value</td>
                    <td class="text-right"><?= Helper::formatCurrency($totalValue) ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
