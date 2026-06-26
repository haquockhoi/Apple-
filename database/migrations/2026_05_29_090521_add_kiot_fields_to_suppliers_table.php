<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('suppliers', 'province')) {
                $table->string('province')->nullable()->after('address');
            }

            if (!Schema::hasColumn('suppliers', 'ward')) {
                $table->string('ward')->nullable()->after('province');
            }

            if (!Schema::hasColumn('suppliers', 'supplier_group')) {
                $table->string('supplier_group')->nullable()->after('ward');
            }

            if (!Schema::hasColumn('suppliers', 'note')) {
                $table->text('note')->nullable()->after('supplier_group');
            }

            if (!Schema::hasColumn('suppliers', 'supplier_code')) {
                $table->string('supplier_code')->nullable()->after('code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $columns = [
                'province',
                'ward',
                'supplier_group',
                'note',
                'supplier_code',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('suppliers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};