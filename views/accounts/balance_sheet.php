<?php
/**
 * Balance Sheet Report
 */
use App\Helpers\Helper;

$assets = $assets ?? [];
$liabilities = $liabilities ?? [];
$equity = $equity ?? [];
$totalAssets = $totalAssets ?? 0;
$totalLiabilities = $totalLiabilities ?? 0;
$totalEquity = $totalEquity ?? 0;
$asOfDate = $asOfDate ?? date('Y-m-d');
$pageTitle = $pageTitle ?? 'Balance Sheet';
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
    <h3>Balance Sheet</h3>
    <p>As of <?= Helper::formatDate($asOfDate) ?></p>
</div>

<div class="filter-bar">
    <form method="GET" action="/accounts/balance-sheet" class="filter-form">
        <div class="form-group">
            <label class="form-label">As of Date</label>
            <input type="date" name="as_of_date" class="form-control" value="<?= htmlspecialchars($asOfDate) ?>">
        </div>
        <button type="submit" class="btn btn-secondary">Generate</button>
    </form>
</div>

<div class="report-columns">
    <!-- Assets Section -->
    <div class="report-section">
        <table class="table">
            <thead>
                <tr>
                    <th colspan="2" class="section-header">Assets</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($assets)): ?>
                    <tr>
                        <td colspan="2" class="text-center">No asset accounts.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($assets as $asset): ?>
                        <tr>
                            <td>
                                <a href="/accounts/ledger/<?= (int)$asset['id'] ?>">
                                    <?= htmlspecialchars($asset['name'] ?? '') ?>
                                </a>
                            </td>
                            <td class="text-right"><?= Helper::formatCurrency($asset['amount'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-totals">
                    <td><strong>Total Assets</strong></td>
                    <td class="text-right"><strong><?= Helper::formatCurrency($totalAssets) ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Liabilities & Equity Section -->
    <div class="report-section">
        <!-- Liabilities -->
        <table class="table">
            <thead>
                <tr>
                    <th colspan="2" class="section-header">Liabilities</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($liabilities)): ?>
                    <tr>
                        <td colspan="2" class="text-center">No liability accounts.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($liabilities as $liability): ?>
                        <tr>
                            <td>
                                <a href="/accounts/ledger/<?= (int)$liability['id'] ?>">
                                    <?= htmlspecialchars($liability['name'] ?? '') ?>
                                </a>
                            </td>
                            <td class="text-right"><?= Helper::formatCurrency($liability['amount'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-totals">
                    <td><strong>Total Liabilities</strong></td>
                    <td class="text-right"><strong><?= Helper::formatCurrency($totalLiabilities) ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <!-- Equity -->
        <table class="table" style="margin-top: 1rem;">
            <thead>
                <tr>
                    <th colspan="2" class="section-header">Equity</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($equity)): ?>
                    <tr>
                        <td colspan="2" class="text-center">No equity accounts.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($equity as $eq): ?>
                        <tr>
                            <td>
                                <a href="/accounts/ledger/<?= (int)$eq['id'] ?>">
                                    <?= htmlspecialchars($eq['name'] ?? '') ?>
                                </a>
                            </td>
                            <td class="text-right"><?= Helper::formatCurrency($eq['amount'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-totals">
                    <td><strong>Total Equity</strong></td>
                    <td class="text-right"><strong><?= Helper::formatCurrency($totalEquity) ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <table class="table" style="margin-top: 1rem;">
            <tr class="table-totals">
                <td><strong>Total Liabilities + Equity</strong></td>
                <td class="text-right"><strong><?= Helper::formatCurrency($totalLiabilities + $totalEquity) ?></strong></td>
            </tr>
        </table>
    </div>
</div>
