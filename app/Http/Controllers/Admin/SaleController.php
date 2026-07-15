<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $editingOrder = null;
        $editingOrderData = null;
        $editingQuantities = [];

        $returnMode = false;
        $returnOrderId = null;

        // order_id = SỬA ; copy_id = SAO CHÉP ; return_id = TRẢ HÀNG
        $sourceId = $request->order_id ?: ($request->copy_id ?: $request->return_id);
        $isCopy = $request->filled('copy_id') && !$request->filled('order_id');
        $isReturn = $request->filled('return_id') && !$request->filled('order_id') && !$request->filled('copy_id');
        $returnMode = $isReturn;
        $returnOrderId = $isReturn ? $request->return_id : null;

        if ($sourceId) {
            $sourceOrder = Order::with(['customer', 'user', 'items.product'])
                ->findOrFail($sourceId);

            // Chỉ "khóa" vào đơn gốc khi SỬA. Sao chép / Trả hàng để order_id trống.
            if (!$isCopy && !$isReturn) {
                $editingOrder = $sourceOrder;
                foreach ($sourceOrder->items as $item) {
                    $editingQuantities[$item->product_id] = ($editingQuantities[$item->product_id] ?? 0) + (int) $item->quantity;
                }
            }

            $editingOrderData = [
                'id' => $sourceOrder->id,
                'code' => ($isCopy ? 'Copy_' : ($isReturn ? 'TraHang_' : '')) . ($sourceOrder->code ?? ('DH-' . str_pad((string) $sourceOrder->id, 6, '0', STR_PAD_LEFT))),
                'customer_id' => $sourceOrder->customer_id,
                'customer_name' => $sourceOrder->customer?->name ?? $sourceOrder->customer_name ?? 'Khách lẻ',
                'customer_phone' => $sourceOrder->customer?->phone ?? $sourceOrder->customer_phone ?? '',
                'receiver_name' => $sourceOrder->receiver_name ?? '',
                'receiver_phone' => $sourceOrder->receiver_phone ?? '',
                'receiver_address' => $sourceOrder->receiver_address ?? '',
                'note' => $sourceOrder->note ?? '',
                'order_date' => $sourceOrder->order_date
                    ? \Carbon\Carbon::parse($sourceOrder->order_date)->format('d/m/Y H:i')
                    : now()->format('d/m/Y H:i'),
                'items' => $sourceOrder->items->map(function ($item) {
                    return [
                        'id' => $item->product_id,
                        'code' => $item->product?->code ?? '',
                        'name' => $item->product?->name ?? 'Sản phẩm đã xóa',
                        'price' => (float) ($item->selling_price ?? 0),
                        'quantity' => (int) ($item->quantity ?? 1),
                        'stock' => (int) (($item->product?->stock_quantity ?? 0) + ($item->quantity ?? 0)),
                    ];
                })->values(),
            ];
        }

        $products = Product::with('category')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $customers = Customer::where('status', true)
            ->orderBy('name')
            ->get();

      return view('admin.sales.index', compact(
            'products',
            'customers',
            'editingOrder',
            'editingOrderData',
            'editingQuantities',
            'returnMode',
            'returnOrderId'
        ));
    }
    public function storeReturn(Request $request)
    {
        $request->validate([
            'return_order_id' => ['nullable', 'exists:orders,id'],
            'cart_json' => ['required', 'string'],
            'return_fee' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ], [
            'cart_json.required' => 'Chưa chọn hàng để trả.',
        ]);

        $items = json_decode($request->cart_json, true);

        if (!is_array($items) || count($items) === 0) {
            return back()->withErrors(['cart_json' => 'Chưa chọn hàng để trả.']);
        }

        $order = $request->filled('return_order_id')
            ? Order::with('customer')->find($request->return_order_id)
            : null;

        try {
            $return = DB::transaction(function () use ($request, $order, $items) {
                $rows = [];
                $totalAmount = 0;

                foreach ($items as $it) {
                    $pid = (int) ($it['id'] ?? 0);
                    $qty = (int) ($it['quantity'] ?? 0);
                    $price = (float) ($it['price'] ?? 0);

                    if ($pid <= 0 || $qty <= 0) {
                        continue;
                    }

                    $product = Product::find($pid);
                    $lineTotal = $qty * $price;

                    $rows[] = [
                        'product_id' => $pid,
                        'product_name' => $product?->name ?? ($it['name'] ?? 'Sản phẩm'),
                        'quantity' => $qty,
                        'price' => $price,
                        'total_price' => $lineTotal,
                    ];
                    $totalAmount += $lineTotal;
                }

                if (empty($rows)) {
                    throw new \Exception('Chưa chọn số lượng trả hợp lệ.');
                }

                $fee = (float) ($request->return_fee ?? 0);
                $refund = max(0, $totalAmount - $fee);

                $return = OrderReturn::create([
                    'code' => $this->generateReturnCode(),
                    'order_id' => $order?->id,
                    'customer_id' => $order?->customer_id,
                    'customer_name' => $order?->customer?->name ?? $order?->customer_name,
                    'customer_phone' => $order?->customer?->phone ?? $order?->customer_phone,
                    'user_id' => auth()->id(),
                    'return_date' => now()->toDateString(),
                    'total_amount' => $totalAmount,
                    'return_fee' => $fee,
                    'refund_amount' => $refund,
                    'note' => $request->note,
                ]);

                foreach ($rows as $row) {
                    $row['order_return_id'] = $return->id;
                    OrderReturnItem::create($row);

                    $product = Product::find($row['product_id']);
                    if ($product) {
                        $product->update([
                            'stock_quantity' => (int) $product->stock_quantity + (int) $row['quantity'],
                        ]);
                    }
                }

                return $return;
            });

            return redirect()->route('admin.returns.index')
                ->with('success', 'Tạo phiếu trả hàng ' . $return->code . ' thành công. Tồn kho đã được cộng lại.');
        } catch (\Exception $e) {
            return back()->withErrors(['cart_json' => $e->getMessage()]);
        }
    }

    private function generateReturnCode(): string
    {
        do {
            $code = 'TH-' . str_pad((string) ((int) OrderReturn::max('id') + 1), 6, '0', STR_PAD_LEFT);
        } while (OrderReturn::where('code', $code)->exists());

        return $code;
    }

   public function checkout(Request $request)
    {
        $request->validate([
            'order_id' => ['nullable', 'exists:orders,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'cart_json' => ['required', 'string'],
            'note' => ['nullable', 'string'],
            'receiver_name' => ['nullable', 'string', 'max:255'],
            'receiver_phone' => ['nullable', 'string', 'max:50'],
            'receiver_address' => ['nullable', 'string', 'max:1000'],
            'customer_payment' => ['nullable', 'numeric', 'min:0'],
        ], [
            'cart_json.required' => 'Giỏ hàng đang trống, vui lòng chọn sản phẩm.',
        ]);

        $cartItems = json_decode($request->cart_json, true);

        if (!is_array($cartItems) || count($cartItems) === 0) {
            return $this->checkoutError($request, 'Giỏ hàng đang trống, vui lòng chọn sản phẩm.');
        }

        try {
            $order = DB::transaction(function () use ($request, $cartItems) {
                $order = null;

                if ($request->filled('order_id')) {
                    $order = Order::with('items.product')
                        ->lockForUpdate()
                        ->findOrFail($request->order_id);

                    foreach ($order->items as $oldItem) {
                        if ($oldItem->product) {
                            $oldItem->product->update([
                                'stock_quantity' => (int) $oldItem->product->stock_quantity + (int) $oldItem->quantity,
                            ]);
                        }
                    }

                    $order->items()->delete();
                }

                $totalAmount = 0;
                $checkedItems = [];

                foreach ($cartItems as $item) {
                    $productId = (int) ($item['id'] ?? 0);
                    $quantity = (int) ($item['quantity'] ?? 0);

                    if ($productId <= 0 || $quantity <= 0) {
                        throw new \Exception('Dữ liệu sản phẩm trong giỏ hàng không hợp lệ.');
                    }

                    $product = Product::lockForUpdate()->findOrFail($productId);

                    if (!$product->status) {
                        throw new \Exception("Sản phẩm {$product->name} đang ngừng bán.");
                    }

                    if ((int) $product->stock_quantity < $quantity) {
                        throw new \Exception("Sản phẩm {$product->name} không đủ tồn kho. Hiện còn {$product->stock_quantity}.");
                    }

                    $sellingPrice = (float) ($product->selling_price ?? 0);
                    $lineTotal = $quantity * $sellingPrice;
                    $totalAmount += $lineTotal;

                    $checkedItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'selling_price' => $sellingPrice,
                        'total_price' => $lineTotal,
                    ];
                }

                $customer = null;

                if ($request->filled('customer_id')) {
                    $customer = Customer::find($request->customer_id);
                }




                $orderData = [
                    'customer_id' => $customer?->id,
                    'user_id' => auth()->id(),
                    'order_date' => now()->toDateString(),
                    'total_amount' => $totalAmount,
                    'status' => 'completed',
                    'note' => $request->note,
                ];

                if (Schema::hasColumn('orders', 'customer_name')) {
                    $orderData['customer_name'] = $customer?->name ?? 'Khách lẻ';
                }

                if (Schema::hasColumn('orders', 'customer_phone')) {
                    $orderData['customer_phone'] = $customer?->phone;
                }

                if (Schema::hasColumn('orders', 'receiver_name')) {
                    $orderData['receiver_name'] = $request->receiver_name;
                }

                if (Schema::hasColumn('orders', 'receiver_phone')) {
                    $orderData['receiver_phone'] = $request->receiver_phone;
                }

                if (Schema::hasColumn('orders', 'receiver_address')) {
                    $orderData['receiver_address'] = $request->receiver_address;
                }

                if (Schema::hasColumn('orders', 'discount_amount')) {
                    $orderData['discount_amount'] = 0;
                }

                if (Schema::hasColumn('orders', 'customer_need_pay')) {
                    $orderData['customer_need_pay'] = $totalAmount;
                }

                if (Schema::hasColumn('orders', 'paid_amount')) {
                    $orderData['paid_amount'] = (float) ($request->customer_payment ?? $totalAmount);
                }

                // APPLE_SALES_CHANNEL_TEST_V1
                if (Schema::hasColumn('orders', 'sale_type')) {
                    $saleTypeMap = [
                        'quick' => 'Bán nhanh',
                        'normal' => 'Bán thường',
                        'delivery' => 'Bán giao hàng',
                    ];
                
                    $requestedSaleType = (string) $request->input('sale_type', 'quick');
                    $orderData['sale_type'] = $saleTypeMap[$requestedSaleType] ?? 'Bán nhanh';
                }

                if ($order) {
                    $order->update($orderData);
                } else {
                    $orderData['code'] = $this->generateOrderCode();
                    $order = Order::create($orderData);
                }

                foreach ($checkedItems as $checkedItem) {
                    $product = $checkedItem['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $checkedItem['quantity'],
                        'selling_price' => $checkedItem['selling_price'],
                        'total_price' => $checkedItem['total_price'],
                    ]);

                    $product->update([
                        'stock_quantity' => (int) $product->stock_quantity - (int) $checkedItem['quantity'],
                    ]);
                }

                return $order;
            });

            $message = $request->filled('order_id')
                ? 'Cập nhật hóa đơn thành công. Tồn kho đã được xử lý lại.'
                : 'Bán hàng thành công. Đơn hàng đã được tạo và tồn kho đã được trừ.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect_url' => route('admin.orders.index'),
                    'order_id' => $order->id,
                ]);
            }

            return redirect()
                ->route('admin.orders.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            return $this->checkoutError($request, $e->getMessage());
        }
    }

    private function checkoutError(Request $request, string $message)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 422);
        }

        return back()
            ->withInput()
            ->withErrors(['cart_json' => $message]);
    }

    private function generateOrderCode(): string
    {
        do {
            $code = 'DH-' . str_pad((string) ((int) Order::max('id') + 1), 6, '0', STR_PAD_LEFT);
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}