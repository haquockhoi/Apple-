@extends('layouts.admin')

@section('title', 'Thiết lập nhân viên')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head">
        <h1>Thiết lập nhân viên</h1>
    </div>

    <div class="emp-setup-layout">
        {{-- Sidebar trái --}}
        <aside class="emp-setup-sidebar">
            <div class="emp-side-group">Thiết lập</div>

            <a href="{{ route('admin.employee-setup.index') }}" class="emp-side-item active">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
                Khởi tạo
            </a>
           <a href="{{ route('admin.employee-setup.attendance-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                Chấm công
           <a href="{{ route('admin.employee-setup.salary-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M14.5 9a2.5 2.5 0 0 0-2.5-1.5c-1.4 0-2.5.8-2.5 2s1.1 1.8 2.5 2 2.5.8 2.5 2-1.1 2-2.5 2A2.5 2.5 0 0 1 9.5 15M12 6v1.5M12 16.5V18"/></svg></span>
                Tính lương
            </a>
          <a href="{{ route('admin.employee-setup.workdays-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 15h2M14 15h2"/></svg></span>
                Ngày làm &amp; Nghỉ
            </a>

            <div class="emp-side-group">Tiện ích</div>
          <a href="{{ route('admin.employee-setup.zalo-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg></span>
                Zalo mini app
            </a>
          <a href="{{ route('admin.employee-setup.device-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 11v4M9 7.5a6 6 0 0 1 6 0M7 5a9 9 0 0 1 10 0M9 18a6 6 0 0 0 6-3M7 16a4 4 0 0 0 .5 2"/></svg></span>
                Máy chấm công
            </a>
        </aside>

        {{-- Main: Thiết lập nhanh --}}
        <section class="emp-setup-main">
            <h2 class="emp-main-title">Thiết lập nhanh</h2>
            <p class="emp-main-sub">Chỉ vài bước cài đặt để quản lý nhân viên hiệu quả, tối ưu vận hành và tính lương chính xác</p>

            {{-- 1. Thêm nhân viên --}}
            <div class="emp-card">
                <div class="emp-card-left">
                    <span class="emp-check {{ $employeeCount > 0 ? 'done' : '' }}">✓</span>
                    <div class="emp-card-text">
                        <h3>Thêm nhân viên</h3>
                        <p>Cửa hàng đang có {{ $employeeCount }} nhân viên.
                            <a href="{{ route('admin.employees.index') }}">Xem danh sách</a>
                        </p>
                    </div>
                </div>
                <button type="button" class="emp-card-btn" data-ia-on-click="h_ff64112ac7ad">Thêm nhân viên</button>
            </div>

            {{-- 2. Tạo ca làm việc --}}
            <div class="emp-card">
                <div class="emp-card-left">
                    <span class="emp-check {{ $shiftCount > 0 ? 'done' : '' }}">✓</span>
                    <div class="emp-card-text">
                        <h3>Tạo ca làm việc</h3>
                        <p>Cửa hàng đang có {{ $shiftCount }} ca làm việc.
                            <a href="#">Xem danh sách</a>
                        </p>
                    </div>
                </div>
                <button type="button" class="emp-card-btn" data-ia-on-click="h_4855aa359cdd">Tạo ca</button>
            </div>

            {{-- 3. Xếp lịch làm việc --}}
            <div class="emp-card">
                <div class="emp-card-left">
                    <span class="emp-check {{ $scheduledCount > 0 ? 'done' : '' }}">✓</span>
                    <div class="emp-card-text">
                        <h3>Xếp lịch làm việc</h3>
                        <p>Đã xếp lịch cho {{ $scheduledCount }}/{{ $employeeCount }} nhân viên trong cửa hàng.
                            <a href="#">Xem lịch</a>
                        </p>
                    </div>
                </div>
               <button type="button" class="emp-card-btn" data-ia-on-click="h_4d80ebcb340c">Xếp lịch</button>
            </div>

            {{-- 4. Hình thức chấm công --}}
            <div class="emp-card">
                <div class="emp-card-left">
                    <span class="emp-check {{ $attendanceDone ? 'done' : '' }}">✓</span>
                    <div class="emp-card-text">
                        <h3>Hình thức chấm công</h3>
               <p>Cửa hàng {{ $attendanceDone ? 'đã' : 'chưa' }} thiết lập hình thức chấm công.
                            <a href="#">Xem chi tiết</a>
                        </p>
                    </div>
                </div>
                <button type="button" class="emp-card-btn" data-ia-on-click="h_c2179665b08f">Thiết lập</button>
            </div>

            {{-- 5. Thiết lập lương --}}
            <div class="emp-card">
                <div class="emp-card-left">
                    <span class="emp-check {{ $salaryCount > 0 ? 'done' : '' }}">✓</span>
                    <div class="emp-card-text">
                        <h3>Thiết lập lương</h3>
                        <p>Đã thiết lập lương cho {{ $salaryCount }}/{{ $employeeCount }} nhân viên.
                            <a href="#">Xem chi tiết</a>
                        </p>
                    </div>
                </div>
                <button type="button" class="emp-card-btn" data-ia-on-click="h_2001d83ddd8e">Thiết lập</button>
            </div>

            {{-- 6. Thiết lập bảng lương --}}
            <div class="emp-card">
                <div class="emp-card-left">
                    <span class="emp-check {{ $payrollCount > 0 ? 'done' : '' }}">✓</span>
                    <div class="emp-card-text">
                        <h3>Thiết lập bảng lương</h3>
                        <p>Theo dõi chính xác và tự động tính lương của nhân viên.
                            <a href="#">Xem danh sách</a>
                        </p>
                    </div>
                </div>
                <button type="button" class="emp-card-btn" data-ia-on-click="h_73346e81befa">Tạo bảng lương</button>
            </div>
        </section>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-1.css') }}?v=1">

