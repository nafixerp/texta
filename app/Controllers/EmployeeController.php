<?php
/**
 * Employee Controller
 * Manages employee records
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class EmployeeController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $employees = $db->fetchAll(
            "SELECT e.*, b.name as branch_name
             FROM employees e
             LEFT JOIN branches b ON e.branch_id = b.id
             WHERE e.company_id = ?
             ORDER BY e.name ASC",
            [Auth::companyId()]
        );

        View::render('employees.index', [
            'pageTitle'  => 'Employees',
            'employees'  => $employees,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $branches = $db->fetchAll(
            "SELECT id, name FROM branches WHERE company_id = ? ORDER BY name ASC",
            [Auth::companyId()]
        );

        View::render('employees.create', [
            'pageTitle' => 'Add Employee',
            'branches'  => $branches,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/employees', 'Invalid request.', 'error');
        }

        $data = [
            'name'        => Helper::sanitize($_POST['name'] ?? ''),
            'phone'       => Helper::sanitize($_POST['phone'] ?? ''),
            'email'       => Helper::sanitize($_POST['email'] ?? ''),
            'address'     => Helper::sanitize($_POST['address'] ?? ''),
            'designation' => Helper::sanitize($_POST['designation'] ?? ''),
            'department'  => Helper::sanitize($_POST['department'] ?? ''),
            'branch_id'   => (int) ($_POST['branch_id'] ?? 0) ?: null,
            'salary'      => (float) ($_POST['salary'] ?? 0),
            'join_date'   => Helper::sanitize($_POST['join_date'] ?? date('Y-m-d')),
            'is_active'   => isset($_POST['is_active']) ? 1 : 1,
            'company_id'  => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/employees/create', 'Employee name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->insert('employees', $data);
            Helper::redirect('/employees', 'Employee added successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/employees/create', 'Error adding employee: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $employee = $db->fetch(
            "SELECT * FROM employees WHERE id = ? AND company_id = ?",
            [$id, $companyId]
        );

        if (!$employee) {
            Helper::redirect('/employees', 'Employee not found.', 'error');
        }

        $branches = $db->fetchAll(
            "SELECT id, name FROM branches WHERE company_id = ? ORDER BY name ASC",
            [$companyId]
        );

        View::render('employees.edit', [
            'pageTitle' => 'Edit Employee',
            'employee'  => $employee,
            'branches'  => $branches,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/employees', 'Invalid request.', 'error');
        }

        $data = [
            'name'        => Helper::sanitize($_POST['name'] ?? ''),
            'phone'       => Helper::sanitize($_POST['phone'] ?? ''),
            'email'       => Helper::sanitize($_POST['email'] ?? ''),
            'address'     => Helper::sanitize($_POST['address'] ?? ''),
            'designation' => Helper::sanitize($_POST['designation'] ?? ''),
            'department'  => Helper::sanitize($_POST['department'] ?? ''),
            'branch_id'   => (int) ($_POST['branch_id'] ?? 0) ?: null,
            'salary'      => (float) ($_POST['salary'] ?? 0),
            'join_date'   => Helper::sanitize($_POST['join_date'] ?? ''),
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (empty($data['name'])) {
            Helper::redirect("/employees/$id/edit", 'Employee name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->update('employees', $data, 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/employees', 'Employee updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/employees/$id/edit", 'Error updating employee: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/employees', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->delete('employees', 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/employees', 'Employee deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/employees', 'Error deleting employee: ' . $e->getMessage(), 'error');
        }
    }
}
