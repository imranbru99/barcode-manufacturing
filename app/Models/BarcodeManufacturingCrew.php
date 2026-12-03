<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeManufacturingCrew extends Model
{
    protected $table = 'b0173_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
