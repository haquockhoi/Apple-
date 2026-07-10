<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function endOfDay(Request $request)
    {
        $date = $request->get('date', Carbon::now()->format('Y-m-d'));
        $display = $request->get('display', 'vertical');

        return view('admin.reports.end-of-day', compact('date', 'display'));
    }

    private function col(string $table, array $columns): ?string
    {
        if (!Schema::hasTable($table)) {
            return null;
        }

        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }

    private function rowValue(object $row, ?string $column, mixed $default = null): mixed
    {
        if (!$column || !property_exists($row, $column) || $row->{$column} === null) {
            return $default;
        }

        return $row->{$column};
    }

    public function endOfDayData(Request $request)
    {
        $interest = $request->get('interest', 'sales');
        $display = $request->get('display', 'vertical');
        $dateText = $request->get('date', now()->format('d/m/Y'));

        try {
            $date = Carbon::createFromFormat('d/m/Y', $dateText)->format('Y-m-d');
        } catch (\Throwable) {
            $date = now()->format('Y-m-d');
            $dateText = now()->format('d/m/Y');
        }

        $names = [
            'sales' => 'bán hàng',
            'orders' => 'đặt hàng',
            'products' => 'hàng hóa',
            'customers' => 'khách hàng',
            'employees' => 'nhân viên',
            'finance' => 'tài chính',
        ];

        /*
         * Báo cáo cuối ngày:
         * - sales và orders đều lấy từ bảng orders.
         * - invoices chỉ dùng khi hệ thống thật sự có nghiệp vụ hóa đơn riêng.
         */
        $table = in_array($interest, ['sales', 'orders'], true) && Schema::hasTable('orders')
            ? 'orders'
            : 'invoices';

        $total = 0;
        $quantity = 0;
        $count = 0;

        if (Schema::hasTable($table)) {
            if ($table === 'orders') {
                $dateCol = $this->col('orders', ['order_date', 'created_at', 'date']);
                $moneyCol = $this->col('orders', [
                    'customer_need_pay',
                    'total_amount',
                    'grand_total',
                    'final_total',
                    'total',
                    'amount',
                    'paid_amount',
                ]);
                $customerNameCol = $this->col('orders', ['customer_name', 'receiver_name']);
                $customerPhoneCol = $this->col('orders', ['customer_phone', 'receiver_phone']);
                $userIdCol = $this->col('orders', ['user_id', 'employee_id', 'staff_id']);
                $statusCol = $this->col('orders', ['status']);
                $paymentCol = $this->col('orders', ['payment_method', 'payment_type']);
                $saleMethodCol = $this->col('orders', ['sale_type', 'sale_method', 'delivery_method', 'shipping_method']);

                $query = DB::table('orders');

                if ($dateCol) {
                    $query->whereDate($dateCol, $date);
                }

                if ($statusCol) {
                    $query->whereRaw(
                        "LOWER(COALESCE({$statusCol}, '')) NOT IN (?, ?, ?, ?, ?)",
                        ['cancelled', 'canceled', 'cancel', 'đã hủy', 'hủy']
                    );
                }

                if ($request->filled('customer') && ($customerNameCol || $customerPhoneCol)) {
                    $keyword = trim((string) $request->customer);
                    $query->where(function ($builder) use ($keyword, $customerNameCol, $customerPhoneCol) {
                        if ($customerNameCol) {
                            $builder->where($customerNameCol, 'like', '%' . $keyword . '%');
                        }

                        if ($customerPhoneCol) {
                            $method = $customerNameCol ? 'orWhere' : 'where';
                            $builder->{$method}($customerPhoneCol, 'like', '%' . $keyword . '%');
                        }
                    });
                }

                if ($request->filled('employee') && $userIdCol && is_numeric($request->employee)) {
                    $query->where($userIdCol, $request->employee);
                }

                if ($request->filled('creator') && $userIdCol && is_numeric($request->creator)) {
                    $query->where($userIdCol, $request->creator);
                }

                if ($request->filled('payment') && $paymentCol) {
                    $query->where($paymentCol, 'like', '%' . $request->payment . '%');
                }

                if ($request->filled('sale_method') && $saleMethodCol) {
                    $query->where($saleMethodCol, 'like', '%' . $request->sale_method . '%');
                }

                $rows = $query->get();
                $count = $rows->count();
                $total = $moneyCol ? (float) $rows->sum($moneyCol) : 0;

                $orderIds = $rows->pluck('id')->filter()->values();

                if (Schema::hasTable('order_items') && $orderIds->isNotEmpty()) {
                    $qtyCol = $this->col('order_items', ['quantity', 'qty']);
                    $orderIdCol = $this->col('order_items', ['order_id']);

                    if ($qtyCol && $orderIdCol) {
                        $quantity = (float) DB::table('order_items')
                            ->whereIn($orderIdCol, $orderIds)
                            ->sum($qtyCol);
                    }
                }
            } else {
                $dateCol = $this->col($table, ['invoice_date', 'sale_date', 'date', 'created_at']);
                $moneyCol = $this->col($table, ['total_amount', 'grand_total', 'final_total', 'total', 'amount', 'paid_amount']);
                $customerCol = $this->col($table, ['customer_name', 'customer_phone', 'customer_code']);
                $employeeCol = $this->col($table, ['employee_name', 'seller_name', 'staff_name']);
                $creatorCol = $this->col($table, ['created_by_name', 'creator_name', 'user_name']);
                $paymentCol = $this->col($table, ['payment_method', 'payment_type']);
                $saleMethodCol = $this->col($table, ['sale_method', 'delivery_method', 'shipping_method']);

                $query = DB::table($table);

                if ($dateCol) {
                    $query->whereDate($dateCol, $date);
                }

                if ($request->filled('customer') && $customerCol) {
                    $query->where($customerCol, 'like', '%' . $request->customer . '%');
                }

                if ($request->filled('employee') && $employeeCol) {
                    $query->where($employeeCol, 'like', '%' . $request->employee . '%');
                }

                if ($request->filled('creator') && $creatorCol) {
                    $query->where($creatorCol, 'like', '%' . $request->creator . '%');
                }

                if ($request->filled('payment') && $paymentCol) {
                    $query->where($paymentCol, 'like', '%' . $request->payment . '%');
                }

                if ($request->filled('sale_method') && $saleMethodCol) {
                    $query->where($saleMethodCol, 'like', '%' . $request->sale_method . '%');
                }

                $rows = $query->get();
                $count = $rows->count();
                $total = $moneyCol ? (float) $rows->sum($moneyCol) : 0;
                $quantity = $count;
            }

            if ($quantity <= 0) {
                $quantity = $count;
            }
        }

        return response()->json([
            'ok' => true,
            'title' => 'Báo cáo cuối ngày về ' . ($names[$interest] ?? 'bán hàng'),
            'date' => $dateText,
            'display' => $display,
            'interest' => $interest,
            'total' => $total,
            'quantity' => $quantity,
            'count' => $count,
        ]);
    }

    public function endDayData(Request $request)
    {
        return $this->endOfDayData($request);
    }

    public function salesReport()
    {
        return view('admin.reports.sales');
    }

    public function salesReportData(Request $request)
    {
        return response()->json($this->buildSalesReportPayload($request));
    }

    public function salesReportExport(Request $request)
    {
        $payload = $this->buildSalesReportPayload($request);
        $columns = $payload['columns'];
        $rows = $payload['rows'];
        $summary = $payload['summary'];

        $html = '<html><head><meta charset="UTF-8"></head><body>';
        $html .= '<h2>' . e($payload['title']) . '</h2>';
        $html .= '<p>' . e($payload['range_label']) . '</p>';
        $html .= '<table border="1"><thead><tr>';

        foreach ($columns as $column) {
            $html .= '<th>' . e($column['label']) . '</th>';
        }

        $html .= '</tr></thead><tbody><tr style="font-weight:bold;background:#fff7d6">';

        foreach ($columns as $column) {
            $key = $column['key'];
            $value = $summary[$key] ?? '';
            $html .= '<td>' . e($this->formatExportValue($value, $column['type'] ?? 'text')) . '</td>';
        }

        $html .= '</tr>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($columns as $column) {
                $key = $column['key'];
                $value = $row[$key] ?? '';
                $html .= '<td>' . e($this->formatExportValue($value, $column['type'] ?? 'text')) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        $filename = 'BaoCaoBanHang_' . now()->format('Ymd_His') . '.xls';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
        ]);
    }

    private function formatExportValue(mixed $value, string $type): string
    {
        if ($type === 'money') {
            return number_format((float) $value, 0, ',', '.');
        }

        if ($type === 'number') {
            return number_format((float) $value, 0, ',', '.');
        }

        return (string) $value;
    }

    private function buildSalesReportPayload(Request $request): array
    {
        [$from, $to, $rangeLabel] = $this->resolveSalesRange($request);

        $interest = $request->get('interest', 'time');
        if (!in_array($interest, ['time', 'profit', 'discount', 'returns', 'employee'], true)) {
            $interest = 'time';
        }

        $display = $request->get('display', 'vertical');
        if (!in_array($display, ['vertical', 'horizontal'], true)) {
            $display = 'vertical';
        }

        $view = $request->get('view', 'chart');
        if (!in_array($view, ['chart', 'report'], true)) {
            $view = 'chart';
        }

        $empty = [
            'ok' => true,
            'view' => $view,
            'display' => $display,
            'interest' => $interest,
            'title' => $this->salesReportTitle($interest),
            'range_label' => $rangeLabel,
            'generated_at' => now()->format('d/m/Y H:i'),
            'branch' => 'Chi nhánh trung tâm',
            'columns' => $this->salesColumns($interest),
            'rows' => [],
            'summary' => $this->salesSummaryTemplate($interest),
            'chart' => [
                'title' => $this->salesChartTitle($interest, $request->get('range', 'this_week')),
                'labels' => [],
                'values' => [],
            ],
            'meta' => $this->salesReportMeta(),
        ];

        if (!Schema::hasTable('orders')) {
            return $empty;
        }

        $dateColumn = $this->col('orders', ['order_date', 'created_at']);
        if (!$dateColumn) {
            return $empty;
        }

        $customerNameColumn = $this->col('orders', ['customer_name']);
        $customerPhoneColumn = $this->col('orders', ['customer_phone']);
        $userIdColumn = $this->col('orders', ['user_id', 'employee_id', 'staff_id']);
        $statusColumn = $this->col('orders', ['status']);
        $paymentColumn = $this->col('orders', ['payment_method', 'payment_type']);
        $saleTypeColumn = $this->col('orders', ['sale_type', 'sales_channel', 'channel']);

        $query = DB::table('orders')
            ->whereDate($dateColumn, '>=', $from->format('Y-m-d'))
            ->whereDate($dateColumn, '<=', $to->format('Y-m-d'));

        if ($statusColumn) {
            $query->whereRaw(
                "LOWER(COALESCE({$statusColumn}, '')) NOT IN (?, ?, ?, ?, ?)",
                ['cancelled', 'canceled', 'cancel', 'đã hủy', 'hủy']
            );
        }

        if ($request->filled('customer') && ($customerNameColumn || $customerPhoneColumn)) {
            $keyword = trim((string) $request->get('customer'));
            $query->where(function ($builder) use ($keyword, $customerNameColumn, $customerPhoneColumn) {
                if ($customerNameColumn) {
                    $builder->where($customerNameColumn, 'like', '%' . $keyword . '%');
                }
                if ($customerPhoneColumn) {
                    $method = $customerNameColumn ? 'orWhere' : 'where';
                    $builder->{$method}($customerPhoneColumn, 'like', '%' . $keyword . '%');
                }
            });
        }

        if ($request->filled('employee') && $userIdColumn) {
            $query->where($userIdColumn, $request->get('employee'));
        }

        if ($request->filled('payment') && $paymentColumn) {
            $query->where($paymentColumn, $request->get('payment'));
        }

        if ($request->filled('channel') && $saleTypeColumn) {
            $query->where($saleTypeColumn, $request->get('channel'));
        }

        $orders = $query->orderBy($dateColumn)->get();

        $deliveryMode = $request->get('delivery_mode', '');
        if (in_array($deliveryMode, ['pickup', 'delivery'], true)) {
            $orders = $orders->filter(function ($order) use ($deliveryMode, $saleTypeColumn) {
                $isDelivery = $this->isDeliveryOrder($order, $saleTypeColumn);
                return $deliveryMode === 'delivery' ? $isDelivery : !$isDelivery;
            })->values();
        }

        $orderIds = $orders->pluck('id')->filter()->values();
        $itemMetrics = $this->orderItemMetrics($orderIds);
        $userNames = $this->userNameMap();

        $groups = [];
        $orderDateMap = [];
        $orderEmployeeMap = [];

        foreach ($orders as $order) {
            $date = $this->safeCarbon($this->rowValue($order, $dateColumn), $from);
            $dateKey = $date->format('Y-m-d');
            $employeeId = (string) $this->rowValue($order, $userIdColumn, '');
            $employeeName = $employeeId !== ''
                ? ($userNames[$employeeId] ?? ('Nhân viên #' . $employeeId))
                : 'Không xác định';

            $groupKey = $interest === 'employee' ? ('employee:' . $employeeId) : $dateKey;
            $groupLabel = $interest === 'employee' ? $employeeName : $date->format('d/m/Y');

            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = $this->newSalesGroup($groupLabel, $dateKey);
            }

            $gross = (float) $this->rowValue($order, $this->col('orders', ['total_amount', 'grand_total', 'total']), 0);
            $discount = (float) $this->rowValue($order, $this->col('orders', ['discount_amount', 'discount']), 0);
            $net = (float) $this->rowValue(
                $order,
                $this->col('orders', ['customer_need_pay', 'final_total', 'paid_amount']),
                max(0, $gross - $discount)
            );

            $metrics = $itemMetrics[(string) $order->id] ?? ['quantity' => 0, 'cost' => 0];

            $groups[$groupKey]['order_count']++;
            $groups[$groupKey]['quantity'] += (float) $metrics['quantity'];
            $groups[$groupKey]['revenue'] += $gross;
            $groups[$groupKey]['discount'] += $discount;
            $groups[$groupKey]['net_revenue'] += $net;
            $groups[$groupKey]['cost'] += (float) $metrics['cost'];

            $orderDateMap[(string) $order->id] = $dateKey;
            $orderEmployeeMap[(string) $order->id] = $groupKey;
        }

        $this->applyReturnsToGroups($groups, $interest, $orderDateMap, $orderEmployeeMap, $from, $to);

        foreach ($groups as &$group) {
            $group['net_revenue'] = max(0, $group['net_revenue'] - $group['return_value']);
            $group['profit'] = $group['net_revenue'] - $group['cost'];
        }
        unset($group);

        $rows = array_values($groups);

        usort($rows, function (array $a, array $b) use ($interest) {
            if ($interest === 'employee') {
                return $b['net_revenue'] <=> $a['net_revenue'];
            }
            return strcmp($b['sort_key'], $a['sort_key']);
        });

        $summary = $this->salesSummaryTemplate($interest);
        foreach ($rows as $row) {
            foreach ($summary as $key => $value) {
                if ($key === 'label') {
                    continue;
                }
                $summary[$key] += (float) ($row[$key] ?? 0);
            }
        }

        $columns = $this->salesColumns($interest);
        $chartRows = $rows;
        if ($interest !== 'employee') {
            usort($chartRows, fn (array $a, array $b) => strcmp($a['sort_key'], $b['sort_key']));
        }

        $chartValueKey = match ($interest) {
            'profit' => 'profit',
            'discount' => 'discount',
            'returns' => 'return_value',
            default => 'net_revenue',
        };

        return [
            'ok' => true,
            'view' => $view,
            'display' => $display,
            'interest' => $interest,
            'title' => $this->salesReportTitle($interest),
            'range_label' => $rangeLabel,
            'generated_at' => now()->format('d/m/Y H:i'),
            'branch' => 'Chi nhánh trung tâm',
            'columns' => $columns,
            'rows' => $rows,
            'summary' => $summary,
            'chart' => [
                'title' => $this->salesChartTitle($interest, $request->get('range', 'this_week')),
                'labels' => array_map(fn (array $row) => $row['label'], $chartRows),
                'values' => array_map(fn (array $row) => (float) ($row[$chartValueKey] ?? 0), $chartRows),
            ],
            'meta' => $this->salesReportMeta(),
        ];
    }

    private function newSalesGroup(string $label, string $sortKey): array
    {
        return [
            'label' => $label,
            'sort_key' => $sortKey,
            'order_count' => 0,
            'quantity' => 0,
            'revenue' => 0,
            'discount' => 0,
            'return_count' => 0,
            'return_value' => 0,
            'net_revenue' => 0,
            'cost' => 0,
            'profit' => 0,
        ];
    }

    private function orderItemMetrics(Collection $orderIds): array
    {
        if ($orderIds->isEmpty() || !Schema::hasTable('order_items')) {
            return [];
        }

        $orderIdColumn = $this->col('order_items', ['order_id']);
        $productIdColumn = $this->col('order_items', ['product_id']);
        $quantityColumn = $this->col('order_items', ['quantity', 'qty']);

        if (!$orderIdColumn) {
            return [];
        }

        $productCosts = [];
        if ($productIdColumn && Schema::hasTable('products')) {
            $costColumn = $this->col('products', [
                'cost_price', 'purchase_price', 'import_price', 'capital_price', 'cost', 'price_cost',
            ]);

            if ($costColumn) {
                $productCosts = DB::table('products')
                    ->pluck($costColumn, 'id')
                    ->mapWithKeys(fn ($value, $key) => [(string) $key => (float) $value])
                    ->all();
            }
        }

        $result = [];
        $items = DB::table('order_items')->whereIn($orderIdColumn, $orderIds)->get();

        foreach ($items as $item) {
            $orderId = (string) $this->rowValue($item, $orderIdColumn, '');
            if ($orderId === '') {
                continue;
            }

            $quantity = (float) $this->rowValue($item, $quantityColumn, 0);
            $productId = (string) $this->rowValue($item, $productIdColumn, '');
            $cost = ($productCosts[$productId] ?? 0) * $quantity;

            $result[$orderId] ??= ['quantity' => 0, 'cost' => 0];
            $result[$orderId]['quantity'] += $quantity;
            $result[$orderId]['cost'] += $cost;
        }

        return $result;
    }

    private function applyReturnsToGroups(
        array &$groups,
        string $interest,
        array $orderDateMap,
        array $orderEmployeeMap,
        Carbon $from,
        Carbon $to
    ): void {
        if (!Schema::hasTable('order_returns')) {
            return;
        }

        $dateColumn = $this->col('order_returns', ['return_date', 'created_at', 'date']);
        $orderIdColumn = $this->col('order_returns', ['order_id']);
        $amountColumn = $this->col('order_returns', [
            'return_amount', 'refund_amount', 'total_amount', 'amount', 'customer_refund',
        ]);

        if (!$dateColumn) {
            return;
        }

        $returns = DB::table('order_returns')
            ->whereDate($dateColumn, '>=', $from->format('Y-m-d'))
            ->whereDate($dateColumn, '<=', $to->format('Y-m-d'))
            ->get();

        $returnItemTotals = $this->returnItemTotals($returns->pluck('id')->filter()->values());

        foreach ($returns as $return) {
            $orderId = (string) $this->rowValue($return, $orderIdColumn, '');
            $date = $this->safeCarbon($this->rowValue($return, $dateColumn), $from);
            $dateKey = $date->format('Y-m-d');
            $groupKey = $interest === 'employee'
                ? ($orderEmployeeMap[$orderId] ?? 'employee:')
                : ($orderDateMap[$orderId] ?? $dateKey);

            $label = $interest === 'employee'
                ? ($groups[$groupKey]['label'] ?? 'Không xác định')
                : $date->format('d/m/Y');

            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = $this->newSalesGroup($label, $dateKey);
            }

            $amount = (float) $this->rowValue(
                $return,
                $amountColumn,
                $returnItemTotals[(string) $return->id] ?? 0
            );

            $groups[$groupKey]['return_count']++;
            $groups[$groupKey]['return_value'] += $amount;
        }
    }

    private function returnItemTotals(Collection $returnIds): array
    {
        if ($returnIds->isEmpty() || !Schema::hasTable('order_return_items')) {
            return [];
        }

        $returnIdColumn = $this->col('order_return_items', ['order_return_id', 'return_id']);
        $amountColumn = $this->col('order_return_items', ['total_price', 'return_amount', 'refund_amount', 'amount']);
        $quantityColumn = $this->col('order_return_items', ['quantity', 'qty']);
        $priceColumn = $this->col('order_return_items', ['selling_price', 'price', 'unit_price']);

        if (!$returnIdColumn) {
            return [];
        }

        $result = [];
        $items = DB::table('order_return_items')->whereIn($returnIdColumn, $returnIds)->get();

        foreach ($items as $item) {
            $returnId = (string) $this->rowValue($item, $returnIdColumn, '');
            if ($returnId === '') {
                continue;
            }

            $amount = $amountColumn
                ? (float) $this->rowValue($item, $amountColumn, 0)
                : ((float) $this->rowValue($item, $quantityColumn, 0)
                    * (float) $this->rowValue($item, $priceColumn, 0));

            $result[$returnId] = ($result[$returnId] ?? 0) + $amount;
        }

        return $result;
    }

    private function userNameMap(): array
    {
        if (!Schema::hasTable('users')) {
            return [];
        }

        $nameColumn = $this->col('users', ['name', 'full_name', 'username', 'email']);
        if (!$nameColumn) {
            return [];
        }

        return DB::table('users')
            ->pluck($nameColumn, 'id')
            ->mapWithKeys(fn ($value, $key) => [(string) $key => (string) $value])
            ->all();
    }

    private function salesReportMeta(): array
    {
        $employees = [];
        if (Schema::hasTable('users')) {
            $nameColumn = $this->col('users', ['name', 'full_name', 'username', 'email']);
            if ($nameColumn) {
                $employees = DB::table('users')
                    ->select('id', $nameColumn)
                    ->orderBy($nameColumn)
                    ->get()
                    ->map(fn ($row) => [
                        'id' => (string) $row->id,
                        'name' => (string) $row->{$nameColumn},
                    ])
                    ->values()
                    ->all();
            }
        }

        $channels = [];
        $saleTypeColumn = $this->col('orders', ['sale_type', 'sales_channel', 'channel']);
        if ($saleTypeColumn) {
            $channels = DB::table('orders')
                ->whereNotNull($saleTypeColumn)
                ->where($saleTypeColumn, '<>', '')
                ->distinct()
                ->orderBy($saleTypeColumn)
                ->pluck($saleTypeColumn)
                ->map(fn ($value) => ['value' => (string) $value, 'label' => (string) $value])
                ->values()
                ->all();
        }

        $payments = [];
        $paymentColumn = $this->col('orders', ['payment_method', 'payment_type']);
        if ($paymentColumn) {
            $payments = DB::table('orders')
                ->whereNotNull($paymentColumn)
                ->where($paymentColumn, '<>', '')
                ->distinct()
                ->orderBy($paymentColumn)
                ->pluck($paymentColumn)
                ->map(fn ($value) => ['value' => (string) $value, 'label' => (string) $value])
                ->values()
                ->all();
        }

        return [
            'employees' => $employees,
            'channels' => $channels,
            'payments' => $payments,
        ];
    }

    private function isDeliveryOrder(object $order, ?string $saleTypeColumn): bool
    {
        $saleType = mb_strtolower(trim((string) $this->rowValue($order, $saleTypeColumn, '')));
        $address = trim((string) $this->rowValue($order, $this->col('orders', ['receiver_address']), ''));
        $deliveryTime = trim((string) $this->rowValue($order, $this->col('orders', ['delivery_time']), ''));

        return $address !== ''
            || $deliveryTime !== ''
            || str_contains($saleType, 'giao')
            || str_contains($saleType, 'ship')
            || str_contains($saleType, 'delivery');
    }

    private function safeCarbon(mixed $value, Carbon $fallback): Carbon
    {
        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return $fallback->copy();
        }
    }

    private function resolveSalesRange(Request $request): array
    {
        $range = $request->get('range', 'this_week');
        $today = Carbon::today();

        if ($range === 'custom') {
            $from = $this->parseFlexibleDate($request->get('from'), $today);
            $to = $this->parseFlexibleDate($request->get('to'), $from);

            if ($from->gt($to)) {
                [$from, $to] = [$to, $from];
            }

            return [
                $from->startOfDay(),
                $to->endOfDay(),
                'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
            ];
        }

        [$from, $to] = match ($range) {
            'today' => [$today->copy(), $today->copy()],
            'yesterday' => [$today->copy()->subDay(), $today->copy()->subDay()],
            'last_week' => [
                $today->copy()->subWeek()->startOfWeek(Carbon::MONDAY),
                $today->copy()->subWeek()->endOfWeek(Carbon::SUNDAY),
            ],
            'last_7_days' => [$today->copy()->subDays(6), $today->copy()],
            'this_month' => [$today->copy()->startOfMonth(), $today->copy()],
            'last_month' => [
                $today->copy()->subMonthNoOverflow()->startOfMonth(),
                $today->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            'last_30_days' => [$today->copy()->subDays(29), $today->copy()],
            'this_quarter' => [$today->copy()->startOfQuarter(), $today->copy()],
            'last_quarter' => [
                $today->copy()->subQuarter()->startOfQuarter(),
                $today->copy()->subQuarter()->endOfQuarter(),
            ],
            'this_year' => [$today->copy()->startOfYear(), $today->copy()],
            'last_year' => [
                $today->copy()->subYear()->startOfYear(),
                $today->copy()->subYear()->endOfYear(),
            ],
            default => [$today->copy()->startOfWeek(Carbon::MONDAY), $today->copy()],
        };

        return [
            $from->startOfDay(),
            $to->endOfDay(),
            'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
        ];
    }

    private function parseFlexibleDate(mixed $value, Carbon $fallback): Carbon
    {
        if (!$value) {
            return $fallback->copy();
        }

        foreach (['d/m/Y', 'Y-m-d'] as $format) {
            try {
                return Carbon::createFromFormat($format, (string) $value);
            } catch (\Throwable) {
                // Try the next format.
            }
        }

        try {
            return Carbon::parse((string) $value);
        } catch (\Throwable) {
            return $fallback->copy();
        }
    }

    private function salesColumns(string $interest): array
    {
        return match ($interest) {
            'profit' => [
                ['key' => 'label', 'label' => 'Thời gian', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'cost', 'label' => 'Giá vốn', 'type' => 'money'],
                ['key' => 'profit', 'label' => 'Lợi nhuận', 'type' => 'money'],
            ],
            'discount' => [
                ['key' => 'label', 'label' => 'Thời gian', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Tổng tiền hàng', 'type' => 'money'],
                ['key' => 'discount', 'label' => 'Giảm giá HĐ', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ],
            'returns' => [
                ['key' => 'label', 'label' => 'Thời gian', 'type' => 'text'],
                ['key' => 'return_count', 'label' => 'Số phiếu trả', 'type' => 'number'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ],
            'employee' => [
                ['key' => 'label', 'label' => 'Nhân viên', 'type' => 'text'],
                ['key' => 'order_count', 'label' => 'Số hóa đơn', 'type' => 'number'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ],
            default => [
                ['key' => 'label', 'label' => 'Thời gian', 'type' => 'text'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ],
        };
    }

    private function salesSummaryTemplate(string $interest): array
    {
        $summary = ['label' => 'Tổng cộng'];
        foreach ($this->salesColumns($interest) as $column) {
            if ($column['key'] !== 'label') {
                $summary[$column['key']] = 0;
            }
        }
        return $summary;
    }

    private function salesReportTitle(string $interest): string
    {
        return match ($interest) {
            'profit' => 'Báo cáo bán hàng theo lợi nhuận',
            'discount' => 'Báo cáo bán hàng theo giảm giá hóa đơn',
            'returns' => 'Báo cáo bán hàng theo trả hàng',
            'employee' => 'Báo cáo bán hàng theo nhân viên',
            default => 'Báo cáo bán hàng theo thời gian',
        };
    }

    private function salesChartTitle(string $interest, string $range): string
    {
        $period = match ($range) {
            'today' => 'hôm nay',
            'yesterday' => 'hôm qua',
            'last_week' => 'tuần trước',
            'last_7_days' => '7 ngày qua',
            'this_month' => 'tháng này',
            'last_month' => 'tháng trước',
            'last_30_days' => '30 ngày qua',
            'this_quarter' => 'quý này',
            'last_quarter' => 'quý trước',
            'this_year' => 'năm nay',
            'last_year' => 'năm trước',
            'custom' => 'khoảng đã chọn',
            default => 'tuần này',
        };

        return match ($interest) {
            'profit' => 'Lợi nhuận ' . $period,
            'discount' => 'Giảm giá hóa đơn ' . $period,
            'returns' => 'Giá trị trả hàng ' . $period,
            'employee' => 'Doanh thu thuần theo nhân viên',
            default => 'Doanh thu thuần ' . $period,
        };
    }
}

