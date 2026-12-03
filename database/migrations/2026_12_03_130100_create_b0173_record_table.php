<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0173_record', function (Blueprint $table) {
            $table->id();
            $table->string('barcode_value');
            $table->string('symbology');
            $table->unsignedInteger('label_count')->default(0);
            $table->string('machine_code');
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0173_record');
    }
};
