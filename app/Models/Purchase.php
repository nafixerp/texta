<?php
/**
 * Purchase Model
 */

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;

class Purchase extends BaseModel
{
    protected string $table = 'purchases';

    public function getWithSupplier(int $id): ?array
    {
        $sql = "SELECT p.*, s.name AS supplier_name, s.phone AS supplier_phone
                FROM `{$this->table}` p
                LEFT JOIN `suppliers` s ON p.supplier_id = s.id
                WHERE p.id = ? AND p.company_id = ?";
        return $this->db->fetch($sql, [$id, Auth::companyId()]);
    }

    public function getItems(int $purchaseId): array
    {
        $sql = "SELECT pi.*, pr.name AS product_name, pr.sku
                FROM `purchase_items` pi
                LEFT JOIN `products` pr ON pi.product_id = pr.id
                WHERE pi.purchase_id = ?
                ORDER BY pi.id ASC";
        return $this->db->fetchAll($sql, [$purchaseId]);
    }
}
