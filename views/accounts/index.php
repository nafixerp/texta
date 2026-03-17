<?php
/**
 * Chart of Accounts / Ledger List
 */
use App\Helpers\Helper;

$accountGroups = $accountGroups ?? [];
$ledgers = $ledgers ?? [];
$search = $search ?? '';
$pageTitle = $pageTitle ?? 'Chart of Accounts';
?>
<div class="page-header">
    <div class="page-header-left">
        <form method="GET" action="/accounts" class="search-form">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search accounts by name or code..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search): ?>
                <a href="/accounts" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="page-header-right">
        <a href="/accounts/journal/create" class="btn btn-primary">+ New Journal Entry</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Account Name</th>
                <th>Group</th>
                <th>Nature</th>
                <th class="text-right">Balance</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($ledgers)): ?>
                <tr>
                    <td colspan="6" class="text-center">No accounts found.</td>
                </tr>
            <?php else: ?>
                <?php
                    $currentGroup = '';
                    foreach ($ledgers as $ledger):
                        $group = $ledger['group_name'] ?? 'Ungrouped';
                        if ($group !== $currentGroup):
                            $currentGroup = $group;
                ?>
                    <tr class="table-group-row">
                        <td colspan="6"><strong><?= htmlspecialchars($currentGroup) ?></strong></td>
                    </tr>
                <?php endif; ?>
                    <tr>
                        <td><?= htmlspecialchars($ledger['code'] ?? '-') ?></td>
                        <td>
                            <a href="/accounts/ledger/<?= (int)$ledger['id'] ?>">
                                <?= htmlspecialchars($ledger['name']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($ledger['group_name'] ?? '-') ?></td>
                        <td>
                            <span class="badge badge-<?= ($ledger['nature'] ?? '') === 'debit' ? 'warning' : 'info' ?>">
                                <?= htmlspecialchars(ucfirst($ledger['nature'] ?? '-')) ?>
                            </span>
                        </td>
                        <td class="text-right">
                            <?php $balance = $ledger['balance'] ?? 0; ?>
                            <span class="<?= $balance < 0 ? 'text-danger' : '' ?>">
                                <?= Helper::formatCurrency(abs($balance)) ?>
                                <?= $balance > 0 ? 'Dr' : ($balance < 0 ? 'Cr' : '') ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/accounts/ledger/<?= (int)$ledger['id'] ?>" class="btn btn-sm btn-secondary">View</a>
                                <a href="/accounts/ledger/<?= (int)$ledger['id'] ?>/edit" class="btn btn-sm btn-outline">Edit</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
