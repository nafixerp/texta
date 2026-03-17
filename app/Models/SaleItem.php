<?php
/**
 * SaleItem Model
 */

namespace App\Models;

class SaleItem extends BaseModel
{
    protected string $table = 'sale_items';
    protected bool $companyScoped = false;
}
