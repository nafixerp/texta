<?php
/**
 * IMEI Management
 */
use App\Helpers\Helper;

$imeis = $imeis ?? [];
$products = $products ?? [];
$status = $status ?? '';
$productId = $productId ?? '';
$pageTitle = $pageTitle ?? 'IMEI Management';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>IMEI Management</h3>
    </div>
    <div class="page-header-right">
        <button type="button" class="btn btn-primary" onclick="document.getElementById('addImeiForm').style.display = document.getElementById('addImeiForm').style.display === 'none' ? 'block' : 'none'">+ Add IMEI</button>
    </div>
</div>

<?php if ($message = Helper::flash('message')): ?>
    <div class="alert alert-<?= Helper::flash('message_type') ?: 'success' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<!-- Add IMEI Form (hidden by default) -->
<div id="addImeiForm" class="form-card" style="display: none; margin-bottom: 20px;">
    <h4>Add IMEI Numbers</h4>
    <form method="POST" action="/imei/store">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-6">
                <label for="add_product_id" class="form-label">Product <span class="required">*</span></label>
                <select id="add_product_id" name="product_id" class="form-control" required>
                    <option value="">-- Select Product --</option>
                    <?php foreach ($products as $product): ?>
                        <?php if (!empty($product['has_imei'])): ?>
                            <option value="<?= (int)$product['id'] ?>">
                                <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($product['sku'] ?? '') ?>)
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="imei_list" class="form-label">IMEI Numbers <span class="required">*</span></label>
            <textarea
                id="imei_list"
                name="imei_list"
                class="form-control"
                rows="6"
                placeholder="Enter one IMEI per line&#10;e.g.&#10;356938035643809&#10;356938035643810&#10;356938035643811"
                required
            ></textarea>
            <small style="color: #666;">Enter one IMEI number per line. Duplicates will be skipped.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add IMEI Numbers</button>
            <button type="button" class="btn btn-outline" onclick="document.getElementById('addImeiForm').style.display = 'none'">Cancel</button>
        </div>
    </form>
</div>

<!-- Filter -->
<div class="form-card" style="margin-bottom: 20px;">
    <form method="GET" action="/imei" class="form-row">
        <div class="form-group col-4">
            <label for="product_id" class="form-label">Product</label>
            <select id="product_id" name="product_id" class="form-control">
                <option value="">All Products</option>
                <?php foreach ($products as $product): ?>
                    <?php if (!empty($product['has_imei'])): ?>
                        <option value="<?= (int)$product['id'] ?>" <?= (int)$productId === (int)$product['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($product['name']) ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-4">
            <label for="filter_status" class="form-label">Status</label>
            <select id="filter_status" name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="in_stock" <?= $status === 'in_stock' ? 'selected' : '' ?>>In Stock</option>
                <option value="sold" <?= $status === 'sold' ? 'selected' : '' ?>>Sold</option>
                <option value="defective" <?= $status === 'defective' ? 'selected' : '' ?>>Defective</option>
                <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Returned</option>
            </select>
        </div>
        <div class="form-group col-4" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="/imei" class="btn btn-outline" style="margin-left: 10px;">Clear</a>
        </div>
    </form>
</div>

<!-- IMEI Table -->
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>IMEI 1</th>
                <th>IMEI 2</th>
                <th>Serial</th>
                <th>Product</th>
                <th>Variant</th>
                <th>Status</th>
                <th>Branch</th>
                <th>Warranty End</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($imeis)): ?>
                <tr>
                    <td colspan="8" class="text-center">No IMEI records found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($imeis as $imei): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($imei['imei1'] ?? '') ?></code></td>
                        <td><code><?= htmlspecialchars($imei['imei2'] ?? '-') ?></code></td>
                        <td><?= htmlspecialchars($imei['serial_number'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($imei['product_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($imei['variant_name'] ?? '-') ?></td>
                        <td>
                            <?php
                                $imeiStatus = $imei['status'] ?? 'in_stock';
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
                        <td><?= htmlspecialchars($imei['branch_name'] ?? '-') ?></td>
                        <td><?= !empty($imei['warranty_end']) ? htmlspecialchars(Helper::formatDate($imei['warranty_end'])) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
