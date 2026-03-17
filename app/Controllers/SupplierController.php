<?php
/**
 * Supplier Controller
 * Manages supplier records and ledger statements
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class SupplierController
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

        $total = $db->fetch("SELECT COUNT(*) as cnt FROM suppliers WHERE $where", $params);
        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $suppliers = $db->fetchAll(
            "SELECT * FROM suppliers WHERE $where ORDER BY name ASC LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $pagination['offset']])
        );

        View::render('suppliers.index', [
            'pageTitle'  => 'Suppliers',
            'suppliers'  => $suppliers,
            'pagination' => $pagination,
            'search'     => $search,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        View::render('suppliers.create', [
            'pageTitle' => 'Add Supplier',
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/suppliers', 'Invalid request.', 'error');
        }

        $data = [
            'name'       => Helper::sanitize($_POST['name'] ?? ''),
            'phone'      => Helper::sanitize($_POST['phone'] ?? ''),
            'email'      => Helper::sanitize($_POST['email'] ?? ''),
            'address'    => Helper::sanitize($_POST['address'] ?? ''),
            'gst_number' => Helper::sanitize($_POST['gst_number'] ?? ''),
            'company_id' => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/suppliers/create', 'Supplier name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->insert('suppliers', $data);
            Helper::redirect('/suppliers', 'Supplier created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/suppliers/create', 'Error creating supplier: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $supplier = $db->fetch(
            "SELECT * FROM suppliers WHERE id = ? AND company_id = ?",
            [$id, Auth::companyId()]
        );

        if (!$supplier) {
            Helper::redirect('/suppliers', 'Supplier not found.', 'error');
        }

        View::render('suppliers.edit', [
            'pageTitle' => 'Edit Supplier',
            'supplier'  => $supplier,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/suppliers', 'Invalid request.', 'error');
        }

        $data = [
            'name'       => Helper::sanitize($_POST['name'] ?? ''),
            'phone'      => Helper::sanitize($_POST['phone'] ?? ''),
            'email'      => Helper::sanitize($_POST['email'] ?? ''),
            'address'    => Helper::sanitize($_POST['address'] ?? ''),
            'gst_number' => Helper::sanitize($_POST['gst_number'] ?? ''),
        ];

        if (empty($data['name'])) {
            Helper::redirect("/suppliers/$id/edit", 'Supplier name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->update('suppliers', $data, 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/suppliers', 'Supplier updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/suppliers/$id/edit", 'Error updating supplier: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/suppliers', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->delete('suppliers', 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/suppliers', 'Supplier deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/suppliers', 'Error deleting supplier: ' . $e->getMessage(), 'error');
        }
    }

    public function statement(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $supplier = $db->fetch(
            "SELECT * FROM suppliers WHERE id = ? AND company_id = ?",
            [$id, $companyId]
        );

        if (!$supplier) {
            Helper::redirect('/suppliers', 'Supplier not found.', 'error');
        }

        $purchases = $db->fetchAll(
            "SELECT id, purchase_number, purchase_date as date, total_amount, paid_amount, payment_status
             FROM purchases
             WHERE supplier_id = ? AND company_id = ?
             ORDER BY purchase_date DESC",
            [$id, $companyId]
        );

        $payments = $db->fetchAll(
            "SELECT id, payment_number, payment_date as date, amount, payment_method
             FROM payments
             WHERE supplier_id = ? AND company_id = ?
             ORDER BY payment_date DESC",
            [$id, $companyId]
        );

        $outstanding = $db->fetch(
            "SELECT COALESCE(SUM(total_amount - paid_amount), 0) as balance
             FROM purchases
             WHERE supplier_id = ? AND company_id = ? AND payment_status != 'paid'",
            [$id, $companyId]
        );

        View::render('suppliers.statement', [
            'pageTitle'   => 'Supplier Statement - ' . $supplier['name'],
            'supplier'    => $supplier,
            'purchases'   => $purchases,
            'payments'    => $payments,
            'outstanding' => (float) $outstanding['balance'],
        ]);
    }
}
