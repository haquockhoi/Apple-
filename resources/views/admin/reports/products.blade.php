@extends('layouts.admin')

@section('title', 'Báo cáo hàng hóa')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/products/index-style-1.css') }}?v=5">

<div class="pr-page">
    <h1 class="pr-title">Báo cáo hàng hóa</h1>

    <aside class="pr-sidebar">
        <div class="pr-section">
            <button id="prExport" type="button" class="pr-btn pr-export">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M12 12v6"/><path d="m9 15 3 3 3-3"/></svg>
                <span>Xuất tất cả</span>
            </button>
        </div>

        <div class="pr-section">
            <label class="pr-label">Kiểu hiển thị <span class="pr-dot">•</span></label>
            <div class="pr-row">
                <button type="button" class="pr-pill active" data-view="chart">Biểu đồ</button>
                <button type="button" class="pr-pill" data-view="report">Báo cáo</button>
            </div>
            <select id="prOrientation" class="pr-control ia_s_6b99de8b696f">
                <option value="vertical">Hiển thị dọc</option>
                <option value="horizontal">Hiển thị ngang</option>
            </select>
        </div>

        <div class="pr-section">
            <label class="pr-row"><input id="prMerge" type="checkbox" class="pr-check"><span>Gộp hàng hóa cùng loại</span></label>
            <label class="pr-row"><input id="prGroupCategory" type="checkbox" class="pr-check"><span>Gộp theo nhóm hàng</span></label>
        </div>

        <div class="pr-section">
            <label class="pr-label">Mối quan tâm</label>
            <select id="prInterest" class="pr-control">
                <option value="sales">Bán hàng</option>
                <option value="profit">Lợi nhuận</option>
                <option value="inventory_value">Giá trị kho</option>
                <option value="stock_summary">Xuất nhập tồn</option>
                <option value="stock_detail">Xuất nhập tồn chi tiết</option>
            </select>
        </div>

        <div class="pr-section">
            <label class="pr-label">Thời gian</label>
            <label class="pr-time-line">
                <input id="prPresetRadio" type="radio" name="pr_time" class="pr-radio" checked>
                <button id="prPresetBtn" type="button" class="pr-btn"><span>Tuần này</span><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
            </label>
            <label class="pr-time-line">
                <input id="prCustomRadio" type="radio" name="pr_time" class="pr-radio">
                <button id="prCustomBtn" type="button" class="pr-btn"><span>Tùy chỉnh</span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></button>
            </label>
        </div>

        <div class="pr-section">
            <label class="pr-label">Hàng hóa</label>
            <input id="prProduct" class="pr-control" placeholder="Theo mã, tên hàng">
        </div>

        <div class="pr-section">
            <label class="pr-label">Loại hàng</label>
            <select id="prType" class="pr-control">
                <option value="">Chọn loại hàng</option>
                @foreach($productTypes as $type)
                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="pr-section">
            <label class="pr-label">Nhóm hàng</label>
            <button id="prCategoryBtn" type="button" class="pr-btn"><span>Chọn nhóm hàng</span><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
        </div>
    </aside>

    <section id="prMain" class="pr-main chart-mode">
        <div id="prChartWrap" class="pr-chart-wrap"></div>
        <div class="ia_s_6b99de8b696f" id="prReportWrap">
            <div class="pr-toolbar">
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-1"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m15 14 5-5-5-5"/><path d="M20 9H10a6 6 0 0 0 0 12h1"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M11 19 4 12l7-7"/><path d="M20 19 13 12l7-7"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></span>
                <input class="ia_s_45a8440e5a11" value="1"><span>/ 1</span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m13 19 7-7-7-7"/><path d="m4 19 7-7-7-7"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M12 13v8"/><path d="M8 17l4 4 4-4"/><path d="M20.4 16.4A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M5 12h14"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span>
            </div>
            <div id="prPaper" class="pr-paper vertical">
                <div class="pr-paper-body">
                    <div id="prCreated" class="pr-created"></div>
                    <div id="prReportTitle" class="pr-report-title"></div>
                    <div id="prReportSub" class="pr-report-sub"></div>
                    <div id="prNote" class="pr-note"></div>
                    <table class="pr-table"><thead id="prHead"></thead><tbody id="prBody"></tbody></table>
                </div>
            </div>
        </div>
    </section>
</div>

<div id="prPresetPop" class="pr-pop pr-preset">
    <div class="pr-preset-grid">
        <div><h4>Theo ngày</h4><button class="pr-chip" data-preset="today">Hôm nay</button><button class="pr-chip" data-preset="yesterday">Hôm qua</button></div>
        <div><h4>Theo tuần</h4><button class="pr-chip active" data-preset="this_week">Tuần này</button><button class="pr-chip" data-preset="last_week">Tuần trước</button><button class="pr-chip" data-preset="last_7_days">7 ngày qua</button></div>
        <div><h4>Theo tháng</h4><button class="pr-chip" data-preset="this_month">Tháng này</button><button class="pr-chip" data-preset="last_month">Tháng trước</button><button class="pr-chip" data-preset="last_30_days">30 ngày qua</button></div>
        <div><h4>Theo quý</h4><button class="pr-chip" data-preset="this_quarter">Quý này</button><button class="pr-chip" data-preset="last_quarter">Quý trước</button></div>
        <div><h4>Theo năm</h4><button class="pr-chip" data-preset="this_year">Năm nay</button><button class="pr-chip" data-preset="last_year">Năm trước</button></div>
    </div>
</div>

<div id="prRangePop" class="pr-pop pr-range">
    <div id="prRangeHead" class="pr-range-head"></div>
    <div class="pr-cal-wrap"><div id="prCal1"></div><div id="prCal2"></div></div>
    <div class="pr-range-foot"><button id="prToday" class="pr-link" type="button">Hôm nay</button><div><button id="prCancelRange" type="button">Bỏ qua</button><button id="prApplyRange" class="primary" type="button">Tạo báo cáo</button></div></div>
</div>

<div id="prCategoryPop" class="pr-pop pr-category">
    <div class="pr-cat-head">Nhóm hàng</div>
    <div class="pr-cat-search"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg><input id="prCategorySearch" placeholder="Tìm kiếm"></div>
    <div id="prCategoryList" class="pr-cat-list"></div>
    <div class="pr-cat-foot"><button id="prSelectAllCat" class="pr-link" type="button">Chọn tất cả</button><button id="prApplyCat" class="pr-primary" type="button">Áp dụng</button></div>
</div>

<script
    src="{{ asset('assets/admin/reports/products/manual-script-1.js') }}?v=5"
    data-config="{{ json_encode(['e0'=>$categories,'e1'=>route('admin.reports.products.data'),'e2'=>route('admin.reports.products.export')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

{{-- PRODUCT_REPORT_GROUP_CHECKBOX_TOGGLE_V2 --}}
<script src="{{ asset('assets/admin/reports/products/index-script-1.js') }}?v=2"></script>

<script src="{{ asset('assets/admin/reports/products/kiot-ui-fix-v2.js') }}?v=2"></script>
@endsection
