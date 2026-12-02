<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAuditParty extends Model
{
    protected $table = 'b0020_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'window_start', 'approved_flag'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
