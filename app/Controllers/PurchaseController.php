<?php
/**
 * Purchase Controller
 * Manages purchase orders, stock receiving, and journal entries
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class PurchaseController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $total = $db->fetch(
            "SELECT COUNT(*) as cnt FROM purchases WHERE company_id = ?",
            [$companyId]
        );

        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $purchases = $db->fetchAll(
            "SELECT p.*, s.name as supplier_name
             FROM purchases p
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.company_id = ?
             ORDER BY p.id DESC
             LIMIT ? OFFSET ?",
            [$companyId, $perPage, $pagination['offset']]
        );

        View::render('purchases.index', [
            'pageTitle'  => 'Purchases',
            'purchases'  => $purchases,
            'pagination' => $pagination,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $suppliers = $db->fetchAll(
            "SELECT id, name FROM suppliers WHERE company_id = ? ORDER BY name ASC",
            [$companyId]
        );

        $products = $db->fetchAll(
            "SELECT id, name, sku, purchase_price FROM products WHERE company_id = ? AND is_active = 1 ORDER BY name ASC",
            [$companyId]
        );

        View::render('purchases.create', [
            'pageTitle' => 'New Purchase',
            'suppliers' => $suppliers,
            'products'  => $products,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/purchases', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $purchaseId = $db->insert('purchases', [
                'purchase_number' => Helper::generateNumber('PUR', (int) $db->fetch("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM purchases")['next_id']),
                'supplier_id'     => (int) ($_POST['supplier_id'] ?? 0),
                'purchase_date'   => Helper::sanitize($_POST['purchase_date'] ?? date('Y-m-d')),
                'total_amount'    => (float) ($_POST['total_amount'] ?? 0),
                'discount_amount' => (float) ($_POST['discount_amount'] ?? 0),
                'tax_amount'      => (float) ($_POST['tax_amount'] ?? 0),
                'paid_amount'     => (float) ($_POST['paid_amount'] ?? 0),
                'payment_status'  => Helper::sanitize($_POST['payment_status'] ?? 'pending'),
                'payment_method'  => Helper::sanitize($_POST['payment_method'] ?? 'cash'),
                'status'          => 'received',
                'notes'           => Helper::sanitize($_POST['notes'] ?? ''),
                'company_id'      => $companyId,
                'created_by'      => Auth::id(),
            ]);

            if (!empty($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? 0);

                    $db->insert('purchase_items', [
                        'purchase_id'  => $purchaseId,
                        'product_id'   => $productId,
                        'variant_id'   => (int) ($item['variant_id'] ?? 0) ?: null,
                        'quantity'     => $quantity,
                        'unit_price'   => $unitPrice,
                        'total_price'  => $quantity * $unitPrice,
                    ]);

                    // Update product stock
                    $db->query(
                        "UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ? AND company_id = ?",
                        [$quantity, $productId, $companyId]
                    );
                }
            }

            // Create journal entry: Debit Purchase, Credit Cash/Payable
            $totalAmount = (float) ($_POST['total_amount'] ?? 0);
            $paidAmount = (float) ($_POST['paid_amount'] ?? 0);

            $journalId = $db->insert('journal_entries', [
                'entry_date'  => Helper::sanitize($_POST['purchase_date'] ?? date('Y-m-d')),
                'reference'   => 'Purchase #' . $purchaseId,
                'description' => 'Purchase from supplier',
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            // Debit: Purchase Account
            $purchaseAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Purchases' LIMIT 1",
                [$companyId]
            );
            if ($purchaseAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $purchaseAccount['id'],
                    'type'             => 'debit',
                    'amount'           => $totalAmount,
                ]);
            }

            // Credit: Cash or Accounts Payable
            if ($paidAmount > 0) {
                $cashAccount = $db->fetch(
                    "SELECT id FROM accounts WHERE company_id = ? AND name = 'Cash' LIMIT 1",
                    [$companyId]
                );
                if ($cashAccount) {
                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => $cashAccount['id'],
                        'type'             => 'credit',
                        'amount'           => $paidAmount,
                    ]);
                }
            }

            if ($paidAmount < $totalAmount) {
                $payableAccount = $db->fetch(
                    "SELECT id FROM accounts WHERE company_id = ? AND name = 'Accounts Payable' LIMIT 1",
                    [$companyId]
                );
                if ($payableAccount) {
                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => $payableAccount['id'],
                        'type'             => 'credit',
                        'amount'           => $totalAmount - $paidAmount,
                    ]);
                }
            }

            $db->commit();
            Helper::redirect('/purchases', 'Purchase created successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/purchases/create', 'Error creating purchase: ' . $e->getMessage(), 'error');
        }
    }

    public function show(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $purchase = $db->fetch(
            "SELECT p.*, s.name as supplier_name, s.phone as supplier_phone, s.address as supplier_address
             FROM purchases p
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.id = ? AND p.company_id = ?",
            [$id, $companyId]
        );

        if (!$purchase) {
            Helper::redirect('/purchases', 'Purchase not found.', 'error');
        }

        $items = $db->fetchAll(
            "SELECT pi.*, pr.name as product_name, pr.sku
             FROM purchase_items pi
             LEFT JOIN products pr ON pi.product_id = pr.id
             WHERE pi.purchase_id = ?",
            [$id]
        );

        View::render('purchases.show', [
            'pageTitle' => 'Purchase Details - ' . $purchase['purchase_number'],
            'purchase'  => $purchase,
            'items'     => $items,
        ]);
    }

    public function receive(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/purchases', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $purchase = $db->fetch(
                "SELECT * FROM purchases WHERE id = ? AND company_id = ? AND status = 'pending'",
                [$id, $companyId]
            );

            if (!$purchase) {
                Helper::redirect('/purchases', 'Purchase not found or already received.', 'error');
            }

            $db->update('purchases', ['status' => 'received'], 'id = ?', [$id]);

            $items = $db->fetchAll(
                "SELECT * FROM purchase_items WHERE purchase_id = ?",
                [$id]
            );

            foreach ($items as $item) {
                $db->query(
                    "UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ? AND company_id = ?",
                    [$item['quantity'], $item['product_id'], $companyId]
                );
            }

            $db->commit();
            Helper::redirect("/purchases/$id", 'Purchase marked as received. Stock updated.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect("/purchases/$id", 'Error receiving purchase: ' . $e->getMessage(), 'error');
        }
    }
}
