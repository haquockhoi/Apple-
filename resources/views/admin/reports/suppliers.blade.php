@extends('layouts.admin')

@section('title', 'Báo cáo nhà cung cấp')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/suppliers/index-style-1.css') }}?v=20260716_034103">
<link rel="stylesheet" href="{{ asset('assets/admin/reports/suppliers/kiot-view-fix-v1.css') }}?v=20260716_034103">

<div class="sr-page">
    <h1 class="sr-title">Báo cáo nhà cung cấp</h1>

    <div class="sr-shell">
        <aside class="sr-sidebar">
            <div class="sr-group">
                <button class="sr-export" id="srExportBtn" type="button">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 20h14"/>
                    </svg>
                    Xuất tất cả
                </button>
            </div>

            <div class="sr-group">
                <label class="sr-label">Kiểu hiển thị <span class="dot">•</span></label>
                <div class="sr-pills">
                    <button class="sr-pill active" data-view="chart" type="button">Biểu đồ</button>
                    <button class="sr-pill" data-view="report" type="button">Báo cáo</button>
                </div>
            </div>

            <div class="sr-group ia_s_6b99de8b696f" id="srOrientationGroup">
                <select class="sr-select" id="srOrientation">
                    <option value="vertical">Hiển thị dọc</option>
                    <option value="horizontal">Hiển thị ngang</option>
                </select>
            </div>

            <div class="sr-group">
                <label class="sr-label">Mối quan tâm</label>
                <select class="sr-select" id="srInterest">
                    <option value="import">Nhập hàng</option>
                    <option value="debt">Công nợ</option>
                    <option value="products">Hàng nhập theo NCC</option>
                </select>
            </div>

            <div class="sr-group">
                <label class="sr-label">Thời gian</label>

                <label class="sr-radio-row">
                    <input type="radio" name="sr_time_mode" value="preset" checked>
                    <button class="sr-time-btn active" id="srPresetBtn" type="button">
                        <span id="srPresetText">Tuần này</span><span>›</span>
                    </button>
                </label>

                <label class="sr-radio-row">
                    <input type="radio" name="sr_time_mode" value="custom">
                    <button class="sr-time-btn" id="srCustomBtn" type="button">
                        <span>Tùy chỉnh</span>
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </button>
                </label>
            </div>

            <div class="sr-group">
                <label class="sr-label">Nhà cung cấp</label>
                <input class="sr-input" id="srSupplier" placeholder="Theo mã, tên, số điện thoại">
            </div>
        </aside>

        <section class="sr-main">
            <div class="sr-loading" id="srLoading"><span>Đang tải báo cáo...</span></div>

            <div id="srChartView">
                <div class="sr-chart-area">
                    <h3 class="sr-chart-title" id="srChartTitle"></h3>
                    <div id="srChartBody"></div>
                </div>
            </div>

            <div class="ia_s_6b99de8b696f" id="srReportView">
                <div class="sr-toolbar">
                    <button class="sr-tool" id="srRefresh" title="Tải lại">
                        <svg viewBox="0 0 24 24"><path d="M20 11a8 8 0 1 0 2 5"/><path d="M20 4v7h-7"/></svg>
                    </button>
                    <button class="sr-tool" title="Trang đầu"><svg viewBox="0 0 24 24"><path d="M6 5v14M18 6l-8 6 8 6z"/></svg></button>
                    <button class="sr-tool" title="Trang trước"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <input class="sr-pagebox" value="1" readonly><span>/ 1</span>
                    <button class="sr-tool" title="Trang sau"><svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg></button>
                    <button class="sr-tool" title="Trang cuối"><svg viewBox="0 0 24 24"><path d="M18 5v14M6 6l8 6-8 6z"/></svg></button>
                    <button class="sr-tool" id="srToolbarExport" title="Xuất file"><svg viewBox="0 0 24 24"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 20h14"/></svg></button>
                    <button class="sr-tool" id="srPrint" title="In"><svg viewBox="0 0 24 24"><path d="M6 9V3h12v6"/><rect x="5" y="14" width="14" height="7"/><path d="M5 17H3V9h18v8h-2"/></svg></button>
                    <button class="sr-tool" id="srZoomOut" title="Thu nhỏ"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="6"/><path d="M14.5 14.5L21 21M7 10h6"/></svg></button>
                    <button class="sr-tool" id="srZoomIn" title="Phóng to"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="6"/><path d="M14.5 14.5L21 21M10 7v6M7 10h6"/></svg></button>
                </div>

                <div class="sr-paper-wrap">
                    <div class="sr-paper vertical" id="srPaper">
                        <div class="sr-created" id="srCreated"></div>
                        <div class="sr-report-title" id="srReportTitle"></div>
                        <div class="sr-sub" id="srRange"></div>
                        <div class="sr-sub">Chi nhánh: Chi nhánh trung tâm</div>

                        <table class="sr-table">
                            <thead id="srTableHead"></thead>
                            <tbody id="srTableBody"></tbody>
                        </table>

                        <div class="sr-notice ia_s_6b99de8b696f" id="srNotice"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="sr-popover sr-preset" id="srPresetPopover">
    <div class="sr-preset-grid">
        <div><h4>Theo ngày</h4><button data-preset="today">Hôm nay</button><button data-preset="yesterday">Hôm qua</button></div>
        <div><h4>Theo tuần</h4><button data-preset="this_week" class="selected">Tuần này</button><button data-preset="last_week">Tuần trước</button><button data-preset="last_7_days">7 ngày qua</button></div>
        <div><h4>Theo tháng</h4><button data-preset="this_month">Tháng này</button><button data-preset="last_month">Tháng trước</button><button data-preset="last_30_days">30 ngày qua</button></div>
        <div><h4>Theo quý</h4><button data-preset="this_quarter">Quý này</button><button data-preset="last_quarter">Quý trước</button></div>
        <div><h4>Theo năm</h4><button data-preset="this_year">Năm nay</button><button data-preset="last_year">Năm trước</button></div>
    </div>
