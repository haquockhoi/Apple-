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

<style>
    .zl-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; padding: 18px 0; border-bottom: 1px solid #f1f5f9; }
    .zl-row:last-child { border-bottom: none; }
    .zl-row-title { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
    .wd-desc { margin: 4px 0 0; font-size: 13px; color: #64748b; max-width: 520px; }
    .zl-link { font-size: 14px; color: var(--app-primary); white-space: nowrap; }
    .zl-row-perm { flex-direction: column; }
    .zl-perm-grid { display: grid; grid-template-columns: repeat(2, minmax(180px, 280px)); gap: 14px; margin-top: 12px; }
    .zl-perm-item { display: flex; align-items: flex-start; gap: 10px; cursor: pointer; }
    .zl-perm-item input { width: 17px; height: 17px; margin-top: 2px; accent-color: var(--app-primary); }
    .zl-perm-title { font-size: 14px; font-weight: 600; color: #0f172a; }
    .zl-perm-desc { font-size: 12px; color: #94a3b8; }

    .emp-switch { position: relative; display: inline-block; width: 42px; height: 24px; flex-shrink: 0; }
    .emp-switch input { opacity: 0; width: 0; height: 0; }
    .emp-switch-slider { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; transition: .2s; cursor: pointer; }
    .emp-switch-slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; }
    .emp-switch input:checked + .emp-switch-slider { background: var(--app-primary); }
    .emp-switch input:checked + .emp-switch-slider::before { transform: translateX(18px); }

    .dl-page-flex { display: flex; gap: 24px; align-items: flex-start; }
    .dl-main-col { flex: 1; min-width: 0; }
    .dl-title { margin: 0; font-size: 16px; font-weight: 800; color: #0f172a; }
    .dl-rail { width: 170px; flex-shrink: 0; border-left: 1px solid #eef2f7; padding-left: 16px; display: flex; flex-direction: column; gap: 4px; position: sticky; top: 16px; }
    .dl-rail-item { font-size: 14px; color: #64748b; text-decoration: none; padding: 6px 0 6px 12px; border-left: 2px solid transparent; margin-left: -17px; }
    .dl-rail-item.active { color: var(--app-primary); font-weight: 700; border-left-color: var(--app-primary); }

    @media (max-width: 900px) { .dl-page-flex { flex-direction: column; } .dl-rail { display: none; } .zl-perm-grid { grid-template-columns: 1fr; } }
</style>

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
