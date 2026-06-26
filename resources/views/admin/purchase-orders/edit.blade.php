@extends('layouts.admin')

@section('title', 'Mở phiếu nhập | Apple Admin')
@section('page-title', 'Nhập hàng')

@section('content')
@php
    $poProducts = $products->map(function ($p) {
        return ['id' => $p->id, 'code' => $p->code, 'name' => $p->name, 'unit' => $p->unit, 'import_price' => (float) $p->import_price, 'stock' => (int) $p->stock_quantity];
    });
    $poItems = $purchaseOrder->items->map(function ($it) {
        return ['id' => $it->product_id, 'code' => $it->product->code ?? '', 'name' => $it->product->name ?? '', 'unit' => $it->product->unit ?? '', 'qty' => $it->quantity, 'price' => (float) $it->import_price];
    });
@endphp
<style>
.po { display:flex; gap:16px; align-items:flex-start; }
.po-left { flex:1; min-width:0; }
.po-right { width:360px; flex-shrink:0; background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:16px; }
.po-left-head { display:flex; align-items:center; gap:12px; margin-bottom:12px; }
.po-back { width:36px;height:36px;border:1px solid #e2e8f0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#334155;text-decoration:none;font-size:18px;background:#fff; }
.po-left-head h3 { font-size:18px;font-weight:700;color:#1e293b;margin:0;white-space:nowrap; }
.po-search { position:relative; flex:1; }
.po-search input { width:100%;height:40px;padding:0 14px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none; }
.po-search input:focus { border-color:var(--app-primary); }
.po-dropdown { position:absolute;top:44px;left:0;right:0;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:30;max-height:320px;overflow:auto;display:none; }
.po-dd-item { padding:10px 14px;cursor:pointer;border-bottom:1px solid #f1f5f9; }
.po-dd-item:hover { background:var(--app-primary-soft,#eff6ff); }
.po-dd-main { font-size:14px;color:#1e293b; }
.po-dd-code { font-weight:600;color:var(--app-primary); }
.po-dd-sub { font-size:12px;color:#94a3b8;margin-top:2px; }
.po-dd-empty { padding:12px 14px;color:#94a3b8;font-size:14px; }
.po-table-card { background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;min-height:420px; }
.po-table { width:100%;border-collapse:collapse;font-size:14px; }
.po-table thead th { background:#f8fafc;color:#475569;font-weight:600;text-align:left;padding:12px 14px;border-bottom:1px solid #e2e8f0;font-size:13px; }
.po-table tbody td { padding:10px 14px;border-bottom:1px solid #f1f5f9;color:#1e293b;vertical-align:middle; }
.po-c { text-align:center; }
.po-r { text-align:right;font-weight:600; }
.po-qty,.po-price { width:100%;height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;font-size:14px;outline:none; }
.po-qty { text-align:center;max-width:90px; }
.po-price { text-align:right; }
.po-qty:focus,.po-price:focus { border-color:var(--app-primary); }
.po-x { width:28px;height:28px;border:none;background:#fef2f2;color:#dc2626;border-radius:6px;cursor:pointer;font-size:16px;line-height:1; }
.po-x:hover { background:#fee2e2; }
.po-empty { padding:60px 20px;text-align:center;color:#94a3b8;font-size:14px; }
.po-right-top { display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:14px; }
.po-right-top > span { font-weight:600;color:#1e293b;font-size:14px; }
.po-date { height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;font-size:13px;color:#475569; }
.po-field { margin-bottom:14px; }
.po-supplier { width:100%;height:40px;border:1px solid #cbd5e1;border-radius:8px;padding:0 10px;font-size:14px;outline:none;background:#fff; }
.po-supplier:focus { border-color:var(--app-primary); }
.po-row { display:flex;align-items:center;justify-content:space-between;padding:9px 0;font-size:14px;color:#475569;border-bottom:1px dashed #eef2f7; }
.po-row b { color:#fff;background:var(--app-primary);border-radius:10px;padding:0 7px;font-size:12px;margin-left:4px; }
.po-muted { color:#94a3b8; }
.po-total { font-weight:700;color:#1e293b;font-size:15px;border-bottom:none; }
.po-total span:last-child { color:var(--app-primary);font-size:18px; }
.po-note { width:100%;min-height:64px;border:1px solid #cbd5e1;border-radius:8px;padding:8px 10px;font-size:14px;margin:12px 0;outline:none;resize:vertical;font-family:inherit; }
.po-note:focus { border-color:var(--app-primary); }
.po-actions { display:flex;gap:10px; }
.po-btn-done { flex:1;height:46px;border-radius:8px;font-weight:600;font-size:15px;cursor:pointer;background:var(--app-primary);color:#fff;border:none; }
.po-btn-done:hover { background:var(--app-primary-dark,#005ec7); }
@media (max-width:1024px){ .po{flex-direction:column;} .po-right{width:100%;} }
</style>

@if ($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;margin-bottom:14px;">
        <strong>Có lỗi xảy ra:</strong>
        <ul style="margin:6px 0 0 18px;">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form id="poForm" action="{{ route('admin.purchase-orders.update', $purchaseOrder) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" id="poStatus" value="{{ $purchaseOrder->status }}">

    <div class="po">
        <div class="po-left">
            <div class="po-left-head">
                <a href="{{ route('admin.purchase-orders.index') }}" class="po-back">←</a>
                <h3>Nhập hàng</h3>
                <div class="po-search">
                    <input type="text" id="poProductSearch" autocomplete="off" placeholder="Tìm hàng hóa theo mã hoặc tên (F3)">
                    <div id="poProductDropdown" class="po-dropdown"></div>
                </div>
            </div>

            <div class="po-table-card">
                <table class="po-table">
                    <thead>
                        <tr>
                            <th class="po-c" style="width:50px;">STT</th>
                            <th style="width:120px;">Mã hàng</th>
                            <th>Tên hàng</th>
                            <th class="po-c" style="width:70px;">ĐVT</th>
                            <th class="po-c" style="width:100px;">Số lượng</th>
                            <th style="width:140px;">Đơn giá</th>
                            <th class="po-r" style="width:140px;">Thành tiền</th>
                            <th style="width:50px;"></th>
                        </tr>
                    </thead>
                    <tbody id="poItems"></tbody>
                </table>
                <div id="poEmpty" class="po-empty">Tìm và thêm hàng hóa vào phiếu nhập…</div>
            </div>
        </div>

        <div class="po-right">
            <div class="po-right-top">
                <span>{{ $purchaseOrder->user->name ?? 'Admin' }}</span>
                <input type="date" name="purchase_date" class="po-date" value="{{ $purchaseOrder->purchase_date ? \Carbon\Carbon::parse($purchaseOrder->purchase_date)->toDateString() : now()->toDateString() }}">
            </div>

           <div class="po-field">
                <select name="supplier_id" class="po-supplier">
                    <option value="">Tìm nhà cung cấp</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ $purchaseOrder->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="po-field">
                <select name="received_by" class="po-supplier">
                    <option value="">-- Người nhập --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ $purchaseOrder->received_by == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="po-row"><span>Mã phiếu nhập</span><span class="po-muted">{{ $purchaseOrder->code }}</span></div>
            <div class="po-row"><span>Trạng thái</span><span>@if ($purchaseOrder->status === 'completed') Đã nhập hàng @elseif ($purchaseOrder->status === 'cancelled') Đã hủy @else Phiếu tạm @endif</span></div>
            <div class="po-row"><span>Tổng tiền hàng <b id="poCount">0</b></span><span id="poSubtotal">0</span></div>
            <div class="po-row po-total"><span>Cần trả nhà cung cấp</span><span id="poPayable">0</span></div>

            <textarea name="note" class="po-note" placeholder="Ghi chú">{{ $purchaseOrder->note }}</textarea>

            <div class="po-actions">
                <button type="button" class="po-btn-done" onclick="submitPO()">Lưu</button>
            </div>
        </div>
    </div>
</form>

<script>
    const PRODUCTS = @json($poProducts);
    let cart = @json($poItems);

    const itemsEl = document.getElementById('poItems');
    const emptyEl = document.getElementById('poEmpty');
    const searchEl = document.getElementById('poProductSearch');
    const dropdownEl = document.getElementById('poProductDropdown');

    function fmt(n) { return Number(n || 0).toLocaleString('vi-VN'); }
    function escapeHtml(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

    function renderDropdown(q) {
        q = (q || '').trim().toLowerCase();
        if (!q) { dropdownEl.style.display = 'none'; dropdownEl.innerHTML = ''; return; }
        const matches = PRODUCTS.filter(p => (p.code || '').toLowerCase().includes(q) || (p.name || '').toLowerCase().includes(q)).slice(0, 8);
        if (matches.length === 0) {
            dropdownEl.innerHTML = '<div class="po-dd-empty">Không tìm thấy hàng hóa</div>';
        } else {
            dropdownEl.innerHTML = matches.map(p =>
                '<div class="po-dd-item" onmousedown="addProduct(' + p.id + ')">' +
                '<div class="po-dd-main"><span class="po-dd-code">' + escapeHtml(p.code) + '</span> ' + escapeHtml(p.name) + '</div>' +
                '<div class="po-dd-sub">Tồn: ' + fmt(p.stock) + ' • Giá nhập: ' + fmt(p.import_price) + '</div>' +
                '</div>'
            ).join('');
        }
        dropdownEl.style.display = 'block';
    }

    function addProduct(id) {
        const p = PRODUCTS.find(x => x.id === id);
        if (!p) return;
        const existing = cart.find(c => c.id === id);
        if (existing) { existing.qty = (Number(existing.qty) || 0) + 1; }
        else { cart.push({ id: p.id, code: p.code, name: p.name, unit: p.unit, qty: 1, price: p.import_price }); }
        searchEl.value = '';
        dropdownEl.style.display = 'none';
        render();
        searchEl.focus();
    }

    function removeItem(i) { cart.splice(i, 1); render(); }
    function updateQty(i, v) { cart[i].qty = v; updateLine(i); }
    function updatePrice(i, v) { cart[i].price = v; updateLine(i); }

    function updateLine(i) {
        const rows = itemsEl.querySelectorAll('tr');
        if (rows[i]) rows[i].querySelector('.po-line-total').innerText = fmt((Number(cart[i].qty) || 0) * (Number(cart[i].price) || 0));
        recalc();
    }

    function recalc() {
        let subtotal = 0;
        cart.forEach(c => subtotal += (Number(c.qty) || 0) * (Number(c.price) || 0));
        document.getElementById('poCount').innerText = cart.length;
        document.getElementById('poSubtotal').innerText = fmt(subtotal);
        document.getElementById('poPayable').innerText = fmt(subtotal);
    }

    function render() {
        if (cart.length === 0) {
            itemsEl.innerHTML = '';
            emptyEl.style.display = 'block';
        } else {
            emptyEl.style.display = 'none';
            itemsEl.innerHTML = cart.map((c, i) =>
                '<tr>' +
                '<td class="po-c">' + (i + 1) + '</td>' +
                '<td>' + escapeHtml(c.code) + '<input type="hidden" name="product_id[]" value="' + c.id + '"></td>' +
                '<td>' + escapeHtml(c.name) + '</td>' +
                '<td class="po-c">' + escapeHtml(c.unit) + '</td>' +
                '<td><input type="number" min="1" class="po-qty" name="quantity[]" value="' + c.qty + '" oninput="updateQty(' + i + ', this.value)"></td>' +
                '<td><input type="number" min="0" class="po-price" name="import_price[]" value="' + c.price + '" oninput="updatePrice(' + i + ', this.value)"></td>' +
                '<td class="po-r po-line-total">' + fmt((Number(c.qty) || 0) * (Number(c.price) || 0)) + '</td>' +
                '<td class="po-c"><button type="button" class="po-x" onclick="removeItem(' + i + ')">×</button></td>' +
                '</tr>'
            ).join('');
        }
        recalc();
    }

    function submitPO() {
        if (cart.length === 0) { alert('Phiếu nhập phải có ít nhất 1 hàng hóa.'); return; }
        itemsEl.querySelectorAll('tr').forEach(tr => {
            const q = tr.querySelector('input[name="quantity[]"]');
            const pr = tr.querySelector('input[name="import_price[]"]');
            if (q) { let n = parseInt(q.value); if (isNaN(n) || n < 1) q.value = 1; }
            if (pr) { let n = Number(pr.value); if (isNaN(n) || n < 0) pr.value = 0; }
        });
        document.getElementById('poForm').submit();
    }

    searchEl.addEventListener('input', e => renderDropdown(e.target.value));
    searchEl.addEventListener('focus', e => renderDropdown(e.target.value));
    searchEl.addEventListener('blur', () => setTimeout(() => { dropdownEl.style.display = 'none'; }, 150));

    render();
</script>
@endsection
