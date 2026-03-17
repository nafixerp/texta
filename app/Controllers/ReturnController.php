<?php
/**
 * Return Controller
 * Manages sales returns and purchase returns with stock restoration
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class ReturnController
{
    public function salesReturn(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $sales = $db->fetchAll(
            "SELECT s.id, s.invoice_number, s.sale_date, s.total_amount, c.name as customer_name
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             WHERE s.company_id = ?
             ORDER BY s.id DESC LIMIT 100",
            [$companyId]
        );

        View::render('returns.sales', [
            'pageTitle' => 'Sales Return',
            'sales'     => $sales,
        ]);
    }

    public function storeSalesReturn(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/returns/sales', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $saleId = (int) ($_POST['sale_id'] ?? 0);
            $reason = Helper::sanitize($_POST['reason'] ?? '');

            $sale = $db->fetch(
                "SELECT * FROM sales WHERE id = ? AND company_id = ?",
                [$saleId, $companyId]
            );

            if (!$sale) {
                Helper::redirect('/returns/sales', 'Sale not found.', 'error');
            }

            $returnId = $db->insert('sales_returns', [
                'sale_id'     => $saleId,
                'return_date' => date('Y-m-d'),
                'reason'      => $reason,
                'total_amount'=> 0,
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $totalReturnAmount = 0;

            if (!empty($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? 0);

                    if ($quantity <= 0) continue;

                    $lineTotal = $quantity * $unitPrice;
                    $totalReturnAmount += $lineTotal;

                    $db->insert('sales_return_items', [
                        'sales_return_id' => $returnId,
                        'product_id'      => $productId,
                        'quantity'        => $quantity,
                        'unit_price'      => $unitPrice,
                        'total_price'     => $lineTotal,
                    ]);

                    // Restore stock
                    $db->query(
                        "UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ? AND company_id = ?",
                        [$quantity, $productId, $companyId]
                    );

                    // Restore IMEI if applicable
                    if (!empty($item['imei_numbers'])) {
                        $imeis = is_array($item['imei_numbers']) ? $item['imei_numbers'] : explode(',', $item['imei_numbers']);
                        foreach ($imeis as $imei) {
                            $imei = trim($imei);
                            if ($imei) {
                                $db->update(
                                    'imei_stock',
                                    ['status' => 'in_stock', 'sale_id' => null],
                                    'imei_number = ? AND product_id = ?',
                                    [$imei, $productId]
                                );
                            }
                        }
                    }
                }
            }

            $db->update('sales_returns', ['total_amount' => $totalReturnAmount], 'id = ?', [$returnId]);

            // Journal entry: Debit Sales Returns, Credit Cash/Receivable
            $journalId = $db->insert('journal_entries', [
                'entry_date'  => date('Y-m-d'),
                'reference'   => 'Sales Return #' . $returnId,
                'description' => 'Sales return for Invoice ' . $sale['invoice_number'],
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $salesReturnAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Sales Returns' LIMIT 1",
                [$companyId]
            );
            if ($salesReturnAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $salesReturnAccount['id'],
                    'type'             => 'debit',
                    'amount'           => $totalReturnAmount,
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
                    'amount'           => $totalReturnAmount,
                ]);
            }

            $db->commit();
            Helper::redirect('/returns/sales', 'Sales return processed successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/returns/sales', 'Error processing sales return: ' . $e->getMessage(), 'error');
        }
    }

    public function purchaseReturn(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $purchases = $db->fetchAll(
            "SELECT p.id, p.purchase_number, p.purchase_date, p.total_amount, s.name as supplier_name
             FROM purchases p
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.company_id = ?
             ORDER BY p.id DESC LIMIT 100",
            [$companyId]
        );

        View::render('returns.purchase', [
            'pageTitle'  => 'Purchase Return',
            'purchases'  => $purchases,
        ]);
    }

    public function storePurchaseReturn(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/returns/purchase', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $purchaseId = (int) ($_POST['purchase_id'] ?? 0);
            $reason = Helper::sanitize($_POST['reason'] ?? '');

            $purchase = $db->fetch(
                "SELECT * FROM purchases WHERE id = ? AND company_id = ?",
                [$purchaseId, $companyId]
            );

            if (!$purchase) {
                Helper::redirect('/returns/purchase', 'Purchase not found.', 'error');
            }

            $returnId = $db->insert('purchase_returns', [
                'purchase_id' => $purchaseId,
                'return_date' => date('Y-m-d'),
                'reason'      => $reason,
                'total_amount'=> 0,
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $totalReturnAmount = 0;

            if (!empty($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? 0);

                    if ($quantity <= 0) continue;

                    $lineTotal = $quantity * $unitPrice;
                    $totalReturnAmount += $lineTotal;

                    $db->insert('purchase_return_items', [
                        'purchase_return_id' => $returnId,
                        'product_id'         => $productId,
                        'quantity'           => $quantity,
                        'unit_price'         => $unitPrice,
                        'total_price'        => $lineTotal,
                    ]);

                    // Deduct stock (returning to supplier)
                    $db->query(
                        "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND company_id = ?",
                        [$quantity, $productId, $companyId]
                    );
                }
            }

            $db->update('purchase_returns', ['total_amount' => $totalReturnAmount], 'id = ?', [$returnId]);

            // Journal entry: Debit Cash/Payable, Credit Purchase Returns
            $journalId = $db->insert('journal_entries', [
                'entry_date'  => date('Y-m-d'),
                'reference'   => 'Purchase Return #' . $returnId,
                'description' => 'Purchase return for ' . $purchase['purchase_number'],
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
                    'amount'           => $totalReturnAmount,
                ]);
            }

            $purchaseReturnAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Purchase Returns' LIMIT 1",
                [$companyId]
            );
            if ($purchaseReturnAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $purchaseReturnAccount['id'],
                    'type'             => 'credit',
                    'amount'           => $totalReturnAmount,
                ]);
            }

            $db->commit();
            Helper::redirect('/returns/purchase', 'Purchase return processed successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/returns/purchase', 'Error processing purchase return: ' . $e->getMessage(), 'error');
        }
    }
}
