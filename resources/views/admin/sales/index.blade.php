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
            <button type="button" title="Làm mới trang" onclick="window.location.reload()">
                <span>↻</span><b>Làm mới</b>
            </button>
            <button type="button" title="In hóa đơn hiện tại" onclick="window.print()">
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
                    <button type="button" onclick="fillReceiverFromCustomer()">Lấy từ KH</button>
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

                <div @if($returnMode ?? false) style="display:none" @endif>
                    <span>Khách thanh toán</span>
                    <input id="customerPaymentInput" name="customer_payment" type="number" min="0" step="1000" value="0">
                </div>

                @if ($returnMode ?? false)
                <div>
                    <span>Phí trả hàng</span>
                    <input id="returnFeeInput" name="return_fee" type="number" min="0" step="1000" value="0" oninput="updateReturnRefund()">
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

<style>
    .pos-kiot-page,
    .pos-kiot-page * {
        box-sizing: border-box;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .pos-kiot-page {
        position: fixed;
        inset: 0;
        z-index: 1000;
        background: #eef2f7;
        color: #111827;
    }

    .pos-topbar {
        height: 44px;
        background: var(--app-primary);
        display: grid;
        grid-template-columns: 340px minmax(0, 1fr) 410px;
        align-items: center;
        gap: 10px;
        padding: 0 8px;
        color: #fff;
    }

    .pos-search-main {
        height: 32px;
        background: #fff;
        border-radius: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 10px;
        color: #64748b;
        box-shadow: 0 1px 0 rgba(15, 23, 42, .06);
    }

    .pos-search-main input {
        width: 100%;
        height: 100%;
        border: 0;
        outline: none;
        color: #111827;
        font-size: 13px;
    }

    .pos-tabs {
        height: 100%;
        display: flex;
        align-items: end;
        gap: 2px;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .pos-tabs::-webkit-scrollbar { height: 0; }

    .pos-tab,
    .pos-add-tab {
        height: 36px;
        min-width: 126px;
        padding: 0 12px;
        border: 0;
        border-radius: 6px 6px 0 0;
        background: #0b65d8;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .pos-tab.active {
        background: #fff;
        color: #111827;
    }

    .pos-tab .close-tab {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        line-height: 1;
        opacity: .8;
    }

    .pos-tab .close-tab:hover {
        background: rgba(239, 68, 68, .12);
        color: #dc2626;
    }

    .pos-add-tab {
        min-width: 36px;
        width: 36px;
        justify-content: center;
        background: #0b65d8;
        border-radius: 999px;
        height: 28px;
        align-self: center;
        font-size: 18px;
    }

    .pos-top-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        font-size: 12px;
        font-weight: 700;
    }

    .pos-top-actions a,
    .pos-top-actions button {
        color: #fff;
        border: 0;
        background: transparent;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        height: 30px;
        padding: 0 6px;
        border-radius: 4px;
    }

    .pos-top-actions a:hover,
    .pos-top-actions button:hover {
        background: rgba(255, 255, 255, .16);
    }

    .pos-workspace {
        height: calc(100vh - 44px);
        display: grid;
        grid-template-columns: minmax(0, 1fr) 370px;
        gap: 8px;
        padding: 8px;
    }

    .pos-cart-area {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .pos-sale-title-row {
        height: 58px;
        background: #fff;
        border-radius: 6px;
        border: 1px solid #dbe3ef;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .pos-sale-title-row h1 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
    }

    .pos-sale-title-row p {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .pos-mini-link {
        height: 30px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        color: #334155;
        background: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .pos-alert {
        position: fixed;
        top: 52px;
        left: 16px;
        right: 390px;
        min-height: 38px;
        border-radius: 6px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 700;
        z-index: 5;
    }

    .pos-alert-success {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
    }

    .pos-alert-error {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .pos-product-suggest {
        display: none;
        max-height: 245px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid var(--app-primary-border);
        border-radius: 6px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .12);
        z-index: 20;
    }

    .pos-product-suggest.show { display: block; }

    .pos-suggest-item {
        width: 100%;
        min-height: 44px;
        border: 0;
        border-bottom: 1px solid #eef2f7;
        background: #fff;
        padding: 7px 12px;
        display: grid;
        grid-template-columns: 120px minmax(0, 1fr) 110px 70px;
        gap: 12px;
        align-items: center;
        text-align: left;
        font-size: 13px;
        cursor: pointer;
    }

    .pos-suggest-item:hover { background: var(--app-primary-soft); }
    .pos-suggest-item strong { font-weight: 800; }
    .pos-suggest-item em { font-style: normal; color: #16a34a; font-weight: 700; }

    .pos-items-table-card {
        flex: 1;
        min-height: 0;
        background: #fff;
        border-radius: 6px;
        border: 1px solid #dbe3ef;
        overflow: auto;
    }

    .pos-items-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 13px;
    }

    .pos-items-table thead tr { background: #f8fafc; }

    .pos-items-table th {
        height: 34px;
        padding: 7px 8px;
        text-align: left;
        color: #334155;
        font-weight: 800;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .pos-items-table td {
        height: 46px;
        padding: 7px 8px;
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
        white-space: nowrap;
    }

    .pos-items-table tbody tr:hover td { background: #f8fafc; }

    .pos-col-index { width: 42px; }
    .pos-col-remove { width: 42px; }
    .pos-col-action { width: 54px; }

    .pos-items-table th:nth-child(3),
    .pos-items-table td:nth-child(3) { width: 130px; }

    .pos-items-table th:nth-child(5),
    .pos-items-table td:nth-child(5) { width: 120px; }

    .pos-items-table th:nth-child(6),
    .pos-items-table td:nth-child(6),
    .pos-items-table th:nth-child(7),
    .pos-items-table td:nth-child(7) { width: 135px; }

    .pos-empty-line {
        height: 220px !important;
        text-align: center;
        color: #64748b;
        font-weight: 700;
    }

    .pos-remove-btn,
    .pos-more-btn {
        width: 28px;
        height: 28px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: #64748b;
        cursor: pointer;
        font-weight: 900;
    }

    .pos-remove-btn:hover {
        color: #dc2626;
        background: #fee2e2;
    }

    .pos-qty-box {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .pos-qty-box button {
        width: 24px;
        height: 24px;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: var(--app-primary);
        font-size: 18px;
        cursor: pointer;
    }

    .pos-qty-box input {
        width: 50px;
        height: 28px;
        border: 0;
        border-bottom: 1px solid #ef4444;
        text-align: center;
        outline: none;
        color: #ef4444;
        font-weight: 800;
        background: transparent;
    }

    .pos-note-line {
        height: 44px;
        background: #fff;
        border-radius: 6px;
        border: 1px solid #dbe3ef;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 12px;
    }

    .pos-note-line span { color: #94a3b8; }

    .pos-note-line input {
        width: 100%;
        height: 100%;
        border: 0;
        outline: none;
        font-size: 13px;
        color: #334155;
    }

    .pos-mode-bar {
        height: 36px;
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pos-mode-bar button {
        height: 32px;
        border: 0;
        background: transparent;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        border-radius: 999px;
        padding: 0 12px;
        cursor: pointer;
    }

    .pos-mode-bar button.active {
        color: var(--app-primary);
        background: #e0f2fe;
    }

    .pos-payment-panel {
        background: #fff;
        border-radius: 6px;
        border: 1px solid #dbe3ef;
        padding: 12px;
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow-y: auto;
    }

    .pos-info-row {
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        color: #334155;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .pos-small-select {
        border: 0;
        background: transparent;
        color: #334155;
        font-weight: 700;
        outline: none;
       max-width: 130px;
        height: auto;
        line-height: 1.6;
    }

    .pos-customer-select-wrap { margin-bottom: 14px; }

    .pos-customer-select-wrap label,
    .pos-receiver-box label {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .pos-customer-select-wrap select {
        width: 100%;
        height: 36px;
        border: 0;
        border-radius: 4px;
        background: #eef2f7;
        color: var(--app-primary);
        padding: 0 10px;
        font-weight: 800;
        outline: none;
    }

    .pos-customer-hint {
        margin-top: 6px;
        font-size: 11px;
        color: #64748b;
    }

    .pos-receiver-box {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 14px;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
    }

    .pos-receiver-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #111827;
        margin-bottom: 3px;
    }

    .pos-receiver-title button {
        height: 26px;
        border: 1px solid var(--app-primary-border);
        background: var(--app-primary-soft);
        color: var(--app-primary);
        border-radius: 5px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .pos-receiver-box input,
    .pos-receiver-box textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        padding: 8px 10px;
        outline: none;
        font-size: 13px;
        color: #111827;
        background: #fff;
    }

    .pos-receiver-box textarea { resize: vertical; }

    .pos-summary-box {
        margin-top: 8px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        font-size: 14px;
    }

    .pos-summary-box > div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .pos-summary-box span {
        color: #111827;
        font-weight: 700;
    }

    .pos-summary-box strong {
        font-size: 16px;
        font-weight: 900;
    }

    .pos-summary-box input {
        width: 140px;
        height: 32px;
        border: 0;
        border-bottom: 1px solid #cbd5e1;
        text-align: right;
        outline: none;
        font-size: 14px;
        font-weight: 700;
        background: transparent;
    }

    .need-pay-row strong {
        color: var(--app-primary);
        font-size: 21px;
    }

    .pos-checkout-btn {
        margin-top: auto;
        width: 100%;
        min-height: 54px;
        border: 0;
        border-radius: 8px;
        background: var(--app-primary);
        color: #fff;
        font-size: 16px;
        font-weight: 900;
        cursor: pointer;
    }

    .pos-checkout-btn:hover { background: var(--app-primary-dark); }
    .pos-checkout-btn:disabled { opacity: .75; cursor: not-allowed; }
    .text-right { text-align: right !important; }

    .pos-dialog-overlay {
        position: fixed;
        inset: 0;
        z-index: 20000;
        background: rgba(0, 0, 0, .52);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }

    .pos-dialog-overlay.hidden { display: none !important; }

    .pos-confirm-dialog,
    .pos-message-dialog {
        width: 420px;
        max-width: calc(100vw - 36px);
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 20px 55px rgba(15, 23, 42, .32);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        overflow: hidden;
    }

    .pos-confirm-title,
    .pos-message-title {
        padding: 22px 26px 8px;
        font-size: 15px;
        font-weight: 900;
        color: #ef233c;
    }

    .pos-message-title.success { color: #15803d; }
    .pos-message-title.error { color: #dc2626; }

    .pos-confirm-content,
    .pos-message-content {
        padding: 6px 26px 8px;
        color: #111827;
        font-size: 14px;
        line-height: 1.55;
        white-space: normal;
    }

    .pos-confirm-content ul {
        margin: 8px 0 0;
        padding-left: 18px;
    }

    .pos-confirm-content li { margin-bottom: 4px; }

    .pos-confirm-actions,
    .pos-message-actions {
        padding: 18px 26px 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .pos-confirm-danger,
    .pos-confirm-cancel,
    .pos-message-ok {
        height: 36px;
        min-width: 82px;
        padding: 0 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        transition: .15s;
    }

    .pos-confirm-danger {
        border: 1px solid #ef233c;
        background: #ef233c;
        color: #fff;
    }

    .pos-confirm-cancel {
        border: 1px solid var(--app-primary);
        background: #fff;
        color: var(--app-primary);
    }

    .pos-message-ok {
        border: 1px solid #4f46e5;
        background: #4f46e5;
        color: #fff;
    }

    @media (max-width: 1100px) {
        .pos-topbar { grid-template-columns: 260px minmax(0, 1fr); }
        .pos-top-actions { display: none; }
        .pos-workspace { grid-template-columns: 1fr; overflow-y: auto; }
        .pos-payment-panel { min-height: 360px; }
    }
</style>

<script>
    const POS_PRODUCTS = @json($posProducts);
    const POS_CUSTOMERS = @json($posCustomers);
    const EDITING_ORDER = @json($editingOrderData);
    window.RETURN_MODE = {{ ($returnMode ?? false) ? 'true' : 'false' }};
    const SALE_STORAGE_KEY = 'apple_admin_sale_tabs_v5';

    function updateReturnRefund() {
        if (!window.RETURN_MODE) return;
        const subtotal = (typeof cart !== 'undefined' && Array.isArray(cart) ? cart : [])
            .reduce(function (s, i) { return s + Number(i.quantity || 0) * Number(i.price || 0); }, 0);
        const feeEl = document.getElementById('returnFeeInput');
        const fee = feeEl ? Number(feeEl.value || 0) : 0;
        const gt = document.getElementById('grandTotalText');
        if (gt) gt.innerText = formatMoney(Math.max(0, subtotal - fee));
    }

    let saleTabs = [];
    let activeSaleTabId = null;
    let cart = [];

    const productSearchInput = document.getElementById('productSearchInput');
    const productSuggestBox = document.getElementById('productSuggestBox');
    const checkoutForm = document.getElementById('checkoutForm');

    document.addEventListener('DOMContentLoaded', function () {
        loadSaleTabs();
        cart = getActiveSaleTab().cart || [];

        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();

        if (productSearchInput) {
            productSearchInput.addEventListener('input', function () {
                renderProductSuggestions(this.value.trim().toLowerCase());
            });

            productSearchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    const firstButton = productSuggestBox.querySelector('.pos-suggest-item');
                    if (firstButton) firstButton.click();
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'F3') {
                event.preventDefault();
                productSearchInput?.focus();
            }
        });

        [
            'customerSelect',
            'receiverNameInput',
            'receiverPhoneInput',
            'receiverAddressInput',
            'orderNoteInput',
            'customerPaymentInput',
        ].forEach(function (id) {
            const element = document.getElementById(id);

            if (element) {
                element.addEventListener('input', function () {
                    if (id === 'customerPaymentInput') element.dataset.touched = '1';
                    syncCurrentTabFromForm();
                });

                element.addEventListener('change', function () {
                    if (id === 'customerSelect') onCustomerChanged();
                    if (id === 'customerPaymentInput') element.dataset.touched = '1';
                    syncCurrentTabFromForm();
                });
            }
        });

        document.querySelectorAll('.pos-mode-bar button').forEach(function (button) {
            button.addEventListener('click', function () {
                document.querySelectorAll('.pos-mode-bar button').forEach(function (item) {
                    item.classList.remove('active');
                });

                button.classList.add('active');
                syncCurrentTabFromForm();
            });
        });

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', submitCheckout);
        }

        window.addEventListener('beforeunload', syncCurrentTabFromForm);
    });

    function createEmptySaleTab(index = 1) {
        return {
            id: 'tab_' + Date.now() + '_' + Math.floor(Math.random() * 9999),
            name: 'Hóa đơn ' + index,
            customer_id: '',
            receiver_name: '',
            receiver_phone: '',
            receiver_address: '',
            note: '',
            customer_payment: 0,
            payment_touched: false,
            cart: [],
        };
    }

    function loadSaleTabs() {
        if (EDITING_ORDER && Array.isArray(EDITING_ORDER.items)) {
            const editTab = {
                id: 'edit_' + EDITING_ORDER.id,
                name: 'Update_' + (EDITING_ORDER.code || EDITING_ORDER.id),
                customer_id: EDITING_ORDER.customer_id || '',
                receiver_name: EDITING_ORDER.receiver_name || '',
                receiver_phone: EDITING_ORDER.receiver_phone || '',
                receiver_address: EDITING_ORDER.receiver_address || '',
                note: EDITING_ORDER.note || '',
                customer_payment: 0,
                payment_touched: false,
                cart: EDITING_ORDER.items.map(function (item) {
                    return {
                        id: Number(item.id),
                        code: item.code || '',
                        name: item.name || 'Sản phẩm',
                        price: Number(item.price || 0),
                        stock: Number(item.stock || 0),
                        quantity: Number(item.quantity || 1),
                    };
                }),
            };

            saleTabs = [editTab];
            activeSaleTabId = editTab.id;
            return;
        }

        try {
            const raw = localStorage.getItem(SALE_STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : null;

            if (parsed && Array.isArray(parsed.tabs) && parsed.tabs.length > 0) {
                saleTabs = parsed.tabs.map(normalizeTab);
                activeSaleTabId = parsed.activeTabId || saleTabs[0].id;
                return;
            }
        } catch (error) {
            console.warn('Không đọc được sale tabs localStorage', error);
        }

        const firstTab = createEmptySaleTab(1);
        saleTabs = [firstTab];
        activeSaleTabId = firstTab.id;
        saveSaleTabs();
    }

    function normalizeTab(tab, index = 0) {
        return {
            id: tab.id || ('tab_' + Date.now() + '_' + index),
            name: tab.name || ('Hóa đơn ' + (index + 1)),
            customer_id: tab.customer_id || '',
            receiver_name: tab.receiver_name || '',
            receiver_phone: tab.receiver_phone || '',
            receiver_address: tab.receiver_address || '',
            note: tab.note || '',
            customer_payment: tab.customer_payment || 0,
            payment_touched: !!tab.payment_touched,
            cart: Array.isArray(tab.cart) ? tab.cart : [],
        };
    }

    function saveSaleTabs() {
        if (EDITING_ORDER) return;

        localStorage.setItem(SALE_STORAGE_KEY, JSON.stringify({
            activeTabId: activeSaleTabId,
            tabs: saleTabs,
        }));
    }

    function getActiveSaleTab() {
        let tab = saleTabs.find(function (item) {
            return item.id === activeSaleTabId;
        });

        if (!tab) {
            tab = saleTabs[0] || createEmptySaleTab(1);
            activeSaleTabId = tab.id;

            if (saleTabs.length === 0) {
                saleTabs.push(tab);
            }
        }

        return tab;
    }

    function renderSaleTabs() {
        const box = document.getElementById('saleTabsBox');
        if (!box) return;

        box.innerHTML = saleTabs.map(function (tab) {
            const activeClass = tab.id === activeSaleTabId ? 'active' : '';

            return `
                <button type="button" class="pos-tab ${activeClass}" onclick="switchSaleTab('${tab.id}')">
                    ${escapeHtml(tab.name)}
                    ${EDITING_ORDER ? '' : `<span class="close-tab" title="Đóng hóa đơn" onclick="event.stopPropagation(); closeSaleTab('${tab.id}')">×</span>`}
                </button>
            `;
        }).join('') + `
            ${EDITING_ORDER ? '' : `<button type="button" class="pos-add-tab" title="Thêm hóa đơn mới" onclick="addSaleTab()">＋</button>`}
        `;

        updateActiveInvoiceText();
    }

    function updateActiveInvoiceText() {
        const activeText = document.getElementById('activeInvoiceText');
        const tab = getActiveSaleTab();

        if (!activeText) return;

        if (EDITING_ORDER) {
            activeText.textContent = 'Đang sửa hóa đơn ' + (EDITING_ORDER.code || '');
            return;
        }

        activeText.textContent = 'Đang bán tại ' + tab.name + '. Mỗi tab giữ riêng khách hàng, người nhận và giỏ hàng.';
    }

    function addSaleTab() {
        syncCurrentTabFromForm();

        const newTab = createEmptySaleTab(saleTabs.length + 1);
        saleTabs.push(newTab);
        activeSaleTabId = newTab.id;
        cart = newTab.cart;

        saveSaleTabs();
        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();

        productSearchInput?.focus();
    }

    function switchSaleTab(tabId) {
        syncCurrentTabFromForm();

        activeSaleTabId = tabId;
        cart = getActiveSaleTab().cart || [];

        saveSaleTabs();
        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();
    }

    async function closeSaleTab(tabId) {
        const tab = saleTabs.find(item => item.id === tabId);

        if (tab && tab.cart && tab.cart.length > 0) {
            const ok = await showPosConfirm({
                title: 'Đóng hóa đơn',
                html: `<p>${escapeHtml(tab.name)} đang có sản phẩm. Bạn có chắc muốn đóng tab này?</p>`,
                okText: 'Đóng',
                cancelText: 'Bỏ qua',
            });

            if (!ok) return;
        }

        if (saleTabs.length <= 1) {
            const active = getActiveSaleTab();
            active.cart = [];
            active.customer_id = '';
            active.receiver_name = '';
            active.receiver_phone = '';
            active.receiver_address = '';
            active.note = '';
            active.customer_payment = 0;
            active.payment_touched = false;
            cart = active.cart;

            saveSaleTabs();
            applyActiveTabToForm();
            renderSaleTabs();
            renderCart();
            return;
        }

        const index = saleTabs.findIndex(tab => tab.id === tabId);
        saleTabs = saleTabs.filter(tab => tab.id !== tabId);

        if (activeSaleTabId === tabId) {
            const nextTab = saleTabs[index] || saleTabs[index - 1] || saleTabs[0];
            activeSaleTabId = nextTab.id;
        }

        cart = getActiveSaleTab().cart || [];

        saveSaleTabs();
        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();
    }

    function syncCurrentTabFromForm() {
        if (!saleTabs.length) return;

        const tab = getActiveSaleTab();
        const customerSelect = document.getElementById('customerSelect');
        const receiverNameInput = document.getElementById('receiverNameInput');
        const receiverPhoneInput = document.getElementById('receiverPhoneInput');
        const receiverAddressInput = document.getElementById('receiverAddressInput');
        const orderNoteInput = document.getElementById('orderNoteInput');
        const customerPaymentInput = document.getElementById('customerPaymentInput');

        tab.cart = cart;
        tab.customer_id = customerSelect ? customerSelect.value : '';
        tab.receiver_name = receiverNameInput ? receiverNameInput.value : '';
        tab.receiver_phone = receiverPhoneInput ? receiverPhoneInput.value : '';
        tab.receiver_address = receiverAddressInput ? receiverAddressInput.value : '';
        tab.note = orderNoteInput ? orderNoteInput.value : '';
        tab.customer_payment = customerPaymentInput ? customerPaymentInput.value : 0;
        tab.payment_touched = customerPaymentInput ? customerPaymentInput.dataset.touched === '1' : false;

        saveSaleTabs();
    }

    function applyActiveTabToForm() {
        const tab = getActiveSaleTab();

        setValue('customerSelect', tab.customer_id || '');
        setValue('receiverNameInput', tab.receiver_name || '');
        setValue('receiverPhoneInput', tab.receiver_phone || '');
        setValue('receiverAddressInput', tab.receiver_address || '');
        setValue('orderNoteInput', tab.note || '');

        const customerPaymentInput = document.getElementById('customerPaymentInput');
        if (customerPaymentInput) {
            customerPaymentInput.value = tab.customer_payment || 0;
            customerPaymentInput.dataset.touched = tab.payment_touched ? '1' : '';
        }

        updateCustomerHint();
    }

    function setValue(id, value) {
        const element = document.getElementById(id);
        if (element) element.value = value;
    }

    function onCustomerChanged() {
        const tab = getActiveSaleTab();

        if (!tab.receiver_name && !tab.receiver_phone && !tab.receiver_address) {
            fillReceiverFromCustomer(false);
        }

        updateCustomerHint();
    }

    function fillReceiverFromCustomer(shouldSync = true) {
        const customerSelect = document.getElementById('customerSelect');
        if (!customerSelect) return;

        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) return;

        setValue('receiverNameInput', selectedOption.dataset.name || '');
        setValue('receiverPhoneInput', selectedOption.dataset.phone || '');
        setValue('receiverAddressInput', selectedOption.dataset.address || '');

        if (shouldSync) syncCurrentTabFromForm();
    }

    function updateCustomerHint() {
        const customerSelect = document.getElementById('customerSelect');
        const hint = document.getElementById('customerHint');

        if (!customerSelect || !hint) return;

        const selected = customerSelect.options[customerSelect.selectedIndex];

        if (!selected || !selected.value) {
            hint.textContent = 'Có thể chọn khách hàng hoặc để Khách lẻ.';
            return;
        }

        const phone = selected.dataset.phone ? ' • ' + selected.dataset.phone : '';
        const address = selected.dataset.address ? ' • ' + selected.dataset.address : '';
        hint.textContent = (selected.dataset.name || selected.textContent.trim()) + phone + address;
    }

    function clearActiveTabAfterCheckout() {
        if (EDITING_ORDER) return;

        saleTabs = saleTabs.filter(tab => tab.id !== activeSaleTabId);

        if (saleTabs.length === 0) {
            const newTab = createEmptySaleTab(1);
            saleTabs.push(newTab);
            activeSaleTabId = newTab.id;
        } else {
            activeSaleTabId = saleTabs[0].id;
        }

        cart = getActiveSaleTab().cart || [];
        saveSaleTabs();
    }

    function decreaseLocalStockAfterCheckout(submittedCart) {
        if (!Array.isArray(submittedCart)) return;

        submittedCart.forEach(function (item) {
            const product = POS_PRODUCTS.find(function (productItem) {
                return Number(productItem.id) === Number(item.id);
            });

            if (!product) return;

            const currentStock = Number(product.stock || 0);
            const soldQuantity = Number(item.quantity || 0);

            product.stock = Math.max(0, currentStock - soldQuantity);
        });
    }

    function renderProductSuggestions(keyword) {
        if (!productSuggestBox) return;

        if (!keyword) {
            productSuggestBox.classList.remove('show');
            productSuggestBox.innerHTML = '';
            return;
        }

        const foundProducts = POS_PRODUCTS.filter(function (product) {
            return String(product.name + ' ' + product.code).toLowerCase().includes(keyword);
        }).slice(0, 12);

        if (foundProducts.length === 0) {
            productSuggestBox.classList.add('show');
            productSuggestBox.innerHTML = '<div class="pos-suggest-item"><strong>Không tìm thấy hàng hóa</strong></div>';
            return;
        }

        productSuggestBox.classList.add('show');
        productSuggestBox.innerHTML = foundProducts.map(function (product) {
            return `
                <button type="button" class="pos-suggest-item" onclick="addToCart(${Number(product.id)})">
                    <strong>${escapeHtml(product.code || '---')}</strong>
                    <span>${escapeHtml(product.name)}</span>
                    <b>${formatMoney(product.price)}</b>
                    <em>Tồn ${Number(product.stock || 0)}</em>
                </button>
            `;
        }).join('');
    }

    function addToCart(productId) {
        const product = POS_PRODUCTS.find(item => Number(item.id) === Number(productId));

        if (!product) {
            showPosMessage({ title: 'Không tìm thấy sản phẩm', message: 'Sản phẩm này không tồn tại hoặc đã bị xóa.', type: 'error' });
            return;
        }

        if (Number(product.stock || 0) <= 0) {
            showPosMessage({ title: 'Hết tồn kho', message: 'Sản phẩm này đã hết tồn kho.', type: 'error' });
            return;
        }

        const existedItem = cart.find(item => Number(item.id) === Number(product.id));

        if (existedItem) {
            if (Number(existedItem.quantity) + 1 > Number(product.stock)) {
                showPosMessage({ title: 'Không đủ tồn kho', message: 'Không thể thêm quá số lượng tồn kho.', type: 'error' });
                return;
            }

            existedItem.quantity++;
        } else {
            cart.push({
                id: Number(product.id),
                code: product.code || '',
                name: product.name,
                price: Number(product.price || 0),
                stock: Number(product.stock || 0),
                quantity: 1,
            });
        }

        if (productSearchInput) productSearchInput.value = '';
        if (productSuggestBox) {
            productSuggestBox.classList.remove('show');
            productSuggestBox.innerHTML = '';
        }

        renderCart();
        syncCurrentTabFromForm();
    }

    function updateQty(productId, value) {
        const item = cart.find(cartItem => Number(cartItem.id) === Number(productId));
        if (!item) return;

        let quantity = Number(value || 1);

        if (quantity <= 0) quantity = 1;

        if (quantity > Number(item.stock)) {
            showPosMessage({ title: 'Không đủ tồn kho', message: 'Không thể vượt quá tồn kho.', type: 'error' });
            quantity = Number(item.stock);
        }

        item.quantity = quantity;
        renderCart();
        syncCurrentTabFromForm();
    }

    function increaseQty(productId) {
        const item = cart.find(cartItem => Number(cartItem.id) === Number(productId));
        if (!item) return;
        updateQty(productId, Number(item.quantity) + 1);
    }

    function decreaseQty(productId) {
        const item = cart.find(cartItem => Number(cartItem.id) === Number(productId));
        if (!item) return;

        if (Number(item.quantity) <= 1) {
            removeItem(productId);
            return;
        }

        updateQty(productId, Number(item.quantity) - 1);
    }

    function removeItem(productId) {
        cart = cart.filter(cartItem => Number(cartItem.id) !== Number(productId));
        renderCart();
        syncCurrentTabFromForm();
    }

    function renderCart() {
        const cartList = document.getElementById('cartList');
        const cartJsonInput = document.getElementById('cartJsonInput');
        const subtotalText = document.getElementById('subtotalText');
        const grandTotalText = document.getElementById('grandTotalText');
        const customerPaymentInput = document.getElementById('customerPaymentInput');

        const subtotal = cart.reduce((sum, item) => sum + Number(item.quantity || 0) * Number(item.price || 0), 0);

        if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);
        if (subtotalText) subtotalText.innerText = formatMoney(subtotal);
        if (grandTotalText) grandTotalText.innerText = formatMoney(subtotal);

        if (customerPaymentInput && customerPaymentInput.dataset.touched !== '1') {
            customerPaymentInput.value = subtotal;
        }

        if (!cartList) return;

        if (cart.length === 0) {
            cartList.innerHTML = `
                <tr>
                    <td colspan="8" class="pos-empty-line">
                        Chưa có sản phẩm. Gõ tên/mã hàng ở ô tìm kiếm rồi chọn sản phẩm.
                    </td>
                </tr>
            `;
            return;
        }

        cartList.innerHTML = cart.map(function (item, index) {
            const lineTotal = Number(item.quantity || 0) * Number(item.price || 0);

            return `
                <tr>
                    <td>${index + 1}</td>
                    <td>
                        <button type="button" class="pos-remove-btn" title="Xóa sản phẩm khỏi hóa đơn" onclick="removeItem(${Number(item.id)})">🗑</button>
                    </td>
                    <td>${escapeHtml(item.code || '---')}</td>
                    <td>${escapeHtml(item.name)}</td>
                    <td class="text-right">
                        <div class="pos-qty-box">
                            <button type="button" title="Giảm số lượng" onclick="decreaseQty(${Number(item.id)})">−</button>
                            <input type="number" min="1" max="${Number(item.stock)}" value="${Number(item.quantity)}" onchange="updateQty(${Number(item.id)}, this.value)">
                            <button type="button" title="Tăng số lượng" onclick="increaseQty(${Number(item.id)})">＋</button>
                        </div>
                    </td>
                    <td class="text-right">${formatMoney(item.price)}</td>
                    <td class="text-right"><strong>${formatMoney(lineTotal)}</strong></td>
                    <td class="text-right"><button type="button" class="pos-more-btn" title="Tùy chọn khác">⋮</button></td>
                </tr>
            `;
        }).join('');
    }

    async function submitCheckout(event) {
        event.preventDefault();
        syncCurrentTabFromForm();

        if (cart.length === 0) {
            await showPosMessage({ title: 'Thông báo', message: 'Giỏ hàng đang trống, vui lòng chọn sản phẩm.', type: 'error' });
            return;
        }

        if (window.RETURN_MODE) {
            const cartJsonInput = document.getElementById('cartJsonInput');
            if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);
            checkoutForm.submit();
            return;
        }

        const confirmed = await showPosConfirm({
            title: EDITING_ORDER ? 'Cập nhật hóa đơn' : 'Thanh toán hóa đơn',
            html: EDITING_ORDER
                ? `
                    <p>Khi thay đổi thông tin trên hóa đơn, hệ thống sẽ:</p>
                    <ul>
                        <li>Cập nhật lại thông tin hóa đơn.</li>
                        <li>Cập nhật lại danh sách sản phẩm trong hóa đơn.</li>
                        <li>Xử lý lại tồn kho dựa trên số lượng mới.</li>
                    </ul>
                    <p>Bạn có muốn tiếp tục?</p>
                `
                : `
                    <p>Xác nhận thanh toán hóa đơn này?</p>
                    <p>Hệ thống sẽ tạo đơn hàng và trừ tồn kho sản phẩm.</p>
                `,
            okText: EDITING_ORDER ? 'Đồng ý' : 'Thanh toán',
            cancelText: 'Bỏ qua',
        });

        if (!confirmed) return;

        const cartJsonInput = document.getElementById('cartJsonInput');
        if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);

        const submitButton = checkoutForm.querySelector('.pos-checkout-btn');
        const oldButtonText = submitButton.innerText;

        submitButton.disabled = true;
        submitButton.innerText = 'Đang xử lý...';

        try {
            const formData = new FormData(checkoutForm);

            const response = await fetch(checkoutForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Không thể xử lý hóa đơn.');
            }

            const submittedCartSnapshot = cart.map(function (item) {
                return {
                    id: Number(item.id),
                    quantity: Number(item.quantity || 0),
                };
            });

            await showPosMessage({
                title: EDITING_ORDER ? 'Cập nhật hóa đơn' : 'Thanh toán hóa đơn',
                message: result.message || 'Thao tác thành công.',
                type: 'success',
            });

            /**
             * Không redirect ngay sau khi lưu bằng Ajax.
             * Nếu redirect thì trình duyệt sẽ load trang mới, nhìn giống submit thường.
             */
            if (!EDITING_ORDER) {
                decreaseLocalStockAfterCheckout(submittedCartSnapshot);
                clearActiveTabAfterCheckout();
                applyActiveTabToForm();
                renderSaleTabs();
                renderCart();

                submitButton.disabled = false;
                submitButton.innerText = oldButtonText;
                productSearchInput?.focus();
            } else {
                submitButton.disabled = false;
                submitButton.innerText = oldButtonText;

                const activeText = document.getElementById('activeInvoiceText');
                if (activeText) {
                    activeText.textContent = 'Đã cập nhật hóa đơn ' + (EDITING_ORDER.code || '') + ' thành công.';
                }
            }
        } catch (error) {
            await showPosMessage({
                title: 'Không thể xử lý hóa đơn',
                message: error.message || 'Có lỗi xảy ra khi xử lý hóa đơn.',
                type: 'error',
            });

            submitButton.disabled = false;
            submitButton.innerText = oldButtonText;
        }
    }

    function showPosConfirm(options) {
        return new Promise(function (resolve) {
            const overlay = document.getElementById('posConfirmOverlay');
            const title = document.getElementById('posConfirmTitle');
            const content = document.getElementById('posConfirmContent');
            const okBtn = document.getElementById('posConfirmOkBtn');
            const cancelBtn = document.getElementById('posConfirmCancelBtn');

            if (!overlay || !title || !content || !okBtn || !cancelBtn) {
                resolve(window.confirm(options?.fallback || 'Bạn có chắc muốn tiếp tục?'));
                return;
            }

            title.textContent = options.title || 'Xác nhận';
            content.innerHTML = options.html || '<p>Bạn có chắc muốn tiếp tục?</p>';
            okBtn.textContent = options.okText || 'Đồng ý';
            cancelBtn.textContent = options.cancelText || 'Bỏ qua';

            overlay.classList.remove('hidden');

            const cleanup = function () {
                overlay.classList.add('hidden');
                okBtn.removeEventListener('click', onOk);
                cancelBtn.removeEventListener('click', onCancel);
                overlay.removeEventListener('click', onOverlayClick);
                document.removeEventListener('keydown', onKeyDown);
            };

            const onOk = function () {
                cleanup();
                resolve(true);
            };

            const onCancel = function () {
                cleanup();
                resolve(false);
            };

            const onOverlayClick = function (event) {
                if (event.target === overlay) onCancel();
            };

            const onKeyDown = function (event) {
                if (event.key === 'Escape') onCancel();
            };

            okBtn.addEventListener('click', onOk);
            cancelBtn.addEventListener('click', onCancel);
            overlay.addEventListener('click', onOverlayClick);
            document.addEventListener('keydown', onKeyDown);
        });
    }

    function showPosMessage(options) {
        return new Promise(function (resolve) {
            const overlay = document.getElementById('posMessageOverlay');
            const title = document.getElementById('posMessageTitle');
            const content = document.getElementById('posMessageContent');
            const okBtn = document.getElementById('posMessageOkBtn');

            if (!overlay || !title || !content || !okBtn) {
                window.alert(options?.message || 'Thông báo');
                resolve();
                return;
            }

            title.textContent = options.title || 'Thông báo';
            title.classList.remove('success', 'error');
            title.classList.add(options.type === 'success' ? 'success' : 'error');
            content.textContent = options.message || '';

            overlay.classList.remove('hidden');

            const cleanup = function () {
                overlay.classList.add('hidden');
                okBtn.removeEventListener('click', onOk);
                overlay.removeEventListener('click', onOverlayClick);
                document.removeEventListener('keydown', onKeyDown);
            };

            const onOk = function () {
                cleanup();
                resolve();
            };

            const onOverlayClick = function (event) {
                if (event.target === overlay) onOk();
            };

            const onKeyDown = function (event) {
                if (event.key === 'Escape' || event.key === 'Enter') onOk();
            };

            okBtn.addEventListener('click', onOk);
            overlay.addEventListener('click', onOverlayClick);
            document.addEventListener('keydown', onKeyDown);
        });
    }

    function formatMoney(number) {
        return new Intl.NumberFormat('vi-VN').format(Number(number || 0));
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
</script>
@endsection


@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/sales/quantity-fix.css') }}">
@endpush


@once
{{-- FIX_QTY_INPUT_WIDTH_START --}}
<style>
/* Sửa ô số lượng màn hình bán hàng - web chính */
#salesTable input[type="number"],
.sales-table input[type="number"],
.invoice-table input[type="number"],
table input[type="number"],
input[type="number"][name*="quantity"],
input[type="number"][id*="quantity"],
input[type="number"].quantity-input,
input[type="number"].qty-input,
input[type="number"].sale-quantity-input {
    width: 92px !important;
    min-width: 92px !important;
    max-width: 92px !important;
    height: 38px !important;
    padding: 0 12px !important;
    text-align: center !important;
    box-sizing: border-box !important;
    font-size: 15px !important;
    font-weight: 700 !important;
}

/* Cho nút +/- có khoảng thở */
td:has(input[type="number"]) {
    white-space: nowrap !important;
}
</style>
{{-- FIX_QTY_INPUT_WIDTH_END --}}
@endonce
