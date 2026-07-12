@extends('layouts.admin')

@section('title', 'Báo cáo bán hàng')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/sales/index-style-1.css') }}?v=1">

<div class="sr-page">
    <div class="sr-title">Báo cáo bán hàng</div>

    <div class="sr-shell">
        <aside class="sr-sidebar">
            <button type="button" id="exportAll" class="sr-btn full">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6"/><path d="m12 12 3 3-3 3"/></svg>
                Xuất tất cả
            </button>

            <div class="sr-block" style="margin-top:18px">
                <span class="sr-label">Kiểu hiển thị <span style="color:var(--sr-blue)">•</span></span>
                <div class="sr-toggle">
                    <button type="button" class="sr-btn ghost active" data-view="chart">Biểu đồ</button>
                    <button type="button" class="sr-btn ghost" data-view="report">Báo cáo</button>
                </div>
            </div>

            <hr class="sr-sep">

            <div class="sr-block sr-report-only sr-hidden">
                <select id="displayMode" class="sr-select">
                    <option value="vertical">Hiển thị dọc</option>
                    <option value="horizontal">Hiển thị ngang</option>
                </select>
            </div>

            <div class="sr-block">
                <label class="sr-label" for="interestFilter">Mối quan tâm</label>
                <select id="interestFilter" class="sr-select">
                    <option value="time">Thời gian</option>
                    <option value="profit">Lợi nhuận</option>
                    <option value="discount">Giảm giá HĐ</option>
                    <option value="returns">Trả hàng</option>
                    <option value="employee">Nhân viên</option>
                </select>
            </div>

            <div class="sr-block">
                <label class="sr-label">Bảng giá</label>
                <select class="sr-select" disabled>
                    <option>Tất cả</option>
                </select>
            </div>

            <div class="sr-block">
                <span class="sr-label">Thời gian</span>
                <label class="sr-radio-row">
                    <input id="quickRangeRadio" type="radio" name="sr_time" checked>
                    <button type="button" id="quickRangeButton" class="sr-field">
                        <strong id="quickRangeLabel">Tuần này</strong>
                        <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </label>
                <label class="sr-radio-row">
                    <input id="customRangeRadio" type="radio" name="sr_time">
                    <button type="button" id="customRangeButton" class="sr-field">
                        <strong>Tùy chỉnh</strong>
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                    </button>
                </label>
                <div id="customRangeText" class="sr-meta-note sr-hidden"></div>
            </div>

            <div class="sr-block">
                <label class="sr-label" for="deliveryMode">Phương thức bán hàng</label>
                <select id="deliveryMode" class="sr-select">
                    <option value="">Tất cả</option>
                    <option value="pickup">Không giao hàng</option>
                    <option value="delivery">Giao hàng</option>
                </select>
            </div>

            <div class="sr-block">
                <label class="sr-label" for="channelFilter">Kênh bán</label>
                <select id="channelFilter" class="sr-select">
                    <option value="">Tất cả</option>
                </select>
            </div>
        </aside>

        <main class="sr-main">
            <div id="loading" class="sr-loading"><div class="sr-spinner"></div></div>

            <section id="chartPanel" class="sr-main-panel sr-chart-panel">
                <div id="chartTitle" class="sr-chart-title">Doanh thu thuần tuần này</div>
                <div class="sr-chart-wrap"><canvas id="salesChart"></canvas></div>
            </section>

            <section id="reportPanel" class="sr-main-panel sr-report-panel sr-hidden">
                <div class="sr-toolbar">
                    <button class="sr-tool" type="button" title="Quay lại"><svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-1"/></svg></button>
                    <button class="sr-tool" type="button" title="Làm lại"><svg viewBox="0 0 24 24"><path d="m15 14 5-5-5-5"/><path d="M20 9H10a6 6 0 0 0 0 12h1"/></svg></button>
                    <button id="refreshReport" class="sr-tool" type="button" title="Tải lại"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></button>
                    <button class="sr-tool" type="button"><svg viewBox="0 0 24 24"><path d="M11 19 4 12l7-7"/><path d="M20 19 13 12l7-7"/></svg></button>
                    <button class="sr-tool" type="button"><svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></button>
                    <input class="sr-pagebox" value="1" readonly><span>/ 1</span>
                    <button class="sr-tool" type="button"><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
                    <button class="sr-tool" type="button"><svg viewBox="0 0 24 24"><path d="m13 19 7-7-7-7"/><path d="m4 19 7-7-7-7"/></svg></button>
                    <button id="downloadReport" class="sr-tool" type="button" title="Xuất file"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></button>
                    <button id="cloudDownload" class="sr-tool" type="button" title="Tải xuống"><svg viewBox="0 0 24 24"><path d="M12 13v8"/><path d="m8 17 4 4 4-4"/><path d="M20.4 16.4A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3"/></svg></button>
                    <button id="printReport" class="sr-tool" type="button" title="In"><svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></button>
                    <button id="zoomOut" class="sr-tool" type="button" title="Thu nhỏ"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M8 11h6"/></svg></button>
                    <button id="zoomIn" class="sr-tool" type="button" title="Phóng to"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg></button>
                    <button id="fullScreen" class="sr-tool" type="button" title="Toàn màn hình"><svg viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M8 21H5a2 2 0 0 1-2-2v-3M16 21h3a2 2 0 0 0 2-2v-3"/></svg></button>
                </div>

                <div id="paper" class="sr-paper vertical">
                    <div class="sr-paper-body">
                        <div id="reportCreated" class="sr-created"></div>
                        <div id="reportTitle" class="sr-paper-title">Báo cáo bán hàng theo thời gian</div>
                        <div id="reportSub" class="sr-paper-sub"></div>
                        <table class="sr-table">
                            <thead id="reportHead"></thead>
                            <tbody id="reportBody"></tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