</div>

<div class="sr-popover sr-calendar" id="srCalendarPopover">
    <div class="sr-range-label">Từ ngày: <strong id="srFromText"></strong> - Đến ngày: <strong id="srToText"></strong></div>
    <div class="sr-cal-grid">
        <div>
            <div class="sr-cal-head"><button type="button" id="srPrevMonth">‹</button><div class="sr-cal-title" id="srLeftTitle"></div><span class="ia_s_4b2fb45b482c"></span></div>
            <div class="sr-week"><div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div></div>
            <div class="sr-days" id="srLeftDays"></div>
        </div>
        <div>
            <div class="sr-cal-head"><span class="ia_s_4b2fb45b482c"></span><div class="sr-cal-title" id="srRightTitle"></div><button type="button" id="srNextMonth">›</button></div>
            <div class="sr-week"><div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div></div>
            <div class="sr-days" id="srRightDays"></div>
        </div>
    </div>
    <div class="sr-cal-footer">
        <button type="button" class="sr-link-btn" id="srTodayBtn">Hôm nay</button>
        <div class="sr-footer-actions">
            <button type="button" class="sr-secondary" id="srCancelRange">Bỏ qua</button>
            <button type="button" class="sr-primary" id="srApplyRange">Tạo báo cáo</button>
        </div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/reports/suppliers/manual-script-1.js') }}?v=20260716_034103"
    data-config="{{ json_encode(['e0'=>route('admin.reports.suppliers.data'),'e1'=>route('admin.reports.suppliers.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

{{-- SUPPLIER_EXPORT_VISIBILITY_FIX_START --}}
<script src="{{ asset('assets/admin/reports/suppliers/index-script-1.js') }}?v=20260716_034103"></script>
{{-- SUPPLIER_EXPORT_VISIBILITY_FIX_END --}}

<script src="{{ asset('assets/admin/reports/suppliers/kiot-view-fix-v1.js') }}?v=20260716_034103"></script>
@endsection
