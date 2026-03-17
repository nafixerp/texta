<?php
/**
 * General Settings
 */
use App\Helpers\Helper;

$settings = $settings ?? [];
$pageTitle = $pageTitle ?? 'General Settings';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>General Settings</h3>
    </div>
</div>

<?php if ($message = Helper::flash('message')): ?>
    <div class="alert alert-<?= Helper::flash('message_type') ?: 'success' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="form-card" style="margin-bottom: 20px;">
    <h4>Company Information</h4>
    <table class="table">
        <tr>
            <td><strong>Company Name</strong></td>
            <td><?= htmlspecialchars($settings['company_name'] ?? '-') ?></td>
        </tr>
        <tr>
            <td><strong>Business Type</strong></td>
            <td><?= ucfirst(htmlspecialchars($settings['business_type'] ?? '-')) ?></td>
        </tr>
        <tr>
            <td><strong>Currency</strong></td>
            <td><?= htmlspecialchars($settings['currency'] ?? 'INR') ?></td>
        </tr>
        <tr>
            <td><strong>Email</strong></td>
            <td><?= htmlspecialchars($settings['email'] ?? '-') ?></td>
        </tr>
        <tr>
            <td><strong>Phone</strong></td>
            <td><?= htmlspecialchars($settings['phone'] ?? '-') ?></td>
        </tr>
    </table>
    <a href="/settings/company" class="btn btn-secondary">Edit Company Settings</a>
</div>

<form method="POST" action="/settings/update" class="form-card">
    <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

    <h4>Application Settings</h4>

    <div class="form-row">
        <div class="form-group col-6">
            <label for="date_format" class="form-label">Date Format</label>
            <select id="date_format" name="date_format" class="form-control">
                <option value="d-m-Y" <?= ($settings['date_format'] ?? 'd-m-Y') === 'd-m-Y' ? 'selected' : '' ?>>DD-MM-YYYY</option>
                <option value="m-d-Y" <?= ($settings['date_format'] ?? '') === 'm-d-Y' ? 'selected' : '' ?>>MM-DD-YYYY</option>
                <option value="Y-m-d" <?= ($settings['date_format'] ?? '') === 'Y-m-d' ? 'selected' : '' ?>>YYYY-MM-DD</option>
                <option value="d/m/Y" <?= ($settings['date_format'] ?? '') === 'd/m/Y' ? 'selected' : '' ?>>DD/MM/YYYY</option>
            </select>
        </div>
        <div class="form-group col-6">
            <label for="currency_symbol" class="form-label">Currency Symbol</label>
            <input
                type="text"
                id="currency_symbol"
                name="currency_symbol"
                class="form-control"
                value="<?= htmlspecialchars($settings['currency_symbol'] ?? '₹') ?>"
            >
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-4">
            <label for="default_tax_rate" class="form-label">Default Tax Rate (%)</label>
            <input
                type="number"
                id="default_tax_rate"
                name="default_tax_rate"
                class="form-control"
                step="0.01"
                min="0"
                max="100"
                value="<?= htmlspecialchars($settings['default_tax_rate'] ?? '18') ?>"
            >
        </div>
        <div class="form-group col-4">
            <label for="tax_type" class="form-label">Tax Type</label>
            <select id="tax_type" name="tax_type" class="form-control">
                <option value="gst" <?= ($settings['tax_type'] ?? 'gst') === 'gst' ? 'selected' : '' ?>>GST</option>
                <option value="vat" <?= ($settings['tax_type'] ?? '') === 'vat' ? 'selected' : '' ?>>VAT</option>
                <option value="none" <?= ($settings['tax_type'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
            </select>
        </div>
        <div class="form-group col-4">
            <label for="pagination_limit" class="form-label">Items Per Page</label>
            <select id="pagination_limit" name="pagination_limit" class="form-control">
                <option value="10" <?= ((int)($settings['pagination_limit'] ?? 25)) === 10 ? 'selected' : '' ?>>10</option>
                <option value="25" <?= ((int)($settings['pagination_limit'] ?? 25)) === 25 ? 'selected' : '' ?>>25</option>
                <option value="50" <?= ((int)($settings['pagination_limit'] ?? 25)) === 50 ? 'selected' : '' ?>>50</option>
                <option value="100" <?= ((int)($settings['pagination_limit'] ?? 25)) === 100 ? 'selected' : '' ?>>100</option>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Settings</button>
    </div>
</form>
