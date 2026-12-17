<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('parking_rates', function (Blueprint $table) {
            $table->id();
            $table->enum('vehicle_type', ['motor', 'mobil']);
            $table->decimal('base_fee', 12, 2)->default(0);
            $table->decimal('per_hour_fee', 12, 2)->default(0);
            $table->unsignedInteger('max_hours')->nullable();
            $table->decimal('overtime_fee', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('parking_rates');
    }
};
