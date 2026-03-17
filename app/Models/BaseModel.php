<?php
/**
 * Base Model
 */

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\Auth;

abstract class BaseModel
{
    protected string $table;
    protected string $primaryKey = 'id';
    protected bool $companyScoped = true;
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?";
        $params = [$id];

        if ($this->companyScoped) {
            $sql .= " AND `company_id` = ?";
            $params[] = Auth::companyId();
        }

        return $this->db->fetch($sql, $params);
    }

    public function all(string $orderBy = 'id DESC', int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        $params = [];

        if ($this->companyScoped) {
            $sql .= " WHERE `company_id` = ?";
            $params[] = Auth::companyId();
        }

        $sql .= " ORDER BY $orderBy";

        if ($limit > 0) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        if ($this->companyScoped && !isset($data['company_id'])) {
            $data['company_id'] = Auth::companyId();
        }
        return $this->db->insert($this->table, $data);
    }

    public function update(int $id, array $data): int
    {
        $where = "`{$this->primaryKey}` = ?";
        $params = [$id];

        if ($this->companyScoped) {
            $where .= " AND `company_id` = ?";
            $params[] = Auth::companyId();
        }

        return $this->db->update($this->table, $data, $where, $params);
    }

    public function delete(int $id): int
    {
        $where = "`{$this->primaryKey}` = ?";
        $params = [$id];

        if ($this->companyScoped) {
            $where .= " AND `company_id` = ?";
            $params[] = Auth::companyId();
        }

        return $this->db->delete($this->table, $where, $params);
    }

    public function count(string $where = '1=1', array $params = []): int
    {
        if ($this->companyScoped) {
            $where = "`company_id` = ? AND ($where)";
            array_unshift($params, Auth::companyId());
        }
        return $this->db->count($this->table, $where, $params);
    }

    public function where(string $condition, array $params = [], string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE ";
        if ($this->companyScoped) {
            $sql .= "`company_id` = ? AND ";
            array_unshift($params, Auth::companyId());
        }
        $sql .= "($condition) ORDER BY $orderBy";

        return $this->db->fetchAll($sql, $params);
    }

    public function first(string $condition, array $params = []): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE ";
        if ($this->companyScoped) {
            $sql .= "`company_id` = ? AND ";
            array_unshift($params, Auth::companyId());
        }
        $sql .= "($condition) LIMIT 1";

        return $this->db->fetch($sql, $params);
    }
}