{{-- ===== Modal: Thêm nhân viên ===== --}}
<div id="empStaffModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_8dc75f2abcd9"></div>
    <div class="emp-modal-dialog">
        <div class="emp-modal-head">
            <h3>Thêm nhân viên</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_8dc75f2abcd9">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div id="empStaffList"></div>
            <button type="button" class="emp-staff-add" data-ia-on-click="h_6056ae075bf3">
                <span>+</span> Thêm nhân viên
            </button>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_8dc75f2abcd9">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empStaffSaveBtn" data-ia-on-click="h_ad2a309f68a1">Lưu</button>
        </div>
    </div>
</div>

<template id="empStaffBlockTpl">
    <div class="emp-staff-block">
        <div class="emp-staff-block-head">
            <span class="emp-staff-block-title">Nhân viên <span class="emp-staff-no">1</span></span>
            <button type="button" class="emp-staff-del" data-ia-on-click="h_5d361f511b7a" title="Xóa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
            </button>
        </div>
        <div class="emp-staff-grid">
            <div class="emp-field">
                <label>Tên nhân viên</label>
                <input type="text" class="emp-staff-name">
            </div>
            <div class="emp-field">
                <label>Số điện thoại</label>
                <input type="text" class="emp-staff-phone">
            </div>
        </div>
        <div class="emp-field">
            <label>Tài khoản đăng nhập</label>
            <div class="emp-account-dd">
                <input type="hidden" class="emp-staff-account" value="">
                <div class="emp-account-control placeholder" data-ia-on-click="h_fee5c4c86d40">
                    <span class="emp-account-text">Chọn Tài khoản</span>
                    <span class="emp-account-caret">▾</span>
                </div>
                <div class="emp-account-panel">
                    <div class="emp-account-search">
                        <input type="text" placeholder="Tìm kiếm" data-ia-on-input="h_e0e94d139664" data-ia-on-click="h_2ce8cf9589ca">
                    </div>
                    <div class="emp-account-list">
                        <div class="emp-account-item is-default" data-id="" data-search="" data-ia-on-click="h_a44d8a201439">Chọn Tài khoản</div>
                        @foreach($accounts as $acc)
                            <div class="emp-account-item" data-id="{{ $acc->id }}" data-search="{{ strtolower(($acc->username ?: '').' '.$acc->name) }}" data-ia-on-click="h_a44d8a201439">
                                <div class="emp-account-name">{{ $acc->username ?: $acc->name }}</div>
                                @if($acc->username && $acc->name)<div class="emp-account-sub">{{ $acc->name }}</div>@elseif($acc->email)<div class="emp-account-sub">{{ $acc->email }}</div>@endif
                            </div>
                        @endforeach
                    </div>
                    <div class="emp-account-add" data-ia-on-click="h_c97d8f459872">
                        <span>+</span> Thêm tài khoản
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-2.css') }}?v=2">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.employees.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

