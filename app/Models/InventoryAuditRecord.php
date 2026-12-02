<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAuditRecord extends Model
{
    protected $table = 'b0020_record';

    protected $fillable = ['sku_code', 'bin_code', 'on_hand', 'reorder_at', 'priority_band', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
