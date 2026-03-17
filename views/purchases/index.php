<?php
/**
 * Purchase List
 */
use App\Helpers\Helper;

$purchases = $purchases ?? [];
$pagination = $pagination ?? [];
$filters = $filters ?? [];
?>
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3>Purchases</h3>
    <a href="/purchases/create" class="btn btn-primary">+ New Purchase</a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px;padding:15px">
    <form method="GET" action="/purchases" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap">
        <div class="form-group" style="flex:1;min-width:150px">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Purchase#, Reference..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
        </div>
        <div class="form-group" style="flex:1;min-width:150px">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="ordered" <?= ($filters['status'] ?? '') === 'ordered' ? 'selected' : '' ?>>Ordered</option>
                <option value="received" <?= ($filters['status'] ?? '') === 'received' ? 'selected' : '' ?>>Received</option>
                <option value="partial" <?= ($filters['status'] ?? '') === 'partial' ? 'selected' : '' ?>>Partial</option>
                <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        <div class="form-group" style="flex:1;min-width:150px">
            <label class="form-label">Payment Status</label>
            <select name="payment_status" class="form-control">
                <option value="">All</option>
                <option value="paid" <?= ($filters['payment_status'] ?? '') === 'paid' ? 'selected' : '' ?>>Paid</option>
                <option value="partial" <?= ($filters['payment_status'] ?? '') === 'partial' ? 'selected' : '' ?>>Partial</option>
                <option value="unpaid" <?= ($filters['payment_status'] ?? '') === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
            </select>
        </div>
        <div class="form-group" style="min-width:120px">
            <label class="form-label">From</label>
            <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>">
        </div>
        <div class="form-group" style="min-width:120px">
            <label class="form-label">To</label>
            <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="/purchases" class="btn btn-outline">Reset</a>
    </form>
</div>

<!-- Purchase Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Purchase #</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($purchases)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:40px;color:#94a3b8">No purchases found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($purchases as $purchase): ?>
                        <tr>
                            <td>
                                <a href="/purchases/<?= (int)$purchase['id'] ?>" style="font-weight:500">
                                    <?= htmlspecialchars($purchase['purchase_number'] ?? '') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars(Helper::formatDate($purchase['purchase_date'] ?? '')) ?></td>
                            <td><?= htmlspecialchars($purchase['supplier_name'] ?? '') ?></td>
                            <td>
                                <?php
                                    $status = $purchase['status'] ?? 'ordered';
                                    $statusColors = [
                                        'ordered'   => '#3b82f6',
                                        'received'  => '#22c55e',
                                        'partial'   => '#f59e0b',
                                        'cancelled' => '#ef4444',
                                    ];
                                    $color = $statusColors[$status] ?? '#94a3b8';
                                ?>
                                <span class="badge" style="background:<?= $color ?>;color:#fff;padding:4px 10px;border-radius:12px;font-size:12px">
                                    <?= htmlspecialchars(ucfirst($status)) ?>
                                </span>
                            </td>
                            <td><?= Helper::formatCurrency((float)($purchase['total_amount'] ?? 0)) ?></td>
                            <td><?= Helper::formatCurrency((float)($purchase['paid_amount'] ?? 0)) ?></td>
                            <td>
                                <?php
                                    $pStatus = $purchase['payment_status'] ?? 'unpaid';
                                    $pColors = [
                                        'paid'    => '#22c55e',
                                        'partial' => '#f59e0b',
                                        'unpaid'  => '#ef4444',
                                    ];
                                    $pColor = $pColors[$pStatus] ?? '#94a3b8';
                                ?>
                                <span class="badge" style="background:<?= $pColor ?>;color:#fff;padding:4px 10px;border-radius:12px;font-size:12px">
                                    <?= htmlspecialchars(ucfirst($pStatus)) ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:5px">
                                    <a href="/purchases/<?= (int)$purchase['id'] ?>" class="btn btn-sm btn-outline" title="View">View</a>
                                    <?php if ($status === 'ordered' || $status === 'partial'): ?>
                                        <a href="/purchases/<?= (int)$purchase['id'] ?>/receive" class="btn btn-sm btn-primary" title="Receive">Receive</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
        <div class="pagination" style="display:flex;justify-content:center;gap:5px;padding:20px">
            <?php if ($pagination['has_prev']): ?>
                <a href="?page=<?= $pagination['current_page'] - 1 ?>" class="btn btn-sm btn-outline">&laquo; Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                <?php if ($i === $pagination['current_page']): ?>
                    <span class="btn btn-sm btn-primary"><?= $i ?></span>
                <?php elseif ($i <= 3 || $i > $pagination['total_pages'] - 3 || abs($i - $pagination['current_page']) <= 2): ?>
                    <a href="?page=<?= $i ?>" class="btn btn-sm btn-outline"><?= $i ?></a>
                <?php elseif ($i === 4 || $i === $pagination['total_pages'] - 3): ?>
                    <span style="padding:5px">...</span>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($pagination['has_next']): ?>
                <a href="?page=<?= $pagination['current_page'] + 1 ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
