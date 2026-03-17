<?php
/**
 * Purchase Detail View
 */
use App\Helpers\Helper;

$purchase = $purchase ?? [];
$items = $items ?? [];
$supplier = $supplier ?? [];

$status = $purchase['status'] ?? 'ordered';
$paymentStatus = $purchase['payment_status'] ?? 'unpaid';

$statusColors = [
    'ordered'   => '#3b82f6',
    'received'  => '#22c55e',
    'partial'   => '#f59e0b',
    'cancelled' => '#ef4444',
];
$pStatusColors = [
    'paid'    => '#22c55e',
    'partial' => '#f59e0b',
    'unpaid'  => '#ef4444',
];
?>
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <div>
        <h3 style="margin:0">
            Purchase <?= htmlspecialchars($purchase['purchase_number'] ?? '') ?>
            <span class="badge" style="background:<?= $statusColors[$status] ?? '#94a3b8' ?>;color:#fff;padding:4px 12px;border-radius:12px;font-size:13px;vertical-align:middle">
                <?= htmlspecialchars(ucfirst($status)) ?>
            </span>
            <span class="badge" style="background:<?= $pStatusColors[$paymentStatus] ?? '#94a3b8' ?>;color:#fff;padding:4px 12px;border-radius:12px;font-size:13px;vertical-align:middle">
                <?= htmlspecialchars(ucfirst($paymentStatus)) ?>
            </span>
        </h3>
    </div>
    <div style="display:flex;gap:10px">
        <?php if ($status === 'ordered'): ?>
            <a href="/purchases/<?= (int)$purchase['id'] ?>/receive" class="btn btn-primary">Receive Stock</a>
        <?php endif; ?>
        <a href="/purchases" class="btn btn-outline">Back to Purchases</a>
    </div>
</div>

<!-- Purchase Info & Supplier -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
    <!-- Purchase Info -->
    <div class="card" style="padding:20px">
        <h4 style="margin-bottom:15px">Purchase Information</h4>
        <table style="width:100%">
            <tr>
                <td style="padding:6px 0;color:#64748b;width:40%">Purchase Number:</td>
                <td style="padding:6px 0;font-weight:500"><?= htmlspecialchars($purchase['purchase_number'] ?? '') ?></td>
            </tr>
            <tr>
                <td style="padding:6px 0;color:#64748b">Reference Number:</td>
                <td style="padding:6px 0"><?= htmlspecialchars($purchase['reference_number'] ?? '-') ?></td>
            </tr>
            <tr>
                <td style="padding:6px 0;color:#64748b">Purchase Date:</td>
                <td style="padding:6px 0"><?= !empty($purchase['purchase_date']) ? htmlspecialchars(Helper::formatDate($purchase['purchase_date'])) : '-' ?></td>
            </tr>
            <tr>
                <td style="padding:6px 0;color:#64748b">Shipping Cost:</td>
                <td style="padding:6px 0"><?= Helper::formatCurrency((float)($purchase['shipping_cost'] ?? 0)) ?></td>
            </tr>
            <tr>
                <td style="padding:6px 0;color:#64748b">Notes:</td>
                <td style="padding:6px 0"><?= htmlspecialchars($purchase['notes'] ?? '-') ?></td>
            </tr>
            <tr>
                <td style="padding:6px 0;color:#64748b">Created:</td>
                <td style="padding:6px 0"><?= !empty($purchase['created_at']) ? htmlspecialchars(Helper::formatDate($purchase['created_at'], 'd-m-Y H:i')) : '-' ?></td>
            </tr>
        </table>
    </div>

    <!-- Supplier Info -->
    <div class="card" style="padding:20px">
        <h4 style="margin-bottom:15px">Supplier Details</h4>
        <?php if (!empty($supplier)): ?>
            <table style="width:100%">
                <tr>
                    <td style="padding:6px 0;color:#64748b;width:40%">Name:</td>
                    <td style="padding:6px 0;font-weight:500"><?= htmlspecialchars($supplier['name'] ?? '') ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#64748b">Phone:</td>
                    <td style="padding:6px 0"><?= htmlspecialchars($supplier['phone'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#64748b">Email:</td>
                    <td style="padding:6px 0"><?= htmlspecialchars($supplier['email'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#64748b">Address:</td>
                    <td style="padding:6px 0"><?= htmlspecialchars($supplier['address'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td style="padding:6px 0;color:#64748b">GST Number:</td>
                    <td style="padding:6px 0"><?= htmlspecialchars($supplier['gst_number'] ?? '-') ?></td>
                </tr>
            </table>
        <?php else: ?>
            <p style="color:#94a3b8">No supplier information available.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Purchase Items -->
<div class="card" style="padding:20px;margin-bottom:20px">
    <h4 style="margin-bottom:15px">Items</h4>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Variant</th>
                    <th>Quantity</th>
                    <th>Received</th>
                    <th>Unit Price</th>
                    <th>Tax %</th>
                    <th>Tax Amount</th>
                    <th>Discount</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="10" style="text-align:center;padding:30px;color:#94a3b8">No items.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td style="font-weight:500"><?= htmlspecialchars($item['product_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($item['variant_label'] ?? '-') ?></td>
                            <td><?= (int)($item['quantity'] ?? 0) ?></td>
                            <td><?= (int)($item['received_quantity'] ?? 0) ?></td>
                            <td><?= Helper::formatCurrency((float)($item['unit_price'] ?? 0)) ?></td>
                            <td><?= htmlspecialchars($item['tax_rate'] ?? '0') ?>%</td>
                            <td><?= Helper::formatCurrency((float)($item['tax_amount'] ?? 0)) ?></td>
                            <td><?= Helper::formatCurrency((float)($item['discount'] ?? 0)) ?></td>
                            <td style="font-weight:500"><?= Helper::formatCurrency((float)($item['total'] ?? 0)) ?></td>
                        </tr>
                        <?php if (!empty($item['imei_numbers'])): ?>
                            <tr>
                                <td></td>
                                <td colspan="9" style="padding:5px 10px;background:#f8fafc">
                                    <small style="color:#64748b"><strong>IMEI:</strong>
                                        <?= htmlspecialchars(implode(', ', (array)$item['imei_numbers'])) ?>
                                    </small>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div style="display:flex;justify-content:flex-end;margin-top:15px">
        <div style="width:300px">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                <span>Subtotal:</span>
                <span><?= Helper::formatCurrency((float)($purchase['subtotal'] ?? 0)) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                <span>Tax:</span>
                <span><?= Helper::formatCurrency((float)($purchase['tax_amount'] ?? 0)) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                <span>Discount:</span>
                <span><?= Helper::formatCurrency((float)($purchase['discount_amount'] ?? 0)) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0">
                <span>Shipping:</span>
                <span><?= Helper::formatCurrency((float)($purchase['shipping_cost'] ?? 0)) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;font-weight:700;font-size:16px">
                <span>Total:</span>
                <span><?= Helper::formatCurrency((float)($purchase['total_amount'] ?? 0)) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-top:2px solid #e2e8f0;color:#22c55e">
                <span>Paid:</span>
                <span><?= Helper::formatCurrency((float)($purchase['paid_amount'] ?? 0)) ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;color:#ef4444">
                <span>Due:</span>
                <span><?= Helper::formatCurrency((float)($purchase['total_amount'] ?? 0) - (float)($purchase['paid_amount'] ?? 0)) ?></span>
            </div>
        </div>
    </div>
</div>
