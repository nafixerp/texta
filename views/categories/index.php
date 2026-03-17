<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Categories</h1>
        <a href="/categories/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Category
        </a>
    </div>

    <?php if ($message = \App\Helpers\Helper::flash('message')): ?>
        <div class="alert alert-<?= \App\Helpers\Helper::flash('message_type') ?: 'success' ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Parent</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categories)): ?>
                            <?php
                            // Build parent lookup map
                            $categoryMap = [];
                            foreach ($categories as $cat) {
                                $categoryMap[$cat['id']] = $cat['name'];
                            }
                            ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= htmlspecialchars($category['name']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= match($category['type'] ?? 'general') {
                                            'textile' => 'primary',
                                            'mobile' => 'success',
                                            'accessory' => 'secondary',
                                            default => 'light text-dark'
                                        } ?>">
                                            <?= ucfirst(htmlspecialchars($category['type'] ?? 'general')) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($category['parent_id']) && isset($categoryMap[$category['parent_id']])): ?>
                                            <?= htmlspecialchars($categoryMap[$category['parent_id']]) ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (isset($category['is_active']) && !$category['is_active']): ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="/categories/<?= (int)$category['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="/categories/delete/<?= (int)$category['id'] ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            <input type="hidden" name="csrf_token" value="<?= \App\Helpers\Helper::csrf() ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No categories found. <a href="/categories/create">Add your first category</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
