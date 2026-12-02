<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerFoodRecord extends Model
{
    protected $table = 'b0124_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'money_amount', 'window_start', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
