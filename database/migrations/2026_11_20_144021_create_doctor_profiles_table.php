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
        // Stores information specific to doctors.
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');

            $table->string('slug')->unique();
            $table->string('professional_title'); // Professional title
            $table->string('license_number')->nullable(); // Professional registration number
            $table->text('biography')->nullable();
            $table->smallInteger('years_experience')->nullable();
            $table->string('profile_pic')->nullable();
            $table->string('location');

            // JSON columns
            $table->json('services')->nullable(); // ["General consultation", "ECG examination", ...]
            $table->json('education')->nullable(); // [{"degree":"MD","institution":"...","year":2010}, ...]
            $table->json('languages')->nullable(); // ["English", "Arabic", ...]


            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('verified');
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
