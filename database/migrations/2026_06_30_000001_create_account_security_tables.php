<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'profile_note')) {
                $table->text('profile_note')->nullable();
            }
            if (!Schema::hasColumn('users', 'account_province_code')) {
                $table->string('account_province_code', 20)->nullable()->index();
            }
            if (!Schema::hasColumn('users', 'account_ward_code')) {
                $table->string('account_ward_code', 20)->nullable()->index();
            }
            if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->index();
            }
            if (!Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable();
            }
            if (!Schema::hasColumn('users', 'two_factor_recovery_codes')) {
                $table->text('two_factor_recovery_codes')->nullable();
            }
            if (!Schema::hasColumn('users', 'two_factor_confirmed_at')) {
                $table->timestamp('two_factor_confirmed_at')->nullable();
            }
        });

        if (!Schema::hasTable('account_provinces')) {
            Schema::create('account_provinces', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('name');
                $table->string('codename')->nullable();
                $table->string('division_type')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('account_wards')) {
            Schema::create('account_wards', function (Blueprint $table) {
                $table->id();
                $table->string('code', 20)->unique();
                $table->string('province_code', 20)->index();
                $table->string('name');
                $table->string('codename')->nullable();
                $table->string('division_type')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('account_login_sessions')) {
            Schema::create('account_login_sessions', function (Blueprint $table) {
                $table->string('session_id')->primary();
                $table->unsignedInteger('user_id')->index();
                $table->timestamp('confirmed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('account_login_sessions');
        Schema::dropIfExists('account_wards');
        Schema::dropIfExists('account_provinces');

        Schema::table('users', function (Blueprint $table) {
            foreach ([
                'profile_note',
                'account_province_code',
                'account_ward_code',
                'two_factor_enabled',
                'two_factor_secret',
                'two_factor_recovery_codes',
                'two_factor_confirmed_at',
            ] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
