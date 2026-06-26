@extends('layouts.admin')

@section('title', 'Thiết lập nhân viên')

@php
    $tk = $timekeeping;
    $stdMin   = $tk->standard_minutes ?? 480;
    $stdHours = rtrim(rtrim(number_format($stdMin / 60, 1, '.', ''), '0'), '.');
    $hMax = $tk->half_day_max_minutes ?? 270;
    $hMin = $tk->half_day_min_minutes ?? 0;
@endphp

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        {{-- Sidebar --}}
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

        {{-- Main --}}
        <section class="emp-setup-main">
            <h2 class="emp-main-title">Thiết lập chấm công</h2>

            {{-- Thiết lập ca làm việc --}}
            <a href="{{ route('admin.employee-setup.shift-list') }}" class="tk-row tk-row-link">
                <div>
                    <div class="tk-row-title">Thiết lập ca làm việc</div>
                    <div class="tk-row-sub">Quản lý các ca làm việc của cửa hàng</div>
                </div>
                <div class="tk-row-right">{{ $shiftCount }} ca làm việc <span class="tk-chev">›</span></div>
            </a>

            {{-- Số giờ ngày công chuẩn --}}
            <div class="tk-block">
                <div class="tk-block-title">Số giờ của ngày công chuẩn</div>
                <div class="tk-block-sub">Thiết lập số giờ tính 1 công hay 0,5 công của loại lương Theo ngày công chuẩn</div>

                <div class="tk-line">
                    <span class="tk-line-label">Số giờ của 1 ngày công chuẩn là</span>
                    <input type="number" id="tkStdHours" class="tk-auto tk-num" min="0" step="0.5" value="{{ $stdHours }}"><span class="tk-unit">giờ</span>
                </div>

                <label class="tk-check"><input type="checkbox" id="tkHalf" class="tk-auto" onchange="tkToggleHalf()" {{ $tk && $tk->half_day_enabled ? 'checked' : '' }}> Tính nửa công nếu nhân viên làm dưới</label>
                <div id="tkHalfOpts" class="tk-indent">
                    <div class="tk-line">
                        <span class="tk-line-label">Làm tối đa</span>
                        <input type="number" id="tkHalfMaxH" class="tk-auto tk-num-s" min="0" value="{{ intdiv($hMax, 60) }}"><span class="tk-unit">giờ</span>
                        <input type="number" id="tkHalfMaxM" class="tk-auto tk-num-s" min="0" max="59" value="{{ $hMax % 60 }}"><span class="tk-unit">phút</span>
                    </div>
                    <div class="tk-line">
                        <span class="tk-line-label">Làm tối thiểu</span>
                        <input type="number" id="tkHalfMinH" class="tk-auto tk-num-s" min="0" value="{{ intdiv($hMin, 60) }}"><span class="tk-unit">giờ</span>
                        <input type="number" id="tkHalfMinM" class="tk-auto tk-num-s" min="0" max="59" value="{{ $hMin % 60 }}"><span class="tk-unit">phút</span>
                    </div>
                    <label class="tk-check tk-check-sub"><input type="checkbox" id="tkHalfLate" class="tk-auto" {{ $tk && $tk->half_day_record_late ? 'checked' : '' }}> Ghi nhận đi muộn - về sớm nếu nhân viên làm nửa công</label>
                </div>
            </div>

            {{-- Đi muộn - về sớm --}}
            <div class="tk-block">
                <div class="tk-block-title">Cài đặt đi muộn - về sớm</div>
                <div class="tk-block-sub">Cài đặt thời gian tối đa được đi muộn hoặc về sớm</div>
                <label class="tk-check"><input type="checkbox" id="tkLate" class="tk-auto" {{ !$tk || $tk->late_enabled ? 'checked' : '' }}> Tính đi muộn sau <input type="number" id="tkLateMin" class="tk-auto tk-num-s" min="0" value="{{ $tk->late_minutes ?? 0 }}"><span class="tk-unit">phút</span></label>
                <label class="tk-check"><input type="checkbox" id="tkEarly" class="tk-auto" {{ !$tk || $tk->early_enabled ? 'checked' : '' }}> Tính về sớm trước <input type="number" id="tkEarlyMin" class="tk-auto tk-num-s" min="0" value="{{ $tk->early_minutes ?? 0 }}"><span class="tk-unit">phút</span></label>
            </div>

            {{-- Làm thêm giờ --}}
            <div class="tk-block">
                <div class="tk-block-title">Cài đặt làm thêm giờ</div>
                <div class="tk-block-sub">Tính làm thêm giờ cho nhân viên khi vào ca sớm hoặc tan ca muộn</div>
                <label class="tk-check"><input type="checkbox" id="tkOtBefore" class="tk-auto" {{ !$tk || $tk->ot_before_enabled ? 'checked' : '' }}> Tính làm thêm giờ trước ca <input type="number" id="tkOtBeforeMin" class="tk-auto tk-num-s" min="0" value="{{ $tk->ot_before_minutes ?? 0 }}"><span class="tk-unit">phút</span></label>
                <label class="tk-check"><input type="checkbox" id="tkOtAfter" class="tk-auto" {{ !$tk || $tk->ot_after_enabled ? 'checked' : '' }}> Tính làm thêm giờ sau ca <input type="number" id="tkOtAfterMin" class="tk-auto tk-num-s" min="0" value="{{ $tk->ot_after_minutes ?? 0 }}"><span class="tk-unit">phút</span></label>
            </div>

            {{-- Toggles --}}
            <div class="tk-toggle-row">
                <div>
                    <div class="tk-row-title">Cho phép chấm 1 lượt Vào - Ra khi làm nhiều ca liên tục</div>
                    <div class="tk-row-sub">Ví dụ: Ca 1 (7:00 - 12:00), Ca 2 (13:00 - 18:00). Bạn chỉ cần chấm Vào ca 1, chấm Ra ca 2, hệ thống tự ghi nhận Ra ca 1 và Vào ca 2.</div>
                </div>
                <label class="emp-switch"><input type="checkbox" id="tkSingle" class="tk-auto" {{ $tk && $tk->single_inout_enabled ? 'checked' : '' }}><span class="emp-switch-slider"></span></label>
            </div>
            <div class="tk-toggle-row">
                <div>
                    <div class="tk-row-title">Tự động chấm công</div>
                    <div class="tk-row-sub">Nhân viên không phải chủ động chấm công. Hệ thống sẽ tự động chấm công thay nhân viên.</div>
                </div>
                <label class="emp-switch"><input type="checkbox" id="tkAuto" class="tk-auto" {{ $tk && $tk->auto_checkin ? 'checked' : '' }}><span class="emp-switch-slider"></span></label>
            </div>
            <div class="tk-toggle-row">
                <div>
                    <div class="tk-row-title">Chấm công không cần xếp lịch</div>
                    <div class="tk-row-sub">Ngoài các ca làm việc đã được xếp lịch, nhân viên được phép chấm công vào ca làm việc chưa được xếp lịch.</div>
                </div>
                <label class="emp-switch"><input type="checkbox" id="tkNoSched" class="tk-auto" {{ $tk && $tk->checkin_no_schedule ? 'checked' : '' }}><span class="emp-switch-slider"></span></label>
            </div>
        </section>
    </div>
