<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalEventPlannerSupply extends Model
{
    protected $table = 'b0640_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'quality_ok', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
