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
                <button type="button" class="emp-card-btn" onclick="empAddStaffOpen()">Thêm nhân viên</button>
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
                <button type="button" class="emp-card-btn" onclick="empShiftOpen()">Tạo ca</button>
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
               <button type="button" class="emp-card-btn" onclick="empSchedOpen()">Xếp lịch</button>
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
                <button type="button" class="emp-card-btn" onclick="empAttOpen()">Thiết lập</button>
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
                <button type="button" class="emp-card-btn" onclick="empSalaryOpen()">Thiết lập</button>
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
                <button type="button" class="emp-card-btn" onclick="empPayrollOpen()">Tạo bảng lương</button>
            </div>
        </section>
    </div>
</div>

<style>
    .emp-setup-page { width: 100%; margin: 0; }

    /* Full màn riêng trang Thiết lập nhân viên (giống KiotViet) */
    body:has(.emp-setup-page) .kiot-topbar,
    body:has(.emp-setup-page) .kiot-navbar,
    main.kiot-admin-main:has(.emp-setup-page) {
        max-width: none !important;
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
    .emp-setup-head { margin-bottom: 10px; }
    .emp-setup-head h1 { margin: 0; font-size: 20px; font-weight: 800; color: #0f172a; }

    .emp-setup-layout {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        background: #fff;
        border: 1px solid var(--kiot-border, #d6e1ef);
        border-radius: 8px;
        overflow: hidden;
        min-height: calc(100vh - 190px);
    }

    .emp-setup-sidebar { border-right: 1px solid #eef2f7; padding: 16px 0; }
    .emp-side-group { padding: 0 18px; margin: 16px 0 4px; color: #94a3b8; font-size: 13px; font-weight: 700; }
    .emp-side-group:first-child { margin-top: 0; }
    .emp-side-item {
        display: flex; align-items: center; gap: 11px;
        height: 44px; padding: 0 18px;
        color: #334155; font-size: 14px; font-weight: 600;
        text-decoration: none; cursor: pointer;
    }
    .emp-side-item:hover { background: #f8fafc; }
    .emp-side-item.active { background: var(--app-primary-soft); color: var(--app-primary); }
    .emp-side-ic { width: 18px; height: 18px; flex-shrink: 0; color: #94a3b8; display: inline-flex; }
    .emp-side-item.active .emp-side-ic { color: var(--app-primary); }

    .emp-setup-main { padding: 22px 26px; }
    .emp-main-title { margin: 0 0 4px; font-size: 16px; font-weight: 800; color: #0f172a; }
    .emp-main-sub { margin: 0 0 16px; font-size: 13px; color: #64748b; }

    .emp-card {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        padding: 16px 4px; border-bottom: 1px solid #f1f5f9;
    }
    .emp-card:last-child { border-bottom: none; }
    .emp-card-left { display: flex; align-items: flex-start; gap: 14px; }
    .emp-check {
        width: 22px; height: 22px; margin-top: 1px; border-radius: 50%; flex-shrink: 0;
        border: 1.5px solid #cbd5e1; color: #cbd5e1;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 900;
    }
    .emp-check.done { border-color: #22c55e; color: #22c55e; }
    .emp-card-text h3 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .emp-card-text p { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .emp-card-text p a { color: var(--app-primary); font-weight: 600; }
    .emp-card-btn {
        height: 38px; padding: 0 18px; flex-shrink: 0;
        border: 1px solid var(--app-primary); border-radius: 7px;
        background: #fff; color: var(--app-primary);
        font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;
    }
    .emp-card-btn:hover { background: var(--app-primary-soft); }

    @media (max-width: 900px) {
        .emp-setup-layout { grid-template-columns: 1fr; }
        .emp-setup-sidebar { border-right: none; border-bottom: 1px solid #eef2f7; }
    }
</style>

{{-- ===== Modal: Thêm nhân viên ===== --}}
<div id="empStaffModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="empAddStaffClose()"></div>
    <div class="emp-modal-dialog">
        <div class="emp-modal-head">
            <h3>Thêm nhân viên</h3>
            <button type="button" class="emp-modal-x" onclick="empAddStaffClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div id="empStaffList"></div>
            <button type="button" class="emp-staff-add" onclick="empAddStaffBlock()">
                <span>+</span> Thêm nhân viên
            </button>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="empAddStaffClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empStaffSaveBtn" onclick="empAddStaffSave()">Lưu</button>
        </div>
    </div>
</div>

<template id="empStaffBlockTpl">
    <div class="emp-staff-block">
        <div class="emp-staff-block-head">
            <span class="emp-staff-block-title">Nhân viên <span class="emp-staff-no">1</span></span>
            <button type="button" class="emp-staff-del" onclick="empRemoveStaffBlock(this)" title="Xóa">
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
                <div class="emp-account-control placeholder" onclick="empAccToggle(this)">
                    <span class="emp-account-text">Chọn Tài khoản</span>
                    <span class="emp-account-caret">▾</span>
                </div>
                <div class="emp-account-panel">
                    <div class="emp-account-search">
                        <input type="text" placeholder="Tìm kiếm" oninput="empAccFilter(this)" onclick="event.stopPropagation()">
                    </div>
                    <div class="emp-account-list">
                        <div class="emp-account-item is-default" data-id="" data-search="" onclick="empAccPick(this)">Chọn Tài khoản</div>
                        @foreach($accounts as $acc)
                            <div class="emp-account-item" data-id="{{ $acc->id }}" data-search="{{ strtolower(($acc->username ?: '').' '.$acc->name) }}" onclick="empAccPick(this)">
                                <div class="emp-account-name">{{ $acc->username ?: $acc->name }}</div>
                                @if($acc->username && $acc->name)<div class="emp-account-sub">{{ $acc->name }}</div>@elseif($acc->email)<div class="emp-account-sub">{{ $acc->email }}</div>@endif
                            </div>
                        @endforeach
                    </div>
                    <div class="emp-account-add" onclick="empCreateAccountOpenDD(this)">
                        <span>+</span> Thêm tài khoản
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
    .emp-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 20px; }
    .emp-modal.open { display: flex; }
    .emp-modal-backdrop { position: absolute; inset: 0; background: rgba(15,23,42,.55); }
    .emp-modal-dialog { position: relative; z-index: 1; width: min(640px, calc(100vw - 32px)); max-height: calc(100vh - 80px); background: #fff; border-radius: 12px; box-shadow: 0 24px 60px rgba(15,23,42,.3); display: flex; flex-direction: column; overflow: hidden; }
    .emp-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
    .emp-modal-head h3 { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; }
    .emp-modal-x { width: 30px; height: 30px; border: none; background: transparent; font-size: 24px; line-height: 1; color: #94a3b8; cursor: pointer; border-radius: 6px; }
    .emp-modal-x:hover { background: #f1f5f9; }
    .emp-modal-body { padding: 18px 20px; overflow-y: auto; }
    .emp-modal-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 13px 20px; border-top: 1px solid #e2e8f0; background: #f8fafc; }

    .emp-staff-block { border: 1px solid #e8eef5; border-radius: 10px; padding: 16px; margin-bottom: 14px; }
    .emp-staff-block-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .emp-staff-block-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .emp-staff-del { width: 30px; height: 30px; border: none; background: transparent; color: #94a3b8; cursor: pointer; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; }
    .emp-staff-del:hover { background: #fef2f2; color: #dc2626; }
    .emp-staff-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px; }
    .emp-field { display: flex; flex-direction: column; gap: 6px; }
    .emp-field label { font-size: 13px; color: #64748b; font-weight: 600; }
    .emp-field input, .emp-field select { height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; color: #0f172a; background: #fff; outline: none; }
    .emp-field input:focus, .emp-field select:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }

    .emp-staff-add { display: inline-flex; align-items: center; gap: 6px; border: none; background: transparent; color: var(--app-primary); font-size: 14px; font-weight: 600; cursor: pointer; padding: 4px 0; }
    .emp-staff-add span { font-size: 18px; line-height: 1; }

    .emp-btn-cancel { height: 38px; padding: 0 18px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; font-size: 14px; font-weight: 700; cursor: pointer; }
    .emp-btn-cancel:hover { background: #f1f5f9; }
    .emp-btn-save { height: 38px; padding: 0 22px; border: 1px solid var(--app-primary); border-radius: 8px; background: var(--app-primary); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; }
    .emp-btn-save:hover { background: var(--app-primary-dark); }
    .emp-btn-save:disabled { opacity: .6; cursor: not-allowed; }

    /* ====== Dropdown tài khoản custom (PHẦN BỊ THIẾU) ====== */
    .emp-account-dd { position: relative; }
    .emp-account-control { height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; display: flex; align-items: center; justify-content: space-between; font-size: 14px; color: #0f172a; background: #fff; cursor: pointer; }
    .emp-account-control.placeholder .emp-account-text { color: #94a3b8; }
    .emp-account-dd.open .emp-account-control { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .emp-account-caret { color: #94a3b8; font-size: 12px; }
    .emp-account-panel { position: absolute; left: 0; right: 0; top: calc(100% + 6px); background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 16px 40px rgba(15,23,42,.16); z-index: 50; display: none; overflow: hidden; }
    .emp-account-dd.open .emp-account-panel { display: block; }
    .emp-account-search { padding: 10px; border-bottom: 1px solid #f1f5f9; }
    .emp-account-search input { width: 100%; height: 34px; padding: 0 12px; border: 1px solid #e2e8f0; border-radius: 7px; font-size: 14px; outline: none; }
    .emp-account-search input:focus { border-color: var(--app-primary); }
    .emp-account-list { max-height: 220px; overflow-y: auto; }
    .emp-account-item { padding: 10px 14px; cursor: pointer; }
    .emp-account-item:hover { background: #f8fafc; }
    .emp-account-item.is-default { color: #64748b; background: var(--app-primary-soft); }
    .emp-account-name { font-size: 14px; font-weight: 700; color: #0f172a; }
    .emp-account-sub { font-size: 13px; color: #64748b; margin-top: 2px; }
    .emp-account-add { padding: 12px 14px; border-top: 1px solid #f1f5f9; color: var(--app-primary); font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .emp-account-add:hover { background: #f8fafc; }
    .emp-account-add span { font-size: 17px; line-height: 1; }

    /* Cho dropdown xổ ra không bị cắt trong modal Thêm nhân viên */
    #empStaffModal .emp-modal-dialog,
    #empStaffModal .emp-modal-body { overflow: visible; }
    #empStaffModal .emp-modal-head { border-radius: 12px 12px 0 0; }
    #empStaffModal .emp-modal-foot { border-radius: 0 0 12px 12px; }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const STORE_URL = "{{ route('admin.employee-setup.employees.store') }}";

    const modal = document.getElementById('empStaffModal');
    const list = document.getElementById('empStaffList');
    const tpl = document.getElementById('empStaffBlockTpl');

    function addBlock() {
        const node = tpl.content.firstElementChild.cloneNode(true);
        list.appendChild(node);
        renumber();
    }

    function renumber() {
        const blocks = list.querySelectorAll('.emp-staff-block');
        blocks.forEach(function (b, i) {
            b.querySelector('.emp-staff-no').textContent = (i + 1);
            const del = b.querySelector('.emp-staff-del');
            if (del) del.style.display = blocks.length > 1 ? 'inline-flex' : 'none';
        });
    }

    window.empAddStaffOpen = function () {
        list.innerHTML = '';
        addBlock();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.empAddStaffClose = function () {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.empAddStaffBlock = function () {
        addBlock();
    };

    window.empRemoveStaffBlock = function (btn) {
        const block = btn.closest('.emp-staff-block');
        if (block) block.remove();
        renumber();
    };

    window.empAddStaffSave = function () {
        const blocks = list.querySelectorAll('.emp-staff-block');
        const employees = [];
        let invalid = false;

        blocks.forEach(function (b) {
            const name = b.querySelector('.emp-staff-name').value.trim();
            const phone = b.querySelector('.emp-staff-phone').value.trim();
            const userId = b.querySelector('.emp-staff-account').value;
            if (!name) { invalid = true; return; }
            employees.push({ name: name, phone: phone, user_id: userId || null });
        });

        if (invalid || employees.length === 0) {
            appToast('Vui lòng nhập tên cho tất cả nhân viên', false);
            return;
        }

        const btn = document.getElementById('empStaffSaveBtn');
        btn.disabled = true;

        fetch(STORE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ employees: employees })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) {
                appToast(r.d.message || 'Đã thêm nhân viên', true);
                empAddStaffClose();
                setTimeout(function () { location.reload(); }, 600);
            } else {
                appToast(r.d.message || 'Có lỗi xảy ra, vui lòng kiểm tra lại', false);
            }
        })
        .catch(function () {
            btn.disabled = false;
            appToast('Không kết nối được máy chủ', false);
        });
    };

    /* ====== JS dropdown tài khoản (PHẦN BỊ THIẾU) ====== */
    window.empAccToggle = function (ctrl) {
        const dd = ctrl.closest('.emp-account-dd');
        const wasOpen = dd.classList.contains('open');
        document.querySelectorAll('.emp-account-dd.open').forEach(function (d) { d.classList.remove('open'); });
        if (!wasOpen) {
            dd.classList.add('open');
            const s = dd.querySelector('.emp-account-search input');
            if (s) { s.value = ''; empAccFilter(s); setTimeout(function () { s.focus(); }, 0); }
        }
    };

    window.empAccPick = function (item) {
        const dd = item.closest('.emp-account-dd');
        const id = item.getAttribute('data-id') || '';
        dd.querySelector('.emp-staff-account').value = id;
        const ctrl = dd.querySelector('.emp-account-control');
        const nameEl = item.querySelector('.emp-account-name');
        ctrl.querySelector('.emp-account-text').textContent = id ? (nameEl ? nameEl.textContent : item.textContent.trim()) : 'Chọn Tài khoản';
        ctrl.classList.toggle('placeholder', !id);
        dd.classList.remove('open');
    };

    window.empAccFilter = function (input) {
        const q = input.value.trim().toLowerCase();
        const list = input.closest('.emp-account-panel').querySelector('.emp-account-list');
        list.querySelectorAll('.emp-account-item').forEach(function (it) {
            if (it.classList.contains('is-default')) { it.style.display = q ? 'none' : ''; return; }
            const s = it.getAttribute('data-search') || '';
            it.style.display = s.indexOf(q) !== -1 ? '' : 'none';
        });
    };

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.emp-account-dd')) {
            document.querySelectorAll('.emp-account-dd.open').forEach(function (d) { d.classList.remove('open'); });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) empAddStaffClose();
    });
})();
</script>

{{-- ===== Modal: Tạo tài khoản người dùng ===== --}}
<div id="empAccountModal" class="emp-modal" style="z-index:100001;">
    <div class="emp-modal-backdrop" onclick="empCreateAccountClose()"></div>
    <div class="emp-modal-dialog" style="width:min(840px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Tạo tài khoản người dùng</h3>
            <button type="button" class="emp-modal-x" onclick="empCreateAccountClose()">&times;</button>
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
                        <button type="button" class="emp-pass-eye" onclick="empTogglePass('accPass', this)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg></button>
                    </div>
                </div>
                <div class="emp-field">
                    <label>Nhập lại mật khẩu</label>
                    <div class="emp-pass-wrap">
                        <input type="password" id="accPass2" placeholder="Bắt buộc">
                        <button type="button" class="emp-pass-eye" onclick="empTogglePass('accPass2', this)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg></button>
                    </div>
                </div>
            </div>

            <div class="emp-acc-perm">
                <div class="emp-acc-perm-title">Phân quyền</div>
                <div class="emp-acc-perm-sub">Chọn chi nhánh và phân quyền cho người dùng này</div>
                <div class="emp-field" style="max-width:320px;margin-top:12px;">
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
            <button type="button" class="emp-btn-cancel" onclick="empCreateAccountClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empAccSaveBtn" onclick="empCreateAccountSave()">Lưu</button>
        </div>
    </div>
</div>

<style>
    .emp-acc-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .emp-pass-wrap { position: relative; }
    .emp-pass-wrap input { width: 100%; padding-right: 38px; }
    .emp-pass-eye { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: none; background: transparent; cursor: pointer; color: #94a3b8; display: inline-flex; }
    .emp-acc-perm { border: 1px solid #e8eef5; border-radius: 10px; padding: 16px; margin-top: 16px; }
    .emp-acc-perm-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .emp-acc-perm-sub { font-size: 13px; color: #64748b; margin-top: 2px; }
    .emp-acc-check { display: flex; align-items: flex-start; gap: 8px; margin-top: 12px; font-size: 14px; color: #334155; cursor: pointer; }
    .emp-acc-check input { width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0; accent-color: var(--app-primary); }
    @media (max-width: 760px) { .emp-acc-grid { grid-template-columns: 1fr; } }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const ACC_URL = "{{ route('admin.employee-setup.accounts.store') }}";
    const accModal = document.getElementById('empAccountModal');
    let targetDD = null;

    const EYE_ON = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    const EYE_OFF = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>';

    window.empTogglePass = function (id, btn) {
        const inp = document.getElementById(id);
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        btn.innerHTML = show ? EYE_ON : EYE_OFF;
    };

    window.empCreateAccountOpenDD = function (btn) {
        targetDD = btn.closest('.emp-account-dd');
        targetDD.classList.remove('open');
        ['accName', 'accPhone', 'accEmail', 'accUsername', 'accPass', 'accPass2'].forEach(function (id) {
            document.getElementById(id).value = '';
        });
        document.getElementById('accRole').value = '';
        document.getElementById('accPerm1').checked = true;
        document.getElementById('accPerm2').checked = true;
        accModal.classList.add('open');
    };

    window.empCreateAccountClose = function () {
        accModal.classList.remove('open');
    };

    window.empCreateAccountSave = function () {
        const name = document.getElementById('accName').value.trim();
        const phone = document.getElementById('accPhone').value.trim();
        const email = document.getElementById('accEmail').value.trim();
        const username = document.getElementById('accUsername').value.trim();
        const pass = document.getElementById('accPass').value;
        const pass2 = document.getElementById('accPass2').value;
        const role = document.getElementById('accRole').value;

        if (!name) { appToast('Vui lòng nhập tên hiển thị', false); return; }
        if (!email) { appToast('Vui lòng nhập email', false); return; }
        if (!pass) { appToast('Vui lòng nhập mật khẩu', false); return; }
        if (pass.length < 6) { appToast('Mật khẩu tối thiểu 6 ký tự', false); return; }
        if (pass !== pass2) { appToast('Mật khẩu nhập lại không khớp', false); return; }

        const btn = document.getElementById('empAccSaveBtn');
        btn.disabled = true;

        fetch(ACC_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({
                name: name, phone: phone, email: email, username: username || null,
                password: pass, password_confirmation: pass2, role_label: role
            })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) {
                const acc = r.d.account;
                function makeAccItem() {
                    const it = document.createElement('div');
                    it.className = 'emp-account-item';
                    it.setAttribute('data-id', acc.id);
                    it.setAttribute('data-search', ((acc.username || '') + ' ' + (acc.name || '')).toLowerCase());
                    it.setAttribute('onclick', 'empAccPick(this)');
                    const top = acc.username || acc.name || acc.label;
                    let html = '<div class="emp-account-name">' + top + '</div>';
                    if (acc.username && acc.name) html += '<div class="emp-account-sub">' + acc.name + '</div>';
                    it.innerHTML = html;
                    return it;
                }
                document.querySelectorAll('.emp-account-list').forEach(function (list) { list.appendChild(makeAccItem()); });
                const tplList = document.querySelector('#empStaffBlockTpl').content.querySelector('.emp-account-list');
                if (tplList) tplList.appendChild(makeAccItem());
                if (targetDD) {
                    targetDD.querySelector('.emp-staff-account').value = acc.id;
                    const ctrl = targetDD.querySelector('.emp-account-control');
                    ctrl.classList.remove('placeholder');
                    ctrl.querySelector('.emp-account-text').textContent = acc.username || acc.name || acc.label;
                }
                appToast(r.d.message || 'Đã tạo tài khoản', true);
                empCreateAccountClose();
            } else {
                appToast(r.d.message || 'Tạo tài khoản thất bại', false);
            }
        })
        .catch(function () {
            btn.disabled = false;
            appToast('Không kết nối được máy chủ', false);
        });
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && accModal.classList.contains('open')) empCreateAccountClose();
    });
})();
</script>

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
    <div class="emp-modal-backdrop" onclick="empShiftClose()"></div>
    <div class="emp-modal-dialog" style="width:min(720px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Tạo ca làm việc</h3>
            <button type="button" class="emp-modal-x" onclick="empShiftClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-shift-info">
                Đã có {{ $shiftCount }} ca làm việc.
                @if($shiftCount > 0)<a href="#" onclick="event.preventDefault(); empShiftToggleList()">Xem danh sách ca</a>@endif
            </div>

            @if($shiftCount > 0)
            <div id="empShiftExisting" class="emp-shift-existing" style="display:none;">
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
                        <th style="width:120px;">Giờ vào</th>
                        <th style="width:120px;">Giờ ra</th>
                        <th style="width:100px;">Tổng giờ làm</th>
                        <th style="width:40px;"></th>
                    </tr>
                </thead>
                <tbody id="empShiftRows"></tbody>
            </table>

            <button type="button" class="emp-shift-add" onclick="empShiftAddRow()"><span>+</span> Thêm ca</button>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="empShiftClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empShiftSaveBtn" onclick="empShiftSave()">Lưu</button>
        </div>
    </div>
</div>

<template id="empShiftRowTpl">
    <tr class="emp-shift-row">
        <td><input type="text" class="emp-shift-name" placeholder="Nhập tên ca"></td>
        <td>
            <select class="emp-shift-start" onchange="empShiftCalc(this)">
                @foreach($timeOptions as $t)<option value="{{ $t }}" {{ $t === '07:00' ? 'selected' : '' }}>{{ $t }}</option>@endforeach
            </select>
        </td>
        <td>
            <select class="emp-shift-end" onchange="empShiftCalc(this)">
                @foreach($timeOptions as $t)<option value="{{ $t }}" {{ $t === '11:00' ? 'selected' : '' }}>{{ $t }}</option>@endforeach
            </select>
        </td>
        <td><span class="emp-shift-total">4h</span></td>
        <td>
            <button type="button" class="emp-shift-del" onclick="empShiftRemoveRow(this)" title="Xóa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
            </button>
        </td>
    </tr>
</template>

<style>
    .emp-shift-info { font-size: 14px; color: #334155; margin-bottom: 12px; }
    .emp-shift-info a { color: var(--app-primary); font-weight: 600; }
    .emp-shift-existing { border: 1px solid #e8eef5; border-radius: 8px; padding: 6px 12px; margin-bottom: 14px; }
    .emp-shift-exist-row { display: flex; align-items: center; gap: 12px; padding: 7px 0; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
    .emp-shift-exist-row:last-child { border-bottom: none; }
    .emp-shift-exist-name { flex: 1; font-weight: 600; color: #0f172a; }
    .emp-shift-exist-time { color: #64748b; }
    .emp-shift-exist-total { color: #64748b; width: 48px; text-align: right; }
    .emp-shift-table { width: 100%; border-collapse: collapse; }
    .emp-shift-table th { text-align: left; font-size: 13px; font-weight: 600; color: #64748b; padding: 0 8px 8px; }
    .emp-shift-table td { padding: 4px 8px; vertical-align: middle; }
    .emp-shift-table input, .emp-shift-table select { width: 100%; height: 38px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; color: #0f172a; background: #fff; outline: none; }
    .emp-shift-table input:focus, .emp-shift-table select:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .emp-shift-total { font-size: 14px; color: #334155; }
    .emp-shift-del { width: 30px; height: 30px; border: none; background: transparent; color: #94a3b8; cursor: pointer; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; }
    .emp-shift-del:hover { background: #fef2f2; color: #dc2626; }
    .emp-shift-add { display: inline-flex; align-items: center; gap: 6px; border: none; background: transparent; color: var(--app-primary); font-size: 14px; font-weight: 600; cursor: pointer; padding: 10px 0 0; }
    .emp-shift-add span { font-size: 18px; line-height: 1; }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const SHIFT_URL = "{{ route('admin.employee-setup.shifts.store') }}";
    const modal = document.getElementById('empShiftModal');
    const rows = document.getElementById('empShiftRows');
    const tpl = document.getElementById('empShiftRowTpl');

    function timeToMin(t) { const p = t.split(':'); return (+p[0]) * 60 + (+p[1]); }

    function addRow() {
        const node = tpl.content.firstElementChild.cloneNode(true);
        rows.appendChild(node);
        empShiftCalc(node.querySelector('.emp-shift-start'));
        toggleDel();
    }

    function toggleDel() {
        const rs = rows.querySelectorAll('.emp-shift-row');
        rs.forEach(function (r) {
            const d = r.querySelector('.emp-shift-del');
            if (d) d.style.display = rs.length > 1 ? 'inline-flex' : 'none';
        });
    }

    window.empShiftCalc = function (el) {
        const row = el.closest('.emp-shift-row');
        let diff = timeToMin(row.querySelector('.emp-shift-end').value) - timeToMin(row.querySelector('.emp-shift-start').value);
        if (diff <= 0) diff += 24 * 60;
        row.querySelector('.emp-shift-total').textContent = (Math.round(diff / 60 * 100) / 100) + 'h';
    };

    window.empShiftOpen = function () {
        rows.innerHTML = '';
        addRow();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.empShiftClose = function () {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.empShiftAddRow = function () { addRow(); };

    window.empShiftRemoveRow = function (btn) {
        const r = btn.closest('.emp-shift-row');
        if (r) r.remove();
        toggleDel();
    };

    window.empShiftToggleList = function () {
        const ex = document.getElementById('empShiftExisting');
        if (ex) ex.style.display = ex.style.display === 'none' ? 'block' : 'none';
    };

    window.empShiftSave = function () {
        const rs = rows.querySelectorAll('.emp-shift-row');
        const shifts = [];
        let invalid = false;
        rs.forEach(function (r) {
            const name = r.querySelector('.emp-shift-name').value.trim();
            const start = r.querySelector('.emp-shift-start').value;
            const end = r.querySelector('.emp-shift-end').value;
            if (!name) { invalid = true; return; }
            shifts.push({ name: name, start_time: start, end_time: end });
        });
        if (invalid || shifts.length === 0) { appToast('Vui lòng nhập tên cho tất cả ca', false); return; }

        const btn = document.getElementById('empShiftSaveBtn');
        btn.disabled = true;
        fetch(SHIFT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ shifts: shifts })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) {
                appToast(r.d.message || 'Đã thêm ca làm việc', true);
                empShiftClose();
                setTimeout(function () { location.reload(); }, 600);
            } else {
                appToast(r.d.message || 'Có lỗi xảy ra', false);
            }
        })
        .catch(function () {
            btn.disabled = false;
            appToast('Không kết nối được máy chủ', false);
        });
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) empShiftClose();
    });
})();
</script>
{{-- ===== Modal: Xếp lịch làm việc ===== --}}
<div id="empSchedModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="empSchedClose()"></div>
    <div class="emp-modal-dialog emp-sched-dialog">
        <div class="emp-modal-head">
            <h3>Xếp lịch làm việc</h3>
            <button type="button" class="emp-modal-x" onclick="empSchedClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-sched-nav">
                <button type="button" class="emp-sched-navbtn" onclick="empSchedPrev()">‹</button>
                <button type="button" class="emp-sched-weekbtn" onclick="empSchedJumpOpen()"><span id="empSchedWeekLabel">...</span></button>
                <button type="button" class="emp-sched-navbtn" onclick="empSchedNext()">›</button>
                <input type="date" id="empSchedJump" class="emp-sched-jump" onchange="empSchedJumpTo(this.value)">
            </div>
            <div id="empSchedGrid" class="emp-sched-gridwrap"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-save" onclick="empSchedClose()">Xong</button>
        </div>
    </div>
</div>

{{-- ===== Modal con: Thêm lịch làm việc ===== --}}
<div id="empSchedAddModal" class="emp-modal" style="z-index:100001;">
    <div class="emp-modal-backdrop" onclick="empSchedAddClose()"></div>
    <div class="emp-modal-dialog" style="width:min(560px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <div>
                <h3>Thêm lịch làm việc</h3>
                <div class="emp-sched-add-sub" id="empSchedAddSub"></div>
            </div>
            <button type="button" class="emp-modal-x" onclick="empSchedAddClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-sched-add-label">Chọn nhân viên</div>
            <div class="emp-sched-search"><input type="text" placeholder="Tìm kiếm nhân viên" oninput="empSchedEmpFilter(this)"></div>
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
                <label class="emp-switch"><input type="checkbox" id="empSchedRepeat" onchange="empSchedToggleRepeat()"><span class="emp-switch-slider"></span></label>
            </div>
            <div class="emp-sched-repeat-sub">Lịch làm việc sẽ được tự động lặp lại vào các ngày trong tuần</div>

            <div id="empSchedRepeatOpts" style="display:none;">
                <div class="emp-sched-days">
                    <button type="button" data-d="1" onclick="empSchedToggleDay(this)">Thứ 2</button>
                    <button type="button" data-d="2" onclick="empSchedToggleDay(this)">Thứ 3</button>
                    <button type="button" data-d="3" onclick="empSchedToggleDay(this)">Thứ 4</button>
                    <button type="button" data-d="4" onclick="empSchedToggleDay(this)">Thứ 5</button>
                    <button type="button" data-d="5" onclick="empSchedToggleDay(this)">Thứ 6</button>
                    <button type="button" data-d="6" onclick="empSchedToggleDay(this)">Thứ 7</button>
                    <button type="button" data-d="7" onclick="empSchedToggleDay(this)">Chủ nhật</button>
                    <a class="emp-sched-allday" onclick="empSchedSelectAllDays()">Chọn tất cả</a>
                </div>
                <div class="emp-sched-end-row">
                    <label>Kết thúc</label>
                    <input type="date" id="empSchedEnd">
                    <label class="emp-sched-holiday"><input type="checkbox" id="empSchedHoliday"> Làm việc cả ngày lễ tết</label>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="empSchedAddClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empSchedAddSaveBtn" onclick="empSchedAddSave()">Lưu</button>
        </div>
    </div>
</div>

<style>
    .emp-sched-dialog { width: min(1100px, calc(100vw - 32px)); }
   .emp-sched-nav { display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 14px; }
    .emp-sched-navbtn { width: 32px; height: 32px; border: 1px solid #e2e8f0; border-radius: 7px; background: #fff; color: #334155; font-size: 18px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .emp-sched-navbtn:hover { background: #f8fafc; }
    .emp-sched-weekbtn { height: 32px; padding: 0 16px; border: 1px solid #e2e8f0; border-radius: 7px; background: #fff; color: #0f172a; font-size: 14px; font-weight: 600; cursor: pointer; }
    .emp-sched-weekbtn:hover { background: #f8fafc; }
    .emp-sched-jump { position: fixed; left: -9999px; top: 0; opacity: 0; width: 1px; height: 1px; }

    .emp-sched-gridwrap { overflow-x: auto; }
    .emp-sched-table { width: 100%; border-collapse: collapse; min-width: 820px; }
    .emp-sched-table th { padding: 8px; border: 1px solid #eef2f7; background: #f8fafc; font-size: 13px; font-weight: 700; color: #334155; text-align: center; }
    .emp-sched-table th.emp-sched-corner { text-align: left; width: 150px; }
    .emp-sched-dayname { color: #64748b; font-weight: 600; }
    .emp-sched-daynum { display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; border-radius: 999px; margin-left: 2px; }
    .emp-sched-daynum.today { background: var(--app-primary); color: #fff; }
    .emp-sched-shift { border: 1px solid #eef2f7; padding: 10px; vertical-align: top; width: 150px; }
    .emp-sched-shift-name { font-size: 14px; font-weight: 700; color: #0f172a; }
    .emp-sched-shift-time { font-size: 12px; color: #64748b; margin-top: 2px; }
    .emp-sched-cell { border: 1px solid #eef2f7; padding: 6px; vertical-align: top; height: 70px; cursor: pointer; }
    .emp-sched-cell:hover { background: #f8fbff; }
    .emp-sched-chip { display: inline-flex; align-items: center; gap: 4px; background: var(--app-primary-soft); color: var(--app-primary); border-radius: 6px; padding: 3px 7px; font-size: 13px; font-weight: 600; margin: 0 4px 4px 0; }
    .emp-sched-chip-x { border: none; background: transparent; color: var(--app-primary); cursor: pointer; font-size: 15px; line-height: 1; padding: 0; }
    .emp-sched-add-hint { display: none; color: var(--app-primary); font-size: 13px; font-weight: 600; }
    .emp-sched-cell:hover .emp-sched-add-hint { display: inline; }
    .emp-sched-empty { text-align: center; color: #94a3b8; padding: 24px; border: 1px solid #eef2f7; }

    .emp-sched-add-sub { font-size: 13px; color: #64748b; margin-top: 3px; }
    .emp-sched-add-label { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px; }
    .emp-sched-search input { width: 100%; height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; outline: none; margin-bottom: 10px; }
    .emp-sched-search input:focus { border-color: var(--app-primary); }
    .emp-sched-emplist { max-height: 220px; overflow-y: auto; border: 1px solid #eef2f7; border-radius: 8px; padding: 6px; }
    .emp-sched-emp { display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 6px; cursor: pointer; }
    .emp-sched-emp:hover { background: #f8fafc; }
    .emp-sched-emp input { width: 16px; height: 16px; accent-color: var(--app-primary); }
    .emp-sched-emp-info { display: flex; flex-direction: column; }
    .emp-sched-emp-name { font-size: 14px; color: #0f172a; }
    .emp-sched-emp-code { font-size: 12px; color: #94a3b8; }
    .emp-sched-emp-empty { text-align: center; color: #94a3b8; padding: 16px; font-size: 13px; }

    .emp-sched-repeat-row { display: flex; align-items: center; justify-content: space-between; margin-top: 16px; font-size: 14px; font-weight: 600; color: #0f172a; }
    .emp-sched-repeat-sub { font-size: 13px; color: #64748b; margin-top: 2px; }
    .emp-switch { position: relative; display: inline-block; width: 42px; height: 24px; flex-shrink: 0; }
    .emp-switch input { opacity: 0; width: 0; height: 0; }
    .emp-switch-slider { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; transition: .2s; cursor: pointer; }
    .emp-switch-slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; }
    .emp-switch input:checked + .emp-switch-slider { background: var(--app-primary); }
    .emp-switch input:checked + .emp-switch-slider::before { transform: translateX(18px); }

    .emp-sched-days { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 14px; }
    .emp-sched-days button { height: 32px; padding: 0 12px; border: 1px solid #d8e0ea; border-radius: 7px; background: #fff; color: #334155; font-size: 13px; font-weight: 600; cursor: pointer; }
    .emp-sched-days button.on { background: var(--app-primary); border-color: var(--app-primary); color: #fff; }
    .emp-sched-allday { color: var(--app-primary); font-size: 13px; font-weight: 600; cursor: pointer; margin-left: 4px; }
    .emp-sched-end-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 14px; }
    .emp-sched-end-row label { font-size: 14px; color: #334155; }
    .emp-sched-end-row input[type="date"] { height: 36px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; }
    .emp-sched-holiday { display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
    .emp-sched-holiday input { width: 16px; height: 16px; accent-color: var(--app-primary); }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const DATA_URL = "{{ route('admin.employee-setup.schedule.data') }}";
    const STORE_URL = "{{ route('admin.employee-setup.schedule.store') }}";
    const DESTROY_URL = "{{ url('admin/employee-setup/schedule') }}";

    const modal = document.getElementById('empSchedModal');
    const addModal = document.getElementById('empSchedAddModal');
    let weekStart = null, lastData = null, curShift = null, curDate = null;

    function escapeHtml(s) { return (s || '').replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function shiftWeek(ws, days) {
        const dt = new Date(ws + 'T00:00:00');
        dt.setDate(dt.getDate() + days);
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + d;
    }
    function dateLabel(date) {
        const dt = new Date(date + 'T00:00:00');
        const iso = dt.getDay() === 0 ? 7 : dt.getDay();
        const wd = iso === 7 ? 'Chủ nhật' : 'Thứ ' + (iso + 1);
        return wd + ', ' + String(dt.getDate()).padStart(2, '0') + '/' + String(dt.getMonth() + 1).padStart(2, '0') + '/' + dt.getFullYear();
    }

    function fetchWeek(ws) {
        fetch(DATA_URL + (ws ? ('?week_start=' + ws) : ''), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { lastData = d; weekStart = d.week_start; renderGrid(d); })
            .catch(function () { appToast('Không tải được lịch', false); });
    }

    function renderGrid(data) {
        document.getElementById('empSchedWeekLabel').textContent = data.week_label;
        let html = '<table class="emp-sched-table"><thead><tr><th class="emp-sched-corner">Ca làm việc</th>';
        data.days.forEach(function (d) {
            html += '<th><span class="emp-sched-dayname">' + d.label + '</span> <span class="emp-sched-daynum' + (d.today ? ' today' : '') + '">' + d.day + '</span></th>';
        });
        html += '</tr></thead><tbody>';
        if (!data.shifts.length) {
            html += '<tr><td colspan="8" class="emp-sched-empty">Chưa có ca làm việc — hãy tạo ca trước nhé.</td></tr>';
        } else {
            data.shifts.forEach(function (s) {
                html += '<tr><td class="emp-sched-shift"><div class="emp-sched-shift-name">' + escapeHtml(s.name) + '</div><div class="emp-sched-shift-time">' + s.start + ' - ' + s.end + '</div></td>';
                data.days.forEach(function (d) {
                    const arr = (data.cells && data.cells[s.id + '_' + d.date]) || [];
                    let cell = '<td class="emp-sched-cell" onclick="empSchedOpenAdd(' + s.id + ',\'' + d.date + '\')">';
                    arr.forEach(function (a) {
                        cell += '<span class="emp-sched-chip">' + escapeHtml(a.name) + '<button type="button" class="emp-sched-chip-x" onclick="event.stopPropagation(); empSchedRemove(' + a.id + ')">×</button></span>';
                    });
                    cell += '<span class="emp-sched-add-hint">+ Thêm nhân viên</span></td>';
                    html += cell;
                });
                html += '</tr>';
            });
        }
        html += '</tbody></table>';
        document.getElementById('empSchedGrid').innerHTML = html;
    }

    window.empSchedOpen = function () { modal.classList.add('open'); document.body.style.overflow = 'hidden'; fetchWeek(null); };
    window.empSchedClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };
    window.empSchedPrev = function () { fetchWeek(shiftWeek(weekStart, -7)); };
    window.empSchedNext = function () { fetchWeek(shiftWeek(weekStart, 7)); };
    window.empSchedJumpOpen = function () { const j = document.getElementById('empSchedJump'); if (j.showPicker) j.showPicker(); else j.focus(); };
    window.empSchedJumpTo = function (v) { if (v) fetchWeek(v); };

    window.empSchedOpenAdd = function (shiftId, date) {
        curShift = shiftId; curDate = date;
        const s = lastData.shifts.find(function (x) { return x.id === shiftId; });
        document.getElementById('empSchedAddSub').textContent = (s ? s.name + ' (' + s.start + ' - ' + s.end + ')' : '') + ' | ' + dateLabel(date);

        const assigned = ((lastData.cells && lastData.cells[shiftId + '_' + date]) || []).map(function (a) { return String(a.employee_id); });
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp-cb').forEach(function (cb) { cb.checked = assigned.indexOf(cb.value) !== -1; });
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp').forEach(function (l) { l.style.display = ''; });
        const si = addModal.querySelector('.emp-sched-search input'); if (si) si.value = '';

        document.getElementById('empSchedRepeat').checked = false;
        document.getElementById('empSchedRepeatOpts').style.display = 'none';
        document.getElementById('empSchedEnd').value = '';
        document.getElementById('empSchedHoliday').checked = false;
        const iso = (function () { const dt = new Date(date + 'T00:00:00'); return dt.getDay() === 0 ? 7 : dt.getDay(); })();
        document.querySelectorAll('.emp-sched-days button').forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-d') == iso); });

        addModal.classList.add('open');
    };
    window.empSchedAddClose = function () { addModal.classList.remove('open'); };
    window.empSchedToggleRepeat = function () { document.getElementById('empSchedRepeatOpts').style.display = document.getElementById('empSchedRepeat').checked ? 'block' : 'none'; };
    window.empSchedToggleDay = function (b) { b.classList.toggle('on'); };
    window.empSchedSelectAllDays = function () { document.querySelectorAll('.emp-sched-days button').forEach(function (b) { b.classList.add('on'); }); };
    window.empSchedEmpFilter = function (input) {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp').forEach(function (l) {
            l.style.display = (l.getAttribute('data-search') || '').indexOf(q) !== -1 ? '' : 'none';
        });
    };

    window.empSchedAddSave = function () {
        const ids = [];
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp-cb:checked').forEach(function (cb) { ids.push(+cb.value); });
        const repeat = document.getElementById('empSchedRepeat').checked;
        const weekdays = [];
        if (repeat) document.querySelectorAll('.emp-sched-days button.on').forEach(function (b) { weekdays.push(+b.getAttribute('data-d')); });
        const endDate = document.getElementById('empSchedEnd').value || null;

        const btn = document.getElementById('empSchedAddSaveBtn'); btn.disabled = true;
        fetch(STORE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ shift_id: curShift, date: curDate, employee_ids: ids, repeat: repeat, weekdays: weekdays, end_date: endDate })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); empSchedAddClose(); fetchWeek(weekStart); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.empSchedRemove = function (id) {
        fetch(DESTROY_URL + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (d.ok) fetchWeek(weekStart); })
            .catch(function () { appToast('Không xóa được', false); });
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (addModal.classList.contains('open')) empSchedAddClose();
            else if (modal.classList.contains('open')) empSchedClose();
        }
    });
})();
</script>
{{-- ===== Modal: Hình thức chấm công ===== --}}
<div id="empAttModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="empAttClose()"></div>
    <div class="emp-modal-dialog" style="width:min(680px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Hình thức chấm công</h3>
            <button type="button" class="emp-modal-x" onclick="empAttClose()">&times;</button>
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
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 1</span> Kiểm tra địa chỉ cho phép chấm công mỗi chi nhánh. <a href="#" onclick="event.preventDefault()">Xem tại đây</a></div>
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 2</span> Chọn tính năng mà nhân viên được phép sử dụng</div>
                    <div class="emp-att-subchecks">
                        <label class="emp-att-sub"><input type="checkbox" id="attZaloAtt" {{ $attendance && $attendance->zalo_allow_attendance ? 'checked' : '' }}> Bảng chấm công</label>
                        <label class="emp-att-sub"><input type="checkbox" id="attZaloSalary" {{ $attendance && $attendance->zalo_allow_salary ? 'checked' : '' }}> Bảng lương</label>
                    </div>
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 3</span> Chia sẻ đường dẫn vào Zalo Mini App cho nhân viên. <a href="#" onclick="event.preventDefault(); appToast('Đã sao chép đường dẫn (demo)', true)">Chia sẻ ngay</a></div>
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
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 1</span> Tải phần mềm kết nối của KiotViet. <a href="#" onclick="event.preventDefault()">Tải về</a></div>
                    <div class="emp-att-step"><span class="emp-att-stepno">Bước 2</span> Kết nối máy chấm công của bạn vào phần mềm. <a href="#" onclick="event.preventDefault()">Xem hướng dẫn</a></div>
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
            <button type="button" class="emp-btn-save" id="empAttSaveBtn" onclick="empAttSave()">Lưu</button>
        </div>
    </div>
</div>

<style>
    .emp-att-option { padding: 14px 0; border-bottom: 1px solid #f1f5f9; }
    .emp-att-option:last-child { border-bottom: none; }
    .emp-att-main { display: flex; align-items: flex-start; gap: 12px; cursor: pointer; }
    .emp-att-main > input { width: 18px; height: 18px; margin-top: 2px; flex-shrink: 0; accent-color: var(--app-primary); }
    .emp-att-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .emp-att-desc { font-size: 13px; color: #64748b; margin-top: 3px; }
    .emp-att-steps { padding-left: 30px; margin-top: 10px; }
    .emp-att-step { font-size: 13px; color: #475569; margin-bottom: 8px; }
    .emp-att-step a { color: var(--app-primary); font-weight: 600; }
    .emp-att-stepno { color: var(--app-primary); font-weight: 700; margin-right: 6px; }
    .emp-att-subchecks { display: flex; gap: 28px; margin: 6px 0 10px; flex-wrap: wrap; }
    .emp-att-sub { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: #334155; cursor: pointer; }
    .emp-att-sub input { width: 16px; height: 16px; accent-color: var(--app-primary); }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const ATT_URL = "{{ route('admin.employee-setup.attendance.store') }}";
    const modal = document.getElementById('empAttModal');

    window.empAttOpen = function () { modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.empAttClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.empAttSave = function () {
        const payload = {
            zalo_enabled: document.getElementById('attZalo').checked,
            zalo_allow_attendance: document.getElementById('attZaloAtt').checked,
            zalo_allow_salary: document.getElementById('attZaloSalary').checked,
            fingerprint_enabled: document.getElementById('attFinger').checked,
            auto_enabled: document.getElementById('attAuto').checked,
        };
        const btn = document.getElementById('empAttSaveBtn'); btn.disabled = true;
        fetch(ATT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); empAttClose(); setTimeout(function () { location.reload(); }, 600); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) empAttClose(); });
})();
</script>
{{-- ===== Modal: Thiết lập lương ===== --}}
<div id="empSalaryModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="empSalaryClose()"></div>
    <div class="emp-modal-dialog" style="width:min(1080px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Thiết lập lương</h3>
            <button type="button" class="emp-modal-x" onclick="empSalaryClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-sal-toolbar">
                <span class="emp-sal-hint">Nhập mức lương cho từng nhân viên. Để trống Lương chính = chưa thiết lập.</span>
                <div class="emp-sal-bulk">
                    <span>Áp dụng loại lương:</span>
                    <select id="empSalBulkType" onchange="empSalBulkApply(this.value)">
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
                            <th style="width:170px;">Loại lương</th>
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
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-main" oninput="empSalFmt(this)" value="{{ $sal && $sal->main_salary > 0 ? number_format($sal->main_salary, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-ot" oninput="empSalFmt(this)" value="{{ $sal && $sal->overtime > 0 ? number_format($sal->overtime, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-bonus" oninput="empSalFmt(this)" value="{{ $sal && $sal->bonus > 0 ? number_format($sal->bonus, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-comm" oninput="empSalFmt(this)" value="{{ $sal && $sal->commission > 0 ? number_format($sal->commission, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-allow" oninput="empSalFmt(this)" value="{{ $sal && $sal->allowance > 0 ? number_format($sal->allowance, 0, '', '.') : '' }}"></td>
                                <td><input type="text" inputmode="numeric" class="emp-sal-money emp-sal-ded" oninput="empSalFmt(this)" value="{{ $sal && $sal->deduction > 0 ? number_format($sal->deduction, 0, '', '.') : '' }}"></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="emp-sal-empty">Chưa có nhân viên nào. Hãy thêm nhân viên trước nhé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="empSalaryClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="empSalSaveBtn" onclick="empSalarySave()">Lưu</button>
        </div>
    </div>
</div>

<style>
    .emp-sal-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; flex-wrap: wrap; }
    .emp-sal-hint { font-size: 13px; color: #64748b; }
    .emp-sal-bulk { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #334155; }
    .emp-sal-bulk select { height: 34px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; background: #fff; }
    .emp-sal-wrap { overflow-x: auto; border: 1px solid #eef2f7; border-radius: 8px; }
    .emp-sal-table { width: 100%; border-collapse: collapse; min-width: 900px; }
    .emp-sal-table th { position: sticky; top: 0; background: #f8fafc; padding: 10px 8px; font-size: 13px; font-weight: 700; color: #334155; text-align: right; white-space: nowrap; border-bottom: 1px solid #eef2f7; }
    .emp-sal-table th:first-child, .emp-sal-table th:nth-child(2) { text-align: left; }
    .emp-sal-table td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .emp-sal-sticky { position: sticky; left: 0; background: #fff; z-index: 1; min-width: 160px; }
    .emp-sal-table th.emp-sal-sticky { z-index: 2; background: #f8fafc; }
    .emp-sal-name { font-size: 14px; font-weight: 600; color: #0f172a; }
    .emp-sal-code { font-size: 12px; color: #94a3b8; }
    .emp-sal-type { width: 100%; height: 36px; padding: 0 8px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; background: #fff; outline: none; }
    .emp-sal-money { width: 110px; height: 36px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; text-align: right; outline: none; }
    .emp-sal-money:focus, .emp-sal-type:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .emp-sal-empty { text-align: center; color: #94a3b8; padding: 24px; }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const SAL_URL = "{{ route('admin.employee-setup.salaries.store') }}";
    const modal = document.getElementById('empSalaryModal');

    window.empSalaryOpen = function () { modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.empSalaryClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.empSalFmt = function (input) {
        const v = input.value.replace(/\D/g, '');
        input.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    };

    window.empSalBulkApply = function (type) {
        if (!type) return;
        document.querySelectorAll('#empSalaryModal .emp-sal-type').forEach(function (s) { s.value = type; });
    };

    function digits(el) { return parseInt((el.value || '').replace(/\D/g, ''), 10) || 0; }

    window.empSalarySave = function () {
        const rows = document.querySelectorAll('#empSalaryModal .emp-sal-row');
        const salaries = [];
        rows.forEach(function (r) {
            const main = digits(r.querySelector('.emp-sal-main'));
            if (main <= 0) return;
            salaries.push({
                employee_id: +r.getAttribute('data-id'),
                salary_type: r.querySelector('.emp-sal-type').value,
                main_salary: main,
                overtime: digits(r.querySelector('.emp-sal-ot')),
                bonus: digits(r.querySelector('.emp-sal-bonus')),
                commission: digits(r.querySelector('.emp-sal-comm')),
                allowance: digits(r.querySelector('.emp-sal-allow')),
                deduction: digits(r.querySelector('.emp-sal-ded')),
            });
        });
        if (!salaries.length) { appToast('Hãy nhập Lương chính cho ít nhất 1 nhân viên', false); return; }

        const btn = document.getElementById('empSalSaveBtn'); btn.disabled = true;
        fetch(SAL_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ salaries: salaries })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); empSalaryClose(); setTimeout(function () { location.reload(); }, 600); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) empSalaryClose(); });
})();
</script>
{{-- ===== Modal: Tạo bảng lương ===== --}}
<div id="empPayrollModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="empPayrollClose()"></div>
    <div class="emp-modal-dialog" style="width:min(460px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Tạo bảng lương</h3>
            <button type="button" class="emp-modal-x" onclick="empPayrollClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field">
                <label class="emp-pay-lbl">Ngày bắt đầu kỳ lương hàng tháng <span class="emp-pay-info" title="Ngày bắt đầu tính lương mỗi tháng">i</span></label>
                <select id="payStartDay" onchange="empPayBuildPeriods()">
                    @for($d = 1; $d <= 28; $d++)<option value="{{ $d }}" {{ $d === 1 ? 'selected' : '' }}>Ngày {{ $d }}</option>@endfor
                </select>
            </div>

            <div class="emp-field">
                <label>Kỳ hạn trả lương</label>
                <select id="payCycle" onchange="empPayCycle()">
                    <option value="monthly" selected>Hàng tháng</option>
                    <option value="custom">Tùy chọn</option>
                </select>
            </div>

            <div class="emp-field" id="payPeriodWrap">
                <label>Kỳ làm việc</label>
                <select id="payPeriod"></select>
            </div>

            <div id="payCustomWrap" style="display:none;">
                <div class="emp-pay-range">
                    <div class="emp-field"><label>Từ ngày</label><input type="date" id="payFrom"></div>
                    <div class="emp-field"><label>Đến ngày</label><input type="date" id="payTo"></div>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-save" id="empPaySaveBtn" onclick="empPayrollSave()">Tạo bảng lương</button>
        </div>
    </div>
</div>

<style>
    #empPayrollModal .emp-field { margin-bottom: 16px; }
    #empPayrollModal select, #empPayrollModal input[type="date"] { width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; color: #0f172a; background: #fff; outline: none; }
    #empPayrollModal select:focus, #empPayrollModal input[type="date"]:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .emp-pay-lbl { display: flex; align-items: center; gap: 6px; }
    .emp-pay-info { width: 16px; height: 16px; border-radius: 50%; border: 1px solid #94a3b8; color: #94a3b8; font-size: 11px; font-style: italic; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; cursor: help; }
    .emp-pay-range { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const PAY_URL = "{{ route('admin.employee-setup.payroll.store') }}";
    const modal = document.getElementById('empPayrollModal');

    function pad(n) { return String(n).padStart(2, '0'); }
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function vn(d) { return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear(); }

    window.empPayBuildPeriods = function () {
        const startDay = +document.getElementById('payStartDay').value;
        const now = new Date();
        let html = '';
        for (let off = -3; off <= 6; off++) {
            const start = new Date(now.getFullYear(), now.getMonth() + off, startDay);
            const end = new Date(now.getFullYear(), now.getMonth() + off + 1, startDay);
            end.setDate(end.getDate() - 1);
            html += '<option value="' + iso(start) + '|' + iso(end) + '"' + (off === 0 ? ' selected' : '') + '>' + vn(start) + ' - ' + vn(end) + '</option>';
        }
        document.getElementById('payPeriod').innerHTML = html;
    };

    window.empPayCycle = function () {
        const v = document.getElementById('payCycle').value;
        document.getElementById('payPeriodWrap').style.display = v === 'monthly' ? '' : 'none';
        document.getElementById('payCustomWrap').style.display = v === 'custom' ? 'block' : 'none';
    };

    window.empPayrollOpen = function () {
        document.getElementById('payStartDay').value = '1';
        document.getElementById('payCycle').value = 'monthly';
        document.getElementById('payFrom').value = '';
        document.getElementById('payTo').value = '';
        empPayBuildPeriods();
        empPayCycle();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.empPayrollClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.empPayrollSave = function () {
        const cycle = document.getElementById('payCycle').value;
        let periodStart, periodEnd;
        if (cycle === 'monthly') {
            const parts = (document.getElementById('payPeriod').value || '').split('|');
            periodStart = parts[0]; periodEnd = parts[1];
            if (!periodStart || !periodEnd) { appToast('Hãy chọn kỳ làm việc', false); return; }
        } else {
            periodStart = document.getElementById('payFrom').value;
            periodEnd = document.getElementById('payTo').value;
            if (!periodStart || !periodEnd) { appToast('Hãy chọn đủ Từ ngày / Đến ngày', false); return; }
        }

        const btn = document.getElementById('empPaySaveBtn'); btn.disabled = true;
        fetch(PAY_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ start_day: +document.getElementById('payStartDay').value, pay_cycle: cycle, period_start: periodStart, period_end: periodEnd })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã tạo bảng lương', true); empPayrollClose(); setTimeout(function () { location.reload(); }, 600); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) empPayrollClose(); });
})();
</script>
@endsection