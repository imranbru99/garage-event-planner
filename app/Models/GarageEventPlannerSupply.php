<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageEventPlannerSupply extends Model
{
    protected $table = 'b0768_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'preferred', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
