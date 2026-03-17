<?php
/**
 * Product Model
 */

namespace App\Models;

use App\Helpers\Auth;

class Product extends BaseModel
{
    protected string $table = 'products';

    public function search(string $keyword): array
    {
        return $this->where(
            '`name` LIKE ? OR `sku` LIKE ? OR `barcode` LIKE ?',
            ["%$keyword%", "%$keyword%", "%$keyword%"],
            'name ASC'
        );
    }

    public function getByBarcode(string $barcode): ?array
    {
        return $this->first('`barcode` = ?', [$barcode]);
    }

    public function getLowStock(): array
    {
        return $this->where(
            '`stock_quantity` <= `reorder_level`',
            [],
            'stock_quantity ASC'
        );
    }
}
