@extends('layouts.admin')

@section('title', 'Báo cáo bán hàng')

@section('content')
<style>
:root{--sr-blue:#0d75ea;--sr-border:#d5dde7;--sr-text:#1f2937;--sr-muted:#7b8794;--sr-bg:#f4f6f8;--sr-viewer:#909ca9}
.sr-page{padding:0 16px 16px;color:var(--sr-text)}
.sr-title{font-size:24px;font-weight:700;margin:10px 0 18px}
.sr-shell{display:grid;grid-template-columns:244px minmax(0,1fr);gap:12px;height:calc(100vh - 164px);min-height:610px}
.sr-sidebar{background:#fff;border-radius:8px;padding:14px 12px;overflow-y:auto;overflow-x:hidden;box-shadow:0 0 0 1px rgba(15,23,42,.02)}
.sr-sidebar::-webkit-scrollbar{width:5px}.sr-sidebar::-webkit-scrollbar-thumb{background:#9aa7b5;border-radius:99px}
.sr-main{min-width:0;position:relative}
.sr-block{margin-bottom:16px}.sr-label{display:block;font-size:14px;font-weight:700;margin-bottom:8px}.sr-sep{border:0;border-top:1px solid #e6eaf0;margin:16px 0}
.sr-btn,.sr-field,.sr-select,.sr-input{height:34px;border:1px solid var(--sr-border);border-radius:7px;background:#fff;font:inherit;color:var(--sr-text)}
.sr-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:0 12px;cursor:pointer}.sr-btn:hover{border-color:#9fb4ca}.sr-btn svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.sr-btn.full{width:100%;justify-content:flex-start}.sr-btn.primary{background:var(--sr-blue);border-color:var(--sr-blue);color:#fff;font-weight:600}.sr-btn.ghost.active{background:var(--sr-blue);border-color:var(--sr-blue);color:#fff}
.sr-toggle{display:flex;gap:7px}.sr-toggle .sr-btn{border-radius:18px;padding:0 14px}
.sr-select,.sr-input{width:100%;padding:0 10px;font-size:14px}.sr-select:disabled{background:#f8fafc;color:#94a3b8}
.sr-radio-row{display:grid;grid-template-columns:16px minmax(0,1fr);align-items:center;gap:8px;margin:8px 0}.sr-radio-row input[type=radio]{appearance:auto!important;-webkit-appearance:radio!important;width:16px!important;height:16px!important;margin:0!important;accent-color:var(--sr-blue)}
.sr-field{width:100%;display:flex;align-items:center;justify-content:space-between;padding:0 10px;cursor:pointer;font-size:14px}.sr-field strong{font-weight:500}.sr-field svg{width:16px;height:16px;stroke:#5f6b78;fill:none;stroke-width:1.8}
.sr-main-panel{height:100%;border-radius:8px;overflow:hidden;background:#fff}
.sr-chart-panel{height:100%;display:flex;flex-direction:column;background:#fff;padding:10px 12px 0}.sr-chart-title{text-align:center;font-size:17px;margin:2px 0 6px;color:#475569}.sr-chart-wrap{position:relative;flex:1;min-height:430px}.sr-chart-wrap canvas{width:100%;height:100%;display:block}
.sr-report-panel{height:100%;background:var(--sr-viewer);overflow:auto;padding:0 16px 18px}
.sr-toolbar{position:sticky;top:0;height:42px;background:var(--sr-viewer);display:flex;justify-content:center;align-items:center;gap:9px;color:#fff;z-index:5}
.sr-tool{width:24px;height:24px;border:0;background:transparent;color:#fff;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;opacity:.94}.sr-tool svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}.sr-pagebox{width:36px;height:24px;border:0;text-align:center;background:#fff;color:#111827}
.sr-paper{background:#fff;margin:0 auto;box-shadow:0 1px 8px rgba(15,23,42,.2);transform-origin:top center}.sr-paper.vertical{width:820px;min-height:1160px}.sr-paper.horizontal{width:1120px;min-height:790px}.sr-paper-body{padding:18px 14px 32px}
.sr-created{font-size:12px;margin-bottom:4px}.sr-paper-title{text-align:center;font-size:25px;font-weight:700;margin:0 0 10px}.sr-paper-sub{text-align:center;font-size:13px;line-height:1.9;margin-bottom:12px}
.sr-table{width:100%;border-collapse:collapse;font-size:13px}.sr-table th{background:#aee5ff;border:1px solid #cfdce5;padding:10px 8px;text-align:center;font-weight:700}.sr-table td{border-bottom:1px solid #d9dee5;padding:10px 8px;text-align:right}.sr-table td:first-child{text-align:left}.sr-table tr.summary td{background:#fff8d8;font-weight:700}.sr-date-link{color:#0b74d9;font-weight:700}.sr-empty{text-align:center!important;color:#64748b;padding:30px!important}
.sr-pop{position:fixed;z-index:9999;display:none;background:#fff;border-radius:10px;box-shadow:0 16px 40px rgba(15,23,42,.26)}.sr-pop.show{display:block}
.sr-range-menu{width:710px;padding:18px 16px}.sr-range-cols{display:grid;grid-template-columns:repeat(5,1fr);gap:20px}.sr-range-col b{display:block;font-size:14px;margin-bottom:10px}.sr-range-chip{display:block;width:max-content;max-width:100%;height:34px;padding:0 14px;margin:7px 0;border:1px solid #d7dee7;border-radius:18px;background:#fff;cursor:pointer}.sr-range-chip.active,.sr-range-chip:hover{background:var(--sr-blue);border-color:var(--sr-blue);color:#fff}
.sr-overlay{position:fixed;inset:0;background:rgba(15,23,42,.25);display:none;align-items:center;justify-content:center;z-index:10000}.sr-overlay.show{display:flex}.sr-range-modal{width:600px;background:#fff;border-radius:12px;box-shadow:0 18px 50px rgba(15,23,42,.3);overflow:hidden}.sr-range-head{padding:16px 18px 8px;font-size:14px;color:#64748b}.sr-range-head strong{color:#111827}.sr-cal-wrap{display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:10px 18px 18px}.sr-cal-head{display:flex;justify-content:space-between;align-items:center;padding:0 0 10px;border-bottom:1px solid #eef1f4}.sr-cal-head button{width:30px;height:30px;border:1px solid #d8e0e8;border-radius:7px;background:#fff;cursor:pointer}.sr-cal-title{font-weight:600}.sr-cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;padding-top:8px}.sr-cal-grid .dow{text-align:center;color:#98a4b2;font-size:12px;padding:5px 0}.sr-cal-grid button{height:34px;border:0;border-radius:50%;background:#fff;cursor:pointer}.sr-cal-grid button.muted{color:#a8b1bc}.sr-cal-grid button.in-range{background:#eaf3ff;border-radius:0}.sr-cal-grid button.selected{background:var(--sr-blue);color:#fff}.sr-range-footer{border-top:1px solid #e8edf2;padding:12px 16px;display:flex;align-items:center;justify-content:space-between}.sr-range-actions{display:flex;gap:8px}
.sr-loading{position:absolute;inset:0;background:rgba(255,255,255,.55);display:none;align-items:center;justify-content:center;z-index:20}.sr-loading.show{display:flex}.sr-spinner{width:38px;height:38px;border:4px solid #dbeafe;border-top-color:var(--sr-blue);border-radius:50%;animation:sr-spin .8s linear infinite}@keyframes sr-spin{to{transform:rotate(360deg)}}
.sr-hidden{display:none!important}.sr-meta-note{font-size:12px;color:#94a3b8;margin-top:5px}
@media(max-width:1100px){.sr-shell{grid-template-columns:220px minmax(0,1fr)}.sr-range-menu{width:650px}.sr-paper.vertical{width:760px}.sr-paper.horizontal{width:1020px}}
@media print{body *{visibility:hidden!important}.sr-paper,.sr-paper *{visibility:visible!important}.sr-paper{position:absolute;left:0;top:0;box-shadow:none}.sr-toolbar,.sr-sidebar,.sr-title{display:none!important}}
</style>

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

<script>
(() => {
    const DATA_URL = @json(route('admin.reports.sales.data'));
    const EXPORT_URL = @json(route('admin.reports.sales.export'));

    const state = {
        view: 'chart',
        display: 'vertical',
        interest: 'time',
        range: 'this_week',
        from: '',
        to: '',
        delivery_mode: '',
        channel: '',
        zoom: 1,
        payload: null,
    };

    const labels = {
        today: 'Hôm nay', yesterday: 'Hôm qua', this_week: 'Tuần này', last_week: 'Tuần trước',
        last_7_days: '7 ngày qua', this_month: 'Tháng này', last_month: 'Tháng trước',
        last_30_days: '30 ngày qua', this_quarter: 'Quý này', last_quarter: 'Quý trước',
        this_year: 'Năm nay', last_year: 'Năm trước'
    };

    const $ = id => document.getElementById(id);
    const loading = $('loading');
    const interestFilter = $('interestFilter');
    const displayMode = $('displayMode');
    const deliveryMode = $('deliveryMode');
    const channelFilter = $('channelFilter');
    const rangeMenu = $('rangeMenu');
    const rangeOverlay = $('rangeOverlay');
    const quickRangeButton = $('quickRangeButton');
    const quickRangeLabel = $('quickRangeLabel');
    const customRangeText = $('customRangeText');
    const chartPanel = $('chartPanel');
    const reportPanel = $('reportPanel');
    const paper = $('paper');
    const canvas = $('salesChart');

    function params() {
        return new URLSearchParams({
            view: state.view,
            display: state.display,
            interest: state.interest,
            range: state.range,
            from: state.from,
            to: state.to,
            delivery_mode: state.delivery_mode,
            channel: state.channel,
        });
    }

    async function loadReport() {
        loading.classList.add('show');
        try {
            const response = await fetch(`${DATA_URL}?${params().toString()}`, {
                headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const data = await response.json();
            state.payload = data;
            applyMeta(data.meta || {});
            render(data);
        } catch (error) {
            console.error(error);
            $('chartTitle').textContent = 'Không tải được dữ liệu báo cáo';
            $('reportBody').innerHTML = '<tr><td class="sr-empty">Không tải được dữ liệu</td></tr>';
        } finally {
            loading.classList.remove('show');
        }
    }

    function applyMeta(meta) {
        const current = channelFilter.value;
        channelFilter.innerHTML = '<option value="">Tất cả</option>';
        (meta.channels || []).forEach(item => {
            const option = document.createElement('option');
            option.value = item.value;
            option.textContent = item.label;
            channelFilter.appendChild(option);
        });
        if ([...channelFilter.options].some(option => option.value === current)) channelFilter.value = current;
    }

    function render(data) {
        if (state.view === 'chart') {
            chartPanel.classList.remove('sr-hidden');
            reportPanel.classList.add('sr-hidden');
            $('chartTitle').textContent = data.chart?.title || '';
            requestAnimationFrame(() => drawChart(data.chart || {labels: [], values: []}));
        } else {
            chartPanel.classList.add('sr-hidden');
            reportPanel.classList.remove('sr-hidden');
            renderReport(data);
        }
    }

    function renderReport(data) {
        paper.className = `sr-paper ${state.display}`;
        paper.style.transform = `scale(${state.zoom})`;
        $('reportCreated').textContent = `Ngày lập: ${data.generated_at || ''}`;
        $('reportTitle').textContent = data.title || '';
        $('reportSub').innerHTML = `${escapeHtml(data.range_label || '')}<br>Chi nhánh: ${escapeHtml(data.branch || 'Chi nhánh trung tâm')}<br>Bảng giá: Tất cả`;

        const columns = data.columns || [];
        $('reportHead').innerHTML = `<tr>${columns.map(column => `<th>${escapeHtml(column.label)}</th>`).join('')}</tr>`;

        let body = `<tr class="summary">${columns.map(column => `<td>${formatCell(data.summary?.[column.key], column.type, column.key)}</td>`).join('')}</tr>`;
        if (!(data.rows || []).length) {
            body += `<tr><td class="sr-empty" colspan="${columns.length || 1}">Không có dữ liệu phù hợp</td></tr>`;
        } else {
            body += data.rows.map(row => `<tr>${columns.map(column => `<td>${formatCell(row[column.key], column.type, column.key)}</td>`).join('')}</tr>`).join('');
        }
        $('reportBody').innerHTML = body;
    }

    function formatCell(value, type, key) {
        if (type === 'money') return formatMoney(value);
        if (type === 'number') return formatNumber(value);
        if (key === 'label' && value && /^\d{2}\/\d{2}\/\d{4}$/.test(String(value))) return `<span class="sr-date-link">⊞ ${escapeHtml(value)}</span>`;
        return escapeHtml(value ?? '');
    }

    function formatMoney(value) { return Number(value || 0).toLocaleString('vi-VN'); }
    function formatNumber(value) { return Number(value || 0).toLocaleString('vi-VN'); }
    function escapeHtml(value) { return String(value ?? '').replace(/[&<>'"]/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[char])); }

    function drawChart(chart) {
        const ctx = canvas.getContext('2d');
        const rect = canvas.parentElement.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;
        canvas.width = Math.max(700, rect.width) * dpr;
        canvas.height = Math.max(430, rect.height) * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const width = canvas.width / dpr;
        const height = canvas.height / dpr;
        ctx.clearRect(0, 0, width, height);

        const labelsData = chart.labels || [];
        const values = (chart.values || []).map(Number);
        const left = 58, right = 20, top = 22, bottom = 42;
        const plotW = width - left - right;
        const plotH = height - top - bottom;

        if (!labelsData.length) {
            ctx.fillStyle = '#64748b';
            ctx.font = '14px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('Không có dữ liệu phù hợp', width / 2, height / 2);
            return;
        }

        let min = Math.min(0, ...values);
        let max = Math.max(0, ...values);
        if (max === min) max = min + 1;
        const pad = (max - min) * .08;
        max += pad;
        min -= pad;
        const y = value => top + (max - value) / (max - min) * plotH;
        const zeroY = y(0);

        ctx.strokeStyle = '#d7dde4';
        ctx.lineWidth = 1;
        ctx.font = '12px Arial';
        ctx.fillStyle = '#64748b';
        ctx.textAlign = 'right';

        for (let i = 0; i <= 10; i++) {
            const value = min + (max - min) * (10 - i) / 10;
            const yy = top + plotH * i / 10;
            ctx.beginPath(); ctx.moveTo(left, yy); ctx.lineTo(width - right, yy); ctx.stroke();
            ctx.fillText(compactMoney(value), left - 7, yy + 4);
        }

        const step = plotW / labelsData.length;
        const barW = Math.min(42, Math.max(12, step * .34));
        ctx.textAlign = 'center';
        ctx.fillStyle = '#0d75ea';

        labelsData.forEach((label, index) => {
            const value = values[index] || 0;
            const x = left + step * index + step / 2;
            const valueY = y(value);
            ctx.fillRect(x - barW / 2, Math.min(valueY, zeroY), barW, Math.max(1, Math.abs(zeroY - valueY)));
            ctx.fillStyle = '#475569';
            ctx.fillText(String(label), x, height - 17);
            ctx.fillStyle = '#0d75ea';
        });
    }

    function compactMoney(value) {
        const abs = Math.abs(value);
        if (abs >= 1e9) return `${Math.round(value / 1e9 * 10) / 10} tỷ`;
        if (abs >= 1e6) return `${Math.round(value / 1e6)} tr`;
        if (abs >= 1e3) return `${Math.round(value / 1e3)} k`;
        return `${Math.round(value)}`;
    }

    function setView(view) {
        state.view = view;
        document.querySelectorAll('[data-view]').forEach(button => button.classList.toggle('active', button.dataset.view === view));
        document.querySelectorAll('.sr-report-only').forEach(element => element.classList.toggle('sr-hidden', view !== 'report'));
        render(state.payload || {chart:{labels:[],values:[]},columns:[],rows:[],summary:{}});
        loadReport();
    }

    document.querySelectorAll('[data-view]').forEach(button => button.addEventListener('click', () => setView(button.dataset.view)));

    interestFilter.addEventListener('change', () => { state.interest = interestFilter.value; loadReport(); });
    displayMode.addEventListener('change', () => { state.display = displayMode.value; if (state.payload) renderReport(state.payload); });
    deliveryMode.addEventListener('change', () => { state.delivery_mode = deliveryMode.value; loadReport(); });
    channelFilter.addEventListener('change', () => { state.channel = channelFilter.value; loadReport(); });

    quickRangeButton.addEventListener('click', event => {
        event.stopPropagation();
        $('quickRangeRadio').checked = true;
        positionPopover(rangeMenu, quickRangeButton, 8, -2);
        rangeMenu.classList.toggle('show');
    });

    document.querySelectorAll('[data-range]').forEach(button => button.addEventListener('click', () => {
        state.range = button.dataset.range;
        state.from = '';
        state.to = '';
        quickRangeLabel.textContent = labels[state.range] || button.textContent;
        customRangeText.classList.add('sr-hidden');
        document.querySelectorAll('[data-range]').forEach(item => item.classList.toggle('active', item.dataset.range === state.range));
        $('quickRangeRadio').checked = true;
        rangeMenu.classList.remove('show');
        loadReport();
    }));

    $('customRangeButton').addEventListener('click', () => {
        $('customRangeRadio').checked = true;
        openRangeModal();
    });

    document.addEventListener('click', event => {
        if (!rangeMenu.contains(event.target) && !quickRangeButton.contains(event.target)) rangeMenu.classList.remove('show');
    });

    function positionPopover(popover, anchor, topGap = 6, leftShift = 0) {
        const rect = anchor.getBoundingClientRect();
        const maxLeft = window.innerWidth - popover.offsetWidth - 12;
        popover.style.top = `${Math.min(window.innerHeight - 120, rect.bottom + topGap)}px`;
        popover.style.left = `${Math.max(12, Math.min(maxLeft, rect.left + leftShift))}px`;
    }

    let leftMonth = new Date();
    leftMonth.setDate(1);
    let selectedFrom = new Date();
    let selectedTo = new Date();

    function openRangeModal() {
        selectedFrom = parseDate(state.from) || new Date();
        selectedTo = parseDate(state.to) || new Date();
        leftMonth = new Date(selectedFrom.getFullYear(), selectedFrom.getMonth(), 1);
        rangeOverlay.classList.add('show');
        renderCalendars();
    }

    function renderCalendars() {
        $('fromLabel').textContent = formatDate(selectedFrom);
        $('toLabel').textContent = formatDate(selectedTo);
        renderCalendar($('leftCalendar'), leftMonth, 'left');
        const rightMonth = new Date(leftMonth.getFullYear(), leftMonth.getMonth() + 1, 1);
        renderCalendar($('rightCalendar'), rightMonth, 'right');
    }

    function renderCalendar(container, monthDate, side) {
        const year = monthDate.getFullYear();
        const month = monthDate.getMonth();
        const first = new Date(year, month, 1);
        const start = (first.getDay() + 6) % 7;
        const days = new Date(year, month + 1, 0).getDate();
        const previousDays = new Date(year, month, 0).getDate();
        let cells = '';
        ['T2','T3','T4','T5','T6','T7','CN'].forEach(day => cells += `<div class="dow">${day}</div>`);

        for (let index = 0; index < 42; index++) {
            let day, date, muted = false;
            if (index < start) {
                day = previousDays - start + index + 1;
                date = new Date(year, month - 1, day);
                muted = true;
            } else if (index >= start + days) {
                day = index - start - days + 1;
                date = new Date(year, month + 1, day);
                muted = true;
            } else {
                day = index - start + 1;
                date = new Date(year, month, day);
            }
            const selected = sameDay(date, selectedFrom) || sameDay(date, selectedTo);
            const inRange = date > selectedFrom && date < selectedTo;
            cells += `<button type="button" class="${muted?'muted ':''}${selected?'selected ':''}${inRange?'in-range':''}" data-date="${date.toISOString()}">${day}</button>`;
        }

        container.innerHTML = `
            <div class="sr-cal-head">
                <button type="button" data-nav="prev">‹</button>
                <span class="sr-cal-title">Tháng ${month + 1} ${year}</span>
                <button type="button" data-nav="next">›</button>
            </div>
            <div class="sr-cal-grid">${cells}</div>`;

        container.querySelector('[data-nav="prev"]').addEventListener('click', () => { leftMonth = new Date(leftMonth.getFullYear(), leftMonth.getMonth() - 1, 1); renderCalendars(); });
        container.querySelector('[data-nav="next"]').addEventListener('click', () => { leftMonth = new Date(leftMonth.getFullYear(), leftMonth.getMonth() + 1, 1); renderCalendars(); });
        container.querySelectorAll('[data-date]').forEach(button => button.addEventListener('click', () => selectDate(new Date(button.dataset.date))));
    }

    function selectDate(date) {
        if (!selectedFrom || selectedTo || date < selectedFrom) {
            selectedFrom = date;
            selectedTo = null;
        } else {
            selectedTo = date;
        }
        if (!selectedTo) selectedTo = selectedFrom;
        renderCalendars();
    }

    $('todayRange').addEventListener('click', () => { selectedFrom = new Date(); selectedTo = new Date(); renderCalendars(); });
    $('cancelRange').addEventListener('click', () => rangeOverlay.classList.remove('show'));
    $('applyRange').addEventListener('click', () => {
        state.range = 'custom';
        state.from = formatDate(selectedFrom);
        state.to = formatDate(selectedTo || selectedFrom);
        customRangeText.textContent = `${state.from} - ${state.to}`;
        customRangeText.classList.remove('sr-hidden');
        rangeOverlay.classList.remove('show');
        loadReport();
    });
    rangeOverlay.addEventListener('click', event => { if (event.target === rangeOverlay) rangeOverlay.classList.remove('show'); });

    function parseDate(value) {
        if (!value) return null;
        const parts = value.split('/').map(Number);
        if (parts.length !== 3) return null;
        return new Date(parts[2], parts[1] - 1, parts[0]);
    }
    function formatDate(date) { return `${String(date.getDate()).padStart(2,'0')}/${String(date.getMonth()+1).padStart(2,'0')}/${date.getFullYear()}`; }
    function sameDay(a, b) { return a && b && a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate(); }

    function exportCurrent() { window.location.href = `${EXPORT_URL}?${params().toString()}`; }
    $('exportAll').addEventListener('click', exportCurrent);
    $('downloadReport').addEventListener('click', exportCurrent);
    $('cloudDownload').addEventListener('click', exportCurrent);
    $('refreshReport').addEventListener('click', loadReport);
    $('printReport').addEventListener('click', () => window.print());
    $('zoomOut').addEventListener('click', () => { state.zoom = Math.max(.7, state.zoom - .1); paper.style.transform = `scale(${state.zoom})`; });
    $('zoomIn').addEventListener('click', () => { state.zoom = Math.min(1.4, state.zoom + .1); paper.style.transform = `scale(${state.zoom})`; });
    $('fullScreen').addEventListener('click', () => reportPanel.requestFullscreen?.());
    window.addEventListener('resize', () => { if (state.view === 'chart' && state.payload) drawChart(state.payload.chart || {}); });

    loadReport();
})();
</script>

{{-- APPLE_SALES_FIXED_SIDEBAR_START --}}
<style>
/* Chỉ khóa cuộn tại trang Báo cáo bán hàng */
body.apple-sales-page-lock {
    overflow: hidden !important;
}

/* Khung chứa cột lọc và nội dung báo cáo */
.apple-sales-scroll-layout {
    min-height: 0 !important;
    overflow: hidden !important;
    align-items: stretch !important;
}

/* Cột bộ lọc bên trái */
.apple-sales-fixed-sidebar {
    height: 100% !important;
    min-height: 0 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    position: relative !important;
    top: auto !important;
    align-self: stretch !important;
    overscroll-behavior: contain;
}

/* Nội dung báo cáo bên phải */
.apple-sales-scroll-main {
    height: 100% !important;
    min-width: 0 !important;
    min-height: 0 !important;
    overflow-y: auto !important;
    overflow-x: auto !important;
    overscroll-behavior: contain;
}

/* Thanh cuộn cột trái */
.apple-sales-fixed-sidebar::-webkit-scrollbar {
    width: 5px;
}

.apple-sales-fixed-sidebar::-webkit-scrollbar-thumb {
    background: #94a3b8;
    border-radius: 999px;
}

.apple-sales-fixed-sidebar::-webkit-scrollbar-track {
    background: transparent;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector(
        '.sr-sidebar, .sales-report-sidebar, .report-sidebar, .sales-sidebar, aside'
    );

    if (!sidebar) {
        console.warn('Không tìm thấy cột bộ lọc Báo cáo bán hàng.');
        return;
    }

    const layout = sidebar.parentElement;

    const main =
        layout.querySelector(
            ':scope > .sr-main, ' +
            ':scope > .sales-report-main, ' +
            ':scope > .report-main, ' +
            ':scope > .sales-main, ' +
            ':scope > main, ' +
            ':scope > section'
        ) ||
        Array.from(layout.children).find(function (element) {
            return element !== sidebar;
        });

    if (!layout || !main) {
        console.warn('Không xác định được khung nội dung Báo cáo bán hàng.');
        return;
    }

    document.body.classList.add('apple-sales-page-lock');
    layout.classList.add('apple-sales-scroll-layout');
    sidebar.classList.add('apple-sales-fixed-sidebar');
    main.classList.add('apple-sales-scroll-main');

    function setSalesReportHeight() {
        const top = Math.max(0, Math.round(layout.getBoundingClientRect().top));
        const bottomGap = 0;

        layout.style.height =
            'calc(100vh - ' + (top + bottomGap) + 'px)';
    }

    setSalesReportHeight();

    window.addEventListener('resize', setSalesReportHeight);
});
</script>
{{-- APPLE_SALES_FIXED_SIDEBAR_END --}}

@endsection

