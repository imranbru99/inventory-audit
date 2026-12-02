<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAuditDiary extends Model
{
    protected $table = 'b0020_diary';

    protected $fillable = ['entry_title', 'happened_on', 'witness_name', 'minutes_spent', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
