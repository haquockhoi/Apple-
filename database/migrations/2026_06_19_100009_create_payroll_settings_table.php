<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('pay_start_day')->default(1);
            $table->boolean('auto_create')->default(true);
            $table->boolean('auto_update')->default(true);
            $table->string('revenue_basis')->default('after_discount'); // after_discount | actual
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('payroll_settings'); }
};