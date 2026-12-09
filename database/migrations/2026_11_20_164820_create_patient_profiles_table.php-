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
        // This table represents a patient's platform-wide identity.
        // It should contain only information needed for the patient account and identity.

        //     Patient: John Doe
        //     Patient Profile #15
        //           |
        //           |
        //     +-----+----------------+
        //     |                      |
        //     v                      v
        // Practice Patient #30   Practice Patient #85
        //     |                      |
        //     v                      v
        // Practice A              Practice B
        //     |                      |
        //     v                      v
        // Medical records A       Medical records 

        Schema::create('patient_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // Linked user account, nullable for patients without accounts

            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->enum('gender', ['male', 'female']);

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
        Schema::dropIfExists('patient_profiles');
    }
};
