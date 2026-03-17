<?php
/**
 * Purchase Report
 */
use App\Helpers\Helper;

$report = $report ?? [];
$summary = $summary ?? [];
$dateFrom = $dateFrom ?? date('Y-m-01');
$dateTo = $dateTo ?? date('Y-m-d');
$pageTitle = $pageTitle ?? 'Purchase Report';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Purchase Report</h3>
    </div>
</div>

<div class="form-card" style="margin-bottom: 20px;">
    <form method="GET" action="/reports/purchase" class="form-row">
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

<?php if (!empty($summary)): ?>
    <div class="form-row" style="margin-bottom: 20px;">
        <div class="form-group col-4">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Total Purchases</p>
                <h3 style="margin: 0;"><?= Helper::formatCurrency((float)($summary['total_purchases'] ?? 0)) ?></h3>
            </div>
        </div>
        <div class="form-group col-4">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Total Tax</p>
                <h3 style="margin: 0;"><?= Helper::formatCurrency((float)($summary['total_tax'] ?? 0)) ?></h3>
            </div>
        </div>
        <div class="form-group col-4">
            <div class="form-card text-center">
                <p style="color: #666; margin-bottom: 5px;">Pending Payments</p>
                <h3 style="margin: 0; color: #dc3545;"><?= Helper::formatCurrency((float)($summary['pending_payments'] ?? 0)) ?></h3>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Purchase #</th>
                <th>Supplier</th>
                <th class="text-right">Total</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($report)): ?>
                <tr>
                    <td colspan="6" class="text-center">No purchase data found for the selected period.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($report as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['date'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['purchase_number'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['supplier'] ?? '') ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($row['total'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($row['paid'] ?? 0)) ?></td>
                        <td class="text-right">
                            <?php $balance = (float)($row['balance'] ?? 0); ?>
                            <span class="<?= $balance > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= Helper::formatCurrency($balance) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
