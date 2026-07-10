@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng | Apple Admin')

@section('page-title', 'Chi tiết đơn hàng')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">
                        Đơn hàng {{ $order->code }}
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Chi tiết laptop đã bán, khách hàng và tổng tiền đơn hàng.
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.orders.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ← Quay lại
                    </a>

                    <form action="{{ route('admin.orders.destroy', $order) }}"
                          method="POST"
                          onsubmit="return confirm('Xóa đơn hàng này? Tồn kho sản phẩm sẽ được cộng lại.')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                            Xóa đơn
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <div class="xl:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin đơn hàng</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="border border-slate-200 rounded-xl p-4">
                            <p class="text-sm text-slate-500">Mã đơn</p>
                            <p class="font-semibold text-slate-800 mt-1">{{ $order->code }}</p>
                        </div>

                        <div class="border border-slate-200 rounded-xl p-4">
                            <p class="text-sm text-slate-500">Ngày bán</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') : 'Chưa có' }}
                            </p>
                        </div>

                        <div class="border border-slate-200 rounded-xl p-4">
                            <p class="text-sm text-slate-500">Khách hàng</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $order->customer->name ?? 'Khách lẻ' }}
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                {{ $order->customer->phone ?? '' }}
                            </p>
                        </div>

                        <div class="border border-slate-200 rounded-xl p-4">
                            <p class="text-sm text-slate-500">Người tạo</p>
                            <p class="font-semibold text-slate-800 mt-1">
                                {{ $order->user->name ?? 'Không rõ' }}
                            </p>
                        </div>

                        <div class="md:col-span-2 border border-slate-200 rounded-xl p-4">
                            <p class="text-sm text-slate-500">Ghi chú</p>
                            <p class="font-semibold text-slate-800 mt-1 whitespace-pre-line">
                                {{ $order->note ?? 'Không có ghi chú' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200">
                        <h4 class="text-lg font-bold text-slate-800">Sản phẩm trong đơn</h4>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 border-b border-slate-200">
                                <tr class="text-slate-600">
                                    <th class="px-6 py-4 text-left font-semibold">Mã SP</th>
                                    <th class="px-6 py-4 text-left font-semibold">Tên laptop</th>
                                    <th class="px-6 py-4 text-center font-semibold">Số lượng</th>
                                    <th class="px-6 py-4 text-right font-semibold">Giá bán</th>
                                    <th class="px-6 py-4 text-right font-semibold">Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($order->items as $item)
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
                                        {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Tổng quan</h4>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Số dòng sản phẩm</span>
                            <span class="font-semibold text-slate-800">
                                {{ $order->items->count() }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Tổng số lượng</span>
                            <span class="font-semibold text-slate-800">
                                {{ $order->items->sum('quantity') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-200 pt-4">
                            <span class="font-semibold text-slate-700">Tổng tiền</span>
                            <span class="text-xl font-bold text-blue-600">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                    @if ($order->status === 'completed')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                            Hoàn thành
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-700">
                            {{ $order->status }}
                        </span>
                    @endif

                    <p class="text-sm text-slate-500 mt-4">
                        Đơn hàng hoàn thành sẽ trừ số lượng trong tồn kho sản phẩm.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-4">Thông tin hệ thống</h4>

                    <div class="space-y-3 text-sm text-slate-600">
                        <p>
                            <strong>Ngày tạo:</strong>
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            <strong>Cập nhật:</strong>
                            {{ $order->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection