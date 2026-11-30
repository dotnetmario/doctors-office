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
        // Internal notes associated with a practice's patient record.
        // These notes are internal to the practice. They should not automatically be visible to the patient.
        Schema::create('patient_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('practice_patient_id');
            $table->unsignedBigInteger('created_by');

            $table->text('content');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('practice_patient_id')->references('id')->on('practice_patients');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_notes');
    }
};