</div>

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
    .emp-main-title { margin: 0 0 16px; font-size: 16px; font-weight: 800; color: #0f172a; }

    .tk-row, .tk-toggle-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 4px; border-bottom: 1px solid #f1f5f9; }
    .tk-row-link { text-decoration: none; }
    .tk-row-link:hover { background: #f8fbff; }
    .tk-row-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .tk-row-sub { font-size: 13px; color: #64748b; margin-top: 3px; max-width: 760px; }
    .tk-row-right { font-size: 14px; color: #334155; display: flex; align-items: center; gap: 6px; white-space: nowrap; }
    .tk-chev { color: #94a3b8; font-size: 18px; }

    .tk-block { padding: 16px 4px; border-bottom: 1px solid #f1f5f9; }
    .tk-block-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .tk-block-sub { font-size: 13px; color: #64748b; margin: 2px 0 12px; }
    .tk-line { display: flex; align-items: center; gap: 8px; margin: 10px 0; flex-wrap: wrap; }
    .tk-line-label { font-size: 14px; color: #334155; }
    .tk-num { width: 90px; height: 36px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; outline: none; }
    .tk-num-s { width: 64px; height: 36px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; outline: none; }
    .tk-num:focus, .tk-num-s:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
    .tk-unit { font-size: 14px; color: #64748b; }
    .tk-check { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #334155; margin: 12px 0; cursor: pointer; flex-wrap: wrap; }
    .tk-check input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--app-primary); }
    .tk-indent { padding-left: 26px; }
    .tk-check-sub { color: #475569; }

    .emp-switch { position: relative; display: inline-block; width: 42px; height: 24px; flex-shrink: 0; }
    .emp-switch input { opacity: 0; width: 0; height: 0; }
    .emp-switch-slider { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; transition: .2s; cursor: pointer; }
    .emp-switch-slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; }
    .emp-switch input:checked + .emp-switch-slider { background: var(--app-primary); }
    .emp-switch input:checked + .emp-switch-slider::before { transform: translateX(18px); }

    @media (max-width: 900px) {
        .emp-setup-layout { grid-template-columns: 1fr; }
        .emp-setup-sidebar { border-right: none; border-bottom: 1px solid #eef2f7; }
    }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const TK_URL = "{{ route('admin.employee-setup.timekeeping.store') }}";
    let timer = null;

    function v(id) { return parseInt(document.getElementById(id).value, 10) || 0; }
    function vf(id) { return parseFloat(document.getElementById(id).value) || 0; }
    function c(id) { return document.getElementById(id).checked; }

    window.tkToggleHalf = function () { document.getElementById('tkHalfOpts').style.display = c('tkHalf') ? 'block' : 'none'; };

    function save() {
        const payload = {
            standard_minutes: Math.round(vf('tkStdHours') * 60),
            half_day_enabled: c('tkHalf'),
            half_day_max_minutes: v('tkHalfMaxH') * 60 + v('tkHalfMaxM'),
            half_day_min_minutes: v('tkHalfMinH') * 60 + v('tkHalfMinM'),
            half_day_record_late: c('tkHalfLate'),
            late_enabled: c('tkLate'),
            late_minutes: v('tkLateMin'),
            early_enabled: c('tkEarly'),
            early_minutes: v('tkEarlyMin'),
            ot_before_enabled: c('tkOtBefore'),
            ot_before_minutes: v('tkOtBeforeMin'),
            ot_after_enabled: c('tkOtAfter'),
            ot_after_minutes: v('tkOtAfterMin'),
            single_inout_enabled: c('tkSingle'),
            auto_checkin: c('tkAuto'),
            checkin_no_schedule: c('tkNoSched'),
        };
        fetch(TK_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d.ok) appToast(d.message || 'Đã lưu', true); else appToast('Có lỗi xảy ra', false); })
        .catch(function () { appToast('Không kết nối được máy chủ', false); });
    }

    function scheduleSave() { clearTimeout(timer); timer = setTimeout(save, 700); }

    document.querySelectorAll('.tk-auto').forEach(function (el) {
        el.addEventListener('change', scheduleSave);
        el.addEventListener('input', scheduleSave);
    });

    tkToggleHalf();
})();
</script>
@endsection