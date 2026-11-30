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
        // This table is specifically for the feature where patients can propose multiple preferred dates.
        // One appointment request can have multiple preferences.
        Schema::create('appointment_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id');

            $table->timestamp('preferred_start');
            $table->timestamp('preferred_end');
            $table->tinyInteger('position')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('appointment_id')->references('id')->on('appointments');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_preferences');
    }
};
