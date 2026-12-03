<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmLoyaltyRecord extends Model
{
    protected $table = 'b0543_record';

    protected $fillable = ['member_code', 'points_balance', 'joined_on', 'field_note', 'money_amount', 'balance_due'];

    protected $casts = ['joined_on' => 'date', 'money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
