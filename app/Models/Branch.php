<?php
/**
 * Branch Model
 */

namespace App\Models;

class Branch extends BaseModel
{
    protected string $table = 'branches';

    public function getByCompany(int $companyId): array
    {
        return $this->where('`company_id` = ?', [$companyId], 'name ASC');
    }
}
