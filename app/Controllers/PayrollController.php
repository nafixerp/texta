<?php
/**
 * Payroll Controller
 * Manages payroll generation, payslips, and salary payments
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class PayrollController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $month = Helper::sanitize($_GET['month'] ?? date('m'));
        $year = Helper::sanitize($_GET['year'] ?? date('Y'));

        $payrolls = $db->fetchAll(
            "SELECT p.*, e.name as employee_name, e.designation
             FROM payroll p
             JOIN employees e ON p.employee_id = e.id
             WHERE p.company_id = ? AND p.month = ? AND p.year = ?
             ORDER BY e.name ASC",
            [$companyId, $month, $year]
        );

        View::render('payroll.index', [
            'pageTitle' => 'Payroll',
            'payrolls'  => $payrolls,
            'month'     => $month,
            'year'      => $year,
        ]);
    }

    public function generate(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/payroll', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $month = (int) ($_POST['month'] ?? date('m'));
        $year = (int) ($_POST['year'] ?? date('Y'));

        try {
            $db->beginTransaction();

            // Check if payroll already exists for this period
            $existing = $db->fetch(
                "SELECT COUNT(*) as cnt FROM payroll WHERE company_id = ? AND month = ? AND year = ?",
                [$companyId, $month, $year]
            );

            if ((int) $existing['cnt'] > 0) {
                Helper::redirect("/payroll?month=$month&year=$year", 'Payroll already generated for this period.', 'error');
                return;
            }

            $employees = $db->fetchAll(
                "SELECT * FROM employees WHERE company_id = ? AND is_active = 1",
                [$companyId]
            );

            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

            foreach ($employees as $emp) {
                // Count attendance
                $attendanceCount = $db->fetch(
                    "SELECT
                        COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
                        COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
                        COUNT(CASE WHEN status = 'half_day' THEN 1 END) as half_day,
                        COUNT(CASE WHEN status = 'leave' THEN 1 END) as on_leave
                     FROM attendance
                     WHERE employee_id = ? AND MONTH(date) = ? AND YEAR(date) = ?",
                    [$emp['id'], $month, $year]
                );

                $present = (int) ($attendanceCount['present'] ?? 0);
                $halfDay = (int) ($attendanceCount['half_day'] ?? 0);
                $effectiveDays = $present + ($halfDay * 0.5);
                $perDaySalary = $emp['salary'] / $daysInMonth;
                $basicPay = round($effectiveDays * $perDaySalary, 2);
                $deductions = (float) ($_POST['deductions'][$emp['id']] ?? 0);
                $bonus = (float) ($_POST['bonus'][$emp['id']] ?? 0);
                $netSalary = $basicPay + $bonus - $deductions;

                $db->insert('payroll', [
                    'employee_id'    => $emp['id'],
                    'month'          => $month,
                    'year'           => $year,
                    'basic_salary'   => $emp['salary'],
                    'days_worked'    => $effectiveDays,
                    'basic_pay'      => $basicPay,
                    'bonus'          => $bonus,
                    'deductions'     => $deductions,
                    'net_salary'     => $netSalary,
                    'payment_status' => 'pending',
                    'company_id'     => $companyId,
                    'created_by'     => Auth::id(),
                ]);
            }

            $db->commit();
            Helper::redirect("/payroll?month=$month&year=$year", 'Payroll generated successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/payroll', 'Error generating payroll: ' . $e->getMessage(), 'error');
        }
    }

    public function payslip(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $payroll = $db->fetch(
            "SELECT p.*, e.name as employee_name, e.designation, e.department,
                    e.phone as employee_phone, e.join_date
             FROM payroll p
             JOIN employees e ON p.employee_id = e.id
             WHERE p.id = ? AND p.company_id = ?",
            [$id, $companyId]
        );

        if (!$payroll) {
            Helper::redirect('/payroll', 'Payslip not found.', 'error');
        }

        $company = $db->fetch("SELECT * FROM companies WHERE id = ?", [$companyId]);

        View::render('payroll.payslip', [
            'pageTitle' => 'Payslip - ' . $payroll['employee_name'],
            'payroll'   => $payroll,
            'company'   => $company,
        ]);
    }

    public function markPaid(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/payroll', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $payroll = $db->fetch(
                "SELECT * FROM payroll WHERE id = ? AND company_id = ? AND payment_status = 'pending'",
                [$id, $companyId]
            );

            if (!$payroll) {
                Helper::redirect('/payroll', 'Payroll record not found or already paid.', 'error');
                return;
            }

            $db->update('payroll', [
                'payment_status' => 'paid',
                'paid_date'      => date('Y-m-d'),
            ], 'id = ?', [$id]);

            // Journal entry: Debit Salary Expense, Credit Cash
            $journalId = $db->insert('journal_entries', [
                'entry_date'  => date('Y-m-d'),
                'reference'   => 'Payroll #' . $id,
                'description' => 'Salary payment',
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $salaryAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Salary Expense' LIMIT 1",
                [$companyId]
            );
            if ($salaryAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $salaryAccount['id'],
                    'type'             => 'debit',
                    'amount'           => $payroll['net_salary'],
                ]);
            }

            $cashAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Cash' LIMIT 1",
                [$companyId]
            );
            if ($cashAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $cashAccount['id'],
                    'type'             => 'credit',
                    'amount'           => $payroll['net_salary'],
                ]);
            }

            $db->commit();
            $month = $payroll['month'];
            $year = $payroll['year'];
            Helper::redirect("/payroll?month=$month&year=$year", 'Salary marked as paid.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/payroll', 'Error processing payment: ' . $e->getMessage(), 'error');
        }
    }
}
