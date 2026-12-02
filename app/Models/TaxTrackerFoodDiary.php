<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerFoodDiary extends Model
{
    protected $table = 'b0124_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'minutes_spent', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
