<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prosumers', function (Blueprint $table) {
            $table->id();
            $table->string('firstName');
            $table->string('lastName');
            $table->string('state');
            $table->string('city');
            $table->string('discom');
            $table->string('locality');
            $table->string('pinCode', 6);
            $table->string('meterNumber');
            $table->string('connectionNumber');
            $table->string('meteringCategory');
            $table->decimal('solarCapacity', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prosumers');
    }
};
