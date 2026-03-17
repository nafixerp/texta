<?php
/**
 * Customer List
 */
use App\Helpers\Helper;

$customers = $customers ?? [];
$pagination = $pagination ?? [];
$search = $search ?? '';
$pageTitle = $pageTitle ?? 'Customers';
?>
<div class="page-header">
    <div class="page-header-left">
        <form method="GET" action="/customers" class="search-form">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search customers by name, phone, email..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search): ?>
                <a href="/customers" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="page-header-right">
        <a href="/customers/create" class="btn btn-primary">+ Add Customer</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Type</th>
                <th class="text-right">Credit Limit</th>
                <th class="text-right">Outstanding</th>
                <th class="text-right">Loyalty Points</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="8" class="text-center">No customers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($customer['name']) ?>
                            <?php if (empty($customer['is_active'])): ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($customer['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($customer['email'] ?? '-') ?></td>
                        <td>
                            <span class="badge badge-info"><?= htmlspecialchars(ucfirst($customer['customer_type'] ?? 'retail')) ?></span>
                        </td>
                        <td class="text-right"><?= Helper::formatCurrency($customer['credit_limit'] ?? 0) ?></td>
                        <td class="text-right">
                            <?php $outstanding = $customer['outstanding'] ?? 0; ?>
                            <span class="<?= $outstanding > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= Helper::formatCurrency($outstanding) ?>
                            </span>
                        </td>
                        <td class="text-right"><?= number_format($customer['loyalty_points'] ?? 0) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="/customers/<?= (int)$customer['id'] ?>/edit" class="btn btn-sm btn-secondary" title="Edit">Edit</a>
                                <a href="/customers/<?= (int)$customer['id'] ?>/statement" class="btn btn-sm btn-outline" title="Statement">Statement</a>
                                <form method="POST" action="/customers/<?= (int)$customer['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this customer?')">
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
            <a href="/customers?page=<?= $pagination['current_page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-sm btn-outline">&laquo; Previous</a>
        <?php endif; ?>

        <span class="pagination-info">
            Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
            (<?= $pagination['total'] ?> total)
        </span>

        <?php if ($pagination['has_next']): ?>
            <a href="/customers?page=<?= $pagination['current_page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
