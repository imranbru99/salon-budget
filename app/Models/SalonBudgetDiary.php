<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonBudgetDiary extends Model
{
    protected $table = 'b0691_diary';

    protected $fillable = ['location_name', 'closed_flag', 'severity', 'cost_impact', 'next_step', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
