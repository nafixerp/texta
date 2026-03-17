<?php
/**
 * Customer Controller
 * Manages customer records and ledger statements
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class CustomerController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $search = Helper::sanitize($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $where = 'company_id = ?';
        $params = [$companyId];

        if ($search) {
            $where .= ' AND (name LIKE ? OR phone LIKE ? OR email LIKE ?)';
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $total = $db->fetch("SELECT COUNT(*) as cnt FROM customers WHERE $where", $params);
        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $customers = $db->fetchAll(
            "SELECT * FROM customers WHERE $where ORDER BY name ASC LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $pagination['offset']])
        );

        View::render('customers.index', [
            'pageTitle'  => 'Customers',
            'customers'  => $customers,
            'pagination' => $pagination,
            'search'     => $search,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        View::render('customers.create', [
            'pageTitle' => 'Add Customer',
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/customers', 'Invalid request.', 'error');
        }

        $data = [
            'name'       => Helper::sanitize($_POST['name'] ?? ''),
            'phone'      => Helper::sanitize($_POST['phone'] ?? ''),
            'email'      => Helper::sanitize($_POST['email'] ?? ''),
            'address'    => Helper::sanitize($_POST['address'] ?? ''),
            'gst_number' => Helper::sanitize($_POST['gst_number'] ?? ''),
            'type'       => Helper::sanitize($_POST['type'] ?? 'retail'),
            'company_id' => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/customers/create', 'Customer name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->insert('customers', $data);
            Helper::redirect('/customers', 'Customer created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/customers/create', 'Error creating customer: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $customer = $db->fetch(
            "SELECT * FROM customers WHERE id = ? AND company_id = ?",
            [$id, Auth::companyId()]
        );

        if (!$customer) {
            Helper::redirect('/customers', 'Customer not found.', 'error');
        }

        View::render('customers.edit', [
            'pageTitle' => 'Edit Customer',
            'customer'  => $customer,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/customers', 'Invalid request.', 'error');
        }

        $data = [
            'name'       => Helper::sanitize($_POST['name'] ?? ''),
            'phone'      => Helper::sanitize($_POST['phone'] ?? ''),
            'email'      => Helper::sanitize($_POST['email'] ?? ''),
            'address'    => Helper::sanitize($_POST['address'] ?? ''),
            'gst_number' => Helper::sanitize($_POST['gst_number'] ?? ''),
            'type'       => Helper::sanitize($_POST['type'] ?? 'retail'),
        ];

        if (empty($data['name'])) {
            Helper::redirect("/customers/$id/edit", 'Customer name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->update('customers', $data, 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/customers', 'Customer updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/customers/$id/edit", 'Error updating customer: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/customers', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->delete('customers', 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/customers', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/customers', 'Error deleting customer: ' . $e->getMessage(), 'error');
        }
    }

    public function statement(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $customer = $db->fetch(
            "SELECT * FROM customers WHERE id = ? AND company_id = ?",
            [$id, $companyId]
        );

        if (!$customer) {
            Helper::redirect('/customers', 'Customer not found.', 'error');
        }

        $sales = $db->fetchAll(
            "SELECT id, invoice_number, sale_date as date, total_amount, paid_amount, payment_status
             FROM sales
             WHERE customer_id = ? AND company_id = ?
             ORDER BY sale_date DESC",
            [$id, $companyId]
        );

        $receipts = $db->fetchAll(
            "SELECT id, receipt_number, receipt_date as date, amount, payment_method
             FROM receipts
             WHERE customer_id = ? AND company_id = ?
             ORDER BY receipt_date DESC",
            [$id, $companyId]
        );

        $outstanding = $db->fetch(
            "SELECT COALESCE(SUM(total_amount - paid_amount), 0) as balance
             FROM sales
             WHERE customer_id = ? AND company_id = ? AND payment_status != 'paid'",
            [$id, $companyId]
        );

        View::render('customers.statement', [
            'pageTitle'   => 'Customer Statement - ' . $customer['name'],
            'customer'    => $customer,
            'sales'       => $sales,
            'receipts'    => $receipts,
            'outstanding' => (float) $outstanding['balance'],
        ]);
    }
}
