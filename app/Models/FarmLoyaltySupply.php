<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmLoyaltySupply extends Model
{
    protected $table = 'b0543_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'lead_days', 'preferred', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
