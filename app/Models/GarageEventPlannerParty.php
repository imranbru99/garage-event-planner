<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageEventPlannerParty extends Model
{
    protected $table = 'b0768_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'channel_name', 'handler_name', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