{{-- ===== Modal: Tạo tài khoản người dùng ===== --}}
<div id="empAccountModal" class="emp-modal ia_s_e9123eb87911">
    <div class="emp-modal-backdrop" data-ia-on-click="h_3dca5bfd9fa5"></div>
    <div class="emp-modal-dialog ia_s_80c8d02b2079">
        <div class="emp-modal-head">
            <h3>Tạo tài khoản người dùng</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_3dca5bfd9fa5">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-acc-grid">
                <div class="emp-field"><label>Tên hiển thị</label><input type="text" id="accName" placeholder="Bắt buộc"></div>
                <div class="emp-field"><label>Số điện thoại</label><input type="text" id="accPhone" placeholder="0912 345 678"></div>
                <div class="emp-field"><label>Email</label><input type="text" id="accEmail" placeholder="email@gmail.com"></div>
                <div class="emp-field"><label>Tên đăng nhập</label><input type="text" id="accUsername" placeholder="Bắt buộc"></div>
                <div class="emp-field">
                    <label>Mật khẩu</label>
                    <div class="emp-pass-wrap">
                        <input type="password" id="accPass" placeholder="Bắt buộc">
                        <button type="button" class="emp-pass-eye" data-ia-on-click="h_ab8cb7ab8c59"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg></button>
                    </div>
                </div>
                <div class="emp-field">
                    <label>Nhập lại mật khẩu</label>
                    <div class="emp-pass-wrap">
                        <input type="password" id="accPass2" placeholder="Bắt buộc">
                        <button type="button" class="emp-pass-eye" data-ia-on-click="h_afb15b933bdf"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg></button>
                    </div>
                </div>
            </div>

            <div class="emp-acc-perm">
                <div class="emp-acc-perm-title">Phân quyền</div>
                <div class="emp-acc-perm-sub">Chọn chi nhánh và phân quyền cho người dùng này</div>
                <div class="emp-field ia_s_e2591f75f342">
                    <label>Vai trò</label>
                    <select id="accRole">
                        <option value="">Chọn vai trò</option>
                        <option value="Quản lý chi nhánh">Quản lý chi nhánh</option>
                        <option value="Nhân viên kho">Nhân viên kho</option>
                        <option value="Nhân viên thu ngân">Nhân viên thu ngân</option>
                    </select>
                </div>
                <label class="emp-acc-check"><input type="checkbox" id="accPerm1" checked> Xem thông tin chung của hàng hóa, giao dịch, đối tác</label>
                <label class="emp-acc-check"><input type="checkbox" id="accPerm2" checked> Xem, chỉnh sửa giao dịch và xem báo cáo cuối ngày của nhân viên khác</label>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_3dca5bfd9fa5">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empAccSaveBtn" data-ia-on-click="h_d02cf701cc6f">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-3.css') }}?v=3">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-2.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.accounts.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

@php
    $timeOptions = [];
    for ($h = 0; $h < 24; $h++) {
        for ($m = 0; $m < 60; $m += 15) {
            $timeOptions[] = sprintf('%02d:%02d', $h, $m);
        }
    }
@endphp

