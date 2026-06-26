<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupplierReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.suppliers');
    }

    public function data(Request $request)
    {
        return response()->json($this->buildReport($request));
    }

    public function export(Request $request): StreamedResponse
    {
        $report = $this->buildReport($request);
        $filename = 'BaoCaoNhaCungCap_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($report) {
            echo "\xEF\xBB\xBF";
            echo '<html><head><meta charset="UTF-8"><style>';
            echo 'body{font-family:Arial,sans-serif}h2{text-align:center}';
            echo 'table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:7px}';
            echo 'th{background:#aee3f8}.num{text-align:right}';
            echo '</style></head><body>';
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
                    if ($column['type'] === 'nullable' && $value === null) {
                        $value = 'Chưa có dữ liệu';
                    } elseif ($column['type'] === 'money') {
                        $value = number_format((float) $value, 0, ',', '.');
                    }
                    $class = in_array($column['type'], ['money', 'number'], true) ? ' class="num"' : '';
                    echo '<td' . $class . '>' . e((string) $value) . '</td>';
                }
                echo '</tr>';
            }

            echo '</tbody></table>';

            if (!empty($report['notice'])) {
                echo '<p><em>' . e($report['notice']) . '</em></p>';
            }

            echo '</body></html>';
        }, $filename, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8']);
    }

    private function buildReport(Request $request): array
    {
        [$from, $to, $label] = $this->resolveRange($request);

        $interest = (string) $request->get('interest', 'import');
        if (!in_array($interest, ['import', 'debt', 'products'], true)) {
            $interest = 'import';
        }

        $supplier = trim((string) $request->get('supplier', ''));

        return $interest === 'products'
            ? $this->buildProductsReport($from, $to, $label, $supplier)
            : $this->buildSupplierReport($from, $to, $label, $supplier, $interest);
    }

    private function buildSupplierReport(
        Carbon $from,
        Carbon $to,
        string $label,
        string $supplier,
        string $interest
    ): array {
        $rows = [];

        if (Schema::hasTable('purchase_orders') && Schema::hasTable('suppliers')) {
            $query = DB::table('purchase_orders as po')
                ->leftJoin('suppliers as s', 's.id', '=', 'po.supplier_id')
                ->select(
                    'po.supplier_id',
                    'po.total_amount',
                    'po.status',
                    's.supplier_code',
                    's.code as alt_code',
                    's.name as supplier_name',
                    's.phone as supplier_phone'
                )
                ->whereBetween('po.purchase_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ])
                ->where(function ($q) {
                    $q->whereNull('po.status')
                        ->orWhereNotIn('po.status', ['cancelled', 'canceled', 'draft']);
                });

            $this->supplierFilter($query, $supplier, 's');

            foreach ($query->get() as $item) {
                $key = (string) ((int) ($item->supplier_id ?? 0));
                $this->seedSupplier($rows, $key, $item);
                $rows[$key]['import_value'] += (float) ($item->total_amount ?? 0);
            }
        }

        if (Schema::hasTable('purchase_returns') && Schema::hasTable('suppliers')) {
            $query = DB::table('purchase_returns as pr')
                ->leftJoin('suppliers as s', 's.id', '=', 'pr.supplier_id')
                ->select(
                    'pr.supplier_id',
                    'pr.total_amount',
                    'pr.status',
                    's.supplier_code',
                    's.code as alt_code',
                    's.name as supplier_name',
                    's.phone as supplier_phone'
                )
                ->whereBetween('pr.return_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ])
                ->where(function ($q) {
                    $q->whereNull('pr.status')
                        ->orWhereNotIn('pr.status', ['cancelled', 'canceled', 'draft']);
                });

            $this->supplierFilter($query, $supplier, 's');

            foreach ($query->get() as $item) {
                $key = (string) ((int) ($item->supplier_id ?? 0));
                $this->seedSupplier($rows, $key, $item);
                $rows[$key]['return_value'] += (float) ($item->total_amount ?? 0);
            }
        }

        $rows = array_values($rows);

        foreach ($rows as &$row) {
            $row['net_value'] = $row['import_value'] - $row['return_value'];
            $row['debt'] = null;
        }
        unset($row);

        usort($rows, fn ($a, $b) => $b['net_value'] <=> $a['net_value']);

        $totalImport = array_sum(array_column($rows, 'import_value'));
        $totalReturn = array_sum(array_column($rows, 'return_value'));

        if ($interest === 'debt') {
            return [
                'ok' => true,
                'interest' => 'debt',
                'title' => 'Báo cáo công nợ nhà cung cấp',
                'chart_title' => 'Chưa có dữ liệu thanh toán để xác định công nợ',
                'range_label' => $label,
                'created_at' => now()->format('d/m/Y H:i'),
                'columns' => [
                    ['key' => 'supplier_code', 'label' => 'Mã nhà cung cấp', 'type' => 'text'],
                    ['key' => 'supplier_name', 'label' => 'Tên nhà cung cấp', 'type' => 'text'],
                    ['key' => 'import_value', 'label' => 'Giá trị nhập', 'type' => 'money'],
                    ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                    ['key' => 'debt', 'label' => 'Công nợ', 'type' => 'nullable'],
                ],
                'rows' => $rows,
                'summary' => [
                    'supplier_count' => count($rows),
                    'import_value' => $totalImport,
                    'return_value' => $totalReturn,
                    'debt' => null,
                ],
                'chart' => [],
                'notice' => 'Cơ sở dữ liệu chưa có bảng thanh toán nhà cung cấp nên hệ thống không tự tạo số công nợ.',
            ];
        }

        return [
            'ok' => true,
            'interest' => 'import',
            'title' => 'Báo cáo nhập hàng theo nhà cung cấp',
            'chart_title' => 'Top 10 nhà cung cấp nhập hàng nhiều nhất (đã trừ trả hàng)',
            'range_label' => $label,
            'created_at' => now()->format('d/m/Y H:i'),
            'columns' => [
                ['key' => 'supplier_code', 'label' => 'Mã nhà cung cấp', 'type' => 'text'],
                ['key' => 'supplier_name', 'label' => 'Tên nhà cung cấp', 'type' => 'text'],
                ['key' => 'import_value', 'label' => 'Giá trị nhập', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_value', 'label' => 'Giá trị (thuần)', 'type' => 'money'],
            ],
            'rows' => $rows,
            'summary' => [
                'supplier_count' => count($rows),
                'import_value' => $totalImport,
                'return_value' => $totalReturn,
                'net_value' => $totalImport - $totalReturn,
            ],
            'chart' => array_map(fn ($row) => [
                'label' => $row['supplier_name'],
                'value' => (float) $row['net_value'],
            ], array_slice($rows, 0, 10)),
            'notice' => null,
        ];
    }

    private function buildProductsReport(
        Carbon $from,
        Carbon $to,
        string $label,
        string $supplier
    ): array {
        $rows = [];
        $codeCol = $this->firstColumn('products', ['product_code', 'code', 'sku', 'barcode']);
        $nameCol = $this->firstColumn('products', ['name', 'product_name', 'title']);

        if (
            Schema::hasTable('purchase_order_items')
            && Schema::hasTable('purchase_orders')
            && Schema::hasTable('suppliers')
        ) {
            $query = DB::table('purchase_order_items as poi')
                ->join('purchase_orders as po', 'po.id', '=', 'poi.purchase_order_id')
                ->leftJoin('suppliers as s', 's.id', '=', 'po.supplier_id')
                ->select(
                    'po.supplier_id',
                    'poi.product_id',
                    'poi.quantity',
                    'poi.import_price',
                    'poi.total_price',
                    's.supplier_code',
                    's.code as alt_code',
                    's.name as supplier_name',
                    's.phone as supplier_phone'
                )
                ->whereBetween('po.purchase_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ])
                ->where(function ($q) {
                    $q->whereNull('po.status')
                        ->orWhereNotIn('po.status', ['cancelled', 'canceled', 'draft']);
                });

            if (Schema::hasTable('products')) {
                $query->leftJoin('products as p', 'p.id', '=', 'poi.product_id');
                if ($codeCol) $query->addSelect(DB::raw("p.$codeCol as product_code"));
                if ($nameCol) $query->addSelect(DB::raw("p.$nameCol as product_name"));
            }

            $this->supplierFilter($query, $supplier, 's');

            foreach ($query->get() as $item) {
                $key = ((int) ($item->supplier_id ?? 0)) . ':' . ((int) ($item->product_id ?? 0));
                $this->seedProduct($rows, $key, $item);
                $qty = (float) ($item->quantity ?? 0);
                $value = (float) ($item->total_price ?? 0);
                if ($value == 0) $value = $qty * (float) ($item->import_price ?? 0);
                $rows[$key]['quantity'] += $qty;
                $rows[$key]['import_value'] += $value;
            }
        }

        if (
            Schema::hasTable('purchase_return_items')
            && Schema::hasTable('purchase_returns')
            && Schema::hasTable('suppliers')
        ) {
            $query = DB::table('purchase_return_items as pri')
                ->join('purchase_returns as pr', 'pr.id', '=', 'pri.purchase_return_id')
                ->leftJoin('suppliers as s', 's.id', '=', 'pr.supplier_id')
                ->select(
                    'pr.supplier_id',
                    'pri.product_id',
                    'pri.quantity',
                    'pri.return_price',
                    'pri.total_price',
                    's.supplier_code',
                    's.code as alt_code',
                    's.name as supplier_name',
                    's.phone as supplier_phone'
                )
                ->whereBetween('pr.return_date', [
                    $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                    $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
                ])
                ->where(function ($q) {
                    $q->whereNull('pr.status')
                        ->orWhereNotIn('pr.status', ['cancelled', 'canceled', 'draft']);
                });

            if (Schema::hasTable('products')) {
                $query->leftJoin('products as p', 'p.id', '=', 'pri.product_id');
                if ($codeCol) $query->addSelect(DB::raw("p.$codeCol as product_code"));
                if ($nameCol) $query->addSelect(DB::raw("p.$nameCol as product_name"));
            }

            $this->supplierFilter($query, $supplier, 's');

            foreach ($query->get() as $item) {
                $key = ((int) ($item->supplier_id ?? 0)) . ':' . ((int) ($item->product_id ?? 0));
                $this->seedProduct($rows, $key, $item);
                $qty = (float) ($item->quantity ?? 0);
                $value = (float) ($item->total_price ?? 0);
                if ($value == 0) $value = $qty * (float) ($item->return_price ?? 0);
                $rows[$key]['return_quantity'] += $qty;
                $rows[$key]['return_value'] += $value;
            }
        }

        $rows = array_values($rows);
        foreach ($rows as &$row) {
            $row['net_quantity'] = $row['quantity'] - $row['return_quantity'];
            $row['net_value'] = $row['import_value'] - $row['return_value'];
        }
        unset($row);

        usort($rows, fn ($a, $b) => $b['net_value'] <=> $a['net_value']);

        return [
            'ok' => true,
            'interest' => 'products',
            'title' => 'Báo cáo hàng nhập theo nhà cung cấp',
            'chart_title' => 'Top 10 hàng nhập theo nhà cung cấp (đã trừ trả hàng)',
            'range_label' => $label,
            'created_at' => now()->format('d/m/Y H:i'),
            'columns' => [
                ['key' => 'supplier_code', 'label' => 'Mã NCC', 'type' => 'text'],
                ['key' => 'supplier_name', 'label' => 'Nhà cung cấp', 'type' => 'text'],
                ['key' => 'product_code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'product_name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'net_quantity', 'label' => 'SL nhập', 'type' => 'number'],
                ['key' => 'import_value', 'label' => 'Giá trị nhập', 'type' => 'money'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_value', 'label' => 'Giá trị (thuần)', 'type' => 'money'],
            ],
            'rows' => $rows,
            'summary' => [
                'item_count' => count($rows),
                'net_quantity' => array_sum(array_column($rows, 'net_quantity')),
                'import_value' => array_sum(array_column($rows, 'import_value')),
                'return_value' => array_sum(array_column($rows, 'return_value')),
                'net_value' => array_sum(array_column($rows, 'net_value')),
            ],
            'chart' => array_map(fn ($row) => [
                'label' => $row['supplier_name'] . ' - ' . $row['product_name'],
                'value' => (float) $row['net_value'],
            ], array_slice($rows, 0, 10)),
            'notice' => null,
        ];
    }

    private function seedSupplier(array &$rows, string $key, object $item): void
    {
        if (isset($rows[$key])) return;

        $rows[$key] = [
            'supplier_code' => $this->supplierCode($item),
            'supplier_name' => $item->supplier_name ?: 'Không xác định',
            'supplier_phone' => $item->supplier_phone ?: '',
            'import_value' => 0.0,
            'return_value' => 0.0,
        ];
    }

    private function seedProduct(array &$rows, string $key, object $item): void
    {
        if (isset($rows[$key])) return;

        $supplierId = (int) ($item->supplier_id ?? 0);
        $productId = (int) ($item->product_id ?? 0);

        $rows[$key] = [
            'supplier_code' => $this->supplierCode($item),
            'supplier_name' => $item->supplier_name ?: 'Không xác định',
            'product_code' => $item->product_code ?? ('SP-' . $productId),
            'product_name' => $item->product_name ?? ('Sản phẩm #' . $productId),
            'quantity' => 0.0,
            'return_quantity' => 0.0,
            'import_value' => 0.0,
            'return_value' => 0.0,
        ];
    }

    private function supplierCode(object $item): string
    {
        $code = trim((string) ($item->supplier_code ?? ''));
        if ($code !== '') return $code;

        $code = trim((string) ($item->alt_code ?? ''));
        if ($code !== '') return $code;

        $id = (int) ($item->supplier_id ?? 0);
        return $id > 0 ? 'NCC-' . $id : 'NCC-KXD';
    }

    private function supplierFilter($query, string $keyword, string $alias): void
    {
        if ($keyword === '') return;

        $query->where(function ($q) use ($keyword, $alias) {
            $q->where("$alias.name", 'like', "%$keyword%")
                ->orWhere("$alias.phone", 'like', "%$keyword%")
                ->orWhere("$alias.supplier_code", 'like', "%$keyword%")
                ->orWhere("$alias.code", 'like', "%$keyword%");
        });
    }

    private function firstColumn(string $table, array $columns): ?string
    {
        if (!Schema::hasTable($table)) return null;

        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) return $column;
        }

        return null;
    }

    private function resolveRange(Request $request): array
    {
        if ((string) $request->get('time_mode') === 'custom') {
            try {
                $from = Carbon::createFromFormat('Y-m-d', (string) $request->get('from'))->startOfDay();
                $to = Carbon::createFromFormat('Y-m-d', (string) $request->get('to'))->endOfDay();

                if ($from->greaterThan($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }

                return [$from, $to, 'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y')];
            } catch (\Throwable $e) {
            }
        }

        $now = now();
        $preset = (string) $request->get('preset', 'this_week');

        switch ($preset) {
            case 'today':
                $from = $now->copy()->startOfDay(); $to = $now->copy()->endOfDay(); break;
            case 'yesterday':
                $from = $now->copy()->subDay()->startOfDay(); $to = $now->copy()->subDay()->endOfDay(); break;
            case 'last_week':
                $from = $now->copy()->subWeek()->startOfWeek(Carbon::MONDAY);
                $to = $now->copy()->subWeek()->endOfWeek(Carbon::SUNDAY); break;
            case 'last_7_days':
                $from = $now->copy()->subDays(6)->startOfDay(); $to = $now->copy()->endOfDay(); break;
            case 'this_month':
                $from = $now->copy()->startOfMonth(); $to = $now->copy()->endOfMonth(); break;
            case 'last_month':
                $from = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $to = $now->copy()->subMonthNoOverflow()->endOfMonth(); break;
            case 'last_30_days':
                $from = $now->copy()->subDays(29)->startOfDay(); $to = $now->copy()->endOfDay(); break;
            case 'this_quarter':
                $from = $now->copy()->startOfQuarter(); $to = $now->copy()->endOfQuarter(); break;
            case 'last_quarter':
                $from = $now->copy()->subQuarter()->startOfQuarter();
                $to = $now->copy()->subQuarter()->endOfQuarter(); break;
            case 'this_year':
                $from = $now->copy()->startOfYear(); $to = $now->copy()->endOfYear(); break;
            case 'last_year':
                $from = $now->copy()->subYear()->startOfYear();
                $to = $now->copy()->subYear()->endOfYear(); break;
            default:
                $from = $now->copy()->startOfWeek(Carbon::MONDAY);
                $to = $now->copy()->endOfWeek(Carbon::SUNDAY);
        }

        return [$from, $to, 'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y')];
    }
}
