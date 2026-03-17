<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Products</h1>
        <a href="/products/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Product
        </a>
    </div>

    <?php if ($message = \App\Helpers\Helper::flash('message')): ?>
        <div class="alert alert-<?= \App\Helpers\Helper::flash('message_type') ?: 'success' ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="/products" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control" placeholder="Search by name, SKU or barcode..." value="<?= htmlspecialchars($search ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="textile" <?= ($type ?? '') === 'textile' ? 'selected' : '' ?>>Textile</option>
                        <option value="mobile" <?= ($type ?? '') === 'mobile' ? 'selected' : '' ?>>Mobile</option>
                        <option value="accessory" <?= ($type ?? '') === 'accessory' ? 'selected' : '' ?>>Accessory</option>
                        <option value="service" <?= ($type ?? '') === 'service' ? 'selected' : '' ?>>Service</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="/products" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Code</th>
                            <th>Barcode</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Type</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Stock</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars($product['sku'] ?? '') ?></td>
                                    <td><code><?= htmlspecialchars($product['barcode'] ?? '') ?></code></td>
                                    <td>
                                        <?= htmlspecialchars($product['name']) ?>
                                        <?php if (!empty($product['has_variants'])): ?>
                                            <span class="badge bg-info ms-1">Variants</span>
                                        <?php endif; ?>
                                        <?php if (!empty($product['has_imei'])): ?>
                                            <span class="badge bg-warning ms-1">IMEI</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($product['category_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($product['brand_name'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-<?= match($product['product_type'] ?? '') {
                                            'textile' => 'primary',
                                            'mobile' => 'success',
                                            'accessory' => 'secondary',
                                            'service' => 'info',
                                            default => 'light text-dark'
                                        } ?>">
                                            <?= ucfirst(htmlspecialchars($product['product_type'] ?? 'general')) ?>
                                        </span>
                                    </td>
                                    <td class="text-end"><?= \App\Helpers\Helper::formatCurrency((float)($product['selling_price'] ?? 0)) ?></td>
                                    <td class="text-end">
                                        <?php
                                            $stock = (int)($product['stock_quantity'] ?? 0);
                                            $reorder = (int)($product['reorder_level'] ?? 5);
                                            $stockClass = $stock <= 0 ? 'text-danger fw-bold' : ($stock <= $reorder ? 'text-warning fw-bold' : 'text-success');
                                        ?>
                                        <span class="<?= $stockClass ?>"><?= $stock ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="/products/<?= (int)$product['id'] ?>/edit" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="/products/delete/<?= (int)$product['id'] ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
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
                                <td colspan="9" class="text-center py-4 text-muted">
                                    No products found. <a href="/products/create">Add your first product</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="card-footer">
                <nav aria-label="Product pagination">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= $pagination['has_prev'] ? '' : 'disabled' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>&q=<?= urlencode($search ?? '') ?>&type=<?= urlencode($type ?? '') ?>">
                                &laquo; Previous
                            </a>
                        </li>

                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <?php if ($i == 1 || $i == $pagination['total_pages'] || abs($i - $pagination['current_page']) <= 2): ?>
                                <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($search ?? '') ?>&type=<?= urlencode($type ?? '') ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                            <?php elseif ($i == 2 || $i == $pagination['total_pages'] - 1): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <li class="page-item <?= $pagination['has_next'] ? '' : 'disabled' ?>">
                            <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>&q=<?= urlencode($search ?? '') ?>&type=<?= urlencode($type ?? '') ?>">
                                Next &raquo;
                            </a>
                        </li>
                    </ul>
                </nav>
                <p class="text-center text-muted small mt-2 mb-0">
                    Showing <?= $pagination['offset'] + 1 ?>-<?= min($pagination['offset'] + $pagination['per_page'], $pagination['total']) ?> of <?= $pagination['total'] ?> products
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
