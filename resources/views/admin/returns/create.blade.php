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

<style>
    .pos-return { display:flex; gap:18px; align-items:flex-start; padding:18px; }
    .pos-return-main { flex:1; min-width:0; }
    .prt-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; }
    .prt-head h1 { margin:0 0 4px; font-size:22px; color:#1e293b; }
    .prt-head p { margin:0; color:#64748b; font-size:14px; }
    .prt-back { color:var(--app-primary); text-decoration:none; font-size:14px; white-space:nowrap; }
    .prt-alert { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; padding:10px 14px; border-radius:8px; margin-bottom:14px; }
    .pri-card { display:flex; align-items:center; gap:16px; background:#fff; border:1px solid #eef2f7; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.06); padding:14px 16px; margin-bottom:12px; }
    .pri-remove { border:none; background:none; cursor:pointer; color:#cbd5e1; font-size:16px; }
    .pri-remove:hover { color:#ef4444; }
    .pri-info { flex:1; min-width:0; }
    .pri-code { font-size:13px; color:var(--app-primary); font-weight:600; }
    .pri-name { font-size:14px; color:#1e293b; }
    .pri-qty { text-align:center; }
    .prt-stepper { display:inline-flex; align-items:center; border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; }
    .prt-stepper button { width:30px; height:34px; border:none; background:#f1f5f9; cursor:pointer; font-size:16px; color:#334155; }
    .prt-stepper button:hover { background:#e2e8f0; }
    .prt-stepper input { width:50px; height:34px; border:none; text-align:center; font-size:14px; -moz-appearance:textfield; }
    .prt-stepper input::-webkit-outer-spin-button, .prt-stepper input::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
    .prt-max { font-size:12px; color:#94a3b8; margin-top:4px; }
    .pri-price { width:120px; text-align:right; font-size:14px; color:#334155; }
    .pri-total { width:120px; text-align:right; font-size:14px; font-weight:600; color:#1e293b; }
    .prt-note { width:100%; margin-top:8px; min-height:80px; padding:12px; border:1px solid #cbd5e1; border-radius:12px; resize:vertical; box-sizing:border-box; }
    .pos-return-side { width:340px; flex:0 0 340px; background:#fff; border:1px solid #eef2f7; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,.06); padding:18px; position:sticky; top:18px; }
    .prt-customer { padding-bottom:12px; border-bottom:1px solid #eef2f7; margin-bottom:10px; display:flex; flex-direction:column; gap:2px; }
    .prt-cus-name { font-weight:700; color:#1e293b; font-size:15px; }
    .prt-cus-phone { color:#94a3b8; font-size:13px; }
    .prt-return-label { color:#16a34a; font-weight:700; font-size:15px; margin-bottom:6px; }
    .prt-return-label span { color:var(--app-primary); font-weight:600; }
    .prt-line { display:flex; align-items:center; justify-content:space-between; padding:9px 0; font-size:14px; color:#334155; }
    .prt-line input { width:130px; text-align:right; padding:6px 8px; border:1px solid #cbd5e1; border-radius:6px; }
    .prt-refund { border-top:1px solid #eef2f7; margin-top:4px; padding-top:14px; font-size:16px; }
    .prt-refund strong { color:var(--app-primary); font-size:20px; }
    .prt-submit { width:100%; margin-top:16px; background:var(--app-primary); color:#fff; border:none; padding:14px; border-radius:10px; font-size:16px; font-weight:700; cursor:pointer; }
    .prt-submit:hover { background:var(--app-primary-dark); }
    @media (max-width: 900px) { .pos-return { flex-direction:column; } .pos-return-side { width:100%; flex:1 1 auto; position:static; } }
</style>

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
