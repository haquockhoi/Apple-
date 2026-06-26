<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'avatar')) {
                $table->string('avatar')->nullable()->after('address');
            }

            if (!Schema::hasColumn('customers', 'phone_2')) {
                $table->string('phone_2', 50)->nullable()->after('phone');
            }

            if (!Schema::hasColumn('customers', 'birthday')) {
                $table->date('birthday')->nullable()->after('email');
            }

            if (!Schema::hasColumn('customers', 'gender')) {
                $table->string('gender', 20)->nullable()->after('birthday');
            }

            if (!Schema::hasColumn('customers', 'facebook')) {
                $table->string('facebook')->nullable()->after('gender');
            }

            if (!Schema::hasColumn('customers', 'province')) {
                $table->string('province')->nullable()->after('address');
            }

            if (!Schema::hasColumn('customers', 'ward')) {
                $table->string('ward')->nullable()->after('province');
            }

            if (!Schema::hasColumn('customers', 'customer_group')) {
                $table->string('customer_group')->nullable()->after('ward');
            }

            if (!Schema::hasColumn('customers', 'note')) {
                $table->text('note')->nullable()->after('customer_group');
            }

            if (!Schema::hasColumn('customers', 'customer_type')) {
                $table->string('customer_type', 50)->default('personal')->after('note');
            }

            if (!Schema::hasColumn('customers', 'invoice_buyer_name')) {
                $table->string('invoice_buyer_name')->nullable()->after('customer_type');
            }

            if (!Schema::hasColumn('customers', 'invoice_tax_code')) {
                $table->string('invoice_tax_code', 100)->nullable()->after('invoice_buyer_name');
            }

            if (!Schema::hasColumn('customers', 'invoice_address')) {
                $table->string('invoice_address')->nullable()->after('invoice_tax_code');
            }

            if (!Schema::hasColumn('customers', 'invoice_province')) {
                $table->string('invoice_province')->nullable()->after('invoice_address');
            }

            if (!Schema::hasColumn('customers', 'invoice_ward')) {
                $table->string('invoice_ward')->nullable()->after('invoice_province');
            }

            if (!Schema::hasColumn('customers', 'invoice_identity_number')) {
                $table->string('invoice_identity_number', 100)->nullable()->after('invoice_ward');
            }

            if (!Schema::hasColumn('customers', 'invoice_passport')) {
                $table->string('invoice_passport', 100)->nullable()->after('invoice_identity_number');
            }

            if (!Schema::hasColumn('customers', 'invoice_email')) {
                $table->string('invoice_email')->nullable()->after('invoice_passport');
            }

            if (!Schema::hasColumn('customers', 'invoice_phone')) {
                $table->string('invoice_phone', 50)->nullable()->after('invoice_email');
            }

            if (!Schema::hasColumn('customers', 'invoice_bank_name')) {
                $table->string('invoice_bank_name')->nullable()->after('invoice_phone');
            }

            if (!Schema::hasColumn('customers', 'invoice_bank_account')) {
                $table->string('invoice_bank_account')->nullable()->after('invoice_bank_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $columns = [
                'avatar',
                'phone_2',
                'birthday',
                'gender',
                'facebook',
                'province',
                'ward',
                'customer_group',
                'note',
                'customer_type',
                'invoice_buyer_name',
                'invoice_tax_code',
                'invoice_address',
                'invoice_province',
                'invoice_ward',
                'invoice_identity_number',
                'invoice_passport',
                'invoice_email',
                'invoice_phone',
                'invoice_bank_name',
                'invoice_bank_account',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('customers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};