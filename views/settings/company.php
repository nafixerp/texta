<?php
/**
 * Company Settings
 */
use App\Helpers\Helper;

$company = $company ?? [];
$pageTitle = $pageTitle ?? 'Company Settings';
?>
<div class="form-page">
    <div class="form-header">
        <h3>Company Settings</h3>
        <a href="/settings" class="btn btn-outline">Back to Settings</a>
    </div>

    <?php if ($message = Helper::flash('message')): ?>
        <div class="alert alert-<?= Helper::flash('message_type') ?: 'success' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/settings/company/update" class="form-card" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-6">
                <label for="name" class="form-label">Company Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($company['name'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-6">
                <label for="business_type" class="form-label">Business Type <span class="required">*</span></label>
                <select id="business_type" name="business_type" class="form-control" required>
                    <option value="textile" <?= ($company['business_type'] ?? '') === 'textile' ? 'selected' : '' ?>>Textile</option>
                    <option value="mobile" <?= ($company['business_type'] ?? '') === 'mobile' ? 'selected' : '' ?>>Mobile</option>
                    <option value="hybrid" <?= ($company['business_type'] ?? 'hybrid') === 'hybrid' ? 'selected' : '' ?>>Hybrid (Both)</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="country" class="form-label">Country</label>
                <input
                    type="text"
                    id="country"
                    name="country"
                    class="form-control"
                    value="<?= htmlspecialchars($company['country'] ?? 'India') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="currency" class="form-label">Currency</label>
                <select id="currency" name="currency" class="form-control">
                    <option value="INR" <?= ($company['currency'] ?? 'INR') === 'INR' ? 'selected' : '' ?>>INR - Indian Rupee</option>
                    <option value="USD" <?= ($company['currency'] ?? '') === 'USD' ? 'selected' : '' ?>>USD - US Dollar</option>
                    <option value="EUR" <?= ($company['currency'] ?? '') === 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                    <option value="GBP" <?= ($company['currency'] ?? '') === 'GBP' ? 'selected' : '' ?>>GBP - British Pound</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="tax_profile" class="form-label">Tax Profile / GST Number</label>
            <input
                type="text"
                id="tax_profile"
                name="tax_profile"
                class="form-control"
                value="<?= htmlspecialchars($company['tax_profile'] ?? '') ?>"
                placeholder="e.g. 22AAAAA0000A1Z5"
            >
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea
                id="address"
                name="address"
                class="form-control"
                rows="3"
            ><?= htmlspecialchars($company['address'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="phone" class="form-label">Phone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($company['phone'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($company['email'] ?? '') ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="gst_number" class="form-label">GST Number</label>
            <input
                type="text"
                id="gst_number"
                name="gst_number"
                class="form-control"
                value="<?= htmlspecialchars($company['gst_number'] ?? '') ?>"
                placeholder="e.g. 22AAAAA0000A1Z5"
            >
        </div>

        <div class="form-group">
            <label for="logo" class="form-label">Company Logo</label>
            <?php if (!empty($company['logo'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="<?= htmlspecialchars($company['logo']) ?>" alt="Company Logo" style="max-height: 80px;">
                </div>
            <?php endif; ?>
            <input
                type="file"
                id="logo"
                name="logo"
                class="form-control"
                accept="image/*"
            >
            <small style="color: #666;">Recommended: PNG or JPG, max 2MB</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Company Settings</button>
            <a href="/settings" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
