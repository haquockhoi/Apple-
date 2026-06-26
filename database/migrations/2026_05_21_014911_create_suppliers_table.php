<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->increments('id');

            $table->string('supplier_code')->unique();
            $table->string('name');

            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();

            $table->string('address')->nullable();
            $table->unsignedInteger('city_id')->nullable();
            $table->unsignedInteger('ward_id')->nullable();

            $table->string('supplier_group')->nullable();
            $table->text('note')->nullable();

            $table->string('company_name')->nullable();
            $table->string('tax_code', 50)->nullable();

            $table->timestamps();

            $table->foreign('city_id')
                ->references('id')
                ->on('cities')
                ->nullOnDelete();

            $table->foreign('ward_id')
                ->references('id')
                ->on('wards')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};