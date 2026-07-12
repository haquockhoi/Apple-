@extends('layouts.admin')
@section('title', 'Thiết lập nhân viên')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>
    <div class="emp-setup-layout">
        @include('admin.employee-setup._shell', ['active' => 'salary'])

        <section class="emp-setup-main">
            <div class="dl-head">
                <a href="{{ route('admin.employee-setup.salary-config') }}" class="dl-back" title="Quay lại">‹</a>
                <h2 class="dl-title">Danh mục phụ cấp</h2>
                <button type="button" class="dl-add-btn" data-ia-on-click="h_4360268c7a90">+ Thêm phụ cấp</button>
            </div>
            <table class="dl-table">
                <thead><tr><th class="ia_s_2b12d8628e6d">STT</th><th>Tên phụ cấp</th><th>Loại phụ cấp</th><th>Phụ cấp thụ hưởng</th><th class="ia_s_af1d16440246">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($allowances as $i => $a)
                        <tr data-id="{{ $a->id }}" data-name="{{ $a->name }}" data-type="{{ $a->type }}" data-amount="{{ (int) $a->amount }}" data-atype="{{ $a->amount_type }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $a->name }}</td>
                            <td>@switch($a->type)@case('fixed_daily')Cố định theo ngày @break @case('monthly_standard_day')Hàng tháng theo ngày công chuẩn @break @default Hàng tháng cố định @endswitch</td>
                            <td>{{ number_format($a->amount, 0, '', '.') }} {{ $a->amount_type === 'percent' ? '% lương chính' : 'đ' }}</td>
                            <td class="dl-actions">
                                <button type="button" class="dl-icon" data-ia-on-click="h_e4985c965198" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" data-ia-on-click="dyn_al_delete" data-ia-id="{{ $a->id }}" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="dl-empty">Không có kết quả phù hợp</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</div>

<div id="alModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_7e8ed4f61c44"></div>
    <div class="emp-modal-dialog ia_s_e29ea8d36df2">
        <div class="emp-modal-head"><h3 id="alTitle">Thêm mới loại phụ cấp</h3><button type="button" class="emp-modal-x" data-ia-on-click="h_7e8ed4f61c44">&times;</button></div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên phụ cấp</label><input type="text" id="alName" placeholder="Nhập tên phụ cấp"></div>
            <div class="emp-field">
                <label>Loại phụ cấp</label>
                <label class="dl-radio"><input type="radio" name="alType" value="fixed_daily"> Phụ cấp cố định theo ngày</label>
                <label class="dl-radio"><input type="radio" name="alType" value="fixed_monthly" checked> Phụ cấp hàng tháng cố định</label>
                <label class="dl-radio"><input type="radio" name="alType" value="monthly_standard_day"> Phụ cấp hàng tháng tính trên số ngày công chuẩn</label>
            </div>
            <div class="dl-grid2">
                <div class="emp-field"><label>Phụ cấp thụ hưởng</label><input type="text" id="alAmount" inputmode="numeric" value="0" data-ia-on-input="h_4a3741ea1d30"></div>
                <div class="emp-field">
                    <label>Hình thức thụ hưởng</label>
                    <div class="dl-radios-h">
                        <label class="dl-radio"><input type="radio" name="alAType" value="vnd" checked> VND</label>
                        <label class="dl-radio"><input type="radio" name="alAType" value="percent"> % Lương chính</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" data-ia-on-click="h_7e8ed4f61c44">Bỏ qua</button><button type="button" class="emp-btn-save" id="alSaveBtn" data-ia-on-click="h_725f5b483c99">Lưu</button></div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/employee-setup/allowances/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.allowance-list.store'),'e2'=>url('admin/employee-setup/phu-cap')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection