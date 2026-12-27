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
        Schema::connection('mongodb')->table('services', function (Blueprint $collection) {
            $collection->index('service_name');
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('services');
    }
};
