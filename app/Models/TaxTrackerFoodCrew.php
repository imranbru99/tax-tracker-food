<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerFoodCrew extends Model
{
    protected $table = 'b0124_crew';

    protected $fillable = ['crew_name', 'phone_no', 'station_name', 'skill_name', 'crew_note', 'language_name'];

    protected $casts = [];
}
