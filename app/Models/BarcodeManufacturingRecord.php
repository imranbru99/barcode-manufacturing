<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeManufacturingRecord extends Model
{
    protected $table = 'b0173_record';

    protected $fillable = ['barcode_value', 'symbology', 'label_count', 'machine_code', 'unit_cost', 'sequence_no'];

    protected $casts = ['unit_cost' => 'decimal:2'];
}