<div id="rangeMenu" class="sr-pop sr-range-menu">
    <div class="sr-range-cols">
        <div class="sr-range-col"><b>Theo ngày</b><button class="sr-range-chip" data-range="today">Hôm nay</button><button class="sr-range-chip" data-range="yesterday">Hôm qua</button></div>
        <div class="sr-range-col"><b>Theo tuần</b><button class="sr-range-chip active" data-range="this_week">Tuần này</button><button class="sr-range-chip" data-range="last_week">Tuần trước</button><button class="sr-range-chip" data-range="last_7_days">7 ngày qua</button></div>
        <div class="sr-range-col"><b>Theo tháng</b><button class="sr-range-chip" data-range="this_month">Tháng này</button><button class="sr-range-chip" data-range="last_month">Tháng trước</button><button class="sr-range-chip" data-range="last_30_days">30 ngày qua</button></div>
        <div class="sr-range-col"><b>Theo quý</b><button class="sr-range-chip" data-range="this_quarter">Quý này</button><button class="sr-range-chip" data-range="last_quarter">Quý trước</button></div>
        <div class="sr-range-col"><b>Theo năm</b><button class="sr-range-chip" data-range="this_year">Năm nay</button><button class="sr-range-chip" data-range="last_year">Năm trước</button></div>
    </div>
</div>

<div id="rangeOverlay" class="sr-overlay">
    <div class="sr-range-modal">
        <div class="sr-range-head">Từ ngày: <strong id="fromLabel"></strong> - Đến ngày: <strong id="toLabel"></strong></div>
        <div class="sr-cal-wrap">
            <div id="leftCalendar"></div>
            <div id="rightCalendar"></div>
        </div>
        <div class="sr-range-footer">
            <button id="todayRange" type="button" class="sr-btn" style="border:0;color:var(--sr-blue)">Hôm nay</button>
            <div class="sr-range-actions">
                <button id="cancelRange" type="button" class="sr-btn">Bỏ qua</button>
                <button id="applyRange" type="button" class="sr-btn primary">Tạo báo cáo</button>
            </div>
        </div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/reports/sales/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.reports.sales.data'),'e1'=>route('admin.reports.sales.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

{{-- APPLE_SALES_FIXED_SIDEBAR_START --}}
<link rel="stylesheet" href="{{ asset('assets/admin/reports/sales/index-style-2.css') }}?v=2">

<script src="{{ asset('assets/admin/reports/sales/index-script-1.js') }}?v=1"></script>
{{-- APPLE_SALES_FIXED_SIDEBAR_END --}}

@endsection

