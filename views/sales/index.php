<?php
/**
 * Sales List
 */
use App\Helpers\Helper;

$pageTitle = 'Sales';
$sales = $sales ?? [];
$pagination = $pagination ?? [];
$filters = $filters ?? [];

$dateFrom = htmlspecialchars($filters['date_from'] ?? '');
$dateTo = htmlspecialchars($filters['date_to'] ?? '');
$saleType = $filters['sale_type'] ?? '';
$paymentStatus = $filters['payment_status'] ?? '';
?>

<div class="card">
    <div class="card-header">
        <h3>Sales List</h3>
        <div class="btn-group">
            <a href="/pos" class="btn btn-primary">New Retail Sale</a>
            <a href="/wholesale/create" class="btn btn-info">New Wholesale Sale</a>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="/sales" class="mb-2">
            <div class="form-row" style="align-items:end">
                <div class="form-group mb-0">
                    <label>Date From</label>
                    <input type="date" name="date_from" class="form-control" value="<?= $dateFrom ?>">
                </div>
                <div class="form-group mb-0">
                    <label>Date To</label>
                    <input type="date" name="date_to" class="form-control" value="<?= $dateTo ?>">
                </div>
                <div class="form-group mb-0">
                    <label>Sale Type</label>
                    <select name="sale_type" class="form-control">
                        <option value="">All Types</option>
                        <option value="retail" <?= $saleType === 'retail' ? 'selected' : '' ?>>Retail</option>
                        <option value="wholesale" <?= $saleType === 'wholesale' ? 'selected' : '' ?>>Wholesale</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label>Payment Status</label>
                    <select name="payment_status" class="form-control">
                        <option value="">All Status</option>
                        <option value="paid" <?= $paymentStatus === 'paid' ? 'selected' : '' ?>>Paid</option>
                        <option value="partial" <?= $paymentStatus === 'partial' ? 'selected' : '' ?>>Partial</option>
                        <option value="unpaid" <?= $paymentStatus === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="/sales" class="btn btn-outline">Reset</a>
                </div>
            </div>
        </form>

        <!-- Sales Table -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Items</th>
                        <th class="text-right">Total</th>
                        <th class="text-right">Paid</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted" style="padding:30px">
                                No sales found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td>
                                    <a href="/sales/<?= (int)$sale['id'] ?>" class="fw-bold">
                                        <?= htmlspecialchars($sale['invoice_number'] ?? '') ?>
                                    </a>
                                </td>
                                <td><?= Helper::formatDate($sale['sale_date'] ?? $sale['created_at'] ?? '') ?></td>
                                <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in') ?></td>
                                <td>
                                    <?php if (($sale['sale_type'] ?? '') === 'wholesale'): ?>
                                        <span class="badge badge-info">Wholesale</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Retail</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int)($sale['item_count'] ?? 0) ?></td>
                                <td class="text-right fw-bold"><?= Helper::formatCurrency($sale['total_amount'] ?? 0) ?></td>
                                <td class="text-right"><?= Helper::formatCurrency($sale['paid_amount'] ?? 0) ?></td>
                                <td>
                                    <?php
                                    $status = $sale['payment_status'] ?? 'unpaid';
                                    $badgeClass = match($status) {
                                        'paid' => 'badge-success',
                                        'partial' => 'badge-warning',
                                        default => 'badge-danger',
                                    };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                                </td>
                                <td>
                                    <a href="/sales/<?= (int)$sale['id'] ?>" class="btn btn-sm btn-outline">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (!empty($pagination) && ($pagination['total_pages'] ?? 1) > 1): ?>
            <div class="pagination">
                <?php if ($pagination['has_prev']): ?>
                    <a href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] - 1])) ?>">
                        &laquo; Prev
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <?php if ($i === $pagination['current_page']): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?<?= http_build_query(array_merge($filters, ['page' => $i])) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($pagination['has_next']): ?>
                    <a href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] + 1])) ?>">
                        Next &raquo;
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
