<?php
/**
 * Sales Report
 */
use App\Helpers\Helper;

$report = $report ?? [];
$summary = $summary ?? [];
$dateFrom = $dateFrom ?? date('Y-m-01');
$dateTo = $dateTo ?? date('Y-m-d');
$groupBy = $groupBy ?? 'day';
$pageTitle = $pageTitle ?? 'Sales Report';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Sales Report</h3>
    </div>
</div>

<div class="form-card" style="margin-bottom: 20px;">
    <form method="GET" action="/reports/sales" class="form-row">
        <div class="form-group col-3">
            <label for="date_from" class="form-label">From Date</label>
            <input type="date" id="date_from" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="form-group col-3">
            <label for="date_to" class="form-label">To Date</label>
            <input type="date" id="date_to" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <div class="form-group col-3">
            <label for="group_by" class="form-label">Group By</label>
            <select id="group_by" name="group_by" class="form-control">
                <option value="day" <?= $groupBy === 'day' ? 'selected' : '' ?>>Day</option>
                <option value="week" <?= $groupBy === 'week' ? 'selected' : '' ?>>Week</option>
                <option value="month" <?= $groupBy === 'month' ? 'selected' : '' ?>>Month</option>
            </select>
        </div>
        <div class="form-group col-3" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-primary">Generate Report</button>
        </div>
    </form>
</div>

<?php if (!empty($summary)): ?>
    <div class="form-row" style="margin-bottom: 20px;">
        <div class="form-group col-3">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Total Sales</p>
                <h3 style="margin: 0;"><?= Helper::formatCurrency((float)($summary['total_sales'] ?? 0)) ?></h3>
            </div>
        </div>
        <div class="form-group col-3">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Total Tax</p>
                <h3 style="margin: 0;"><?= Helper::formatCurrency((float)($summary['total_tax'] ?? 0)) ?></h3>
            </div>
        </div>
        <div class="form-group col-3">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Total Discount</p>
                <h3 style="margin: 0;"><?= Helper::formatCurrency((float)($summary['total_discount'] ?? 0)) ?></h3>
            </div>
        </div>
        <div class="form-group col-3">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Net Sales</p>
                <h3 style="margin: 0;"><?= Helper::formatCurrency((float)($summary['net_sales'] ?? 0)) ?></h3>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th class="text-center">Invoices</th>
                <th class="text-center">Items Sold</th>
                <th class="text-right">Gross</th>
                <th class="text-right">Tax</th>
                <th class="text-right">Discount</th>
                <th class="text-right">Net</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report)): ?>
                <tr>
                    <td colspan="7" class="text-center">No sales data found for the selected period.</td>
                </tr>
            <?php else: ?>
                <?php
                    $totalInvoices = 0;
                    $totalItems = 0;
                    $totalGross = 0;
                    $totalTax = 0;
                    $totalDiscount = 0;
                    $totalNet = 0;
                ?>
                <?php foreach ($report as $row): ?>
                    <?php
                        $totalInvoices += (int)($row['invoices'] ?? 0);
                        $totalItems += (int)($row['items_sold'] ?? 0);
                        $totalGross += (float)($row['gross'] ?? 0);
                        $totalTax += (float)($row['tax'] ?? 0);
                        $totalDiscount += (float)($row['discount'] ?? 0);
                        $totalNet += (float)($row['net'] ?? 0);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['date'] ?? '') ?></td>
                        <td class="text-center"><?= (int)($row['invoices'] ?? 0) ?></td>
                        <td class="text-center"><?= (int)($row['items_sold'] ?? 0) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($row['gross'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($row['tax'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($row['discount'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($row['net'] ?? 0)) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="font-weight: bold; border-top: 2px solid #333;">
                    <td>Total</td>
                    <td class="text-center"><?= $totalInvoices ?></td>
                    <td class="text-center"><?= $totalItems ?></td>
                    <td class="text-right"><?= Helper::formatCurrency($totalGross) ?></td>
                    <td class="text-right"><?= Helper::formatCurrency($totalTax) ?></td>
                    <td class="text-right"><?= Helper::formatCurrency($totalDiscount) ?></td>
                    <td class="text-right"><?= Helper::formatCurrency($totalNet) ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
