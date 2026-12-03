<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalEventPlannerDiary extends Model
{
    protected $table = 'b0640_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'happened_on', 'happened_at', 'closed_flag', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
