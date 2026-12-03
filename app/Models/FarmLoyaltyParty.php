<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmLoyaltyParty extends Model
{
    protected $table = 'b0543_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'opened_on', 'location_name', 'source_name'];

    protected $casts = ['opened_on' => 'date'];
}
