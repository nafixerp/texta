<?php
/**
 * Customer Create/Edit Form
 */
use App\Helpers\Helper;

$customer = $customer ?? [];
$isEdit = !empty($customer['id']);
$pageTitle = $pageTitle ?? ($isEdit ? 'Edit Customer' : 'Add Customer');
?>
<div class="form-page">
    <div class="form-header">
        <h3><?= $isEdit ? 'Edit Customer' : 'Add New Customer' ?></h3>
        <a href="/customers" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="<?= $isEdit ? '/customers/' . (int)$customer['id'] . '/update' : '/customers/store' ?>" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-6">
                <label for="name" class="form-label">Customer Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['name'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-6">
                <label for="customer_type" class="form-label">Customer Type <span class="required">*</span></label>
                <select id="customer_type" name="customer_type" class="form-control" required>
                    <option value="retail" <?= ($customer['customer_type'] ?? 'retail') === 'retail' ? 'selected' : '' ?>>Retail</option>
                    <option value="wholesale" <?= ($customer['customer_type'] ?? '') === 'wholesale' ? 'selected' : '' ?>>Wholesale</option>
                    <option value="both" <?= ($customer['customer_type'] ?? '') === 'both' ? 'selected' : '' ?>>Both</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['email'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="phone" class="form-label">Phone <span class="required">*</span></label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['phone'] ?? '') ?>"
                    required
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="whatsapp" class="form-label">WhatsApp Number</label>
                <input
                    type="text"
                    id="whatsapp"
                    name="whatsapp"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['whatsapp'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="credit_limit" class="form-label">Credit Limit</label>
                <input
                    type="number"
                    id="credit_limit"
                    name="credit_limit"
                    class="form-control"
                    step="0.01"
                    min="0"
                    value="<?= htmlspecialchars($customer['credit_limit'] ?? '0.00') ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea
                id="address"
                name="address"
                class="form-control"
                rows="3"
            ><?= htmlspecialchars($customer['address'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-4">
                <label for="city" class="form-label">City</label>
                <input
                    type="text"
                    id="city"
                    name="city"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['city'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="state" class="form-label">State</label>
                <input
                    type="text"
                    id="state"
                    name="state"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['state'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="pincode" class="form-label">Pincode</label>
                <input
                    type="text"
                    id="pincode"
                    name="pincode"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['pincode'] ?? '') ?>"
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="gst_number" class="form-label">GST Number</label>
                <input
                    type="text"
                    id="gst_number"
                    name="gst_number"
                    class="form-control"
                    value="<?= htmlspecialchars($customer['gst_number'] ?? '') ?>"
                    placeholder="e.g. 22AAAAA0000A1Z5"
                >
            </div>
            <div class="form-group col-6">
                <label class="form-label">Status</label>
                <div class="form-check">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        <?= ($customer['is_active'] ?? 1) ? 'checked' : '' ?>
                    >
                    <label for="is_active" class="form-check-label">Active</label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Customer' : 'Create Customer' ?></button>
            <a href="/customers" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
