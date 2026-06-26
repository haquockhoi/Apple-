@php $active = $active ?? ''; @endphp
<aside class="emp-setup-sidebar">
    <div class="emp-side-group">Thiết lập</div>
    <a href="{{ route('admin.employee-setup.index') }}" class="emp-side-item {{ $active === 'init' ? 'active' : '' }}">
        <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
        Khởi tạo
    </a>
    <a href="{{ route('admin.employee-setup.attendance-config') }}" class="emp-side-item {{ $active === 'attendance' ? 'active' : '' }}">
        <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
        Chấm công
    </a>
    <a href="{{ route('admin.employee-setup.salary-config') }}" class="emp-side-item {{ $active === 'salary' ? 'active' : '' }}">
        <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M14.5 9a2.5 2.5 0 0 0-2.5-1.5c-1.4 0-2.5.8-2.5 2s1.1 1.8 2.5 2 2.5.8 2.5 2-1.1 2-2.5 2A2.5 2.5 0 0 1 9.5 15M12 6v1.5M12 16.5V18"/></svg></span>
        Tính lương
    </a>
    <a href="{{ route('admin.employee-setup.workdays-config') }}" class="emp-side-item {{ $active === 'calendar' ? 'active' : '' }}">
        <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 15h2M14 15h2"/></svg></span>
        Ngày làm &amp; Nghỉ
    </a>
    <div class="emp-side-group">Tiện ích</div>
    <a href="{{ route('admin.employee-setup.zalo-config') }}" class="emp-side-item {{ $active === 'zalo' ? 'active' : '' }}">
        <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg></span>
        Zalo mini app
    </a>
   <a href="{{ route('admin.employee-setup.device-config') }}" class="emp-side-item {{ $active === 'device' ? 'active' : '' }}">
        <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 11v4M9 7.5a6 6 0 0 1 6 0M7 5a9 9 0 0 1 10 0M9 18a6 6 0 0 0 6-3M7 16a4 4 0 0 0 .5 2"/></svg></span>
        Máy chấm công
    </a>
</aside>

<style>
    .emp-setup-page { width: 100%; margin: 0; }
    body:has(.emp-setup-page) .kiot-topbar,
    body:has(.emp-setup-page) .kiot-navbar,
    main.kiot-admin-main:has(.emp-setup-page) { max-width: none !important; padding-left: 16px !important; padding-right: 16px !important; }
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

    /* Trang danh mục (list) dùng chung */
    .dl-head { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
    .dl-back { width: 30px; height: 30px; border-radius: 7px; display: inline-flex; align-items: center; justify-content: center; font-size: 22px; color: #334155; text-decoration: none; }
    .dl-back:hover { background: #f1f5f9; }
    .dl-title { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; flex: 1; }
    .dl-add-btn { height: 38px; padding: 0 16px; border: 1px solid var(--app-primary); border-radius: 7px; background: #fff; color: var(--app-primary); font-size: 14px; font-weight: 700; cursor: pointer; }
    .dl-add-btn:hover { background: var(--app-primary-soft); }
    .dl-table { width: 100%; border-collapse: collapse; }
    .dl-table th { text-align: left; font-size: 13px; font-weight: 700; color: #64748b; padding: 10px 12px; border-bottom: 1px solid #eef2f7; }
    .dl-table td { padding: 12px; font-size: 14px; color: #0f172a; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    .dl-empty { text-align: center; color: #94a3b8; padding: 24px; }
    .dl-actions { display: flex; gap: 6px; }
    .dl-icon { width: 32px; height: 32px; border: none; background: transparent; border-radius: 7px; color: var(--app-primary); cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .dl-icon:hover { background: var(--app-primary-soft); }
    .dl-del { color: #dc2626; } .dl-del:hover { background: #fef2f2; }

    /* Modal dùng chung */
    .emp-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 20px; }
    .emp-modal.open { display: flex; }
    .emp-modal-backdrop { position: absolute; inset: 0; background: rgba(15,23,42,.55); }
    .emp-modal-dialog { position: relative; z-index: 1; max-height: calc(100vh - 80px); background: #fff; border-radius: 12px; box-shadow: 0 24px 60px rgba(15,23,42,.3); display: flex; flex-direction: column; overflow: hidden; }
    .emp-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #e2e8f0; }
    .emp-modal-head h3 { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; }
    .emp-modal-x { width: 30px; height: 30px; border: none; background: transparent; font-size: 24px; line-height: 1; color: #94a3b8; cursor: pointer; border-radius: 6px; }
    .emp-modal-x:hover { background: #f1f5f9; }
    .emp-modal-body { padding: 18px 20px; overflow-y: auto; }
    .emp-modal-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 13px 20px; border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .emp-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
    .emp-field > label { font-size: 13px; color: #64748b; font-weight: 600; }
    .emp-field input[type="text"] { height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; outline: none; }
    .emp-field input[type="text"]:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .emp-btn-cancel { height: 38px; padding: 0 18px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; font-size: 14px; font-weight: 700; cursor: pointer; }
    .emp-btn-cancel:hover { background: #f1f5f9; }
    .emp-btn-save { height: 38px; padding: 0 22px; border: 1px solid var(--app-primary); border-radius: 8px; background: var(--app-primary); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; }
    .emp-btn-save:hover { background: var(--app-primary-dark); }
    .emp-btn-save:disabled { opacity: .6; cursor: not-allowed; }
    .dl-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .dl-radio { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #334155; margin: 8px 0; cursor: pointer; }
    .dl-radio input { width: 16px; height: 16px; accent-color: var(--app-primary); }
    .dl-radios-h { display: flex; gap: 20px; align-items: center; min-height: 38px; }
    .dl-block-input { width: 70px; height: 32px; padding: 0 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; margin: 0 6px; }

    @media (max-width: 900px) { .emp-setup-layout { grid-template-columns: 1fr; } .emp-setup-sidebar { border-right: none; border-bottom: 1px solid #eef2f7; } }
</style>