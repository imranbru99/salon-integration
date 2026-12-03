<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonIntegrationCash extends Model
{
    protected $table = 'b0714_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'money_state', 'receipt_sent', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
