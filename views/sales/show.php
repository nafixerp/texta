<?php
/**
 * Invoice / Sale Detail View
 */
use App\Helpers\Helper;

$pageTitle = 'Invoice - ' . htmlspecialchars($sale['invoice_number'] ?? '');
$sale = $sale ?? [];
$items = $items ?? [];
$company = $company ?? [];
$payments = $payments ?? [];
?>

<div class="card">
    <div class="card-header no-print">
        <h3>Invoice Details</h3>
        <div class="btn-group">
            <button type="button" class="btn btn-primary" onclick="window.print()">Print Invoice</button>
            <a href="/sales" class="btn btn-outline">Back to Sales</a>
        </div>
    </div>
    <div class="card-body">
        <!-- Invoice Header -->
        <div style="display:flex;justify-content:space-between;margin-bottom:30px;padding-bottom:20px;border-bottom:2px solid var(--border)">
            <div>
                <h2 style="font-size:24px;font-weight:700;margin-bottom:4px"><?= htmlspecialchars($company['name'] ?? 'Texta ERP') ?></h2>
                <?php if (!empty($company['address'])): ?>
                    <div style="color:#64748b;font-size:13px"><?= htmlspecialchars($company['address']) ?></div>
                <?php endif; ?>
                <?php if (!empty($company['phone'])): ?>
                    <div style="color:#64748b;font-size:13px">Phone: <?= htmlspecialchars($company['phone']) ?></div>
                <?php endif; ?>
                <?php if (!empty($company['email'])): ?>
                    <div style="color:#64748b;font-size:13px">Email: <?= htmlspecialchars($company['email']) ?></div>
                <?php endif; ?>
                <?php if (!empty($company['gstin'])): ?>
                    <div style="color:#64748b;font-size:13px">GSTIN: <?= htmlspecialchars($company['gstin']) ?></div>
                <?php endif; ?>
            </div>
            <div style="text-align:right">
                <h3 style="font-size:20px;font-weight:700;color:var(--primary);margin-bottom:8px">INVOICE</h3>
                <div><strong>Invoice #:</strong> <?= htmlspecialchars($sale['invoice_number'] ?? '') ?></div>
                <div><strong>Date:</strong> <?= Helper::formatDate($sale['sale_date'] ?? $sale['created_at'] ?? '') ?></div>
                <div>
                    <strong>Type:</strong>
                    <?php if (($sale['sale_type'] ?? '') === 'wholesale'): ?>
                        <span class="badge badge-info">Wholesale</span>
                    <?php else: ?>
                        <span class="badge badge-secondary">Retail</span>
                    <?php endif; ?>
                </div>
                <div>
                    <strong>Status:</strong>
                    <?php
                    $status = $sale['payment_status'] ?? 'unpaid';
                    $badgeClass = match($status) {
                        'paid' => 'badge-success',
                        'partial' => 'badge-warning',
                        default => 'badge-danger',
                    };
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div style="margin-bottom:24px;padding:16px;background:#f8fafc;border-radius:var(--radius)">
            <h4 style="font-size:14px;font-weight:600;margin-bottom:8px">Bill To</h4>
            <?php if (!empty($sale['customer_name'])): ?>
                <div><strong><?= htmlspecialchars($sale['customer_name']) ?></strong></div>
                <?php if (!empty($sale['customer_phone'])): ?>
                    <div style="color:#64748b;font-size:13px">Phone: <?= htmlspecialchars($sale['customer_phone']) ?></div>
                <?php endif; ?>
                <?php if (!empty($sale['customer_address'])): ?>
                    <div style="color:#64748b;font-size:13px"><?= htmlspecialchars($sale['customer_address']) ?></div>
                <?php endif; ?>
                <?php if (!empty($sale['customer_gstin'])): ?>
                    <div style="color:#64748b;font-size:13px">GSTIN: <?= htmlspecialchars($sale['customer_gstin']) ?></div>
                <?php endif; ?>
            <?php else: ?>
                <div style="color:#94a3b8">Walk-in Customer</div>
            <?php endif; ?>
        </div>

        <!-- Items Table -->
        <div class="table-responsive mb-2">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Tax</th>
                        <th class="text-right">Discount</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($item['product_name'] ?? '') ?></strong>
                                <?php if (!empty($item['product_code'])): ?>
                                    <div style="font-size:11px;color:#94a3b8"><?= htmlspecialchars($item['product_code']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['variant_label'] ?? '-') ?></td>
                            <td class="text-right"><?= (int)($item['quantity'] ?? 0) ?></td>
                            <td class="text-right"><?= Helper::formatCurrency($item['unit_price'] ?? 0) ?></td>
                            <td class="text-right">
                                <?= Helper::formatCurrency($item['tax_amount'] ?? 0) ?>
                                <?php if (!empty($item['tax_rate'])): ?>
                                    <div style="font-size:11px;color:#94a3b8">(<?= number_format($item['tax_rate'], 1) ?>%)</div>
                                <?php endif; ?>
                            </td>
                            <td class="text-right"><?= Helper::formatCurrency($item['discount'] ?? 0) ?></td>
                            <td class="text-right fw-bold"><?= Helper::formatCurrency($item['total'] ?? 0) ?></td>
                        </tr>
                        <?php if (!empty($item['imei_numbers'])): ?>
                            <tr>
                                <td></td>
                                <td colspan="7" style="padding-top:0">
                                    <div style="font-size:12px;color:#64748b;background:#f1f5f9;padding:6px 10px;border-radius:4px">
                                        <strong>IMEI:</strong>
                                        <?php
                                        $imeis = is_array($item['imei_numbers']) ? $item['imei_numbers'] : explode(',', $item['imei_numbers']);
                                        echo htmlspecialchars(implode(', ', array_map('trim', $imeis)));
                                        ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div style="display:flex;justify-content:flex-end;margin-bottom:24px">
            <div style="width:300px">
                <div class="pos-total-row">
                    <span>Subtotal</span>
                    <span><?= Helper::formatCurrency($sale['subtotal'] ?? 0) ?></span>
                </div>
                <div class="pos-total-row">
                    <span>Tax</span>
                    <span><?= Helper::formatCurrency($sale['tax_amount'] ?? 0) ?></span>
                </div>
                <div class="pos-total-row">
                    <span>Discount</span>
                    <span>- <?= Helper::formatCurrency($sale['discount_amount'] ?? 0) ?></span>
                </div>
                <div class="pos-total-row grand-total">
                    <span>Grand Total</span>
                    <span><?= Helper::formatCurrency($sale['total_amount'] ?? 0) ?></span>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <?php if (!empty($payments)): ?>
            <div style="margin-bottom:24px">
                <h4 style="font-size:14px;font-weight:600;margin-bottom:12px">Payment Details</h4>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Reference</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?= Helper::formatDate($payment['payment_date'] ?? $payment['created_at'] ?? '') ?></td>
                                    <td><?= ucfirst(htmlspecialchars($payment['payment_method'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars($payment['reference'] ?? '-') ?></td>
                                    <td class="text-right fw-bold"><?= Helper::formatCurrency($payment['amount'] ?? 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div style="margin-bottom:24px">
                <h4 style="font-size:14px;font-weight:600;margin-bottom:8px">Payment</h4>
                <div style="font-size:13px">
                    <strong>Method:</strong> <?= ucfirst(htmlspecialchars($sale['payment_method'] ?? 'N/A')) ?>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <strong>Paid:</strong> <?= Helper::formatCurrency($sale['paid_amount'] ?? 0) ?>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <strong>Due:</strong> <?= Helper::formatCurrency(($sale['total_amount'] ?? 0) - ($sale['paid_amount'] ?? 0)) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
