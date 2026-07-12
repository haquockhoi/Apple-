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
<link rel="stylesheet" href="{{ asset('assets/split-css/admin/purchase-returns/create.blade-style-1-513f3961.css') }}?v=1">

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

<script
    src="{{ asset('assets/admin/purchase-returns/create/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$prProducts,'e1'=>$sourceItems ?? []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
