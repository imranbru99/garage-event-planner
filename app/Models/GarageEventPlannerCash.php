<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageEventPlannerCash extends Model
{
    protected $table = 'b0768_cash';

    protected $fillable = ['currency_code', 'issued_on', 'due_on', 'paid_amount', 'method_name', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
