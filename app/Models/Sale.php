<?php
/**
 * Sale Model
 */

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;

class Sale extends BaseModel
{
    protected string $table = 'sales';

    public function getWithCustomer(int $id): ?array
    {
        $sql = "SELECT s.*, c.name AS customer_name, c.phone AS customer_phone
                FROM `{$this->table}` s
                LEFT JOIN `customers` c ON s.customer_id = c.id
                WHERE s.id = ? AND s.company_id = ?";
        return $this->db->fetch($sql, [$id, Auth::companyId()]);
    }

    public function getItems(int $saleId): array
    {
        $sql = "SELECT si.*, p.name AS product_name, p.sku
                FROM `sale_items` si
                LEFT JOIN `products` p ON si.product_id = p.id
                WHERE si.sale_id = ?
                ORDER BY si.id ASC";
        return $this->db->fetchAll($sql, [$saleId]);
    }

    public function getTodaySales(): array
    {
        return $this->where(
            'DATE(`created_at`) = CURDATE()',
            [],
            'id DESC'
        );
    }
}
