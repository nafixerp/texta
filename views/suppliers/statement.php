<?php
/**
 * Supplier Statement
 */
use App\Helpers\Helper;

$supplier = $supplier ?? [];
$transactions = $transactions ?? [];
$outstanding = $outstanding ?? 0;
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$pageTitle = $pageTitle ?? 'Supplier Statement';
?>
<div class="page-header">
    <div class="page-header-left">
        <a href="/suppliers" class="btn btn-outline">Back to Suppliers</a>
    </div>
    <div class="page-header-right">
        <button onclick="window.print()" class="btn btn-secondary">Print</button>
    </div>
</div>

<div class="statement-header">
    <div class="statement-info">
        <h3><?= htmlspecialchars($supplier['name'] ?? '') ?></h3>
        <div class="statement-details">
            <?php if (!empty($supplier['contact_person'])): ?>
                <span>Contact: <?= htmlspecialchars($supplier['contact_person']) ?></span>
            <?php endif; ?>
            <?php if (!empty($supplier['phone'])): ?>
                <span>Phone: <?= htmlspecialchars($supplier['phone']) ?></span>
            <?php endif; ?>
            <?php if (!empty($supplier['email'])): ?>
                <span>Email: <?= htmlspecialchars($supplier['email']) ?></span>
            <?php endif; ?>
            <?php if (!empty($supplier['address'])): ?>
                <span>Address: <?= htmlspecialchars($supplier['address']) ?>
                    <?= !empty($supplier['city']) ? ', ' . htmlspecialchars($supplier['city']) : '' ?>
                    <?= !empty($supplier['state']) ? ', ' . htmlspecialchars($supplier['state']) : '' ?>
                </span>
            <?php endif; ?>
            <?php if (!empty($supplier['gst_number'])): ?>
                <span>GST: <?= htmlspecialchars($supplier['gst_number']) ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div class="statement-balance">
        <div class="balance-card <?= $outstanding > 0 ? 'balance-due' : 'balance-clear' ?>">
            <span class="balance-label">Outstanding Balance</span>
            <span class="balance-amount"><?= Helper::formatCurrency($outstanding) ?></span>
        </div>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="/suppliers/<?= (int)$supplier['id'] ?>/statement" class="filter-form">
        <div class="form-group">
            <label class="form-label">From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="form-group">
            <label class="form-label">To Date</label>
            <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <?php if ($dateFrom || $dateTo): ?>
            <a href="/suppliers/<?= (int)$supplier['id'] ?>/statement" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Reference</th>
                <th class="text-right">Debit</th>
                <th class="text-right">Credit</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="6" class="text-center">No transactions found.</td>
                </tr>
            <?php else: ?>
                <?php $runningBalance = 0; ?>
                <?php foreach ($transactions as $txn): ?>
                    <?php
                        $debit = $txn['debit'] ?? 0;
                        $credit = $txn['credit'] ?? 0;
                        $runningBalance = $txn['balance'] ?? ($runningBalance + $debit - $credit);
                    ?>
                    <tr>
                        <td><?= Helper::formatDate($txn['date'] ?? '') ?></td>
                        <td>
                            <span class="badge badge-<?= ($txn['type'] ?? '') === 'purchase' ? 'primary' : 'secondary' ?>">
                                <?= htmlspecialchars(ucfirst($txn['type'] ?? '')) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($txn['reference_url'])): ?>
                                <a href="<?= htmlspecialchars($txn['reference_url']) ?>"><?= htmlspecialchars($txn['reference'] ?? '') ?></a>
                            <?php else: ?>
                                <?= htmlspecialchars($txn['reference'] ?? '-') ?>
                            <?php endif; ?>
                        </td>
                        <td class="text-right"><?= $debit > 0 ? Helper::formatCurrency($debit) : '-' ?></td>
                        <td class="text-right"><?= $credit > 0 ? Helper::formatCurrency($credit) : '-' ?></td>
                        <td class="text-right">
                            <span class="<?= $runningBalance > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= Helper::formatCurrency(abs($runningBalance)) ?>
                                <?= $runningBalance > 0 ? 'Dr' : ($runningBalance < 0 ? 'Cr' : '') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
