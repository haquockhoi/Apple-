<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('label')->nullable();          // Tên địa chỉ (Nhà riêng, Công ty...)
            $table->string('receiver_name')->nullable();   // Tên người nhận
            $table->string('phone', 50)->nullable();        // Số điện thoại
            $table->string('address', 1000)->nullable();    // Địa chỉ nhận
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
