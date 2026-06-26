<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_salaries', function (Blueprint $table) {
            // Số công chuẩn/tháng do từng nhân viên tự cài đặt (dùng để tính Lương dự kiến theo ca)
            $table->unsignedTinyInteger('standard_workdays_per_month')->nullable()->after('main_salary');
        });
    }

    public function down(): void
    {
        Schema::table('employee_salaries', function (Blueprint $table) {
            $table->dropColumn('standard_workdays_per_month');
        });
    }
};
