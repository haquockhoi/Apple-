@extends('layouts.admin')

@section('title', 'Zalo mini app')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        @include('admin.employee-setup._shell', ['active' => 'zalo'])

        <section class="emp-setup-main">
            <div class="dl-page-flex">
                <div class="dl-main-col">
                    <div class="dl-section" id="zlSection">
                        <div class="zl-row zl-row-top">
                            <div>
                                <h3 class="dl-title">Zalo mini app</h3>
                                <p class="wd-desc">Zalo Mini App dành riêng cho nhân viên, hỗ trợ chấm công, xem bảng công và phiếu lương cá nhân</p>
                            </div>
                            <label class="emp-switch">
                                <input type="checkbox" id="zlEnabled" {{ $attendance && $attendance->zalo_enabled ? 'checked' : '' }} onchange="zlSave()">
                                <span class="emp-switch-slider"></span>
                            </label>
                        </div>

                        <div class="zl-row">
                            <div>
                                <div class="zl-row-title">Địa chỉ chấm công</div>
                                <p class="wd-desc">Quản lý các địa chỉ được phép chấm công của cửa hàng</p>
                            </div>
                            <span class="zl-link">1 Địa chỉ ›</span>
                        </div>

                        <div class="zl-row">
                            <div>
                                <div class="zl-row-title">Chia sẻ đường dẫn hoặc mã QR</div>
                                <p class="wd-desc">Đường dẫn dùng chung cho tất cả chi nhánh. Nhân viên đăng nhập và chọn chi nhánh để truy cập</p>
                            </div>
                            <button type="button" class="dl-add-btn" onclick="zlShareLink()">Chia sẻ đường dẫn</button>
                        </div>

                        <div class="zl-row zl-row-perm">
                            <div style="width:100%;">
                                <div class="zl-row-title">Phân quyền</div>
                                <p class="wd-desc">Chọn tính năng mà nhân viên được phép sử dụng</p>
                                <div class="zl-perm-grid">
                                    <label class="zl-perm-item">
                                        <input type="checkbox" id="zlAllowAttendance" {{ $attendance && $attendance->zalo_allow_attendance ? 'checked' : '' }} onchange="zlSave()">
                                        <div>
                                            <div class="zl-perm-title">Bảng chấm công</div>
                                            <div class="zl-perm-desc">Xem thông tin chấm công cá nhân</div>
                                        </div>
                                    </label>
                                    <label class="zl-perm-item">
                                        <input type="checkbox" id="zlAllowSalary" {{ $attendance && $attendance->zalo_allow_salary ? 'checked' : '' }} onchange="zlSave()">
                                        <div>
                                            <div class="zl-perm-title">Bảng lương</div>
                                            <div class="zl-perm-desc">Xem chi tiết lương cá nhân</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="dl-rail">
                    <a href="#zlSection" class="dl-rail-item active">Zalo mini app</a>
                </aside>
            </div>
        </section>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/zalo.blade-style-1-68735cfd.css') }}?v=1">

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const STORE_URL = "{{ route('admin.employee-setup.zalo.store') }}";

    function toast(msg, ok) { if (typeof appToast === 'function') appToast(msg, ok); }

    window.zlSave = function () {
        const payload = {
            zalo_enabled: document.getElementById('zlEnabled').checked,
            zalo_allow_attendance: document.getElementById('zlAllowAttendance').checked,
            zalo_allow_salary: document.getElementById('zlAllowSalary').checked,
        };
        fetch(STORE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload),
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (r) {
            if (r.ok && r.d.ok) toast(r.d.message || 'Đã lưu', true);
            else toast((r.d && r.d.message) || 'Có lỗi xảy ra', false);
        })
        .catch(function () { toast('Không kết nối được máy chủ', false); });
    };

    window.zlShareLink = function () {
        const link = window.location.origin + '/cham-cong';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(link).then(function () { toast('Đã copy đường dẫn chấm công', true); });
        } else {
            toast('Đường dẫn: ' + link, true);
        }
    };
})();
</script>
@endsection
