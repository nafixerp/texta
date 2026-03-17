<?php
/**
 * Supplier Create/Edit Form
 */
use App\Helpers\Helper;

$supplier = $supplier ?? [];
$isEdit = !empty($supplier['id']);
$pageTitle = $pageTitle ?? ($isEdit ? 'Edit Supplier' : 'Add Supplier');
?>
<div class="form-page">
    <div class="form-header">
        <h3><?= $isEdit ? 'Edit Supplier' : 'Add New Supplier' ?></h3>
        <a href="/suppliers" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="<?= $isEdit ? '/suppliers/' . (int)$supplier['id'] . '/update' : '/suppliers/store' ?>" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-6">
                <label for="name" class="form-label">Supplier Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($supplier['name'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-6">
                <label for="contact_person" class="form-label">Contact Person</label>
                <input
                    type="text"
                    id="contact_person"
                    name="contact_person"
                    class="form-control"
                    value="<?= htmlspecialchars($supplier['contact_person'] ?? '') ?>"
                >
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
                    value="<?= htmlspecialchars($supplier['email'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="phone" class="form-label">Phone <span class="required">*</span></label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($supplier['phone'] ?? '') ?>"
                    required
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
            ><?= htmlspecialchars($supplier['address'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-4">
                <label for="city" class="form-label">City</label>
                <input
                    type="text"
                    id="city"
                    name="city"
                    class="form-control"
                    value="<?= htmlspecialchars($supplier['city'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="state" class="form-label">State</label>
                <input
                    type="text"
                    id="state"
                    name="state"
                    class="form-control"
                    value="<?= htmlspecialchars($supplier['state'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="gst_number" class="form-label">GST Number</label>
                <input
                    type="text"
                    id="gst_number"
                    name="gst_number"
                    class="form-control"
                    value="<?= htmlspecialchars($supplier['gst_number'] ?? '') ?>"
                    placeholder="e.g. 22AAAAA0000A1Z5"
                >
            </div>
        </div>

        <fieldset class="form-fieldset">
            <legend>Bank Details</legend>
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="bank_name" class="form-label">Bank Name</label>
                    <input
                        type="text"
                        id="bank_name"
                        name="bank_name"
                        class="form-control"
                        value="<?= htmlspecialchars($supplier['bank_name'] ?? '') ?>"
                    >
                </div>
                <div class="form-group col-6">
                    <label for="bank_account_number" class="form-label">Account Number</label>
                    <input
                        type="text"
                        id="bank_account_number"
                        name="bank_account_number"
                        class="form-control"
                        value="<?= htmlspecialchars($supplier['bank_account_number'] ?? '') ?>"
                    >
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="bank_ifsc" class="form-label">IFSC Code</label>
                    <input
                        type="text"
                        id="bank_ifsc"
                        name="bank_ifsc"
                        class="form-control"
                        value="<?= htmlspecialchars($supplier['bank_ifsc'] ?? '') ?>"
                    >
                </div>
                <div class="form-group col-6">
                    <label for="bank_branch" class="form-label">Bank Branch</label>
                    <input
                        type="text"
                        id="bank_branch"
                        name="bank_branch"
                        class="form-control"
                        value="<?= htmlspecialchars($supplier['bank_branch'] ?? '') ?>"
                    >
                </div>
            </div>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Supplier' : 'Create Supplier' ?></button>
            <a href="/suppliers" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
