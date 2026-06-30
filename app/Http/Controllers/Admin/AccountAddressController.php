<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountProvince;
use App\Models\AccountWard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccountAddressController extends Controller
{
    public function provinces(Request $request): JsonResponse
    {
        $query = $this->normalise((string) $request->query('q', ''));

        $items = AccountProvince::query()
            ->orderBy('name')
            ->get(['code', 'name', 'division_type'])
            ->filter(fn ($item) => $query === '' || str_contains($this->normalise($item->name), $query))
            ->take(20)
            ->values();

        return response()->json(['ok' => true, 'items' => $items]);
    }

    public function wards(Request $request): JsonResponse
    {
        $request->validate([
            'province_code' => ['required', 'string', 'max:20'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $query = $this->normalise((string) $request->query('q', ''));

        $items = AccountWard::query()
            ->where('province_code', (string) $request->query('province_code'))
            ->orderBy('name')
            ->get(['code', 'province_code', 'name', 'division_type'])
            ->filter(fn ($item) => $query === '' || str_contains($this->normalise($item->name), $query))
            ->take(30)
            ->values();

        return response()->json(['ok' => true, 'items' => $items]);
    }

    private function normalise(string $value): string
    {
        return Str::lower(Str::ascii(trim($value)));
    }
}
