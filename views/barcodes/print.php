<?php
/**
 * Barcode Print View
 */
use App\Helpers\Helper;

$products = $products ?? [];
$selectedProduct = $selectedProduct ?? [];
$quantity = $quantity ?? 24;
$pageTitle = $pageTitle ?? 'Print Barcodes';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Print Barcodes</h3>
    </div>
    <div class="page-header-right">
        <button type="button" class="btn btn-primary" onclick="window.print()" id="printBtn" style="display: none;">Print Labels</button>
    </div>
</div>

<div class="form-card no-print" style="margin-bottom: 20px;">
    <form method="GET" action="/barcodes/print" class="form-row">
        <div class="form-group col-5">
            <label for="product_id" class="form-label">Select Product</label>
            <select id="product_id" name="product_id" class="form-control" required>
                <option value="">-- Select Product --</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int)$product['id'] ?>" <?= ((int)($selectedProduct['id'] ?? 0)) === (int)$product['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($product['sku'] ?? '') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group col-3">
            <label for="quantity" class="form-label">Number of Labels</label>
            <input
                type="number"
                id="quantity"
                name="quantity"
                class="form-control"
                min="1"
                max="100"
                value="<?= (int)$quantity ?>"
            >
        </div>
        <div class="form-group col-4" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn btn-secondary">Generate Preview</button>
        </div>
    </form>
</div>

<?php if (!empty($selectedProduct)): ?>
    <script>document.getElementById('printBtn').style.display = 'inline-block';</script>

    <div class="barcode-grid" id="barcodePreview" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding: 10px;">
        <?php for ($i = 0; $i < (int)$quantity; $i++): ?>
            <div class="barcode-label" style="border: 1px dashed #ccc; padding: 10px; text-align: center; page-break-inside: avoid;">
                <div style="font-weight: bold; font-size: 12px; margin-bottom: 4px;">
                    <?= htmlspecialchars($selectedProduct['name'] ?? '') ?>
                </div>
                <?php if (!empty($selectedProduct['variant_name'])): ?>
                    <div style="font-size: 10px; color: #666; margin-bottom: 4px;">
                        <?= htmlspecialchars($selectedProduct['variant_name']) ?>
                    </div>
                <?php endif; ?>
                <div style="font-family: 'Libre Barcode 39', monospace; font-size: 40px; line-height: 1; margin: 5px 0;">
                    *<?= htmlspecialchars($selectedProduct['barcode'] ?? $selectedProduct['sku'] ?? '') ?>*
                </div>
                <div style="font-size: 11px; letter-spacing: 2px; margin-bottom: 4px;">
                    <?= htmlspecialchars($selectedProduct['barcode'] ?? $selectedProduct['sku'] ?? '') ?>
                </div>
                <div style="font-weight: bold; font-size: 13px;">
                    <?= Helper::formatCurrency((float)($selectedProduct['selling_price'] ?? 0)) ?>
                </div>
            </div>
        <?php endfor; ?>
    </div>
<?php else: ?>
    <div class="form-card text-center" style="padding: 40px; color: #999;">
        <p>Select a product and click "Generate Preview" to see barcode labels.</p>
    </div>
<?php endif; ?>

<style>
    @media print {
        .no-print, .page-header { display: none !important; }
        .barcode-grid { gap: 5px !important; }
        .barcode-label { border: 1px solid #000 !important; }
    }
</style>
