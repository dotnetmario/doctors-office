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
        // This allows a doctor to attach documents and explicitly decide which ones can be accessed by the patient.
        Schema::create('consultation_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('consultation_id');
            $table->unsignedBigInteger('uploaded_by');

            $table->string('original_name');
            $table->string('storage_path');
            $table->string('mime_type');
            $table->integer('file_size');
            $table->boolean('is_shared_with_patient')->default(true);
            $table->timestamp('shared_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('consultation_id')->references('id')->on('consultations');
            $table->foreign('uploaded_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_documents');
    }
};
