<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors_services', function (Blueprint $table) {
            $table->id('doctor_services_id');
            $table->foreignId('doctor_id')->constrained('doctors', 'doctor_id')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services', 'service_id')->cascadeOnDelete();
            $table->string('scope', 50)->nullable();
            $table->string('day_of_week', 20)->nullable();
            $table->time('avail_start_time')->nullable();
            $table->time('avail_end_time')->nullable();
            $table->integer('slot_interval_time')->nullable();
            $table->string('availability_status', 50)->nullable();
            $table->timestamps();

            $table->unique(['doctor_id', 'service_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors_services');
    }
};
