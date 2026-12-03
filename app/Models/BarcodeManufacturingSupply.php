<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeManufacturingSupply extends Model
{
    protected $table = 'b0173_supply';

    protected $fillable = ['item_name', 'sku_code', 'lead_days', 'preferred', 'warehouse_name', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
