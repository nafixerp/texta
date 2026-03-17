<?php
/**
 * ProductVariant Model
 */

namespace App\Models;

class ProductVariant extends BaseModel
{
    protected string $table = 'product_variants';
    protected bool $companyScoped = false;

    public function getByProduct(int $productId): array
    {
        return $this->where('`product_id` = ?', [$productId], 'id ASC');
    }
}
