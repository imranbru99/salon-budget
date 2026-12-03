<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonBudgetCash extends Model
{
    protected $table = 'b0691_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'chase_on', 'receipt_sent', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
