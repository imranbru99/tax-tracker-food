<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerFoodParty extends Model
{
    protected $table = 'b0124_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'phone_no', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}
