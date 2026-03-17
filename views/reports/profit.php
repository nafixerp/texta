<?php
/**
 * Profit Report
 */
use App\Helpers\Helper;

$summary = $summary ?? [];
$dateFrom = $dateFrom ?? date('Y-m-01');
$dateTo = $dateTo ?? date('Y-m-d');
$pageTitle = $pageTitle ?? 'Profit & Loss Report';

$sales = (float)($summary['sales'] ?? 0);
$costOfGoods = (float)($summary['cost_of_goods'] ?? 0);
$grossProfit = (float)($summary['gross_profit'] ?? 0);
$expenses = (float)($summary['expenses'] ?? 0);
$netProfit = (float)($summary['net_profit'] ?? 0);
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Profit &amp; Loss Report</h3>
    </div>
</div>

<div class="form-card" style="margin-bottom: 20px;">
    <form method="GET" action="/reports/profit" class="form-row">
        <div class="form-group col-4">
            <label for="date_from" class="form-label">From Date</label>
            <input type="date" id="date_from" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="form-group col-4">
            <label for="date_to" class="form-label">To Date</label>
            <input type="date" id="date_to" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <div class="form-group col-4" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">Generate Report</button>
        </div>
    </form>
</div>

<div class="form-row" style="margin-bottom: 20px;">
    <div class="form-group col-4">
        <div class="form-card text-center">
            <p style="color: #666; margin-bottom: 5px;">Total Sales</p>
            <h3 style="margin: 0;"><?= Helper::formatCurrency($sales) ?></h3>
        </div>
    </div>
    <div class="form-group col-4">
        <div class="form-card text-center">
            <p style="color: #666; margin-bottom: 5px;">Cost of Goods Sold</p>
            <h3 style="margin: 0; color: #dc3545;"><?= Helper::formatCurrency($costOfGoods) ?></h3>
        </div>
    </div>
    <div class="form-group col-4">
        <div class="form-card text-center">
            <p style="color: #666; margin-bottom: 5px;">Gross Profit</p>
            <h3 style="margin: 0; color: <?= $grossProfit >= 0 ? '#28a745' : '#dc3545' ?>;"><?= Helper::formatCurrency($grossProfit) ?></h3>
        </div>
    </div>
</div>

<div class="form-row" style="margin-bottom: 20px;">
    <div class="form-group col-6">
        <div class="form-card text-center">
            <p style="color: #666; margin-bottom: 5px;">Total Expenses</p>
            <h3 style="margin: 0; color: #dc3545;"><?= Helper::formatCurrency($expenses) ?></h3>
        </div>
    </div>
    <div class="form-group col-6">
        <div class="form-card text-center">
            <p style="color: #666; margin-bottom: 5px;">Net Profit</p>
            <h3 style="margin: 0; color: <?= $netProfit >= 0 ? '#28a745' : '#dc3545' ?>;"><?= Helper::formatCurrency($netProfit) ?></h3>
        </div>
    </div>
</div>

<div class="form-card">
    <h4>Profit &amp; Loss Summary</h4>
    <table class="table">
        <tbody>
            <tr>
                <td><strong>Sales Revenue</strong></td>
                <td class="text-right"><?= Helper::formatCurrency($sales) ?></td>
            </tr>
            <tr>
                <td>Less: Cost of Goods Sold</td>
                <td class="text-right" style="color: #dc3545;">- <?= Helper::formatCurrency($costOfGoods) ?></td>
            </tr>
            <tr style="border-top: 2px solid #333; font-weight: bold;">
                <td>Gross Profit</td>
                <td class="text-right"><?= Helper::formatCurrency($grossProfit) ?></td>
            </tr>
            <tr>
                <td>Less: Operating Expenses</td>
                <td class="text-right" style="color: #dc3545;">- <?= Helper::formatCurrency($expenses) ?></td>
            </tr>
            <tr style="border-top: 2px solid #333; font-weight: bold; font-size: 1.1em;">
                <td>Net Profit</td>
                <td class="text-right" style="color: <?= $netProfit >= 0 ? '#28a745' : '#dc3545' ?>;">
                    <?= Helper::formatCurrency($netProfit) ?>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Chart-ready data for JavaScript consumption -->
<script>
    window.profitChartData = {
        labels: ['Sales', 'Cost of Goods', 'Gross Profit', 'Expenses', 'Net Profit'],
        values: [<?= $sales ?>, <?= $costOfGoods ?>, <?= $grossProfit ?>, <?= $expenses ?>, <?= $netProfit ?>],
        dateFrom: '<?= htmlspecialchars($dateFrom) ?>',
        dateTo: '<?= htmlspecialchars($dateTo) ?>'
    };
</script>
