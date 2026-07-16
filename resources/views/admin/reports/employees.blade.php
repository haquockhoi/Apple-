@extends('layouts.admin')

@section('title', 'Báo cáo nhân viên')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/employees/index-style-1.css') }}?v=20260716_035636">
<link rel="stylesheet" href="{{ asset('assets/admin/reports/employees/kiot-view-fix-v2.css') }}?v=20260716_035636">

<div class="er-page">
    <h1 class="er-title">Báo cáo nhân viên</h1>
    <div class="er-shell">
        <aside class="er-sidebar" id="employeeReportSidebar">
            <div class="er-group ia_s_6b99de8b696f" id="erExportGroup"><button class="er-export" id="erExportBtn">⇩&nbsp;&nbsp;Xuất tất cả</button></div>
            <div class="er-group"><label class="er-label">Kiểu hiển thị <span class="ia_s_27c308cd0cdc">•</span></label><div class="er-pills"><button class="er-pill active" data-view="chart">Biểu đồ</button><button class="er-pill" data-view="report">Báo cáo</button></div></div>
            <div class="er-group ia_s_6b99de8b696f" id="erOrientationGroup"><select class="er-select" id="erOrientation"><option value="vertical">Hiển thị dọc</option><option value="horizontal">Hiển thị ngang</option></select></div>
            <div class="er-group"><label class="er-label">Mối quan tâm</label><select class="er-select" id="erInterest"><option value="sales">Bán hàng</option><option value="profit">Lợi nhuận</option><option value="products">Hàng bán theo nhân viên</option></select></div>
            <div class="er-group"><label class="er-label">Thời gian</label>
                <label class="er-radio-row"><input type="radio" name="er_time_mode" value="preset" checked><button class="er-time-btn active" id="erPresetBtn"><span id="erPresetText">Tuần này</span><span>›</span></button></label>
                <label class="er-radio-row"><input type="radio" name="er_time_mode" value="custom"><button class="er-time-btn" id="erCustomBtn"><span>Tùy chỉnh</span><span>▣</span></button></label>
            </div>
            <div class="er-group"><label class="er-label">Người bán</label><div class="er-seller-wrap"><input class="er-input" id="erSellerInput" placeholder="Chọn người bán" autocomplete="off"><div class="er-dropdown" id="erSellerDropdown"></div></div></div>
            <div class="er-group"><label class="er-label">Kênh bán</label><select class="er-select" id="erChannel"><option value="">Chọn kênh bán</option><option value="direct">Bán trực tiếp</option><option value="other">Khác</option></select></div>
        </aside>

        <section class="er-main">
            <div class="er-loading" id="erLoading"><span>Đang tải báo cáo...</span></div>
            <div id="erChartView"><div class="er-chart-area"><h3 class="er-chart-title" id="erChartTitle"></h3><div id="erChartBody"></div></div></div>
            <div class="ia_s_6b99de8b696f" id="erReportView">
                <div class="er-toolbar"><button class="er-tool" id="erRefresh">↻</button><button class="er-tool">|◀</button><button class="er-tool">‹</button><input class="er-pagebox" value="1" readonly><span>/ 1</span><button class="er-tool">›</button><button class="er-tool">▶|</button><button class="er-tool" id="erToolbarExport">⇩</button><button class="er-tool" id="erPrint">▣</button><button class="er-tool" id="erZoomOut">−</button><button class="er-tool" id="erZoomIn">+</button></div>
                <div class="er-paper-wrap"><div class="er-paper vertical" id="erPaper"><div class="er-created" id="erCreated"></div><div class="er-report-title" id="erReportTitle"></div><div class="er-sub" id="erRange"></div><div class="er-sub">Chi nhánh: Chi nhánh trung tâm</div><table class="er-table"><thead id="erTableHead"></thead><tbody id="erTableBody"></tbody></table></div></div>
            </div>
        </section>
    </div>
</div>

<div class="er-popover er-preset" id="erPresetPopover"><div class="er-preset-grid">
    <div><h4>Theo ngày</h4><button data-preset="today">Hôm nay</button><button data-preset="yesterday">Hôm qua</button></div>
    <div><h4>Theo tuần</h4><button data-preset="this_week" class="selected">Tuần này</button><button data-preset="last_week">Tuần trước</button><button data-preset="last_7_days">7 ngày qua</button></div>
    <div><h4>Theo tháng</h4><button data-preset="this_month">Tháng này</button><button data-preset="last_month">Tháng trước</button><button data-preset="last_30_days">30 ngày qua</button></div>
    <div><h4>Theo quý</h4><button data-preset="this_quarter">Quý này</button><button data-preset="last_quarter">Quý trước</button></div>
    <div><h4>Theo năm</h4><button data-preset="this_year">Năm nay</button><button data-preset="last_year">Năm trước</button></div>
</div></div>

<div class="er-popover er-calendar" id="erCalendarPopover"><div class="er-range-label">Từ ngày: <strong id="erFromText"></strong> - Đến ngày: <strong id="erToText"></strong></div><div class="er-cal-grid">
    <div><div class="er-cal-head"><button id="erPrevMonth">‹</button><div class="er-cal-title" id="erLeftTitle"></div><span class="ia_s_4b2fb45b482c"></span></div><div class="er-week"><div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div></div><div class="er-days" id="erLeftDays"></div></div>
    <div><div class="er-cal-head"><span class="ia_s_4b2fb45b482c"></span><div class="er-cal-title" id="erRightTitle"></div><button id="erNextMonth">›</button></div><div class="er-week"><div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div></div><div class="er-days" id="erRightDays"></div></div>
</div><div class="er-cal-footer"><button class="er-tool ia_s_27c308cd0cdc" id="erTodayBtn">Hôm nay</button><div><button class="er-secondary" id="erCancelRange">Bỏ qua</button><button class="er-primary" id="erApplyRange">Tạo báo cáo</button></div></div></div>

<script
    src="{{ asset('assets/admin/reports/employees/manual-script-1.js') }}?v=20260716_035636"
    data-config="{{ json_encode(['e0'=>route('admin.reports.employees.data'),'e1'=>route('admin.reports.employees.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
<script src="{{ asset('assets/admin/reports/employees/kiot-view-fix-v2.js') }}?v=20260716_035636"></script>
@endsection
