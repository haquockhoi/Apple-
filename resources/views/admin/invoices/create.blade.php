@extends('layouts.admin')

@section('title', 'Tạo hóa đơn | Apple Admin')

@section('page-title', 'Tạo hóa đơn')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Tạo hóa đơn từ đơn hàng</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Chọn đơn hàng đã bán để xuất hóa đơn. Mỗi đơn hàng chỉ tạo một hóa đơn.
                    </p>
                </div>

                <a href="{{ route('admin.invoices.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                    ← Quay lại
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl">
                <p class="font-semibold mb-2">Có lỗi xảy ra:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.invoices.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <div class="xl:col-span-2 space-y-6">

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin hóa đơn</h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Chọn đơn hàng
                                </label>

                                <select name="order_id"
                                        onchange="fillOrderInfo(this)"
                                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                    <option value="">-- Chọn đơn hàng chưa có hóa đơn --</option>

                                    @foreach ($orders as $order)
                                        <option value="{{ $order->id }}"
                                                data-code="{{ $order->code }}"
                                                data-customer="{{ $order->customer->name ?? 'Khách lẻ' }}"
                                                data-total="{{ $order->total_amount }}">
                                            {{ $order->code }} - {{ $order->customer->name ?? 'Khách lẻ' }} - {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                        </option>
                                    @endforeach
                                </select>

                                @if ($orders->isEmpty())
                                    <p class="text-sm text-red-500 mt-2">
                                        Hiện không có đơn hàng nào có thể xuất hóa đơn. Có thể tất cả đơn hàng đã được tạo hóa đơn rồi.
                                    </p>
                                @endif
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Ngày xuất hóa đơn
                                </label>

                                <input type="date"
                                       name="invoice_date"
                                       value="{{ old('invoice_date', now()->toDateString()) }}"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Phương thức thanh toán
                                </label>

                                <select name="payment_method"
                                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                    <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>
                                        Tiền mặt
                                    </option>
                                    <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                                        Chuyển khoản
                                    </option>
                                    <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>
                                        Thẻ
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Trạng thái thanh toán
                                </label>

                                <select name="payment_status"
                                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                    <option value="paid" {{ old('payment_status') === 'paid' ? 'selected' : '' }}>
                                        Đã thanh toán
                                    </option>
                                    <option value="unpaid" {{ old('payment_status') === 'unpaid' ? 'selected' : '' }}>
                                        Chưa thanh toán
                                    </option>
                                    <option value="canceled" {{ old('payment_status') === 'canceled' ? 'selected' : '' }}>
                                        Đã hủy
                                    </option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Ghi chú
                                </label>

                                <textarea name="note"
                                          rows="4"
                                          placeholder="VD: Khách đã thanh toán tiền mặt..."
                                          class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin đơn được chọn</h4>

                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-slate-500">Mã đơn hàng</p>
                                <p id="order-code" class="font-semibold text-slate-800 mt-1">Chưa chọn</p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500">Khách hàng</p>
                                <p id="order-customer" class="font-semibold text-slate-800 mt-1">Chưa chọn</p>
                            </div>

                            <div class="border-t border-slate-200 pt-4">
                                <p class="text-sm text-slate-500">Tổng tiền hóa đơn</p>
                                <p id="order-total" class="text-xl font-bold text-blue-600 mt-1">0 đ</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-4">Lưu ý</h4>

                        <ul class="text-sm text-slate-500 space-y-2">
                            <li>• Hóa đơn được tạo từ đơn hàng đã có.</li>
                            <li>• Mỗi đơn hàng chỉ có một hóa đơn.</li>
                            <li>• Tổng tiền hóa đơn lấy từ tổng tiền đơn hàng.</li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <button type="submit"
                                class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                                {{ $orders->isEmpty() ? 'disabled' : '' }}>
                            Lưu hóa đơn
                        </button>

                        <a href="{{ route('admin.invoices.index') }}"
                           class="block w-full text-center mt-3 px-4 py-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                            Hủy
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function formatMoney(value) {
            value = Number(value || 0);
            return value.toLocaleString('vi-VN') + ' đ';
        }

        function fillOrderInfo(select) {
            const option = select.options[select.selectedIndex];

            if (!select.value) {
                document.getElementById('order-code').innerText = 'Chưa chọn';
                document.getElementById('order-customer').innerText = 'Chưa chọn';
                document.getElementById('order-total').innerText = '0 đ';
                return;
            }

            document.getElementById('order-code').innerText = option.getAttribute('data-code') || 'Chưa có';
            document.getElementById('order-customer').innerText = option.getAttribute('data-customer') || 'Khách lẻ';
            document.getElementById('order-total').innerText = formatMoney(option.getAttribute('data-total') || 0);
        }
    </script>
@endsection