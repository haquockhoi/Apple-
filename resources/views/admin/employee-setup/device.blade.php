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

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/device.blade-style-1-0b09df70.css') }}?v=1">

<script>
    function dvPlaceholder(e, msg) {
        e.preventDefault();
        if (typeof appToast === 'function') appToast(msg, false);
        else alert(msg);
    }
</script>
@endsection
