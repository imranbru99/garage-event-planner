<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageEventPlannerCrew extends Model
{
    protected $table = 'b0768_crew';

    protected $fillable = ['language_name', 'shift_name', 'hourly_rate', 'active_crew', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
