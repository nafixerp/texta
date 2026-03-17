<?php
$receipt = $receipt ?? [];
$customers = $customers ?? [];
$errors = $errors ?? [];
$isEdit = !empty($receipt['id']);
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Receipt' : 'New Receipt' ?></h1>
        <a href="/receipts" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Receipts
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
            <form method="POST" action="<?= $isEdit ? '/receipts/update/' . (int)$receipt['id'] : '/receipts/store' ?>">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="receipt_date" class="form-label">Receipt Date <span class="text-danger">*</span></label>
                        <input type="date" name="receipt_date" id="receipt_date" class="form-control" required
                               value="<?= htmlspecialchars($receipt['receipt_date'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="receipt_type" class="form-label">Receipt Type <span class="text-danger">*</span></label>
                        <select name="receipt_type" id="receipt_type" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            <option value="customer_payment" <?= ($receipt['receipt_type'] ?? '') === 'customer_payment' ? 'selected' : '' ?>>Customer Payment</option>
                            <option value="advance" <?= ($receipt['receipt_type'] ?? '') === 'advance' ? 'selected' : '' ?>>Advance</option>
                            <option value="other" <?= ($receipt['receipt_type'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="customer_id" class="form-label">Customer</label>
                        <select name="customer_id" id="customer_id" class="form-select">
                            <option value="">-- Select Customer --</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= (int)$customer['id'] ?>" <?= ((int)($receipt['customer_id'] ?? 0)) === (int)$customer['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($customer['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="amount" class="form-control" step="0.01" min="0.01" required
                               value="<?= htmlspecialchars($receipt['amount'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" id="payment_method" class="form-select" required>
                            <option value="">-- Select Method --</option>
                            <option value="cash" <?= ($receipt['payment_method'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="card" <?= ($receipt['payment_method'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
                            <option value="upi" <?= ($receipt['payment_method'] ?? '') === 'upi' ? 'selected' : '' ?>>UPI</option>
                            <option value="bank_transfer" <?= ($receipt['payment_method'] ?? '') === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                            <option value="cheque" <?= ($receipt['payment_method'] ?? '') === 'cheque' ? 'selected' : '' ?>>Cheque</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="reference_number" class="form-label">Reference Number</label>
                        <input type="text" name="reference_number" id="reference_number" class="form-control"
                               value="<?= htmlspecialchars($receipt['reference_number'] ?? '') ?>" placeholder="Cheque/Transaction number">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Optional notes..."><?= htmlspecialchars($receipt['notes'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update Receipt' : 'Save Receipt' ?>
                    </button>
                    <a href="/receipts" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
