<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'code')) {
                $table->string('code')->nullable()->unique()->after('id');
            }

            if (!Schema::hasColumn('customers', 'customer_code')) {
                $table->string('customer_code')->nullable()->unique()->after('code');
            }

            if (!Schema::hasColumn('customers', 'phone')) {
                $table->string('phone')->nullable()->after('name');
            }

            if (!Schema::hasColumn('customers', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('customers', 'status')) {
                $table->boolean('status')->default(true)->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (Schema::hasColumn('customers', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('customers', 'email')) {
                $table->dropColumn('email');
            }

            if (Schema::hasColumn('customers', 'phone')) {
                $table->dropColumn('phone');
            }

            if (Schema::hasColumn('customers', 'customer_code')) {
                $table->dropColumn('customer_code');
            }

            if (Schema::hasColumn('customers', 'code')) {
                $table->dropColumn('code');
            }
        });
    }
};