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
        // Stores metadata about documents belonging to a practice's patient record.
        Schema::create('patient_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('practice_patient_id');
            $table->unsignedBigInteger('uploaded_by');
            $table->unsignedBigInteger('appointment_id')->nullable();

            $table->string('title')->nullable();
            $table->string('original_name');
            $table->string('storage_path');
            $table->string('mime_type');
            $table->integer('file_size');
            $table->string('document_type');
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('practice_patient_id')->references('id')->on('practice_patients');
            $table->foreign('uploaded_by')->references('id')->on('users');
            $table->foreign('appointment_id')->references('id')->on('appointments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_documents');
    }
};
