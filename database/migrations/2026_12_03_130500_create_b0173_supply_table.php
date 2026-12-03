<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0173_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('sku_code');
            $table->unsignedInteger('lead_days')->default(0);
            $table->boolean('preferred')->default(false);
            $table->string('warehouse_name');
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0173_supply');
    }
};
