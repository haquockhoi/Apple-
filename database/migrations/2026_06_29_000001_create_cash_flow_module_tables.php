<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cash_flow_categories')) {
            Schema::create('cash_flow_categories', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name');
                $table->string('direction', 20); // receipt | payment | both
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cash_parties')) {
            Schema::create('cash_parties', function (Blueprint $table) {
                $table->id();
                $table->string('type', 30)->default('other');
                $table->string('code')->nullable();
                $table->string('name');
                $table->string('phone')->nullable();
                $table->string('address')->nullable();
                $table->string('province')->nullable();
                $table->string('ward')->nullable();
                $table->text('note')->nullable();
                $table->timestamps();

                $table->index(['type', 'name']);
                $table->index('phone');
            });
        }

        if (!Schema::hasTable('cash_flows')) {
            Schema::create('cash_flows', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('fund_type', 20)->default('cash'); // cash | bank | ewallet
                $table->string('direction', 20); // receipt | payment
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('category_name')->nullable();

                $table->string('party_type', 30)->nullable();
                $table->unsignedBigInteger('party_id')->nullable();
                $table->string('party_name')->nullable();
                $table->string('party_phone')->nullable();

                $table->decimal('amount', 18, 2)->default(0);
                $table->dateTime('occurred_at');

                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('employee_id')->nullable();

                $table->string('status', 20)->default('paid'); // paid | cancelled
                $table->boolean('accounting')->default(true);
                $table->string('debt_status', 30)->default('no_debt');

                $table->text('note')->nullable();
                $table->string('source_type', 40)->nullable();
                $table->unsignedBigInteger('source_id')->nullable();
                $table->text('meta')->nullable();
                $table->timestamps();

                $table->index(['fund_type', 'occurred_at']);
                $table->index(['direction', 'status']);
                $table->index(['party_type', 'party_id']);
                $table->index(['source_type', 'source_id']);
            });
        }

        $now = now()->format('Y-m-d H:i:s');

        $categories = [
            ['code' => 'THU_BAN_HANG',      'name' => 'Thu tiền bán hàng', 'direction' => 'receipt', 'sort_order' => 10],
            ['code' => 'THU_KHACH_TRA',     'name' => 'Thu tiền khách trả', 'direction' => 'receipt', 'sort_order' => 20],
            ['code' => 'THU_NHAP_KHAC',     'name' => 'Thu nhập khác',      'direction' => 'receipt', 'sort_order' => 30],
            ['code' => 'CHI_NHAP_HANG',     'name' => 'Chi tiền nhập hàng', 'direction' => 'payment', 'sort_order' => 40],
            ['code' => 'CHI_TRA_NCC',       'name' => 'Chi tiền trả NCC',   'direction' => 'payment', 'sort_order' => 50],
            ['code' => 'CHI_PHI_KHAC',      'name' => 'Chi phí khác',       'direction' => 'payment', 'sort_order' => 60],
            ['code' => 'CHI_LUONG_NV',      'name' => 'Chi trả lương NV',   'direction' => 'payment', 'sort_order' => 70],
            ['code' => 'CHUYEN_RUT',        'name' => 'Chuyển/Rút',         'direction' => 'both',    'sort_order' => 80],
        ];

        foreach ($categories as $category) {
            DB::table('cash_flow_categories')->updateOrInsert(
                ['code' => $category['code']],
                array_merge($category, [
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_flows');
        Schema::dropIfExists('cash_parties');
        Schema::dropIfExists('cash_flow_categories');
    }
};
