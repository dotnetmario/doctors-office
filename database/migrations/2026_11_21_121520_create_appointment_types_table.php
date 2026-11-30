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
        // the practice offers different appointment types.
        // Examples: First consultation — 30 minutes. / Follow-up — 15 minutes. / General consultation — 20 minutes
        Schema::create('appointment_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');

            $table->string('name');
            $table->smallInteger('duration_minutes');
            $table->decimal('default_price', 10, 2);
            $table->boolean('is_active');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('organization_id')->references('id')->on('organizations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_types');
    }
};
