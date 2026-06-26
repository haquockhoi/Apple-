<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    public function index()
    {
        $purchaseReturns = PurchaseReturn::with(['supplier', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.purchase-returns.index', compact('purchaseReturns'));
    }

    public function create(Request $request)
    {
        $suppliers = Supplier::where('status', true)->orderBy('name')->get();
        $products = Product::where('status', true)->orderBy('name')->get();

        $sourceItems = [];
        $sourceSupplier = null;
        $sourcePoId = null;

        if ($request->filled('purchase_order')) {
            $po = PurchaseOrder::with('items.product')->find($request->purchase_order);
            if ($po) {
                $sourceSupplier = $po->supplier_id;
                $sourcePoId = $po->id;
                $sourceItems = $po->items->map(function ($it) {
                    return [
                        'id' => $it->product_id,
                        'code' => $it->product->code ?? '',
                        'name' => $it->product->name ?? '',
                        'unit' => $it->product->unit ?? '',
                        'qty' => $it->quantity,
                        'price' => (float) $it->import_price,
                    ];
                });
            }
        }

        return view('admin.purchase-returns.create', compact('suppliers', 'products', 'sourceItems', 'sourceSupplier', 'sourcePoId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_order_id' => ['nullable', 'exists:purchase_orders,id'],
            'return_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'array', 'min:1'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'return_price' => ['required', 'array', 'min:1'],
            'return_price.*' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($request, &$purchaseReturn) {
            $totalAmount = 0;
            foreach ($request->product_id as $i => $pid) {
                $totalAmount += ((int) $request->quantity[$i]) * ((float) $request->return_price[$i]);
            }

            $purchaseReturn = PurchaseReturn::create([
                'code' => 'THN-' . now()->format('YmdHis'),
                'purchase_order_id' => $request->purchase_order_id,
                'supplier_id' => $request->supplier_id,
                'user_id' => auth()->id(),
                'return_date' => $request->return_date ?? now()->toDateString(),
                'total_amount' => $totalAmount,
                'status' => $request->status === 'draft' ? 'draft' : 'completed',
                'note' => $request->note,
            ]);

            foreach ($request->product_id as $i => $pid) {
                $qty = (int) $request->quantity[$i];
                $price = (float) $request->return_price[$i];

                PurchaseReturnItem::create([
                    'purchase_return_id' => $purchaseReturn->id,
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'return_price' => $price,
                    'total_price' => $qty * $price,
                ]);

                if ($request->status !== 'draft') {
                    $product = Product::find($pid);
                    if ($product) {
                        $product->update([
                            'stock_quantity' => max(0, (int) $product->stock_quantity - $qty),
                        ]);
                    }
                }
            }
        });

        return redirect()
            ->route('admin.purchase-returns.index')
            ->with('success', 'Tạo phiếu trả hàng nhập thành công. Tồn kho đã được trừ.');
    }

    public function show(PurchaseReturn $purchaseReturn)
    {
        $purchaseReturn->load(['supplier', 'user', 'items.product']);
        return view('admin.purchase-returns.index', compact('purchaseReturn'));
    }

    public function destroy(PurchaseReturn $purchaseReturn)
    {
        DB::transaction(function () use ($purchaseReturn) {
            $purchaseReturn->load('items.product');

            if ($purchaseReturn->status !== 'draft') {
                foreach ($purchaseReturn->items as $item) {
                    if ($item->product) {
                        $item->product->update([
                            'stock_quantity' => (int) $item->product->stock_quantity + (int) $item->quantity,
                        ]);
                    }
                }
            }

            $purchaseReturn->delete();
        });

        return redirect()
            ->route('admin.purchase-returns.index')
            ->with('success', 'Xóa phiếu trả hàng nhập thành công. Tồn kho đã được hoàn lại.');
    }
}
