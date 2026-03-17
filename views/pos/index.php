<?php
/**
 * POS Billing Screen
 */
use App\Helpers\Helper;

$pageTitle = 'Point of Sale';
$products = $products ?? [];
$customers = $customers ?? [];
?>

<div class="pos-layout">
    <!-- Products Area -->
    <div class="pos-products">
        <!-- Barcode Scanner -->
        <div class="pos-barcode-input">
            <input
                type="text"
                id="barcode-input"
                class="form-control"
                placeholder="Scan barcode or enter code..."
                autofocus
            >
        </div>

        <!-- Product Search -->
        <div class="search-bar mb-2">
            <input
                type="text"
                id="product-search"
                class="form-control"
                placeholder="Search products by name or code..."
                style="max-width:100%"
            >
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="product-grid">
            <!-- Rendered by POS.init() -->
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="pos-cart">
        <div class="pos-cart-header">
            Cart (<span id="cart-count">0</span> items)
        </div>

        <!-- Cart Items -->
        <div class="pos-cart-items" id="cart-items">
            <div style="text-align:center;padding:40px;color:#94a3b8">No items in cart</div>
        </div>

        <!-- Cart Footer -->
        <div class="pos-cart-footer">
            <!-- Customer Selection -->
            <div class="form-group mb-1">
                <label for="customer-select">Customer</label>
                <select id="customer-select" class="form-control">
                    <option value="">Walk-in Customer</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= (int)$customer['id'] ?>">
                            <?= htmlspecialchars($customer['name']) ?>
                            <?php if (!empty($customer['phone'])): ?>
                                - <?= htmlspecialchars($customer['phone']) ?>
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Totals -->
            <div class="pos-totals">
                <div class="pos-total-row">
                    <span>Subtotal</span>
                    <span id="cart-subtotal"><?= Helper::formatCurrency(0) ?></span>
                </div>
                <div class="pos-total-row">
                    <span>Tax</span>
                    <span id="cart-tax"><?= Helper::formatCurrency(0) ?></span>
                </div>
                <div class="pos-total-row">
                    <span>Discount</span>
                    <span id="cart-discount"><?= Helper::formatCurrency(0) ?></span>
                </div>
                <div class="pos-total-row grand-total">
                    <span>Total</span>
                    <span id="cart-total"><?= Helper::formatCurrency(0) ?></span>
                </div>
            </div>

            <!-- Payment Buttons -->
            <div class="pos-payment-buttons">
                <button type="button" class="btn btn-success" onclick="POS.checkout('cash')">Cash</button>
                <button type="button" class="btn btn-info" onclick="POS.checkout('card')">Card</button>
                <button type="button" class="btn btn-primary" onclick="POS.checkout('upi')">UPI</button>
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token -->
<input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const products = <?= json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    POS.init(products);
});
</script>
