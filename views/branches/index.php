<?php
/**
 * Branch List
 */
use App\Helpers\Helper;

$branches = $branches ?? [];
$pageTitle = $pageTitle ?? 'Branches';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Branches</h3>
    </div>
    <div class="page-header-right">
        <a href="/branches/create" class="btn btn-primary">+ Add Branch</a>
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
                <th>Name</th>
                <th>Code</th>
                <th>Phone</th>
                <th class="text-center">Warehouse</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($branches)): ?>
                <tr>
                    <td colspan="6" class="text-center">No branches found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($branches as $branch): ?>
                    <tr>
                        <td><?= htmlspecialchars($branch['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($branch['code'] ?? '') ?></td>
                        <td><?= htmlspecialchars($branch['phone'] ?? '-') ?></td>
                        <td class="text-center">
                            <?php if (!empty($branch['is_warehouse'])): ?>
                                <span class="badge badge-info">Yes</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">No</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($branch['is_active'])): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/branches/<?= (int)$branch['id'] ?>/edit" class="btn btn-sm btn-secondary" title="Edit">Edit</a>
                                <form method="POST" action="/branches/<?= (int)$branch['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this branch?')">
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
