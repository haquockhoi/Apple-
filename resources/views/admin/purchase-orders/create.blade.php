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
<link rel="stylesheet" href="{{ asset('assets/split-css/admin/purchase-orders/create.blade-style-1-96689fd4.css') }}?v=1">

@if ($errors->any())
    <div class="ia_s_c4970f5dfed7">
        <strong>Có lỗi xảy ra:</strong>
        <ul class="ia_s_d6d6b87b5eb5">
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
                            <th class="po-c ia_s_bd5d2bd0e3d9">STT</th>
                            <th class="ia_s_9fe45cd88ca2">Mã hàng</th>
                            <th>Tên hàng</th>
                            <th class="po-c ia_s_d26d79f4c2f6">ĐVT</th>
                            <th class="po-c ia_s_af1d16440246">Số lượng</th>
                            <th class="ia_s_7a1ab98a4edd">Đơn giá</th>
                            <th class="po-r ia_s_7a1ab98a4edd">Thành tiền</th>
                            <th class="ia_s_bd5d2bd0e3d9"></th>
                        </tr>
                    </thead>
                    <tbody id="poItems"></tbody>
                </table>
                <div id="poEmpty" class="po-empty">
                    <div class="po-imp-title">Thêm sản phẩm từ file excel</div>
                    <div class="po-imp-sub">(Tải về file mẫu: <a href="#" data-ia-on-click="h_7ab840ffbd4a">Excel file</a>)</div>
                    <button type="button" class="po-imp-btn" data-ia-on-click="h_c4e8f5f48532">📋 Chọn file dữ liệu</button>
                    <input class="ia_s_6b99de8b696f" type="file" id="poExcelFile" accept=".csv,.xlsx,.xls" data-ia-on-change="h_f1165865fec6">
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
                <button type="button" class="po-btn-draft" data-ia-on-click="h_589c34ca4b6d">Lưu tạm</button>
                <button type="button" class="po-btn-done" data-ia-on-click="h_22e862514254">Hoàn thành</button>
            </div>
        </div>
    </div>
</form>

<script
    src="{{ asset('assets/admin/purchase-orders/create/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$poProducts,'e1'=>$cloneItems ?? []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
