<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeManufacturingDiary extends Model
{
    protected $table = 'b0173_diary';

    protected $fillable = ['attachment_ref', 'public_flag', 'next_step', 'happened_on', 'happened_at', 'closed_flag'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
