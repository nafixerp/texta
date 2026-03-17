<?php
/**
 * Payroll List
 */
use App\Helpers\Helper;

$payrolls = $payrolls ?? [];
$pagination = $pagination ?? [];
$month = $month ?? date('m');
$year = $year ?? date('Y');
$pageTitle = $pageTitle ?? 'Payroll';
?>
<div class="page-header">
    <div class="page-header-left">
        <form method="GET" action="/attendance/payroll" class="search-form">
            <select name="month" class="form-control">
                <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?= $m ?>" <?= (int)$month === $m ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
                <?php endfor; ?>
            </select>
            <select name="year" class="form-control">
                <?php for ($y = date('Y') - 2; $y <= date('Y'); $y++): ?>
                    <option value="<?= $y ?>" <?= (int)$year === $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>
    <div class="page-header-right">
        <form method="POST" action="/attendance/payroll/generate" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">
            <input type="hidden" name="month" value="<?= (int)$month ?>">
            <input type="hidden" name="year" value="<?= (int)$year ?>">
            <button type="submit" class="btn btn-primary" onclick="return confirm('Generate payroll for <?= date('F', mktime(0, 0, 0, (int)$month, 1)) ?> <?= (int)$year ?>?')">Generate Payroll</button>
        </form>
    </div>
</div>

<?php if ($message = Helper::flash('message')): ?>
    <div class="alert alert-<?= Helper::flash('message_type') ?: 'success' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Employee</th>
                <th class="text-center">Working Days</th>
                <th class="text-center">Present</th>
                <th class="text-right">Basic</th>
                <th class="text-right">Gross</th>
                <th class="text-right">Deductions</th>
                <th class="text-right">Net Salary</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($payrolls)): ?>
                <tr>
                    <td colspan="9" class="text-center">No payroll records found for this period.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($payrolls as $payroll): ?>
                    <tr>
                        <td><?= htmlspecialchars($payroll['employee_name'] ?? '') ?></td>
                        <td class="text-center"><?= (int)($payroll['working_days'] ?? 0) ?></td>
                        <td class="text-center"><?= (int)($payroll['present_days'] ?? 0) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($payroll['basic_salary'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($payroll['gross_salary'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($payroll['total_deductions'] ?? 0)) ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($payroll['net_salary'] ?? 0)) ?></td>
                        <td>
                            <?php
                                $pStatus = $payroll['status'] ?? 'pending';
                                $pStatusClass = match($pStatus) {
                                    'paid' => 'badge-success',
                                    'pending' => 'badge-warning',
                                    default => 'badge-info'
                                };
                            ?>
                            <span class="badge <?= $pStatusClass ?>"><?= ucfirst(htmlspecialchars($pStatus)) ?></span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/attendance/payslip/<?= (int)$payroll['id'] ?>" class="btn btn-sm btn-secondary">Payslip</a>
                                <?php if (($payroll['status'] ?? '') !== 'paid'): ?>
                                    <form method="POST" action="/attendance/payroll/<?= (int)$payroll['id'] ?>/pay" class="inline-form" onsubmit="return confirm('Mark this salary as paid?')">
                                        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">
                                        <button type="submit" class="btn btn-sm btn-primary">Pay</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="pagination">
        <?php if ($pagination['has_prev']): ?>
            <a href="/attendance/payroll?page=<?= $pagination['current_page'] - 1 ?>&month=<?= (int)$month ?>&year=<?= (int)$year ?>" class="btn btn-sm btn-outline">&laquo; Previous</a>
        <?php endif; ?>

        <span class="pagination-info">
            Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
            (<?= $pagination['total'] ?> total)
        </span>

        <?php if ($pagination['has_next']): ?>
            <a href="/attendance/payroll?page=<?= $pagination['current_page'] + 1 ?>&month=<?= (int)$month ?>&year=<?= (int)$year ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
