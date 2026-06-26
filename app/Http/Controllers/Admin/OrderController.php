<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SalesChannel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /** @var array<int,string> */
    private array $cityCache = [];

    public function index()
    {
        $orders = Order::with(['customer', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::where('status', true)->orderBy('name')->get();
        $products = Product::where('status', true)->orderBy('name')->get();

        return view('admin.orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'order_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
            'sale_type' => ['nullable', 'string', 'max:255'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'array', 'min:1'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'selling_price' => ['required', 'array', 'min:1'],
            'selling_price.*' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $order = DB::transaction(function () use ($request) {
                $totalAmount = 0;

                foreach ($request->product_id as $index => $productId) {
                    $product = Product::findOrFail($productId);
                    $quantity = (int) $request->quantity[$index];
                    $sellingPrice = (float) $request->selling_price[$index];

                    if ($product->stock_quantity < $quantity) {
                        throw new \Exception("Sản phẩm {$product->name} không đủ tồn kho. Hiện còn {$product->stock_quantity}.");
                    }

                    $totalAmount += $quantity * $sellingPrice;
                }

                $customer = $request->filled('customer_id') ? Customer::find($request->customer_id) : null;

                $order = Order::create([
                    'code' => $this->generateOrderCode(),
                    'customer_id' => $request->customer_id,
                    'customer_name' => $customer?->name,
                    'customer_phone' => $customer?->phone,
                    'user_id' => auth()->id(),
                    'order_date' => $request->order_date ?? now()->toDateString(),
                    'total_amount' => $totalAmount,
                    'discount_amount' => 0,
                    'customer_need_pay' => $totalAmount,
                    'sale_type' => $request->sale_type ?? 'Bán trực tiếp',
                    'status' => 'completed',
                    'note' => $request->note,
                ]);

                foreach ($request->product_id as $index => $productId) {
                    $product = Product::findOrFail($productId);
                    $quantity = (int) $request->quantity[$index];
                    $sellingPrice = (float) $request->selling_price[$index];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'selling_price' => $sellingPrice,
                        'total_price' => $quantity * $sellingPrice,
                    ]);

                    $product->update([
                        'stock_quantity' => $product->stock_quantity - $quantity,
                    ]);
                }

                return $order->load(['customer', 'user', 'items.product']);
            });

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tạo đơn hàng thành công. Tồn kho đã được trừ.',
                    'order' => $this->formatOrderForApi($order),
                ]);
            }

            return redirect()->route('admin.orders.index')
                ->with('success', 'Tạo đơn hàng thành công. Tồn kho đã được trừ.');
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withInput()->withErrors(['stock' => $e->getMessage()]);
        }
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'user', 'items.product']);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'order' => $this->formatOrderForApi($order),
            ]);
        }

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['customer', 'user', 'items.product']);

        $customers = Customer::where('status', true)->orderBy('name')->get();
        $products = Product::where('status', true)->orderBy('name')->get();

        return view('admin.orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'order_date' => ['nullable', 'date'],
            'status' => ['required', 'in:processing,completed,cancelled'],
            'note' => ['nullable', 'string'],
            'sale_type' => ['nullable', 'string', 'max:255'],
        ]);

        $customer = !empty($validated['customer_id']) ? Customer::find($validated['customer_id']) : null;

        $order->update([
            'customer_id' => $validated['customer_id'] ?? null,
            'customer_name' => $customer?->name ?? $order->customer_name,
            'customer_phone' => $customer?->phone ?? $order->customer_phone,
            'order_date' => $validated['order_date'] ?? $order->order_date,
            'status' => $validated['status'],
            'sale_type' => $validated['sale_type'] ?? $order->sale_type,
            'note' => $validated['note'] ?? null,
        ]);

        $order->load(['customer', 'user', 'items.product']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật đơn hàng thành công.',
                'order' => $this->formatOrderForApi($order),
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Cập nhật đơn hàng thành công.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:processing,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);
        $order->load(['customer', 'user', 'items.product']);

        $statusText = $this->getStatusText($validated['status']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã chuyển trạng thái đơn hàng sang: ' . $statusText . '.',
                'order' => $this->formatOrderForApi($order),
            ]);
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đã chuyển trạng thái đơn hàng sang: ' . $statusText . '.');
    }
