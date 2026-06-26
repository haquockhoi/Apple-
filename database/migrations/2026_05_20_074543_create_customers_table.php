<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('id');

            $table->string('customer_code', 50)->unique();
            $table->string('name');
            $table->string('phone', 20)->nullable();

            $table->date('birthday')->nullable();
            $table->string('gender', 10)->nullable();

            $table->string('email')->nullable();
            $table->string('facebook')->nullable();

            $table->string('address')->nullable();
            $table->unsignedInteger('city_id')->nullable();
            $table->unsignedInteger('ward_id')->nullable();

            $table->text('note')->nullable();
            $table->string('image')->nullable();
            $table->string('customer_group')->nullable();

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
        Schema::dropIfExists('customers');
    }
};