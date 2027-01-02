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
        // This is a many-to-many relationship: one doctor can have multiple specialties, 
        // and one specialty can belong to many doctors.
        Schema::create('doctor_specialties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('doctor_profile_id');
            $table->unsignedBigInteger('specialty_id');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('doctor_profile_id')->references('id')->on('doctor_profiles');
            $table->foreign('specialty_id')->references('id')->on('specialties');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_specialties');
    }
};
