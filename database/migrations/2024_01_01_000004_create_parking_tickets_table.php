<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('parking_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 20)->unique();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('parking_area_id')->constrained('parking_areas')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('check_in_at');
            $table->timestamp('check_out_at')->nullable();
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->decimal('total_fee', 12, 2)->default(0);
            $table->enum('status', ['parkir', 'keluar'])->default('parkir');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('parking_tickets');
    }
};
