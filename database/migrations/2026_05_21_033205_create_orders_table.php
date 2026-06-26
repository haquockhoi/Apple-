<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('customer_id')->nullable();

            $table->string('customer_name')->nullable();
            $table->string('customer_phone', 20)->nullable();

            $table->string('receiver_name')->nullable();
            $table->string('receiver_phone', 20)->nullable();
            $table->string('receiver_address')->nullable();
            $table->unsignedInteger('receiver_city_id')->nullable();
            $table->unsignedInteger('receiver_ward_id')->nullable();

            $table->dateTime('order_date')->nullable();

            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('customer_need_pay', 15, 2)->default(0);

            $table->dateTime('delivery_time')->nullable();
            $table->text('note')->nullable();

            $table->string('sale_type', 50)->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->nullOnDelete();

            $table->foreign('receiver_city_id')
                ->references('id')
                ->on('cities')
                ->nullOnDelete();

            $table->foreign('receiver_ward_id')
                ->references('id')
                ->on('wards')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};