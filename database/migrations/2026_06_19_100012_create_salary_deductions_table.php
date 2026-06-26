<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('salary_deductions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('late'); // late | early | fixed
            $table->string('condition')->default('count'); // count | block | salary_coef
            $table->unsignedInteger('block_minutes')->default(1);
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('salary_deductions'); }
};