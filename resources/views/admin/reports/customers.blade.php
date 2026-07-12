@extends('layouts.admin')

@section('title', 'Báo cáo khách hàng')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/customers/index-style-1.css') }}?v=1">

<div class="cr-page">
    <h1 class="cr-title">Báo cáo khách hàng</h1>

    <div class="cr-layout">
        <aside class="cr-sidebar">
            <button id="crExport" class="cr-export" type="button" style="display:none">
                <svg viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6M12 12v6m-3-3 3 3 3-3"/>
                </svg>
                <span>Xuất tất cả</span>
            </button>

            <div class="cr-section">
                <span class="cr-label">Kiểu hiển thị <span style="color:#0877ee">•</span></span>
                <div class="cr-view-switch">
                    <button type="button" class="cr-view-btn active" data-view="chart">Biểu đồ</button>
                    <button type="button" class="cr-view-btn" data-view="report">Báo cáo</button>
                </div>
            </div>

            <div id="crOrientationWrap" class="cr-section" style="display:none">
                <select id="crOrientation" class="cr-orientation">
                    <option value="vertical">Hiển thị dọc</option>
                    <option value="horizontal">Hiển thị ngang</option>
                </select>
            </div>

            <div class="cr-section">
                <span class="cr-label">Mối quan tâm</span>
                <div class="cr-select-wrap">
                    <button id="crInterestBtn" class="cr-select-btn" type="button">
                        <span>Bán hàng</span><span>⌄</span>
                    </button>
                    <div id="crInterestMenu" class="cr-select-menu">
                        <div class="cr-option active" data-value="sales">
                            <span>Bán hàng</span><span class="cr-check">✓</span>
                        </div>
                        <div class="cr-option" data-value="profit">
                            <span>Lợi nhuận</span><span class="cr-check"></span>
                        </div>
                        <div class="cr-option" data-value="debt">
                            <span>Công nợ</span><span class="cr-check"></span>
                        </div>
                        <div class="cr-option" data-value="items">
                            <span>Hàng bán theo khách</span><span class="cr-check"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cr-section">
                <span class="cr-label">Thời gian</span>

                <label class="cr-time-line">
                    <input id="crPresetRadio" type="radio" name="cr_time_mode" value="preset" checked>
                    <button id="crPresetBtn" class="cr-time-btn" type="button">
                        <span>Tuần này</span>
                        <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </label>

                <label class="cr-time-line">
                    <input id="crCustomRadio" type="radio" name="cr_time_mode" value="custom">
                    <button id="crCustomBtn" class="cr-time-btn" type="button">
                        <span>Tùy chỉnh</span>
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </button>
                </label>
            </div>

            <div class="cr-section">
                <label for="crCustomer" class="cr-label">Khách hàng</label>
                <input id="crCustomer" class="cr-input" type="text"
                       placeholder="Theo mã, tên, số điện thoại">
            </div>
        </aside>

        <main class="cr-main">
            <section id="crChartView" class="cr-chart-view">
                <h2 id="crChartTitle" class="cr-chart-title"></h2>
                <div id="crChart" class="cr-chart"></div>
            </section>

            <section id="crReportView" class="cr-report-view">
                <div class="cr-toolbar">
                    <svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-1"/></svg>
                    <svg viewBox="0 0 24 24"><path d="m15 14 5-5-5-5"/><path d="M20 9H10a6 6 0 0 0 0 12h1"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M11 19 4 12l7-7"/><path d="M20 19 13 12l7-7"/></svg>
                    <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg>
                    <input value="1" readonly style="width:36px;height:24px;text-align:center;border:0">
                    <span>/ 1</span>
                    <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    <svg viewBox="0 0 24 24"><path d="m13 19 7-7-7-7"/><path d="m4 19 7-7-7-7"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 13v8"/><path d="M8 17l4 4 4-4"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 14h12v8H6z"/></svg>
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                </div>

                <article id="crPaper" class="cr-paper">
                    <div class="cr-paper-body">
                        <div id="crCreated" class="cr-created"></div>
                        <div id="crReportTitle" class="cr-report-title"></div>
                        <div id="crReportSub" class="cr-report-sub"></div>

                        <table class="cr-table">
                            <thead id="crHead"></thead>
                            <tbody id="crBody"></tbody>
                        </table>
                    </div>
                </article>
            </section>

            <div id="crLoading" class="cr-loading">
                <div class="cr-loading-box">Đang tải báo cáo...</div>
            </div>
        </main>
    </div>
</div>

<div id="crPresetPop" class="cr-pop cr-preset-pop">
    <div class="cr-preset-grid">
        <div class="cr-preset-col">
            <strong>Theo ngày</strong>
            <button class="cr-preset-option" data-preset="today">Hôm nay</button>
            <button class="cr-preset-option" data-preset="yesterday">Hôm qua</button>
        </div>
        <div class="cr-preset-col">
            <strong>Theo tuần</strong>
            <button class="cr-preset-option active" data-preset="this_week">Tuần này</button>
            <button class="cr-preset-option" data-preset="last_week">Tuần trước</button>
            <button class="cr-preset-option" data-preset="last_7_days">7 ngày qua</button>
        </div>
        <div class="cr-preset-col">
            <strong>Theo tháng</strong>
            <button class="cr-preset-option" data-preset="this_month">Tháng này</button>
            <button class="cr-preset-option" data-preset="last_month">Tháng trước</button>
            <button class="cr-preset-option" data-preset="last_30_days">30 ngày qua</button>
        </div>
        <div class="cr-preset-col">
            <strong>Theo quý</strong>
            <button class="cr-preset-option" data-preset="this_quarter">Quý này</button>
            <button class="cr-preset-option" data-preset="last_quarter">Quý trước</button>
        </div>
        <div class="cr-preset-col">
            <strong>Theo năm</strong>
            <button class="cr-preset-option" data-preset="this_year">Năm nay</button>
            <button class="cr-preset-option" data-preset="last_year">Năm trước</button>
        </div>
    </div>
</div>

<div id="crRangePop" class="cr-pop cr-range-pop">
    <div id="crRangeHead" class="cr-range-head"></div>
    <div class="cr-cal-wrap">
        <div id="crCal1"></div>
        <div id="crCal2"></div>
    </div>
    <div class="cr-range-actions">
        <button id="crTodayBtn" class="cr-today-btn" type="button">Hôm nay</button>
        <div class="cr-range-actions-right">
            <button id="crRangeCancel" class="cr-btn" type="button">Bỏ qua</button>
            <button id="crRangeApply" class="cr-btn primary" type="button">Tạo báo cáo</button>
        </div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/reports/customers/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.reports.customers.data'),'e1'=>route('admin.reports.customers.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
