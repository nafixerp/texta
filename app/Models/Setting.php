<?php
/**
 * Setting Model
 */

namespace App\Models;

use App\Helpers\Auth;

class Setting extends BaseModel
{
    protected string $table = 'settings';

    public function get(string $key, $default = null)
    {
        $row = $this->first('`setting_key` = ?', [$key]);
        return $row ? $row['setting_value'] : $default;
    }

    public function set(string $key, string $value): void
    {
        $existing = $this->first('`setting_key` = ?', [$key]);
        if ($existing) {
            $this->update($existing['id'], ['setting_value' => $value]);
        } else {
            $this->create([
                'setting_key' => $key,
                'setting_value' => $value,
            ]);
        }
    }
}
