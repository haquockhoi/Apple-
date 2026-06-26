<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'supplier_id')) {
                $table->unsignedInteger('supplier_id')->nullable()->after('brand_id');
            }

            if (!Schema::hasColumn('products', 'location')) {
                $table->string('location')->nullable()->after('weight');
            }

            if (!Schema::hasColumn('products', 'product_type')) {
                $table->string('product_type')->default('product')->after('location');
            }

            if (!Schema::hasColumn('products', 'has_warranty')) {
                $table->boolean('has_warranty')->default(false)->after('product_type');
            }

            if (!Schema::hasColumn('products', 'is_direct_sale')) {
                $table->boolean('is_direct_sale')->default(true)->after('has_warranty');
            }

            if (!Schema::hasColumn('products', 'is_channel_linked')) {
                $table->boolean('is_channel_linked')->default(false)->after('is_direct_sale');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'supplier_id')) {
                $table->dropColumn('supplier_id');
            }

            if (Schema::hasColumn('products', 'location')) {
                $table->dropColumn('location');
            }

            if (Schema::hasColumn('products', 'product_type')) {
                $table->dropColumn('product_type');
            }

            if (Schema::hasColumn('products', 'has_warranty')) {
                $table->dropColumn('has_warranty');
            }

            if (Schema::hasColumn('products', 'is_direct_sale')) {
                $table->dropColumn('is_direct_sale');
            }

            if (Schema::hasColumn('products', 'is_channel_linked')) {
                $table->dropColumn('is_channel_linked');
            }
        });
    }
};