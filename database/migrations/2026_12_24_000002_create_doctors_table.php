<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id('doctor_id');
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('specialization', 100);
            $table->string('phone_num', 20)->nullable();
            $table->string('email', 100)->nullable()->unique();
            $table->decimal('consultation_fee', 10, 2)->default(0);
            $table->string('doctors_status', 50)->default('active');
            $table->json('doctors_calendar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
