@extends('layouts.admin')

@section('title', 'Tạo phiếu nhập | Apple Admin')
@section('page-title', 'Nhập hàng')

@section('content')
@php
    $poProducts = $products->map(function ($p) {
        return [
            'id' => $p->id,
            'code' => $p->code,
            'name' => $p->name,
            'unit' => $p->unit,
            'import_price' => (float) $p->import_price,
            'stock' => (int) $p->stock_quantity,
        ];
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
.po-imp-title { font-size:20px;font-weight:700;color:#1e293b;margin-bottom:8px; }
.po-imp-sub { font-size:13px;color:#64748b;margin-bottom:18px; }
.po-imp-sub a { color:var(--app-primary);text-decoration:none; }
.po-imp-btn { display:inline-flex;align-items:center;gap:8px;background:var(--app-primary);color:#fff;border:none;border-radius:8px;padding:13px 26px;font-size:15px;font-weight:600;cursor:pointer; }
.po-imp-btn:hover { background:var(--app-primary-dark,#005ec7); }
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
.po-btn-draft,.po-btn-done { flex:1;height:46px;border-radius:8px;font-weight:600;font-size:15px;cursor:pointer; }
.po-btn-draft { background:#fff;border:1px solid var(--app-primary);color:var(--app-primary); }
.po-btn-draft:hover { background:var(--app-primary-soft,#eff6ff); }
.po-btn-done { background:var(--app-primary);color:#fff;border:none; }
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

<form id="poForm" action="{{ route('admin.purchase-orders.store') }}" method="POST">
    @csrf
    <input type="hidden" name="status" id="poStatus" value="completed">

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
                <div id="poEmpty" class="po-empty">
                    <div class="po-imp-title">Thêm sản phẩm từ file excel</div>
                    <div class="po-imp-sub">(Tải về file mẫu: <a href="#" onclick="downloadPoTemplate(event)">Excel file</a>)</div>
                    <button type="button" class="po-imp-btn" onclick="document.getElementById('poExcelFile').click()">📋 Chọn file dữ liệu</button>
                    <input type="file" id="poExcelFile" accept=".csv,.xlsx,.xls" style="display:none" onchange="handlePoExcel(this)">
                </div>
            </div>
        </div>

        <div class="po-right">
            <div class="po-right-top">
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                <input type="date" name="purchase_date" class="po-date" value="{{ now()->toDateString() }}">
            </div>

            <div class="po-field">
                <select name="supplier_id" class="po-supplier">
                    <option value="">Tìm nhà cung cấp</option>
                    @foreach ($suppliers as $supplier)
                      <option value="{{ $supplier->id }}" {{ ($cloneSupplier ?? null) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="po-field">
                <select name="received_by" class="po-supplier">
                    <option value="">-- Người nhập --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ auth()->id() == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="po-row"><span>Mã phiếu nhập</span><span class="po-muted">Mã phiếu tự động</span></div>
            <div class="po-row"><span>Trạng thái</span><span>Phiếu tạm</span></div>
            <div class="po-row"><span>Tổng tiền hàng <b id="poCount">0</b></span><span id="poSubtotal">0</span></div>
            <div class="po-row po-total"><span>Cần trả nhà cung cấp</span><span id="poPayable">0</span></div>

            <textarea name="note" class="po-note" placeholder="Ghi chú">{{ $cloneNote ?? '' }}</textarea>

            <div class="po-actions">
                <button type="button" class="po-btn-draft" onclick="submitPO('draft')">Lưu tạm</button>
                <button type="button" class="po-btn-done" onclick="submitPO('completed')">Hoàn thành</button>
            </div>
        </div>
    </div>
</form>

<script>
    const PRODUCTS = @json($poProducts);
let cart = @json($cloneItems ?? []);
    const itemsEl = document.getElementById('poItems');
    const emptyEl = document.getElementById('poEmpty');
    const searchEl = document.getElementById('poProductSearch');
    const dropdownEl = document.getElementById('poProductDropdown');

  function fmt(n) { return Number(n || 0).toLocaleString('vi-VN'); }

    function downloadPoTemplate(e) {
        e.preventDefault();
        const csv = '\ufeffMa hang,So luong,Don gia\n';
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        a.download = 'mau-nhap-hang.csv';
        a.click();
    }

    function poApplyRows(rows) {
        let added = 0; const notFound = [];
        rows.forEach(function (r) {
            const code = String(r[0] == null ? '' : r[0]).trim();
            if (!code) return;
            const qty = parseInt(r[1]) || 1;
            const priceRaw = r[2];
            const p = PRODUCTS.find(function (x) { return String(x.code).trim().toLowerCase() === code.toLowerCase(); });
            if (!p) { notFound.push(code); return; }
            const price = (priceRaw === '' || priceRaw == null || isNaN(Number(priceRaw))) ? p.import_price : Number(priceRaw);
            const existing = cart.find(function (c) { return c.id === p.id; });
            if (existing) { existing.qty = (Number(existing.qty) || 0) + qty; existing.price = price; }
            else { cart.push({ id: p.id, code: p.code, name: p.name, unit: p.unit, qty: qty, price: price }); }
            added++;
        });
        render();
        let msg = 'Đã thêm ' + added + ' dòng vào phiếu.';
        if (notFound.length) { msg += '\nKhông tìm thấy mã hàng: ' + notFound.join(', '); }
        alert(msg);
    }

    function poParseCsv(text) {
        const lines = text.split(/\r?\n/).filter(function (l) { return l.trim() !== ''; });
        const rows = [];
        lines.forEach(function (line, idx) {
            const cols = line.split(/[;,\t]/).map(function (c) { return c.replace(/^"|"$/g, '').trim(); });
            if (idx === 0 && /ma|m\u00e3|code/i.test(cols[0])) return;
            rows.push([cols[0], cols[1], cols[2]]);
        });
        return rows;
    }

    function loadSheetJs(cb) {
        if (window.XLSX) { cb(); return; }
        const s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js';
        s.onload = cb;
        s.onerror = function () { alert('Không tải được thư viện đọc Excel. Hãy dùng file .csv nhé.'); };
        document.head.appendChild(s);
    }

    function handlePoExcel(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const name = file.name.toLowerCase();
        if (name.endsWith('.csv')) {
            const reader = new FileReader();
            reader.onload = function (e) { poApplyRows(poParseCsv(e.target.result)); input.value = ''; };
            reader.readAsText(file, 'UTF-8');
        } else {
            loadSheetJs(function () {
                const reader = new FileReader();
                reader.onload = function (e) {
                    try {
                        const wb = XLSX.read(new Uint8Array(e.target.result), { type: 'array' });
                        const arr = XLSX.utils.sheet_to_json(wb.Sheets[wb.SheetNames[0]], { header: 1 });
                        const rows = [];
                        arr.forEach(function (cols, idx) {
                            if (!cols || cols.length === 0) return;
                            if (idx === 0 && /ma|m\u00e3|code/i.test(String(cols[0] || ''))) return;
                            rows.push([cols[0], cols[1], cols[2]]);
                        });
                        poApplyRows(rows);
                    } catch (err) { alert('Không đọc được file Excel. Thử lưu lại dạng .csv nhé.'); }
                    input.value = '';
                };
                reader.readAsArrayBuffer(file);
            });
        }
    }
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

    function submitPO(status) {
        if (cart.length === 0) { alert('Vui lòng thêm ít nhất 1 hàng hóa vào phiếu nhập.'); return; }
        itemsEl.querySelectorAll('tr').forEach(tr => {
            const q = tr.querySelector('input[name="quantity[]"]');
            const pr = tr.querySelector('input[name="import_price[]"]');
            if (q) { let n = parseInt(q.value); if (isNaN(n) || n < 1) q.value = 1; }
            if (pr) { let n = Number(pr.value); if (isNaN(n) || n < 0) pr.value = 0; }
        });
        document.getElementById('poStatus').value = status;
        document.getElementById('poForm').submit();
    }

    searchEl.addEventListener('input', e => renderDropdown(e.target.value));
    searchEl.addEventListener('focus', e => renderDropdown(e.target.value));
    searchEl.addEventListener('blur', () => setTimeout(() => { dropdownEl.style.display = 'none'; }, 150));

    render();
</script>
@endsection
