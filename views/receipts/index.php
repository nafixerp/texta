<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Receipts</h1>
        <a href="/receipts/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Receipt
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
                            <th>Receipt #</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th>Payment Method</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($receipts)): ?>
                            <?php foreach ($receipts as $receipt): ?>
                                <tr>
                                    <td><?= htmlspecialchars($receipt['receipt_number'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($receipt['receipt_date'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($receipt['customer_name'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-<?= match($receipt['receipt_type'] ?? '') {
                                            'customer_payment' => 'primary',
                                            'advance' => 'info',
                                            'other' => 'secondary',
                                            default => 'light text-dark'
                                        } ?>">
                                            <?= ucfirst(str_replace('_', ' ', htmlspecialchars($receipt['receipt_type'] ?? ''))) ?>
                                        </span>
                                    </td>
                                    <td class="text-end"><?= \App\Helpers\Helper::formatCurrency((float)($receipt['amount'] ?? 0)) ?></td>
                                    <td><?= ucfirst(str_replace('_', ' ', htmlspecialchars($receipt['payment_method'] ?? ''))) ?></td>
                                    <td class="text-center">
                                        <a href="/receipts/view/<?= (int)$receipt['id'] ?>" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="/receipts/<?= (int)$receipt['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="/receipts/delete/<?= (int)$receipt['id'] ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this receipt?')">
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
                                    No receipts found. <a href="/receipts/create">Create your first receipt</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="card-footer">
                <nav aria-label="Receipt pagination">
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
                    Showing <?= $pagination['offset'] + 1 ?>-<?= min($pagination['offset'] + $pagination['per_page'], $pagination['total']) ?> of <?= $pagination['total'] ?> receipts
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
