<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonBudgetParty extends Model
{
    protected $table = 'b0691_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'balance_due', 'external_ref', 'renewal_on'];

    protected $casts = ['balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
