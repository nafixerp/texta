<?php
$sale = $sale ?? null;
$saleItems = $saleItems ?? [];
$errors = $errors ?? [];
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Sales Return</h1>
        <a href="/returns/sales" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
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

    <?php if ($message = \App\Helpers\Helper::flash('message')): ?>
        <div class="alert alert-<?= \App\Helpers\Helper::flash('message_type') ?: 'success' ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search Invoice -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Search Sale Invoice</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="/returns/sales/create" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="invoice_number" class="form-label">Invoice Number</label>
                    <input type="text" name="invoice_number" id="invoice_number" class="form-control"
                           placeholder="Enter invoice number..." value="<?= htmlspecialchars($_GET['invoice_number'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sale Details & Return Form -->
    <?php if ($sale): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Invoice: <?= htmlspecialchars($sale['invoice_number'] ?? '') ?></h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Date:</strong> <?= htmlspecialchars($sale['sale_date'] ?? '') ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Customer:</strong> <?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in') ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Total:</strong> <?= \App\Helpers\Helper::formatCurrency((float)($sale['total_amount'] ?? 0)) ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Payment:</strong> <?= ucfirst(htmlspecialchars($sale['payment_method'] ?? '')) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Select Items to Return</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/returns/sales/store">
                    <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">
                    <input type="hidden" name="sale_id" value="<?= (int)$sale['id'] ?>">

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px;">
                                        <input type="checkbox" id="select_all" class="form-check-input">
                                    </th>
                                    <th>Product</th>
                                    <th class="text-center">Sold Qty</th>
                                    <th class="text-center">Already Returned</th>
                                    <th class="text-center" style="width: 150px;">Return Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Return Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($saleItems as $index => $item): ?>
                                    <?php
                                        $maxReturn = (int)($item['quantity'] ?? 0) - (int)($item['returned_quantity'] ?? 0);
                                    ?>
                                    <?php if ($maxReturn > 0): ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="items[<?= $index ?>][selected]" value="1" class="form-check-input item-checkbox">
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($item['product_name'] ?? '') ?>
                                                <?php if (!empty($item['variant_name'])): ?>
                                                    <br><small class="text-muted"><?= htmlspecialchars($item['variant_name']) ?></small>
                                                <?php endif; ?>
                                                <input type="hidden" name="items[<?= $index ?>][sale_item_id]" value="<?= (int)$item['id'] ?>">
                                            </td>
                                            <td class="text-center"><?= (int)$item['quantity'] ?></td>
                                            <td class="text-center"><?= (int)($item['returned_quantity'] ?? 0) ?></td>
                                            <td class="text-center">
                                                <input type="number" name="items[<?= $index ?>][return_quantity]" class="form-control form-control-sm text-center return-qty"
                                                       min="0" max="<?= $maxReturn ?>" value="0" data-price="<?= (float)($item['unit_price'] ?? 0) ?>">
                                            </td>
                                            <td class="text-end"><?= \App\Helpers\Helper::formatCurrency((float)($item['unit_price'] ?? 0)) ?></td>
                                            <td class="text-end return-amount">0.00</td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-end fw-bold">Total Return Amount:</td>
                                    <td class="text-end fw-bold" id="total_return_amount">0.00</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="reason" class="form-label">Return Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" class="form-control" rows="3" required placeholder="Reason for return..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_exchange" id="is_exchange" value="1" class="form-check-input">
                                <label for="is_exchange" class="form-check-label">This is an exchange (not a refund)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-arrow-return-left"></i> Process Sales Return
                        </button>
                        <a href="/returns/sales" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectAll = document.getElementById('select_all');
                const checkboxes = document.querySelectorAll('.item-checkbox');
                const qtyInputs = document.querySelectorAll('.return-qty');

                if (selectAll) {
                    selectAll.addEventListener('change', function() {
                        checkboxes.forEach(cb => cb.checked = this.checked);
                    });
                }

                qtyInputs.forEach(function(input) {
                    input.addEventListener('input', function() {
                        const price = parseFloat(this.dataset.price) || 0;
                        const qty = parseInt(this.value) || 0;
                        const row = this.closest('tr');
                        row.querySelector('.return-amount').textContent = (price * qty).toFixed(2);
                        updateTotal();
                    });
                });

                function updateTotal() {
                    let total = 0;
                    document.querySelectorAll('.return-amount').forEach(function(el) {
                        total += parseFloat(el.textContent) || 0;
                    });
                    document.getElementById('total_return_amount').textContent = total.toFixed(2);
                }
            });
        </script>
    <?php endif; ?>
</div>