{{-- ===== Modal: Tạo ca làm việc ===== --}}
<div id="empShiftModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_541fb5f34ca1"></div>
    <div class="emp-modal-dialog ia_s_28910ccfdd29">
        <div class="emp-modal-head">
            <h3>Tạo ca làm việc</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_541fb5f34ca1">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-shift-info">
                Đã có {{ $shiftCount }} ca làm việc.
                @if($shiftCount > 0)<a href="#" data-ia-on-click="h_09cdc7f38ff2">Xem danh sách ca</a>@endif
            </div>

            @if($shiftCount > 0)
            <div id="empShiftExisting" class="emp-shift-existing ia_s_c8be1ccba60b">
                @foreach($shifts as $shift)
                    <div class="emp-shift-exist-row">
                        <span class="emp-shift-exist-name">{{ $shift->name }}</span>
                        <span class="emp-shift-exist-time">{{ substr($shift->start_time, 0, 5) }} - {{ substr($shift->end_time, 0, 5) }}</span>
                        <span class="emp-shift-exist-total">{{ rtrim(rtrim(number_format($shift->total_hours, 2), '0'), '.') }}h</span>
                    </div>
                @endforeach
            </div>
            @endif

            <table class="emp-shift-table">
                <thead>
                    <tr>
                        <th>Tên ca</th>
                        <th class="ia_s_9fe45cd88ca2">Giờ vào</th>
                        <th class="ia_s_9fe45cd88ca2">Giờ ra</th>
                        <th class="ia_s_af1d16440246">Tổng giờ làm</th>
                        <th class="ia_s_907a32b95cde"></th>
                    </tr>
                </thead>
                <tbody id="empShiftRows"></tbody>
            </table>

            <button type="button" class="emp-shift-add" data-ia-on-click="h_083afc5824b4"><span>+</span> Thêm ca</button>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_541fb5f34ca1">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empShiftSaveBtn" data-ia-on-click="h_5da8afb59344">Lưu</button>
        </div>
    </div>
</div>

<template id="empShiftRowTpl">
    <tr class="emp-shift-row">
        <td><input type="text" class="emp-shift-name" placeholder="Nhập tên ca"></td>
        <td>
            <select class="emp-shift-start" data-ia-on-change="h_caa704f062f5">
                @foreach($timeOptions as $t)<option value="{{ $t }}" {{ $t === '07:00' ? 'selected' : '' }}>{{ $t }}</option>@endforeach
            </select>
        </td>
        <td>
            <select class="emp-shift-end" data-ia-on-change="h_caa704f062f5">
                @foreach($timeOptions as $t)<option value="{{ $t }}" {{ $t === '11:00' ? 'selected' : '' }}>{{ $t }}</option>@endforeach
            </select>
        </td>
        <td><span class="emp-shift-total">4h</span></td>
        <td>
            <button type="button" class="emp-shift-del" data-ia-on-click="h_2635aa27afbb" title="Xóa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
            </button>
        </td>
    </tr>
</template>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-4.css') }}?v=4">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-3.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.shifts.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
{{-- ===== Modal: Xếp lịch làm việc ===== --}}
<div id="empSchedModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_7ee5326e326f"></div>
    <div class="emp-modal-dialog emp-sched-dialog">
        <div class="emp-modal-head">
            <h3>Xếp lịch làm việc</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_7ee5326e326f">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-sched-nav">
                <button type="button" class="emp-sched-navbtn" data-ia-on-click="h_a88e58bb2736">‹</button>
                <button type="button" class="emp-sched-weekbtn" data-ia-on-click="h_08b0cb52787c"><span id="empSchedWeekLabel">...</span></button>
                <button type="button" class="emp-sched-navbtn" data-ia-on-click="h_41cf38207ca0">›</button>
                <input type="date" id="empSchedJump" class="emp-sched-jump" data-ia-on-change="h_a57f8c3ca353">
            </div>
            <div id="empSchedGrid" class="emp-sched-gridwrap"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-save" data-ia-on-click="h_7ee5326e326f">Xong</button>
        </div>
    </div>
</div>

