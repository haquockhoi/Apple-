<?php

namespace Database\Seeders;

use App\Models\AccountProvince;
use App\Models\AccountWard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class VietnamAdministrativeSeeder extends Seeder
{
    public function run(): void
    {
        $base = rtrim((string) env('VIETNAM_ADDRESS_API', 'https://provinces.open-api.vn/api/v2'), '/');

        $provinceResponse = Http::retry(3, 800)->timeout(60)->acceptJson()->get($base . '/p/');
        $wardResponse = Http::retry(3, 800)->timeout(120)->acceptJson()->get($base . '/w/');

        if (!$provinceResponse->successful() || !$wardResponse->successful()) {
            throw new RuntimeException('Không tải được dữ liệu tỉnh/phường xã từ API.');
        }

        $provinces = collect($provinceResponse->json());
        $wards = collect($wardResponse->json());

        if ($provinces->isEmpty() || $wards->isEmpty()) {
            throw new RuntimeException('API trả về dữ liệu địa chỉ rỗng.');
        }

        AccountProvince::query()->upsert(
            $provinces->map(fn ($item) => [
                'code' => (string) ($item['code'] ?? ''),
                'name' => (string) ($item['name'] ?? ''),
                'codename' => $item['codename'] ?? null,
                'division_type' => $item['division_type'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ])->filter(fn ($item) => $item['code'] !== '' && $item['name'] !== '')->values()->all(),
            ['code'],
            ['name', 'codename', 'division_type', 'updated_at'],
        );

        foreach ($wards->chunk(500) as $chunk) {
            AccountWard::query()->upsert(
                $chunk->map(fn ($item) => [
                    'code' => (string) ($item['code'] ?? ''),
                    'province_code' => (string) ($item['province_code'] ?? ''),
                    'name' => (string) ($item['name'] ?? ''),
                    'codename' => $item['codename'] ?? null,
                    'division_type' => $item['division_type'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->filter(fn ($item) => $item['code'] !== '' && $item['province_code'] !== '' && $item['name'] !== '')->values()->all(),
                ['code'],
                ['province_code', 'name', 'codename', 'division_type', 'updated_at'],
            );
        }

        $this->command?->info('Đã đồng bộ ' . AccountProvince::count() . ' tỉnh/thành và ' . AccountWard::count() . ' phường/xã.');
    }
}
