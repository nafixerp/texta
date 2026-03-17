<?php
/**
 * Receipt Controller
 * Manages receipts from customers with journal entries
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class ReceiptController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $total = $db->fetch(
            "SELECT COUNT(*) as cnt FROM receipts WHERE company_id = ?",
            [$companyId]
        );

        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $receipts = $db->fetchAll(
            "SELECT r.*, c.name as customer_name
             FROM receipts r
             LEFT JOIN customers c ON r.customer_id = c.id
             WHERE r.company_id = ?
             ORDER BY r.id DESC
             LIMIT ? OFFSET ?",
            [$companyId, $perPage, $pagination['offset']]
        );

        View::render('receipts.index', [
            'pageTitle'  => 'Receipts',
            'receipts'   => $receipts,
            'pagination' => $pagination,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $customers = $db->fetchAll(
            "SELECT c.id, c.name, c.phone,
                    COALESCE(SUM(s.total_amount - s.paid_amount), 0) as outstanding
             FROM customers c
             LEFT JOIN sales s ON c.id = s.customer_id AND s.payment_status != 'paid' AND s.company_id = ?
             WHERE c.company_id = ?
             GROUP BY c.id, c.name, c.phone
             ORDER BY c.name ASC",
            [$companyId, $companyId]
        );

        View::render('receipts.create', [
            'pageTitle'  => 'New Receipt',
            'customers'  => $customers,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/receipts', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $amount = (float) ($_POST['amount'] ?? 0);
            $customerId = (int) ($_POST['customer_id'] ?? 0);

            if ($amount <= 0) {
                Helper::redirect('/receipts/create', 'Amount must be greater than zero.', 'error');
            }

            $receiptId = $db->insert('receipts', [
                'receipt_number' => Helper::generateNumber('RCT', (int) $db->fetch("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM receipts")['next_id']),
                'customer_id'    => $customerId,
                'receipt_date'   => Helper::sanitize($_POST['receipt_date'] ?? date('Y-m-d')),
                'amount'         => $amount,
                'payment_method' => Helper::sanitize($_POST['payment_method'] ?? 'cash'),
                'notes'          => Helper::sanitize($_POST['notes'] ?? ''),
                'company_id'     => $companyId,
                'created_by'     => Auth::id(),
            ]);

            // Update outstanding sales for this customer
            $pendingSales = $db->fetchAll(
                "SELECT id, total_amount, paid_amount FROM sales
                 WHERE customer_id = ? AND company_id = ? AND payment_status != 'paid'
                 ORDER BY sale_date ASC",
                [$customerId, $companyId]
            );

            $remaining = $amount;
            foreach ($pendingSales as $sale) {
                if ($remaining <= 0) break;
                $due = $sale['total_amount'] - $sale['paid_amount'];
                $apply = min($remaining, $due);
                $newPaid = $sale['paid_amount'] + $apply;
                $status = ($newPaid >= $sale['total_amount']) ? 'paid' : 'partial';

                $db->update('sales', [
                    'paid_amount'    => $newPaid,
                    'payment_status' => $status,
                ], 'id = ?', [$sale['id']]);

                $remaining -= $apply;
            }

            // Journal entry: Debit Cash, Credit Accounts Receivable
            $journalId = $db->insert('journal_entries', [
                'entry_date'  => Helper::sanitize($_POST['receipt_date'] ?? date('Y-m-d')),
                'reference'   => 'Receipt #' . $receiptId,
                'description' => 'Receipt from customer',
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $cashAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Cash' LIMIT 1",
                [$companyId]
            );
            if ($cashAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $cashAccount['id'],
                    'type'             => 'debit',
                    'amount'           => $amount,
                ]);
            }

            $receivableAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Accounts Receivable' LIMIT 1",
                [$companyId]
            );
            if ($receivableAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $receivableAccount['id'],
                    'type'             => 'credit',
                    'amount'           => $amount,
                ]);
            }

            $db->commit();
            Helper::redirect('/receipts', 'Receipt recorded successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/receipts/create', 'Error creating receipt: ' . $e->getMessage(), 'error');
        }
    }
}
