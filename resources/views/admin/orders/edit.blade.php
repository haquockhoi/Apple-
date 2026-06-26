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

    <style>
        .order-edit-page {
            width: 100%;
            min-height: calc(100vh - 116px);
            font-family: Arial, Helvetica, sans-serif;
        }

        .edit-card {
            max-width: 980px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
        }

        .edit-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .edit-header h1 {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
        }

        .edit-header p {
            margin-top: 5px;
            color: #64748b;
            font-size: 14px;
        }

        .btn-back,
        .btn-cancel {
            height: 36px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: #334155;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-back:hover,
        .btn-cancel:hover {
            background: #f8fafc;
        }

        .error-box {
            margin-bottom: 16px;
            padding: 12px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 14px;
            font-weight: 600;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .form-group.full {
            grid-column: span 3;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
            color: #0f172a;
            font-size: 14px;
            background: #fff;
        }

        .form-group input,
        .form-group select {
            height: 38px;
            padding: 0 10px;
        }

        .form-group textarea {
            padding: 10px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .items-box {
            margin-top: 22px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .items-header {
            height: 44px;
            padding: 0 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .items-header h2 {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .items-header span {
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        .items-box table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .items-box th {
            height: 38px;
            padding: 8px;
            background: var(--app-primary-soft);
            border-bottom: 1px solid var(--app-primary-border);
            text-align: left;
            font-weight: 800;
            color: #0f172a;
        }

        .items-box td {
            height: 40px;
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
            color: #0f172a;
        }

        .empty-text {
            text-align: center;
            color: #64748b !important;
            padding: 22px !important;
        }

        .total-box {
            margin-top: 18px;
            padding: 14px;
            border-radius: 8px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 15px;
        }

        .total-box span {
            color: #334155;
            font-weight: 700;
        }

        .total-box strong {
            color: #0f172a;
            font-size: 20px;
            font-weight: 900;
        }

        .form-actions {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-save {
            height: 38px;
            padding: 0 18px;
            border-radius: 7px;
            background: var(--app-primary);
            color: #fff;
            font-size: 14px;
            font-weight: 800;
        }

        .btn-save:hover {
            background: var(--app-primary-dark);
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 800;
        }

        @media (max-width: 900px) {
            .edit-header {
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: span 1;
            }

            .items-box {
                overflow-x: auto;
            }

            .items-box table {
                min-width: 720px;
            }
        }
    </style>
@endsection