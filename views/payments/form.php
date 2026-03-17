<?php
$payment = $payment ?? [];
$suppliers = $suppliers ?? [];
$errors = $errors ?? [];
$isEdit = !empty($payment['id']);
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Payment' : 'New Payment' ?></h1>
        <a href="/payments" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Payments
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
            <form method="POST" action="<?= $isEdit ? '/payments/update/' . (int)$payment['id'] : '/payments/store' ?>">
                <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" id="payment_date" class="form-control" required
                               value="<?= htmlspecialchars($payment['payment_date'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="payment_type" class="form-label">Payment Type <span class="text-danger">*</span></label>
                        <select name="payment_type" id="payment_type" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            <option value="supplier_payment" <?= ($payment['payment_type'] ?? '') === 'supplier_payment' ? 'selected' : '' ?>>Supplier Payment</option>
                            <option value="expense" <?= ($payment['payment_type'] ?? '') === 'expense' ? 'selected' : '' ?>>Expense</option>
                            <option value="salary" <?= ($payment['payment_type'] ?? '') === 'salary' ? 'selected' : '' ?>>Salary</option>
                            <option value="other" <?= ($payment['payment_type'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="supplier_id" class="form-label">Supplier</label>
                        <select name="supplier_id" id="supplier_id" class="form-select">
                            <option value="">-- Select Supplier --</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?= (int)$supplier['id'] ?>" <?= ((int)($payment['supplier_id'] ?? 0)) === (int)$supplier['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($supplier['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="amount" class="form-control" step="0.01" min="0.01" required
                               value="<?= htmlspecialchars($payment['amount'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" id="payment_method" class="form-select" required>
                            <option value="">-- Select Method --</option>
                            <option value="cash" <?= ($payment['payment_method'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="card" <?= ($payment['payment_method'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
                            <option value="upi" <?= ($payment['payment_method'] ?? '') === 'upi' ? 'selected' : '' ?>>UPI</option>
                            <option value="bank_transfer" <?= ($payment['payment_method'] ?? '') === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                            <option value="cheque" <?= ($payment['payment_method'] ?? '') === 'cheque' ? 'selected' : '' ?>>Cheque</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="reference_number" class="form-label">Reference Number</label>
                        <input type="text" name="reference_number" id="reference_number" class="form-control"
                               value="<?= htmlspecialchars($payment['reference_number'] ?? '') ?>" placeholder="Cheque/Transaction number">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Optional notes..."><?= htmlspecialchars($payment['notes'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update Payment' : 'Save Payment' ?>
                    </button>
                    <a href="/payments" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
