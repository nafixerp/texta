<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Brands</h1>
        <a href="/brands/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Brand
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
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($brands)): ?>
                            <?php foreach ($brands as $brand): ?>
                                <tr>
                                    <td><?= htmlspecialchars($brand['name']) ?></td>
                                    <td>
                                        <?php if (!empty($brand['type'])): ?>
                                            <span class="badge bg-<?= match($brand['type'] ?? '') {
                                                'textile' => 'primary',
                                                'mobile' => 'success',
                                                'accessory' => 'secondary',
                                                default => 'light text-dark'
                                            } ?>">
                                                <?= ucfirst(htmlspecialchars($brand['type'])) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (isset($brand['is_active']) && !$brand['is_active']): ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="/brands/<?= (int)$brand['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="/brands/delete/<?= (int)$brand['id'] ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this brand?')">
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
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No brands found. <a href="/brands/create">Add your first brand</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
