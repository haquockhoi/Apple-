@extends('layouts.admin')

@section('title', 'Máy chấm công')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        @include('admin.employee-setup._shell', ['active' => 'device'])

        <section class="emp-setup-main">
            <div class="dl-page-flex">
                <div class="dl-main-col">
                    <div class="dl-section" id="dvSection">
                        <h3 class="dl-title">Cài đặt máy chấm công vân tay</h3>
                        <p class="wd-desc">Kết nối với máy chấm công để ghi nhận dữ liệu chấm công lên phần mềm</p>

                        <p class="dv-intro">Để triển khai chấm công bằng máy chấm công cho cửa hàng, vui lòng xem hướng dẫn dưới đây:</p>

                        <div class="dv-step">
                            <span class="dv-step-badge">Bước 1</span>
                            <span>Tải phần mềm kết nối của KiotViet. <a href="#" onclick="dvPlaceholder(event, 'Chưa có file cài đặt, liên hệ bộ phận hỗ trợ để được cấp.')">Tải về</a></span>
                        </div>
                        <div class="dv-step">
                            <span class="dv-step-badge">Bước 2</span>
                            <span>Kết nối máy chấm công của bạn vào phần mềm. <a href="#" onclick="dvPlaceholder(event, 'Hướng dẫn đang được cập nhật.')">Xem hướng dẫn</a></span>
                        </div>
                    </div>
                </div>

                <aside class="dl-rail">
                    <a href="#dvSection" class="dl-rail-item active">Chấm công vân tay</a>
                </aside>
            </div>
        </section>
    </div>
</div>

<style>
    .dl-page-flex { display: flex; gap: 24px; align-items: flex-start; }
    .dl-main-col { flex: 1; min-width: 0; }
    .dl-title { margin: 0; font-size: 16px; font-weight: 800; color: #0f172a; }
    .wd-desc { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .dl-rail { width: 170px; flex-shrink: 0; border-left: 1px solid #eef2f7; padding-left: 16px; display: flex; flex-direction: column; gap: 4px; position: sticky; top: 16px; }
    .dl-rail-item { font-size: 14px; color: #64748b; text-decoration: none; padding: 6px 0 6px 12px; border-left: 2px solid transparent; margin-left: -17px; }
    .dl-rail-item.active { color: var(--app-primary); font-weight: 700; border-left-color: var(--app-primary); }

    .dv-intro { margin: 22px 0 14px; font-size: 14px; color: #334155; }
    .dv-step { display: flex; align-items: center; gap: 12px; padding: 10px 0; font-size: 14px; color: #334155; }
    .dv-step-badge { display: inline-flex; align-items: center; height: 26px; padding: 0 10px; background: #f1f5f9; border-radius: 6px; font-size: 13px; font-weight: 700; color: #475569; flex-shrink: 0; }
    .dv-step a { color: var(--app-primary); text-decoration: none; font-weight: 600; }
    .dv-step a:hover { text-decoration: underline; }

    @media (max-width: 900px) { .dl-page-flex { flex-direction: column; } .dl-rail { display: none; } }
</style>

<script>
    function dvPlaceholder(e, msg) {
        e.preventDefault();
        if (typeof appToast === 'function') appToast(msg, false);
        else alert(msg);
    }
</script>
@endsection
