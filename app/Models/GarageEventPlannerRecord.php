<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageEventPlannerRecord extends Model
{
    protected $table = 'b0768_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'window_start', 'external_ref', 'sequence_no'];

    protected $casts = ['due_on' => 'date', 'window_start' => 'datetime'];
}
