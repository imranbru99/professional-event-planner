<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalEventPlannerCash extends Model
{
    protected $table = 'b0640_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'paid_amount', 'money_state', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
