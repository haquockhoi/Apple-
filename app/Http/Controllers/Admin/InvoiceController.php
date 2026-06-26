<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['order', 'customer', 'user'])
            ->latest()
            ->paginate(10);

        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $orders = Order::with('customer')
            ->whereDoesntHave('invoice')
            ->latest()
            ->get();

        return view('admin.invoices.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id', 'unique:invoices,order_id'],
            'invoice_date' => ['nullable', 'date'],
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_status' => ['required', 'string', 'max:50'],
            'note' => ['nullable', 'string'],
        ]);

        $order = Order::with('customer')->findOrFail($validated['order_id']);

        Invoice::create([
            'code' => 'HD-' . now()->format('YmdHis'),
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'user_id' => auth()->id(),
            'invoice_date' => $validated['invoice_date'] ?? now()->toDateString(),
            'total_amount' => $order->total_amount,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_status'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Tạo hóa đơn thành công.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['order.items.product', 'customer', 'user']);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        abort(404);
    }

    public function update(Request $request, Invoice $invoice)
    {
        abort(404);
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Xóa hóa đơn thành công.');
    }
}