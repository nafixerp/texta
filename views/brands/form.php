<?php
/**
 * Brand Create/Edit Form
 * Variables: $brand (optional, for edit mode)
 */
$isEdit = isset($brand);
$formAction = $isEdit ? '/brands/update/' . (int)$brand['id'] : '/brands/store';
$formTitle = $isEdit ? 'Edit Brand' : 'Add Brand';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $formTitle ?></h1>
        <a href="/brands" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Brands
        </a>
    </div>

    <?php if ($message = \App\Helpers\Helper::flash('message')): ?>
        <div class="alert alert-<?= \App\Helpers\Helper::flash('message_type') ?: 'success' ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= $formAction ?>">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Brand Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?= htmlspecialchars($isEdit ? ($brand['name'] ?? '') : '') ?>">
                    </div>

                    <div class="col-md-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">-- All Types --</option>
                            <?php
                            $typeOptions = ['textile' => 'Textile', 'mobile' => 'Mobile', 'accessory' => 'Accessory'];
                            foreach ($typeOptions as $val => $label): ?>
                                <option value="<?= $val ?>"
                                    <?= ($isEdit && ($brand['type'] ?? '') === $val) ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="is_active" class="form-label">Status</label>
                        <select class="form-select" id="is_active" name="is_active">
                            <option value="1" <?= ($isEdit && ($brand['is_active'] ?? 1) == 1) ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= ($isEdit && isset($brand['is_active']) && $brand['is_active'] == 0) ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($isEdit ? ($brand['description'] ?? '') : '') ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="/brands" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        <?= $isEdit ? 'Update Brand' : 'Save Brand' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
