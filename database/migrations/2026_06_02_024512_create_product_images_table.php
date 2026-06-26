<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();

            // Liên kết ảnh với sản phẩm
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Đường dẫn ảnh phụ / ảnh chi tiết
            $table->string('image_path');

            // Đánh dấu ảnh chính nếu sau này cần
            $table->boolean('is_main')->default(false);

            // Thứ tự hiển thị ảnh
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};