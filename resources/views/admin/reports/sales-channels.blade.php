@extends('layouts.admin')

@section('title', 'Báo cáo kênh bán hàng')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/sales-channels/index-style-1.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('assets/admin/reports/sales-channels/sales-channel-kiot-view-fix-v1.css') }}?v=20260716_040034">

<div class="sc-page">
    <h1 class="sc-title">Báo cáo kênh bán hàng</h1>

    <div class="sc-shell">
        <aside class="sc-sidebar" id="salesChannelSidebar">
            <div class="sc-group ia_s_6b99de8b696f" id="scExportGroup">
                <button class="sc-export" id="scExportBtn" type="button">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12m0 0 4-4m-4 4-4-4"/>
                        <path d="M5 20h14"/>
                    </svg>
                    Xuất tất cả
                </button>
            </div>

            <div class="sc-group">
                <label class="sc-label">Kiểu hiển thị <span class="dot">•</span></label>
                <div class="sc-pills">
                    <button class="sc-pill active" data-view="chart" type="button">Biểu đồ</button>
                    <button class="sc-pill" data-view="report" type="button">Báo cáo</button>
                </div>
            </div>

            <div class="sc-group ia_s_6b99de8b696f" id="scOrientationGroup">
                <select class="sc-select" id="scOrientation">
                    <option value="vertical">Hiển thị dọc</option>
                    <option value="horizontal">Hiển thị ngang</option>
                </select>
            </div>

            <div class="sc-group">
                <label class="sc-label">Mối quan tâm</label>
                <select class="sc-select" id="scInterest">
                    <option value="sales">Bán hàng</option>
                    <option value="profit">Lợi nhuận</option>
                    <option value="products">Hàng bán theo kênh</option>
                </select>
            </div>

            <div class="sc-group">
                <label class="sc-label">Thời gian</label>

                <label class="sc-radio-row">
                    <input type="radio" name="sc_time_mode" value="preset" checked>
                    <button class="sc-time-btn active" id="scPresetBtn" type="button">
                        <span id="scPresetText">Tuần này</span>
                        <span>›</span>
                    </button>
                </label>

                <label class="sc-radio-row">
                    <input type="radio" name="sc_time_mode" value="custom">
                    <button class="sc-time-btn" id="scCustomBtn" type="button">
                        <span>Tùy chỉnh</span>
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </button>
                </label>
            </div>

            <div class="sc-group">
                <label class="sc-label">Người bán</label>
                <div class="sc-dropdown-wrap">
                    <input class="sc-input" id="scSellerInput" placeholder="Chọn người bán" autocomplete="off">
                    <input type="hidden" id="scSellerId" value="">
                    <div class="sc-dropdown" id="scSellerDropdown"></div>
                </div>
            </div>

            <div class="sc-group">
                <label class="sc-label">Kênh bán</label>
                <div class="sc-dropdown-wrap">
                    <input class="sc-input" id="scChannelInput" placeholder="Chọn kênh bán" autocomplete="off" readonly>
                    <input type="hidden" id="scChannelValue" value="">
                    <div class="sc-dropdown" id="scChannelDropdown">
                        <button type="button" class="sc-option" data-channel="" data-name="">Tất cả kênh bán</button>
                        <button type="button" class="sc-option" data-channel="direct" data-name="Bán trực tiếp">🚶 Bán trực tiếp</button>
                        <button type="button" class="sc-option" data-channel="other" data-name="Khác">🛒 Khác</button>
                    </div>
                </div>
            </div>
        </aside>

        <section class="sc-main" id="scMain">
            <div class="sc-loading" id="scLoading"><span>Đang tải báo cáo...</span></div>

            <div id="scChartView">
                <div class="sc-chart-area">
                    <h3 class="sc-chart-title" id="scChartTitle"></h3>
                    <div id="scChartBody"></div>
                </div>
            </div>

            <div class="ia_s_6b99de8b696f" id="scReportView">
                <div class="sc-toolbar">
                    <button class="sc-tool" id="scRefresh" title="Tải lại">
                        <svg viewBox="0 0 24 24"><path d="M20 11a8 8 0 1 0 2 5"/><path d="M20 4v7h-7"/></svg>
                    </button>
                    <button class="sc-tool" title="Trang đầu"><svg viewBox="0 0 24 24"><path d="M6 5v14M18 6l-8 6 8 6z"/></svg></button>
                    <button class="sc-tool" title="Trang trước"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <input class="sc-pagebox" value="1" readonly>
                    <span>/ 1</span>
                    <button class="sc-tool" title="Trang sau"><svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg></button>
                    <button class="sc-tool" title="Trang cuối"><svg viewBox="0 0 24 24"><path d="M18 5v14M6 6l8 6-8 6z"/></svg></button>
                    <button class="sc-tool" id="scToolbarExport" title="Xuất file">
                        <svg viewBox="0 0 24 24"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 20h14"/></svg>
                    </button>
                    <button class="sc-tool" id="scPrint" title="In">
                        <svg viewBox="0 0 24 24"><path d="M6 9V3h12v6"/><rect x="5" y="14" width="14" height="7"/><path d="M5 17H3V9h18v8h-2"/></svg>
                    </button>
                    <button class="sc-tool" id="scZoomOut" title="Thu nhỏ">
                        <svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="6"/><path d="M14.5 14.5L21 21M7 10h6"/></svg>
                    </button>
                    <button class="sc-tool" id="scZoomIn" title="Phóng to">
                        <svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="6"/><path d="M14.5 14.5L21 21M10 7v6M7 10h6"/></svg>
                    </button>
                </div>

                <div class="sc-paper-wrap">
                    <div class="sc-paper vertical" id="scPaper">
                        <div class="sc-created" id="scCreated"></div>
                        <div class="sc-report-title" id="scReportTitle"></div>
                        <div class="sc-sub" id="scRange"></div>
                        <div class="sc-sub">Chi nhánh: Chi nhánh trung tâm</div>

                        <table class="sc-table">
                            <thead id="scTableHead"></thead>
                            <tbody id="scTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="sc-popover sc-preset" id="scPresetPopover">
    <div class="sc-preset-grid">
        <div>
            <h4>Theo ngày</h4>
            <button data-preset="today">Hôm nay</button>
            <button data-preset="yesterday">Hôm qua</button>
        </div>
        <div>
            <h4>Theo tuần</h4>
            <button data-preset="this_week" class="selected">Tuần này</button>
            <button data-preset="last_week">Tuần trước</button>
            <button data-preset="last_7_days">7 ngày qua</button>
        </div>
        <div>
            <h4>Theo tháng</h4>
            <button data-preset="this_month">Tháng này</button>
            <button data-preset="last_month">Tháng trước</button>
            <button data-preset="last_30_days">30 ngày qua</button>
        </div>
        <div>
            <h4>Theo quý</h4>
            <button data-preset="this_quarter">Quý này</button>
            <button data-preset="last_quarter">Quý trước</button>
        </div>
        <div>
            <h4>Theo năm</h4>
            <button data-preset="this_year">Năm nay</button>
            <button data-preset="last_year">Năm trước</button>
        </div>
    </div>
