<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerFoodCash extends Model
{
    protected $table = 'b0124_cash';

    protected $fillable = ['money_title', 'net_amount', 'paid_amount', 'method_name', 'currency_code', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
