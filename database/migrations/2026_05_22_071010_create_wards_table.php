<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('city_id');
            $table->string('name');

            $table->timestamps();

            $table->foreign('city_id')
                ->references('id')
                ->on('cities')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wards');
    }
};