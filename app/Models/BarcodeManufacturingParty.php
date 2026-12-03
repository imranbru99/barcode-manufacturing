<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeManufacturingParty extends Model
{
    protected $table = 'b0173_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'account_note', 'due_on', 'window_end'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
