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
                <button type="button" class="dl-add-btn" data-ia-on-click="h_1acc0e30f77d">+ Thêm mẫu lương</button>
            </div>
            <table class="dl-table">
                <thead><tr><th class="ia_s_2b12d8628e6d">STT</th><th>Tên mẫu lương</th><th>Nhân viên áp dụng</th><th class="ia_s_af1d16440246">Thao tác</th></tr></thead>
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
                                <button type="button" class="dl-icon" data-ia-on-click="h_bef0f77a7629" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" data-ia-on-click="dyn_tpl_delete" data-ia-id="{{ $t->id }}" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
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
    <div class="emp-modal-backdrop" data-ia-on-click="h_66de5a7d0c41"></div>
    <div class="emp-modal-dialog ia_s_ce8535f1ce4a">
        <div class="emp-modal-head"><h3 id="tplTitle">Thêm mới mẫu áp dụng</h3><button type="button" class="emp-modal-x" data-ia-on-click="h_66de5a7d0c41">&times;</button></div>
        <div class="emp-modal-body">
            <div class="tpl-row"><label class="tpl-row-label">Mẫu áp dụng</label><input type="text" id="tplName" class="tpl-name" placeholder="VD: Mẫu lương nhân viên hành chính"></div>

            {{-- Thưởng --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Thưởng</div><div class="tpl-card-sub">Thiết lập thưởng theo doanh thu cho nhân viên</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplBonus" data-ia-on-change="h_b7069dd879c1"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body ia_s_c8be1ccba60b" id="secBonus">
                    <div class="tpl-grid2">
                        <div class="emp-field"><label>Loại thưởng</label><select id="bonusType"><option value="personal_revenue">Theo doanh thu cá nhân</option><option value="store_revenue">Theo doanh thu cửa hàng</option></select></div>
                        <div class="emp-field"><label>Hình thức</label><select id="bonusMethod"><option value="total_revenue">Tính theo mức tổng doanh thu</option><option value="each_level">Tính theo từng mức đạt được</option></select></div>
                    </div>
                    <table class="tpl-tbl"><thead><tr><th>Loại hình</th><th>Doanh thu</th><th>Thưởng</th><th class="ia_s_907a32b95cde"></th></tr></thead><tbody id="bonusRows"></tbody></table>
                    <a class="tpl-addrow" data-ia-on-click="h_403cf0c9b409">+ Thêm thưởng</a>
                </div>
            </div>

            {{-- Hoa hồng --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Hoa hồng</div><div class="tpl-card-sub">Thiết lập mức hoa hồng theo sản phẩm hoặc dịch vụ</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplCommission" data-ia-on-change="h_c3b893904afe"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body ia_s_c8be1ccba60b" id="secCommission">
                    <table class="tpl-tbl"><thead><tr><th>Loại hình</th><th>Doanh thu</th><th>Hoa hồng thụ hưởng</th><th class="ia_s_907a32b95cde"></th></tr></thead><tbody id="commissionRows"></tbody></table>
                    <a class="tpl-addrow" data-ia-on-click="h_2158bdbb7bc5">+ Thêm hoa hồng</a>
                </div>
            </div>

            {{-- Phụ cấp --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Phụ cấp</div><div class="tpl-card-sub">Thiết lập khoản hỗ trợ làm việc như ăn trưa, đi lại, điện thoại, ...</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplAllowance" data-ia-on-change="h_e095a11ebe3e"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body ia_s_c8be1ccba60b" id="secAllowance">
                    <table class="tpl-tbl"><thead><tr><th>Tên phụ cấp</th><th>Loại phụ cấp</th><th>Phụ cấp thụ hưởng</th><th class="ia_s_907a32b95cde"></th></tr></thead><tbody id="allowanceRows"></tbody></table>
                    <a class="tpl-addrow" data-ia-on-click="h_db5c0f8fa3a6">+ Thêm phụ cấp</a>
                </div>
            </div>

            {{-- Giảm trừ --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Giảm trừ</div><div class="tpl-card-sub">Thiết lập khoản giảm trừ như đi muộn, về sớm, vi phạm nội quy, ...</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplDeduction" data-ia-on-change="h_14cb8b5c21d4"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body ia_s_c8be1ccba60b" id="secDeduction">
                    <table class="tpl-tbl"><thead><tr><th>Tên giảm trừ</th><th>Loại giảm trừ</th><th>Khoản giảm trừ</th><th class="ia_s_907a32b95cde"></th></tr></thead><tbody id="deductionRows"></tbody></table>
                    <a class="tpl-addrow" data-ia-on-click="h_b8a97a968798">+ Thêm giảm trừ</a>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" data-ia-on-click="h_66de5a7d0c41">Bỏ qua</button><button type="button" class="emp-btn-save" id="tplSaveBtn" data-ia-on-click="h_c90b730a14ab">Lưu</button></div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/templates.blade-style-1-aec1df09.css') }}?v=1">

<script
    src="{{ asset('assets/admin/employee-setup/templates/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$allowances,'e1'=>$deductions,'e2'=>csrf_token(),'e3'=>route('admin.employee-setup.template-list.store'),'e4'=>url('admin/employee-setup/mau-luong')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection