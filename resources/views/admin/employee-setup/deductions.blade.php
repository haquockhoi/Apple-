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
                <h2 class="dl-title">Danh mục giảm trừ</h2>
                <button type="button" class="dl-add-btn" data-ia-on-click="h_027587eff315">+ Thêm giảm trừ</button>
            </div>
            <table class="dl-table">
                <thead><tr><th class="ia_s_2b12d8628e6d">STT</th><th>Tên giảm trừ</th><th>Loại giảm trừ</th><th>Mức giảm trừ</th><th class="ia_s_af1d16440246">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($deductions as $i => $d)
                        <tr data-id="{{ $d->id }}" data-name="{{ $d->name }}" data-type="{{ $d->type }}" data-cond="{{ $d->condition }}" data-block="{{ $d->block_minutes }}" data-amount="{{ (int) $d->amount }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $d->name }}</td>
                            <td>@switch($d->type)@case('early')Về sớm @break @case('fixed')Cố định @break @default Đi muộn @endswitch</td>
                            <td>{{ number_format($d->amount, 0, '', '.') }} đ</td>
                            <td class="dl-actions">
                                <button type="button" class="dl-icon" data-ia-on-click="h_a7471a1e1e4f" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" data-ia-on-click="dyn_dd_delete" data-ia-id="{{ $d->id }}" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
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

<div id="ddModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_e936b225c605"></div>
    <div class="emp-modal-dialog ia_s_e29ea8d36df2">
        <div class="emp-modal-head"><h3 id="ddTitle">Thêm loại giảm trừ</h3><button type="button" class="emp-modal-x" data-ia-on-click="h_e936b225c605">&times;</button></div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên loại giảm trừ</label><input type="text" id="ddName" placeholder="Nhập tên loại giảm trừ"></div>
            <div class="emp-field">
                <label>Loại giảm trừ</label>
                <div class="dl-radios-h">
                    <label class="dl-radio"><input type="radio" name="ddType" value="late" checked> Đi muộn</label>
                    <label class="dl-radio"><input type="radio" name="ddType" value="early"> Về sớm</label>
                    <label class="dl-radio"><input type="radio" name="ddType" value="fixed"> Cố định</label>
                </div>
            </div>
            <div class="emp-field">
                <label>Điều kiện</label>
                <label class="dl-radio"><input type="radio" name="ddCond" value="count" checked> Theo số lần</label>
                <label class="dl-radio"><input type="radio" name="ddCond" value="block"> Theo block <input type="text" id="ddBlock" class="dl-block-input" inputmode="numeric" value="1"> phút</label>
                <label class="dl-radio"><input type="radio" name="ddCond" value="salary_coef"> Theo hệ số lương</label>
            </div>
            <div class="emp-field"><label>Khoản giảm trừ</label><input type="text" id="ddAmount" inputmode="numeric" value="0" data-ia-on-input="h_98286c74858d"></div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" data-ia-on-click="h_e936b225c605">Bỏ qua</button><button type="button" class="emp-btn-save" id="ddSaveBtn" data-ia-on-click="h_a32f28f77d38">Lưu</button></div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/employee-setup/deductions/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.deduction-list.store'),'e2'=>url('admin/employee-setup/giam-tru')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection