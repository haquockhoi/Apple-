<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'code')) {
                $table->string('code')->nullable()->unique()->after('id');
            }

            if (!Schema::hasColumn('suppliers', 'status')) {
                $table->boolean('status')->default(true)->after('address');
            }

            if (!Schema::hasColumn('suppliers', 'description')) {
                $table->text('description')->nullable()->after('address');
            }

            if (!Schema::hasColumn('suppliers', 'city_id')) {
                $table->unsignedBigInteger('city_id')->nullable()->after('address');
            }

            if (!Schema::hasColumn('suppliers', 'ward_id')) {
                $table->unsignedBigInteger('ward_id')->nullable()->after('city_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (Schema::hasColumn('suppliers', 'ward_id')) {
                $table->dropColumn('ward_id');
            }

            if (Schema::hasColumn('suppliers', 'city_id')) {
                $table->dropColumn('city_id');
            }

            if (Schema::hasColumn('suppliers', 'description')) {
                $table->dropColumn('description');
            }

            if (Schema::hasColumn('suppliers', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('suppliers', 'code')) {
                $table->dropColumn('code');
            }
        });
    }
};