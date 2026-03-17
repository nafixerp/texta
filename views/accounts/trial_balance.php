<?php
/**
 * Trial Balance Report
 */
use App\Helpers\Helper;

$accounts = $accounts ?? [];
$asOfDate = $asOfDate ?? date('Y-m-d');
$totalDebit = $totalDebit ?? 0;
$totalCredit = $totalCredit ?? 0;
$pageTitle = $pageTitle ?? 'Trial Balance';
?>
<div class="page-header">
    <div class="page-header-left">
        <a href="/accounts" class="btn btn-outline">Back to Accounts</a>
    </div>
    <div class="page-header-right">
        <button onclick="window.print()" class="btn btn-secondary">Print</button>
    </div>
</div>

<div class="report-header text-center">
    <h3>Trial Balance</h3>
    <p>As of <?= Helper::formatDate($asOfDate) ?></p>
</div>

<div class="filter-bar">
    <form method="GET" action="/accounts/trial-balance" class="filter-form">
        <div class="form-group">
            <label class="form-label">As of Date</label>
            <input type="date" name="as_of_date" class="form-control" value="<?= htmlspecialchars($asOfDate) ?>">
        </div>
        <button type="submit" class="btn btn-secondary">Generate</button>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Account</th>
                <th class="text-right">Debit</th>
                <th class="text-right">Credit</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($accounts)): ?>
                <tr>
                    <td colspan="3" class="text-center">No data available.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($accounts as $account): ?>
                    <?php
                        $debit = $account['debit'] ?? 0;
                        $credit = $account['credit'] ?? 0;
                    ?>
                    <?php if ($debit > 0 || $credit > 0): ?>
                        <tr>
                            <td>
                                <a href="/accounts/ledger/<?= (int)$account['id'] ?>">
                                    <?= htmlspecialchars($account['name'] ?? '') ?>
                                </a>
                            </td>
                            <td class="text-right"><?= $debit > 0 ? Helper::formatCurrency($debit) : '-' ?></td>
                            <td class="text-right"><?= $credit > 0 ? Helper::formatCurrency($credit) : '-' ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="table-totals">
                <td><strong>Total</strong></td>
                <td class="text-right"><strong><?= Helper::formatCurrency($totalDebit) ?></strong></td>
                <td class="text-right"><strong><?= Helper::formatCurrency($totalCredit) ?></strong></td>
            </tr>
            <?php if (abs($totalDebit - $totalCredit) > 0.01): ?>
                <tr class="text-danger">
                    <td><strong>Difference</strong></td>
                    <td colspan="2" class="text-right">
                        <strong><?= Helper::formatCurrency(abs($totalDebit - $totalCredit)) ?></strong>
                    </td>
                </tr>
            <?php endif; ?>
        </tfoot>
    </table>
</div>
