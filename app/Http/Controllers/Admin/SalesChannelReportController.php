<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesChannelReportController extends Controller
{
    // APPLE_SALES_CHANNEL_MAPPING_V1
    public function index()
    {
        return view('admin.reports.sales-channels');
    }

    public function data(Request $request)
    {
        return response()->json($this->buildReport($request));
    }

    public function export(Request $request)
    {
        $report = $this->buildReport($request);

        if (class_exists(\PhpOffice\PhpSpreadsheet\Spreadsheet::class)) {
            return $this->exportXlsx($report);
        }

        return $this->exportHtmlExcel($report);
    }

    private function buildReport(Request $request): array
    {
        [$from, $to, $rangeLabel] = $this->resolveRange($request);

        $interest = (string) $request->get('interest', 'sales');
        if (!in_array($interest, ['sales', 'profit', 'products'], true)) {
            $interest = 'sales';
        }

        $sellerId = (int) $request->get('seller_id', 0);
        $channel = (string) $request->get('channel', '');

        if (!in_array($channel, ['', 'direct', 'other'], true)) {
            $channel = '';
        }

        $report = $interest === 'products'
            ? $this->buildProductsByChannelReport($from, $to, $rangeLabel, $sellerId, $channel)
            : $this->buildChannelSummaryReport($from, $to, $rangeLabel, $sellerId, $channel, $interest);

        $report['sellers'] = $this->sellerOptions();
        $report['channels'] = [
            ['id' => 'direct', 'name' => 'Bán trực tiếp'],
            ['id' => 'other', 'name' => 'Khác'],
        ];

        return $report;
    }

    private function buildChannelSummaryReport(
        Carbon $from,
        Carbon $to,
        string $rangeLabel,
        int $sellerId,
        string $channel,
        string $interest
    ): array {
        $rows = [
            'direct' => $this->emptyChannelRow('direct', 'Bán trực tiếp'),
            'other' => $this->emptyChannelRow('other', 'Khác'),
        ];

        if (Schema::hasTable('orders')) {
            $query = DB::table('orders as o')
                ->select([
                    'o.id',
                    'o.user_id',
                    'o.sale_type',
                    'o.customer_need_pay',
                    'o.total_amount',
                    'o.discount_amount',
                    'o.status',
                ])
                ->whereBetween('o.order_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ]);

            $this->applyCompletedOrderFilter($query, 'o');
            $this->applySellerFilter($query, $sellerId, 'o');
            $this->applyChannelFilter($query, $channel, 'o');

            foreach ($query->get() as $order) {
                $key = $this->channelKey($order->sale_type ?? null);
                $rows[$key]['revenue'] += $this->orderRevenue($order);
            }
        }

        if (Schema::hasTable('order_returns')) {
            $query = DB::table('order_returns as r')
                ->leftJoin('orders as o', 'o.id', '=', 'r.order_id')
                ->select([
                    'r.id',
                    'r.user_id',
                    'r.total_amount',
                    'r.refund_amount',
                    'o.sale_type',
                ])
                ->whereBetween('r.return_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ]);

            $this->applySellerFilter($query, $sellerId, 'r');
            $this->applyChannelFilter($query, $channel, 'o');

            foreach ($query->get() as $return) {
                $key = $this->channelKey($return->sale_type ?? null);
                $rows[$key]['return_value'] += $this->returnValue($return);
            }
        }

        $this->attachCosts($rows, $from, $to, $sellerId, $channel);

        $visibleRows = [];

        foreach ($rows as $row) {
            $row['net_revenue'] = $row['revenue'] - $row['return_value'];
            $row['net_cost'] = $row['cost'] - $row['return_cost'];
            $row['gross_profit'] = $row['net_revenue'] - $row['net_cost'];

            if (
                abs($row['revenue']) > 0.0001
                || abs($row['return_value']) > 0.0001
                || abs($row['cost']) > 0.0001
                || ($channel !== '' && $row['channel_key'] === $channel)
            ) {
                $visibleRows[] = $row;
            }
        }

        $sortKey = $interest === 'profit' ? 'gross_profit' : 'net_revenue';
        usort($visibleRows, fn (array $a, array $b) => $b[$sortKey] <=> $a[$sortKey]);

        $summary = [
            'channel_count' => count($visibleRows),
            'revenue' => array_sum(array_column($visibleRows, 'revenue')),
            'return_value' => array_sum(array_column($visibleRows, 'return_value')),
            'net_revenue' => array_sum(array_column($visibleRows, 'net_revenue')),
            'net_cost' => array_sum(array_column($visibleRows, 'net_cost')),
            'gross_profit' => array_sum(array_column($visibleRows, 'gross_profit')),
        ];

        if ($interest === 'profit') {
            $columns = [
                ['key' => 'channel_name', 'label' => 'Kênh bán hàng', 'type' => 'text'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
                ['key' => 'net_cost', 'label' => 'Giá vốn', 'type' => 'money'],
                ['key' => 'gross_profit', 'label' => 'Lợi nhuận', 'type' => 'money'],
            ];

            $title = 'Báo cáo lợi nhuận theo kênh bán hàng';
            $chartTitle = 'Lợi nhuận kênh bán hàng';
            $chartValueKey = 'gross_profit';
        } else {
            $columns = [
                ['key' => 'channel_name', 'label' => 'Kênh bán hàng', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ];

            $title = 'Báo cáo bán hàng theo kênh bán hàng';
            $chartTitle = 'Doanh thu kênh bán hàng';
            $chartValueKey = 'net_revenue';
        }

        $chart = array_map(
            fn (array $row) => [
                'key' => $row['channel_key'],
                'label' => $row['channel_name'],
                'value' => max(0, (float) $row[$chartValueKey]),
            ],
            $visibleRows
        );

        return [
            'ok' => true,
            'interest' => $interest,
            'title' => $title,
            'chart_title' => $chartTitle,
            'range_label' => $rangeLabel,
            'created_at' => now()->format('d/m/Y H:i'),
            'columns' => $columns,
            'rows' => $visibleRows,
            'summary' => $summary,
            'chart' => $chart,
        ];
    }

    private function buildProductsByChannelReport(
        Carbon $from,
        Carbon $to,
        string $rangeLabel,
        int $sellerId,
        string $channel
    ): array {
        $rowsByKey = [];

        if (
            Schema::hasTable('order_items')
            && Schema::hasTable('orders')
            && Schema::hasTable('products')
        ) {
            $query = DB::table('order_items as oi')
                ->join('orders as o', 'o.id', '=', 'oi.order_id')
                ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
                ->select([
                    'o.user_id',
                    'o.sale_type',
                    'oi.product_id',
                    'oi.quantity',
                    'oi.selling_price',
                    'oi.total_price',
                    'p.code as product_code',
                    'p.name as product_name',
                    'p.import_price',
                ])
                ->whereBetween('o.order_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ]);

            $this->applyCompletedOrderFilter($query, 'o');
            $this->applySellerFilter($query, $sellerId, 'o');
            $this->applyChannelFilter($query, $channel, 'o');

            foreach ($query->get() as $item) {
                $channelKey = $this->channelKey($item->sale_type ?? null);
                $productId = (int) ($item->product_id ?? 0);
                $key = $channelKey . ':' . $productId;

                if (!isset($rowsByKey[$key])) {
                    $rowsByKey[$key] = [
                        'channel_key' => $channelKey,
                        'channel_name' => $this->channelName($channelKey),
                        'product_id' => $productId,
                        'product_code' => $item->product_code ?: ('SP-' . $productId),
                        'product_name' => $item->product_name ?: ('Sản phẩm #' . $productId),
                        'quantity' => 0.0,
                        'return_quantity' => 0.0,
                        'revenue' => 0.0,
                        'return_value' => 0.0,
                        'cost' => 0.0,
                        'return_cost' => 0.0,
                    ];
                }

                $quantity = (float) ($item->quantity ?? 0);
                $lineRevenue = (float) ($item->total_price ?? 0);

                if ($lineRevenue == 0.0) {
                    $lineRevenue = $quantity * (float) ($item->selling_price ?? 0);
                }

                $rowsByKey[$key]['quantity'] += $quantity;
                $rowsByKey[$key]['revenue'] += $lineRevenue;
                $rowsByKey[$key]['cost'] += $quantity * (float) ($item->import_price ?? 0);
            }
        }

        if (
            Schema::hasTable('order_return_items')
            && Schema::hasTable('order_returns')
            && Schema::hasTable('products')
        ) {
            $query = DB::table('order_return_items as ri')
                ->join('order_returns as r', 'r.id', '=', 'ri.order_return_id')
                ->leftJoin('orders as o', 'o.id', '=', 'r.order_id')
                ->leftJoin('products as p', 'p.id', '=', 'ri.product_id')
                ->select([
                    'r.user_id',
                    'o.sale_type',
                    'ri.product_id',
                    'ri.product_name as return_product_name',
                    'ri.quantity',
                    'ri.price',
                    'ri.total_price',
                    'p.code as product_code',
                    'p.name as product_name',
                    'p.import_price',
                ])
                ->whereBetween('r.return_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ]);

            $this->applySellerFilter($query, $sellerId, 'r');
            $this->applyChannelFilter($query, $channel, 'o');

            foreach ($query->get() as $item) {
                $channelKey = $this->channelKey($item->sale_type ?? null);
                $productId = (int) ($item->product_id ?? 0);
                $key = $channelKey . ':' . $productId;

                if (!isset($rowsByKey[$key])) {
                    $rowsByKey[$key] = [
                        'channel_key' => $channelKey,
                        'channel_name' => $this->channelName($channelKey),
                        'product_id' => $productId,
                        'product_code' => $item->product_code ?: ('SP-' . $productId),
                        'product_name' => $item->product_name ?: ($item->return_product_name ?: ('Sản phẩm #' . $productId)),
                        'quantity' => 0.0,
                        'return_quantity' => 0.0,
                        'revenue' => 0.0,
                        'return_value' => 0.0,
                        'cost' => 0.0,
                        'return_cost' => 0.0,
                    ];
                }

                $quantity = (float) ($item->quantity ?? 0);
                $lineReturn = (float) ($item->total_price ?? 0);

                if ($lineReturn == 0.0) {
                    $lineReturn = $quantity * (float) ($item->price ?? 0);
                }

                $rowsByKey[$key]['return_quantity'] += $quantity;
                $rowsByKey[$key]['return_value'] += $lineReturn;
                $rowsByKey[$key]['return_cost'] += $quantity * (float) ($item->import_price ?? 0);
            }
        }

        $rows = array_values($rowsByKey);

        foreach ($rows as &$row) {
            $row['net_quantity'] = $row['quantity'] - $row['return_quantity'];
            $row['net_revenue'] = $row['revenue'] - $row['return_value'];
            $row['net_cost'] = $row['cost'] - $row['return_cost'];
            $row['gross_profit'] = $row['net_revenue'] - $row['net_cost'];
        }
        unset($row);

        usort($rows, fn (array $a, array $b) => $b['net_revenue'] <=> $a['net_revenue']);

        $channelTotals = [];
        foreach ($rows as $row) {
            $key = $row['channel_key'];
            if (!isset($channelTotals[$key])) {
                $channelTotals[$key] = [
                    'key' => $key,
                    'label' => $row['channel_name'],
                    'value' => 0.0,
                ];
            }
            $channelTotals[$key]['value'] += max(0, (float) $row['net_revenue']);
        }

        return [
            'ok' => true,
            'interest' => 'products',
            'title' => 'Báo cáo hàng bán theo kênh bán hàng',
            'chart_title' => 'Hàng bán theo kênh',
            'range_label' => $rangeLabel,
            'created_at' => now()->format('d/m/Y H:i'),
            'columns' => [
                ['key' => 'channel_name', 'label' => 'Kênh bán hàng', 'type' => 'text'],
                ['key' => 'product_code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'product_name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'net_quantity', 'label' => 'SL bán', 'type' => 'number'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
                ['key' => 'gross_profit', 'label' => 'Lợi nhuận', 'type' => 'money'],
            ],
            'rows' => $rows,
            'summary' => [
                'item_count' => count($rows),
                'net_quantity' => array_sum(array_column($rows, 'net_quantity')),
                'revenue' => array_sum(array_column($rows, 'revenue')),
                'return_value' => array_sum(array_column($rows, 'return_value')),
                'net_revenue' => array_sum(array_column($rows, 'net_revenue')),
                'gross_profit' => array_sum(array_column($rows, 'gross_profit')),
            ],
            'chart' => array_values($channelTotals),
        ];
    }

    private function attachCosts(
        array &$rows,
        Carbon $from,
        Carbon $to,
        int $sellerId,
        string $channel
    ): void {
        if (
            !Schema::hasTable('order_items')
            || !Schema::hasTable('orders')
            || !Schema::hasTable('products')
        ) {
            return;
        }

        $query = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
            ->select([
                'o.sale_type',
                'oi.quantity',
                'p.import_price',
            ])
            ->whereBetween('o.order_date', [
                $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
            ]);

        $this->applyCompletedOrderFilter($query, 'o');
        $this->applySellerFilter($query, $sellerId, 'o');
        $this->applyChannelFilter($query, $channel, 'o');

        foreach ($query->get() as $item) {
            $key = $this->channelKey($item->sale_type ?? null);
            $rows[$key]['cost'] +=
                (float) ($item->quantity ?? 0) * (float) ($item->import_price ?? 0);
        }

        if (
            Schema::hasTable('order_return_items')
            && Schema::hasTable('order_returns')
        ) {
            $query = DB::table('order_return_items as ri')
                ->join('order_returns as r', 'r.id', '=', 'ri.order_return_id')
                ->leftJoin('orders as o', 'o.id', '=', 'r.order_id')
                ->leftJoin('products as p', 'p.id', '=', 'ri.product_id')
                ->select([
                    'o.sale_type',
                    'ri.quantity',
                    'p.import_price',
                ])
                ->whereBetween('r.return_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ]);

            $this->applySellerFilter($query, $sellerId, 'r');
            $this->applyChannelFilter($query, $channel, 'o');

            foreach ($query->get() as $item) {
                $key = $this->channelKey($item->sale_type ?? null);
                $rows[$key]['return_cost'] +=
                    (float) ($item->quantity ?? 0) * (float) ($item->import_price ?? 0);
            }
        }
    }

    private function emptyChannelRow(string $key, string $name): array
    {
        return [
            'channel_key' => $key,
            'channel_name' => $name,
            'revenue' => 0.0,
            'return_value' => 0.0,
            'cost' => 0.0,
            'return_cost' => 0.0,
        ];
    }

    /**
     * Các giá trị sale_type được xem là nhóm Bán trực tiếp.
     *
     * Dữ liệu cũ của hệ thống đang tồn tại cả mã tiếng Anh lẫn tên tiếng Việt,
     * nên cần nhận diện đầy đủ để báo cáo và bộ lọc cho kết quả thống nhất.
     */
    private function directSaleTypes(): array
    {
        return [
            'direct',
            'offline',
            'direct_sale',
            'Bán trực tiếp',
            'Bán nhanh',
            'Bán thường',
        ];
    }

    private function channelKey(?string $saleType): string
    {
        return in_array(trim((string) $saleType), $this->directSaleTypes(), true)
            ? 'direct'
            : 'other';
    }

    private function channelName(string $channelKey): string
    {
        return $channelKey === 'direct' ? 'Bán trực tiếp' : 'Khác';
    }

    private function sellerOptions(): array
    {
        if (!Schema::hasTable('users')) {
            return [];
        }

        $query = DB::table('users as u')
            ->select(['u.id', 'u.name', 'u.username', 'u.role'])
            ->where(function ($q) {
                $q->whereIn('u.role', ['admin', 'staff'])
                    ->orWhereExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('orders as o')
                            ->whereColumn('o.user_id', 'u.id');
                    });
            })
            ->orderBy('u.name');

        return $query->get()
            ->map(fn ($user) => [
                'id' => (int) $user->id,
                'name' => trim((string) ($user->name ?: $user->username ?: ('Nhân viên #' . $user->id))),
            ])
            ->values()
            ->all();
    }

    private function orderRevenue(object $order): float
    {
        if (property_exists($order, 'customer_need_pay') && $order->customer_need_pay !== null) {
            return (float) $order->customer_need_pay;
        }

        return max(
            0,
            (float) ($order->total_amount ?? 0) - (float) ($order->discount_amount ?? 0)
        );
    }

    private function returnValue(object $return): float
    {
        if (property_exists($return, 'refund_amount') && $return->refund_amount !== null) {
            return (float) $return->refund_amount;
        }

        return (float) ($return->total_amount ?? 0);
    }

    private function applyCompletedOrderFilter($query, string $alias): void
    {
        $query->where(function ($statusQuery) use ($alias) {
            $statusQuery->whereNull($alias . '.status')
                ->orWhereNotIn($alias . '.status', ['cancelled', 'canceled', 'draft']);
        });
    }

    private function applySellerFilter($query, int $sellerId, string $alias): void
    {
        if ($sellerId > 0) {
            $query->where($alias . '.user_id', $sellerId);
        }
    }

    private function applyChannelFilter($query, string $channel, string $alias): void
    {
        $directSaleTypes = $this->directSaleTypes();

        if ($channel === 'direct') {
            $query->whereIn($alias . '.sale_type', $directSaleTypes);
        }

        if ($channel === 'other') {
            $query->where(function ($q) use ($alias, $directSaleTypes) {
                $q->whereNull($alias . '.sale_type')
                    ->orWhereNotIn($alias . '.sale_type', $directSaleTypes);
            });
        }
    }

    private function resolveRange(Request $request): array
    {
        $timeMode = (string) $request->get('time_mode', 'preset');

        if ($timeMode === 'custom') {
            try {
                $from = Carbon::createFromFormat('Y-m-d', (string) $request->get('from'))->startOfDay();
                $to = Carbon::createFromFormat('Y-m-d', (string) $request->get('to'))->endOfDay();

                if ($from->greaterThan($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }

                return [
                    $from,
                    $to,
                    'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
                ];
            } catch (\Throwable $e) {
                // Dùng thời gian mặc định.
            }
        }

        $preset = (string) $request->get('preset', 'this_week');
        $now = now();

        switch ($preset) {
            case 'today':
                $from = $now->copy()->startOfDay();
                $to = $now->copy()->endOfDay();
                break;
            case 'yesterday':
                $from = $now->copy()->subDay()->startOfDay();
                $to = $now->copy()->subDay()->endOfDay();
                break;
            case 'last_week':
                $from = $now->copy()->subWeek()->startOfWeek(Carbon::MONDAY);
                $to = $now->copy()->subWeek()->endOfWeek(Carbon::SUNDAY);
                break;
            case 'last_7_days':
                $from = $now->copy()->subDays(6)->startOfDay();
                $to = $now->copy()->endOfDay();
                break;
            case 'this_month':
                $from = $now->copy()->startOfMonth();
                $to = $now->copy()->endOfMonth();
                break;
            case 'last_month':
                $from = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $to = $now->copy()->subMonthNoOverflow()->endOfMonth();
                break;
            case 'last_30_days':
                $from = $now->copy()->subDays(29)->startOfDay();
                $to = $now->copy()->endOfDay();
                break;
            case 'this_quarter':
                $from = $now->copy()->startOfQuarter();
                $to = $now->copy()->endOfQuarter();
                break;
            case 'last_quarter':
                $from = $now->copy()->subQuarter()->startOfQuarter();
                $to = $now->copy()->subQuarter()->endOfQuarter();
                break;
            case 'this_year':
                $from = $now->copy()->startOfYear();
                $to = $now->copy()->endOfYear();
                break;
            case 'last_year':
                $from = $now->copy()->subYear()->startOfYear();
                $to = $now->copy()->subYear()->endOfYear();
                break;
            case 'this_week':
            default:
                $from = $now->copy()->startOfWeek(Carbon::MONDAY);
                $to = $now->copy()->endOfWeek(Carbon::SUNDAY);
                break;
        }

        return [
            $from,
            $to,
            'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
        ];
    }

    private function exportXlsx(array $report)
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Báo cáo kênh bán');

        $sheet->setCellValue('A1', $report['title']);
        $sheet->setCellValue('A2', $report['range_label']);
        $sheet->setCellValue('A3', 'Ngày lập: ' . $report['created_at']);

        $rowNumber = 5;
        $columnNumber = 1;

        foreach ($report['columns'] as $column) {
            $sheet->setCellValueByColumnAndRow($columnNumber++, $rowNumber, $column['label']);
        }

        $rowNumber++;

        foreach ($report['rows'] as $row) {
            $columnNumber = 1;

            foreach ($report['columns'] as $column) {
                $sheet->setCellValueByColumnAndRow(
                    $columnNumber++,
                    $rowNumber,
                    $row[$column['key']] ?? ''
                );
            }

            $rowNumber++;
        }

        foreach (range(1, count($report['columns'])) as $index) {
            $sheet->getColumnDimensionByColumn($index)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'sales_channel_report_');
        $writer->save($tempFile);

        $filename = 'BaoCaoKenhBanHang_' . now()->format('Ymd_His') . '.xlsx';

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    private function exportHtmlExcel(array $report): StreamedResponse
    {
        $filename = 'BaoCaoKenhBanHang_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($report) {
            echo "\xEF\xBB\xBF";
            echo '<html><head><meta charset="UTF-8">';
            echo '<style>body{font-family:Arial,sans-serif}h2{text-align:center}table{border-collapse:collapse;width:100%}th,td{border:1px solid #999;padding:7px}th{background:#aee3f8}.num{text-align:right}</style>';
            echo '</head><body>';
            echo '<h2>' . e($report['title']) . '</h2>';
            echo '<p style="text-align:center">' . e($report['range_label']) . '</p>';
            echo '<p style="text-align:center">Ngày lập: ' . e($report['created_at']) . '</p>';
            echo '<table><thead><tr>';

            foreach ($report['columns'] as $column) {
                echo '<th>' . e($column['label']) . '</th>';
            }

            echo '</tr></thead><tbody>';

            foreach ($report['rows'] as $row) {
                echo '<tr>';

                foreach ($report['columns'] as $column) {
                    $value = $row[$column['key']] ?? '';

                    if ($column['type'] === 'money') {
                        $value = number_format((float) $value, 0, ',', '.');
                    }

                    $class = in_array($column['type'], ['money', 'number'], true)
                        ? ' class="num"'
                        : '';

                    echo '<td' . $class . '>' . e((string) $value) . '</td>';
                }

                echo '</tr>';
            }

            echo '</tbody></table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}
