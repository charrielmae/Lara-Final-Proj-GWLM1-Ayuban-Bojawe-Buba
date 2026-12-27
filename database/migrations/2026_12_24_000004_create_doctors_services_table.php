<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        // MongoDB has no fixed columns, so this creates the collection and its indexes.
        Schema::connection('mongodb')->table('doctors_services', function (Blueprint $collection) {
            $collection->unique(['doctor_id', 'service_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('doctors_services');
    }
};
