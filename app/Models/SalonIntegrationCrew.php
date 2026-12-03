<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonIntegrationCrew extends Model
{
    protected $table = 'b0714_crew';

    protected $fillable = ['role_title', 'phone_no', 'station_name', 'badge_code', 'emergency_name', 'language_name'];

    protected $casts = [];
}
