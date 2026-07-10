@extends('layouts.admin')

@section('title', 'Thiết lập nhân viên')

@php
    $p = $payroll;
    $startDay = $p->pay_start_day ?? 1;
    $autoCreate = !$p || $p->auto_create;
    $autoUpdate = !$p || $p->auto_update;
    $revenue = $p->revenue_basis ?? 'after_discount';
@endphp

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
            <a href="{{ route('admin.employee-setup.attendance-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                Chấm công
            </a>
            <a href="{{ route('admin.employee-setup.salary-config') }}" class="emp-side-item active">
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

        <section class="emp-setup-main sc-main">
            <div class="sc-content">
                <h2 id="sc-luong" class="emp-main-title">Thiết lập tính lương</h2>

                <div class="sc-row">
                    <div>
                        <div class="sc-row-title">Ngày tính lương</div>
                        <div class="sc-row-sub">Ngày bắt đầu tính công cho nhân viên có kỳ lương hàng tháng</div>
                        <div class="sc-line">
                            <span>Chọn ngày bắt đầu kỳ lương hàng tháng</span>
                            <select id="scStartDay" class="sc-auto sc-select">
                                @for($d = 1; $d <= 28; $d++)<option value="{{ $d }}" {{ $startDay == $d ? 'selected' : '' }}>Ngày {{ $d }}</option>@endfor
                            </select>
                        </div>
                    </div>
                </div>

                <div class="sc-row">
                    <div>
                        <div class="sc-row-title">Tự động tạo bảng tính lương</div>
                        <div class="sc-row-sub">Bảng tính lương sẽ được tự động tạo mới vào mỗi kỳ lương</div>
                    </div>
                    <label class="emp-switch"><input type="checkbox" id="scAutoCreate" class="sc-auto" {{ $autoCreate ? 'checked' : '' }}><span class="emp-switch-slider"></span></label>
                </div>

                <div class="sc-row">
                    <div>
                        <div class="sc-row-title">Tự động cập nhật bảng tính lương</div>
                        <div class="sc-row-sub">Bảng tính lương sẽ được tự động cập nhật mỗi ngày</div>
                    </div>
                    <label class="emp-switch"><input type="checkbox" id="scAutoUpdate" class="sc-auto" {{ $autoUpdate ? 'checked' : '' }}><span class="emp-switch-slider"></span></label>
                </div>

               <a href="{{ route('admin.employee-setup.template-list') }}" class="sc-row sc-row-link">
                    <div>
                        <div class="sc-row-title">Thiết lập Mẫu lương</div>
                        <div class="sc-row-sub">Thưởng, Hoa hồng, Phụ cấp, Giảm trừ</div>
                    </div>
                    <div class="sc-row-right">{{ $templateCount }} mẫu lương <span class="sc-chev">›</span></div>
                </a>

                <div class="sc-row">
                    <div>
                        <div class="sc-row-title">Danh mục phụ cấp</div>
                        <div class="sc-row-sub">Danh sách phụ cấp khoản tiền hỗ trợ nhân viên như ăn trưa, đi lại, điện thoại,...</div>
                    </div>
                    <button type="button" class="sc-btn" onclick="window.location='{{ route('admin.employee-setup.allowance-list') }}'">Thêm phụ cấp</button>
                </div>

                <div class="sc-row">
                    <div>
                        <div class="sc-row-title">Danh mục giảm trừ</div>
                        <div class="sc-row-sub">Thiết lập khoản giảm trừ như đi muộn, về sớm, vi phạm nội quy,...</div>
                    </div>
                    <button type="button" class="sc-btn" onclick="window.location='{{ route('admin.employee-setup.deduction-list') }}'">Thêm giảm trừ</button>
                </div>

                <hr class="sc-div">

                <h2 id="sc-hoahong" class="emp-main-title">Thiết lập hoa hồng và thưởng</h2>
                <div class="sc-block-sub">Cách ghi nhận doanh thu để tính hoa hồng và thưởng</div>
                <label class="sc-radio"><input type="radio" name="scRevenue" value="after_discount" class="sc-auto" {{ $revenue === 'after_discount' ? 'checked' : '' }}> Doanh thu sau giảm</label>
                <label class="sc-radio"><input type="radio" name="scRevenue" value="actual" class="sc-auto" {{ $revenue === 'actual' ? 'checked' : '' }}> Thực thu</label>
            </div>

            <aside class="sc-subnav">
                <a href="#sc-luong">Thiết lập tính lương</a>
                <a href="#sc-hoahong">Thiết lập hoa hồng và thưởng</a>
            </aside>
        </section>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/salary-config.blade-style-1-0176803f.css') }}?v=1">

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const URL = "{{ route('admin.employee-setup.payroll-setting.store') }}";
    let timer = null;

    function save() {
        const rev = document.querySelector('input[name="scRevenue"]:checked');
        const payload = {
            pay_start_day: +document.getElementById('scStartDay').value,
            auto_create: document.getElementById('scAutoCreate').checked,
            auto_update: document.getElementById('scAutoUpdate').checked,
            revenue_basis: rev ? rev.value : 'after_discount',
        };
        fetch(URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d.ok) appToast(d.message || 'Đã lưu', true); else appToast('Có lỗi xảy ra', false); })
        .catch(function () { appToast('Không kết nối được máy chủ', false); });
    }
    function scheduleSave() { clearTimeout(timer); timer = setTimeout(save, 700); }

    document.querySelectorAll('.sc-auto').forEach(function (el) {
        el.addEventListener('change', scheduleSave);
        el.addEventListener('input', scheduleSave);
    });
})();
</script>
@endsection