public function updateNote(Request $request, Order $order)
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $order->update(['note' => $validated['note'] ?? '']);

        return response()->json([
            'success' => true,
            'message' => 'Hóa đơn ' . ($order->code ?? '') . ' được cập nhật thành công',
        ]);
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'Không đọc được file.');
        }

        fgetcsv($handle); // bỏ dòng tiêu đề

        $grouped = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $code = trim($row[0] ?? '');
            if ($code === '') {
                continue;
            }
            $grouped[$code][] = $row;
        }
        fclose($handle);

        $created = 0;
        $skipped = 0;

        foreach ($grouped as $code => $rows) {
            if (Order::where('code', $code)->exists()) {
                $skipped++;
                continue;
            }

            $first = $rows[0];
            $customerName = trim($first[1] ?? '');
            $customerPhone = trim($first[2] ?? '');
            $orderDateRaw = trim($first[3] ?? '');
            $statusRaw = strtolower(trim($first[4] ?? 'completed'));
            $status = in_array($statusRaw, ['processing', 'completed', 'cancelled']) ? $statusRaw : 'completed';
            $orderDate = $orderDateRaw !== '' ? date('Y-m-d', strtotime($orderDateRaw)) : now()->toDateString();

            $customer = $customerPhone !== '' ? Customer::where('phone', $customerPhone)->first() : null;

            $items = [];
            $totalAmount = 0;
            foreach ($rows as $r) {
                $productCode = trim($r[5] ?? '');
                $quantity = (int) ($r[6] ?? 0);
                $price = (float) preg_replace('/[^0-9]/', '', (string) ($r[7] ?? '0'));

                if ($productCode === '' || $quantity <= 0) {
                    continue;
                }

                $product = Product::where('code', $productCode)->first();
                if (!$product) {
                    continue;
                }

                $lineTotal = $quantity * $price;
                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'selling_price' => $price,
                    'total_price' => $lineTotal,
                ];
                $totalAmount += $lineTotal;
            }

            if (empty($items)) {
                $skipped++;
                continue;
            }

            DB::transaction(function () use ($code, $customer, $customerName, $customerPhone, $orderDate, $status, $totalAmount, $items) {
                $order = Order::create([
                    'code' => $code,
                    'customer_id' => $customer?->id,
                    'customer_name' => $customer?->name ?? ($customerName !== '' ? $customerName : null),
                    'customer_phone' => $customer?->phone ?? ($customerPhone !== '' ? $customerPhone : null),
                    'user_id' => auth()->id(),
                    'order_date' => $orderDate,
                    'total_amount' => $totalAmount,
                    'discount_amount' => 0,
                    'customer_need_pay' => $totalAmount,
                    'sale_type' => 'Bán trực tiếp',
                    'status' => $status,
                    'note' => null,
                ]);

                foreach ($items as $item) {
                    $item['order_id'] = $order->id;
                    OrderItem::create($item);
                }
            });

            $created++;
        }

        return back()->with('success', "Import xong: tạo {$created} đơn, bỏ qua {$skipped} đơn (đã tồn tại hoặc không có món hợp lệ).");
    }


   public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Chưa chọn đơn nào.'], 422);
        }

        $count = 0;
        try {
            DB::transaction(function () use ($ids, &$count) {
                $orders = Order::with('items.product')->whereIn('id', $ids)->get();
                foreach ($orders as $order) {
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->update([
                                'stock_quantity' => $item->product->stock_quantity + $item->quantity,
                            ]);
                        }
                    }
                    $order->delete();
                    $count++;
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa ' . $count . ' đơn hàng. Tồn kho đã được cộng lại.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function destroy(Request $request, Order $order)
    {
        try {
            DB::transaction(function () use ($order) {
                $order->load('items.product');

                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->update([
                            'stock_quantity' => $item->product->stock_quantity + $item->quantity,
                        ]);
                    }
                }

                $order->delete();
            });

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Xóa đơn hàng thành công. Tồn kho đã được cộng lại.',
                ]);
            }

            return redirect()->route('admin.orders.index')
                ->with('success', 'Xóa đơn hàng thành công. Tồn kho đã được cộng lại.');
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['order' => $e->getMessage()]);
        }
    }

    public function apiIndex()
    {
        $orders = Order::with(['customer', 'user', 'items.product'])
            ->latest()
            ->get()
            ->map(fn (Order $order) => $this->formatOrderForApi($order))
            ->values();

        $channels = SalesChannel::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'orders' => $orders,
            'channels' => $channels,
        ]);
    }

    public function storeSalesChannel(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);

        $channel = SalesChannel::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã thêm kênh bán "' . $channel->name . '".',
            'channel' => ['id' => $channel->id, 'name' => $channel->name],
        ]);
    }

    private function cityName(?int $cityId): string
    {
        if (!$cityId) {
            return '';
        }
        if (!array_key_exists($cityId, $this->cityCache)) {
            $this->cityCache[$cityId] = (string) (DB::table('cities')->where('id', $cityId)->value('name') ?? '');
        }
        return $this->cityCache[$cityId];
    }
    private function formatOrderForApi(Order $order): array
    {
        return [
           'id' => $order->id,
            'code' => $order->code ?? $this->generateOrderCodeForDisplay($order),
            'customer_id' => $order->customer_id,
            'user_id' => $order->user_id,
            'city_id' => $order->receiver_city_id,
            'city_name' => $this->cityName($order->receiver_city_id),
            'payment_method' => $order->payment_method ?? '',
            'customer_name' => $order->customer?->name ?? $order->customer_name ?? 'Khách lẻ',
            'customer_phone' => $order->customer?->phone ?? $order->customer_phone ?? '',
            'order_date' => $this->formatOrderDate($order->order_date),
            'user_name' => $order->user?->name ?? '---',
            'seller_name' => $order->user?->name ?? '---',
            'sale_type' => $order->sale_type ?? 'Bán trực tiếp',
            'total_amount' => number_format($order->total_amount ?? 0, 0, ',', '.'),
            'paid_amount' => number_format($order->customer_need_pay ?? $order->total_amount ?? 0, 0, ',', '.'),
            'discount_amount' => number_format($order->discount_amount ?? 0, 0, ',', '.'),
            'customer_need_pay' => number_format($order->customer_need_pay ?? $order->total_amount ?? 0, 0, ',', '.'),
            'note' => $order->note ?? '',
            'status' => $order->status ?? 'processing',
            'status_text' => $this->getStatusText($order->status ?? 'processing'),
            'update_url' => route('admin.orders.update', $order),
            'delete_url' => route('admin.orders.destroy', $order),
            'status_url' => route('admin.orders.update-status', $order),
            'items' => $order->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_code' => $item->product?->code ?? '---',
                    'product_name' => $item->product?->name ?? 'Sản phẩm đã xóa',
                    'quantity' => $item->quantity ?? 0,
                    'selling_price' => number_format($item->selling_price ?? 0, 0, ',', '.'),
                    'unit_price' => number_format($item->selling_price ?? 0, 0, ',', '.'),
                    'discount' => 0,
                    'sale_price' => number_format($item->selling_price ?? 0, 0, ',', '.'),
                    'total_price' => number_format($item->total_price ?? 0, 0, ',', '.'),
                ];
            })->values(),
        ];
    }

    private function generateOrderCode(): string
    {
        do {
            $code = 'DH-' . strtoupper(Str::random(8));
        } while (Order::where('code', $code)->exists());

        return $code;
    }

    private function generateOrderCodeForDisplay(Order $order): string
    {
        return 'DH-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT);
    }

    private function getStatusText(?string $status): string
    {
        return match ($status) {
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'processing' => 'Đang xử lý',
            default => 'Đang xử lý',
        };
    }

    private function formatOrderDate($date): string
    {
        if (!$date) {
            return '';
        }

        try {
            return Carbon::parse($date)->format('d/m/Y');
        } catch (\Exception $e) {
            return (string) $date;
        }
    }
}
