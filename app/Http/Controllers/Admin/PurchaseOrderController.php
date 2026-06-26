<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{public function index(Request $request)
    {
        $query = PurchaseOrder::with(['supplier', 'user', 'receivedBy']);

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('code', 'like', "%{$kw}%")
                  ->orWhereHas('supplier', function ($s) use ($kw) {
                      $s->where('name', 'like', "%{$kw}%");
                  });
            });
        }

        if (is_array($request->status) && count($request->status) > 0) {
            $query->whereIn('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

     if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('received_by')) {
            $query->where('received_by', $request->received_by);
        }

        $purchaseOrders = $query->latest()->paginate(10)->withQueryString();
        $creators = \App\Models\User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get();

        return view('admin.purchase-orders.index', compact('purchaseOrders', 'creators'));
    }

   public function export()
    {
        $orders = PurchaseOrder::with(['supplier', 'user'])->latest()->get();

        $filename = 'phieu-nhap-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Mã nhập hàng', 'Thời gian', 'Mã NCC', 'Nhà cung cấp', 'Người tạo', 'Tổng tiền', 'Trạng thái']);

            foreach ($orders as $o) {
                $status = $o->status === 'completed' ? 'Đã nhập hàng' : ($o->status === 'cancelled' ? 'Đã hủy' : 'Phiếu tạm');
                fputcsv($out, [
                    $o->code,
                    $o->created_at ? $o->created_at->format('d/m/Y H:i') : '',
                    $o->supplier->code ?? '',
                    $o->supplier->name ?? 'Không có NCC',
                    $o->user->name ?? '',
                    $o->total_amount,
                    $status,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

   public function exportDetail(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['items.product', 'supplier']);

        $filename = 'chi-tiet-' . $purchaseOrder->code . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($purchaseOrder) {
            $out = fopen('php://output', 'w');
            fwrite($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Mã phiếu nhập', $purchaseOrder->code]);
            fputcsv($out, ['Nhà cung cấp', $purchaseOrder->supplier->name ?? 'Không có NCC']);
            fputcsv($out, []);
            fputcsv($out, ['Mã hàng', 'Tên hàng', 'Số lượng', 'Đơn giá', 'Thành tiền']);
            foreach ($purchaseOrder->items as $it) {
                fputcsv($out, [
                    $it->product->code ?? '',
                    $it->product->name ?? '',
                    $it->quantity,
                    $it->import_price,
                    $it->total_price,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function quickUpdate(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate(['note' => ['nullable', 'string', 'max:2000']]);
        $purchaseOrder->update(['note' => $request->note]);

        return response()->json(['success' => true, 'message' => 'Đã lưu ghi chú phiếu nhập.']);
    }

    public function create(Request $request)
    {
        $suppliers = Supplier::where('status', true)->orderBy('name')->get();
        $products = Product::where('status', true)->orderBy('name')->get();
        $users = \App\Models\User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get();

        $cloneItems = [];
        $cloneSupplier = null;
        $cloneNote = null;

        if ($request->filled('clone')) {
            $src = PurchaseOrder::with('items.product')->find($request->clone);
            if ($src) {
                $cloneSupplier = $src->supplier_id;
                $cloneNote = $src->note;
                $cloneItems = $src->items->map(function ($it) {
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

        return view('admin.purchase-orders.create', compact('suppliers', 'products', 'users', 'cloneItems', 'cloneSupplier', 'cloneNote'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],

            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'exists:products,id'],

            'quantity' => ['required', 'array', 'min:1'],
            'quantity.*' => ['required', 'integer', 'min:1'],

            'import_price' => ['required', 'array', 'min:1'],
            'import_price.*' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($request, &$purchaseOrder) {
            $totalAmount = 0;

            foreach ($request->product_id as $index => $productId) {
                $quantity = (int) $request->quantity[$index];
                $importPrice = (float) $request->import_price[$index];

                $totalAmount += $quantity * $importPrice;
            }

            $purchaseOrder = PurchaseOrder::create([
                'code' => 'PN-' . now()->format('YmdHis'),
                'supplier_id' => $request->supplier_id,
               'user_id' => auth()->id(),
                'received_by' => $request->received_by ?: auth()->id(),
                'purchase_date' => $request->purchase_date ?? now()->toDateString(),
               'total_amount' => $totalAmount,
                'status' => $request->status === 'draft' ? 'draft' : 'completed',
                'note' => $request->note,
            ]);

            foreach ($request->product_id as $index => $productId) {
                $quantity = (int) $request->quantity[$index];
                $importPrice = (float) $request->import_price[$index];
                $totalPrice = $quantity * $importPrice;

                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'import_price' => $importPrice,
                    'total_price' => $totalPrice,
                ]);

          if ($request->status !== 'draft') {
                    $product = Product::findOrFail($productId);

                    $product->update([
                        'stock_quantity' => $product->stock_quantity + $quantity,
                        'import_price' => $importPrice,
                    ]);
                }
            }
        });

       return redirect()
            ->route('admin.purchase-orders.index')
            ->with('success', $request->status === 'draft'
                ? 'Đã lưu phiếu nhập tạm (chưa cộng tồn kho).'
                : 'Tạo phiếu nhập hàng thành công. Tồn kho đã được cập nhật.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'user', 'items.product']);

        return view('admin.purchase-orders.show', compact('purchaseOrder'));
    }

  public function edit(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('items.product');
        $suppliers = Supplier::where('status', true)->orderBy('name')->get();
      $products = Product::where('status', true)->orderBy('name')->get();
        $users = \App\Models\User::whereIn('role', ['admin', 'staff'])->orderBy('name')->get();

        return view('admin.purchase-orders.edit', compact('purchaseOrder', 'suppliers', 'products', 'users'));
    }
   public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'array', 'min:1'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'import_price' => ['required', 'array', 'min:1'],
            'import_price.*' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $purchaseOrder) {
            $purchaseOrder->load('items.product');

            if ($purchaseOrder->status === 'completed') {
                foreach ($purchaseOrder->items as $old) {
                    if ($old->product) {
                        $old->product->update([
                            'stock_quantity' => max(0, $old->product->stock_quantity - $old->quantity),
                        ]);
                    }
                }
            }

            $purchaseOrder->items()->delete();

            $newStatus = $request->status === 'draft' ? 'draft' : 'completed';
            $totalAmount = 0;

            foreach ($request->product_id as $i => $pid) {
                $totalAmount += ((int) $request->quantity[$i]) * ((float) $request->import_price[$i]);
            }

            $purchaseOrder->update([
                'supplier_id' => $request->supplier_id,
                'received_by' => $request->received_by ?: $purchaseOrder->received_by,
                'purchase_date' => $request->purchase_date ?? $purchaseOrder->purchase_date,
                'total_amount' => $totalAmount,
                'status' => $newStatus,
                'note' => $request->note,
            ]);

            foreach ($request->product_id as $i => $pid) {
                $qty = (int) $request->quantity[$i];
                $price = (float) $request->import_price[$i];

                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'import_price' => $price,
                    'total_price' => $qty * $price,
                ]);

                if ($newStatus === 'completed') {
                    $product = Product::findOrFail($pid);
                    $product->update([
                        'stock_quantity' => $product->stock_quantity + $qty,
                        'import_price' => $price,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('success', 'Cập nhật phiếu nhập thành công.');
    }

    public function bulkDestroy(\Illuminate\Http\Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Chưa chọn phiếu nào.'], 422);
        }

        $count = 0;
        DB::transaction(function () use ($ids, &$count) {
            $orders = PurchaseOrder::with('items.product')->whereIn('id', $ids)->get();
            foreach ($orders as $purchaseOrder) {
                foreach ($purchaseOrder->items as $item) {
                    if ($item->product) {
                        $newStock = max(0, $item->product->stock_quantity - $item->quantity);
                        $item->product->update(['stock_quantity' => $newStock]);
                    }
                }
                $purchaseOrder->delete();
                $count++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa ' . $count . ' phiếu nhập hàng. Tồn kho đã được trừ lại.',
        ]);
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->load('items.product');

            foreach ($purchaseOrder->items as $item) {
                if ($item->product) {
                    $newStock = max(0, $item->product->stock_quantity - $item->quantity);

                    $item->product->update([
                        'stock_quantity' => $newStock,
                    ]);
                }
            }

            $purchaseOrder->delete();
        });

        return redirect()
            ->route('admin.purchase-orders.index')
            ->with('success', 'Xóa phiếu nhập hàng thành công. Tồn kho đã được trừ lại.');
    }
}