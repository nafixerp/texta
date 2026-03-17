<?php
/**
 * Purchase Create/Edit Form
 */
use App\Helpers\Helper;

$purchase = $purchase ?? [];
$suppliers = $suppliers ?? [];
$products = $products ?? [];
$isEdit = !empty($purchase['id']);
$isMobile = Helper::isMobileMode();
?>
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3><?= $isEdit ? 'Edit Purchase' : 'New Purchase' ?></h3>
    <a href="/purchases" class="btn btn-outline">Back to Purchases</a>
</div>

<form method="POST" action="<?= $isEdit ? '/purchases/' . (int)$purchase['id'] . '/update' : '/purchases/store' ?>" data-validate>
    <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

    <!-- Purchase Details -->
    <div class="card" style="padding:20px;margin-bottom:20px">
        <h4 style="margin-bottom:15px">Purchase Details</h4>
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:15px">
            <div class="form-group">
                <label class="form-label">Supplier <span style="color:#ef4444">*</span></label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">Select Supplier</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= (int)$supplier['id'] ?>"
                            <?= ($purchase['supplier_id'] ?? '') == $supplier['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($supplier['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Purchase Date <span style="color:#ef4444">*</span></label>
                <input type="date" name="purchase_date" class="form-control" required
                    value="<?= htmlspecialchars($purchase['purchase_date'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Reference Number</label>
                <input type="text" name="reference_number" class="form-control" placeholder="Supplier invoice #"
                    value="<?= htmlspecialchars($purchase['reference_number'] ?? '') ?>">
            </div>
        </div>
    </div>

    <!-- Purchase Items -->
    <div class="card" style="padding:20px;margin-bottom:20px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px">
            <h4>Purchase Items</h4>
            <button type="button" class="btn btn-primary btn-sm" onclick="PurchaseItems.addItem()">+ Add Item</button>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="min-width:200px">Product</th>
                        <th style="min-width:140px">Variant</th>
                        <th style="width:90px">Qty</th>
                        <th style="width:110px">Price</th>
                        <th style="width:80px">Tax %</th>
                        <th style="width:100px">Discount</th>
                        <th style="width:110px">Total</th>
                        <th style="width:50px"></th>
                    </tr>
                </thead>
                <tbody id="purchase-items">
                    <!-- Dynamic rows added by PurchaseItems.addItem() -->
                </tbody>
            </table>
        </div>

        <?php if ($isMobile): ?>
            <div id="imei-entry-section" style="margin-top:15px;display:none">
                <h5 style="margin-bottom:10px">IMEI Numbers</h5>
                <p style="font-size:13px;color:#64748b;margin-bottom:10px">Enter IMEI numbers for mobile products (one per line). The number of IMEIs should match the quantity.</p>
                <div id="imei-entries"></div>
            </div>
        <?php endif; ?>

        <!-- Totals -->
        <div style="display:flex;justify-content:flex-end;margin-top:20px">
            <div style="width:300px">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                    <span>Subtotal:</span>
                    <span id="purchase-subtotal">0.00</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                    <span>Tax:</span>
                    <span id="purchase-tax">0.00</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                    <span>Discount:</span>
                    <span id="purchase-discount">0.00</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;font-weight:700;font-size:16px">
                    <span>Total:</span>
                    <span id="purchase-total">0.00</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Shipping & Notes -->
    <div class="card" style="padding:20px;margin-bottom:20px">
        <h4 style="margin-bottom:15px">Additional Details</h4>
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:15px">
            <div class="form-group">
                <label class="form-label">Shipping Cost</label>
                <input type="number" name="shipping_cost" class="form-control" step="0.01" min="0"
                    value="<?= htmlspecialchars($purchase['shipping_cost'] ?? '0') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Additional notes..."><?= htmlspecialchars($purchase['notes'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a href="/purchases" class="btn btn-outline">Cancel</a>
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Purchase' : 'Create Purchase' ?></button>
    </div>
</form>

<script>
    window.productList = <?= json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    window.isMobileMode = <?= $isMobile ? 'true' : 'false' ?>;

    document.addEventListener('DOMContentLoaded', function() {
        // Add first item row automatically
        PurchaseItems.addItem();

        <?php if ($isMobile): ?>
        // Override addItem to include IMEI tracking
        const origAddItem = PurchaseItems.addItem.bind(PurchaseItems);
        const origRemoveItem = PurchaseItems.removeItem.bind(PurchaseItems);
        const origOnProductChange = PurchaseItems.onProductChange.bind(PurchaseItems);

        PurchaseItems.onProductChange = function(select, id) {
            origOnProductChange(select, id);
            updateImeiEntries();
        };

        PurchaseItems.removeItem = function(id) {
            origRemoveItem(id);
            updateImeiEntries();
        };

        function updateImeiEntries() {
            const section = document.getElementById('imei-entry-section');
            const container = document.getElementById('imei-entries');
            if (!section || !container) return;

            container.innerHTML = '';
            let hasMobile = false;

            document.querySelectorAll('#purchase-items tr').forEach(function(row) {
                const select = row.querySelector('select[name$="[product_id]"]');
                if (!select || !select.value) return;

                const product = window.productList.find(function(p) { return p.id == select.value; });
                if (!product || product.product_type !== 'mobile') return;

                hasMobile = true;
                const qty = parseInt(row.querySelector('[name$="[quantity]"]').value) || 0;
                const itemId = row.id.replace('purchase-item-', '');

                const div = document.createElement('div');
                div.style.marginBottom = '10px';
                div.innerHTML = '<label class="form-label">' +
                    PurchaseItems.escapeHtml(product.name) + ' (Qty: ' + qty + ')</label>' +
                    '<textarea name="items[' + itemId + '][imei_numbers]" class="form-control" rows="3" ' +
                    'placeholder="Enter ' + qty + ' IMEI number(s), one per line"></textarea>';
                container.appendChild(div);
            });

            section.style.display = hasMobile ? '' : 'none';
        }

        // Attach escapeHtml helper to PurchaseItems if not already present
        if (!PurchaseItems.escapeHtml) {
            PurchaseItems.escapeHtml = function(str) {
                var div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            };
        }

        // Also update IMEI entries when quantity changes
        document.getElementById('purchase-items').addEventListener('change', function(e) {
            if (e.target.name && e.target.name.indexOf('[quantity]') !== -1) {
                updateImeiEntries();
            }
        });
        <?php endif; ?>
    });
</script>
