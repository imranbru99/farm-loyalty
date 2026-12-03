<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmLoyaltyCash extends Model
{
    protected $table = 'b0543_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'money_state', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
