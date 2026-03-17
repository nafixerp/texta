<?php
/**
 * Account Controller
 * Manages chart of accounts, ledgers, journal entries, and financial reports
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class AccountController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $accounts = $db->fetchAll(
            "SELECT * FROM accounts WHERE company_id = ? ORDER BY account_type, name ASC",
            [$companyId]
        );

        View::render('accounts.index', [
            'pageTitle' => 'Chart of Accounts',
            'accounts'  => $accounts,
        ]);
    }

    public function ledger(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $fromDate = Helper::sanitize($_GET['from'] ?? date('Y-m-01'));
        $toDate = Helper::sanitize($_GET['to'] ?? date('Y-m-d'));

        $account = $db->fetch(
            "SELECT * FROM accounts WHERE id = ? AND company_id = ?",
            [$id, $companyId]
        );

        if (!$account) {
            Helper::redirect('/accounts', 'Account not found.', 'error');
        }

        $transactions = $db->fetchAll(
            "SELECT jei.*, je.entry_date, je.reference, je.description
             FROM journal_entry_items jei
             JOIN journal_entries je ON jei.journal_entry_id = je.id
             WHERE jei.account_id = ? AND je.company_id = ?
               AND je.entry_date BETWEEN ? AND ?
             ORDER BY je.entry_date ASC, je.id ASC",
            [$id, $companyId, $fromDate, $toDate]
        );

        $openingBalance = $db->fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) as total_debit,
                COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) as total_credit
             FROM journal_entry_items jei
             JOIN journal_entries je ON jei.journal_entry_id = je.id
             WHERE jei.account_id = ? AND je.company_id = ? AND je.entry_date < ?",
            [$id, $companyId, $fromDate]
        );

        View::render('accounts.ledger', [
            'pageTitle'      => 'Ledger - ' . $account['name'],
            'account'        => $account,
            'transactions'   => $transactions,
            'openingBalance' => $openingBalance,
            'fromDate'       => $fromDate,
            'toDate'         => $toDate,
        ]);
    }

    public function trialBalance(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $asOfDate = Helper::sanitize($_GET['date'] ?? date('Y-m-d'));

        $accounts = $db->fetchAll(
            "SELECT a.id, a.name, a.account_type,
                    COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) as total_debit,
                    COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) as total_credit
             FROM accounts a
             LEFT JOIN journal_entry_items jei ON a.id = jei.account_id
             LEFT JOIN journal_entries je ON jei.journal_entry_id = je.id AND je.entry_date <= ?
             WHERE a.company_id = ?
             GROUP BY a.id, a.name, a.account_type
             ORDER BY a.account_type, a.name",
            [$asOfDate, $companyId]
        );

        View::render('accounts.trial_balance', [
            'pageTitle' => 'Trial Balance',
            'accounts'  => $accounts,
            'asOfDate'  => $asOfDate,
        ]);
    }

    public function profitLoss(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $fromDate = Helper::sanitize($_GET['from'] ?? date('Y-01-01'));
        $toDate = Helper::sanitize($_GET['to'] ?? date('Y-m-d'));

        $income = $db->fetchAll(
            "SELECT a.name,
                    COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) as balance
             FROM accounts a
             LEFT JOIN journal_entry_items jei ON a.id = jei.account_id
             LEFT JOIN journal_entries je ON jei.journal_entry_id = je.id
                AND je.entry_date BETWEEN ? AND ?
             WHERE a.company_id = ? AND a.account_type = 'income'
             GROUP BY a.id, a.name
             ORDER BY a.name",
            [$fromDate, $toDate, $companyId]
        );

        $expenses = $db->fetchAll(
            "SELECT a.name,
                    COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) as balance
             FROM accounts a
             LEFT JOIN journal_entry_items jei ON a.id = jei.account_id
             LEFT JOIN journal_entries je ON jei.journal_entry_id = je.id
                AND je.entry_date BETWEEN ? AND ?
             WHERE a.company_id = ? AND a.account_type = 'expense'
             GROUP BY a.id, a.name
             ORDER BY a.name",
            [$fromDate, $toDate, $companyId]
        );

        $totalIncome = array_sum(array_column($income, 'balance'));
        $totalExpenses = array_sum(array_column($expenses, 'balance'));

        View::render('accounts.profit_loss', [
            'pageTitle'     => 'Profit & Loss',
            'income'        => $income,
            'expenses'      => $expenses,
            'totalIncome'   => $totalIncome,
            'totalExpenses' => $totalExpenses,
            'netProfit'     => $totalIncome - $totalExpenses,
            'fromDate'      => $fromDate,
            'toDate'        => $toDate,
        ]);
    }

    public function balanceSheet(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $asOfDate = Helper::sanitize($_GET['date'] ?? date('Y-m-d'));

        $assets = $db->fetchAll(
            "SELECT a.name,
                    COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) as balance
             FROM accounts a
             LEFT JOIN journal_entry_items jei ON a.id = jei.account_id
             LEFT JOIN journal_entries je ON jei.journal_entry_id = je.id AND je.entry_date <= ?
             WHERE a.company_id = ? AND a.account_type = 'asset'
             GROUP BY a.id, a.name
             ORDER BY a.name",
            [$asOfDate, $companyId]
        );

        $liabilities = $db->fetchAll(
            "SELECT a.name,
                    COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) as balance
             FROM accounts a
             LEFT JOIN journal_entry_items jei ON a.id = jei.account_id
             LEFT JOIN journal_entries je ON jei.journal_entry_id = je.id AND je.entry_date <= ?
             WHERE a.company_id = ? AND a.account_type = 'liability'
             GROUP BY a.id, a.name
             ORDER BY a.name",
            [$asOfDate, $companyId]
        );

        $equity = $db->fetchAll(
            "SELECT a.name,
                    COALESCE(SUM(CASE WHEN jei.type = 'credit' THEN jei.amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN jei.type = 'debit' THEN jei.amount ELSE 0 END), 0) as balance
             FROM accounts a
             LEFT JOIN journal_entry_items jei ON a.id = jei.account_id
             LEFT JOIN journal_entries je ON jei.journal_entry_id = je.id AND je.entry_date <= ?
             WHERE a.company_id = ? AND a.account_type = 'equity'
             GROUP BY a.id, a.name
             ORDER BY a.name",
            [$asOfDate, $companyId]
        );

        View::render('accounts.balance_sheet', [
            'pageTitle'        => 'Balance Sheet',
            'assets'           => $assets,
            'liabilities'      => $liabilities,
            'equity'           => $equity,
            'totalAssets'      => array_sum(array_column($assets, 'balance')),
            'totalLiabilities' => array_sum(array_column($liabilities, 'balance')),
            'totalEquity'      => array_sum(array_column($equity, 'balance')),
            'asOfDate'         => $asOfDate,
        ]);
    }

    public function journal(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 25;

        $total = $db->fetch(
            "SELECT COUNT(*) as cnt FROM journal_entries WHERE company_id = ?",
            [$companyId]
        );

        $pagination = Helper::paginate((int) $total['cnt'], $perPage, $page);

        $entries = $db->fetchAll(
            "SELECT je.*, u.name as created_by_name
             FROM journal_entries je
             LEFT JOIN users u ON je.created_by = u.id
             WHERE je.company_id = ?
             ORDER BY je.entry_date DESC, je.id DESC
             LIMIT ? OFFSET ?",
            [$companyId, $perPage, $pagination['offset']]
        );

        View::render('accounts.journal', [
            'pageTitle'  => 'Journal Entries',
            'entries'    => $entries,
            'pagination' => $pagination,
        ]);
    }

    public function createJournal(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $accounts = $db->fetchAll(
            "SELECT id, name, account_type FROM accounts WHERE company_id = ? ORDER BY name ASC",
            [$companyId]
        );

        View::render('accounts.journal_create', [
            'pageTitle' => 'New Journal Entry',
            'accounts'  => $accounts,
        ]);
    }

    public function storeJournal(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/accounts/journal', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            $journalId = $db->insert('journal_entries', [
                'entry_date'  => Helper::sanitize($_POST['entry_date'] ?? date('Y-m-d')),
                'reference'   => Helper::sanitize($_POST['reference'] ?? ''),
                'description' => Helper::sanitize($_POST['description'] ?? ''),
                'company_id'  => $companyId,
                'created_by'  => Auth::id(),
            ]);

            $totalDebit = 0;
            $totalCredit = 0;

            if (!empty($_POST['entries']) && is_array($_POST['entries'])) {
                foreach ($_POST['entries'] as $entry) {
                    $amount = (float) ($entry['amount'] ?? 0);
                    $type = Helper::sanitize($entry['type'] ?? 'debit');

                    if ($amount <= 0) {
                        continue;
                    }

                    $db->insert('journal_entry_items', [
                        'journal_entry_id' => $journalId,
                        'account_id'       => (int) ($entry['account_id'] ?? 0),
                        'type'             => $type,
                        'amount'           => $amount,
                    ]);

                    if ($type === 'debit') {
                        $totalDebit += $amount;
                    } else {
                        $totalCredit += $amount;
                    }
                }
            }

            if (abs($totalDebit - $totalCredit) > 0.01) {
                $db->rollback();
                Helper::redirect('/accounts/journal/create', 'Debit and credit totals must be equal.', 'error');
                return;
            }

            $db->commit();
            Helper::redirect('/accounts/journal', 'Journal entry created successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/accounts/journal/create', 'Error creating journal entry: ' . $e->getMessage(), 'error');
        }
    }
}
