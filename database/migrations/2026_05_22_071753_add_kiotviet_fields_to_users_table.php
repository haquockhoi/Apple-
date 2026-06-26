<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('user_group_id')->nullable()->after('id');
            $table->string('phone', 50)->nullable()->after('password');
            $table->string('address')->nullable()->after('phone');
            $table->unsignedInteger('city_id')->nullable()->after('address');
            $table->unsignedInteger('ward_id')->nullable()->after('city_id');

            $table->foreign('user_group_id')
                ->references('id')
                ->on('user_groups')
                ->nullOnDelete();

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
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['user_group_id']);
            $table->dropForeign(['city_id']);
            $table->dropForeign(['ward_id']);

            $table->dropColumn([
                'user_group_id',
                'phone',
                'address',
                'city_id',
                'ward_id',
            ]);
        });
    }
};