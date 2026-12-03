<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonIntegrationRecord extends Model
{
    protected $table = 'b0714_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'due_on', 'tax_amount', 'renewal_on'];

    protected $casts = ['retail_added' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
