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
        // An appointment and a consultation are two different things.
        // An appointment represents a scheduled visit. A consultation represents the actual medical encounter.
        // A patient might have an appointment that is cancelled, or an appointment that 
        // is completed and has an associated consultation.
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('appointment_id');
            $table->unsignedBigInteger('practice_patient_id');
            $table->unsignedBigInteger('doctor_user_id');
            $table->unsignedBigInteger('created_by');

            $table->timestamp('consulted_at');
            $table->text('internal_notes')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('appointment_id')->references('id')->on('appointments');
            $table->foreign('practice_patient_id')->references('id')->on('practice_patients');
            $table->foreign('doctor_user_id')->references('id')->on('users');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
