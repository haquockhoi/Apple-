@extends('layouts.admin')

@section('title', 'Chi tiết hóa đơn | Apple Admin')

@section('page-title', 'Chi tiết hóa đơn')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">
                        Hóa đơn {{ $invoice->code }}
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Chi tiết hóa đơn, khách hàng, đơn hàng và sản phẩm đã bán.
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.invoices.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ← Quay lại
                    </a>

                    <button onclick="window.print()"
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                        In hóa đơn
                    </button>

                    <form action="{{ route('admin.invoices.destroy', $invoice) }}"
                          method="POST"
                          onsubmit="return confirm('Xóa hóa đơn này?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                            Xóa
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <div class="xl:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="text-center border-b border-slate-200 pb-6 mb-6">
                        <h2 class="text-2xl font-bold text-slate-900">APPLE LAPTOP STORE</h2>
                        <p class="text-sm text-slate-500 mt-1">HÓA ĐƠN BÁN HÀNG</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <p class="text-sm text-slate-500">Mã hóa đơn</p>
                            <p class="font-semibold text-slate-800 mt-1">{{ $invoice->code }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Ngày xuất</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') : 'Chưa có' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Mã đơn hàng</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $invoice->order->code ?? 'Không có' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Người xuất</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $invoice->user->name ?? 'Không rõ' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Khách hàng</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $invoice->customer->name ?? 'Khách lẻ' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Số điện thoại</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $invoice->customer->phone ?? 'Không có' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h4 class="text-lg font-bold text-slate-800">Sản phẩm trong hóa đơn</h4>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr class="text-slate-600">
                                    <th class="px-6 py-4 text-left font-semibold">Mã SP</th>
                                    <th class="px-6 py-4 text-left font-semibold">Tên laptop</th>
                                    <th class="px-6 py-4 text-center font-semibold">Số lượng</th>
                                    <th class="px-6 py-4 text-right font-semibold">Đơn giá</th>
                                    <th class="px-6 py-4 text-right font-semibold">Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($invoice->order->items ?? [] as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-slate-700">
                                            {{ $item->product->code ?? 'N/A' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-slate-800">
                                                {{ $item->product->name ?? 'Sản phẩm đã bị xóa' }}
                                            </p>
                                            <p class="text-xs text-slate-400 mt-1">
                                                {{ $item->product->brand ?? '' }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-4 text-center font-semibold text-slate-800">
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            {{ number_format($item->selling_price, 0, ',', '.') }} đ
                                        </td>

                                        <td class="px-6 py-4 text-right font-semibold text-slate-800 whitespace-nowrap">
                                            {{ number_format($item->total_price, 0, ',', '.') }} đ
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot class="bg-slate-50 border-t border-slate-200">
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-right font-bold text-slate-800">
                                        Tổng cộng
                                    </td>

                                    <td class="px-6 py-4 text-right font-bold text-blue-600 whitespace-nowrap">
                                        {{ number_format($invoice->total_amount, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-3">Ghi chú</h4>
                    <p class="text-slate-600 whitespace-pre-line">
                        {{ $invoice->note ?? 'Không có ghi chú' }}
                    </p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Thanh toán</h4>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-slate-500">Phương thức</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                @if ($invoice->payment_method === 'cash')
                                    Tiền mặt
                                @elseif ($invoice->payment_method === 'bank_transfer')
                                    Chuyển khoản
                                @elseif ($invoice->payment_method === 'card')
                                    Thẻ
                                @else
                                    {{ $invoice->payment_method }}
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-500">Trạng thái</p>

                            @if ($invoice->payment_status === 'paid')
                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                    Đã thanh toán
                                </span>
                            @elseif ($invoice->payment_status === 'unpaid')
                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-700">
                                    Chưa thanh toán
                                </span>
                            @else
                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                    Đã hủy
                                </span>
                            @endif
                        </div>

                        <div class="border-t border-slate-200 pt-4">
                            <p class="text-sm text-slate-500">Tổng tiền</p>
                            <p class="text-2xl font-bold text-blue-600 mt-1">
                                {{ number_format($invoice->total_amount, 0, ',', '.') }} đ
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-4">Thông tin hệ thống</h4>

                    <div class="space-y-3 text-sm text-slate-600">
                        <p>
                            <strong>Ngày tạo:</strong>
                            {{ $invoice->created_at->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            <strong>Cập nhật:</strong>
                            {{ $invoice->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection