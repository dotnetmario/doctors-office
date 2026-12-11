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
        // this represents the relationship between a patient and a particular practice.
        Schema::create('practice_patients', function (Blueprint $table) {
            $table->id();
            // $table->unsignedBigInteger('patient_profile_id');
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('created_by');

            $table->string('first_name');
            $table->string('last_name');
            $table->enum('gender', ['male', 'female']);
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();

            $table->string('reference_number');
            $table->enum('status', ['active', 'archived'])->default('active');
            $table->enum('preferred_contact', ['phone', 'email', 'sms', 'whatsapp'])->default('phone');
            $table->string('insurance')->nullable();
            $table->string('insurance_number')->nullable();
            $table->timestamp('first_visit_at')->nullable();
            $table->timestamp('last_visit_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // $table->foreign('patient_profile_id')->references('id')->on('patient_profiles');
            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practice_patients');
    }
};
