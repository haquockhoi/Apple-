<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('brand_id')->nullable();

            $table->string('code')->unique();
            $table->string('name');

            $table->decimal('import_price', 15, 2)->default(0);
            $table->decimal('selling_price', 15, 2)->default(0);
            $table->integer('stock_quantity')->default(0);

            $table->string('unit', 50)->default('cái');
            $table->string('image', 1000)->nullable();
            $table->boolean('status')->default(true);

            $table->text('note')->nullable();
            $table->text('description')->nullable();
            $table->decimal('weight', 10, 2)->nullable();

            $table->timestamps();

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->nullOnDelete();

            $table->foreign('brand_id')
                ->references('id')
                ->on('brands')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};