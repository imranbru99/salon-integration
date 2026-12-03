<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonIntegrationParty extends Model
{
    protected $table = 'b0714_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'location_name', 'window_end', 'condition_note'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
