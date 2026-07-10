@extends('layouts.admin')

@section('title', 'Sửa đơn hàng | Apple Admin')

@section('content')
    <div class="order-edit-page">
        <div class="edit-card">
            <div class="edit-header">
                <div>
                    <h1>Sửa đơn hàng</h1>
                    <p>Mã đơn: <strong>{{ $order->code }}</strong></p>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="btn-back">
                    ← Quay lại
                </a>
            </div>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label>Khách hàng</label>
                        <select name="customer_id">
                            <option value="">Khách lẻ</option>

                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}{{ $customer->phone ? ' - ' . $customer->phone : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ngày bán</label>
                        <input type="date"
                               name="order_date"
                               value="{{ old('order_date', $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="processing" {{ old('status', $order->status) === 'processing' ? 'selected' : '' }}>
                                Đang xử lý
                            </option>

                            <option value="completed" {{ old('status', $order->status) === 'completed' ? 'selected' : '' }}>
                                Hoàn thành
                            </option>

                            <option value="cancelled" {{ old('status', $order->status) === 'cancelled' ? 'selected' : '' }}>
                                Đã hủy
                            </option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Ghi chú</label>
                        <textarea name="note" rows="4" placeholder="Nhập ghi chú đơn hàng">{{ old('note', $order->note) }}</textarea>
                    </div>
                </div>

                <div class="items-box">
                    <div class="items-header">
                        <h2>Sản phẩm trong đơn</h2>
                        <span>{{ $order->items->count() }} sản phẩm</span>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Mã hàng</th>
                                <th>Tên hàng</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-right">Đơn giá</th>
                                <th class="text-right">Thành tiền</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product?->code ?? '---' }}</td>
                                    <td>{{ $item->product?->name ?? 'Sản phẩm đã xóa' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right">{{ number_format($item->selling_price ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-right font-bold">{{ number_format($item->total_price ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-text">
                                        Chưa có sản phẩm trong đơn.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="total-box">
                    <span>Tổng tiền</span>
                    <strong>{{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</strong>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.orders.index') }}" class="btn-cancel">
                        Hủy
                    </a>

                    <button type="submit" class="btn-save">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/split-css/admin/orders/edit.blade-style-1-33342945.css') }}?v=1">
@endsection