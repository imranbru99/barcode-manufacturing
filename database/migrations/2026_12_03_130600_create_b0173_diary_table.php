<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0173_diary', function (Blueprint $table) {
            $table->id();
            $table->string('attachment_ref');
            $table->boolean('public_flag')->default(false);
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->boolean('closed_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0173_diary');
    }
};
