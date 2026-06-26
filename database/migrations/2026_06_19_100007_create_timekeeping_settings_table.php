<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('timekeeping_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('standard_minutes')->default(480);
            $table->boolean('half_day_enabled')->default(false);
            $table->unsignedInteger('half_day_max_minutes')->default(270);
            $table->unsignedInteger('half_day_min_minutes')->default(0);
            $table->boolean('half_day_record_late')->default(false);
            $table->boolean('late_enabled')->default(true);
            $table->unsignedInteger('late_minutes')->default(0);
            $table->boolean('early_enabled')->default(true);
            $table->unsignedInteger('early_minutes')->default(0);
            $table->boolean('ot_before_enabled')->default(true);
            $table->unsignedInteger('ot_before_minutes')->default(0);
            $table->boolean('ot_after_enabled')->default(true);
            $table->unsignedInteger('ot_after_minutes')->default(0);
            $table->boolean('single_inout_enabled')->default(false);
            $table->boolean('auto_checkin')->default(false);
            $table->boolean('checkin_no_schedule')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timekeeping_settings');
    }
};