@extends('layouts.admin')

@section('title', 'Lịch làm việc')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        <aside class="emp-setup-sidebar">
            <div class="emp-side-group">Thiết lập</div>
            <a href="{{ route('admin.employee-setup.index') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
                Khởi tạo
            </a>
            <a href="{{ route('admin.employee-setup.attendance-config') }}" class="emp-side-item active">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                Chấm công
            </a>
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

        <section class="emp-setup-main">
            <div class="sl-head">
                <a href="{{ route('admin.employee-setup.attendance-config') }}" class="sl-back" title="Quay lại">‹</a>
                <h2 class="sl-title">Lịch làm việc</h2>
            </div>

            <div class="lv-toolbar">
                <div class="lv-search" id="lvSearchWrap">
                    <input type="text" id="lvSearch" placeholder="Tìm kiếm nhân viên" data-ia-on-input="h_162cca5b8adc" data-ia-on-focus="h_b25457f761e4">
                    <div class="lv-search-list" id="lvSearchList"></div>
                </div>

                <div class="lv-week-nav" id="lvWeekNav">
                    <button type="button" class="lv-nav-btn" data-ia-on-click="h_c6725cfcc152">‹</button>
                    <button type="button" class="lv-week-label" id="lvWeekLabel" data-ia-on-click="h_236b9a8acacd">Đang tải...</button>
                    <button type="button" class="lv-nav-btn" data-ia-on-click="h_e99df9e5ee33">›</button>
                    <button type="button" class="lv-this-week" data-ia-on-click="h_4574620e13a4">Tuần này</button>
                    <div class="lv-calendar" id="lvCalendar"></div>
                </div>

                <select id="lvViewMode" class="lv-view-select" data-ia-on-change="h_8f70b5351463">
                    <option value="employee">Xem theo nhân viên</option>
                    <option value="shift">Xem theo ca</option>
                </select>

                <button type="button" class="sl-add-btn" data-ia-on-click="h_289fd083bc36">Import</button>
                <input type="file" id="lvImportFile" accept=".csv" hidden data-ia-on-change="h_bb39f5f15c46">
                <button type="button" class="sl-add-btn" data-ia-on-click="h_218aa7865887">Xuất file</button>
            </div>

            <div class="lv-grid-wrap">
                <table class="lv-grid" id="lvGrid"></table>
            </div>
        </section>
    </div>
</div>

{{-- ===== Modal: Gán nhân viên / Gán ca ===== --}}
<div id="lvModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_838cc39b8cf1"></div>
    <div class="emp-modal-dialog ia_s_34c8788d4a84">
        <div class="emp-modal-head">
            <div>
                <h3 id="lvModalTitle">Gán nhân viên</h3>
                <div class="lv-modal-subtitle" id="lvModalSubtitle"></div>
            </div>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_838cc39b8cf1">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field ia_s_af3fee87a1e7">
                <input type="text" id="lvModalSearch" placeholder="Tìm theo tên hoặc mã..." data-ia-on-input="h_c69d08fe2347">
            </div>
            <div class="lv-modal-list" id="lvModalList"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_838cc39b8cf1">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="lvModalSaveBtn" data-ia-on-click="h_81f4f49973c8">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/schedule/index-style-1.css') }}?v=1">

<script
    src="{{ asset('assets/admin/employee-setup/schedule/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.schedule.data'),'e2'=>route('admin.employee-setup.schedule.store'),'e3'=>url('admin/employee-setup/schedule')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection