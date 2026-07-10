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
<link rel="stylesheet" href="{{ asset('assets/split-css/admin/purchase-orders/edit.blade-style-1-cc83524e.css') }}?v=1">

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
