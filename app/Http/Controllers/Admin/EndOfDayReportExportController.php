<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateEndOfDayReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EndOfDayReportExportController extends Controller
{
    public function store(Request $request)
    {
        abort_unless($request->user(), 401);

        $filters = $request->validate([
            'display' => ['nullable', 'in:vertical,horizontal'],
            'interest' => [
                'nullable',
                'in:sales,orders,products,customers,employees,finance',
            ],
            'date' => ['nullable', 'string', 'max:20'],
            'from_time' => ['nullable', 'string', 'max:10'],
            'to_time' => ['nullable', 'string', 'max:10'],
            'customer' => ['nullable', 'string', 'max:255'],
            'employee' => ['nullable', 'string', 'max:255'],
            'creator' => ['nullable', 'string', 'max:255'],
            'payment' => ['nullable', 'string', 'max:255'],
            'sale_method' => ['nullable', 'string', 'max:255'],
            'time_type' => ['nullable', 'string', 'max:20'],
            'custom_range' => ['nullable', 'string', 'max:100'],
        ]);

        $token = (string) Str::uuid();
        $userId = (int) $request->user()->id;

        Cache::put('report_export:' . $token, [
            'status' => 'queued',
            'user_id' => $userId,
            'message' => 'Yêu cầu đã được đưa vào hàng đợi.',
        ], now()->addHour());

        GenerateEndOfDayReportExport::dispatch(
            $token,
            $userId,
            $filters
        )->onQueue('default');

        return response()->json([
            'ok' => true,
            'token' => $token,
            'message' => 'Đang tạo file báo cáo.',
        ]);
    }

    public function status(Request $request, string $token)
    {
        $payload = $this->payloadForUser($request, $token);

        return response()->json([
            'ok' => true,
            'token' => $token,
            'status' => $payload['status'],
            'message' => $payload['message'] ?? '',
        ]);
    }

    public function download(Request $request, string $token)
    {
        $payload = $this->payloadForUser($request, $token);

        abort_unless(
            ($payload['status'] ?? '') === 'completed',
            409,
            'File chưa được tạo xong.'
        );

        $path = $payload['path'] ?? null;
        $filename = $payload['filename'] ?? 'BaoCaoCuoiNgay.csv';

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404,
            'Không tìm thấy file báo cáo.'
        );

        return Storage::disk('local')->download(
            $path,
            $filename,
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }

    private function payloadForUser(
        Request $request,
        string $token
    ): array {
        abort_unless($request->user(), 401);

        $payload = Cache::get('report_export:' . $token);

        abort_unless(is_array($payload), 404, 'Yêu cầu xuất file không tồn tại.');

        abort_unless(
            (int) ($payload['user_id'] ?? 0) === (int) $request->user()->id,
            403
        );

        return $payload;
    }
}
