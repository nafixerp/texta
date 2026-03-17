<?php
/**
 * PurchaseItem Model
 */

namespace App\Models;

class PurchaseItem extends BaseModel
{
    protected string $table = 'purchase_items';
    protected bool $companyScoped = false;
}
