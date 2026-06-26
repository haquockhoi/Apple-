<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.products', [
            'productTypes' => $this->productTypeOptions(),
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function data(Request $request)
    {
        return response()->json($this->buildPayload($request));
    }

    public function export(Request $request)
    {
        $payload = $this->buildPayload($request);
        $filename = 'BaoCaoHangHoa_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($payload) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [$payload['title']]);
            fputcsv($out, [$payload['range_label']]);
            fputcsv($out, []);
            fputcsv($out, array_map(fn ($column) => $column['label'], $payload['columns']));

            if (!empty($payload['summary'])) {
                $summaryRow = [];
                foreach ($payload['columns'] as $column) {
                    $summaryRow[] = $payload['summary'][$column['key']] ?? '';
                }
                fputcsv($out, $summaryRow);
            }

            foreach ($payload['rows'] as $row) {
                $line = [];
                foreach ($payload['columns'] as $column) {
                    $line[] = $row[$column['key']] ?? '';
                }
                fputcsv($out, $line);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildPayload(Request $request): array
    {
        [$from, $to, $rangeLabel] = $this->resolveDateRange($request);
        $interest = (string) $request->get('interest', 'sales');

        $payload = match ($interest) {
            'profit' => $this->buildSalesPayload($request, $from, $to, true),
            'inventory_value' => $this->buildInventoryValuePayload($request),
            'stock_summary' => $this->buildStockSummaryPayload($request, $from, $to),
            'stock_detail' => $this->buildStockDetailPayload($request, $from, $to),
            default => $this->buildSalesPayload($request, $from, $to, false),
        };

        $payload['ok'] = true;
        $payload['interest'] = $interest;
        $payload['range_label'] = $rangeLabel;
        $payload['generated_at'] = now()->format('d/m/Y H:i');
        $payload['branch'] = 'Chi nhánh trung tâm';

        return $payload;
    }

    private function buildSalesPayload(Request $request, Carbon $from, Carbon $to, bool $profit): array
    {
        $columns = $profit
            ? [
                ['key' => 'code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'sold_qty', 'label' => 'SL bán', 'type' => 'number'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
                ['key' => 'cost_value', 'label' => 'Giá vốn', 'type' => 'money'],
                ['key' => 'profit', 'label' => 'Lợi nhuận', 'type' => 'money'],
            ]
            : [
                ['key' => 'code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'sold_qty', 'label' => 'SL bán', 'type' => 'number'],
                ['key' => 'revenue', 'label' => 'Doanh thu', 'type' => 'money'],
                ['key' => 'return_qty', 'label' => 'SL trả', 'type' => 'number'],
                ['key' => 'return_value', 'label' => 'Giá trị trả', 'type' => 'money'],
                ['key' => 'net_revenue', 'label' => 'Doanh thu thuần', 'type' => 'money'],
            ];

        if (!$this->salesTablesAvailable()) {
            return $this->emptyPayload(
                $profit ? 'Báo cáo lợi nhuận theo hàng hóa' : 'Báo cáo bán hàng theo hàng hóa',
                $columns
            );
        }

        $productId = $this->column('products', ['id', 'product_id']);
        $productCode = $this->column('products', ['code', 'product_code', 'sku']);
        $productName = $this->column('products', ['name', 'product_name', 'title']);
        $productCategory = $this->column('products', ['category_id', 'product_category_id']);
        $productType = $this->column('products', ['type', 'product_type', 'item_type']);
        $productCost = $this->column('products', ['cost_price', 'purchase_price', 'import_price', 'cost']);

        $orderId = $this->column('orders', ['id', 'order_id']);
        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $orderStatus = $this->column('orders', ['status']);

        $itemOrderId = $this->column('order_items', ['order_id']);
        $itemProductId = $this->column('order_items', ['product_id']);
        $itemQty = $this->column('order_items', ['quantity', 'qty']);
        $itemPrice = $this->column('order_items', ['selling_price', 'unit_price', 'price']);
        $itemTotal = $this->column('order_items', ['total_price', 'line_total', 'amount']);

        if (!$productId || !$productName || !$orderId || !$orderDate || !$itemOrderId || !$itemProductId || !$itemQty) {
            return $this->emptyPayload(
                $profit ? 'Báo cáo lợi nhuận theo hàng hóa' : 'Báo cáo bán hàng theo hàng hóa',
                $columns
            );
        }

        $codeExpr = $productCode ? "p.{$productCode}" : "CAST(p.{$productId} AS CHAR)";
        $nameExpr = "p.{$productName}";
        $categoryExpr = $productCategory ? "p.{$productCategory}" : 'NULL';
        $typeExpr = $productType ? "p.{$productType}" : "''";
        $costExpr = $productCost ? "COALESCE(p.{$productCost}, 0)" : '0';
        $revenueExpr = $itemTotal
            ? "COALESCE(oi.{$itemTotal}, 0)"
            : "COALESCE(oi.{$itemQty}, 0) * COALESCE(oi.{$itemPrice}, 0)";

        $query = DB::table('order_items as oi')
            ->join('orders as o', "o.{$orderId}", '=', "oi.{$itemOrderId}")
            ->join('products as p', "p.{$productId}", '=', "oi.{$itemProductId}")
            ->whereBetween("o.{$orderDate}", [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

        if ($orderStatus) {
            $query->whereNotIn("o.{$orderStatus}", [
                'cancelled', 'canceled', 'failed', 'draft', 'Phiếu tạm', 'Đã hủy',
            ]);
        }

        $this->applyProductFilters($query, $request, 'p');

        $query->selectRaw("\n            p.{$productId} AS product_id,\n            {$codeExpr} AS code,\n            {$nameExpr} AS name,\n            {$categoryExpr} AS category_id,\n            {$typeExpr} AS product_type,\n            {$costExpr} AS unit_cost,\n            SUM(COALESCE(oi.{$itemQty}, 0)) AS sold_qty,\n            SUM({$revenueExpr}) AS revenue\n        ");

        $groupColumns = ["p.{$productId}", $codeExpr, $nameExpr, $typeExpr, $costExpr];
        if ($productCategory) {
            $groupColumns[] = "p.{$productCategory}";
        }
        $query->groupByRaw(implode(', ', array_unique($groupColumns)));

        $salesRows = $query->get();
        $returnMap = $this->buildReturnMap($request, $from, $to);
        $categoryMap = $this->categoryNameMap();

        $rows = collect($salesRows)->map(function ($row) use ($returnMap, $categoryMap) {
            $return = $returnMap[$row->product_id] ?? ['qty' => 0, 'value' => 0];
            $soldQty = (float) $row->sold_qty;
            $revenue = (float) $row->revenue;
            $returnQty = (float) $return['qty'];
            $returnValue = (float) $return['value'];
            $netQty = max(0, $soldQty - $returnQty);
            $netRevenue = max(0, $revenue - $returnValue);
            $unitCost = (float) $row->unit_cost;
            $costValue = $netQty * $unitCost;

            return [
                'product_id' => $row->product_id,
                'code' => (string) $row->code,
                'name' => (string) $row->name,
                'category_id' => $row->category_id,
                'category_name' => $categoryMap[$row->category_id] ?? 'Chưa phân nhóm',
                'product_type' => (string) $row->product_type,
                'sold_qty' => $soldQty,
                'revenue' => $revenue,
                'return_qty' => $returnQty,
                'return_value' => $returnValue,
                'net_revenue' => $netRevenue,
                'cost_value' => $costValue,
                'profit' => $netRevenue - $costValue,
            ];
        });

        $rows = $this->groupSalesRows($rows, $request, $profit)
            ->sortByDesc($profit ? 'profit' : 'net_revenue')
            ->values();

        $summary = [
            'code' => 'SL mặt hàng: ' . $rows->count(),
            'name' => '',
            'sold_qty' => $rows->sum('sold_qty'),
            'revenue' => $rows->sum('revenue'),
            'return_qty' => $rows->sum('return_qty'),
            'return_value' => $rows->sum('return_value'),
            'net_revenue' => $rows->sum('net_revenue'),
            'cost_value' => $rows->sum('cost_value'),
            'profit' => $rows->sum('profit'),
        ];

        $charts = $profit
            ? [
                $this->chartFromRows($rows, 'Top 10 sản phẩm lợi nhuận cao nhất', 'profit', 'money'),
                $this->chartFromRows($rows, 'Top 10 sản phẩm doanh thu thuần cao nhất', 'net_revenue', 'money'),
            ]
            : [
                $this->chartFromRows($rows, 'Top 10 sản phẩm doanh thu cao nhất (đã trừ trả hàng)', 'net_revenue', 'money'),
                $this->chartFromRows($rows, 'Top 10 sản phẩm bán chạy theo số lượng (đã trừ trả hàng)', 'sold_qty', 'number'),
            ];

        return [
            'title' => $profit ? 'Báo cáo lợi nhuận theo hàng hóa' : 'Báo cáo bán hàng theo hàng hóa',
            'columns' => $columns,
            'rows' => $rows->all(),
            'summary' => $summary,
            'charts' => $charts,
            'note' => $profit ? '' : '(Đã phân bổ giảm giá hóa đơn, giảm giá phiếu trả nếu dữ liệu có hỗ trợ)',
        ];
    }

    private function buildInventoryValuePayload(Request $request): array
    {
        $columns = [
            ['key' => 'code', 'label' => 'Mã hàng', 'type' => 'text'],
            ['key' => 'name', 'label' => 'Tên hàng', 'type' => 'text'],
            ['key' => 'stock_qty', 'label' => 'Tồn kho', 'type' => 'number'],
            ['key' => 'unit_cost', 'label' => 'Giá vốn', 'type' => 'money'],
            ['key' => 'inventory_value', 'label' => 'Giá trị kho', 'type' => 'money'],
        ];

        if (!Schema::hasTable('products')) {
            return $this->emptyPayload('Báo cáo giá trị kho theo hàng hóa', $columns);
        }

        $id = $this->column('products', ['id', 'product_id']);
        $code = $this->column('products', ['code', 'product_code', 'sku']);
        $name = $this->column('products', ['name', 'product_name', 'title']);
        $stock = $this->column('products', ['stock_quantity', 'quantity', 'on_hand', 'inventory_quantity', 'stock', 'available_quantity']);
        $cost = $this->column('products', ['cost_price', 'purchase_price', 'import_price', 'cost']);
        $category = $this->column('products', ['category_id', 'product_category_id']);

        if (!$id || !$name) {
            return $this->emptyPayload('Báo cáo giá trị kho theo hàng hóa', $columns);
        }

        $query = DB::table('products as p');
        $this->applyProductFilters($query, $request, 'p');

        $codeExpr = $code ? "p.{$code}" : "CAST(p.{$id} AS CHAR)";
        $stockExpr = $stock ? "COALESCE(p.{$stock}, 0)" : '0';
        $costExpr = $cost ? "COALESCE(p.{$cost}, 0)" : '0';
        $categoryExpr = $category ? "p.{$category}" : 'NULL';

        $rows = $query
            ->selectRaw("\n                p.{$id} AS product_id,\n                {$codeExpr} AS code,\n                p.{$name} AS name,\n                {$categoryExpr} AS category_id,\n                {$stockExpr} AS stock_qty,\n                {$costExpr} AS unit_cost\n            ")
            ->get()
            ->map(function ($row) {
                $stockQty = (float) $row->stock_qty;
                $unitCost = (float) $row->unit_cost;

                return [
                    'product_id' => $row->product_id,
                    'code' => (string) $row->code,
                    'name' => (string) $row->name,
                    'category_id' => $row->category_id,
                    'stock_qty' => $stockQty,
                    'unit_cost' => $unitCost,
                    'inventory_value' => $stockQty * $unitCost,
                ];
            })
            ->sortByDesc('inventory_value')
            ->values();

        $summary = [
            'code' => 'SL mặt hàng: ' . $rows->count(),
            'name' => '',
            'stock_qty' => $rows->sum('stock_qty'),
            'unit_cost' => '',
            'inventory_value' => $rows->sum('inventory_value'),
        ];

        return [
            'title' => 'Báo cáo giá trị kho theo hàng hóa',
            'columns' => $columns,
            'rows' => $rows->all(),
            'summary' => $summary,
            'charts' => [
                $this->chartFromRows($rows, 'Top 10 sản phẩm có giá trị kho cao nhất', 'inventory_value', 'money'),
            ],
            'note' => '',
        ];
    }

    private function buildStockSummaryPayload(Request $request, Carbon $from, Carbon $to): array
    {
        $columns = [
            ['key' => 'code', 'label' => 'Mã hàng', 'type' => 'text'],
            ['key' => 'name', 'label' => 'Tên hàng', 'type' => 'text'],
            ['key' => 'in_qty', 'label' => 'Nhập trong kỳ', 'type' => 'number'],
            ['key' => 'out_qty', 'label' => 'Xuất trong kỳ', 'type' => 'number'],
            ['key' => 'stock_qty', 'label' => 'Tồn hiện tại', 'type' => 'number'],
        ];

        $products = $this->productBaseRows($request);
        if ($products->isEmpty()) {
            return $this->emptyPayload('Báo cáo xuất nhập tồn', $columns);
        }

        $inMap = $this->purchaseQuantityMap($from, $to);
        $outMap = $this->salesQuantityMap($from, $to);

        $rows = $products->map(function ($row) use ($inMap, $outMap) {
            return [
                'product_id' => $row['product_id'],
                'code' => $row['code'],
                'name' => $row['name'],
                'in_qty' => (float) ($inMap[$row['product_id']] ?? 0),
                'out_qty' => (float) ($outMap[$row['product_id']] ?? 0),
                'stock_qty' => (float) $row['stock_qty'],
            ];
        })->sortByDesc('out_qty')->values();

        return [
            'title' => 'Báo cáo xuất nhập tồn',
            'columns' => $columns,
            'rows' => $rows->all(),
            'summary' => [
                'code' => 'SL mặt hàng: ' . $rows->count(),
                'name' => '',
                'in_qty' => $rows->sum('in_qty'),
                'out_qty' => $rows->sum('out_qty'),
                'stock_qty' => $rows->sum('stock_qty'),
            ],
            'charts' => [
                $this->chartFromRows($rows, 'Top 10 sản phẩm xuất kho nhiều nhất', 'out_qty', 'number'),
                $this->chartFromRows($rows, 'Top 10 sản phẩm nhập kho nhiều nhất', 'in_qty', 'number'),
            ],
            'note' => '',
        ];
    }

    private function buildStockDetailPayload(Request $request, Carbon $from, Carbon $to): array
    {
        $columns = [
            ['key' => 'date', 'label' => 'Thời gian', 'type' => 'text'],
            ['key' => 'code', 'label' => 'Mã hàng', 'type' => 'text'],
            ['key' => 'name', 'label' => 'Tên hàng', 'type' => 'text'],
            ['key' => 'movement', 'label' => 'Loại giao dịch', 'type' => 'text'],
            ['key' => 'quantity', 'label' => 'Số lượng', 'type' => 'number'],
            ['key' => 'value', 'label' => 'Giá trị', 'type' => 'money'],
        ];

        $rows = collect();
        $rows = $rows->concat($this->purchaseDetailRows($request, $from, $to));
        $rows = $rows->concat($this->salesDetailRows($request, $from, $to));
        $rows = $rows->sortByDesc('sort_date')->values()->map(function ($row) {
            unset($row['sort_date']);
            return $row;
        });

        return [
            'title' => 'Báo cáo xuất nhập tồn chi tiết',
            'columns' => $columns,
            'rows' => $rows->all(),
            'summary' => [
                'date' => 'Số giao dịch: ' . $rows->count(),
                'code' => '',
                'name' => '',
                'movement' => '',
                'quantity' => $rows->sum('quantity'),
                'value' => $rows->sum('value'),
            ],
            'charts' => [],
            'note' => '',
        ];
    }

    private function salesTablesAvailable(): bool
    {
        return Schema::hasTable('products')
            && Schema::hasTable('orders')
            && Schema::hasTable('order_items');
    }

    private function applyProductFilters(Builder $query, Request $request, string $alias = 'p'): void
    {
        if (!Schema::hasTable('products')) {
            return;
        }

        $name = $this->column('products', ['name', 'product_name', 'title']);
        $code = $this->column('products', ['code', 'product_code', 'sku']);
        $type = $this->column('products', ['type', 'product_type', 'item_type']);
        $category = $this->column('products', ['category_id', 'product_category_id']);

        if ($request->filled('product')) {
            $term = trim((string) $request->get('product'));
            $query->where(function ($sub) use ($alias, $name, $code, $term) {
                if ($name) {
                    $sub->where("{$alias}.{$name}", 'like', '%' . $term . '%');
                }
                if ($code) {
                    $method = $name ? 'orWhere' : 'where';
                    $sub->{$method}("{$alias}.{$code}", 'like', '%' . $term . '%');
                }
            });
        }

        if ($request->filled('product_type') && $type) {
            $query->where("{$alias}.{$type}", $request->get('product_type'));
        }

        $categoryIds = collect(explode(',', (string) $request->get('category_ids', '')))
            ->filter(fn ($value) => $value !== '')
            ->map(fn ($value) => (int) $value)
            ->filter()
            ->values()
            ->all();

        if ($category && $categoryIds) {
            $query->whereIn("{$alias}.{$category}", $categoryIds);
        }
    }

    private function buildReturnMap(Request $request, Carbon $from, Carbon $to): array
    {
        if (!Schema::hasTable('order_returns') || !Schema::hasTable('order_return_items')) {
            return [];
        }

        $returnId = $this->column('order_returns', ['id', 'order_return_id']);
        $returnDate = $this->column('order_returns', ['return_date', 'created_at', 'date']);
        $returnStatus = $this->column('order_returns', ['status']);
        $itemReturnId = $this->column('order_return_items', ['order_return_id', 'return_id']);
        $itemProductId = $this->column('order_return_items', ['product_id']);
        $itemQty = $this->column('order_return_items', ['quantity', 'qty']);
        $itemTotal = $this->column('order_return_items', ['total_price', 'return_value', 'amount']);
        $itemPrice = $this->column('order_return_items', ['price', 'selling_price', 'unit_price']);

        if (!$returnId || !$returnDate || !$itemReturnId || !$itemProductId || !$itemQty) {
            return [];
        }

        $valueExpr = $itemTotal
            ? "COALESCE(ri.{$itemTotal}, 0)"
            : ($itemPrice ? "COALESCE(ri.{$itemQty}, 0) * COALESCE(ri.{$itemPrice}, 0)" : '0');

        $query = DB::table('order_return_items as ri')
            ->join('order_returns as r', "r.{$returnId}", '=', "ri.{$itemReturnId}")
            ->whereBetween("r.{$returnDate}", [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

        if ($returnStatus) {
            $query->whereNotIn("r.{$returnStatus}", ['cancelled', 'canceled', 'failed', 'Đã hủy']);
        }

        return $query
            ->selectRaw("ri.{$itemProductId} AS product_id, SUM(COALESCE(ri.{$itemQty}, 0)) AS qty, SUM({$valueExpr}) AS value")
            ->groupBy("ri.{$itemProductId}")
            ->get()
            ->keyBy('product_id')
            ->map(fn ($row) => ['qty' => (float) $row->qty, 'value' => (float) $row->value])
            ->all();
    }

    private function groupSalesRows($rows, Request $request, bool $profit)
    {
        if ($request->boolean('group_by_category')) {
            return $rows->groupBy('category_name')->map(function ($items, $categoryName) use ($profit) {
                return [
                    'code' => '',
                    'name' => $categoryName,
                    'sold_qty' => $items->sum('sold_qty'),
                    'revenue' => $items->sum('revenue'),
                    'return_qty' => $items->sum('return_qty'),
                    'return_value' => $items->sum('return_value'),
                    'net_revenue' => $items->sum('net_revenue'),
                    'cost_value' => $items->sum('cost_value'),
                    'profit' => $items->sum('profit'),
                ];
            })->values();
        }

        if ($request->boolean('merge_same_type')) {
            return $rows->groupBy(function ($row) {
                return mb_strtolower(trim($row['name'])) . '|' . mb_strtolower(trim($row['product_type']));
            })->map(function ($items) use ($profit) {
                $first = $items->first();
                return [
                    'code' => $first['code'],
                    'name' => $first['name'],
                    'sold_qty' => $items->sum('sold_qty'),
                    'revenue' => $items->sum('revenue'),
                    'return_qty' => $items->sum('return_qty'),
                    'return_value' => $items->sum('return_value'),
                    'net_revenue' => $items->sum('net_revenue'),
                    'cost_value' => $items->sum('cost_value'),
                    'profit' => $items->sum('profit'),
                ];
            })->values();
        }

        return $rows;
    }

    private function chartFromRows($rows, string $title, string $valueKey, string $format): array
    {
        $top = collect($rows)
            ->sortByDesc($valueKey)
            ->take(10)
            ->values();

        return [
            'title' => $title,
            'labels' => $top->pluck('name')->values()->all(),
            'values' => $top->pluck($valueKey)->map(fn ($value) => (float) $value)->values()->all(),
            'format' => $format,
        ];
    }

    private function productBaseRows(Request $request)
    {
        if (!Schema::hasTable('products')) {
            return collect();
        }

        $id = $this->column('products', ['id', 'product_id']);
        $code = $this->column('products', ['code', 'product_code', 'sku']);
        $name = $this->column('products', ['name', 'product_name', 'title']);
        $stock = $this->column('products', ['stock_quantity', 'quantity', 'on_hand', 'inventory_quantity', 'stock', 'available_quantity']);

        if (!$id || !$name) {
            return collect();
        }

        $query = DB::table('products as p');
        $this->applyProductFilters($query, $request, 'p');

        $codeExpr = $code ? "p.{$code}" : "CAST(p.{$id} AS CHAR)";
        $stockExpr = $stock ? "COALESCE(p.{$stock}, 0)" : '0';

        return $query
            ->selectRaw("p.{$id} AS product_id, {$codeExpr} AS code, p.{$name} AS name, {$stockExpr} AS stock_qty")
            ->get()
            ->map(fn ($row) => [
                'product_id' => $row->product_id,
                'code' => (string) $row->code,
                'name' => (string) $row->name,
                'stock_qty' => (float) $row->stock_qty,
            ]);
    }

    private function salesQuantityMap(Carbon $from, Carbon $to): array
    {
        if (!$this->salesTablesAvailable()) {
            return [];
        }

        $orderId = $this->column('orders', ['id', 'order_id']);
        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $itemOrderId = $this->column('order_items', ['order_id']);
        $itemProductId = $this->column('order_items', ['product_id']);
        $itemQty = $this->column('order_items', ['quantity', 'qty']);

        if (!$orderId || !$orderDate || !$itemOrderId || !$itemProductId || !$itemQty) {
            return [];
        }

        return DB::table('order_items as oi')
            ->join('orders as o', "o.{$orderId}", '=', "oi.{$itemOrderId}")
            ->whereBetween("o.{$orderDate}", [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw("oi.{$itemProductId} AS product_id, SUM(COALESCE(oi.{$itemQty}, 0)) AS qty")
            ->groupBy("oi.{$itemProductId}")
            ->pluck('qty', 'product_id')
            ->map(fn ($value) => (float) $value)
            ->all();
    }

    private function purchaseQuantityMap(Carbon $from, Carbon $to): array
    {
        if (!Schema::hasTable('purchase_orders') || !Schema::hasTable('purchase_order_items')) {
            return [];
        }

        $orderId = $this->column('purchase_orders', ['id', 'purchase_order_id']);
        $orderDate = $this->column('purchase_orders', ['order_date', 'purchase_date', 'created_at', 'date']);
        $itemOrderId = $this->column('purchase_order_items', ['purchase_order_id']);
        $itemProductId = $this->column('purchase_order_items', ['product_id']);
        $itemQty = $this->column('purchase_order_items', ['quantity', 'qty']);

        if (!$orderId || !$orderDate || !$itemOrderId || !$itemProductId || !$itemQty) {
            return [];
        }

        return DB::table('purchase_order_items as pi')
            ->join('purchase_orders as po', "po.{$orderId}", '=', "pi.{$itemOrderId}")
            ->whereBetween("po.{$orderDate}", [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw("pi.{$itemProductId} AS product_id, SUM(COALESCE(pi.{$itemQty}, 0)) AS qty")
            ->groupBy("pi.{$itemProductId}")
            ->pluck('qty', 'product_id')
            ->map(fn ($value) => (float) $value)
            ->all();
    }

    private function purchaseDetailRows(Request $request, Carbon $from, Carbon $to)
    {
        if (!Schema::hasTable('purchase_orders') || !Schema::hasTable('purchase_order_items') || !Schema::hasTable('products')) {
            return collect();
        }

        $orderId = $this->column('purchase_orders', ['id', 'purchase_order_id']);
        $orderDate = $this->column('purchase_orders', ['order_date', 'purchase_date', 'created_at', 'date']);
        $itemOrderId = $this->column('purchase_order_items', ['purchase_order_id']);
        $itemProductId = $this->column('purchase_order_items', ['product_id']);
        $itemQty = $this->column('purchase_order_items', ['quantity', 'qty']);
        $itemTotal = $this->column('purchase_order_items', ['total_price', 'amount', 'line_total']);
        $itemPrice = $this->column('purchase_order_items', ['purchase_price', 'unit_price', 'price']);
        $productId = $this->column('products', ['id', 'product_id']);
        $productCode = $this->column('products', ['code', 'product_code', 'sku']);
        $productName = $this->column('products', ['name', 'product_name', 'title']);

        if (!$orderId || !$orderDate || !$itemOrderId || !$itemProductId || !$itemQty || !$productId || !$productName) {
            return collect();
        }

        $valueExpr = $itemTotal
            ? "COALESCE(pi.{$itemTotal}, 0)"
            : ($itemPrice ? "COALESCE(pi.{$itemQty}, 0) * COALESCE(pi.{$itemPrice}, 0)" : '0');
        $codeExpr = $productCode ? "p.{$productCode}" : "CAST(p.{$productId} AS CHAR)";

        $query = DB::table('purchase_order_items as pi')
            ->join('purchase_orders as po', "po.{$orderId}", '=', "pi.{$itemOrderId}")
            ->join('products as p', "p.{$productId}", '=', "pi.{$itemProductId}")
            ->whereBetween("po.{$orderDate}", [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

        $this->applyProductFilters($query, $request, 'p');

        return $query
            ->selectRaw("po.{$orderDate} AS movement_date, {$codeExpr} AS code, p.{$productName} AS name, pi.{$itemQty} AS quantity, {$valueExpr} AS value")
            ->get()
            ->map(fn ($row) => [
                'sort_date' => (string) $row->movement_date,
                'date' => Carbon::parse($row->movement_date)->format('d/m/Y H:i'),
                'code' => (string) $row->code,
                'name' => (string) $row->name,
                'movement' => 'Nhập hàng',
                'quantity' => (float) $row->quantity,
                'value' => (float) $row->value,
            ]);
    }

    private function salesDetailRows(Request $request, Carbon $from, Carbon $to)
    {
        if (!$this->salesTablesAvailable()) {
            return collect();
        }

        $orderId = $this->column('orders', ['id', 'order_id']);
        $orderDate = $this->column('orders', ['order_date', 'created_at', 'date']);
        $itemOrderId = $this->column('order_items', ['order_id']);
        $itemProductId = $this->column('order_items', ['product_id']);
        $itemQty = $this->column('order_items', ['quantity', 'qty']);
        $itemTotal = $this->column('order_items', ['total_price', 'amount', 'line_total']);
        $itemPrice = $this->column('order_items', ['selling_price', 'unit_price', 'price']);
        $productId = $this->column('products', ['id', 'product_id']);
        $productCode = $this->column('products', ['code', 'product_code', 'sku']);
        $productName = $this->column('products', ['name', 'product_name', 'title']);

        if (!$orderId || !$orderDate || !$itemOrderId || !$itemProductId || !$itemQty || !$productId || !$productName) {
            return collect();
        }

        $valueExpr = $itemTotal
            ? "COALESCE(oi.{$itemTotal}, 0)"
            : ($itemPrice ? "COALESCE(oi.{$itemQty}, 0) * COALESCE(oi.{$itemPrice}, 0)" : '0');
        $codeExpr = $productCode ? "p.{$productCode}" : "CAST(p.{$productId} AS CHAR)";

        $query = DB::table('order_items as oi')
            ->join('orders as o', "o.{$orderId}", '=', "oi.{$itemOrderId}")
            ->join('products as p', "p.{$productId}", '=', "oi.{$itemProductId}")
            ->whereBetween("o.{$orderDate}", [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

        $this->applyProductFilters($query, $request, 'p');

        return $query
            ->selectRaw("o.{$orderDate} AS movement_date, {$codeExpr} AS code, p.{$productName} AS name, oi.{$itemQty} AS quantity, {$valueExpr} AS value")
            ->get()
            ->map(fn ($row) => [
                'sort_date' => (string) $row->movement_date,
                'date' => Carbon::parse($row->movement_date)->format('d/m/Y H:i'),
                'code' => (string) $row->code,
                'name' => (string) $row->name,
                'movement' => 'Bán hàng',
                'quantity' => (float) $row->quantity,
                'value' => (float) $row->value,
            ]);
    }

    private function categoryOptions(): array
    {
        if (!Schema::hasTable('categories')) {
            return [];
        }

        $id = $this->column('categories', ['id', 'category_id']);
        $name = $this->column('categories', ['name', 'category_name', 'title']);
        $parent = $this->column('categories', ['parent_id', 'parent_category_id']);

        if (!$id || !$name) {
            return [];
        }

        $counts = [];
        $productCategory = Schema::hasTable('products')
            ? $this->column('products', ['category_id', 'product_category_id'])
            : null;

        if ($productCategory) {
            $counts = DB::table('products')
                ->selectRaw("{$productCategory} AS category_id, COUNT(*) AS total")
                ->whereNotNull($productCategory)
                ->groupBy($productCategory)
                ->pluck('total', 'category_id')
                ->all();
        }

        $selects = ["{$id} AS id", "{$name} AS name"];
        $selects[] = $parent ? "{$parent} AS parent_id" : 'NULL AS parent_id';

        return DB::table('categories')
            ->selectRaw(implode(', ', $selects))
            ->orderBy($name)
            ->get()
            ->map(fn ($row) => [
                'id' => (int) $row->id,
                'name' => (string) $row->name,
                'parent_id' => $row->parent_id ? (int) $row->parent_id : null,
                'count' => (int) ($counts[$row->id] ?? 0),
            ])
            ->values()
            ->all();
    }

    private function categoryNameMap(): array
    {
        return collect($this->categoryOptions())->pluck('name', 'id')->all();
    }

    private function productTypeOptions(): array
    {
        if (!Schema::hasTable('products')) {
            return [];
        }

        $column = $this->column('products', ['type', 'product_type', 'item_type']);
        if (!$column) {
            return [];
        }

        $labels = [
            'combo' => 'Combo - đóng gói',
            'bundle' => 'Combo - đóng gói',
            'package' => 'Combo - đóng gói',
            'product' => 'Hàng hóa',
            'goods' => 'Hàng hóa',
            'physical' => 'Hàng hóa',
            'service' => 'Dịch vụ',
        ];

        return DB::table('products')
            ->whereNotNull($column)
            ->where($column, '<>', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column)
            ->map(function ($value) use ($labels) {
                $raw = trim((string) $value);
                $key = strtolower(str_replace([' ', '-'], '_', $raw));

                return [
                    'value' => $raw,
                    'label' => $labels[$key] ?? $raw,
                ];
            })
            ->values()
            ->all();
    }

    private function resolveDateRange(Request $request): array
    {
        if ($request->get('date_mode') === 'custom') {
            $from = $this->parseDate((string) $request->get('from')) ?? now()->startOfDay();
            $to = $this->parseDate((string) $request->get('to')) ?? now()->endOfDay();

            if ($from->greaterThan($to)) {
                [$from, $to] = [$to, $from];
            }
        } else {
            $preset = (string) $request->get('preset', 'this_week');
            [$from, $to] = match ($preset) {
                'today' => [now()->startOfDay(), now()->endOfDay()],
                'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
                'last_week' => [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()],
                'last_7_days' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
                'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
                'last_month' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
                'last_30_days' => [now()->subDays(29)->startOfDay(), now()->endOfDay()],
                'this_quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
                'last_quarter' => [now()->subQuarter()->startOfQuarter(), now()->subQuarter()->endOfQuarter()],
                'this_year' => [now()->startOfYear(), now()->endOfYear()],
                'last_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
                default => [now()->startOfWeek(), now()->endOfWeek()],
            };
        }

        $label = 'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y');
        return [$from, $to, $label];
    }

    private function parseDate(string $value): ?Carbon
    {
        if ($value === '') {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value);
            } catch (\Throwable) {
            }
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function emptyPayload(string $title, array $columns): array
    {
        return [
            'title' => $title,
            'columns' => $columns,
            'rows' => [],
            'summary' => [],
            'charts' => [],
            'note' => '',
        ];
    }

    private function column(string $table, array $candidates): ?string
    {
        if (!Schema::hasTable($table)) {
            return null;
        }

        foreach ($candidates as $candidate) {
            if (Schema::hasColumn($table, $candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}
