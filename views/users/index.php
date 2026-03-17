<?php
/**
 * User List
 */
use App\Helpers\Helper;

$users = $users ?? [];
$pageTitle = $pageTitle ?? 'Users';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Users</h3>
    </div>
    <div class="page-header-right">
        <a href="/users/create" class="btn btn-primary">+ Add User</a>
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
                <th>Email</th>
                <th>Role</th>
                <th>Branch</th>
                <th>Last Login</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" class="text-center">No users found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($user['email'] ?? '') ?></td>
                        <td>
                            <?php
                                $role = $user['role'] ?? 'cashier';
                                $roleClass = match($role) {
                                    'admin' => 'badge-danger',
                                    'manager' => 'badge-primary',
                                    'hr' => 'badge-info',
                                    default => 'badge-secondary'
                                };
                            ?>
                            <span class="badge <?= $roleClass ?>"><?= ucfirst(str_replace('_', ' ', htmlspecialchars($role))) ?></span>
                        </td>
                        <td><?= htmlspecialchars($user['branch_name'] ?? '-') ?></td>
                        <td><?= !empty($user['last_login']) ? htmlspecialchars(Helper::formatDate($user['last_login'], 'd-m-Y H:i')) : 'Never' ?></td>
                        <td>
                            <?php if (!empty($user['is_active'])): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="/users/<?= (int)$user['id'] ?>/edit" class="btn btn-sm btn-secondary" title="Edit">Edit</a>
                                <form method="POST" action="/users/<?= (int)$user['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this user?')">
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
