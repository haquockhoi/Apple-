<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('working_days')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('work_branches')->insert([
            'name' => 'Chi nhánh trung tâm',
            'working_days' => json_encode([1, 2, 3, 4, 5, 6]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void { Schema::dropIfExists('work_branches'); }
};