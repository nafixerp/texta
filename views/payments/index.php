<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Payments</h1>
        <a href="/payments/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Payment
        </a>
    </div>

    <?php if ($message = \App\Helpers\Helper::flash('message')): ?>
        <div class="alert alert-<?= \App\Helpers\Helper::flash('message_type') ?: 'success' ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Payment #</th>
                            <th>Date</th>
                            <th>Supplier / Payee</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th>Method</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($payments)): ?>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= htmlspecialchars($payment['payment_number'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($payment['payment_date'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($payment['supplier_name'] ?? $payment['payee_name'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-<?= match($payment['payment_type'] ?? '') {
                                            'supplier_payment' => 'primary',
                                            'expense' => 'warning',
                                            'salary' => 'info',
                                            'other' => 'secondary',
                                            default => 'light text-dark'
                                        } ?>">
                                            <?= ucfirst(str_replace('_', ' ', htmlspecialchars($payment['payment_type'] ?? ''))) ?>
                                        </span>
                                    </td>
                                    <td class="text-end"><?= \App\Helpers\Helper::formatCurrency((float)($payment['amount'] ?? 0)) ?></td>
                                    <td><?= ucfirst(str_replace('_', ' ', htmlspecialchars($payment['payment_method'] ?? ''))) ?></td>
                                    <td class="text-center">
                                        <a href="/payments/view/<?= (int)$payment['id'] ?>" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/payments/<?= (int)$payment['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="/payments/delete/<?= (int)$payment['id'] ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this payment?')">
                                            <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No payments found. <a href="/payments/create">Create your first payment</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="card-footer">
                <nav aria-label="Payment pagination">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= $pagination['has_prev'] ? '' : 'disabled' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>">
                                &laquo; Previous
                            </a>
                        </li>

                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <?php if ($i == 1 || $i == $pagination['total_pages'] || abs($i - $pagination['current_page']) <= 2): ?>
                                <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php elseif ($i == 2 || $i == $pagination['total_pages'] - 1): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <li class="page-item <?= $pagination['has_next'] ? '' : 'disabled' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>">
                                Next &raquo;
                            </a>
                        </li>
                    </ul>
                </nav>
                <p class="text-center text-muted small mt-2 mb-0">
                    Showing <?= $pagination['offset'] + 1 ?>-<?= min($pagination['offset'] + $pagination['per_page'], $pagination['total']) ?> of <?= $pagination['total'] ?> payments
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
