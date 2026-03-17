<?php
/**
 * Payslip View
 */
use App\Helpers\Helper;

$payroll = $payroll ?? [];
$employee = $employee ?? [];
$pageTitle = $pageTitle ?? 'Payslip';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Payslip</h3>
    </div>
    <div class="page-header-right">
        <a href="/attendance/payroll" class="btn btn-outline">Back to Payroll</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Print Payslip</button>
    </div>
</div>

<div class="form-card payslip-container" id="payslip">
    <div class="payslip-header" style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 15px; margin-bottom: 20px;">
        <h2 style="margin: 0;">Payslip</h2>
        <p style="margin: 5px 0; color: #666;">
            For the month of <?= date('F Y', mktime(0, 0, 0, (int)($payroll['month'] ?? 1), 1, (int)($payroll['year'] ?? date('Y')))) ?>
        </p>
    </div>

    <div class="form-row" style="margin-bottom: 20px;">
        <div class="form-group col-6">
            <table class="table" style="margin-bottom: 0;">
                <tr><td><strong>Employee Name</strong></td><td><?= htmlspecialchars($employee['name'] ?? '') ?></td></tr>
                <tr><td><strong>Employee Code</strong></td><td><?= htmlspecialchars($employee['employee_code'] ?? '') ?></td></tr>
                <tr><td><strong>Designation</strong></td><td><?= htmlspecialchars($employee['designation'] ?? '') ?></td></tr>
                <tr><td><strong>Department</strong></td><td><?= htmlspecialchars($employee['department'] ?? '') ?></td></tr>
            </table>
        </div>
        <div class="form-group col-6">
            <table class="table" style="margin-bottom: 0;">
                <tr><td><strong>Bank Name</strong></td><td><?= htmlspecialchars($employee['bank_name'] ?? '-') ?></td></tr>
                <tr><td><strong>Account No.</strong></td><td><?= htmlspecialchars($employee['bank_account'] ?? '-') ?></td></tr>
                <tr><td><strong>PAN</strong></td><td><?= htmlspecialchars($employee['pan_number'] ?? '-') ?></td></tr>
                <tr><td><strong>Working Days</strong></td><td><?= (int)($payroll['working_days'] ?? 0) ?> (Present: <?= (int)($payroll['present_days'] ?? 0) ?>)</td></tr>
            </table>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-6">
            <h4 style="border-bottom: 1px solid #ddd; padding-bottom: 8px;">Earnings</h4>
            <table class="table">
                <tr>
                    <td>Basic Salary</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['basic_salary'] ?? 0)) ?></td>
                </tr>
                <tr>
                    <td>HRA</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['hra'] ?? 0)) ?></td>
                </tr>
                <tr>
                    <td>Allowances</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['allowances'] ?? 0)) ?></td>
                </tr>
                <tr>
                    <td>Overtime</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['overtime'] ?? 0)) ?></td>
                </tr>
                <tr style="border-top: 2px solid #333; font-weight: bold;">
                    <td>Gross Salary</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['gross_salary'] ?? 0)) ?></td>
                </tr>
            </table>
        </div>
        <div class="form-group col-6">
            <h4 style="border-bottom: 1px solid #ddd; padding-bottom: 8px;">Deductions</h4>
            <table class="table">
                <tr>
                    <td>Provident Fund (PF)</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['pf'] ?? 0)) ?></td>
                </tr>
                <tr>
                    <td>ESI</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['esi'] ?? 0)) ?></td>
                </tr>
                <tr>
                    <td>Professional Tax</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['tax'] ?? 0)) ?></td>
                </tr>
                <tr>
                    <td>Other Deductions</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['other_deductions'] ?? 0)) ?></td>
                </tr>
                <tr style="border-top: 2px solid #333; font-weight: bold;">
                    <td>Total Deductions</td>
                    <td class="text-right"><?= Helper::formatCurrency((float)($payroll['total_deductions'] ?? 0)) ?></td>
                </tr>
            </table>
        </div>
    </div>

    <div style="border-top: 2px solid #333; padding-top: 15px; margin-top: 10px; text-align: right;">
        <h3 style="margin: 0;">Net Salary: <?= Helper::formatCurrency((float)($payroll['net_salary'] ?? 0)) ?></h3>
    </div>
</div>
