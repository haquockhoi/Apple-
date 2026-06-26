@extends('layouts.admin')

@section('title', 'Tạo đơn hàng | Apple Admin')

@section('page-title', 'Tạo đơn hàng')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Tạo đơn bán laptop</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Chọn khách hàng, laptop, số lượng và giá bán. Khi lưu, hệ thống sẽ tự trừ tồn kho.
                    </p>
                </div>

                <a href="{{ route('admin.orders.index') }}"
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

        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <div class="xl:col-span-2 space-y-6">

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin đơn hàng</h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Khách hàng
                                </label>

                                <select name="customer_id"
                                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Khách lẻ --</option>

                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->code }} - {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Ngày bán
                                </label>

                                <input type="date"
                                       name="order_date"
                                       value="{{ old('order_date', now()->toDateString()) }}"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Ghi chú
                                </label>

                                <textarea name="note"
                                          rows="3"
                                          placeholder="VD: Khách thanh toán tiền mặt, giao trong ngày..."
                                          class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-slate-800">Sản phẩm bán</h4>
                                <p class="text-sm text-slate-500 mt-1">
                                    Có thể thêm nhiều laptop trong một đơn hàng.
                                </p>
                            </div>

                            <button type="button"
                                    onclick="addRow()"
                                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                                + Thêm dòng
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr class="text-slate-600">
                                        <th class="px-6 py-4 text-left font-semibold min-w-[300px]">Laptop</th>
                                        <th class="px-6 py-4 text-center font-semibold w-32">Tồn</th>
                                        <th class="px-6 py-4 text-center font-semibold w-32">Số lượng</th>
                                        <th class="px-6 py-4 text-right font-semibold w-44">Giá bán</th>
                                        <th class="px-6 py-4 text-right font-semibold w-44">Thành tiền</th>
                                        <th class="px-6 py-4 text-center font-semibold w-24">Xóa</th>
                                    </tr>
                                </thead>

                                <tbody id="items-body" class="divide-y divide-slate-100">
                                    <tr class="item-row">
                                        <td class="px-6 py-4">
                                            <select name="product_id[]"
                                                    onchange="fillProductInfo(this)"
                                                    class="product-select w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                                    required>
                                                <option value="">-- Chọn laptop --</option>

                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}"
                                                            data-price="{{ $product->selling_price }}"
                                                            data-stock="{{ $product->stock_quantity }}">
                                                        {{ $product->code }} - {{ $product->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <span class="stock-text px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold">
                                                0
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            <input type="number"
                                                   name="quantity[]"
                                                   value="1"
                                                   min="1"
                                                   oninput="calculateRow(this)"
                                                   class="quantity-input w-full rounded-lg border-slate-300 text-center focus:border-blue-500 focus:ring-blue-500"
                                                   required>
                                        </td>

                                        <td class="px-6 py-4">
                                            <input type="number"
                                                   name="selling_price[]"
                                                   value="0"
                                                   min="0"
                                                   oninput="calculateRow(this)"
                                                   class="price-input w-full rounded-lg border-slate-300 text-right focus:border-blue-500 focus:ring-blue-500"
                                                   required>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <span class="row-total font-semibold text-slate-800">0 đ</span>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <button type="button"
                                                    onclick="removeRow(this)"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                Xóa
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Tổng đơn hàng</h4>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Tổng số dòng</span>
                                <span id="total-row" class="font-semibold text-slate-800">1</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Tổng số lượng</span>
                                <span id="total-quantity" class="font-semibold text-slate-800">1</span>
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-200 pt-4">
                                <span class="font-semibold text-slate-700">Khách cần trả</span>
                                <span id="grand-total" class="text-xl font-bold text-blue-600">0 đ</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-4">Lưu ý</h4>

                        <ul class="text-sm text-slate-500 space-y-2">
                            <li>• Sau khi lưu, tồn kho sản phẩm sẽ bị trừ.</li>
                            <li>• Nếu số lượng bán lớn hơn tồn kho, hệ thống sẽ chặn.</li>
                            <li>• Nếu xóa đơn hàng, tồn kho sẽ được cộng lại.</li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <button type="submit"
                                class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                            Lưu đơn hàng
                        </button>

                        <a href="{{ route('admin.orders.index') }}"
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

        function calculateRow(element) {
            const row = element.closest('.item-row');
            const quantity = Number(row.querySelector('.quantity-input').value || 0);
            const price = Number(row.querySelector('.price-input').value || 0);
            const total = quantity * price;

            row.querySelector('.row-total').innerText = formatMoney(total);

            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let grandTotal = 0;
            let totalQuantity = 0;

            const rows = document.querySelectorAll('.item-row');

            rows.forEach(function (row) {
                const quantity = Number(row.querySelector('.quantity-input').value || 0);
                const price = Number(row.querySelector('.price-input').value || 0);

                totalQuantity += quantity;
                grandTotal += quantity * price;
            });

            document.getElementById('grand-total').innerText = formatMoney(grandTotal);
            document.getElementById('total-row').innerText = rows.length;
            document.getElementById('total-quantity').innerText = totalQuantity;
        }

        function fillProductInfo(select) {
            const option = select.options[select.selectedIndex];
            const price = option.getAttribute('data-price') || 0;
            const stock = option.getAttribute('data-stock') || 0;
            const row = select.closest('.item-row');

            row.querySelector('.price-input').value = price;
            row.querySelector('.stock-text').innerText = stock;

            calculateRow(select);
        }

        function addRow() {
            const tbody = document.getElementById('items-body');
            const firstRow = tbody.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelector('.product-select').value = '';
            newRow.querySelector('.quantity-input').value = 1;
            newRow.querySelector('.price-input').value = 0;
            newRow.querySelector('.stock-text').innerText = 0;
            newRow.querySelector('.row-total').innerText = '0 đ';

            tbody.appendChild(newRow);
            calculateGrandTotal();
        }

        function removeRow(button) {
            const rows = document.querySelectorAll('.item-row');

            if (rows.length <= 1) {
                alert('Đơn hàng phải có ít nhất 1 sản phẩm.');
                return;
            }

            button.closest('.item-row').remove();
            calculateGrandTotal();
        }

        document.addEventListener('DOMContentLoaded', function () {
            calculateGrandTotal();
        });
    </script>
@endsection