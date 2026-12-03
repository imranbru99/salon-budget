<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonBudgetSupply extends Model
{
    protected $table = 'b0691_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'next_delivery', 'supply_note', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
