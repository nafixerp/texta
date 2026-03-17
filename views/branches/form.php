<?php
/**
 * Branch Create/Edit Form
 */
use App\Helpers\Helper;

$branch = $branch ?? [];
$isEdit = !empty($branch['id']);
$pageTitle = $pageTitle ?? ($isEdit ? 'Edit Branch' : 'Add Branch');
?>
<div class="form-page">
    <div class="form-header">
        <h3><?= $isEdit ? 'Edit Branch' : 'Add New Branch' ?></h3>
        <a href="/branches" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="<?= $isEdit ? '/branches/' . (int)$branch['id'] . '/update' : '/branches/store' ?>" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-6">
                <label for="name" class="form-label">Branch Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($branch['name'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-6">
                <label for="code" class="form-label">Branch Code <span class="required">*</span></label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    class="form-control"
                    value="<?= htmlspecialchars($branch['code'] ?? '') ?>"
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
            ><?= htmlspecialchars($branch['address'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="phone" class="form-label">Phone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($branch['phone'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($branch['email'] ?? '') ?>"
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <div class="form-check">
                    <input
                        type="checkbox"
                        id="is_warehouse"
                        name="is_warehouse"
                        value="1"
                        class="form-check-input"
                        <?= !empty($branch['is_warehouse']) ? 'checked' : '' ?>
                    >
                    <label for="is_warehouse" class="form-check-label">This branch is a warehouse</label>
                </div>
            </div>
            <div class="form-group col-6">
                <div class="form-check">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        <?= ($branch['is_active'] ?? 1) ? 'checked' : '' ?>
                    >
                    <label for="is_active" class="form-check-label">Active</label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Branch' : 'Create Branch' ?></button>
            <a href="/branches" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
