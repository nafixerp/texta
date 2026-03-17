<?php
/**
 * Supplier List
 */
use App\Helpers\Helper;

$suppliers = $suppliers ?? [];
$pagination = $pagination ?? [];
$search = $search ?? '';
$pageTitle = $pageTitle ?? 'Suppliers';
?>
<div class="page-header">
    <div class="page-header-left">
        <form method="GET" action="/suppliers" class="search-form">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search suppliers by name, phone, email..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search): ?>
                <a href="/suppliers" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="page-header-right">
        <a href="/suppliers/create" class="btn btn-primary">+ Add Supplier</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Contact Person</th>
                <th>Phone</th>
                <th>Email</th>
                <th>City</th>
                <th>GST Number</th>
                <th class="text-right">Outstanding</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($suppliers)): ?>
                <tr>
                    <td colspan="8" class="text-center">No suppliers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($suppliers as $supplier): ?>
                    <tr>
                        <td><?= htmlspecialchars($supplier['name']) ?></td>
                        <td><?= htmlspecialchars($supplier['contact_person'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($supplier['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($supplier['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($supplier['city'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($supplier['gst_number'] ?? '-') ?></td>
                        <td class="text-right">
                            <?php $outstanding = $supplier['outstanding'] ?? 0; ?>
                            <span class="<?= $outstanding > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= Helper::formatCurrency($outstanding) ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/suppliers/<?= (int)$supplier['id'] ?>/edit" class="btn btn-sm btn-secondary" title="Edit">Edit</a>
                                <a href="/suppliers/<?= (int)$supplier['id'] ?>/statement" class="btn btn-sm btn-outline" title="Statement">Statement</a>
                                <form method="POST" action="/suppliers/<?= (int)$supplier['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this supplier?')">
                                    <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">Delete</button>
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
            <a href="/suppliers?page=<?= $pagination['current_page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-sm btn-outline">&laquo; Previous</a>
        <?php endif; ?>

        <span class="pagination-info">
            Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
            (<?= $pagination['total'] ?> total)
        </span>

        <?php if ($pagination['has_next']): ?>
            <a href="/suppliers?page=<?= $pagination['current_page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
