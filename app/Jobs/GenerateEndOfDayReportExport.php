<?php

namespace App\Jobs;

use App\Http\Controllers\Admin\ReportController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Throwable;

class GenerateEndOfDayReportExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    public function __construct(
        public string $token,
        public int $userId,
        public array $filters
    ) {
    }

    public function handle(ReportController $reportController): void
    {
        $cacheKey = $this->cacheKey();

        Cache::put($cacheKey, [
            'status' => 'processing',
            'user_id' => $this->userId,
            'message' => 'Đang tạo file báo cáo...',
        ], now()->addHour());

        $request = Request::create(
            '/internal/reports/end-of-day/data',
            'GET',
            $this->filters
        );

        $response = $reportController->endOfDayData($request);
        $data = $response->getData(true);

        $filename = 'BaoCaoCuoiNgay_' . now()->format('Ymd_His') . '.csv';
        $relativePath = 'exports/' . $this->token . '.csv';

        $stream = fopen('php://temp', 'w+');

        if ($stream === false) {
            throw new \RuntimeException('Không thể tạo bộ nhớ tạm cho file CSV.');
        }

        // BOM UTF-8 để Excel hiển thị đúng tiếng Việt.
        fwrite($stream, "\xEF\xBB\xBF");

        $this->writeCsv($stream, ['BÁO CÁO CUỐI NGÀY']);
        $this->writeCsv($stream, ['Ngày lập', now()->format('d/m/Y H:i:s')]);
        $this->writeCsv($stream, ['Tên báo cáo', $data['title'] ?? 'Báo cáo cuối ngày']);
        $this->writeCsv($stream, ['Ngày báo cáo', $data['date'] ?? '']);
        $this->writeCsv($stream, ['Kiểu hiển thị', $data['display'] ?? 'vertical']);
        $this->writeCsv($stream, []);

        $this->writeCsv($stream, [
            'Mối quan tâm',
            'Số giao dịch',
            'Số lượng',
            'Tổng tiền',
        ]);

        $this->writeCsv($stream, [
            $data['interest'] ?? 'sales',
            (int) ($data['count'] ?? 0),
            (float) ($data['quantity'] ?? 0),
            (float) ($data['total'] ?? 0),
        ]);

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        if ($csv === false) {
            throw new \RuntimeException('Không thể đọc nội dung file CSV.');
        }

        Storage::disk('local')->put($relativePath, $csv);

        Cache::put($cacheKey, [
            'status' => 'completed',
            'user_id' => $this->userId,
            'message' => 'File báo cáo đã sẵn sàng.',
            'filename' => $filename,
            'path' => $relativePath,
        ], now()->addHour());
    }

    public function failed(Throwable $exception): void
    {
        Cache::put($this->cacheKey(), [
            'status' => 'failed',
            'user_id' => $this->userId,
            'message' => 'Không thể tạo file báo cáo.',
            'error' => $exception->getMessage(),
        ], now()->addHour());
    }

    private function cacheKey(): string
    {
        return 'report_export:' . $this->token;
    }

    private function writeCsv($stream, array $fields): void
    {
        fputcsv($stream, $fields, ';', '"', '');
    }
}
