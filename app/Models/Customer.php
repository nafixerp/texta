<?php
/**
 * Customer Model
 */

namespace App\Models;

class Customer extends BaseModel
{
    protected string $table = 'customers';

    public function search(string $keyword): array
    {
        return $this->where(
            '`name` LIKE ? OR `phone` LIKE ? OR `email` LIKE ?',
            ["%$keyword%", "%$keyword%", "%$keyword%"],
            'name ASC'
        );
    }
}
