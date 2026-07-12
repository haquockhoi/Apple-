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

<script
    src="{{ asset('assets/admin/purchase-orders/edit/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$poProducts,'e1'=>$poItems], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
