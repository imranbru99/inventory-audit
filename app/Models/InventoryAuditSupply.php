<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAuditSupply extends Model
{
    protected $table = 'b0020_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'min_order', 'quality_ok', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
