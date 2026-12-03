<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonIntegrationSupply extends Model
{
    protected $table = 'b0714_supply';

    protected $fillable = ['item_name', 'lead_days', 'preferred', 'contact_name', 'contract_until', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
