<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        if (! Schema::hasTable('availed_services')) {
            Schema::create('availed_services');
        }

        Schema::table('availed_services', function (Blueprint $collection) {
            $collection->index('appointment_id');
            $collection->index('doctor_services_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availed_services');
    }
};
