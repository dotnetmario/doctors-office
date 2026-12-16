<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This is the central appointment table.
        // Possible booking types:
        // Type	Meaning
        // ================================
        // request	Patient requests a preferred date/time
        // instant	Patient books an available slot
        // manual	Doctor or secretary creates it

        // Possible statuses:
        // ================================
        // Status	        Meaning
        // pending	        Waiting for confirmation
        // confirmed	    Confirmed appointment
        // rejected	        Request rejected
        // cancelled	    Cancelled
        // completed	    Consultation completed
        // no_show	        Patient didn't attend
        // A cancelled appointment should generally remain in the database for history and reporting.
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('doctor_user_id');
            $table->unsignedBigInteger('practice_patient_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('confirmed_by')->nullable();
            $table->unsignedBigInteger('cancelled_by')->nullable();

            $table->enum('booking_type', ['request', 'instant', 'manual'])->default('manual');
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'rejected', 'completed', 'no_show'])->default('confirmed');
            $table->enum('appointment_type', ['consultation', 'follow_up', 'checkup', 'emergency', 'other'])->default('consultation');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('doctor_user_id')->references('id')->on('users');
            $table->foreign('practice_patient_id')->references('id')->on('practice_patients');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('confirmed_by')->references('id')->on('users');
            $table->foreign('cancelled_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
