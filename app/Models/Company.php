<?php
/**
 * Company Model
 */

namespace App\Models;

class Company extends BaseModel
{
    protected string $table = 'companies';
    protected bool $companyScoped = false;

    public function getActive(): array
    {
        return $this->where('`status` = ?', ['active'], 'name ASC');
    }
}
