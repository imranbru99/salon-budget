<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonBudgetCrew extends Model
{
    protected $table = 'b0691_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'active_crew', 'skill_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
