<?php
/**
 * Category Create/Edit Form
 * Variables: $category (optional, for edit mode), $categories (optional, for parent selection)
 */
$isEdit = isset($category);
$formAction = $isEdit ? '/categories/update/' . (int)$category['id'] : '/categories/store';
$formTitle = $isEdit ? 'Edit Category' : 'Add Category';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $formTitle ?></h1>
        <a href="/categories" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Categories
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
                        <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?= htmlspecialchars($isEdit ? ($category['name'] ?? '') : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type">
                            <?php
                            $typeOptions = ['general' => 'General', 'textile' => 'Textile', 'mobile' => 'Mobile', 'accessory' => 'Accessory'];
                            foreach ($typeOptions as $val => $label): ?>
                                <option value="<?= $val ?>"
                                    <?= ($isEdit && ($category['type'] ?? 'general') === $val) ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="parent_id" class="form-label">Parent Category</label>
                        <select class="form-select" id="parent_id" name="parent_id">
                            <option value="">-- None (Top Level) --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <?php if (!$isEdit || $cat['id'] != $category['id']): ?>
                                        <option value="<?= (int)$cat['id'] ?>"
                                            <?= ($isEdit && ($category['parent_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="is_active" class="form-label">Status</label>
                        <select class="form-select" id="is_active" name="is_active">
                            <option value="1" <?= ($isEdit && ($category['is_active'] ?? 1) == 1) ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= ($isEdit && isset($category['is_active']) && $category['is_active'] == 0) ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($isEdit ? ($category['description'] ?? '') : '') ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="/categories" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        <?= $isEdit ? 'Update Category' : 'Save Category' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
