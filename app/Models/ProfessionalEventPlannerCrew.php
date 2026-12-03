<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalEventPlannerCrew extends Model
{
    protected $table = 'b0640_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'hired_on', 'skill_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
