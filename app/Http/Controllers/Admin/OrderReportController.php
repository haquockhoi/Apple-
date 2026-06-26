<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.orders', [
            'employees' => $this->employeeOptions(),
            'statuses' => $this->statusOptions(),
            'productTypes' => $this->productTypeOptions(),
        ]);
    }

    public function data(Request $request)
    {
        return response()->json($this->buildReport($request));
    }

    public function export(Request $request): StreamedResponse
    {
        $report = $this->buildReport($request);
        $filename = 'BaoCaoDatHang_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [$report['title']]);
            fputcsv($out, [$report['range_label']]);
            fputcsv($out, ['Chi nhánh', 'Chi nhánh trung tâm']);
            fputcsv($out, []);

            fputcsv($out, array_map(fn ($c) => $c['label'], $report['columns']));

            foreach ($report['rows'] as $row) {
                $line = [];
                foreach ($report['columns'] as $column) {
                    $line[] = $row[$column['key']] ?? '';
                }
                fputcsv($out, $line);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildReport(Request $request): array
    {
        if (!Schema::hasTable('orders')) {
            return $this->emptyReport('Báo cáo đặt hàng', 'Chưa có bảng orders.');
        }

        $interest = $request->string('interest')->toString() ?: 'products';
        $groupCategory = $request->boolean('group_category');
        $mergeProduct = $request->boolean('merge_product', true);

        [$orderFrom, $orderTo, $orderLabel] = $this->resolveRange(
            $request->string('order_preset')->toString() ?: 'this_week',
            $request->string('order_from')->toString(),
            $request->string('order_to')->toString(),
            'Tuần này'
        );

        [$deliveryFrom, $deliveryTo] = $this->resolveRange(
            $request->string('delivery_preset')->toString() ?: 'all',
            $request->string('delivery_from')->toString(),
            $request->string('delivery_to')->toString(),
            'Toàn thời gian'
        );

        $status = trim($request->string('status')->toString());
        $customer = trim($request->string('customer')->toString());
        $product = trim($request->string('product')->toString());
        $productType = trim($request->string('product_type')->toString());
        $employee = trim($request->string('employee')->toString());

        if ($interest === 'transactions') {
            $report = $this->transactionReport(
                $orderFrom,
                $orderTo,
                $deliveryFrom,
                $deliveryTo,
                $status,
                $customer,
                $employee
            );
        } else {
            $report = $this->productReport(
                $orderFrom,
                $orderTo,
                $deliveryFrom,
                $deliveryTo,
                $status,
                $customer,
                $product,
                $productType,
                $employee,
                $mergeProduct,
                $groupCategory
            );
        }

        $report['range_label'] = $orderLabel;
        $report['generated_at'] = now()->format('d/m/Y H:i');
        $report['orientation'] = $request->string('orientation')->toString() ?: 'vertical';

        return $report;
    }

    private function productReport(
        Carbon $orderFrom,
        Carbon $orderTo,
        ?Carbon $deliveryFrom,
        ?Carbon $deliveryTo,
        string $status,
        string $customer,
        string $product,
        string $productType,
        string $employee,
        bool $mergeProduct,
        bool $groupCategory
    ): array {
        if (!Schema::hasTable('order_items')) {
            return $this->emptyReport('Báo cáo đặt hàng theo hàng hóa', 'Chưa có bảng order_items.');
        }

        $q = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id');

        $hasProducts = Schema::hasTable('products');
        $productNameCol = null;
        $productCodeCol = null;
        $categoryCol = null;
        $typeCol = null;

        if ($hasProducts) {
            $q->leftJoin('products as p', 'p.id', '=', 'oi.product_id');
            $productNameCol = $this->column('products', ['name', 'product_name', 'title']);
            $productCodeCol = $this->column('products', ['code', 'sku', 'product_code']);
            $categoryCol = $this->column('products', ['category_id', 'category_name']);
            $typeCol = $this->column('products', ['type', 'product_type', 'item_type']);
        }

        $dateCol = $this->column('orders', ['order_date', 'created_at']);
        if ($dateCol) {
            $q->whereBetween(DB::raw("DATE(o.$dateCol)"), [
                $orderFrom->format('Y-m-d'),
                $orderTo->format('Y-m-d'),
            ]);
        }

        $deliveryCol = $this->column('orders', ['delivery_time']);
        if ($deliveryCol && $deliveryFrom && $deliveryTo) {
            $q->whereBetween(DB::raw("DATE(o.$deliveryCol)"), [
                $deliveryFrom->format('Y-m-d'),
                $deliveryTo->format('Y-m-d'),
            ]);
        }

        if ($status !== '' && Schema::hasColumn('orders', 'status')) {
            $q->where('o.status', $status);
        }

        if ($customer !== '') {
            $q->where(function ($sub) use ($customer) {
                if (Schema::hasColumn('orders', 'customer_name')) {
                    $sub->orWhere('o.customer_name', 'like', "%{$customer}%");
                }
                if (Schema::hasColumn('orders', 'customer_phone')) {
                    $sub->orWhere('o.customer_phone', 'like', "%{$customer}%");
                }
            });
        }

        $orderEmployeeCol = $this->column('orders', [
            'employee_id',
            'user_id',
            'staff_id',
            'seller_id',
        ]);

        if ($employee !== '' && $orderEmployeeCol) {
            $q->where("o.{$orderEmployeeCol}", $employee);
        }

        if ($product !== '' && $hasProducts) {
            $q->where(function ($sub) use ($product, $productNameCol, $productCodeCol) {
                if ($productNameCol) {
                    $sub->orWhere("p.$productNameCol", 'like', "%{$product}%");
                }
                if ($productCodeCol) {
                    $sub->orWhere("p.$productCodeCol", 'like', "%{$product}%");
                }
            });
        }

        if ($productType !== '' && $typeCol) {
            $q->where("p.$typeCol", $productType);
        }

        $qtyExpr = Schema::hasColumn('order_items', 'quantity') ? 'oi.quantity' : '1';
        $valueExpr = Schema::hasColumn('order_items', 'total_price')
            ? 'oi.total_price'
            : (Schema::hasColumn('order_items', 'selling_price') && Schema::hasColumn('order_items', 'quantity')
                ? '(oi.selling_price * oi.quantity)'
                : '0');

        if ($groupCategory && $categoryCol) {
            $categoryNameExpr = $categoryCol === 'category_id'
                ? "COALESCE(CAST(p.$categoryCol AS CHAR), 'Chưa phân nhóm')"
                : "COALESCE(p.$categoryCol, 'Chưa phân nhóm')";

            $rows = $q->selectRaw("$categoryNameExpr as category_name")
                ->selectRaw("SUM($qtyExpr) as quantity")
                ->selectRaw("SUM($valueExpr) as order_value")
                ->groupBy('category_name')
                ->orderByDesc('order_value')
                ->get()
                ->map(fn ($r) => [
                    'category_name' => (string) $r->category_name,
                    'quantity' => (float) $r->quantity,
                    'order_value' => (float) $r->order_value,
                ])->values()->all();

            $columns = [
                ['key' => 'category_name', 'label' => 'Nhóm hàng', 'type' => 'text'],
                ['key' => 'quantity', 'label' => 'SL đặt', 'type' => 'number'],
                ['key' => 'order_value', 'label' => 'Giá trị hàng đặt', 'type' => 'money'],
            ];
            $title = 'Báo cáo đặt hàng theo nhóm hàng';
        } else {
            $nameExpr = $productNameCol ? "COALESCE(p.$productNameCol, CONCAT('Sản phẩm #', oi.product_id))" : "CONCAT('Sản phẩm #', oi.product_id)";
            $codeExpr = $productCodeCol ? "COALESCE(p.$productCodeCol, CAST(oi.product_id AS CHAR))" : "CAST(oi.product_id AS CHAR)";

            $q->selectRaw("$codeExpr as product_code")
                ->selectRaw("$nameExpr as product_name")
                ->selectRaw("SUM($qtyExpr) as quantity")
                ->selectRaw("SUM($valueExpr) as order_value");

            if ($mergeProduct) {
                $q->groupBy('oi.product_id', 'product_code', 'product_name');
            } else {
                $q->addSelect('o.id as order_id')
                    ->groupBy('o.id', 'oi.product_id', 'product_code', 'product_name');
            }

            $rows = $q->orderByDesc('order_value')->get()
                ->map(fn ($r) => [
                    'product_code' => (string) $r->product_code,
                    'product_name' => (string) $r->product_name,
                    'quantity' => (float) $r->quantity,
                    'order_value' => (float) $r->order_value,
                ])->values()->all();

            $columns = [
                ['key' => 'product_code', 'label' => 'Mã hàng', 'type' => 'text'],
                ['key' => 'product_name', 'label' => 'Tên hàng', 'type' => 'text'],
                ['key' => 'quantity', 'label' => 'SL đặt', 'type' => 'number'],
                ['key' => 'order_value', 'label' => 'Giá trị hàng đặt', 'type' => 'money'],
            ];
            $title = 'Báo cáo đặt hàng theo hàng hóa';
        }

        return [
            'ok' => true,
            'title' => $title,
            'columns' => $columns,
            'rows' => $rows,
            'summary' => [
                'quantity' => collect($rows)->sum('quantity'),
                'order_value' => collect($rows)->sum('order_value'),
            ],
            'chart' => array_slice(array_map(function ($row) use ($groupCategory) {
                return [
                    'label' => $groupCategory ? $row['category_name'] : $row['product_name'],
                    'value' => $row['order_value'],
                ];
            }, $rows), 0, 10),
        ];
    }

    private function transactionReport(
        Carbon $orderFrom,
        Carbon $orderTo,
        ?Carbon $deliveryFrom,
        ?Carbon $deliveryTo,
        string $status,
        string $customer,
        string $employee
    ): array {
        $q = DB::table('orders as o');

        if (Schema::hasTable('users') && Schema::hasColumn('orders', 'user_id')) {
            $q->leftJoin('users as u', 'u.id', '=', 'o.user_id');
        }

        $dateCol = $this->column('orders', ['order_date', 'created_at']);
        if ($dateCol) {
            $q->whereBetween(DB::raw("DATE(o.$dateCol)"), [
                $orderFrom->format('Y-m-d'),
                $orderTo->format('Y-m-d'),
            ]);
        }

        if ($deliveryFrom && $deliveryTo && Schema::hasColumn('orders', 'delivery_time')) {
            $q->whereBetween(DB::raw('DATE(o.delivery_time)'), [
                $deliveryFrom->format('Y-m-d'),
                $deliveryTo->format('Y-m-d'),
            ]);
        }

        if ($status !== '' && Schema::hasColumn('orders', 'status')) {
            $q->where('o.status', $status);
        }

        if ($customer !== '') {
            $q->where(function ($sub) use ($customer) {
                if (Schema::hasColumn('orders', 'customer_name')) {
                    $sub->orWhere('o.customer_name', 'like', "%{$customer}%");
                }
                if (Schema::hasColumn('orders', 'customer_phone')) {
                    $sub->orWhere('o.customer_phone', 'like', "%{$customer}%");
                }
            });
        }

        $orderEmployeeCol = $this->column('orders', [
            'employee_id',
            'user_id',
            'staff_id',
            'seller_id',
        ]);

        if ($employee !== '' && $orderEmployeeCol) {
            $q->where("o.{$orderEmployeeCol}", $employee);
        }

        $userNameCol = Schema::hasTable('users') ? $this->column('users', ['name', 'full_name', 'username', 'email']) : null;
        $employeeExpr = $userNameCol ? "COALESCE(u.$userNameCol, '')" : "''";

        $rows = $q->selectRaw('o.id as order_id')
            ->selectRaw((Schema::hasColumn('orders', 'order_date') ? 'o.order_date' : 'o.created_at') . ' as order_date')
            ->selectRaw((Schema::hasColumn('orders', 'customer_name') ? "COALESCE(o.customer_name, '')" : "''") . ' as customer_name')
            ->selectRaw("$employeeExpr as employee_name")
            ->selectRaw((Schema::hasColumn('orders', 'status') ? "COALESCE(o.status, '')" : "''") . ' as status')
            ->selectRaw((Schema::hasColumn('orders', 'total_amount') ? 'COALESCE(o.total_amount,0)' : '0') . ' as total_amount')
            ->orderByDesc('order_date')
            ->get()
            ->map(fn ($r) => [
                'order_code' => 'DH' . str_pad((string) $r->order_id, 6, '0', STR_PAD_LEFT),
                'order_date' => Carbon::parse($r->order_date)->format('d/m/Y H:i'),
                'customer_name' => (string) $r->customer_name,
                'employee_name' => (string) $r->employee_name,
                'status' => (string) $r->status,
                'total_amount' => (float) $r->total_amount,
            ])->values()->all();

        return [
            'ok' => true,
            'title' => 'Báo cáo đặt hàng theo giao dịch',
            'columns' => [
                ['key' => 'order_code', 'label' => 'Mã đặt hàng', 'type' => 'text'],
                ['key' => 'order_date', 'label' => 'Thời gian', 'type' => 'text'],
                ['key' => 'customer_name', 'label' => 'Khách hàng', 'type' => 'text'],
                ['key' => 'employee_name', 'label' => 'Nhân viên', 'type' => 'text'],
                ['key' => 'status', 'label' => 'Trạng thái', 'type' => 'text'],
                ['key' => 'total_amount', 'label' => 'Tổng tiền', 'type' => 'money'],
            ],
            'rows' => $rows,
            'summary' => [
                'total_amount' => collect($rows)->sum('total_amount'),
            ],
            'chart' => array_slice(array_map(fn ($row) => [
                'label' => $row['order_code'],
                'value' => $row['total_amount'],
            ], $rows), 0, 10),
        ];
    }

    private function employeeOptions(): array
    {
        if (!Schema::hasTable('employees')) {
            return [];
        }

        $idCol = $this->column('employees', [
            'id',
            'employee_id',
        ]);

        $userIdCol = $this->column('employees', [
            'user_id',
        ]);

        $nameCol = $this->column('employees', [
            'full_name',
            'name',
            'employee_name',
            'display_name',
        ]);

        $firstNameCol = $this->column('employees', [
            'first_name',
            'firstname',
        ]);

        $lastNameCol = $this->column('employees', [
            'last_name',
            'lastname',
        ]);

        $codeCol = $this->column('employees', [
            'code',
            'employee_code',
            'staff_code',
        ]);

        if (!$idCol) {
            return [];
        }

        $orderEmployeeCol = Schema::hasTable('orders')
            ? $this->column('orders', [
                'employee_id',
                'staff_id',
                'seller_id',
                'user_id',
            ])
            : null;

        $valueExpression = (
            $orderEmployeeCol === 'user_id' &&
            $userIdCol
        )
            ? "COALESCE({$userIdCol}, {$idCol})"
            : $idCol;

        if ($nameCol) {
            $nameExpression = "COALESCE({$nameCol}, '')";
        } elseif ($firstNameCol || $lastNameCol) {
            $first = $firstNameCol ? "COALESCE({$firstNameCol}, '')" : "''";
            $last = $lastNameCol ? "COALESCE({$lastNameCol}, '')" : "''";
            $nameExpression = "TRIM(CONCAT({$first}, ' ', {$last}))";
        } else {
            $nameExpression = "''";
        }

        $codeExpression = $codeCol
            ? "COALESCE({$codeCol}, '')"
            : "''";

        $query = DB::table('employees')
            ->selectRaw("
                {$valueExpression} AS id,
                {$nameExpression} AS employee_name,
                {$codeExpression} AS employee_code
            ");

        if (Schema::hasColumn('employees', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query
            ->get()
            ->map(function ($employee) {
                $name = trim((string) ($employee->employee_name ?? ''));
                $code = trim((string) ($employee->employee_code ?? ''));

                if ($name !== '' && $code !== '') {
                    $label = $code . ' - ' . $name;
                } elseif ($name !== '') {
                    $label = $name;
                } elseif ($code !== '') {
                    $label = $code;
                } else {
                    $label = 'Nhân viên #' . $employee->id;
                }

                return [
                    'id' => $employee->id,
                    'label' => $label,
                    'code' => $code,
                ];
            })
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();
    }

    private function statusOptions(): array
    {
        if (
            !Schema::hasTable('orders') ||
            !Schema::hasColumn('orders', 'status')
        ) {
            return [];
        }

        $labels = [
            'draft' => 'Phiếu tạm',
            'temp' => 'Phiếu tạm',
            'temporary' => 'Phiếu tạm',

            'pending' => 'Chờ xác nhận',

            'confirmed' => 'Đã xác nhận',
            'confirm' => 'Đã xác nhận',

            'processing' => 'Đang xử lý',

            'shipping' => 'Đang giao hàng',
            'delivering' => 'Đang giao hàng',
            'in_delivery' => 'Đang giao hàng',

            'completed' => 'Hoàn thành',
            'complete' => 'Hoàn thành',
            'done' => 'Hoàn thành',

            'cancelled' => 'Đã hủy',
            'canceled' => 'Đã hủy',

            'failed' => 'Thất bại',
        ];

        return DB::table('orders')
            ->whereNotNull('status')
            ->where('status', '<>', '')
            ->distinct()
            ->orderBy('status')
            ->pluck('status')
            ->map(function ($status) use ($labels) {
                $value = trim((string) $status);

                $key = strtolower(
                    str_replace([' ', '-'], '_', $value)
                );

                return [
                    /*
                     * value giữ nguyên tiếng Anh để lọc đúng dữ liệu.
                     * label là chữ tiếng Việt hiển thị cho người dùng.
                     */
                    'value' => $value,
                    'label' => $labels[$key] ?? $value,
                ];
            })
            ->values()
            ->all();
    }

    private function productTypeOptions(): array
    {
        if (!Schema::hasTable('products')) {
            return [];
        }

        $typeCol = $this->column('products', [
            'type',
            'product_type',
            'item_type',
        ]);

        if (!$typeCol) {
            return [];
        }

        $labels = [
            'combo' => 'Combo - đóng gói',
            'bundle' => 'Combo - đóng gói',
            'package' => 'Combo - đóng gói',
            'pack' => 'Combo - đóng gói',

            'product' => 'Hàng hóa',
            'goods' => 'Hàng hóa',
            'good' => 'Hàng hóa',
            'item' => 'Hàng hóa',
            'physical' => 'Hàng hóa',

            'service' => 'Dịch vụ',
            'services' => 'Dịch vụ',
        ];

        return DB::table('products')
            ->whereNotNull($typeCol)
            ->where($typeCol, '<>', '')
            ->distinct()
            ->orderBy($typeCol)
            ->pluck($typeCol)
            ->map(function ($type) use ($labels) {
                $value = trim((string) $type);

                $key = strtolower(
                    str_replace([' ', '-'], '_', $value)
                );

                return [
                    'value' => $value,
                    'label' => $labels[$key] ?? $value,
                ];
            })
            ->values()
            ->all();
    }

    private function resolveRange(string $preset, string $from, string $to, string $defaultLabel): array
    {
        $today = now()->startOfDay();

        if ($preset === 'all') {
            return [null, null, 'Toàn thời gian'];
        }

        if ($preset === 'custom' && $from !== '' && $to !== '') {
            $start = $this->parseDate($from) ?? $today->copy();
            $end = $this->parseDate($to) ?? $start->copy();

            if ($end->lt($start)) {
                [$start, $end] = [$end, $start];
            }

            return [$start, $end, 'Từ ngày ' . $start->format('d/m/Y') . ' đến ngày ' . $end->format('d/m/Y')];
        }

        return match ($preset) {
            'today' => [$today->copy(), $today->copy(), 'Hôm nay'],
            'yesterday' => [$today->copy()->subDay(), $today->copy()->subDay(), 'Hôm qua'],
            'last_7_days' => [$today->copy()->subDays(6), $today->copy(), '7 ngày qua'],
            'last_week' => [
                $today->copy()->subWeek()->startOfWeek(),
                $today->copy()->subWeek()->endOfWeek(),
                'Tuần trước',
            ],
            'this_month' => [$today->copy()->startOfMonth(), $today->copy()->endOfMonth(), 'Tháng này'],
            'last_month' => [
                $today->copy()->subMonthNoOverflow()->startOfMonth(),
                $today->copy()->subMonthNoOverflow()->endOfMonth(),
                'Tháng trước',
            ],
            default => [$today->copy()->startOfWeek(), $today->copy()->endOfWeek(), $defaultLabel],
        };
    }

    private function parseDate(string $value): ?Carbon
    {
        foreach (['Y-m-d', 'd/m/Y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->startOfDay();
            } catch (\Throwable) {
            }
        }

        return null;
    }

    private function column(string $table, array $names): ?string
    {
        foreach ($names as $name) {
            if (Schema::hasColumn($table, $name)) {
                return $name;
            }
        }

        return null;
    }

    private function emptyReport(string $title, string $message): array
    {
        return [
            'ok' => true,
            'title' => $title,
            'range_label' => '',
            'generated_at' => now()->format('d/m/Y H:i'),
            'orientation' => 'vertical',
            'columns' => [],
            'rows' => [],
            'summary' => [],
            'chart' => [],
            'message' => $message,
        ];
    }
}
