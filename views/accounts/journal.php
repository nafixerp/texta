<?php
/**
 * Journal Entries List
 */
use App\Helpers\Helper;

$entries = $entries ?? [];
$pagination = $pagination ?? [];
$dateFrom = $dateFrom ?? '';
$dateTo = $dateTo ?? '';
$pageTitle = $pageTitle ?? 'Journal Entries';
?>
<div class="page-header">
    <div class="page-header-left">
        <a href="/accounts" class="btn btn-outline">Back to Accounts</a>
    </div>
    <div class="page-header-right">
        <a href="/accounts/journal/create" class="btn btn-primary">+ New Journal Entry</a>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="/accounts/journal" class="filter-form">
        <div class="form-group">
            <label class="form-label">From Date</label>
            <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
        </div>
        <div class="form-group">
            <label class="form-label">To Date</label>
            <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
        </div>
        <button type="submit" class="btn btn-secondary">Filter</button>
        <?php if ($dateFrom || $dateTo): ?>
            <a href="/accounts/journal" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Voucher No</th>
                <th>Type</th>
                <th>Narration</th>
                <th class="text-right">Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($entries)): ?>
                <tr>
                    <td colspan="6" class="text-center">No journal entries found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td><?= Helper::formatDate($entry['date'] ?? '') ?></td>
                        <td>
                            <a href="/accounts/journal/<?= (int)$entry['id'] ?>">
                                <?= htmlspecialchars($entry['voucher_number'] ?? '-') ?>
                            </a>
                        </td>
                        <td>
                            <span class="badge badge-secondary"><?= htmlspecialchars(ucfirst($entry['voucher_type'] ?? 'journal')) ?></span>
                        </td>
                        <td><?= htmlspecialchars($entry['narration'] ?? '-') ?></td>
                        <td class="text-right"><?= Helper::formatCurrency($entry['total_amount'] ?? 0) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="/accounts/journal/<?= (int)$entry['id'] ?>" class="btn btn-sm btn-secondary">View</a>
                                <form method="POST" action="/accounts/journal/<?= (int)$entry['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this journal entry?')">
                                    <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="pagination">
        <?php if ($pagination['has_prev']): ?>
            <a href="/accounts/journal?page=<?= $pagination['current_page'] - 1 ?><?= $dateFrom ? '&date_from=' . urlencode($dateFrom) : '' ?><?= $dateTo ? '&date_to=' . urlencode($dateTo) : '' ?>" class="btn btn-sm btn-outline">&laquo; Previous</a>
        <?php endif; ?>

        <span class="pagination-info">
            Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
            (<?= $pagination['total'] ?> total)
        </span>

        <?php if ($pagination['has_next']): ?>
            <a href="/accounts/journal?page=<?= $pagination['current_page'] + 1 ?><?= $dateFrom ? '&date_from=' . urlencode($dateFrom) : '' ?><?= $dateTo ? '&date_to=' . urlencode($dateTo) : '' ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
