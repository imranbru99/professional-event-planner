<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalEventPlannerParty extends Model
{
    protected $table = 'b0640_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'window_end', 'tax_amount', 'renewal_on'];

    protected $casts = ['window_end' => 'datetime', 'tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
