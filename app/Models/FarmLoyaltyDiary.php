<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmLoyaltyDiary extends Model
{
    protected $table = 'b0543_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'attachment_ref', 'minutes_spent', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
