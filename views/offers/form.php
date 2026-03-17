<?php
$offer = $offer ?? [];
$categories = $categories ?? [];
$products = $products ?? [];
$brands = $brands ?? [];
$errors = $errors ?? [];
$isEdit = !empty($offer['id']);
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Offer' : 'New Offer' ?></h1>
        <a href="/offers" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Offers
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= $isEdit ? '/offers/update/' . (int)$offer['id'] : '/offers/store' ?>">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Offer Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" required
                               value="<?= htmlspecialchars($offer['name'] ?? '') ?>" placeholder="e.g. Summer Sale 20% Off">
                    </div>
                    <div class="col-md-3">
                        <label for="offer_type" class="form-label">Offer Type <span class="text-danger">*</span></label>
                        <select name="offer_type" id="offer_type" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            <option value="percentage" <?= ($offer['offer_type'] ?? '') === 'percentage' ? 'selected' : '' ?>>Percentage Discount</option>
                            <option value="flat" <?= ($offer['offer_type'] ?? '') === 'flat' ? 'selected' : '' ?>>Flat Discount</option>
                            <option value="bogo" <?= ($offer['offer_type'] ?? '') === 'bogo' ? 'selected' : '' ?>>Buy One Get One (BOGO)</option>
                            <option value="combo" <?= ($offer['offer_type'] ?? '') === 'combo' ? 'selected' : '' ?>>Combo Offer</option>
                            <option value="bundle" <?= ($offer['offer_type'] ?? '') === 'bundle' ? 'selected' : '' ?>>Bundle Offer</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="discount_value" class="form-label">Discount Value</label>
                        <input type="number" name="discount_value" id="discount_value" class="form-control" step="0.01" min="0"
                               value="<?= htmlspecialchars($offer['discount_value'] ?? '') ?>" placeholder="e.g. 10">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="min_purchase" class="form-label">Minimum Purchase Amount</label>
                        <input type="number" name="min_purchase" id="min_purchase" class="form-control" step="0.01" min="0"
                               value="<?= htmlspecialchars($offer['min_purchase'] ?? '') ?>" placeholder="0.00">
                    </div>
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date" class="form-control" required
                               value="<?= htmlspecialchars($offer['start_date'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" id="end_date" class="form-control" required
                               value="<?= htmlspecialchars($offer['end_date'] ?? '') ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="applicable_to" class="form-label">Applicable To <span class="text-danger">*</span></label>
                        <select name="applicable_to" id="applicable_to" class="form-select" required>
                            <option value="all" <?= ($offer['applicable_to'] ?? 'all') === 'all' ? 'selected' : '' ?>>All Products</option>
                            <option value="category" <?= ($offer['applicable_to'] ?? '') === 'category' ? 'selected' : '' ?>>Specific Category</option>
                            <option value="product" <?= ($offer['applicable_to'] ?? '') === 'product' ? 'selected' : '' ?>>Specific Product</option>
                            <option value="brand" <?= ($offer['applicable_to'] ?? '') === 'brand' ? 'selected' : '' ?>>Specific Brand</option>
                        </select>
                    </div>
                    <div class="col-md-4" id="applicable_id_wrapper" style="<?= ($offer['applicable_to'] ?? 'all') === 'all' ? 'display:none;' : '' ?>">
                        <label for="applicable_id" class="form-label">Select Item</label>

                        <select name="applicable_id" id="applicable_id_category" class="form-select applicable-select" style="<?= ($offer['applicable_to'] ?? '') === 'category' ? '' : 'display:none;' ?>">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= ((int)($offer['applicable_id'] ?? 0)) === (int)$cat['id'] && ($offer['applicable_to'] ?? '') === 'category' ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="applicable_id" id="applicable_id_product" class="form-select applicable-select" style="<?= ($offer['applicable_to'] ?? '') === 'product' ? '' : 'display:none;' ?>">
                            <option value="">-- Select Product --</option>
                            <?php foreach ($products as $prod): ?>
                                <option value="<?= (int)$prod['id'] ?>" <?= ((int)($offer['applicable_id'] ?? 0)) === (int)$prod['id'] && ($offer['applicable_to'] ?? '') === 'product' ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($prod['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="applicable_id" id="applicable_id_brand" class="form-select applicable-select" style="<?= ($offer['applicable_to'] ?? '') === 'brand' ? '' : 'display:none;' ?>">
                            <option value="">-- Select Brand --</option>
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?= (int)$brand['id'] ?>" <?= ((int)($offer['applicable_id'] ?? 0)) === (int)$brand['id'] && ($offer['applicable_to'] ?? '') === 'brand' ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($brand['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">&nbsp;</label>
                        <div class="form-check mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" id="is_active" value="1" class="form-check-input"
                                   <?= (!$isEdit || !empty($offer['is_active'])) ? 'checked' : '' ?>>
                            <label for="is_active" class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update Offer' : 'Save Offer' ?>
                    </button>
                    <a href="/offers" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const applicableTo = document.getElementById('applicable_to');
        const wrapper = document.getElementById('applicable_id_wrapper');
        const selects = document.querySelectorAll('.applicable-select');

        applicableTo.addEventListener('change', function() {
            const val = this.value;

            if (val === 'all') {
                wrapper.style.display = 'none';
                selects.forEach(s => { s.style.display = 'none'; s.disabled = true; });
            } else {
                wrapper.style.display = '';
                selects.forEach(s => { s.style.display = 'none'; s.disabled = true; });

                const target = document.getElementById('applicable_id_' + val);
                if (target) {
                    target.style.display = '';
                    target.disabled = false;
                }
            }
        });

        // Initialize: disable hidden selects so only the visible one submits
        selects.forEach(s => {
            if (s.style.display === 'none') s.disabled = true;
        });
    });
</script>
