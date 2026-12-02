<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerFoodSupply extends Model
{
    protected $table = 'b0124_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'next_delivery', 'quality_ok', 'warehouse_name', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
