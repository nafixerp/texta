<?php
/**
 * User Create/Edit Form
 */
use App\Helpers\Helper;

$user = $user ?? [];
$branches = $branches ?? [];
$isEdit = !empty($user['id']);
$pageTitle = $pageTitle ?? ($isEdit ? 'Edit User' : 'Add User');
?>
<div class="form-page">
    <div class="form-header">
        <h3><?= $isEdit ? 'Edit User' : 'Add New User' ?></h3>
        <a href="/users" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="<?= $isEdit ? '/users/' . (int)$user['id'] . '/update' : '/users/store' ?>" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-6">
                <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-6">
                <label for="email" class="form-label">Email <span class="required">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password <?= $isEdit ? '' : '<span class="required">*</span>' ?></label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                <?= $isEdit ? '' : 'required' ?>
                minlength="6"
            >
            <?php if ($isEdit): ?>
                <small style="color: #666;">Leave blank to keep current password.</small>
            <?php endif; ?>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="role" class="form-label">Role <span class="required">*</span></label>
                <select id="role" name="role" class="form-control" required>
                    <option value="">-- Select Role --</option>
                    <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="manager" <?= ($user['role'] ?? '') === 'manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="cashier" <?= ($user['role'] ?? '') === 'cashier' ? 'selected' : '' ?>>Cashier</option>
                    <option value="accountant" <?= ($user['role'] ?? '') === 'accountant' ? 'selected' : '' ?>>Accountant</option>
                    <option value="store_manager" <?= ($user['role'] ?? '') === 'store_manager' ? 'selected' : '' ?>>Store Manager</option>
                    <option value="hr" <?= ($user['role'] ?? '') === 'hr' ? 'selected' : '' ?>>HR</option>
                </select>
            </div>
            <div class="form-group col-6">
                <label for="branch_id" class="form-label">Branch</label>
                <select id="branch_id" name="branch_id" class="form-control">
                    <option value="">-- All Branches --</option>
                    <?php foreach ($branches as $branch): ?>
                        <option value="<?= (int)$branch['id'] ?>" <?= ((int)($user['branch_id'] ?? 0)) === (int)$branch['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($branch['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <div class="form-check">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    class="form-check-input"
                    <?= ($user['is_active'] ?? 1) ? 'checked' : '' ?>
                >
                <label for="is_active" class="form-check-label">Active</label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update User' : 'Create User' ?></button>
            <a href="/users" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
