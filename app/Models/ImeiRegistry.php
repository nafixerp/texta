<?php
/**
 * IMEI Registry Model
 */

namespace App\Models;

class ImeiRegistry extends BaseModel
{
    protected string $table = 'imei_registry';
    protected bool $companyScoped = false;

    public function getByProduct(int $productId): array
    {
        return $this->where('`product_id` = ?', [$productId], 'id ASC');
    }

    public function getAvailable(int $productId): array
    {
        return $this->where('`product_id` = ? AND `status` = ?', [$productId, 'available'], 'id ASC');
    }

    public function markSold(int $id, int $saleItemId): int
    {
        return $this->update($id, [
            'status' => 'sold',
            'sale_item_id' => $saleItemId,
        ]);
    }
}
