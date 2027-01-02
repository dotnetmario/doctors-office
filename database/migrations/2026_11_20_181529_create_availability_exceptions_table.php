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
        // Defines dates when normal working hours don't apply.
        // Examples:
        // Doctor is on vacation.
        // Practice is closed.
        // Doctor works unusual hours.
        // A particular date is unavailable.
        Schema::create('availability_exceptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('user_id');

            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('type'); // unavailable, additional_hours
            $table->string('reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('organization_id')->references('id')->on('organizations');
            $table->foreign('user_id')->references('id')->on('users');

            $table->unique(
                ['organization_id', 'user_id', 'starts_at', 'ends_at'],
                'av_exc_org_user_start_end_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('availability_exceptions');
    }
};
