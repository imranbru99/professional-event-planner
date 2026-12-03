<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalEventPlannerRecord extends Model
{
    protected $table = 'b0640_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'due_on', 'matter_note', 'window_start'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'due_on' => 'date', 'window_start' => 'datetime'];
}