{{-- ===== Modal con: Thêm lịch làm việc ===== --}}
<div id="empSchedAddModal" class="emp-modal ia_s_e9123eb87911">
    <div class="emp-modal-backdrop" data-ia-on-click="h_93c2e806465a"></div>
    <div class="emp-modal-dialog ia_s_ca15f589d2c1">
        <div class="emp-modal-head">
            <div>
                <h3>Thêm lịch làm việc</h3>
                <div class="emp-sched-add-sub" id="empSchedAddSub"></div>
            </div>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_93c2e806465a">&times;</button>
        </div>
        <div class="emp-modal-body">

            {{-- APPLE_SCHEDULE_MULTI_SHIFT_NO_OVERLAP_V1 --}}
            <div class="emp-sched-add-label emp-sched-shift-label">Chọn ca làm việc</div>
            <div id="empSchedShiftList" class="emp-sched-shift-picks">
                @forelse($shifts as $shift)
                    <label class="emp-sched-shift-pick">
                        <input
                            type="checkbox"
                            class="emp-sched-shift-cb"
                            value="{{ $shift->id }}"
                        >
                        <span class="emp-sched-shift-pick-info">
                            <strong>{{ $shift->name }}</strong>
                            <small>
                                {{ substr($shift->start_time, 0, 5) }}
                                -
                                {{ substr($shift->end_time, 0, 5) }}
                            </small>
                        </span>
                    </label>
                @empty
                    <div class="emp-sched-shift-empty">Chưa có ca làm việc.</div>
                @endforelse
            </div>
            <div id="empSchedShiftStatus" class="emp-sched-shift-status">Chưa chọn ca nào</div>

            <div class="emp-sched-add-label">Chọn nhân viên</div>
            <div class="emp-sched-search"><input type="text" placeholder="Tìm kiếm nhân viên" data-ia-on-input="h_29cec185abcf"></div>
            <div id="empSchedEmpList" class="emp-sched-emplist">
                @forelse($employees as $e)
                    <label class="emp-sched-emp" data-search="{{ strtolower($e->name.' '.$e->code) }}">
                        <input type="checkbox" class="emp-sched-emp-cb" value="{{ $e->id }}">
                        <span class="emp-sched-emp-info">
                            <span class="emp-sched-emp-name">{{ $e->name }}</span>
                            <span class="emp-sched-emp-code">{{ $e->code }}</span>
                        </span>
                    </label>
                @empty
                    <div class="emp-sched-emp-empty">Chưa có nhân viên nào. Hãy thêm nhân viên trước.</div>
                @endforelse
            </div>

            <div class="emp-sched-repeat-row">
                <span>Lặp lại hàng tuần</span>
                <label class="emp-switch"><input type="checkbox" id="empSchedRepeat" data-ia-on-change="h_b2b9bdfbc5bd"><span class="emp-switch-slider"></span></label>
            </div>
            <div class="emp-sched-repeat-sub">Lịch làm việc sẽ được tự động lặp lại vào các ngày trong tuần</div>

            <div class="ia_s_c8be1ccba60b" id="empSchedRepeatOpts">
                <div class="emp-sched-days">
                    <button type="button" data-d="1" data-ia-on-click="h_94a984a11066">Thứ 2</button>
                    <button type="button" data-d="2" data-ia-on-click="h_94a984a11066">Thứ 3</button>
                    <button type="button" data-d="3" data-ia-on-click="h_94a984a11066">Thứ 4</button>
                    <button type="button" data-d="4" data-ia-on-click="h_94a984a11066">Thứ 5</button>
                    <button type="button" data-d="5" data-ia-on-click="h_94a984a11066">Thứ 6</button>
                    <button type="button" data-d="6" data-ia-on-click="h_94a984a11066">Thứ 7</button>
                    <button type="button" data-d="7" data-ia-on-click="h_94a984a11066">Chủ nhật</button>
                    <a class="emp-sched-allday" data-ia-on-click="h_e72a73ddd3ef">Chọn tất cả</a>
                </div>
                <div class="emp-sched-end-row">
                    <label>Kết thúc</label>
                    <input type="date" id="empSchedEnd">
                    <label class="emp-sched-holiday"><input type="checkbox" id="empSchedHoliday"> Làm việc cả ngày lễ tết</label>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_93c2e806465a">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empSchedAddSaveBtn" data-ia-on-click="h_e5d33aeda511">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-5.css') }}?v=5">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-4.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.schedule.data'),'e2'=>route('admin.employee-setup.schedule.store'),'e3'=>url('admin/employee-setup/schedule')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
{{-- ===== Modal: Hình thức chấm công ===== --}}
<div id="empAttModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_4b723508337f"></div>
    <div class="emp-modal-dialog ia_s_aeff838daa3d">
        <div class="emp-modal-head">
            <h3>Hình thức chấm công</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_4b723508337f">&times;</button>
        </div>
        <div class="emp-modal-body">
            {{-- 1. Zalo --}}
            <div class="emp-att-option">
                <label class="emp-att-main">
                    <input type="checkbox" id="attZalo" {{ $attendance && $attendance->zalo_enabled ? 'checked' : '' }}>
                    <div>
                        <div class="emp-att-title">Chấm công qua KioViet Nhân viên (Zalo mini app)</div>
                        <div class="emp-att-desc">Nhân viên dùng Zalo cá nhân để chấm công, xem bảng công và phiếu lương cá nhân</div>
                    </div>
                </label>
                <div class="emp-att-steps">
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 1</span> Kiểm tra địa chỉ cho phép chấm công mỗi chi nhánh. <a href="#" data-ia-on-click="h_9c3104b7f8c4">Xem tại đây</a></div>
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 2</span> Chọn tính năng mà nhân viên được phép sử dụng</div>
                    <div class="emp-att-subchecks">
                        <label class="emp-att-sub"><input type="checkbox" id="attZaloAtt" {{ $attendance && $attendance->zalo_allow_attendance ? 'checked' : '' }}> Bảng chấm công</label>
                        <label class="emp-att-sub"><input type="checkbox" id="attZaloSalary" {{ $attendance && $attendance->zalo_allow_salary ? 'checked' : '' }}> Bảng lương</label>
                    </div>
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 3</span> Chia sẻ đường dẫn vào Zalo Mini App cho nhân viên. <a href="#" data-ia-on-click="h_dba116ff68a5">Chia sẻ ngay</a></div>
                </div>
            </div>

            {{-- 2. Vân tay --}}
            <div class="emp-att-option">
                <label class="emp-att-main">
                    <input type="checkbox" id="attFinger" {{ $attendance && $attendance->fingerprint_enabled ? 'checked' : '' }}>
                    <div>
                        <div class="emp-att-title">Chấm công vân tay</div>
                        <div class="emp-att-desc">Hệ thống sẽ ghi nhận dữ liệu chấm công vân tay qua máy chấm công ở cửa hàng</div>
                    </div>
                </label>
                <div class="emp-att-steps">
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 1</span> Tải phần mềm kết nối của KiotViet. <a href="#" data-ia-on-click="h_9c3104b7f8c4">Tải về</a></div>
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 2</span> Kết nối máy chấm công của bạn vào phần mềm. <a href="#" data-ia-on-click="h_9c3104b7f8c4">Xem hướng dẫn</a></div>
                </div>
            </div>

            {{-- 3. Tự động --}}
            <div class="emp-att-option">
                <label class="emp-att-main">
                    <input type="checkbox" id="attAuto" {{ $attendance && $attendance->auto_enabled ? 'checked' : '' }}>
                    <div>
                        <div class="emp-att-title">Chấm công tự động</div>
                        <div class="emp-att-desc">Hệ thống tự động chấm công. Dữ liệu có thể chỉnh sửa thủ công trong bảng chấm công</div>
                    </div>
                </label>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-save" id="empAttSaveBtn" data-ia-on-click="h_3909c5b38651">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-6.css') }}?v=6">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-5.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.attendance.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
{{-- ===== Modal: Thiết lập lương ===== --}}
<div id="empSalaryModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_a98ac03b966b"></div>
    <div class="emp-modal-dialog ia_s_34a70f0db024">
        <div class="emp-modal-head">
            <h3>Thiết lập lương</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_a98ac03b966b">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-sal-toolbar">
                <span class="emp-sal-hint">Nhập mức lương cho từng nhân viên. Để trống Lương chính = chưa thiết lập.</span>
                <div class="emp-sal-bulk">
                    <span>Áp dụng loại lương:</span>
                    <select id="empSalBulkType" data-ia-on-change="h_67ee95887090">
                        <option value="">— Chọn —</option>
                        <option value="hourly">Theo giờ</option>
                        <option value="shift">Theo ca</option>
                        <option value="standard_day">Theo ngày công chuẩn</option>
                        <option value="fixed">Cố định</option>
                    </select>
                </div>
            </div>

            <div class="emp-sal-wrap">
                <table class="emp-sal-table">
                    <thead>
                        <tr>
                            <th class="emp-sal-sticky">Nhân viên</th>
                            <th class="ia_s_6c70970b654c">Loại lương</th>
                            <th>Lương chính</th>
                            <th>Làm thêm</th>
                            <th>Thưởng</th>
                            <th>Hoa hồng</th>
                            <th>Phụ cấp</th>
                            <th>Giảm trừ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $e)
                            @php $sal = $salaries->get($e->id); @endphp
                            <tr class="emp-sal-row" data-id="{{ $e->id }}">
                                <td class="emp-sal-sticky">
                                    <div class="emp-sal-name">{{ $e->name }}</div>
                                    <div class="emp-sal-code">{{ $e->code }}</div>
                                </td>
                                <td>
                                    <select class="emp-sal-type">
                                        <option value="hourly" {{ $sal && $sal->salary_type === 'hourly' ? 'selected' : '' }}>Theo giờ</option>
                                        <option value="shift" {{ $sal && $sal->salary_type === 'shift' ? 'selected' : '' }}>Theo ca</option>
                                        <option value="standard_day" {{ $sal && $sal->salary_type === 'standard_day' ? 'selected' : '' }}>Theo ngày công chuẩn</option>
                                        <option value="fixed" {{ !$sal || $sal->salary_type === 'fixed' ? 'selected' : '' }}>Cố định</option>
                                    </select>
                                </td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-main" data-ia-on-input="h_898b69d2ca0c" value="{{ $sal && $sal->main_salary > 0 ? number_format($sal->main_salary, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-ot" data-ia-on-input="h_898b69d2ca0c" value="{{ $sal && $sal->overtime > 0 ? number_format($sal->overtime, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-bonus" data-ia-on-input="h_898b69d2ca0c" value="{{ $sal && $sal->bonus > 0 ? number_format($sal->bonus, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-comm" data-ia-on-input="h_898b69d2ca0c" value="{{ $sal && $sal->commission > 0 ? number_format($sal->commission, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-allow" data-ia-on-input="h_898b69d2ca0c" value="{{ $sal && $sal->allowance > 0 ? number_format($sal->allowance, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-ded" data-ia-on-input="h_898b69d2ca0c" value="{{ $sal && $sal->deduction > 0 ? number_format($sal->deduction, 0, '', '.') : '' }}"></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="emp-sal-empty">Chưa có nhân viên nào. Hãy thêm nhân viên trước nhé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_a98ac03b966b">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empSalSaveBtn" data-ia-on-click="h_57f4be55982c">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-7.css') }}?v=7">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-6.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.salaries.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
{{-- ===== Modal: Tạo bảng lương ===== --}}
<div id="empPayrollModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_15d92b77e85f"></div>
    <div class="emp-modal-dialog ia_s_8d8431eb5d54">
        <div class="emp-modal-head">
            <h3>Tạo bảng lương</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_15d92b77e85f">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field">
                <label class="emp-pay-lbl">Ngày bắt đầu kỳ lương hàng tháng <span class="emp-pay-info" title="Ngày bắt đầu tính lương mỗi tháng">i</span></label>
                <select id="payStartDay" data-ia-on-change="h_ba85c0a4bf49">
                    @for($d = 1; $d <= 28; $d++)<option value="{{ $d }}" {{ $d === 1 ? 'selected' : '' }}>Ngày {{ $d }}</option>@endfor
                </select>
            </div>

            <div class="emp-field">
                <label>Kỳ hạn trả lương</label>
                <select id="payCycle" data-ia-on-change="h_3ccd57e4ea31">
                    <option value="monthly" selected>Hàng tháng</option>
                    <option value="custom">Tùy chọn</option>
                </select>
            </div>

            <div class="emp-field" id="payPeriodWrap">
                <label>Kỳ làm việc</label>
                <select id="payPeriod"></select>
            </div>

            <div class="ia_s_c8be1ccba60b" id="payCustomWrap">
                <div class="emp-pay-range">
                    <div class="emp-field"><label>Từ ngày</label><input type="date" id="payFrom"></div>
                    <div class="emp-field"><label>Đến ngày</label><input type="date" id="payTo"></div>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-save" id="empPaySaveBtn" data-ia-on-click="h_600598a9f54d">Tạo bảng lương</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/index-style-8.css') }}?v=8">

<script
    src="{{ asset('assets/admin/employee-setup/manual-script-7.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.payroll.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection