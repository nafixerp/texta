<?php
/**
 * Product Create/Edit Form
 * Variables: $product (optional, for edit mode), $categories, $brands, $variants (optional)
 */
$isEdit = isset($product);
$formAction = $isEdit ? '/products/update/' . (int)$product['id'] : '/products/store';
$formTitle = $isEdit ? 'Edit Product' : 'Add Product';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $formTitle ?></h1>
        <a href="/products" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Products
        </a>
    </div>

    <?php if ($message = \App\Helpers\Helper::flash('message')): ?>
        <div class="alert alert-<?= \App\Helpers\Helper::flash('message_type') ?: 'success' ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $formAction ?>" id="productForm">
        <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">

        <!-- Basic Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Basic Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="sku" class="form-label">Product Code / SKU</label>
                        <input type="text" class="form-control" id="sku" name="sku"
                               value="<?= htmlspecialchars($isEdit ? ($product['sku'] ?? '') : '') ?>"
                               placeholder="Auto-generated if empty">
                    </div>
                    <div class="col-md-4">
                        <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?= htmlspecialchars($isEdit ? ($product['name'] ?? '') : '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="barcode" class="form-label">Barcode</label>
                        <input type="text" class="form-control" id="barcode" name="barcode"
                               value="<?= htmlspecialchars($isEdit ? ($product['barcode'] ?? '') : '') ?>"
                               placeholder="Auto-generated if empty">
                    </div>

                    <div class="col-md-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">-- Select Category --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>"
                                        <?= ($isEdit && ($product['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="brand_id" class="form-label">Brand</label>
                        <select class="form-select" id="brand_id" name="brand_id">
                            <option value="">-- Select Brand --</option>
                            <?php if (!empty($brands)): ?>
                                <?php foreach ($brands as $br): ?>
                                    <option value="<?= (int)$br['id'] ?>"
                                        <?= ($isEdit && ($product['brand_id'] ?? '') == $br['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($br['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="unit" class="form-label">Unit</label>
                        <select class="form-select" id="unit" name="unit">
                            <?php
                            $unitOptions = ['pcs' => 'Pieces', 'mtr' => 'Meters', 'kg' => 'Kilograms', 'ltr' => 'Liters', 'box' => 'Box', 'set' => 'Set', 'pair' => 'Pair', 'dozen' => 'Dozen'];
                            if (!empty($units)) {
                                foreach ($units as $u) {
                                    $unitOptions[$u['code'] ?? $u['name']] = $u['name'];
                                }
                            }
                            foreach ($unitOptions as $code => $label): ?>
                                <option value="<?= htmlspecialchars($code) ?>"
                                    <?= ($isEdit && ($product['unit'] ?? 'pcs') === $code) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="product_type" class="form-label">Product Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="product_type" name="product_type" required onchange="DynamicForm.toggleTypeFields(this.value)">
                            <option value="general" <?= ($isEdit && ($product['product_type'] ?? '') === 'general') ? 'selected' : '' ?>>General</option>
                            <option value="textile" <?= ($isEdit && ($product['product_type'] ?? '') === 'textile') ? 'selected' : '' ?>>Textile</option>
                            <option value="mobile" <?= ($isEdit && ($product['product_type'] ?? '') === 'mobile') ? 'selected' : '' ?>>Mobile</option>
                            <option value="accessory" <?= ($isEdit && ($product['product_type'] ?? '') === 'accessory') ? 'selected' : '' ?>>Accessory</option>
                            <option value="service" <?= ($isEdit && ($product['product_type'] ?? '') === 'service') ? 'selected' : '' ?>>Service</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($isEdit ? ($product['description'] ?? '') : '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Pricing</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="purchase_price" class="form-label">Purchase Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input type="number" class="form-control" id="purchase_price" name="purchase_price"
                                   step="0.01" min="0" required
                                   value="<?= htmlspecialchars($isEdit ? ($product['purchase_price'] ?? '0') : '') ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="selling_price" class="form-label">Selling Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input type="number" class="form-control" id="selling_price" name="selling_price"
                                   step="0.01" min="0" required
                                   value="<?= htmlspecialchars($isEdit ? ($product['selling_price'] ?? '0') : '') ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="mrp" class="form-label">MRP</label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input type="number" class="form-control" id="mrp" name="mrp"
                                   step="0.01" min="0"
                                   value="<?= htmlspecialchars($isEdit ? ($product['mrp'] ?? '') : '') ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="wholesale_price" class="form-label">Wholesale Price</label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input type="number" class="form-control" id="wholesale_price" name="wholesale_price"
                                   step="0.01" min="0"
                                   value="<?= htmlspecialchars($isEdit ? ($product['wholesale_price'] ?? '') : '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tax Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tax Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                        <select class="form-select" id="tax_rate" name="tax_rate">
                            <?php
                            $taxRates = [0, 5, 12, 18, 28];
                            foreach ($taxRates as $rate): ?>
                                <option value="<?= $rate ?>"
                                    <?= ($isEdit && ($product['tax_rate'] ?? 0) == $rate) ? 'selected' : '' ?>>
                                    <?= $rate ?>%
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="hsn_code" class="form-label">HSN Code</label>
                        <input type="text" class="form-control" id="hsn_code" name="hsn_code"
                               value="<?= htmlspecialchars($isEdit ? ($product['hsn_code'] ?? '') : '') ?>"
                               placeholder="e.g. 6109">
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Options -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Product Options</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="has_variants" name="has_variants" value="1"
                                   <?= ($isEdit && !empty($product['has_variants'])) ? 'checked' : '' ?>
                                   onchange="DynamicForm.toggleVariants(this.checked)">
                            <label class="form-check-label" for="has_variants">Has Variants (Size/Color)</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="has_imei" name="has_imei" value="1"
                                   <?= ($isEdit && !empty($product['has_imei'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="has_imei">Has IMEI / Serial Numbers</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Textile-specific Fields -->
        <div class="card mb-4" id="textileFields" style="display: none;">
            <div class="card-header bg-primary bg-opacity-10">
                <h5 class="card-title mb-0">Textile Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="size" class="form-label">Available Sizes</label>
                        <input type="text" class="form-control" id="size" name="size"
                               value="<?= htmlspecialchars($isEdit ? ($product['size'] ?? '') : '') ?>"
                               placeholder="e.g. S, M, L, XL, XXL">
                        <div class="form-text">Comma-separated sizes</div>
                    </div>
                    <div class="col-md-4">
                        <label for="color" class="form-label">Available Colors</label>
                        <input type="text" class="form-control" id="color" name="color"
                               value="<?= htmlspecialchars($isEdit ? ($product['color'] ?? '') : '') ?>"
                               placeholder="e.g. Red, Blue, Black">
                        <div class="form-text">Comma-separated colors</div>
                    </div>
                    <div class="col-md-4">
                        <label for="pattern" class="form-label">Pattern / Design</label>
                        <input type="text" class="form-control" id="pattern" name="pattern"
                               value="<?= htmlspecialchars($isEdit ? ($product['pattern'] ?? '') : '') ?>"
                               placeholder="e.g. Solid, Striped, Printed">
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile-specific Fields -->
        <div class="card mb-4" id="mobileFields" style="display: none;">
            <div class="card-header bg-success bg-opacity-10">
                <h5 class="card-title mb-0">Mobile / Electronics Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="warranty_months" class="form-label">Warranty (Months)</label>
                        <input type="number" class="form-control" id="warranty_months" name="warranty_months"
                               min="0" value="<?= htmlspecialchars($isEdit ? ($product['warranty_months'] ?? '0') : '0') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="storage" class="form-label">Storage / Capacity</label>
                        <input type="text" class="form-control" id="storage" name="storage"
                               value="<?= htmlspecialchars($isEdit ? ($product['storage'] ?? '') : '') ?>"
                               placeholder="e.g. 64GB, 128GB">
                    </div>
                </div>
            </div>
        </div>

        <!-- Variants Section -->
        <div class="card mb-4" id="variantsSection" style="display: none;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Variants</h5>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="VariantManager.addVariant()">
                    <i class="bi bi-plus-lg"></i> Add Variant
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="variantsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Variant Name</th>
                                <th>Value</th>
                                <th>SKU</th>
                                <th>Purchase Price</th>
                                <th>Selling Price</th>
                                <th>Stock</th>
                                <th width="60">Action</th>
                            </tr>
                        </thead>
                        <tbody id="variantsBody">
                            <?php if ($isEdit && !empty($variants)): ?>
                                <?php foreach ($variants as $idx => $v): ?>
                                    <tr>
                                        <td><input type="text" class="form-control form-control-sm" name="variants[<?= $idx ?>][name]" value="<?= htmlspecialchars($v['variant_name'] ?? '') ?>" placeholder="e.g. Size"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="variants[<?= $idx ?>][value]" value="<?= htmlspecialchars($v['variant_value'] ?? '') ?>" placeholder="e.g. XL"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="variants[<?= $idx ?>][sku]" value="<?= htmlspecialchars($v['sku'] ?? '') ?>"></td>
                                        <td><input type="number" class="form-control form-control-sm" name="variants[<?= $idx ?>][purchase_price]" step="0.01" min="0" value="<?= htmlspecialchars($v['purchase_price'] ?? '0') ?>"></td>
                                        <td><input type="number" class="form-control form-control-sm" name="variants[<?= $idx ?>][selling_price]" step="0.01" min="0" value="<?= htmlspecialchars($v['selling_price'] ?? '0') ?>"></td>
                                        <td><input type="number" class="form-control form-control-sm" name="variants[<?= $idx ?>][stock_quantity]" min="0" value="<?= htmlspecialchars($v['stock_quantity'] ?? '0') ?>"></td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="VariantManager.removeVariant(this)"><i class="bi bi-trash"></i></button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small mb-0" id="noVariantsMsg">Click "Add Variant" to add product variants.</p>
            </div>
        </div>

        <!-- Stock -->
        <div class="card mb-4" id="stockSection">
            <div class="card-header">
                <h5 class="card-title mb-0">Stock Management</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3" id="stockQuantityField">
                        <label for="stock_quantity" class="form-label">Current Stock</label>
                        <input type="number" class="form-control" id="stock_quantity" name="stock_quantity"
                               min="0" value="<?= htmlspecialchars($isEdit ? ($product['stock_quantity'] ?? '0') : '0') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="reorder_level" class="form-label">Min Stock (Reorder Level)</label>
                        <input type="number" class="form-control" id="reorder_level" name="reorder_level"
                               min="0" value="<?= htmlspecialchars($isEdit ? ($product['reorder_level'] ?? '5') : '5') ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="max_stock" class="form-label">Max Stock</label>
                        <input type="number" class="form-control" id="max_stock" name="max_stock"
                               min="0" value="<?= htmlspecialchars($isEdit ? ($product['max_stock'] ?? '') : '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="/products" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-lg"></i>
                <?= $isEdit ? 'Update Product' : 'Save Product' ?>
            </button>
        </div>
    </form>
</div>

<script>
/**
 * Dynamic Form field toggling based on product type
 */
const DynamicForm = {
    init() {
        const type = document.getElementById('product_type').value;
        this.toggleTypeFields(type);

        const hasVariants = document.getElementById('has_variants').checked;
        this.toggleVariants(hasVariants);
    },

    toggleTypeFields(type) {
        const textileFields = document.getElementById('textileFields');
        const mobileFields = document.getElementById('mobileFields');

        textileFields.style.display = (type === 'textile') ? 'block' : 'none';
        mobileFields.style.display = (type === 'mobile') ? 'block' : 'none';
    },

    toggleVariants(show) {
        const variantsSection = document.getElementById('variantsSection');
        const stockQuantityField = document.getElementById('stockQuantityField');

        variantsSection.style.display = show ? 'block' : 'none';
        stockQuantityField.style.display = show ? 'none' : 'block';
    }
};

/**
 * Variant row manager
 */
const VariantManager = {
    index: <?= ($isEdit && !empty($variants)) ? count($variants) : 0 ?>,

    addVariant() {
        const tbody = document.getElementById('variantsBody');
        const i = this.index++;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" class="form-control form-control-sm" name="variants[${i}][name]" placeholder="e.g. Size"></td>
            <td><input type="text" class="form-control form-control-sm" name="variants[${i}][value]" placeholder="e.g. XL"></td>
            <td><input type="text" class="form-control form-control-sm" name="variants[${i}][sku]" placeholder="SKU"></td>
            <td><input type="number" class="form-control form-control-sm" name="variants[${i}][purchase_price]" step="0.01" min="0" value="0"></td>
            <td><input type="number" class="form-control form-control-sm" name="variants[${i}][selling_price]" step="0.01" min="0" value="0"></td>
            <td><input type="number" class="form-control form-control-sm" name="variants[${i}][stock_quantity]" min="0" value="0"></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="VariantManager.removeVariant(this)"><i class="bi bi-trash"></i></button></td>
        `;
        tbody.appendChild(row);
        document.getElementById('noVariantsMsg').style.display = 'none';
    },

    removeVariant(btn) {
        btn.closest('tr').remove();
        const tbody = document.getElementById('variantsBody');
        if (tbody.children.length === 0) {
            document.getElementById('noVariantsMsg').style.display = 'block';
        }
    }
};

document.addEventListener('DOMContentLoaded', function() {
    DynamicForm.init();
});
</script>
