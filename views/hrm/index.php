<?php
/**
 * Employee List
 */
use App\Helpers\Helper;

$employees = $employees ?? [];
$pagination = $pagination ?? [];
$search = $search ?? '';
$pageTitle = $pageTitle ?? 'Employees';
?>
<div class="page-header">
    <div class="page-header-left">
        <form method="GET" action="/hrm" class="search-form">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by name, code, designation..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search): ?>
                <a href="/hrm" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="page-header-right">
        <a href="/hrm/create" class="btn btn-primary">+ Add Employee</a>
    </div>
</div>

<?php if ($message = Helper::flash('message')): ?>
    <div class="alert alert-<?= Helper::flash('message_type') ?: 'success' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Department</th>
                <th>Branch</th>
                <th class="text-right">Salary</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($employees)): ?>
                <tr>
                    <td colspan="8" class="text-center">No employees found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($employees as $employee): ?>
                    <tr>
                        <td><?= htmlspecialchars($employee['employee_code'] ?? '') ?></td>
                        <td><?= htmlspecialchars($employee['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($employee['designation'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($employee['department'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($employee['branch_name'] ?? '-') ?></td>
                        <td class="text-right"><?= Helper::formatCurrency((float)($employee['basic_salary'] ?? 0)) ?></td>
                        <td>
                            <?php
                                $status = $employee['status'] ?? 'active';
                                $statusClass = match($status) {
                                    'active' => 'badge-success',
                                    'resigned' => 'badge-warning',
                                    'terminated' => 'badge-danger',
                                    default => 'badge-info'
                                };
                            ?>
                            <span class="badge <?= $statusClass ?>"><?= ucfirst(htmlspecialchars($status)) ?></span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/hrm/<?= (int)$employee['id'] ?>/edit" class="btn btn-sm btn-secondary" title="Edit">Edit</a>
                                <form method="POST" action="/hrm/<?= (int)$employee['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this employee?')">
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
            <a href="/hrm?page=<?= $pagination['current_page'] - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-sm btn-outline">&laquo; Previous</a>
        <?php endif; ?>

        <span class="pagination-info">
            Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
            (<?= $pagination['total'] ?> total)
        </span>

        <?php if ($pagination['has_next']): ?>
            <a href="/hrm?page=<?= $pagination['current_page'] + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-sm btn-outline">Next &raquo;</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
