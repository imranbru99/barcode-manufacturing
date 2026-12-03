<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeManufacturingCash extends Model
{
    protected $table = 'b0173_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'money_state', 'late_fee', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'late_fee' => 'decimal:2'];
}
