<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.customers');
    }

    public function data(Request $request)
    {
        [$from, $to, $rangeLabel] = $this->resolveRange($request);

        $interest = $request->get('interest', 'sales');
        $customerKeyword = trim((string) $request->get('customer', ''));

        $report = match ($interest) {
            'profit' => $this->profitReport($from, $to, $customerKeyword),
            'debt' => $this->debtReport($from, $to, $customerKeyword),
            'items' => $this->itemsByCustomerReport($from, $to, $customerKeyword),
            default => $this->salesReport($from, $to, $customerKeyword),
        };

        return response()->json([
            'ok' => true,
            'interest' => $interest,
            'title' => $this->reportTitle($interest),
            'chart_title' => $this->chartTitle($interest),
            'range_label' => $rangeLabel,
            'branch' => 'Chi nhánh trung tâm',
            'columns' => $report['columns'],
            'summary' => $report['summary'],
            'rows' => $report['rows'],
            'chart' => $report['chart'],
            'generated_at' => now()->format('d/m/Y H:i'),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to, $rangeLabel] = $this->resolveRange($request);

        $interest = $request->get('interest', 'sales');
        $customerKeyword = trim((string) $request->get('customer', ''));

        $report = match ($interest) {
            'profit' => $this->profitReport($from, $to, $customerKeyword),
            'debt' => $this->debtReport($from, $to, $customerKeyword),
            'items' => $this->itemsByCustomerReport($from, $to, $customerKeyword),
            default => $this->salesReport($from, $to, $customerKeyword),
        };

        $filename = 'BaoCaoKhachHang_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($report, $interest, $rangeLabel) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM để Excel mở đúng tiếng Việt.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [$this->reportTitle($interest)]);
            fputcsv($handle, [$rangeLabel]);
            fputcsv($handle, []);

            fputcsv(
                $handle,
                array_map(fn ($column) => $column['label'], $report['columns'])
            );

            $summaryRow = [];
            foreach ($report['columns'] as $column) {
                $summaryRow[] = $report['summary'][$column['key']] ?? '';
            }
            fputcsv($handle, $summaryRow);

            foreach ($report['rows'] as $row) {
                $csvRow = [];
                foreach ($report['columns'] as $column) {
                    $csvRow[] = $row[$column['key']] ?? '';
                }
                fputcsv($handle, $csvRow);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function salesReport(Carbon $from, Carbon $to, string $customerKeyword): array
    {
        if (!Schema::hasTable('orders')) {
            return $this->emptySalesReport();
        }

        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $orderTotal = $this->column('orders', [
            'customer_need_pay',
            'total_amount',
            'grand_total',
            'final_total',
            'total',
            'amount',
        ]);
        $orderCustomerId = $this->column('orders', ['customer_id']);
        $orderCustomerName = $this->column('orders', ['customer_name', 'receiver_name']);
        $orderCustomerPhone = $this->column('orders', ['customer_phone', 'receiver_phone']);

        if (!$orderDate || !$orderTotal) {
            return $this->emptySalesReport();
        }

        $query = DB::table('orders as o')
            ->whereBetween("o.{$orderDate}", [
                $from->copy()->startOfDay(),
                $to->copy()->endOfDay(),
            ]);

        [$customerCodeExpr, $customerNameExpr, $customerPhoneExpr] =
            $this->attachCustomerExpressions(
                $query,
                $orderCustomerId,
                $orderCustomerName,
                $orderCustomerPhone
            );

        $this->applyCustomerKeyword(
            $query,
            $customerKeyword,
            $customerCodeExpr,
            $customerNameExpr,
            $customerPhoneExpr
        );

        $rows = $query
            ->selectRaw("
                {$customerCodeExpr} AS customer_code,
                {$customerNameExpr} AS customer_name,
                {$customerPhoneExpr} AS customer_phone,
                SUM(COALESCE(o.{$orderTotal}, 0)) AS revenue
            ")
            ->groupByRaw("{$customerCodeExpr}, {$customerNameExpr}, {$customerPhoneExpr}")
            ->orderByDesc('revenue')
            ->get()
            ->map(function ($row) {
                $revenue = (float) $row->revenue;

                return [
                    'customer_code' => (string) $row->customer_code,
                    'customer_name' => (string) $row->customer_name,
                    'revenue' => $revenue,
                    'return_value' => 0,
                    'net_revenue' => $revenue,
                ];
            })
            ->values();

        $totalRevenue = (float) $rows->sum('revenue');
        $totalReturn = (float) $rows->sum('return_value');
        $totalNet = (float) $rows->sum('net_revenue');

        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL Khách hàng: ' . $rows->count(),
                'customer_name' => '',
                'revenue' => $totalRevenue,
                'return_value' => $totalReturn,
                'net_revenue' => $totalNet,
            ],
            'rows' => $rows->all(),
            'chart' => $rows
                ->take(10)
                ->map(fn ($row) => [
                    'label' => $row['customer_name'],
                    'value' => $row['net_revenue'],
                ])
                ->all(),
        ];
    }

    private function profitReport(Carbon $from, Carbon $to, string $customerKeyword): array
    {
        if (
            !Schema::hasTable('orders') ||
            !Schema::hasTable('order_items')
        ) {
            return $this->emptyProfitReport();
        }

        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $orderCustomerId = $this->column('orders', ['customer_id']);
        $orderCustomerName = $this->column('orders', ['customer_name', 'receiver_name']);
        $orderCustomerPhone = $this->column('orders', ['customer_phone', 'receiver_phone']);

        $itemOrderId = $this->column('order_items', ['order_id']);
        $itemQuantity = $this->column('order_items', ['quantity', 'qty']);
        $itemRevenue = $this->column('order_items', [
            'total_price',
            'line_total',
            'total',
            'amount',
        ]);
        $itemPrice = $this->column('order_items', ['selling_price', 'price', 'unit_price']);
        $itemProductId = $this->column('order_items', ['product_id']);

        if (!$orderDate || !$itemOrderId || !$itemQuantity) {
            return $this->emptyProfitReport();
        }

        $query = DB::table('orders as o')
            ->join('order_items as oi', "oi.{$itemOrderId}", '=', 'o.id')
            ->whereBetween("o.{$orderDate}", [
                $from->copy()->startOfDay(),
                $to->copy()->endOfDay(),
            ]);

        [$customerCodeExpr, $customerNameExpr, $customerPhoneExpr] =
            $this->attachCustomerExpressions(
                $query,
                $orderCustomerId,
                $orderCustomerName,
                $orderCustomerPhone
            );

        $costExpression = '0';

        if (
            $itemProductId &&
            Schema::hasTable('products') &&
            Schema::hasColumn('products', 'id')
        ) {
            $productCost = $this->column('products', [
                'cost_price',
                'purchase_price',
                'import_price',
                'cost',
                'original_price',
            ]);

            if ($productCost) {
                $query->leftJoin('products as p', "p.id", '=', "oi.{$itemProductId}");
                $costExpression = "COALESCE(p.{$productCost}, 0) * COALESCE(oi.{$itemQuantity}, 0)";
            }
        }

        if ($itemRevenue) {
            $revenueExpression = "COALESCE(oi.{$itemRevenue}, 0)";
        } elseif ($itemPrice) {
            $revenueExpression = "COALESCE(oi.{$itemPrice}, 0) * COALESCE(oi.{$itemQuantity}, 0)";
        } else {
            $revenueExpression = '0';
        }

        $this->applyCustomerKeyword(
            $query,
            $customerKeyword,
            $customerCodeExpr,
            $customerNameExpr,
            $customerPhoneExpr
        );

        $rows = $query
            ->selectRaw("
                {$customerCodeExpr} AS customer_code,
                {$customerNameExpr} AS customer_name,
                SUM({$revenueExpression}) AS revenue,
                SUM({$costExpression}) AS cost
            ")
            ->groupByRaw("{$customerCodeExpr}, {$customerNameExpr}")
            ->get()
            ->map(function ($row) {
                $revenue = (float) $row->revenue;
                $cost = (float) $row->cost;

                return [
                    'customer_code' => (string) $row->customer_code,
                    'customer_name' => (string) $row->customer_name,
                    'revenue' => $revenue,
                    'cost' => $cost,
                    'profit' => $revenue - $cost,
                ];
            })
            ->sortByDesc('profit')
            ->values();

        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'cost', 'label' => 'Giá vốn', 'type' => 'money'],
                ['key' => 'profit', 'label' => 'Lợi nhuận', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL Khách hàng: ' . $rows->count(),
                'customer_name' => '',
                'revenue' => (float) $rows->sum('revenue'),
                'cost' => (float) $rows->sum('cost'),
                'profit' => (float) $rows->sum('profit'),
            ],
            'rows' => $rows->all(),
            'chart' => $rows
                ->take(10)
                ->map(fn ($row) => [
                    'label' => $row['customer_name'],
                    'value' => $row['profit'],
                ])
                ->all(),
        ];
    }

    private function debtReport(Carbon $from, Carbon $to, string $customerKeyword): array
    {
        if (!Schema::hasTable('orders')) {
            return $this->emptyDebtReport();
        }

        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $orderCustomerId = $this->column('orders', ['customer_id']);
        $orderCustomerName = $this->column('orders', ['customer_name', 'receiver_name']);
        $orderCustomerPhone = $this->column('orders', ['customer_phone', 'receiver_phone']);

        $debtColumn = $this->column('orders', ['debt_amount', 'remaining_amount', 'amount_due']);
        $needPayColumn = $this->column('orders', [
            'customer_need_pay',
            'total_amount',
            'grand_total',
            'final_total',
        ]);
        $paidColumn = $this->column('orders', ['paid_amount', 'amount_paid', 'received_amount']);

        if (!$orderDate) {
            return $this->emptyDebtReport();
        }

        if ($debtColumn) {
            $debtExpression = "COALESCE(o.{$debtColumn}, 0)";
        } elseif ($needPayColumn && $paidColumn) {
            $debtExpression = $this->positiveDifferenceExpression(
                "COALESCE(o.{$needPayColumn}, 0)",
                "COALESCE(o.{$paidColumn}, 0)"
            );
        } else {
            $debtExpression = '0';
        }

        $query = DB::table('orders as o')
            ->whereBetween("o.{$orderDate}", [
                $from->copy()->startOfDay(),
                $to->copy()->endOfDay(),
            ]);

        [$customerCodeExpr, $customerNameExpr, $customerPhoneExpr] =
            $this->attachCustomerExpressions(
                $query,
                $orderCustomerId,
                $orderCustomerName,
                $orderCustomerPhone
            );

        $this->applyCustomerKeyword(
            $query,
            $customerKeyword,
            $customerCodeExpr,
            $customerNameExpr,
            $customerPhoneExpr
        );

        $rows = $query
            ->selectRaw("
                {$customerCodeExpr} AS customer_code,
                {$customerNameExpr} AS customer_name,
                SUM({$debtExpression}) AS debt
            ")
            ->groupByRaw("{$customerCodeExpr}, {$customerNameExpr}")
            ->orderByDesc('debt')
            ->get()
            ->map(fn ($row) => [
                'customer_code' => (string) $row->customer_code,
                'customer_name' => (string) $row->customer_name,
                'debt' => (float) $row->debt,
            ])
            ->values();

        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'debt', 'label' => 'Công nợ', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL Khách hàng: ' . $rows->count(),
                'customer_name' => '',
                'debt' => (float) $rows->sum('debt'),
            ],
            'rows' => $rows->all(),
            'chart' => $rows
                ->take(10)
                ->map(fn ($row) => [
                    'label' => $row['customer_name'],
                    'value' => $row['debt'],
                ])
                ->all(),
        ];
    }

    private function itemsByCustomerReport(
        Carbon $from,
        Carbon $to,
        string $customerKeyword
    ): array {
        if (
            !Schema::hasTable('orders') ||
            !Schema::hasTable('order_items')
        ) {
            return $this->emptyItemsReport();
        }

        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $orderCustomerId = $this->column('orders', ['customer_id']);
        $orderCustomerName = $this->column('orders', ['customer_name', 'receiver_name']);
        $orderCustomerPhone = $this->column('orders', ['customer_phone', 'receiver_phone']);

        $itemOrderId = $this->column('order_items', ['order_id']);
        $itemProductId = $this->column('order_items', ['product_id']);
        $itemQuantity = $this->column('order_items', ['quantity', 'qty']);
        $itemTotal = $this->column('order_items', ['total_price', 'line_total', 'total', 'amount']);
        $itemPrice = $this->column('order_items', ['selling_price', 'price', 'unit_price']);

        if (
            !$orderDate ||
            !$itemOrderId ||
            !$itemProductId ||
            !$itemQuantity ||
            !Schema::hasTable('products')
        ) {
            return $this->emptyItemsReport();
        }

        $productName = $this->column('products', ['name', 'product_name', 'title']);
        $productCode = $this->column('products', ['code', 'product_code', 'sku']);

        if (!$productName) {
            return $this->emptyItemsReport();
        }

        $query = DB::table('orders as o')
            ->join('order_items as oi', "oi.{$itemOrderId}", '=', 'o.id')
            ->leftJoin('products as p', 'p.id', '=', "oi.{$itemProductId}")
            ->whereBetween("o.{$orderDate}", [
                $from->copy()->startOfDay(),
                $to->copy()->endOfDay(),
            ]);

        [$customerCodeExpr, $customerNameExpr, $customerPhoneExpr] =
            $this->attachCustomerExpressions(
                $query,
                $orderCustomerId,
                $orderCustomerName,
                $orderCustomerPhone
            );

        $productCodeExpr = $productCode
            ? "COALESCE(p.{$productCode}, '')"
            : $this->prefixedCodeExpression('SP', 'p.id');

        if ($itemTotal) {
            $revenueExpr = "COALESCE(oi.{$itemTotal}, 0)";
        } elseif ($itemPrice) {
            $revenueExpr = "COALESCE(oi.{$itemPrice}, 0) * COALESCE(oi.{$itemQuantity}, 0)";
        } else {
            $revenueExpr = '0';
        }

        $this->applyCustomerKeyword(
            $query,
            $customerKeyword,
            $customerCodeExpr,
            $customerNameExpr,
            $customerPhoneExpr
        );

        $rows = $query
            ->selectRaw("
                {$customerCodeExpr} AS customer_code,
                {$customerNameExpr} AS customer_name,
                {$productCodeExpr} AS product_code,
                COALESCE(p.{$productName}, '') AS product_name,
                SUM(COALESCE(oi.{$itemQuantity}, 0)) AS quantity,
                SUM({$revenueExpr}) AS revenue
            ")
            ->groupByRaw("
                {$customerCodeExpr},
                {$customerNameExpr},
                {$productCodeExpr},
                COALESCE(p.{$productName}, '')
            ")
            ->orderByDesc('revenue')
            ->get()
            ->map(fn ($row) => [
                'customer_code' => (string) $row->customer_code,
                'customer_name' => (string) $row->customer_name,
                'product_code' => (string) $row->product_code,
                'product_name' => (string) $row->product_name,
                'quantity' => (float) $row->quantity,
                'revenue' => (float) $row->revenue,
            ])
            ->values();

        $chartRows = $rows
            ->groupBy('customer_name')
            ->map(fn ($group, $name) => [
                'label' => $name,
                'value' => (float) $group->sum('revenue'),
            ])
            ->sortByDesc('value')
            ->take(10)
            ->values()
            ->all();

        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'product_code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'product_name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'quantity', 'label' => 'SL bán', 'type' => 'number'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL dòng: ' . $rows->count(),
                'customer_name' => '',
                'product_code' => '',
                'product_name' => '',
                'quantity' => (float) $rows->sum('quantity'),
                'revenue' => (float) $rows->sum('revenue'),
            ],
            'rows' => $rows->all(),
            'chart' => $chartRows,
        ];
    }

    private function attachCustomerExpressions(
        $query,
        ?string $orderCustomerId,
        ?string $orderCustomerName,
        ?string $orderCustomerPhone
    ): array {
        $customerIdExpression = $orderCustomerId
            ? "o.{$orderCustomerId}"
            : '0';

        $generatedCustomerCode = $this->prefixedCodeExpression(
            'KH',
            $customerIdExpression
        );

        $customerCodeExpr = $generatedCustomerCode;
        $customerNameExpr = $orderCustomerName
            ? "COALESCE(o.{$orderCustomerName}, 'Khách lẻ')"
            : "'Khách lẻ'";
        $customerPhoneExpr = $orderCustomerPhone
            ? "COALESCE(o.{$orderCustomerPhone}, '')"
            : "''";

        if (
            $orderCustomerId &&
            Schema::hasTable('customers') &&
            Schema::hasColumn('customers', 'id')
        ) {
            $query->leftJoin('customers as c', 'c.id', '=', "o.{$orderCustomerId}");

            $customerCode = $this->column('customers', [
                'code',
                'customer_code',
                'customerCode',
            ]);
            $customerName = $this->column('customers', [
                'name',
                'customer_name',
                'full_name',
            ]);
            $customerPhone = $this->column('customers', [
                'phone',
                'phone_number',
                'mobile',
            ]);

            if ($customerCode) {
                $customerCodeExpr = "COALESCE(c.{$customerCode}, {$generatedCustomerCode})";
            }

            if ($customerName) {
                $fallbackName = $orderCustomerName
                    ? "o.{$orderCustomerName}"
                    : "'Khách lẻ'";

                $customerNameExpr = "COALESCE(c.{$customerName}, {$fallbackName}, 'Khách lẻ')";
            }

            if ($customerPhone) {
                $fallbackPhone = $orderCustomerPhone
                    ? "o.{$orderCustomerPhone}"
                    : "''";

                $customerPhoneExpr = "COALESCE(c.{$customerPhone}, {$fallbackPhone}, '')";
            }
        }

        return [
            $customerCodeExpr,
            $customerNameExpr,
            $customerPhoneExpr,
        ];
    }

    private function prefixedCodeExpression(
        string $prefix,
        string $idExpression,
        int $length = 6
    ): string {
        $driver = DB::connection()->getDriverName();
        $safePrefix = str_replace("'", "''", $prefix);

        return match ($driver) {
            'sqlite' => "('{$safePrefix}' || printf('%0{$length}d', COALESCE({$idExpression}, 0)))",
            'pgsql' => "('{$safePrefix}' || LPAD(CAST(COALESCE({$idExpression}, 0) AS TEXT), {$length}, '0'))",
            'sqlsrv' => "CONCAT('{$safePrefix}', RIGHT(REPLICATE('0', {$length}) + CAST(COALESCE({$idExpression}, 0) AS VARCHAR({$length})), {$length}))",
            default => "CONCAT('{$safePrefix}', LPAD(CAST(COALESCE({$idExpression}, 0) AS CHAR), {$length}, '0'))",
        };
    }

    private function positiveDifferenceExpression(
        string $leftExpression,
        string $rightExpression
    ): string {
        $difference = "({$leftExpression} - {$rightExpression})";

        return "CASE WHEN {$difference} > 0 THEN {$difference} ELSE 0 END";
    }

    private function applyCustomerKeyword(
        $query,
        string $keyword,
        string $codeExpr,
        string $nameExpr,
        string $phoneExpr
    ): void {
        if ($keyword === '') {
            return;
        }

        $like = '%' . $keyword . '%';

        $query->where(function ($subQuery) use (
            $like,
            $codeExpr,
            $nameExpr,
            $phoneExpr
        ) {
            $subQuery
                ->whereRaw("{$codeExpr} LIKE ?", [$like])
                ->orWhereRaw("{$nameExpr} LIKE ?", [$like])
                ->orWhereRaw("{$phoneExpr} LIKE ?", [$like]);
        });
    }

    private function resolveRange(Request $request): array
    {
        $mode = $request->get('time_mode', 'preset');

        if ($mode === 'custom') {
            $fromText = $request->get('from');
            $toText = $request->get('to');

            try {
                $from = Carbon::createFromFormat('Y-m-d', $fromText)->startOfDay();
                $to = Carbon::createFromFormat('Y-m-d', $toText)->endOfDay();

                if ($from->greaterThan($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }

                return [
                    $from,
                    $to,
                    'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
                ];
            } catch (\Throwable $e) {
                // Chuyển xuống mặc định tuần này.
            }
        }

        $preset = $request->get('preset', 'this_week');
        $today = now();

        [$from, $to] = match ($preset) {
            'today' => [$today->copy()->startOfDay(), $today->copy()->endOfDay()],
            'yesterday' => [
                $today->copy()->subDay()->startOfDay(),
                $today->copy()->subDay()->endOfDay(),
            ],
            'last_week' => [
                $today->copy()->subWeek()->startOfWeek(),
                $today->copy()->subWeek()->endOfWeek(),
            ],
            'last_7_days' => [
                $today->copy()->subDays(6)->startOfDay(),
                $today->copy()->endOfDay(),
            ],
            'this_month' => [
                $today->copy()->startOfMonth(),
                $today->copy()->endOfMonth(),
            ],
            'last_month' => [
                $today->copy()->subMonthNoOverflow()->startOfMonth(),
                $today->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            'last_30_days' => [
                $today->copy()->subDays(29)->startOfDay(),
                $today->copy()->endOfDay(),
            ],
            'this_quarter' => [
                $today->copy()->firstOfQuarter()->startOfDay(),
                $today->copy()->lastOfQuarter()->endOfDay(),
            ],
            'last_quarter' => [
                $today->copy()->subQuarter()->firstOfQuarter()->startOfDay(),
                $today->copy()->subQuarter()->lastOfQuarter()->endOfDay(),
            ],
            'this_year' => [
                $today->copy()->startOfYear(),
                $today->copy()->endOfYear(),
            ],
            'last_year' => [
                $today->copy()->subYear()->startOfYear(),
                $today->copy()->subYear()->endOfYear(),
            ],
            default => [
                $today->copy()->startOfWeek(),
                $today->copy()->endOfWeek(),
            ],
        };

        return [
            $from,
            $to,
            'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
        ];
    }

    private function reportTitle(string $interest): string
    {
        return match ($interest) {
            'profit' => 'Báo cáo lợi nhuận theo khách hàng',
            'debt' => 'Báo cáo công nợ theo khách hàng',
            'items' => 'Báo cáo hàng bán theo khách hàng',
            default => 'Báo cáo bán hàng theo khách hàng',
        };
    }

    private function chartTitle(string $interest): string
    {
        return match ($interest) {
            'profit' => 'Top 10 khách hàng mang lại lợi nhuận cao nhất',
            'debt' => 'Top 10 khách hàng có công nợ cao nhất',
            'items' => 'Top 10 khách hàng mua nhiều nhất',
            default => 'Top 10 khách hàng mua nhiều nhất (đã trừ trả hàng)',
        };
    }

    private function column(string $table, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            if (Schema::hasColumn($table, $candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function emptySalesReport(): array
    {
        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL Khách hàng: 0',
                'customer_name' => '',
                'revenue' => 0,
                'return_value' => 0,
                'net_revenue' => 0,
            ],
            'rows' => [],
            'chart' => [],
        ];
    }

    private function emptyProfitReport(): array
    {
        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'cost', 'label' => 'Giá vốn', 'type' => 'money'],
                ['key' => 'profit', 'label' => 'Lợi nhuận', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL Khách hàng: 0',
                'customer_name' => '',
                'revenue' => 0,
                'cost' => 0,
                'profit' => 0,
            ],
            'rows' => [],
            'chart' => [],
        ];
    }

    private function emptyDebtReport(): array
    {
        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'debt', 'label' => 'Công nợ', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL Khách hàng: 0',
                'customer_name' => '',
                'debt' => 0,
            ],
            'rows' => [],
            'chart' => [],
        ];
    }

    private function emptyItemsReport(): array
    {
        return [
            'columns' => [
                ['key' => 'customer_code', 'label' => 'Mã KH', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'product_code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'product_name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'quantity', 'label' => 'SL bán', 'type' => 'number'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
            ],
            'summary' => [
                'customer_code' => 'SL dòng: 0',
                'customer_name' => '',
                'product_code' => '',
                'product_name' => '',
                'quantity' => 0,
                'revenue' => 0,
            ],
            'rows' => [],
            'chart' => [],
        ];
    }
}
