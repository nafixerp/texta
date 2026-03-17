<?php
/**
 * Attendance Controller
 * Manages employee attendance tracking
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class AttendanceController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $date = Helper::sanitize($_GET['date'] ?? date('Y-m-d'));
        $month = Helper::sanitize($_GET['month'] ?? date('Y-m'));

        $employees = $db->fetchAll(
            "SELECT id, name, designation FROM employees WHERE company_id = ? AND is_active = 1 ORDER BY name ASC",
            [$companyId]
        );

        $attendance = $db->fetchAll(
            "SELECT a.*, e.name as employee_name
             FROM attendance a
             JOIN employees e ON a.employee_id = e.id
             WHERE a.company_id = ? AND a.date = ?
             ORDER BY e.name ASC",
            [$companyId, $date]
        );

        $attendanceMap = [];
        foreach ($attendance as $record) {
            $attendanceMap[$record['employee_id']] = $record;
        }

        View::render('attendance.index', [
            'pageTitle'     => 'Attendance',
            'employees'     => $employees,
            'attendance'    => $attendance,
            'attendanceMap' => $attendanceMap,
            'date'          => $date,
            'month'         => $month,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/attendance', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $date = Helper::sanitize($_POST['date'] ?? date('Y-m-d'));

        try {
            $db->beginTransaction();

            // Clear existing attendance for this date
            $db->delete('attendance', 'company_id = ? AND date = ?', [$companyId, $date]);

            if (!empty($_POST['attendance']) && is_array($_POST['attendance'])) {
                foreach ($_POST['attendance'] as $employeeId => $status) {
                    $db->insert('attendance', [
                        'employee_id' => (int) $employeeId,
                        'date'        => $date,
                        'status'      => Helper::sanitize($status),
                        'check_in'    => Helper::sanitize($_POST['check_in'][$employeeId] ?? ''),
                        'check_out'   => Helper::sanitize($_POST['check_out'][$employeeId] ?? ''),
                        'notes'       => Helper::sanitize($_POST['notes'][$employeeId] ?? ''),
                        'company_id'  => $companyId,
                        'marked_by'   => Auth::id(),
                    ]);
                }
            }

            $db->commit();
            Helper::redirect('/attendance?date=' . $date, 'Attendance saved successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/attendance?date=' . $date, 'Error saving attendance: ' . $e->getMessage(), 'error');
        }
    }
}
