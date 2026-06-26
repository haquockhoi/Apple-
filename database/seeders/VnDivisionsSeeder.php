<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VnDivisionsSeeder extends Seeder
{
    public function run(): void
    {
        $path = __DIR__ . '/data/vn_divisions.json';

        if (!file_exists($path)) {
            $this->command->error("Khong tim thay file du lieu: {$path}");
            return;
        }

        $provinces = json_decode(file_get_contents($path), true);

        if (!is_array($provinces)) {
            $this->command->error('File du lieu khong hop le.');
            return;
        }

        $now = now();

        DB::transaction(function () use ($provinces, $now) {
            // Xoa du lieu cu de chay lai duoc nhieu lan
            DB::table('wards')->delete();
            DB::table('cities')->delete();

            foreach ($provinces as $p) {
                $cityId = DB::table('cities')->insertGetId([
                    'name'       => $p['name'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $rows = [];
                foreach ($p['wards'] as $wardName) {
                    $rows[] = [
                        'city_id'    => $cityId,
                        'name'       => $wardName,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table('wards')->insert($chunk);
                }
            }
        });

        $this->command->info(
            'Da nap ' . count($provinces) . ' tinh/thanh va ' .
            DB::table('wards')->count() . ' phuong/xa.'
        );
    }
}
