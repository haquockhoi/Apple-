@extends('layouts.admin')

@section('content')
@php
    $prProducts = $products->map(function ($p) {
        return [
            'id' => $p->id,
            'code' => $p->code,
            'name' => $p->name,
            'unit' => $p->unit,
            'price' => (float) $p->import_price,
        ];
    });
@endphp
<style>
.pr-wrap{display:flex;gap:16px;align-items:flex-start}
.pr-left{flex:1;background:#fff;border-radius:10px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
.pr-right{width:340px;background:#fff;border-radius:10px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,.08)}
.pr-head{display:flex;align-items:center;gap:10px;margin-bottom:14px}
.pr-back{font-size:20px;color:#555;text-decoration:none}
.pr-title{font-size:18px;font-weight:600;color:#333}
.pr-search-box{position:relative;margin-bottom:14px}
.pr-search{width:100%;padding:9px 12px;border:1px solid #ddd;border-radius:6px;font-size:14px}
.pr-results{position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #ddd;border-radius:6px;margin-top:2px;max-height:280px;overflow:auto;z-index:30;display:none;box-shadow:0 4px 12px rgba(0,0,0,.1)}
.pr-result{padding:8px 12px;cursor:pointer;display:flex;justify-content:space-between;font-size:13px;border-bottom:1px solid #f1f1f1}
.pr-result:hover{background:#f5f7ff}
.pr-result-empty{padding:10px 12px;color:#999;font-size:13px}
.pr-table{width:100%;border-collapse:collapse;font-size:13px}
.pr-table th{text-align:left;padding:8px;border-bottom:2px solid #eee;color:#666;font-weight:600;background:#fafafa}
.pr-table td{padding:8px;border-bottom:1px solid #f1f1f1;vertical-align:middle}
.pr-name{font-weight:500;color:#333}
.pr-qty,.pr-price{width:90px;padding:5px 7px;border:1px solid #ddd;border-radius:5px;font-size:13px;text-align:right}
.pr-del{cursor:pointer;color:#c00;font-weight:bold;font-size:16px}
.pr-empty{text-align:center;color:#999;padding:24px}
.pr-field{margin-bottom:12px}
.pr-label{display:block;font-size:12px;color:#777;margin-bottom:4px}
.pr-select,.pr-input{width:100%;padding:8px 10px;border:1px solid #ddd;border-radius:6px;font-size:14px}
.pr-meta{font-size:13px;color:#555;margin-bottom:6px;display:flex;justify-content:space-between}
.pr-total-row{display:flex;justify-content:space-between;padding:8px 0;font-size:14px;border-top:1px solid #eee}
.pr-total-row.big{font-weight:700;font-size:16px;color:var(--app-primary)}
.pr-actions{display:flex;gap:10px;margin-top:16px}
.pr-btn{flex:1;padding:11px;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer}
.pr-btn-draft{background:#eef0f4;color:#444}
.pr-btn-done{background:var(--app-primary);color:#fff}
</style>

<form method="POST" action="{{ route('admin.purchase-returns.store') }}" id="prForm">
    @csrf
    <input type="hidden" name="status" id="prStatus" value="completed">
    <input type="hidden" name="purchase_order_id" value="{{ $sourcePoId ?? '' }}">
    <div class="pr-wrap">
        <div class="pr-left">
            <div class="pr-head">
                <a href="{{ route('admin.purchase-returns.index') }}" class="pr-back">&larr;</a>
                <span class="pr-title">Trả hàng nhập</span>
            </div>
            <div class="pr-search-box">
                <input type="text" id="prProductSearch" class="pr-search" placeholder="Tìm hàng để trả theo mã hoặc tên...">
                <div id="prSearchResults" class="pr-results"></div>
            </div>
            <table class="pr-table">
                <thead>
                    <tr>
                        <th style="width:36px">STT</th>
                        <th>Mã hàng</th>
                        <th>Tên hàng</th>
                        <th>ĐVT</th>
                        <th style="width:96px">Số lượng</th>
                        <th style="width:110px">Giá trả lại</th>
                        <th style="width:110px">Thành tiền</th>
                        <th style="width:30px"></th>
                    </tr>
                </thead>
                <tbody id="prItems"></tbody>
            </table>
        </div>
        <div class="pr-right">
            <div class="pr-meta"><span>{{ auth()->user()->name ?? 'Nhân viên' }}</span><span>{{ now()->format('d/m/Y H:i') }}</span></div>
            <div class="pr-field">
                <label class="pr-label">Nhà cung cấp</label>
                <select name="supplier_id" class="pr-select">
                    <option value="">-- Chọn nhà cung cấp --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" {{ (string)($sourceSupplier ?? '') === (string)$s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="pr-field">
                <label class="pr-label">Mã trả hàng</label>
                <input type="text" class="pr-input" value="Tự động" readonly style="background:#f7f7f7;color:#999">
            </div>
            <div class="pr-total-row"><span>Tổng tiền hàng</span><span id="prTotalGoods">0</span></div>
            <div class="pr-total-row big"><span>NCC cần trả</span><span id="prTotalPay">0</span></div>
            <div class="pr-field" style="margin-top:12px">
                <label class="pr-label">Ghi chú</label>
                <textarea name="note" class="pr-input" rows="2" placeholder="Ghi chú..."></textarea>
            </div>
            <div class="pr-actions">
                <button type="button" class="pr-btn pr-btn-draft" onclick="submitPR('draft')">Lưu tạm</button>
                <button type="button" class="pr-btn pr-btn-done" onclick="submitPR('completed')">Hoàn thành</button>
            </div>
        </div>
    </div>
</form>

<script>
const PRODUCTS = @json($prProducts);
let cart = @json($sourceItems ?? []);
cart = (cart || []).map(function(c){
    return { id: c.id, code: c.code || '', name: c.name || '', unit: c.unit || '', qty: parseInt(c.qty) || 1, price: parseFloat(c.price) || 0 };
});

function fmt(n){ return (Math.round(n) || 0).toLocaleString('vi-VN'); }

function renderCart(){
    const tb = document.getElementById('prItems');
    if(!cart.length){
        tb.innerHTML = '<tr><td colspan="8" class="pr-empty">Chưa có hàng trả. Tìm và thêm sản phẩm ở ô trên.</td></tr>';
        updateTotals();
        return;
    }
    tb.innerHTML = cart.map(function(it, idx){
        return '<tr>'
            + '<td>' + (idx+1) + '</td>'
            + '<td>' + it.code + '<input type="hidden" name="product_id[]" value="' + it.id + '"></td>'
            + '<td class="pr-name">' + it.name + '</td>'
            + '<td>' + it.unit + '</td>'
            + '<td><input type="number" min="1" class="pr-qty" value="' + it.qty + '" onchange="changeQty(' + idx + ', this.value)"><input type="hidden" name="quantity[]" value="' + it.qty + '"></td>'
            + '<td><input type="number" min="0" class="pr-price" value="' + it.price + '" onchange="changePrice(' + idx + ', this.value)"><input type="hidden" name="return_price[]" value="' + it.price + '"></td>'
            + '<td class="pr-line-total">' + fmt(it.qty * it.price) + '</td>'
            + '<td><span class="pr-del" onclick="removeItem(' + idx + ')">&times;</span></td>'
            + '</tr>';
    }).join('');
    updateTotals();
}

function changeQty(i, v){ cart[i].qty = Math.max(1, parseInt(v) || 1); renderCart(); }
function changePrice(i, v){ cart[i].price = Math.max(0, parseFloat(v) || 0); renderCart(); }
function removeItem(i){ cart.splice(i, 1); renderCart(); }

function addProduct(p){
    const ex = cart.find(function(c){ return c.id === p.id; });
    if(ex){ ex.qty++; }
    else { cart.push({ id: p.id, code: p.code, name: p.name, unit: p.unit, qty: 1, price: p.price }); }
    document.getElementById('prProductSearch').value = '';
    document.getElementById('prSearchResults').style.display = 'none';
    renderCart();
}

function updateTotals(){
    const total = cart.reduce(function(s, it){ return s + it.qty * it.price; }, 0);
    document.getElementById('prTotalGoods').textContent = fmt(total);
    document.getElementById('prTotalPay').textContent = fmt(total);
}

let lastMatches = [];
const prSearch = document.getElementById('prProductSearch');
const prResults = document.getElementById('prSearchResults');
prSearch.addEventListener('input', function(){
    const kw = this.value.trim().toLowerCase();
    if(!kw){ prResults.style.display = 'none'; return; }
    lastMatches = PRODUCTS.filter(function(p){
        return (p.name || '').toLowerCase().includes(kw) || (p.code || '').toLowerCase().includes(kw);
    }).slice(0, 8);
    if(!lastMatches.length){
        prResults.innerHTML = '<div class="pr-result-empty">Không tìm thấy sản phẩm</div>';
        prResults.style.display = 'block';
        return;
    }
    prResults.innerHTML = lastMatches.map(function(p, i){
        return '<div class="pr-result" onclick="addProductByIdx(' + i + ')"><span>' + p.name + '</span><span style="color:#999">' + p.code + '</span></div>';
    }).join('');
    prResults.style.display = 'block';
});
function addProductByIdx(i){ addProduct(lastMatches[i]); }

document.addEventListener('click', function(e){
    if(!e.target.closest('.pr-search-box')){ prResults.style.display = 'none'; }
});

function submitPR(status){
    if(!cart.length){ alert('Vui lòng thêm ít nhất 1 sản phẩm để trả.'); return; }
    document.getElementById('prStatus').value = status;
    document.getElementById('prForm').submit();
}

renderCart();
</script>
@endsection
