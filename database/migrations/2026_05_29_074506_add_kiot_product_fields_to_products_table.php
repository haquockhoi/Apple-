<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'product_images')) {
                $table->json('product_images')->nullable()->after('image');
            }

            if (!Schema::hasColumn('products', 'product_attributes')) {
                $table->json('product_attributes')->nullable()->after('description');
            }

            if (!Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode')->nullable()->after('code');
            }

            if (!Schema::hasColumn('products', 'location')) {
                $table->string('location')->nullable()->after('stock_quantity');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [
                'product_images',
                'product_attributes',
                'barcode',
                'location',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};