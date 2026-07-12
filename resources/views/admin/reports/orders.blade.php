@extends('layouts.admin')

@section('title', 'Báo cáo đặt hàng')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/orders/index-style-1.css') }}?v=1">

<div class="or-page">
    <h1 class="or-heading">Báo cáo đặt hàng</h1>

    <div class="or-shell">
        <aside class="or-sidebar">
            <button id="orExport" class="or-btn or-export" type="button">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M12 12v6"/>
                    <path d="m9 15 3 3 3-3"/>
                </svg>
                <span>Xuất tất cả</span>
            </button>

            <label class="or-label">Kiểu hiển thị <span class="ia_s_2cf3706663ed">•</span></label>
            <div class="or-pills">
                <button class="or-pill active" type="button" data-view="chart">Biểu đồ</button>
                <button class="or-pill" type="button" data-view="report">Báo cáo</button>
            </div>

            <hr class="or-line">

            <select id="orOrientation" class="or-select">
                <option value="vertical">Hiển thị dọc</option>
                <option value="horizontal">Hiển thị ngang</option>
            </select>

            <label class="or-check">
                <input id="orMergeProduct" type="checkbox" checked>
                <span>Gộp hàng hóa cùng loại</span>
            </label>
            <label class="or-check">
                <input id="orGroupCategory" type="checkbox">
                <span>Gộp theo nhóm hàng</span>
            </label>

            <label class="or-label">Mối quan tâm</label>
            <select id="orInterest" class="or-select">
                <option value="products">Hàng hóa</option>
                <option value="transactions">Giao dịch</option>
            </select>

            <label class="or-label">Thời gian đặt hàng</label>
            <label class="or-row">
                <input type="radio" name="order_time_mode" value="preset" checked>
                <button id="orOrderPresetBtn" class="or-time-btn" type="button">
                    <span>Tuần này</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            </label>
            <label class="or-row">
                <input type="radio" name="order_time_mode" value="custom">
                <button id="orOrderCustomBtn" class="or-time-btn" type="button">
                    <span>Tùy chỉnh</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                </button>
            </label>

            <label class="or-label">Thời gian giao hàng</label>
            <label class="or-row">
                <input type="radio" name="delivery_time_mode" value="preset" checked>
                <button id="orDeliveryPresetBtn" class="or-time-btn" type="button">
                    <span>Toàn thời gian</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            </label>
            <label class="or-row">
                <input type="radio" name="delivery_time_mode" value="custom">
                <button id="orDeliveryCustomBtn" class="or-time-btn" type="button">
                    <span>Tùy chỉnh</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                </button>
            </label>

            <label class="or-label">Trạng thái</label>
            <select id="orStatus" class="or-select">
                <option value="">Chọn trạng thái</option>
                @foreach($statuses as $status)
                    <option value="{{ $status['value'] }}">
                        {{ $status['label'] }}
                    </option>
                @endforeach
            </select>

            <label class="or-label">Khách hàng</label>
            <input id="orCustomer" class="or-input" type="text" placeholder="Theo mã, tên, số điện thoại">

            <label class="or-label">Hàng hóa</label>
            <input id="orProduct" class="or-input" type="text" placeholder="Theo mã, tên hàng">

            <label class="or-label">Loại hàng</label>
            <select id="orProductType" class="or-select">
                <option value="">Chọn loại hàng</option>
                @foreach($productTypes as $type)
                    <option value="{{ $type['value'] }}">
                        {{ $type['label'] }}
                    </option>
                @endforeach
            </select>

            <label class="or-label">Nhân viên</label>
            <select id="orEmployee" class="or-select">
                <option value="">Chọn nhân viên</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee['id'] }}">{{ $employee['label'] }}</option>
                @endforeach
            </select>
        </aside>

        <main id="orMain" class="or-main">
            <div id="orLoading" class="or-loading or-hide">Đang tải dữ liệu...</div>

            <div id="orChartView" class="or-chart-view">
                <div id="orChartTitle" class="or-chart-title">Top 10 hàng hóa được đặt nhiều nhất</div>
                <div id="orChartBox" class="or-chart-box"></div>
            </div>

            <div id="orReportView" class="or-hide">
                <div class="or-toolbar">↶　↷　⟳　◀　1 / 1　▶　⇩　▣　⌕　−　＋</div>
                <div id="orPaper" class="or-paper">
                    <div class="or-paper-body">
                        <div id="orCreated" class="or-created"></div>
                        <div id="orReportTitle" class="or-title"></div>
                        <div id="orReportSub" class="or-sub"></div>
                        <table class="or-table">
                            <thead id="orHead"></thead>
                            <tbody id="orBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div id="orPresetPop" class="or-pop or-preset">
    <div class="or-preset-grid">
        <div>
            <h4>Theo ngày</h4>
            <button data-preset="today">Hôm nay</button>
            <button data-preset="yesterday">Hôm qua</button>
        </div>
        <div>
            <h4>Theo tuần</h4>
            <button data-preset="this_week">Tuần này</button>
            <button data-preset="last_week">Tuần trước</button>
            <button data-preset="last_7_days">7 ngày qua</button>
        </div>
        <div>
            <h4>Theo tháng</h4>
            <button data-preset="this_month">Tháng này</button>
            <button data-preset="last_month">Tháng trước</button>
        </div>
        <div>
            <h4>Khác</h4>
            <button data-preset="all">Toàn thời gian</button>
        </div>
        <div></div>
    </div>
</div>

<div id="orRangeModal" class="or-pop or-modal">
    <div id="orRangeCaption" class="or-modal-head"></div>
    <div class="or-calendar-wrap">
        <div>
            <div class="or-calendar-head">
                <button type="button" data-cal-prev>‹</button>
                <span id="orCalTitle1" class="or-calendar-title"></span>
                <span></span>
            </div>
            <div class="or-week"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>
            <div id="orCalDays1" class="or-days"></div>
        </div>
        <div>
            <div class="or-calendar-head">
                <span></span>
                <span id="orCalTitle2" class="or-calendar-title"></span>
                <button type="button" data-cal-next>›</button>
            </div>
            <div class="or-week"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>
            <div id="orCalDays2" class="or-days"></div>
        </div>
    </div>
    <div class="or-modal-actions">
        <button id="orRangeCancel" type="button">Bỏ qua</button>
        <button id="orRangeApply" class="primary" type="button">Tạo báo cáo</button>
    </div>
</div>

<script
    src="{{ asset('assets/admin/reports/orders/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.reports.orders.data'),'e1'=>route('admin.reports.orders.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
