<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonIntegrationDiary extends Model
{
    protected $table = 'b0714_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'happened_on', 'closed_flag', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'closed_flag' => 'boolean'];
}
