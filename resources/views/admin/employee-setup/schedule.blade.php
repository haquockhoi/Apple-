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
                    <input type="text" id="lvSearch" placeholder="Tìm kiếm nhân viên" oninput="lvSearchInput()" onfocus="lvSearchFocus()">
                    <div class="lv-search-list" id="lvSearchList"></div>
                </div>

                <div class="lv-week-nav" id="lvWeekNav">
                    <button type="button" class="lv-nav-btn" onclick="lvWeek(-7)">‹</button>
                    <button type="button" class="lv-week-label" id="lvWeekLabel" onclick="lvToggleCalendar()">Đang tải...</button>
                    <button type="button" class="lv-nav-btn" onclick="lvWeek(7)">›</button>
                    <button type="button" class="lv-this-week" onclick="lvThisWeek()">Tuần này</button>
                    <div class="lv-calendar" id="lvCalendar"></div>
                </div>

                <select id="lvViewMode" class="lv-view-select" onchange="lvRender()">
                    <option value="employee">Xem theo nhân viên</option>
                    <option value="shift">Xem theo ca</option>
                </select>

                <button type="button" class="sl-add-btn" onclick="lvImport()">Import</button>
                <input type="file" id="lvImportFile" accept=".csv" hidden onchange="lvImportFile(event)">
                <button type="button" class="sl-add-btn" onclick="lvExport()">Xuất file</button>
            </div>

            <div class="lv-grid-wrap">
                <table class="lv-grid" id="lvGrid"></table>
            </div>
        </section>
    </div>
</div>

{{-- ===== Modal: Gán nhân viên / Gán ca ===== --}}
<div id="lvModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="lvModalClose()"></div>
    <div class="emp-modal-dialog" style="width:min(420px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <div>
                <h3 id="lvModalTitle">Gán nhân viên</h3>
                <div class="lv-modal-subtitle" id="lvModalSubtitle"></div>
            </div>
            <button type="button" class="emp-modal-x" onclick="lvModalClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field" style="margin-bottom:10px;">
                <input type="text" id="lvModalSearch" placeholder="Tìm theo tên hoặc mã..." oninput="lvModalRenderList()">
            </div>
            <div class="lv-modal-list" id="lvModalList"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="lvModalClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="lvModalSaveBtn" onclick="lvModalSave()">Lưu</button>
        </div>
    </div>
</div>

