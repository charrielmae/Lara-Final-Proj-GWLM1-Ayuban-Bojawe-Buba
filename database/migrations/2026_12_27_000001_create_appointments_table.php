<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// MongoDB has no fixed columns, so this creates the collection and its indexes.
// The fields themselves are listed in App\Models\Appointment.
return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        // Bookings made before this migration may have created the collection already.
        if (! Schema::hasTable('appointments')) {
            Schema::create('appointments');
        }

        Schema::table('appointments', function (Blueprint $collection) {
            // Sparse: older bookings without a code are left out of the unique check.
            $collection->sparse_and_unique('appointment_code');
            $collection->index('patient_id');
            $collection->index(['doctor_id', 'appointment_date']);
            $collection->index(['appointment_date', 'queue_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
