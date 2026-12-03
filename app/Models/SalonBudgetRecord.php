<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonBudgetRecord extends Model
{
    protected $table = 'b0691_record';

    protected $fillable = ['service_name', 'stylist_name', 'service_price', 'budget_name', 'variance_amt', 'renewal_on'];

    protected $casts = ['service_price' => 'decimal:2', 'variance_amt' => 'decimal:2', 'renewal_on' => 'date'];
}
