<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Offers &amp; Discounts</h1>
        <a href="/offers/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Offer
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
                            <th>Value</th>
                            <th>Period</th>
                            <th>Applicable To</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($offers)): ?>
                            <?php foreach ($offers as $offer): ?>
                                <tr>
                                    <td><?= htmlspecialchars($offer['name'] ?? '') ?></td>
                                    <td>
                                        <span class="badge bg-<?= match($offer['offer_type'] ?? '') {
                                            'percentage' => 'primary',
                                            'flat' => 'success',
                                            'bogo' => 'warning',
                                            'combo' => 'info',
                                            'bundle' => 'secondary',
                                            default => 'light text-dark'
                                        } ?>">
                                            <?= ucfirst(htmlspecialchars($offer['offer_type'] ?? '')) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (($offer['offer_type'] ?? '') === 'percentage'): ?>
                                            <?= htmlspecialchars($offer['discount_value'] ?? 0) ?>%
                                        <?php elseif (($offer['offer_type'] ?? '') === 'bogo'): ?>
                                            Buy One Get One
                                        <?php else: ?>
                                            <?= \App\Helpers\Helper::formatCurrency((float)($offer['discount_value'] ?? 0)) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($offer['start_date'] ?? '') ?>
                                        <br>to <?= htmlspecialchars($offer['end_date'] ?? '') ?>
                                    </td>
                                    <td>
                                        <?= ucfirst(str_replace('_', ' ', htmlspecialchars($offer['applicable_to'] ?? 'all'))) ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $isActive = !empty($offer['is_active']);
                                            $now = date('Y-m-d');
                                            $isExpired = !empty($offer['end_date']) && $offer['end_date'] < $now;
                                            $notStarted = !empty($offer['start_date']) && $offer['start_date'] > $now;
                                        ?>
                                        <?php if (!$isActive): ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php elseif ($isExpired): ?>
                                            <span class="badge bg-danger">Expired</span>
                                        <?php elseif ($notStarted): ?>
                                            <span class="badge bg-info">Scheduled</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="/offers/<?= (int)$offer['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="/offers/delete/<?= (int)$offer['id'] ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this offer?')">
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No offers found. <a href="/offers/create">Create your first offer</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
