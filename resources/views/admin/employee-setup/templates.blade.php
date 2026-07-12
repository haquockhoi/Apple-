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
                <h2 class="dl-title">Danh sách mẫu lương</h2>
                <button type="button" class="dl-add-btn" onclick="tplOpen()">+ Thêm mẫu lương</button>
            </div>
            <table class="dl-table">
                <thead><tr><th style="width:60px;">STT</th><th>Tên mẫu lương</th><th>Nhân viên áp dụng</th><th style="width:100px;">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($templates as $i => $t)
                        <tr data-id="{{ $t->id }}" data-name="{{ $t->name }}"
                            data-bonus="{{ $t->has_bonus ? 1 : 0 }}" data-commission="{{ $t->has_commission ? 1 : 0 }}"
                            data-allowance="{{ $t->has_allowance ? 1 : 0 }}" data-deduction="{{ $t->has_deduction ? 1 : 0 }}"
                            data-config="{{ json_encode($t->config ?? []) }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $t->name }}</td>
                            <td>0 nhân viên</td>
                            <td class="dl-actions">
                                <button type="button" class="dl-icon" onclick="tplEdit(this)" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" onclick="tplDelete({{ $t->id }})" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="dl-empty">Không có kết quả phù hợp</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</div>

<div id="tplModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="tplClose()"></div>
    <div class="emp-modal-dialog" style="width:min(880px,calc(100vw - 32px));">
        <div class="emp-modal-head"><h3 id="tplTitle">Thêm mới mẫu áp dụng</h3><button type="button" class="emp-modal-x" onclick="tplClose()">&times;</button></div>
        <div class="emp-modal-body">
            <div class="tpl-row"><label class="tpl-row-label">Mẫu áp dụng</label><input type="text" id="tplName" class="tpl-name" placeholder="VD: Mẫu lương nhân viên hành chính"></div>

            {{-- Thưởng --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Thưởng</div><div class="tpl-card-sub">Thiết lập thưởng theo doanh thu cho nhân viên</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplBonus" onchange="tplToggle('bonus')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secBonus" style="display:none;">
                    <div class="tpl-grid2">
                        <div class="emp-field"><label>Loại thưởng</label><select id="bonusType"><option value="personal_revenue">Theo doanh thu cá nhân</option><option value="store_revenue">Theo doanh thu cửa hàng</option></select></div>
                        <div class="emp-field"><label>Hình thức</label><select id="bonusMethod"><option value="total_revenue">Tính theo mức tổng doanh thu</option><option value="each_level">Tính theo từng mức đạt được</option></select></div>
                    </div>
                    <table class="tpl-tbl"><thead><tr><th>Loại hình</th><th>Doanh thu</th><th>Thưởng</th><th style="width:40px;"></th></tr></thead><tbody id="bonusRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addBonusRow()">+ Thêm thưởng</a>
                </div>
            </div>

            {{-- Hoa hồng --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Hoa hồng</div><div class="tpl-card-sub">Thiết lập mức hoa hồng theo sản phẩm hoặc dịch vụ</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplCommission" onchange="tplToggle('commission')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secCommission" style="display:none;">
                    <table class="tpl-tbl"><thead><tr><th>Loại hình</th><th>Doanh thu</th><th>Hoa hồng thụ hưởng</th><th style="width:40px;"></th></tr></thead><tbody id="commissionRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addCommissionRow()">+ Thêm hoa hồng</a>
                </div>
            </div>

            {{-- Phụ cấp --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Phụ cấp</div><div class="tpl-card-sub">Thiết lập khoản hỗ trợ làm việc như ăn trưa, đi lại, điện thoại, ...</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplAllowance" onchange="tplToggle('allowance')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secAllowance" style="display:none;">
                    <table class="tpl-tbl"><thead><tr><th>Tên phụ cấp</th><th>Loại phụ cấp</th><th>Phụ cấp thụ hưởng</th><th style="width:40px;"></th></tr></thead><tbody id="allowanceRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addAllowanceRow()">+ Thêm phụ cấp</a>
                </div>
            </div>

            {{-- Giảm trừ --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Giảm trừ</div><div class="tpl-card-sub">Thiết lập khoản giảm trừ như đi muộn, về sớm, vi phạm nội quy, ...</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplDeduction" onchange="tplToggle('deduction')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secDeduction" style="display:none;">
                    <table class="tpl-tbl"><thead><tr><th>Tên giảm trừ</th><th>Loại giảm trừ</th><th>Khoản giảm trừ</th><th style="width:40px;"></th></tr></thead><tbody id="deductionRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addDeductionRow()">+ Thêm giảm trừ</a>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" onclick="tplClose()">Bỏ qua</button><button type="button" class="emp-btn-save" id="tplSaveBtn" onclick="tplSave()">Lưu</button></div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/templates.blade-style-1-aec1df09.css') }}?v=1">

<script
    src="{{ asset('assets/admin/employee-setup/templates/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$allowances,'e1'=>$deductions,'e2'=>csrf_token(),'e3'=>route('admin.employee-setup.template-list.store'),'e4'=>url('admin/employee-setup/mau-luong')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection