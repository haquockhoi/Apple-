<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\OrderReturnItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = OrderReturn::with(['customer', 'user', 'order'])
            ->latest()
            ->paginate(15);

        return view('admin.returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $order = Order::with(['customer', 'items.product'])
            ->findOrFail($request->order_id);

        return view('admin.returns.create', compact('order'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['nullable', 'integer'],
            'quantity' => ['required', 'array'],
            'quantity.*' => ['nullable', 'integer', 'min:0'],
            'price' => ['required', 'array'],
            'price.*' => ['nullable', 'numeric', 'min:0'],
            'return_fee' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = Order::with('customer')->findOrFail($validated['order_id']);

        try {
            $return = DB::transaction(function () use ($request, $order, $validated) {
                $items = [];
                $totalAmount = 0;

                foreach ($validated['product_id'] as $i => $productId) {
                    $qty = (int) ($validated['quantity'][$i] ?? 0);
                    $price = (float) ($validated['price'][$i] ?? 0);

                    if (!$productId || $qty <= 0) {
                        continue;
                    }

                    $product = Product::find($productId);
                    $lineTotal = $qty * $price;

                    $items[] = [
                        'product_id' => $productId,
                        'product_name' => $product?->name ?? 'Sản phẩm',
                        'quantity' => $qty,
                        'price' => $price,
                        'total_price' => $lineTotal,
                    ];
                    $totalAmount += $lineTotal;
                }

                if (empty($items)) {
                    throw new \Exception('Vui lòng nhập số lượng trả cho ít nhất 1 sản phẩm.');
                }

                $returnFee = (float) ($request->return_fee ?? 0);
                $refund = max(0, $totalAmount - $returnFee);

                $return = OrderReturn::create([
                    'code' => $this->generateReturnCode(),
                    'order_id' => $order->id,
                    'customer_id' => $order->customer_id,
                    'customer_name' => $order->customer?->name ?? $order->customer_name,
                    'customer_phone' => $order->customer?->phone ?? $order->customer_phone,
                    'user_id' => auth()->id(),
                    'return_date' => now()->toDateString(),
                    'total_amount' => $totalAmount,
                    'return_fee' => $returnFee,
                    'refund_amount' => $refund,
                    'note' => $request->note,
                ]);

                foreach ($items as $item) {
                    $item['order_return_id'] = $return->id;
                    OrderReturnItem::create($item);

                    if ($item['product_id']) {
                        $product = Product::find($item['product_id']);
                        if ($product) {
                            $product->update([
                                'stock_quantity' => (int) $product->stock_quantity + (int) $item['quantity'],
                            ]);
                        }
                    }
                }

                return $return;
            });

            return redirect()->route('admin.returns.index')
                ->with('success', 'Tạo phiếu trả hàng ' . $return->code . ' thành công. Tồn kho đã được cộng lại.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['return' => $e->getMessage()]);
        }
    }

    private function generateReturnCode(): string
    {
        do {
            $code = 'TH-' . str_pad((string) ((int) OrderReturn::max('id') + 1), 6, '0', STR_PAD_LEFT);
        } while (OrderReturn::where('code', $code)->exists());

        return $code;
    }
}
