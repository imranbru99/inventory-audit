<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAuditCash extends Model
{
    protected $table = 'b0020_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'paid_amount', 'late_fee', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
