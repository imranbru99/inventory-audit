<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAuditCrew extends Model
{
    protected $table = 'b0020_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'active_crew', 'skill_name', 'badge_code'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
