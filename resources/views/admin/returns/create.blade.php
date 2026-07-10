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

<script>
    (function () {
        function formatMoney(n) { return Math.round(n).toLocaleString('vi-VN'); }
        function recompute() {
            let total = 0;
            document.querySelectorAll('.ret-qty').forEach(function (inp) {
                let qty = Number(inp.value || 0);
                const max = Number(inp.max || 0);
                if (qty < 0) qty = 0;
                if (max && qty > max) { qty = max; inp.value = max; }
                const price = Number(inp.dataset.price || 0);
                const line = qty * price;
                const cell = inp.closest('.pri-card').querySelector('.ret-line');
                if (cell) cell.textContent = formatMoney(line);
                total += line;
            });
            const fee = Number(document.getElementById('returnFee').value || 0);
            document.getElementById('retGross').textContent = formatMoney(total);
            document.getElementById('retTotal').textContent = formatMoney(total);
            document.getElementById('retRefund').textContent = formatMoney(Math.max(0, total - fee));
        }
        document.querySelectorAll('.prt-stepper').forEach(function (st) {
            const input = st.querySelector('.ret-qty');
            st.querySelector('.prt-minus').addEventListener('click', function () { input.value = Math.max(0, Number(input.value || 0) - 1); recompute(); });
            st.querySelector('.prt-plus').addEventListener('click', function () { const max = Number(input.max || 0); let v = Number(input.value || 0) + 1; if (max && v > max) v = max; input.value = v; recompute(); });
        });
        document.querySelectorAll('.pri-remove').forEach(function (btn) {
            btn.addEventListener('click', function () { const card = btn.closest('.pri-card'); if (card) card.remove(); recompute(); });
        });
        document.querySelectorAll('.ret-qty').forEach(function (inp) { inp.addEventListener('input', recompute); });
        const feeEl = document.getElementById('returnFee');
        if (feeEl) feeEl.addEventListener('input', recompute);
        recompute();
    })();
</script>
@endsection
