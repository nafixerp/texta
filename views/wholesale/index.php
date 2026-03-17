<?php
/**
 * Wholesale Billing Form
 */
use App\Helpers\Helper;

$pageTitle = 'Wholesale Billing';
$customers = $customers ?? [];
$products = $products ?? [];
?>

<form method="POST" action="/wholesale/store" data-validate>
    <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

    <div class="card">
        <div class="card-header">
            <h3>New Wholesale Invoice</h3>
            <a href="/sales" class="btn btn-outline">Back to Sales</a>
        </div>
        <div class="card-body">
            <!-- Customer & Invoice Details -->
            <div class="form-row mb-2">
                <div class="form-group">
                    <label for="customer_id">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-control" required>
                        <option value="">Select Wholesale Customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <?php if (($customer['customer_type'] ?? '') === 'wholesale'): ?>
                                <option value="<?= (int)$customer['id'] ?>">
                                    <?= htmlspecialchars($customer['name']) ?>
                                    <?php if (!empty($customer['phone'])): ?>
                                        - <?= htmlspecialchars($customer['phone']) ?>
                                    <?php endif; ?>
                                    <?php if (!empty($customer['gstin'])): ?>
                                        (<?= htmlspecialchars($customer['gstin']) ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sale_date">Invoice Date <span class="text-danger">*</span></label>
                    <input type="date" name="sale_date" id="sale_date" class="form-control"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select name="payment_method" id="payment_method" class="form-control">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="upi">UPI</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="credit">Credit</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="credit_days">Credit Terms (Days)</label>
                    <input type="number" name="credit_days" id="credit_days" class="form-control"
                           value="0" min="0" placeholder="0 for immediate">
                </div>
            </div>

            <!-- Items Table -->
            <h4 style="font-size:14px;font-weight:600;margin-bottom:12px">Invoice Items</h4>
            <div class="table-responsive mb-2">
                <table>
                    <thead>
                        <tr>
                            <th style="min-width:200px">Product</th>
                            <th style="min-width:140px">Variant</th>
                            <th style="width:90px">Qty</th>
                            <th style="width:120px">Unit Price</th>
                            <th style="width:90px">Tax %</th>
                            <th style="width:100px">Discount</th>
                            <th style="width:120px" class="text-right">Total</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="wholesale-items">
                        <!-- Rows added by JS -->
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn btn-outline mb-2" onclick="WholesaleItems.addItem()">
                + Add Item
            </button>

            <!-- Totals -->
            <div style="display:flex;justify-content:flex-end">
                <div style="width:300px">
                    <div class="pos-total-row">
                        <span>Subtotal</span>
                        <span id="wholesale-subtotal"><?= Helper::formatCurrency(0) ?></span>
                    </div>
                    <div class="pos-total-row">
                        <span>Tax</span>
                        <span id="wholesale-tax"><?= Helper::formatCurrency(0) ?></span>
                    </div>
                    <div class="pos-total-row">
                        <span>Discount</span>
                        <span id="wholesale-discount"><?= Helper::formatCurrency(0) ?></span>
                    </div>
                    <div class="pos-total-row grand-total">
                        <span>Grand Total</span>
                        <span id="wholesale-total"><?= Helper::formatCurrency(0) ?></span>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="form-group mt-2">
                <label for="notes">Notes</label>
                <textarea name="notes" id="notes" class="form-control" rows="2"
                          placeholder="Optional notes..."></textarea>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-lg">Create Wholesale Invoice</button>
        </div>
    </div>
</form>

<script>
window.productList = <?= json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

const WholesaleItems = {
    counter: 0,

    addItem() {
        this.counter++;
        const tbody = document.getElementById('wholesale-items');
        if (!tbody) return;

        const row = document.createElement('tr');
        row.id = 'wholesale-item-' + this.counter;
        const c = this.counter;
        row.innerHTML = `
            <td>
                <select name="items[${c}][product_id]" class="form-control" required onchange="WholesaleItems.onProductChange(this, ${c})">
                    <option value="">Select Product</option>
                    ${window.productList.map(p =>
                        `<option value="${p.id}" data-price="${p.selling_price || 0}" data-tax="${p.tax_rate || 0}">${WholesaleItems.escapeHtml(p.name)}${p.product_code ? ' [' + p.product_code + ']' : ''}</option>`
                    ).join('')}
                </select>
            </td>
            <td>
                <select name="items[${c}][variant_id]" class="form-control" id="wholesale-variant-${c}">
                    <option value="">-</option>
                </select>
            </td>
            <td><input type="number" name="items[${c}][quantity]" class="form-control" value="1" min="1" required onchange="WholesaleItems.calcRow(${c})"></td>
            <td><input type="number" name="items[${c}][unit_price]" class="form-control" step="0.01" value="0" required onchange="WholesaleItems.calcRow(${c})"></td>
            <td><input type="number" name="items[${c}][tax_rate]" class="form-control" step="0.01" value="0" onchange="WholesaleItems.calcRow(${c})"></td>
            <td><input type="number" name="items[${c}][discount]" class="form-control" step="0.01" value="0" onchange="WholesaleItems.calcRow(${c})"></td>
            <td class="text-right"><span id="wholesale-row-total-${c}">0.00</span></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="WholesaleItems.removeItem(${c})">X</button></td>
        `;

        tbody.appendChild(row);
    },

    removeItem(id) {
        document.getElementById('wholesale-item-' + id)?.remove();
        this.calcTotals();
    },

    onProductChange(select, id) {
        const opt = select.options[select.selectedIndex];
        const row = document.getElementById('wholesale-item-' + id);
        if (!row) return;
        const priceInput = row.querySelector('[name$="[unit_price]"]');
        const taxInput = row.querySelector('[name$="[tax_rate]"]');
        if (opt.dataset.price) priceInput.value = opt.dataset.price;
        if (opt.dataset.tax) taxInput.value = opt.dataset.tax;

        // Fetch variants for selected product
        const productId = select.value;
        const variantSelect = document.getElementById('wholesale-variant-' + id);
        variantSelect.innerHTML = '<option value="">-</option>';
        if (productId) {
            fetch('/products/' + productId + '/variants')
                .then(r => r.json())
                .then(data => {
                    if (data.variants) {
                        data.variants.forEach(v => {
                            const o = document.createElement('option');
                            o.value = v.id;
                            o.textContent = v.label;
                            if (v.selling_price) o.dataset.price = v.selling_price;
                            variantSelect.appendChild(o);
                        });
                    }
                })
                .catch(() => {});
        }

        this.calcRow(id);
    },

    calcRow(id) {
        const row = document.getElementById('wholesale-item-' + id);
        if (!row) return;
        const qty = parseFloat(row.querySelector('[name$="[quantity]"]').value) || 0;
        const price = parseFloat(row.querySelector('[name$="[unit_price]"]').value) || 0;
        const tax = parseFloat(row.querySelector('[name$="[tax_rate]"]').value) || 0;
        const disc = parseFloat(row.querySelector('[name$="[discount]"]').value) || 0;
        const subtotal = qty * price - disc;
        const taxAmt = subtotal * tax / 100;
        const total = subtotal + taxAmt;
        document.getElementById('wholesale-row-total-' + id).textContent = total.toFixed(2);
        this.calcTotals();
    },

    calcTotals() {
        let subtotal = 0, taxTotal = 0, discTotal = 0;
        document.querySelectorAll('#wholesale-items tr').forEach(row => {
            const qty = parseFloat(row.querySelector('[name$="[quantity]"]')?.value) || 0;
            const price = parseFloat(row.querySelector('[name$="[unit_price]"]')?.value) || 0;
            const tax = parseFloat(row.querySelector('[name$="[tax_rate]"]')?.value) || 0;
            const disc = parseFloat(row.querySelector('[name$="[discount]"]')?.value) || 0;
            const rowSub = qty * price - disc;
            subtotal += rowSub;
            taxTotal += rowSub * tax / 100;
            discTotal += disc;
        });
        const el = (id) => document.getElementById(id);
        if (el('wholesale-subtotal')) el('wholesale-subtotal').textContent = App.formatCurrency(subtotal);
        if (el('wholesale-tax')) el('wholesale-tax').textContent = App.formatCurrency(taxTotal);
        if (el('wholesale-discount')) el('wholesale-discount').textContent = App.formatCurrency(discTotal);
        if (el('wholesale-total')) el('wholesale-total').textContent = App.formatCurrency(subtotal + taxTotal);
    },

    escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str || '';
        return div.innerHTML;
    }
};

// Add one empty row on load
document.addEventListener('DOMContentLoaded', function() {
    WholesaleItems.addItem();
});
</script>