</div>

<div class="sc-popover sc-calendar" id="scCalendarPopover">
    <div class="sc-range-label">
        Từ ngày: <strong id="scFromText"></strong> - Đến ngày: <strong id="scToText"></strong>
    </div>

    <div class="sc-cal-grid">
        <div>
            <div class="sc-cal-head">
                <button type="button" id="scPrevMonth">‹</button>
                <div class="sc-cal-title" id="scLeftTitle"></div>
                <span class="ia_s_4b2fb45b482c"></span>
            </div>
            <div class="sc-week">
                <div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div>
            </div>
            <div class="sc-days" id="scLeftDays"></div>
        </div>

        <div>
            <div class="sc-cal-head">
                <span class="ia_s_4b2fb45b482c"></span>
                <div class="sc-cal-title" id="scRightTitle"></div>
                <button type="button" id="scNextMonth">›</button>
            </div>
            <div class="sc-week">
                <div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div>
            </div>
            <div class="sc-days" id="scRightDays"></div>
        </div>
    </div>

    <div class="sc-cal-footer">
        <button type="button" class="sc-link-btn" id="scTodayBtn">Hôm nay</button>
        <div class="sc-footer-actions">
            <button type="button" class="sc-secondary" id="scCancelRange">Bỏ qua</button>
            <button type="button" class="sc-primary" id="scApplyRange">Tạo báo cáo</button>
        </div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/reports/sales-channels/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.reports.sales-channels.data'),'e1'=>route('admin.reports.sales-channels.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
<script src="{{ asset('assets/admin/reports/sales-channels/sales-channel-kiot-view-fix-v1.js') }}?v=20260716_040034"></script>
@endsection
