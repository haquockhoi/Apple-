@extends('layouts.admin')

@section('title', ($editingOrder ? 'Cập nhật hóa đơn' : 'Bán hàng') . ' | Apple Admin')
@section('page-title', $editingOrder ? 'Cập nhật hóa đơn' : 'Bán hàng')

@section('content')
@php
    $editingOrderData = $editingOrderData ?? null;
    $editingQuantities = $editingQuantities ?? [];

    $posProducts = $products->map(function ($product) use ($editingQuantities) {
        $currentOrderQty = (int) ($editingQuantities[$product->id] ?? 0);

        return [
            'id' => $product->id,
            'code' => $product->code ?? '',
            'name' => $product->name,
            'price' => (float) ($product->selling_price ?? 0),
            'stock' => (int) ($product->stock_quantity ?? 0) + $currentOrderQty,
        ];
    })->values();

    $posCustomers = $customers->map(function ($customer) {
        return [
            'id' => $customer->id,
            'code' => $customer->code ?? $customer->customer_code ?? '',
            'name' => $customer->name,
            'phone' => $customer->phone ?? '',
            'email' => $customer->email ?? '',
            'address' => $customer->address ?? '',
        ];
    })->values();
@endphp

<div class="pos-kiot-page">
    <div class="pos-topbar">
        <div class="pos-search-main">
            <span class="pos-search-icon">🔍</span>
            <input id="productSearchInput" type="text" placeholder="Tìm hàng hóa (F3)" autocomplete="off">
        </div>

        <div class="pos-tabs" id="saleTabsBox"></div>

        <div class="pos-top-actions">
            <a href="{{ route('admin.orders.index') }}" title="Mở danh sách đơn hàng">
                <span>🧾</span><b>Đơn hàng</b>
            </a>
            <button type="button" title="Làm mới trang" data-ia-on-click="h_189fb081df23">
                <span>↻</span><b>Làm mới</b>
            </button>
            <button type="button" title="In hóa đơn hiện tại" data-ia-on-click="h_b7805e08b2a6">
                <span>🖨</span><b>In</b>
            </button>
            <strong>{{ auth()->user()->name ?? 'admin apple' }}</strong>
            <span title="Menu">☰</span>
        </div>
    </div>

    @if ($errors->has('cart_json'))
        <div class="pos-alert pos-alert-error">{{ $errors->first('cart_json') }}</div>
    @endif

    @if (session('success'))
        <div class="pos-alert pos-alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ ($returnMode ?? false) ? route('admin.sales.return') : route('admin.sales.checkout') }}" method="POST" id="checkoutForm" class="pos-workspace">
        @csrf

        <input type="hidden" name="order_id" value="{{ $editingOrder?->id }}">
        <input type="hidden" name="return_order_id" value="{{ $returnOrderId ?? '' }}">
        <input type="hidden" name="cart_json" id="cartJsonInput">

        <main class="pos-cart-area">
            <div class="pos-sale-title-row">
                <div>
                 <h1>{{ ($returnMode ?? false) ? 'Trả hàng' : ($editingOrder ? 'Cập nhật hóa đơn' : 'Bán hàng') }}</h1>
                    <p id="activeInvoiceText">
                        {{ ($returnMode ?? false) ? ('Trả hàng cho đơn ' . ($editingOrderData['code'] ?? '')) : ($editingOrder ? 'Đang sửa hóa đơn ' . ($editingOrderData['code'] ?? '') : 'Mỗi tab giữ riêng khách hàng, người nhận và giỏ hàng.') }}
                    </p>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="pos-mini-link">← Danh sách đơn hàng</a>
            </div>

            <div class="pos-product-suggest" id="productSuggestBox"></div>

            <div class="pos-items-table-card">
                <table class="pos-items-table">
                    <thead>
                        <tr>
                            <th class="pos-col-index">#</th>
                            <th class="pos-col-remove"></th>
                            <th>Mã hàng</th>
                            <th>Tên hàng</th>
                            <th class="text-right">Số lượng</th>
                            <th class="text-right">Đơn giá</th>
                            <th class="text-right">Thành tiền</th>
                            <th class="pos-col-action"></th>
                        </tr>
                    </thead>
                    <tbody id="cartList">
                        <tr>
                            <td colspan="8" class="pos-empty-line">
                                Chưa có sản phẩm. Gõ tên/mã hàng ở ô tìm kiếm rồi chọn sản phẩm.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pos-note-line">
                <span>✎</span>
                <input name="note" id="orderNoteInput" type="text" placeholder="Ghi chú đơn hàng">
            </div>

            <input
                type="hidden"
                name="sale_type"
                id="saleTypeInput"
                value="{{ old('sale_type', 'quick') }}"
            >

            <div class="pos-mode-bar">
                <button type="button" class="active" data-sale-mode="quick">⚡ Bán nhanh</button>
                <button type="button" data-sale-mode="normal">🕘 Bán thường</button>
                <button type="button" data-sale-mode="delivery">🚚 Bán giao hàng</button>
            </div>
        </main>

        <aside class="pos-payment-panel">
            <div class="pos-info-row">
                <select class="pos-small-select" disabled>
                    <option>{{ auth()->user()->name ?? 'admin apple' }}</option>
                </select>
                <span>{{ now()->format('d/m/Y') }}</span>
                <span>{{ now()->format('H:i') }}</span>
            </div>

            <div class="pos-customer-select-wrap">
                <label>Khách hàng đặt</label>
                <select name="customer_id" id="customerSelect">
                    <option value="">Khách lẻ</option>
                    @foreach ($customers as $customer)
                        <option
                            value="{{ $customer->id }}"
                            data-name="{{ $customer->name }}"
                            data-phone="{{ $customer->phone ?? '' }}"
                            data-address="{{ $customer->address ?? '' }}"
                        >
                            {{ $customer->name }}{{ $customer->phone ? ' - ' . $customer->phone : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="pos-customer-hint" id="customerHint">Có thể chọn khách hàng hoặc để Khách lẻ.</div>
            </div>

            <div class="pos-receiver-box">
                <div class="pos-receiver-title">
                    <strong>Thông tin người nhận</strong>
                    <button type="button" data-ia-on-click="h_bd6a1c52c9ea">Lấy từ KH</button>
                </div>

                <label>Người nhận</label>
                <input name="receiver_name" id="receiverNameInput" type="text" placeholder="Tên người nhận">

                <label>Số điện thoại nhận</label>
                <input name="receiver_phone" id="receiverPhoneInput" type="text" placeholder="SĐT người nhận">

                <label>Địa chỉ nhận</label>
                <textarea name="receiver_address" id="receiverAddressInput" rows="3" placeholder="Địa chỉ giao hàng"></textarea>
            </div>

   <div class="pos-summary-box">
                <div>
                    <span>{{ ($returnMode ?? false) ? 'Tổng tiền hàng trả' : 'Tổng tiền hàng' }}</span>
                    <strong id="subtotalText">0</strong>
                </div>

                <div>
                    <span>Giảm giá</span>
                    <input type="text" value="0" readonly>
                </div>

                <div class="need-pay-row">
                    <span>{{ ($returnMode ?? false) ? 'Cần trả khách' : 'Khách cần trả' }}</span>
                    <strong id="grandTotalText">0</strong>
                </div>

                <div class="ia_s_6b99de8b696f" @if($returnMode ?? false) @endif>
                    <span>Khách thanh toán</span>
                    <input id="customerPaymentInput" name="customer_payment" type="number" min="0" step="1" value="0">
                </div>

                @if ($returnMode ?? false)
                <div>
                    <span>Phí trả hàng</span>
                    <input id="returnFeeInput" name="return_fee" type="number" min="0" step="1" value="0" data-ia-on-input="h_ff35c6f6e62a">
                </div>
                @endif
            </div>

          <button type="submit" class="pos-checkout-btn">
                {{ ($returnMode ?? false) ? 'TRẢ HÀNG' : ($editingOrder ? 'CẬP NHẬT HÓA ĐƠN' : 'THANH TOÁN') }}
            </button>
        </aside>
    </form>
</div>

<div id="posConfirmOverlay" class="pos-dialog-overlay hidden">
    <div class="pos-confirm-dialog">
        <div class="pos-confirm-title" id="posConfirmTitle">Cập nhật hóa đơn</div>
        <div class="pos-confirm-content" id="posConfirmContent"></div>
        <div class="pos-confirm-actions">
            <button type="button" class="pos-confirm-danger" id="posConfirmOkBtn">Đồng ý</button>
            <button type="button" class="pos-confirm-cancel" id="posConfirmCancelBtn">Bỏ qua</button>
        </div>
    </div>
</div>

<div id="posMessageOverlay" class="pos-dialog-overlay hidden">
    <div class="pos-message-dialog">
        <div class="pos-message-title" id="posMessageTitle">Thông báo</div>
        <div class="pos-message-content" id="posMessageContent"></div>
        <div class="pos-message-actions">
            <button type="button" class="pos-message-ok" id="posMessageOkBtn">OK</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/sales/index-style-1.css') }}?v=1">

<script
    src="{{ asset('assets/admin/sales/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$posProducts,'e1'=>$posCustomers,'e2'=>$editingOrderData,'e3'=>(bool)($returnMode ?? false)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
<script src="{{ asset('assets/admin/sales/sale-channel-fix.js') }}?v=1"></script>
@endsection


@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/sales/quantity-fix.css') }}">
@endpush
