<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('zalo_enabled')->default(false);
            $table->boolean('zalo_allow_attendance')->default(false);
            $table->boolean('zalo_allow_salary')->default(false);
            $table->boolean('fingerprint_enabled')->default(false);
            $table->boolean('auto_enabled')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};