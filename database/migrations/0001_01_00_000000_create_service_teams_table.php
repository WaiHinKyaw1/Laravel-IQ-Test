<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('service_teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('man_power');
            $table->integer('current_job_counts')->default(0);
            $table->integer('available_job_counts')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_teams');
    }
};