<style>
    .emp-setup-page { width: 100%; max-width: 1360px; margin: 0 auto; }
    body:has(.emp-setup-page) .kiot-topbar,
    body:has(.emp-setup-page) .kiot-navbar,
    main.kiot-admin-main:has(.emp-setup-page) {
        max-width: none !important;
        padding-left: 120px !important;
        padding-right: 120px !important;
    }
    .emp-setup-head { margin-bottom: 10px; }
    .emp-setup-head h1 { margin: 0; font-size: 20px; font-weight: 800; color: #0f172a; }
    .emp-setup-layout { display: grid; grid-template-columns: 220px minmax(0, 1fr); background: #fff; border: 1px solid var(--kiot-border, #d6e1ef); border-radius: 8px; overflow: hidden; min-height: calc(100vh - 190px); }
    .emp-setup-sidebar { border-right: 1px solid #eef2f7; padding: 16px 0; }
    .emp-side-group { padding: 0 18px; margin: 16px 0 4px; color: #94a3b8; font-size: 13px; font-weight: 700; }
    .emp-side-group:first-child { margin-top: 0; }
    .emp-side-item { display: flex; align-items: center; gap: 11px; height: 44px; padding: 0 18px; color: #334155; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; }
    .emp-side-item:hover { background: #f8fafc; }
    .emp-side-item.active { background: var(--app-primary-soft); color: var(--app-primary); }
    .emp-side-ic { width: 18px; height: 18px; flex-shrink: 0; color: #94a3b8; display: inline-flex; }
    .emp-side-item.active .emp-side-ic { color: var(--app-primary); }
    .emp-setup-main { padding: 22px 26px; }

    .sl-head { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
    .sl-back { width: 30px; height: 30px; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; color: #334155; text-decoration: none; }
    .sl-back:hover { background: #f1f5f9; }
    .sl-title { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; flex: 1; }
    .sl-add-btn { height: 38px; padding: 0 16px; border: 1px solid var(--app-primary); border-radius: 7px; background: #fff; color: var(--app-primary); font-size: 14px; font-weight: 700; cursor: pointer; }
    .sl-add-btn:hover { background: var(--app-primary-soft); }

    .emp-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 20px; }
    .emp-modal.open { display: flex; }
    .emp-modal-backdrop { position: absolute; inset: 0; background: rgba(15,23,42,.55); }
    .emp-modal-dialog { position: relative; z-index: 1; max-height: calc(100vh - 80px); background: #fff; border-radius: 12px; box-shadow: 0 24px 60px rgba(15,23,42,.3); display: flex; flex-direction: column; overflow: hidden; }
    .emp-modal-head { display: flex; align-items: flex-start; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
    .emp-modal-head h3 { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; }
    .emp-modal-x { width: 30px; height: 30px; border: none; background: transparent; font-size: 24px; line-height: 1; color: #94a3b8; cursor: pointer; border-radius: 6px; }
    .emp-modal-x:hover { background: #f1f5f9; }
    .emp-modal-body { padding: 18px 20px; overflow-y: auto; }
    .emp-modal-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 13px 20px; border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .emp-field input[type="text"] { height: 38px; width: 100%; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; outline: none; box-sizing: border-box; }
    .emp-field input[type="text"]:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .emp-btn-cancel { height: 38px; padding: 0 18px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; font-size: 14px; font-weight: 700; cursor: pointer; }
    .emp-btn-cancel:hover { background: #f1f5f9; }
    .emp-btn-save { height: 38px; padding: 0 22px; border: 1px solid var(--app-primary); border-radius: 8px; background: var(--app-primary); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; }
    .emp-btn-save:hover { background: var(--app-primary-dark); }
    .emp-btn-save:disabled { opacity: .6; cursor: not-allowed; }
    .lv-modal-subtitle { font-size: 13px; color: #94a3b8; margin-top: 2px; }

    /* ---- Toolbar ---- */
    .lv-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-bottom: 16px; }
    .lv-search { position: relative; }
    .lv-search input { height: 38px; width: 220px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; outline: none; }
    .lv-search input:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .lv-search-list { position: absolute; top: 42px; left: 0; width: 260px; max-height: 260px; overflow-y: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 12px 30px rgba(15,23,42,.12); z-index: 50; display: none; }
    .lv-search-list.open { display: block; }
    .lv-search-item { padding: 9px 14px; font-size: 14px; cursor: pointer; }
    .lv-search-item:hover { background: #f8fafc; }
    .lv-search-item b { display: block; font-weight: 600; color: #0f172a; }
    .lv-search-item span { font-size: 12px; color: #94a3b8; }

    .lv-week-nav { display: flex; align-items: center; gap: 4px; position: relative; }
    .lv-nav-btn { width: 30px; height: 34px; border: 1px solid #cbd5e1; background: #fff; border-radius: 7px; font-size: 16px; cursor: pointer; color: #334155; }
    .lv-nav-btn:hover { background: #f1f5f9; }
    .lv-week-label { height: 34px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: 14px; font-weight: 600; color: #334155; cursor: pointer; white-space: nowrap; }
    .lv-week-label:hover { background: #f1f5f9; }
    .lv-this-week { height: 34px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; font-size: 14px; font-weight: 600; color: #334155; cursor: pointer; margin-left: 4px; }
    .lv-this-week:hover { background: #f1f5f9; }

    .lv-calendar { display: none; position: absolute; top: 42px; left: 0; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 16px 40px rgba(15,23,42,.15); padding: 14px; z-index: 60; width: 280px; }
    .lv-calendar.open { display: block; }
    .lv-cal-nav { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-weight: 700; color: #0f172a; font-size: 14px; }
    .lv-cal-nav button { width: 26px; height: 26px; border: none; background: #f1f5f9; border-radius: 6px; cursor: pointer; font-size: 15px; color: #334155; }
    .lv-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; text-align: center; font-size: 13px; }
    .lv-cal-grid .dow { color: #94a3b8; font-weight: 700; padding-bottom: 6px; font-size: 12px; }
    .lv-cal-grid .dow.sun { color: #ef4444; }
    .lv-cal-day { padding: 6px 0; border-radius: 6px; cursor: pointer; color: #334155; }
    .lv-cal-day:hover { background: #f1f5f9; }
    .lv-cal-day.muted { color: #cbd5e1; }
    .lv-cal-day.in-week { background: #eef2ff; }
    .lv-cal-day.edge { background: var(--app-primary); color: #fff; font-weight: 700; }

    .lv-view-select { height: 38px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; background: #fff; color: #334155; }

    /* ---- Grid ---- */
    .lv-grid-wrap { overflow-x: auto; border: 1px solid #eef2f7; border-radius: 8px; }
    .lv-grid { width: 100%; border-collapse: collapse; min-width: 980px; }
    .lv-grid th, .lv-grid td { border-bottom: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; padding: 10px 12px; vertical-align: top; }
    .lv-grid th:last-child, .lv-grid td:last-child { border-right: none; }
    .lv-grid thead th { background: #f8fafc; font-size: 13px; font-weight: 700; color: #64748b; text-align: left; white-space: nowrap; }
    .lv-grid thead th.lv-day-th { text-align: center; }
    .lv-day-num { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; font-size: 12px; margin-left: 4px; }
    .lv-day-num.today { background: var(--app-primary); color: #fff; }
    .lv-row-label { min-width: 150px; }
    .lv-row-name { font-weight: 700; color: #0f172a; font-size: 14px; }
    .lv-row-code, .lv-row-time { font-size: 12px; color: #94a3b8; margin-top: 2px; }
    .lv-cell { min-width: 130px; cursor: pointer; position: relative; }
    .lv-cell:hover { background: #f8fafc; }
    .lv-chip { display: flex; align-items: center; justify-content: space-between; gap: 6px; background: #eef2ff; color: var(--app-primary-dark, var(--app-primary)); border-radius: 6px; padding: 4px 8px; font-size: 12px; margin-bottom: 4px; }
    .lv-chip-x { cursor: pointer; color: #94a3b8; font-weight: 700; }
    .lv-chip-x:hover { color: #dc2626; }
    .lv-add-link { font-size: 12px; color: var(--app-primary); opacity: 0; }
    .lv-cell:hover .lv-add-link { opacity: 1; }
    .lv-salary-col { text-align: right; white-space: nowrap; }
    .lv-salary-col span[title] { cursor: help; color: #94a3b8; font-size: 12px; }
    .lv-salary-amount { font-weight: 700; color: #0f172a; }
    .lv-salary-empty { font-size: 12px; color: #94a3b8; }
    .lv-total-row td { background: #f8fafc; font-weight: 700; }
    .lv-empty-row td { text-align: center; color: #94a3b8; padding: 24px; }

    .lv-modal-list { border: 1px solid #e2e8f0; border-radius: 8px; max-height: 280px; overflow-y: auto; }
    .lv-modal-item { display: flex; align-items: center; gap: 10px; padding: 9px 14px; border-bottom: 1px solid #f1f5f9; cursor: pointer; font-size: 14px; }
    .lv-modal-item:last-child { border-bottom: none; }
    .lv-modal-item:hover { background: #f8fafc; }
    .lv-modal-item input { pointer-events: none; width: 16px; height: 16px; accent-color: var(--app-primary); }

    @media (max-width: 900px) {
        body:has(.emp-setup-page) .kiot-topbar,
        body:has(.emp-setup-page) .kiot-navbar,
        main.kiot-admin-main:has(.emp-setup-page) {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        .emp-setup-layout { grid-template-columns: 1fr; }
        .emp-setup-sidebar { border-right: none; border-bottom: 1px solid #eef2f7; }
    }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const DATA_URL = "{{ route('admin.employee-setup.schedule.data') }}";
    const STORE_URL = "{{ route('admin.employee-setup.schedule.store') }}";
    const DESTROY_BASE = "{{ url('admin/employee-setup/schedule') }}";

    const DOW_SHORT = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

    let weekStart = mondayOf(new Date());
    let calMonth = new Date(weekStart);
    let viewMode = 'employee';
    let searchTerm = '';
    let data = null;
    let modalCtx = null;

    const modal = document.getElementById('lvModal');

    function pad(n) { return n < 10 ? '0' + n : '' + n; }
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function addDays(d, n) { const r = new Date(d); r.setDate(r.getDate() + n); return r; }
    function mondayOf(d) { const dow = (d.getDay() + 6) % 7; return addDays(d, -dow); }
    function fmtShort(d) { return pad(d.getDate()) + '/' + pad(d.getMonth() + 1); }
    function vnd(n) { return Math.round(n).toLocaleString('vi-VN') + 'đ'; }
    function esc(s) {
        return (s ?? '').toString().replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function fetchJSON(url, opts) {
        opts = opts || {};
        opts.headers = Object.assign({ 'Accept': 'application/json' }, opts.headers || {});
        if (opts.method && opts.method !== 'GET') opts.headers['X-CSRF-TOKEN'] = CSRF;
        return fetch(url, opts).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); });
    }

    function lvLoad() {
        fetchJSON(DATA_URL + '?week_start=' + iso(weekStart)).then(function (r) {
            if (!r.ok) { if (typeof appToast === 'function') appToast('Không tải được lịch làm việc', false); return; }
            data = r.d;
            document.getElementById('lvWeekLabel').textContent = data.week_label;
            lvRenderGrid();
        });
    }

    window.lvWeek = function (delta) { weekStart = addDays(weekStart, delta); calMonth = new Date(weekStart); lvLoad(); };
    window.lvThisWeek = function () { weekStart = mondayOf(new Date()); calMonth = new Date(weekStart); lvLoad(); };

    // ----- Lịch chọn tuần -----
    window.lvToggleCalendar = function () {
        const cal = document.getElementById('lvCalendar');
        cal.classList.toggle('open');
        if (cal.classList.contains('open')) lvRenderCalendar();
    };

    function lvRenderCalendar() {
        const cal = document.getElementById('lvCalendar');
        const monthNames = ['Thg 1', 'Thg 2', 'Thg 3', 'Thg 4', 'Thg 5', 'Thg 6', 'Thg 7', 'Thg 8', 'Thg 9', 'Thg 10', 'Thg 11', 'Thg 12'];
        const y = calMonth.getFullYear(), m = calMonth.getMonth();
        const startGrid = mondayOf(new Date(y, m, 1));
        const weekEnd = addDays(weekStart, 6);

        let html = '<div class="lv-cal-nav"><button type="button" onclick="lvCalMonth(-1)">‹</button><span>' + monthNames[m] + ' ' + y + '</span><button type="button" onclick="lvCalMonth(1)">›</button></div>';
        html += '<div class="lv-cal-grid">';
        DOW_SHORT.forEach(function (d, i) { html += '<div class="dow' + (i === 6 ? ' sun' : '') + '">' + d + '</div>'; });

        for (let i = 0; i < 42; i++) {
            const d = addDays(startGrid, i);
            const inMonth = d.getMonth() === m;
            const inWeek = d >= weekStart && d <= weekEnd;
            const isEdge = iso(d) === iso(weekStart) || iso(d) === iso(weekEnd);
            let cls = 'lv-cal-day';
            if (!inMonth) cls += ' muted';
            if (inWeek) cls += ' in-week';
            if (isEdge) cls += ' edge';
            html += '<div class="' + cls + '" onclick="lvCalPick(\'' + iso(d) + '\')">' + d.getDate() + '</div>';
        }
        html += '</div>';
        cal.innerHTML = html;
    }
    window.lvCalMonth = function (delta) { calMonth.setMonth(calMonth.getMonth() + delta); lvRenderCalendar(); };
    window.lvCalPick = function (dateStr) {
        weekStart = mondayOf(new Date(dateStr + 'T00:00:00'));
        calMonth = new Date(weekStart);
        document.getElementById('lvCalendar').classList.remove('open');
        lvLoad();
    };

    document.addEventListener('click', function (e) {
        const nav = document.getElementById('lvWeekNav');
        if (nav && !nav.contains(e.target)) document.getElementById('lvCalendar').classList.remove('open');
        const sWrap = document.getElementById('lvSearchWrap');
        if (sWrap && !sWrap.contains(e.target)) document.getElementById('lvSearchList').classList.remove('open');
    });

    // ----- Tìm kiếm nhân viên -----
    window.lvSearchFocus = function () { lvRenderSearchList(); document.getElementById('lvSearchList').classList.add('open'); };
    window.lvSearchInput = function () {
        searchTerm = document.getElementById('lvSearch').value.trim().toLowerCase();
        lvRenderSearchList();
        document.getElementById('lvSearchList').classList.add('open');
        lvRenderGrid();
    };
    function lvRenderSearchList() {
        const box = document.getElementById('lvSearchList');
        if (!data) { box.innerHTML = ''; return; }
        const list = data.employees.filter(function (e) {
            return !searchTerm || e.name.toLowerCase().includes(searchTerm) || (e.code || '').toLowerCase().includes(searchTerm);
        });
        box.innerHTML = list.length
            ? list.map(function (e) { return '<div class="lv-search-item" onclick="lvSearchPick(' + e.id + ')"><b>' + esc(e.name) + '</b><span>' + esc(e.code || '') + '</span></div>'; }).join('')
            : '<div class="lv-search-item">Không tìm thấy nhân viên</div>';
    }
    window.lvSearchPick = function (employeeId) {
        const emp = data.employees.find(function (e) { return e.id === employeeId; });
        document.getElementById('lvSearch').value = emp ? emp.name : '';
        searchTerm = emp ? emp.name.toLowerCase() : '';
        document.getElementById('lvSearchList').classList.remove('open');
        if (viewMode !== 'employee') { viewMode = 'employee'; document.getElementById('lvViewMode').value = 'employee'; }
        lvRenderGrid();
    };

    // ----- Render lưới -----
    window.lvRender = function () { viewMode = document.getElementById('lvViewMode').value; lvRenderGrid(); };

    function lvRenderGrid() {
        const root = document.getElementById('lvGrid');
        if (!data) { root.innerHTML = ''; return; }
        root.innerHTML = viewMode === 'shift' ? lvBuildShiftView() : lvBuildEmployeeView();
    }

    function lvDayHeaderHtml() {
        return data.days.map(function (d) {
            return '<th class="lv-day-th">' + d.label + ' <span class="lv-day-num' + (d.today ? ' today' : '') + '">' + d.day + '</span></th>';
        }).join('');
    }

    function lvBuildShiftView() {
        let html = '<thead><tr><th class="lv-row-label">Ca làm việc</th>' + lvDayHeaderHtml() + '</tr></thead><tbody>';
        if (!data.shifts.length) {
            html += '<tr class="lv-empty-row"><td colspan="' + (data.days.length + 1) + '">Chưa có ca làm việc nào đang hoạt động.</td></tr>';
        }
        data.shifts.forEach(function (shift) {
            html += '<tr><td class="lv-row-label"><div class="lv-row-name">' + esc(shift.name) + '</div><div class="lv-row-time">' + shift.start + ' - ' + shift.end + '</div></td>';
            data.days.forEach(function (day) {
                const key = shift.id + '_' + day.date;
                const list = (data.cells[key] || []).filter(lvMatchSearchItem);
                html += '<td class="lv-cell" onclick="lvOpenShiftModal(' + shift.id + ',\'' + day.date + '\')">';
                list.forEach(function (it) { html += lvChipHtml(it.id, it.name); });
                html += '<span class="lv-add-link">+ Thêm nhân viên</span></td>';
            });
            html += '</tr>';
        });
        html += '</tbody>';
        return html;
    }

    function lvBuildEmployeeView() {
        let html = '<thead><tr><th class="lv-row-label">Nhân viên</th>' + lvDayHeaderHtml() +
            '<th class="lv-salary-col">Lương dự kiến <span title="Lương dự kiến = (Lương tháng ÷ Công chuẩn/tháng) × Tổng công đã làm trong tuần. 1 công = 8 giờ làm.">ⓘ</span></th></tr></thead><tbody>';
        html += '<tr class="lv-total-row"><td class="lv-row-label"></td>' + data.days.map(function () { return '<td></td>'; }).join('') +
            '<td class="lv-salary-col">' + vnd(data.total_expected_salary || 0) + '</td></tr>';

        const employees = data.employees.filter(function (e) {
            return !searchTerm || e.name.toLowerCase().includes(searchTerm) || (e.code || '').toLowerCase().includes(searchTerm);
        });

        if (!employees.length) {
            html += '<tr class="lv-empty-row"><td colspan="' + (data.days.length + 2) + '">Không tìm thấy nhân viên phù hợp.</td></tr>';
        }

        employees.forEach(function (emp) {
            html += '<tr><td class="lv-row-label"><div class="lv-row-name">' + esc(emp.name) + '</div><div class="lv-row-code">' + esc(emp.code || '') + '</div></td>';
            data.days.forEach(function (day) {
                html += '<td class="lv-cell" onclick="lvOpenEmployeeModal(' + emp.id + ',\'' + day.date + '\')">';
                data.shifts.forEach(function (shift) {
                    const found = (data.cells[shift.id + '_' + day.date] || []).find(function (it) { return it.employee_id === emp.id; });
                    if (found) html += lvChipHtml(found.id, shift.name);
                });
                html += '<span class="lv-add-link">+ Thêm ca</span></td>';
            });
            html += '<td class="lv-salary-col">' + (emp.salary_configured
                ? '<div class="lv-salary-amount">' + vnd(emp.expected_salary) + '</div>'
                : '<div class="lv-salary-empty">Chưa thiết lập lương</div>') + '</td></tr>';
        });
        html += '</tbody>';
        return html;
    }

    function lvChipHtml(scheduleId, label) {
        return '<div class="lv-chip" onclick="event.stopPropagation()"><span>' + esc(label) + '</span><span class="lv-chip-x" onclick="lvRemoveSchedule(' + scheduleId + ')" title="Gỡ khỏi ca">&times;</span></div>';
    }

    function lvMatchSearchItem(it) {
        return !searchTerm || (it.name || '').toLowerCase().includes(searchTerm);
    }

    window.lvRemoveSchedule = function (scheduleId) {
        fetchJSON(DESTROY_BASE + '/' + scheduleId, { method: 'DELETE' }).then(function (r) {
            if (r.ok && r.d.ok) { if (typeof appToast === 'function') appToast('Đã gỡ khỏi ca', true); lvLoad(); }
            else if (typeof appToast === 'function') appToast('Không gỡ được, thử lại sau', false);
        });
    };

    // ----- Modal -----
    function lvDateLabel(date) {
        const d = data.days.find(function (x) { return x.date === date; });
        return d ? d.label + ' ' + fmtShort(new Date(date + 'T00:00:00')) : date;
    }

    window.lvOpenShiftModal = function (shiftId, date) {
        const shift = data.shifts.find(function (s) { return s.id === shiftId; });
        const list = data.cells[shiftId + '_' + date] || [];
        modalCtx = { type: 'shift', shiftId: shiftId, date: date, selected: new Set(list.map(function (it) { return it.employee_id; })) };
        document.getElementById('lvModalTitle').textContent = 'Gán nhân viên';
        document.getElementById('lvModalSubtitle').textContent = (shift ? shift.name : '') + ' · ' + lvDateLabel(date);
        document.getElementById('lvModalSearch').value = '';
        lvModalRenderList();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.lvOpenEmployeeModal = function (employeeId, date) {
        const emp = data.employees.find(function (e) { return e.id === employeeId; });
        const selected = new Set();
        data.shifts.forEach(function (s) {
            const list = data.cells[s.id + '_' + date] || [];
            if (list.some(function (it) { return it.employee_id === employeeId; })) selected.add(s.id);
        });
        modalCtx = { type: 'employee', employeeId: employeeId, date: date, selected: selected };
        document.getElementById('lvModalTitle').textContent = 'Gán ca làm việc';
        document.getElementById('lvModalSubtitle').textContent = (emp ? emp.name : '') + ' · ' + lvDateLabel(date);
        document.getElementById('lvModalSearch').value = '';
        lvModalRenderList();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.lvModalRenderList = function () {
        const box = document.getElementById('lvModalList');
        const term = document.getElementById('lvModalSearch').value.trim().toLowerCase();
        let items;
        if (modalCtx.type === 'shift') {
            items = data.employees.filter(function (e) { return !term || e.name.toLowerCase().includes(term) || (e.code || '').toLowerCase().includes(term); });
        } else {
            items = data.shifts.filter(function (s) { return !term || s.name.toLowerCase().includes(term); });
        }
        if (!items.length) { box.innerHTML = '<div class="lv-search-item">Không có dữ liệu</div>'; return; }
        box.innerHTML = items.map(function (it) {
            const checked = modalCtx.selected.has(it.id) ? 'checked' : '';
            const label = modalCtx.type === 'shift'
                ? (it.code ? esc(it.code) + ' - ' : '') + esc(it.name)
                : esc(it.name) + ' (' + it.start + ' - ' + it.end + ')';
            return '<div class="lv-modal-item" onclick="lvModalToggle(' + it.id + ')"><input type="checkbox" ' + checked + '><span>' + label + '</span></div>';
        }).join('');
    };

    window.lvModalToggle = function (id) {
        if (modalCtx.selected.has(id)) modalCtx.selected.delete(id); else modalCtx.selected.add(id);
        lvModalRenderList();
    };

    window.lvModalClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; modalCtx = null; };

    window.lvModalSave = function () {
        const btn = document.getElementById('lvModalSaveBtn');
        btn.disabled = true;

        if (modalCtx.type === 'shift') {
            fetchJSON(STORE_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ shift_id: modalCtx.shiftId, date: modalCtx.date, employee_ids: Array.from(modalCtx.selected) }),
            }).then(function (r) {
                btn.disabled = false;
                if (r.ok && r.d.ok) { if (typeof appToast === 'function') appToast(r.d.message || 'Đã lưu', true); lvModalClose(); lvLoad(); }
                else if (typeof appToast === 'function') appToast((r.d && r.d.message) || 'Có lỗi xảy ra', false);
            });
            return;
        }

        // type === 'employee': chỉ gọi lại API cho những ca thực sự thay đổi
        const calls = [];
        data.shifts.forEach(function (shift) {
            const current = (data.cells[shift.id + '_' + modalCtx.date] || []).map(function (it) { return it.employee_id; });
            const want = modalCtx.selected.has(shift.id);
            const has = current.indexOf(modalCtx.employeeId) !== -1;
            if (want === has) return;

            const next = want ? current.concat([modalCtx.employeeId]) : current.filter(function (id) { return id !== modalCtx.employeeId; });
            calls.push(fetchJSON(STORE_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ shift_id: shift.id, date: modalCtx.date, employee_ids: next }),
            }));
        });

        Promise.all(calls).then(function () {
            btn.disabled = false;
            if (typeof appToast === 'function') appToast('Đã lưu lịch làm việc', true);
            lvModalClose();
            lvLoad();
        });
    };

    // ----- Import / Export -----
    window.lvExport = function () {
        if (!data) return;
        const rows = [['Ngay', 'Ca', 'TenNV', 'shift_id', 'employee_id']];
        Object.keys(data.cells).forEach(function (key) {
            const idx = key.indexOf('_');
            const shiftId = key.substring(0, idx);
            const date = key.substring(idx + 1);
            const shift = data.shifts.find(function (s) { return String(s.id) === shiftId; });
            data.cells[key].forEach(function (it) {
                rows.push([date, shift ? shift.name : shiftId, it.name, shiftId, it.employee_id]);
            });
        });
        const csv = rows.map(function (r) { return r.map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(','); }).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'lich-lam-viec_' + iso(weekStart) + '.csv';
        a.click();
        URL.revokeObjectURL(a.href);
    };

    window.lvImport = function () { document.getElementById('lvImportFile').click(); };
    window.lvImportFile = function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function () {
            const lines = String(reader.result).split(/\r?\n/).filter(Boolean);
            lines.shift();
            const groups = {};
            lines.forEach(function (line) {
                const cols = line.split(',').map(function (c) { return c.replace(/^"|"$/g, '').replace(/""/g, '"'); });
                const date = cols[0], shiftId = cols[3], employeeId = cols[4];
                if (!date || !shiftId || !employeeId) return;
                const key = date + '|' + shiftId;
                if (!groups[key]) groups[key] = new Set();
                groups[key].add(parseInt(employeeId, 10));
            });
            const calls = Object.keys(groups).map(function (key) {
                const p = key.split('|');
                return fetchJSON(STORE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ shift_id: p[1], date: p[0], employee_ids: Array.from(groups[key]) }),
                });
            });
            Promise.all(calls).then(function () {
                if (typeof appToast === 'function') appToast('Import hoàn tất', true);
                lvLoad();
            });
        };
        reader.readAsText(file, 'UTF-8');
        e.target.value = '';
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) lvModalClose(); });

    lvLoad();
})();
</script>
@endsection