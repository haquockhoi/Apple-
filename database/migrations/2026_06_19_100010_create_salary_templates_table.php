<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('salary_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('has_bonus')->default(false);
            $table->boolean('has_commission')->default(false);
            $table->boolean('has_allowance')->default(false);
            $table->boolean('has_deduction')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('salary_templates'); }
};