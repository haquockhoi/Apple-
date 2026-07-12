@extends('layouts.admin')

@section('title', 'Trả hàng | Apple Admin')
@section('page-title', 'Trả hàng')

@section('content')
<form action="{{ route('admin.returns.store') }}" method="POST">
    @csrf
    <input type="hidden" name="order_id" value="{{ $order->id }}">

    <div class="pos-return">
        <div class="pos-return-main">
            <div class="prt-head">
                <div>
                    <h1>↩ Trả hàng</h1>
                    <p>Đơn gốc: <strong>{{ $order->code }}</strong></p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="prt-back">← Danh sách đơn hàng</a>
            </div>

            @if ($errors->any())
                <div class="prt-alert">{{ $errors->first() }}</div>
            @endif

            @forelse ($order->items as $item)
                <div class="pri-card">
                    <button type="button" class="pri-remove" title="Bỏ khỏi phiếu trả">🗑</button>
                    <div class="pri-info">
                        <div class="pri-code">{{ $item->product?->code ?? '---' }}</div>
                        <div class="pri-name">{{ $item->product?->name ?? 'Sản phẩm đã xóa' }}</div>
                    </div>
                    <div class="pri-qty">
                        <input type="hidden" name="product_id[]" value="{{ $item->product_id }}">
                        <input type="hidden" name="price[]" value="{{ $item->selling_price }}">
                        <div class="prt-stepper">
                            <button type="button" class="prt-minus">−</button>
                            <input type="number" name="quantity[]" class="ret-qty" value="0" min="0" max="{{ $item->quantity }}" data-price="{{ $item->selling_price }}">
                            <button type="button" class="prt-plus">+</button>
                        </div>
                        <div class="prt-max">/ {{ $item->quantity }}</div>
                    </div>
                    <div class="pri-price">{{ number_format($item->selling_price, 0, ',', '.') }}</div>
                    <div class="pri-total ret-line">0</div>
                </div>
            @empty
                <div class="pri-card"><div class="pri-info">Đơn này không có sản phẩm.</div></div>
            @endforelse

            <textarea name="note" class="prt-note" placeholder="Ghi chú phiếu trả..."></textarea>
        </div>

        <aside class="pos-return-side">
            <div class="prt-customer">
                <span class="prt-cus-name">{{ $order->customer?->name ?? $order->customer_name ?? 'Khách lẻ' }}</span>
                <span class="prt-cus-phone">{{ $order->customer?->phone ?? $order->customer_phone ?? '' }}</span>
            </div>
            <div class="prt-return-label">Trả hàng <span>/ {{ $order->code }}</span></div>
            <div class="prt-line"><span>Tổng giá gốc hàng mua</span><strong id="retGross">0</strong></div>
            <div class="prt-line"><span>Tổng tiền hàng trả</span><strong id="retTotal">0</strong></div>
            <div class="prt-line"><span>Giảm giá</span><strong>0</strong></div>
            <div class="prt-line"><span>Phí trả hàng</span><input type="number" name="return_fee" id="returnFee" value="0" min="0"></div>
            <div class="prt-line prt-refund"><span>Cần trả khách</span><strong id="retRefund">0</strong></div>
            <button type="submit" class="prt-submit">↩ TRẢ HÀNG</button>
        </aside>
    </div>
</form>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/returns/create.blade-style-1-6390d0a1.css') }}?v=1">

<script src="{{ asset('assets/admin/returns/create/manual-script-1.js') }}?v=1"></script>
@endsection
