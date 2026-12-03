<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageEventPlannerDiary extends Model
{
    protected $table = 'b0768_diary';

    protected $fillable = ['location_name', 'closed_flag', 'attachment_ref', 'minutes_spent', 'next_step', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
