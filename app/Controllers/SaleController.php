<?php
/**
 * Sale Controller
 * Manages retail POS, wholesale billing, invoices, and journal entries
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class SaleController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $total = $db->fetch(
            "SELECT COUNT(*) as cnt FROM sales WHERE company_id = ?",
            [$companyId]
        );

        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $sales = $db->fetchAll(
            "SELECT s.*, c.name as customer_name
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             WHERE s.company_id = ?
             ORDER BY s.id DESC
             LIMIT ? OFFSET ?",
            [$companyId, $perPage, $pagination['offset']]
        );

        View::render('sales.index', [
            'pageTitle'  => 'Sales',
            'sales'      => $sales,
            'pagination' => $pagination,
        ]);
    }

    public function pos(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $products = $db->fetchAll(
            "SELECT id, name, sku, barcode, selling_price, stock_quantity, has_imei
             FROM products
             WHERE company_id = ? AND is_active = 1
             ORDER BY name ASC",
            [$companyId]
        );

        $customers = $db->fetchAll(
            "SELECT id, name, phone FROM customers WHERE company_id = ? ORDER BY name ASC",
            [$companyId]
        );

        View::render('sales.pos', [
            'pageTitle'  => 'Point of Sale',
            'products'   => $products,
            'customers'  => $customers,
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/sales', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $saleId = $db->insert('sales', [
                'invoice_number'  => Helper::generateNumber('INV', (int) $db->fetch("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM sales")['next_id']),
                'customer_id'     => (int) ($_POST['customer_id'] ?? 0) ?: null,
                'sale_date'       => date('Y-m-d H:i:s'),
                'sale_type'       => Helper::sanitize($_POST['sale_type'] ?? 'retail'),
                'subtotal'        => (float) ($_POST['subtotal'] ?? 0),
                'discount_amount' => (float) ($_POST['discount_amount'] ?? 0),
                'tax_amount'      => (float) ($_POST['tax_amount'] ?? 0),
                'total_amount'    => (float) ($_POST['total_amount'] ?? 0),
                'paid_amount'     => (float) ($_POST['paid_amount'] ?? 0),
                'payment_status'  => ((float) ($_POST['paid_amount'] ?? 0) >= (float) ($_POST['total_amount'] ?? 0)) ? 'paid' : 'pending',
                'payment_method'  => Helper::sanitize($_POST['payment_method'] ?? 'cash'),
                'notes'           => Helper::sanitize($_POST['notes'] ?? ''),
                'company_id'      => $companyId,
                'branch_id'       => Auth::branchId(),
                'created_by'      => Auth::id(),
            ]);

            if (!empty($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? 0);
                    $discount = (float) ($item['discount'] ?? 0);

                    $db->insert('sale_items', [
                        'sale_id'     => $saleId,
                        'product_id'  => $productId,
                        'variant_id'  => (int) ($item['variant_id'] ?? 0) ?: null,
                        'quantity'    => $quantity,
                        'unit_price'  => $unitPrice,
                        'discount'    => $discount,
                        'total_price' => ($quantity * $unitPrice) - $discount,
                    ]);

                    // Deduct stock
                    $db->query(
                        "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND company_id = ?",
                        [$quantity, $productId, $companyId]
                    );

                    // Handle IMEI tracking
                    if (!empty($item['imei_numbers'])) {
                        $imeis = is_array($item['imei_numbers']) ? $item['imei_numbers'] : explode(',', $item['imei_numbers']);
                        foreach ($imeis as $imei) {
                            $imei = trim($imei);
                            if ($imei) {
                                $db->update(
                                    'imei_stock',
                                    ['status' => 'sold', 'sale_id' => $saleId],
                                    'imei_number = ? AND product_id = ? AND status = ?',
                                    [$imei, $productId, 'in_stock']
                                );
                            }
                        }
                    }
                }
            }

            // Journal entry: Debit Cash/Receivable, Credit Sales
            $totalAmount = (float) ($_POST['total_amount'] ?? 0);
            $paidAmount = (float) ($_POST['paid_amount'] ?? 0);

            $journalId = $db->insert('journal_entries', [
                'entry_date'  => date('Y-m-d'),
                'reference'   => 'Sale #' . $saleId,
                'description' => 'Sales revenue',
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $salesAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Sales' LIMIT 1",
                [$companyId]
            );
            if ($salesAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $salesAccount['id'],
                    'type'             => 'credit',
                    'amount'           => $totalAmount,
                ]);
            }

            if ($paidAmount > 0) {
                $cashAccount = $db->fetch(
                    "SELECT id FROM accounts WHERE company_id = ? AND name = 'Cash' LIMIT 1",
                    [$companyId]
                );
                if ($cashAccount) {
                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => $cashAccount['id'],
                        'type'             => 'debit',
                        'amount'           => $paidAmount,
                    ]);
                }
            }

            if ($paidAmount < $totalAmount) {
                $receivableAccount = $db->fetch(
                    "SELECT id FROM accounts WHERE company_id = ? AND name = 'Accounts Receivable' LIMIT 1",
                    [$companyId]
                );
                if ($receivableAccount) {
                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => $receivableAccount['id'],
                        'type'             => 'debit',
                        'amount'           => $totalAmount - $paidAmount,
                    ]);
                }
            }

            $db->commit();
            Helper::redirect("/sales/$saleId", 'Sale completed successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/sales/pos', 'Error processing sale: ' . $e->getMessage(), 'error');
        }
    }

    public function show(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $sale = $db->fetch(
            "SELECT s.*, c.name as customer_name, c.phone as customer_phone,
                    c.address as customer_address, c.gst_number as customer_gst,
                    u.name as created_by_name
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             WHERE s.id = ? AND s.company_id = ?",
            [$id, $companyId]
        );

        if (!$sale) {
            Helper::redirect('/sales', 'Sale not found.', 'error');
        }

        $items = $db->fetchAll(
            "SELECT si.*, p.name as product_name, p.sku, p.has_imei
             FROM sale_items si
             LEFT JOIN products p ON si.product_id = p.id
             WHERE si.sale_id = ?",
            [$id]
        );

        $company = $db->fetch(
            "SELECT * FROM companies WHERE id = ?",
            [$companyId]
        );

        View::render('sales.show', [
            'pageTitle' => 'Invoice - ' . $sale['invoice_number'],
            'sale'      => $sale,
            'items'     => $items,
            'company'   => $company,
        ]);
    }

    public function wholesale(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $products = $db->fetchAll(
            "SELECT id, name, sku, barcode, wholesale_price, selling_price, stock_quantity
             FROM products
             WHERE company_id = ? AND is_active = 1
             ORDER BY name ASC",
            [$companyId]
        );

        $customers = $db->fetchAll(
            "SELECT id, name, phone, gst_number FROM customers WHERE company_id = ? AND type = 'wholesale' ORDER BY name ASC",
            [$companyId]
        );

        View::render('sales.wholesale', [
            'pageTitle'  => 'Wholesale Billing',
            'products'   => $products,
            'customers'  => $customers,
        ]);
    }

    public function storeWholesale(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/sales', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $saleId = $db->insert('sales', [
                'invoice_number'  => Helper::generateNumber('WHL', (int) $db->fetch("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM sales")['next_id']),
                'customer_id'     => (int) ($_POST['customer_id'] ?? 0),
                'sale_date'       => date('Y-m-d H:i:s'),
                'sale_type'       => 'wholesale',
                'subtotal'        => (float) ($_POST['subtotal'] ?? 0),
                'discount_amount' => (float) ($_POST['discount_amount'] ?? 0),
                'tax_amount'      => (float) ($_POST['tax_amount'] ?? 0),
                'total_amount'    => (float) ($_POST['total_amount'] ?? 0),
                'paid_amount'     => (float) ($_POST['paid_amount'] ?? 0),
                'payment_status'  => ((float) ($_POST['paid_amount'] ?? 0) >= (float) ($_POST['total_amount'] ?? 0)) ? 'paid' : 'pending',
                'payment_method'  => Helper::sanitize($_POST['payment_method'] ?? 'cash'),
                'notes'           => Helper::sanitize($_POST['notes'] ?? ''),
                'company_id'      => $companyId,
                'branch_id'       => Auth::branchId(),
                'created_by'      => Auth::id(),
            ]);

            if (!empty($_POST['items']) && is_array($_POST['items'])) {
                foreach ($_POST['items'] as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $quantity = (int) ($item['quantity'] ?? 0);
                    $unitPrice = (float) ($item['unit_price'] ?? 0);
                    $discount = (float) ($item['discount'] ?? 0);

                    $db->insert('sale_items', [
                        'sale_id'     => $saleId,
                        'product_id'  => $productId,
                        'variant_id'  => (int) ($item['variant_id'] ?? 0) ?: null,
                        'quantity'    => $quantity,
                        'unit_price'  => $unitPrice,
                        'discount'    => $discount,
                        'total_price' => ($quantity * $unitPrice) - $discount,
                    ]);

                    $db->query(
                        "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND company_id = ?",
                        [$quantity, $productId, $companyId]
                    );
                }
            }

            // Journal entry for wholesale sale
            $totalAmount = (float) ($_POST['total_amount'] ?? 0);
            $paidAmount = (float) ($_POST['paid_amount'] ?? 0);

            $journalId = $db->insert('journal_entries', [
                'entry_date'  => date('Y-m-d'),
                'reference'   => 'Wholesale Sale #' . $saleId,
                'description' => 'Wholesale sales revenue',
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $salesAccount = $db->fetch(
                "SELECT id FROM accounts WHERE company_id = ? AND name = 'Sales' LIMIT 1",
                [$companyId]
            );
            if ($salesAccount) {
                $db->insert('journal_entry_items', [
                    'journal_entry_id' => $journalId,
                    'account_id'       => $salesAccount['id'],
                    'type'             => 'credit',
                    'amount'           => $totalAmount,
                ]);
            }

            if ($paidAmount > 0) {
                $cashAccount = $db->fetch(
                    "SELECT id FROM accounts WHERE company_id = ? AND name = 'Cash' LIMIT 1",
                    [$companyId]
                );
                if ($cashAccount) {
                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => $cashAccount['id'],
                        'type'             => 'debit',
                        'amount'           => $paidAmount,
                    ]);
                }
            }

            if ($paidAmount < $totalAmount) {
                $receivableAccount = $db->fetch(
                    "SELECT id FROM accounts WHERE company_id = ? AND name = 'Accounts Receivable' LIMIT 1",
                    [$companyId]
                );
                if ($receivableAccount) {
                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => $receivableAccount['id'],
                        'type'             => 'debit',
                        'amount'           => $totalAmount - $paidAmount,
                    ]);
                }
            }

            $db->commit();
            Helper::redirect("/sales/$saleId", 'Wholesale sale completed successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/sales/wholesale', 'Error processing wholesale sale: ' . $e->getMessage(), 'error');
        }
    }
}
