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
        // This table stores the information intended to be shared with the patient.
        Schema::create('consultation_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('consultation_id');
            $table->unsignedBigInteger('shared_by')->nullable();

            $table->text('summary');
            $table->timestamp('shared_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('consultation_id')->references('id')->on('consultations');
            $table->foreign('shared_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_summaries');
    }
};
