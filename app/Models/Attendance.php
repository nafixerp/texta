<?php
/**
 * Attendance Model
 */

namespace App\Models;

class Attendance extends BaseModel
{
    protected string $table = 'attendance';
    protected bool $companyScoped = false;
}
