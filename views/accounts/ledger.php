<?php
/**
 * Ledger Detail View
 */
use App\Helpers\Helper;

$ledger = $ledger ?? [];
$transactions = $transactions ?? [];
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$pageTitle = $pageTitle ?? 'Ledger';
?>
<div class="page-header">
    <div class="page-header-left">
        <a href="/accounts" class="btn btn-outline">Back to Chart of Accounts</a>
    </div>
    <div class="page-header-right">
        <button onclick="window.print()" class="btn btn-secondary">Print</button>
    </div>
</div>

<div class="ledger-header">
    <div class="ledger-info">
        <h3><?= htmlspecialchars($ledger['name'] ?? '') ?></h3>
        <div class="ledger-meta">
            <?php if (!empty($ledger['code'])): ?>
                <span class="meta-item">Code: <strong><?= htmlspecialchars($ledger['code']) ?></strong></span>
            <?php endif; ?>
            <span class="meta-item">Group: <strong><?= htmlspecialchars($ledger['group_name'] ?? '-') ?></strong></span>
            <span class="meta-item">Nature: <strong><?= htmlspecialchars(ucfirst($ledger['nature'] ?? '-')) ?></strong></span>
        </div>
    </div>
    <div class="ledger-balance">
        <div class="balance-card">
            <span class="balance-label">Opening Balance</span>
            <span class="balance-amount"><?= Helper::formatCurrency($ledger['opening_balance'] ?? 0) ?></span>
        </div>
        <div class="balance-card">
            <span class="balance-label">Current Balance</span>
            <span class="balance-amount">
                <?php $balance = $ledger['balance'] ?? 0; ?>
                <?= Helper::formatCurrency(abs($balance)) ?>
                <?= $balance > 0 ? 'Dr' : ($balance < 0 ? 'Cr' : '') ?>
            </span>
        </div>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="/accounts/ledger/<?= (int)$ledger['id'] ?>" class="filter-form">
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
            <a href="/accounts/ledger/<?= (int)$ledger['id'] ?>" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Voucher</th>
                <th>Narration</th>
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
                <?php foreach ($transactions as $txn): ?>
                    <?php
                        $debit = $txn['debit'] ?? 0;
                        $credit = $txn['credit'] ?? 0;
                        $txnBalance = $txn['balance'] ?? 0;
                    ?>
                    <tr>
                        <td><?= Helper::formatDate($txn['date'] ?? '') ?></td>
                        <td>
                            <?php if (!empty($txn['voucher_url'])): ?>
                                <a href="<?= htmlspecialchars($txn['voucher_url']) ?>"><?= htmlspecialchars($txn['voucher'] ?? '') ?></a>
                            <?php else: ?>
                                <?= htmlspecialchars($txn['voucher'] ?? '-') ?>
                            <?php endif; ?>
                            <?php if (!empty($txn['voucher_type'])): ?>
                                <span class="badge badge-secondary"><?= htmlspecialchars($txn['voucher_type']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($txn['narration'] ?? '-') ?></td>
                        <td class="text-right"><?= $debit > 0 ? Helper::formatCurrency($debit) : '-' ?></td>
                        <td class="text-right"><?= $credit > 0 ? Helper::formatCurrency($credit) : '-' ?></td>
                        <td class="text-right">
                            <span class="<?= $txnBalance < 0 ? 'text-danger' : '' ?>">
                                <?= Helper::formatCurrency(abs($txnBalance)) ?>
                                <?= $txnBalance > 0 ? 'Dr' : ($txnBalance < 0 ? 'Cr' : '') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($transactions)): ?>
        <tfoot>
            <tr class="table-totals">
                <td colspan="3" class="text-right"><strong>Totals</strong></td>
                <td class="text-right"><strong><?= Helper::formatCurrency($totalDebit ?? 0) ?></strong></td>
                <td class="text-right"><strong><?= Helper::formatCurrency($totalCredit ?? 0) ?></strong></td>
                <td class="text-right">
                    <strong>
                        <?php $closingBalance = $closingBalance ?? 0; ?>
                        <?= Helper::formatCurrency(abs($closingBalance)) ?>
                        <?= $closingBalance > 0 ? 'Dr' : ($closingBalance < 0 ? 'Cr' : '') ?>
                    </strong>
                </td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>
</div>
