<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'business_type'))  $table->string('business_type')->nullable();
            if (!Schema::hasColumn('users', 'representative'))  $table->string('representative')->nullable();
            if (!Schema::hasColumn('users', 'birthday'))        $table->date('birthday')->nullable();
            if (!Schema::hasColumn('users', 'gender'))          $table->string('gender', 20)->nullable();
            if (!Schema::hasColumn('users', 'id_number'))       $table->string('id_number', 50)->nullable();
            if (!Schema::hasColumn('users', 'id_issue_date'))   $table->date('id_issue_date')->nullable();
            if (!Schema::hasColumn('users', 'id_issue_place'))  $table->string('id_issue_place')->nullable();
            if (!Schema::hasColumn('users', 'address'))         $table->string('address', 500)->nullable();
            if (!Schema::hasColumn('users', 'shop_name'))       $table->string('shop_name')->nullable();
            if (!Schema::hasColumn('users', 'business_field'))  $table->string('business_field')->nullable();
            if (!Schema::hasColumn('users', 'branch_count'))    $table->string('branch_count', 20)->nullable();
        });
    }

    public function down(): void
    {
        $cols = ['business_type', 'representative', 'birthday', 'gender', 'id_number', 'id_issue_date', 'id_issue_place', 'shop_name', 'business_field', 'branch_count'];
        foreach ($cols as $c) {
            if (Schema::hasColumn('users', $c)) {
                Schema::table('users', function (Blueprint $table) use ($c) {
                    $table->dropColumn($c);
                });
            }
        }
    }
};
