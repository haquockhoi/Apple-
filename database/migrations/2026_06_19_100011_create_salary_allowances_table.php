<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('salary_allowances', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('fixed_monthly'); // fixed_daily | fixed_monthly | monthly_standard_day
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('amount_type')->default('vnd'); // vnd | percent
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('salary_allowances'); }
};