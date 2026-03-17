<?php
/**
 * Category Model
 */

namespace App\Models;

class Category extends BaseModel
{
    protected string $table = 'categories';

    public function getByType(string $type): array
    {
        return $this->where('`type` = ?', [$type], 'name ASC');
    }
}
