<?php
/**
 * Profit & Loss Report
 */
use App\Helpers\Helper;

$incomes = $incomes ?? [];
$expenses = $expenses ?? [];
$totalIncome = $totalIncome ?? 0;
$totalExpense = $totalExpense ?? 0;
$netProfitLoss = $netProfitLoss ?? 0;
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$pageTitle = $pageTitle ?? 'Profit & Loss';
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
    <h3>Profit &amp; Loss Statement</h3>
    <?php if ($dateFrom && $dateTo): ?>
        <p>From <?= Helper::formatDate($dateFrom) ?> to <?= Helper::formatDate($dateTo) ?></p>
    <?php elseif ($dateFrom): ?>
        <p>From <?= Helper::formatDate($dateFrom) ?></p>
    <?php elseif ($dateTo): ?>
        <p>Up to <?= Helper::formatDate($dateTo) ?></p>
    <?php endif; ?>
</div>

<div class="filter-bar">
    <form method="GET" action="/accounts/profit-loss" class="filter-form">
        <div class="form-group">
            <label class="form-label">From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="form-group">
            <label class="form-label">To Date</label>
            <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <button type="submit" class="btn btn-secondary">Generate</button>
        <?php if ($dateFrom || $dateTo): ?>
            <a href="/accounts/profit-loss" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="report-columns">
    <!-- Income Section -->
    <div class="report-section">
        <table class="table">
            <thead>
                <tr>
                    <th colspan="2" class="section-header">Income</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($incomes)): ?>
                    <tr>
                        <td colspan="2" class="text-center">No income entries.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($incomes as $income): ?>
                        <tr>
                            <td>
                                <a href="/accounts/ledger/<?= (int)$income['id'] ?>">
                                    <?= htmlspecialchars($income['name'] ?? '') ?>
                                </a>
                            </td>
                            <td class="text-right"><?= Helper::formatCurrency($income['amount'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-totals">
                    <td><strong>Total Income</strong></td>
                    <td class="text-right"><strong><?= Helper::formatCurrency($totalIncome) ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Expense Section -->
    <div class="report-section">
        <table class="table">
            <thead>
                <tr>
                    <th colspan="2" class="section-header">Expenses</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($expenses)): ?>
                    <tr>
                        <td colspan="2" class="text-center">No expense entries.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($expenses as $expense): ?>
                        <tr>
                            <td>
                                <a href="/accounts/ledger/<?= (int)$expense['id'] ?>">
                                    <?= htmlspecialchars($expense['name'] ?? '') ?>
                                </a>
                            </td>
                            <td class="text-right"><?= Helper::formatCurrency($expense['amount'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-totals">
                    <td><strong>Total Expenses</strong></td>
                    <td class="text-right"><strong><?= Helper::formatCurrency($totalExpense) ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Net Profit/Loss -->
<div class="report-summary">
    <table class="table">
        <tr class="table-totals <?= $netProfitLoss >= 0 ? 'text-success' : 'text-danger' ?>">
            <td><strong><?= $netProfitLoss >= 0 ? 'Net Profit' : 'Net Loss' ?></strong></td>
            <td class="text-right">
                <strong><?= Helper::formatCurrency(abs($netProfitLoss)) ?></strong>
            </td>
        </tr>
    </table>
</div>
