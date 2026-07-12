@extends('layouts.admin')

@section('title', 'Cập nhật bảng tính lương')

@section('content')
<div class="pe-page">
    <div class="pe-head">
        <button data-ia-on-click="dyn_payroll_index" data-ia-url="{{ route('admin.payroll-sheets.index') }}">‹</button>
        <h1>Cập nhật bảng tính lương</h1>
        <div class="pe-search">
            <span>⌕</span>
            <input id="peSearch" placeholder="Tìm nhân viên theo mã hoặc tên" data-ia-on-input="h_19874ac05672">
            <span>⌄</span>
        </div>
        <div class="pe-spacer"></div>
        <button class="pe-btn" data-ia-on-click="h_50ed946291aa">▣ Lưu tạm</button>
        <button class="pe-btn" data-ia-on-click="h_cfadc5e43ab9">▣ Thanh toán</button>
        <button class="pe-btn primary" data-ia-on-click="h_5cc47ada6007">✓ Chốt lương</button>
        <button class="pe-icon">☰</button>
    </div>

    <div class="pe-table-wrap">
        <table class="pe-table" id="peTable">
            <thead>
                <tr>
                    <th class="ia_s_52b3a503a6d9"></th>
                    <th class="ia_s_bd09c419b5c2">STT</th>
                    <th class="ia_s_4854a4d713fb">Tên nhân viên</th>
                    <th>Lương chính</th>
                    <th>Làm thêm</th>
                    <th>Hoa hồng</th>
                    <th>Phụ cấp</th>
                    <th>Thưởng</th>
                    <th>Tổng thu nhập</th>
                    <th>Giảm trừ</th>
                    <th>Lương thực nhận ⓘ</th>
                </tr>
            </thead>
            <tbody>
                <tr class="pe-total">
                    <td></td><td></td><td></td>
                    <td id="sumMain">0</td>
                    <td id="sumOvertime">0</td>
                    <td id="sumCommission">0</td>
                    <td id="sumAllowance">0</td>
                    <td id="sumBonus">0</td>
                    <td id="sumIncome">0</td>
                    <td id="sumDeduction">0</td>
                    <td id="sumNet">0</td>
                </tr>

                @foreach($sheet->items as $index => $item)
                <tr class="pe-item" data-name="{{ strtolower(($item->employee->name ?? '') . ' ' . ($item->employee->code ?? '')) }}" data-id="{{ $item->id }}">
                    <td><button class="pe-trash">♲</button></td>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="pe-emp-name">{{ $item->employee->name ?? '—' }}</div>
                        <div class="pe-emp-code">{{ $item->employee->code ?? '' }}</div>
                    </td>
                    <td><input class="money main_salary" value="{{ (float)$item->main_salary }}" data-ia-on-input="h_80321719821a"></td>
                    <td><input class="money overtime" value="{{ (float)$item->overtime }}" data-ia-on-input="h_80321719821a"></td>
                    <td><input class="money commission" value="{{ (float)$item->commission }}" data-ia-on-input="h_80321719821a"></td>
                    <td><input class="money allowance" value="{{ (float)$item->allowance }}" data-ia-on-input="h_80321719821a"></td>
                    <td><input class="money bonus" value="{{ (float)$item->bonus }}" data-ia-on-input="h_80321719821a"></td>
                    <td class="total_income">0</td>
                    <td><input class="money deduction" value="{{ (float)$item->deduction }}" data-ia-on-input="h_80321719821a"></td>
                    <td class="net_salary">0</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/payroll-sheets/edit.blade-style-1-163a7b2e.css') }}?v=1">

<script
    src="{{ asset('assets/admin/payroll-sheets/edit/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.payroll-sheets.update', $sheet),'e2'=>route('admin.payroll-sheets.lock', $sheet),'e3'=>route('admin.payroll-sheets.index'),'e4'=>route('admin.payroll-sheets.pay', $sheet)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
