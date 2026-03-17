<?php
/**
 * Payment Controller
 * Manages payments to suppliers with journal entries
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class PaymentController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $total = $db->fetch(
            "SELECT COUNT(*) as cnt FROM payments WHERE company_id = ?",
            [$companyId]
        );

        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $payments = $db->fetchAll(
            "SELECT p.*, s.name as supplier_name
             FROM payments p
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.company_id = ?
             ORDER BY p.id DESC
             LIMIT ? OFFSET ?",
            [$companyId, $perPage, $pagination['offset']]
        );

        View::render('payments.index', [
            'pageTitle'  => 'Payments',
            'payments'   => $payments,
            'pagination' => $pagination,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $suppliers = $db->fetchAll(
            "SELECT s.id, s.name, s.phone,
                    COALESCE(SUM(p.total_amount - p.paid_amount), 0) as outstanding
             FROM suppliers s
             LEFT JOIN purchases p ON s.id = p.supplier_id AND p.payment_status != 'paid' AND p.company_id = ?
             WHERE s.company_id = ?
             GROUP BY s.id, s.name, s.phone
             ORDER BY s.name ASC",
            [$companyId, $companyId]
        );

        View::render('payments.create', [
            'pageTitle'  => 'New Payment',
            'suppliers'  => $suppliers,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/payments', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $amount = (float) ($_POST['amount'] ?? 0);
            $supplierId = (int) ($_POST['supplier_id'] ?? 0);

            if ($amount <= 0) {
                Helper::redirect('/payments/create', 'Amount must be greater than zero.', 'error');
            }

            $paymentId = $db->insert('payments', [
                'payment_number' => Helper::generateNumber('PAY', (int) $db->fetch("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM payments")['next_id']),
                'supplier_id'    => $supplierId,
                'payment_date'   => Helper::sanitize($_POST['payment_date'] ?? date('Y-m-d')),
                'amount'         => $amount,
                'payment_method' => Helper::sanitize($_POST['payment_method'] ?? 'cash'),
                'notes'          => Helper::sanitize($_POST['notes'] ?? ''),
                'company_id'     => $companyId,
                'created_by'     => Auth::id(),
            ]);

            // Update outstanding purchases for this supplier
            $pendingPurchases = $db->fetchAll(
                "SELECT id, total_amount, paid_amount FROM purchases
                 WHERE supplier_id = ? AND company_id = ? AND payment_status != 'paid'
                 ORDER BY purchase_date ASC",
                [$supplierId, $companyId]
            );

            $remaining = $amount;
            foreach ($pendingPurchases as $purchase) {
                if ($remaining <= 0) break;
                $due = $purchase['total_amount'] - $purchase['paid_amount'];
                $apply = min($remaining, $due);
                $newPaid = $purchase['paid_amount'] + $apply;
                $status = ($newPaid >= $purchase['total_amount']) ? 'paid' : 'partial';

                $db->update('purchases', [
                    'paid_amount'    => $newPaid,
                    'payment_status' => $status,
                ], 'id = ?', [$purchase['id']]);

                $remaining -= $apply;
            }

            // Journal entry: Debit Accounts Payable, Credit Cash
            $journalId = $db->insert('journal_entries', [
                'entry_date'  => Helper::sanitize($_POST['payment_date'] ?? date('Y-m-d')),
                'reference'   => 'Payment #' . $paymentId,
                'description' => 'Payment to supplier',
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $payableAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Accounts Payable' LIMIT 1",
                [$companyId]
            );
            if ($payableAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $payableAccount['id'],
                    'type'             => 'debit',
                    'amount'           => $amount,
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
                    'amount'           => $amount,
                ]);
            }

            $db->commit();
            Helper::redirect('/payments', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/payments/create', 'Error creating payment: ' . $e->getMessage(), 'error');
        }
    }
}
