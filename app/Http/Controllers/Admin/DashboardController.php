<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard');
    }

    public function data(Request $request): JsonResponse
    {
        try {
            [$from, $to] = $this->resolveRange((string) $request->input('period', 'this_month'));
            $section = (string) $request->input('section', 'all');

            $data = ['ok' => true];

            if (in_array($section, ['all', 'summary'], true)) {
                $data['summary'] = $this->todaySummary();
                $data['store_metrics'] = $this->storeMetrics();
            }

            if (in_array($section, ['all', 'chart'], true)) {
                $data['chart'] = $this->salesChart(
                    $from,
                    $to,
                    (string) $request->input('group_by', 'day')
                );
            }

            if (in_array($section, ['all', 'products'], true)) {
                $data['top_products'] = $this->topProducts(
                    $from,
                    $to,
                    (string) $request->input('metric', 'revenue')
                );
            }

            if (in_array($section, ['all', 'customers'], true)) {
                $data['top_customers'] = $this->topCustomers($from, $to);
            }

            if (in_array($section, ['all', 'activity'], true)) {
                $data['recent_activities'] = $this->recentActivities();
            }

            return response()->json($data);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'ok' => false,
                'message' => 'Không tải được dữ liệu tổng quan.',
                'error' => app()->isLocal() ? $e->getMessage() : null,
            ], 500);
        }
    }

    private function todaySummary(): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $todayOrders = $this->completedOrders($today, $today);
        $yesterdayOrders = $this->completedOrders($yesterday, $yesterday);

        $todayRevenue = $todayOrders->sum(fn ($order) => $this->orderAmount($order));
        $yesterdayRevenue = $yesterdayOrders->sum(fn ($order) => $this->orderAmount($order));

        $percent = $yesterdayRevenue > 0
            ? (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100
            : ($todayRevenue > 0 ? 100 : 0);

        return [
            'revenue' => round($todayRevenue),
            'completed_orders' => $todayOrders->count(),
            'net_revenue' => round($todayRevenue),
            'comparison_percent' => round($percent, 1),
        ];
    }

    private function storeMetrics(): array
    {
        $products = Schema::hasTable('products')
            ? DB::table('products')->select('stock_quantity')->get()
            : collect();

        return [
            'products' => $products->count(),
            'stock_quantity' => (int) $products->sum(fn ($item) => max(0, (int) ($item->stock_quantity ?? 0))),
            'low_stock' => $products->filter(fn ($item) => (int) ($item->stock_quantity ?? 0) <= 5)->count(),
            'customers' => Schema::hasTable('customers') ? DB::table('customers')->count() : 0,
            'processing_orders' => Schema::hasTable('orders')
                ? DB::table('orders')->where('status', 'processing')->count()
                : 0,
        ];
    }

    private function salesChart(Carbon $from, Carbon $to, string $groupBy): array
    {
        $orders = $this->completedOrders($from, $to);
        $groupBy = in_array($groupBy, ['day', 'hour', 'weekday'], true) ? $groupBy : 'day';

        if ($groupBy === 'hour') {
            $points = collect(range(0, 23))->map(function (int $hour) use ($orders) {
                $value = $orders->filter(function ($order) use ($hour) {
                    $date = $this->orderDate($order);

                    return $date && $date->hour === $hour;
                })->sum(fn ($order) => $this->orderAmount($order));

                $label = str_pad((string) $hour, 2, '0', STR_PAD_LEFT);

                return [
                    'label_vi' => $label,
                    'label_en' => $label,
                    'value' => round($value),
                ];
            })->values();

            return [
                'group_by' => 'hour',
                'points' => $points,
                'total' => round($orders->sum(fn ($order) => $this->orderAmount($order))),
            ];
        }

        if ($groupBy === 'weekday') {
            $labels = [
                1 => ['T2', 'Mon'],
                2 => ['T3', 'Tue'],
                3 => ['T4', 'Wed'],
                4 => ['T5', 'Thu'],
                5 => ['T6', 'Fri'],
                6 => ['T7', 'Sat'],
                7 => ['CN', 'Sun'],
            ];

            $points = collect($labels)->map(function (array $label, int $weekday) use ($orders) {
                $value = $orders->filter(function ($order) use ($weekday) {
                    $date = $this->orderDate($order);

                    return $date && $date->isoWeekday() === $weekday;
                })->sum(fn ($order) => $this->orderAmount($order));

                return [
                    'label_vi' => $label[0],
                    'label_en' => $label[1],
                    'value' => round($value),
                ];
            })->values();

            return [
                'group_by' => 'weekday',
                'points' => $points,
                'total' => round($orders->sum(fn ($order) => $this->orderAmount($order))),
            ];
        }

        $points = collect();
        $date = $from->copy()->startOfDay();

        while ($date->lte($to)) {
            $key = $date->toDateString();

            $value = $orders->filter(function ($order) use ($key) {
                $orderDate = $this->orderDate($order);

                return $orderDate && $orderDate->toDateString() === $key;
            })->sum(fn ($order) => $this->orderAmount($order));

            $points->push([
                'label_vi' => $date->format('d/m'),
                'label_en' => $date->format('m/d'),
                'value' => round($value),
            ]);

            $date->addDay();
        }

        return [
            'group_by' => 'day',
            'points' => $points,
            'total' => round($orders->sum(fn ($order) => $this->orderAmount($order))),
        ];
    }

    private function topProducts(Carbon $from, Carbon $to, string $metric): array
    {
        if (
            ! Schema::hasTable('orders')
            || ! Schema::hasTable('order_items')
            || ! Schema::hasTable('products')
        ) {
            return [];
        }

        $metric = $metric === 'quantity' ? 'quantity' : 'revenue';

        $rows = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.order_date', [$from->toDateString(), $to->toDateString()])
            ->get([
                'order_items.product_id',
                'order_items.quantity',
                'order_items.selling_price',
                'order_items.total_price',
                'products.name as product_name',
                'products.code as product_code',
            ]);

        return $rows
            ->groupBy(fn ($item) => (string) ($item->product_id ?? 'unknown'))
            ->map(function (Collection $items) use ($metric) {
                $first = $items->first();
                $quantity = $items->sum(fn ($item) => (float) ($item->quantity ?? 0));
                $revenue = $items->sum(function ($item) {
                    return $item->total_price !== null
                        ? (float) $item->total_price
                        : (float) ($item->quantity ?? 0) * (float) ($item->selling_price ?? 0);
                });

                return [
                    'name' => $first->product_name ?: ($first->product_code ?: 'Sản phẩm'),
                    'quantity' => round($quantity, 2),
                    'revenue' => round($revenue),
                    'value' => $metric === 'quantity' ? round($quantity, 2) : round($revenue),
                ];
            })
            ->sortByDesc('value')
            ->take(10)
            ->values()
            ->all();
    }

    private function topCustomers(Carbon $from, Carbon $to): array
    {
        return $this->completedOrders($from, $to)
            ->groupBy(function ($order) {
                $name = trim((string) ($order->customer_name ?? ''));

                return mb_strtolower($name !== '' ? $name : 'Khách lẻ');
            })
            ->map(function (Collection $orders) {
                $name = trim((string) ($orders->first()->customer_name ?? ''));

                return [
                    'name' => $name !== '' ? $name : 'Khách lẻ',
                    'orders' => $orders->count(),
                    'value' => round($orders->sum(fn ($order) => $this->orderAmount($order))),
                ];
            })
            ->sortByDesc('value')
            ->take(10)
            ->values()
            ->all();
    }

    private function recentActivities(): array
    {
        $activities = collect();

        if (Schema::hasTable('orders')) {
            $rows = DB::table('orders')
                ->leftJoin('users', 'users.id', '=', 'orders.user_id')
                ->orderByDesc('orders.created_at')
                ->limit(12)
                ->get([
                    'orders.status',
                    'orders.customer_name',
                    'orders.total_amount',
                    'orders.customer_need_pay',
                    'orders.created_at',
                    'orders.order_date',
                    'users.name as user_name',
                ]);

            foreach ($rows as $row) {
                $status = (string) ($row->status ?? '');

                $activities->push($this->activity(
                    type: 'order',
                    actionVi: match ($status) {
                        'cancelled' => 'Hủy đơn hàng',
                        'processing' => 'Đơn hàng đang xử lý',
                        default => 'Bán đơn hàng',
                    },
                    actionEn: match ($status) {
                        'cancelled' => 'Cancelled an order',
                        'processing' => 'Processing an order',
                        default => 'Sold an order',
                    },
                    userName: $row->user_name ?: 'Hệ thống',
                    amount: $row->customer_need_pay ?? $row->total_amount ?? 0,
                    date: $row->created_at ?: $row->order_date,
                ));
            }
        }

        if (Schema::hasTable('purchase_orders')) {
            $rows = DB::table('purchase_orders')
                ->leftJoin('users', 'users.id', '=', 'purchase_orders.user_id')
                ->orderByDesc('purchase_orders.created_at')
                ->limit(10)
                ->get([
                    'purchase_orders.total_amount',
                    'purchase_orders.created_at',
                    'purchase_orders.purchase_date',
                    'users.name as user_name',
                ]);

            foreach ($rows as $row) {
                $activities->push($this->activity(
                    type: 'purchase',
                    actionVi: 'Nhập hàng',
                    actionEn: 'Created a purchase order',
                    userName: $row->user_name ?: 'Hệ thống',
                    amount: $row->total_amount ?? 0,
                    date: $row->created_at ?: $row->purchase_date,
                ));
            }
        }

        if (Schema::hasTable('purchase_returns')) {
            $rows = DB::table('purchase_returns')
                ->leftJoin('users', 'users.id', '=', 'purchase_returns.user_id')
                ->orderByDesc('purchase_returns.created_at')
                ->limit(10)
                ->get([
                    'purchase_returns.total_amount',
                    'purchase_returns.created_at',
                    'purchase_returns.return_date',
                    'users.name as user_name',
                ]);

            foreach ($rows as $row) {
                $activities->push($this->activity(
                    type: 'purchase_return',
                    actionVi: 'Trả hàng nhập',
                    actionEn: 'Returned purchased goods',
                    userName: $row->user_name ?: 'Hệ thống',
                    amount: $row->total_amount ?? 0,
                    date: $row->created_at ?: $row->return_date,
                ));
            }
        }

        return $activities
            ->filter(fn ($item) => $item['timestamp'] !== null)
            ->sortByDesc('timestamp')
            ->take(18)
            ->values()
            ->all();
    }

    private function activity(
        string $type,
        string $actionVi,
        string $actionEn,
        string $userName,
        float|int|string $amount,
        mixed $date,
    ): array {
        $carbon = $date ? Carbon::parse($date) : null;

        return [
            'type' => $type,
            'action_vi' => $actionVi,
            'action_en' => $actionEn,
            'user_name' => $userName,
            'amount' => round((float) $amount),
            'timestamp' => $carbon?->timestamp,
            'time_vi' => $carbon?->copy()->locale('vi')->diffForHumans(),
            'time_en' => $carbon?->copy()->locale('en')->diffForHumans(),
        ];
    }

    private function completedOrders(Carbon $from, Carbon $to): Collection
    {
        if (! Schema::hasTable('orders')) {
            return collect();
        }

        return DB::table('orders')
            ->where('status', 'completed')
            ->whereBetween('order_date', [$from->toDateString(), $to->toDateString()])
            ->get([
                'customer_name',
                'customer_need_pay',
                'total_amount',
                'discount_amount',
                'order_date',
                'created_at',
            ]);
    }

    private function orderAmount(object $order): float
    {
        if ($order->customer_need_pay !== null) {
            return (float) $order->customer_need_pay;
        }

        return max(
            0,
            (float) ($order->total_amount ?? 0) - (float) ($order->discount_amount ?? 0)
        );
    }

    private function orderDate(object $order): ?Carbon
    {
        $date = $order->created_at ?? $order->order_date ?? null;

        return $date ? Carbon::parse($date) : null;
    }

    private function resolveRange(string $period): array
    {
        $today = Carbon::today();

        return match ($period) {
            'today' => [$today->copy(), $today->copy()->endOfDay()],
            'yesterday' => [$today->copy()->subDay(), $today->copy()->subDay()->endOfDay()],
            '7days' => [$today->copy()->subDays(6), $today->copy()->endOfDay()],
            'last_month' => [
                $today->copy()->subMonthNoOverflow()->startOfMonth(),
                $today->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            default => [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()],
        };
    }
}
