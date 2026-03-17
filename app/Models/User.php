<?php
/**
 * User Model
 */

namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->first('`email` = ?', [$email]);
    }
}
