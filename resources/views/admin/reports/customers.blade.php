@extends('layouts.admin')

@section('title', 'Báo cáo khách hàng')

@section('content')
<style>
.cr-page{
    --cr-blue:#0d78f2;
    --cr-border:#d8e0e9;
    --cr-bg:#eef3f8;
    --cr-gray:#8e9aa7;
    max-width:1450px;
    margin:0 auto;
    padding:16px 14px 18px;
}
.cr-title{
    margin:0 0 14px;
    font-size:24px;
    font-weight:700;
    color:#111827;
}
.cr-layout{
    display:grid;
    grid-template-columns:244px minmax(0,1fr);
    gap:12px;
    min-height:calc(100vh - 230px);
}
.cr-sidebar{
    background:#fff;
    border-radius:8px;
    padding:12px;
    height:calc(100vh - 235px);
    overflow:auto;
    position:sticky;
    top:0;
}
.cr-sidebar::-webkit-scrollbar{width:5px}
.cr-sidebar::-webkit-scrollbar-thumb{background:#9aa5b1;border-radius:99px}
.cr-export{
    width:100%;
    height:34px;
    border:1px solid var(--cr-border);
    border-radius:7px;
    background:#fff;
    display:flex;
    align-items:center;
    gap:8px;
    padding:0 12px;
    cursor:pointer;
    font-weight:600;
}
.cr-export svg,.cr-time-btn svg{
    width:17px;
    height:17px;
    fill:none;
    stroke:#465568;
    stroke-width:1.8;
    stroke-linecap:round;
    stroke-linejoin:round;
}
.cr-section{
    padding:13px 0;
    border-bottom:1px solid #e6ebf0;
}
.cr-section:last-child{border-bottom:0}
.cr-label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:700;
}
.cr-view-switch{
    display:flex;
    gap:8px;
}
.cr-view-btn{
    height:34px;
    padding:0 15px;
    border:1px solid var(--cr-border);
    border-radius:18px;
    background:#fff;
    cursor:pointer;
}
.cr-view-btn.active{
    border-color:var(--cr-blue);
    background:var(--cr-blue);
    color:#fff;
}
.cr-select-wrap{position:relative}
.cr-select-btn,.cr-time-btn,.cr-input,.cr-orientation{
    width:100%;
    height:34px;
    border:1px solid var(--cr-border);
    border-radius:7px;
    background:#fff;
    padding:0 10px;
    font-size:14px;
}
.cr-select-btn,.cr-time-btn{
    display:flex;
    align-items:center;
    justify-content:space-between;
    cursor:pointer;
}
.cr-select-menu{
    display:none;
    position:absolute;
    top:calc(100% + 2px);
    left:0;
    right:0;
    z-index:50;
    border-radius:8px;
    background:#fff;
    box-shadow:0 12px 28px rgba(15,23,42,.18);
    overflow:hidden;
}
.cr-select-menu.show{display:block}
.cr-option{
    min-height:39px;
    padding:10px 16px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    cursor:pointer;
}
.cr-option:hover{background:#f4f8fd}
.cr-option.active{background:#eef6ff}
.cr-check{color:var(--cr-blue);font-weight:800}
.cr-time-line{
    display:grid;
    grid-template-columns:16px minmax(0,1fr);
    gap:8px;
    align-items:center;
    margin:8px 0;
}
.cr-time-line input{
    width:16px;
    height:16px;
    margin:0;
    accent-color:var(--cr-blue);
}
.cr-main{
    min-width:0;
    background:#fff;
    border-radius:8px;
    overflow:hidden;
    position:relative;
}
.cr-chart-view{
    padding:16px 18px 24px;
    min-height:590px;
}
.cr-chart-title{
    text-align:center;
    font-size:16px;
    margin:0 0 22px;
    color:#334155;
}
.cr-chart{
    min-height:470px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    gap:24px;
}
.cr-chart-empty{
    color:#718096;
    text-align:center;
    padding:150px 10px;
}
.cr-bar-row{
    display:grid;
    grid-template-columns:120px minmax(0,1fr);
    align-items:center;
    gap:10px;
}
.cr-bar-label{
    font-size:13px;
    text-align:right;
    color:#475569;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}
.cr-bar-track{
    min-height:30px;
    position:relative;
    border-left:1px solid #cfd7df;
    background:
        repeating-linear-gradient(
            to right,
            transparent 0,
            transparent calc(10% - 1px),
            #d7dde3 calc(10% - 1px),
            #d7dde3 10%
        );
}
.cr-bar{
    min-width:3px;
    height:26px;
    background:#0877ee;
}
.cr-report-view{
    display:none;
    min-height:590px;
    background:#909ca8;
    padding:0 18px 20px;
    overflow:auto;
}
.cr-toolbar{
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:13px;
    color:#fff;
    position:sticky;
    top:0;
    z-index:5;
    background:#909ca8;
}
.cr-toolbar svg{
    width:16px;
    height:16px;
    fill:none;
    stroke:#fff;
    stroke-width:2;
    stroke-linecap:round;
    stroke-linejoin:round;
}
.cr-paper{
    width:820px;
    min-height:1050px;
    margin:0 auto;
    background:#fff;
    box-shadow:0 1px 8px rgba(15,23,42,.18);
}
.cr-paper.horizontal{
    width:1120px;
    min-height:760px;
}
.cr-paper-body{padding:24px 28px}
.cr-created{font-size:12px;margin-bottom:6px}
.cr-report-title{
    text-align:center;
    font-size:24px;
    font-weight:700;
    margin:2px 0 8px;
}
.cr-report-sub{
    text-align:center;
    font-size:13px;
    line-height:1.8;
    margin-bottom:30px;
}
.cr-table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}
.cr-table th{
    background:#a9e0fb;
    border:1px solid #d8e2ea;
    padding:9px 8px;
    text-align:center;
    font-weight:700;
}
.cr-table td{
    border-bottom:1px solid #dce2e8;
    padding:9px 8px;
    text-align:right;
}
.cr-table td.text{text-align:left}
.cr-table tr.summary td{
    background:#fff8d9;
    font-weight:700;
}
.cr-link{color:#0874d1;font-weight:700}
.cr-empty-row{
    text-align:center!important;
    color:#718096;
    padding:28px!important;
    font-style:italic;
}
.cr-loading{
    position:absolute;
    inset:0;
    display:none;
    align-items:center;
    justify-content:center;
    background:rgba(255,255,255,.55);
    z-index:80;
}
.cr-loading.show{display:flex}
.cr-loading-box{
    background:#fff0b8;
    padding:12px 34px;
    border-radius:4px;
    box-shadow:0 8px 24px rgba(15,23,42,.15);
}
.cr-pop{
    display:none;
    position:fixed;
    z-index:10000;
    background:#fff;
    border-radius:10px;
    box-shadow:0 14px 40px rgba(15,23,42,.25);
}
.cr-pop.show{display:block}
.cr-preset-pop{
    width:710px;
    padding:20px;
}
.cr-preset-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:18px;
}
.cr-preset-col strong{
    display:block;
    margin-bottom:10px;
}
.cr-preset-option{
    display:block;
    width:max-content;
    max-width:100%;
    padding:7px 12px;
    margin:7px 0;
    border:1px solid #d9e0e8;
    border-radius:18px;
    background:#fff;
    cursor:pointer;
}
.cr-preset-option.active{
    border-color:var(--cr-blue);
    background:var(--cr-blue);
    color:#fff;
}
.cr-range-pop{
    width:610px;
    padding:14px;
}
.cr-range-head{
    font-size:14px;
    margin-bottom:10px;
}
.cr-cal-wrap{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}
.cr-cal-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:6px;
}
.cr-cal-head button{
    border:1px solid #d5dde7;
    background:#fff;
    border-radius:6px;
    width:26px;
    height:26px;
    cursor:pointer;
}
.cr-week,.cr-days{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:4px;
    text-align:center;
}
.cr-week span{
    font-size:12px;
    color:#94a3b8;
    padding:5px;
}
.cr-day{
    width:30px;
    height:30px;
    margin:auto;
    border:0;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:13px;
    cursor:pointer;
    background:#fff;
}
.cr-day:hover{background:#eef6ff}
.cr-day.muted{color:#b8c1cc}
.cr-day.in-range{background:#e8f3ff;border-radius:4px}
.cr-day.selected{background:var(--cr-blue);color:#fff;border-radius:50%}
.cr-range-actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:8px;
    border-top:1px solid #e5e7eb;
    margin-top:12px;
    padding-top:12px;
}
.cr-range-actions-right{display:flex;gap:8px}
.cr-today-btn{
    border:0;
    background:transparent;
    color:var(--cr-blue);
    cursor:pointer;
    padding:0;
}
.cr-btn{
    height:34px;
    padding:0 16px;
    border-radius:7px;
    border:1px solid #d5dde6;
    background:#fff;
    cursor:pointer;
}
.cr-btn.primary{
    background:var(--cr-blue);
    border-color:var(--cr-blue);
    color:#fff;
}
@media(max-width:1000px){
    .cr-layout{grid-template-columns:230px minmax(760px,1fr)}
    .cr-page{overflow:auto}
}

/* FIX_VISIBLE_CREATE_REPORT_BUTTON */

/* Báo cáo khách hàng */
#crRangePop .cr-range-actions {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    overflow: visible !important;
}

#crRangePop .cr-range-actions-right {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 10px !important;
    flex-wrap: nowrap !important;
}

#crRangeApply {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 120px !important;
    height: 34px !important;
    padding: 0 16px !important;
    background: #0d75ed !important;
    color: #ffffff !important;
    border: 1px solid #0d75ed !important;
    border-radius: 7px !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* Báo cáo đặt hàng */
#orRangeModal .or-modal-actions {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 10px !important;
    flex-wrap: nowrap !important;
    overflow: visible !important;
}

#orRangeApply {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 120px !important;
    height: 34px !important;
    padding: 0 16px !important;
    background: #0d75ed !important;
    color: #ffffff !important;
    border: 1px solid #0d75ed !important;
    border-radius: 7px !important;
    visibility: visible !important;
    opacity: 1 !important;
}

</style>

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

<script>
(() => {
    const $ = selector => document.querySelector(selector);
    const $$ = selector => [...document.querySelectorAll(selector)];

    const urls = {
        data: @json(route('admin.reports.customers.data')),
        export: @json(route('admin.reports.customers.export')),
    };

    const state = {
        view: 'chart',
        interest: 'sales',
        timeMode: 'preset',
        preset: 'this_week',
        presetLabel: 'Tuần này',
        from: '',
        to: '',
        customer: '',
        orientation: 'vertical',
        openPopup: null,
        timer: null,
        selectedStart: new Date(),
        selectedEnd: new Date(),
        calendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
        pickingStart: false,
    };

    const escapeHtml = value => String(value ?? '')
        .replace(/[&<>"']/g, character => ({
            '&':'&amp;',
            '<':'&lt;',
            '>':'&gt;',
            '"':'&quot;',
            "'":'&#039;'
        }[character]));

    const formatMoney = value =>
        Number(value || 0).toLocaleString('vi-VN');

    const formatNumber = value =>
        Number(value || 0).toLocaleString('vi-VN');

    const ymd = date => [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0')
    ].join('-');

    const dmy = date => [
        String(date.getDate()).padStart(2, '0'),
        String(date.getMonth() + 1).padStart(2, '0'),
        date.getFullYear()
    ].join('/');

    function dateFromYmd(value) {
        const [year, month, day] = String(value || '').split('-').map(Number);
        return year && month && day
            ? new Date(year, month - 1, day)
            : new Date();
    }

    function renderCalendar(container, month) {
        const weekNames = ['T2','T3','T4','T5','T6','T7','CN'];
        const first = new Date(month.getFullYear(), month.getMonth(), 1);
        const start = (first.getDay() + 6) % 7;
        const daysInMonth = new Date(month.getFullYear(), month.getMonth() + 1, 0).getDate();
        const previousMonthDays = new Date(month.getFullYear(), month.getMonth(), 0).getDate();
        const startKey = ymd(state.selectedStart);
        const endKey = ymd(state.selectedEnd);
        let cells = '';

        for (let index = 0; index < 42; index++) {
            let date;
            let muted = false;

            if (index < start) {
                date = new Date(
                    month.getFullYear(),
                    month.getMonth() - 1,
                    previousMonthDays - start + index + 1
                );
                muted = true;
            } else if (index >= start + daysInMonth) {
                date = new Date(
                    month.getFullYear(),
                    month.getMonth() + 1,
                    index - start - daysInMonth + 1
                );
                muted = true;
            } else {
                date = new Date(
                    month.getFullYear(),
                    month.getMonth(),
                    index - start + 1
                );
            }

            const key = ymd(date);
            const selected = key === startKey || key === endKey;
            const inRange = key > startKey && key < endKey;

            cells += `
                <button type="button"
                        class="cr-day ${muted ? 'muted' : ''} ${inRange ? 'in-range' : ''} ${selected ? 'selected' : ''}"
                        data-date="${key}">
                    ${date.getDate()}
                </button>
            `;
        }

        container.innerHTML = `
            <div class="cr-cal-head">
                <button type="button" data-prev aria-label="Tháng trước">‹</button>
                <strong>Tháng ${month.getMonth() + 1} ${month.getFullYear()}</strong>
                <button type="button" data-next aria-label="Tháng sau">›</button>
            </div>
            <div class="cr-week">${weekNames.map(name => `<span>${name}</span>`).join('')}</div>
            <div class="cr-days">${cells}</div>
        `;
    }

    function renderCalendars() {
        renderCalendar($('#crCal1'), state.calendarMonth);
        renderCalendar(
            $('#crCal2'),
            new Date(state.calendarMonth.getFullYear(), state.calendarMonth.getMonth() + 1, 1)
        );

        $('#crRangeHead').innerHTML = `
            Từ ngày: <strong>${dmy(state.selectedStart)}</strong>
            - Đến ngày: <strong>${dmy(state.selectedEnd)}</strong>
        `;

        $$('#crRangePop [data-date]').forEach(button => {
            button.addEventListener('click', event => {
                event.stopPropagation();
                const selectedDate = dateFromYmd(button.dataset.date);

                if (!state.pickingStart) {
                    state.selectedStart = selectedDate;
                    state.selectedEnd = selectedDate;
                    state.pickingStart = true;
                } else {
                    state.selectedEnd = selectedDate;

                    if (state.selectedEnd < state.selectedStart) {
                        [state.selectedStart, state.selectedEnd] = [
                            state.selectedEnd,
                            state.selectedStart
                        ];
                    }

                    state.pickingStart = false;
                }

                renderCalendars();
            });
        });

        $$('#crRangePop [data-prev]').forEach(button => {
            button.addEventListener('click', event => {
                event.stopPropagation();
                state.calendarMonth = new Date(
                    state.calendarMonth.getFullYear(),
                    state.calendarMonth.getMonth() - 1,
                    1
                );
                renderCalendars();
            });
        });

        $$('#crRangePop [data-next]').forEach(button => {
            button.addEventListener('click', event => {
                event.stopPropagation();
                state.calendarMonth = new Date(
                    state.calendarMonth.getFullYear(),
                    state.calendarMonth.getMonth() + 1,
                    1
                );
                renderCalendars();
            });
        });
    }

    function positionPopup(pop, anchor, width) {
        const rect = anchor.getBoundingClientRect();
        const sidebar = document.querySelector('.cr-sidebar');
        const sidebarRect = sidebar
            ? sidebar.getBoundingClientRect()
            : rect;

        const maxLeft = window.innerWidth - width - 12;

        // Đặt popup ra ngoài, bên phải bộ lọc
        let left = sidebarRect.right + 16;

        // Không cho popup vượt khỏi màn hình
        left = Math.max(12, Math.min(left, maxLeft));

        const top = Math.min(
            rect.bottom + 6,
            window.innerHeight - pop.offsetHeight - 12
        );

        pop.style.left = left + 'px';
        pop.style.top = Math.max(12, top) + 'px';
    }

    function closePopups() {
        $('#crPresetPop').classList.remove('show');
        $('#crRangePop').classList.remove('show');
        $('#crInterestMenu').classList.remove('show');
        state.openPopup = null;
    }

    function togglePopup(key, pop, anchor, width) {
        if (state.openPopup === key) {
            closePopups();
            return;
        }

        closePopups();
        state.openPopup = key;
        pop.classList.add('show');

        requestAnimationFrame(() => positionPopup(pop, anchor, width));
    }

    function setView(view) {
        state.view = view;

        $$('.cr-view-btn').forEach(button => {
            button.classList.toggle('active', button.dataset.view === view);
        });

        $('#crChartView').style.display = view === 'chart' ? '' : 'none';
        $('#crReportView').style.display = view === 'report' ? 'block' : 'none';
        $('#crExport').style.display = view === 'report' ? 'flex' : 'none';
        $('#crOrientationWrap').style.display = view === 'report' ? 'block' : 'none';

        loadData();
    }

    function buildParams() {
        const params = new URLSearchParams({
            interest: state.interest,
            time_mode: state.timeMode,
            preset: state.preset,
            customer: state.customer,
        });

        if (state.timeMode === 'custom') {
            params.set('from', state.from);
            params.set('to', state.to);
        }

        return params;
    }

    async function loadData() {
        $('#crLoading').classList.add('show');

        try {
            const response = await fetch(
                urls.data + '?' + buildParams().toString(),
                {
                    headers: {
                        'Accept':'application/json',
                        'X-Requested-With':'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Không tải được dữ liệu báo cáo.');
            }

            const data = await response.json();

            renderChart(data);
            renderReport(data);
        } catch (error) {
            console.error(error);
            $('#crChart').innerHTML =
                '<div class="cr-chart-empty">Không tải được dữ liệu báo cáo</div>';
        } finally {
            $('#crLoading').classList.remove('show');
        }
    }

    function renderChart(data) {
        $('#crChartTitle').textContent = data.chart_title || '';

        const chart = data.chart || [];

        if (!chart.length) {
            $('#crChart').innerHTML =
                '<div class="cr-chart-empty">Không có dữ liệu phù hợp</div>';
            return;
        }

        const maxValue = Math.max(
            ...chart.map(item => Math.abs(Number(item.value || 0))),
            1
        );

        $('#crChart').innerHTML = chart.map(item => {
            const width = Math.max(
                1,
                Math.round(Math.abs(Number(item.value || 0)) / maxValue * 96)
            );

            return `
                <div class="cr-bar-row">
                    <div class="cr-bar-label" title="${escapeHtml(item.label)}">
                        ${escapeHtml(item.label)}
                    </div>
                    <div class="cr-bar-track">
                        <div class="cr-bar" style="width:${width}%"
                             title="${formatMoney(item.value)}"></div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function formatCell(value, column, isSummary = false) {
        const type = column.type || 'text';

        if (type === 'money') {
            return formatMoney(value);
        }

        if (type === 'number') {
            return formatNumber(value);
        }

        return escapeHtml(value);
    }

    function renderReport(data) {
        $('#crCreated').textContent =
            'Ngày lập: ' + (data.generated_at || '');

        $('#crReportTitle').textContent = data.title || '';

        $('#crReportSub').innerHTML = `
            ${escapeHtml(data.range_label || '')}<br>
            Chi nhánh: ${escapeHtml(data.branch || 'Chi nhánh trung tâm')}
        `;

        const columns = data.columns || [];

        $('#crHead').innerHTML = `
            <tr>
                ${columns.map(column =>
                    `<th>${escapeHtml(column.label)}</th>`
                ).join('')}
            </tr>
        `;

        let html = `
            <tr class="summary">
                ${columns.map(column => {
                    const value = data.summary?.[column.key] ?? '';
                    const cssClass = column.type === 'text' ? 'text' : '';
                    return `<td class="${cssClass}">
                        ${formatCell(value, column, true)}
                    </td>`;
                }).join('')}
            </tr>
        `;

        if (!(data.rows || []).length) {
            html += `
                <tr>
                    <td class="cr-empty-row" colspan="${Math.max(columns.length, 1)}">
                        Báo cáo không có dữ liệu
                    </td>
                </tr>
            `;
        } else {
            html += data.rows.map(row => `
                <tr>
                    ${columns.map(column => {
                        const cssClass = column.type === 'text' ? 'text' : '';
                        const value = row[column.key];

                        const isCode = [
                            'customer_code',
                            'product_code'
                        ].includes(column.key);

                        return `
                            <td class="${cssClass}">
                                ${isCode
                                    ? `<span class="cr-link">${formatCell(value, column)}</span>`
                                    : formatCell(value, column)}
                            </td>
                        `;
                    }).join('')}
                </tr>
            `).join('');
        }

        $('#crBody').innerHTML = html;
    }

    function scheduleLoad() {
        clearTimeout(state.timer);
        state.timer = setTimeout(loadData, 350);
    }

    $$('.cr-view-btn').forEach(button => {
        button.addEventListener('click', () => {
            setView(button.dataset.view);
        });
    });

    $('#crInterestBtn').addEventListener('click', event => {
        event.stopPropagation();
        const menu = $('#crInterestMenu');

        if (menu.classList.contains('show')) {
            closePopups();
        } else {
            closePopups();
            state.openPopup = 'interest';
            menu.classList.add('show');
        }
    });

    $$('#crInterestMenu .cr-option').forEach(option => {
        option.addEventListener('click', () => {
            state.interest = option.dataset.value;
            $('#crInterestBtn span:first-child').textContent =
                option.querySelector('span:first-child').textContent;

            $$('#crInterestMenu .cr-option').forEach(item => {
                const active = item === option;
                item.classList.toggle('active', active);
                item.querySelector('.cr-check').textContent = active ? '✓' : '';
            });

            closePopups();
            loadData();
        });
    });

    $('#crPresetBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        $('#crPresetRadio').checked = true;
        state.timeMode = 'preset';

        togglePopup(
            'preset',
            $('#crPresetPop'),
            $('#crPresetBtn'),
            710
        );
    });

    $('#crCustomBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        $('#crCustomRadio').checked = true;

        if (state.from && state.to) {
            state.selectedStart = dateFromYmd(state.from);
            state.selectedEnd = dateFromYmd(state.to);
        } else {
            state.selectedStart = new Date();
            state.selectedEnd = new Date();
        }

        state.calendarMonth = new Date(
            state.selectedStart.getFullYear(),
            state.selectedStart.getMonth(),
            1
        );
        state.pickingStart = false;
        renderCalendars();

        togglePopup(
            'range',
            $('#crRangePop'),
            $('#crCustomBtn'),
            610
        );
    });

    $$('.cr-preset-option').forEach(button => {
        button.addEventListener('click', () => {
            state.preset = button.dataset.preset;
            state.presetLabel = button.textContent.trim();
            state.timeMode = 'preset';

            $('#crPresetRadio').checked = true;
            $('#crPresetBtn span:first-child').textContent =
                state.presetLabel;

            $$('.cr-preset-option').forEach(item => {
                item.classList.toggle('active', item === button);
            });

            closePopups();
            loadData();
        });
    });

    $('#crTodayBtn').addEventListener('click', event => {
        event.stopPropagation();
        state.selectedStart = new Date();
        state.selectedEnd = new Date();
        state.calendarMonth = new Date(
            state.selectedStart.getFullYear(),
            state.selectedStart.getMonth(),
            1
        );
        state.pickingStart = false;
        renderCalendars();
    });

    $('#crRangeCancel').addEventListener('click', closePopups);

    $('#crRangeApply').addEventListener('click', () => {
        state.from = ymd(state.selectedStart);
        state.to = ymd(state.selectedEnd);
        state.timeMode = 'custom';
        $('#crCustomRadio').checked = true;
        $('#crCustomBtn span:first-child').textContent =
            `${dmy(state.selectedStart)} - ${dmy(state.selectedEnd)}`;

        closePopups();
        loadData();
    });

    $('#crPresetRadio').addEventListener('change', () => {
        if (!$('#crPresetRadio').checked) return;
        state.timeMode = 'preset';
        loadData();
    });

    $('#crCustomRadio').addEventListener('change', () => {
        if (!$('#crCustomRadio').checked) return;
        state.timeMode = 'custom';
        if (!state.from || !state.to) {
            state.from = ymd(new Date());
            state.to = state.from;
        }
        loadData();
    });

    $('#crCustomer').addEventListener('input', function () {
        state.customer = this.value.trim();
        scheduleLoad();
    });

    $('#crOrientation').addEventListener('change', function () {
        state.orientation = this.value;
        $('#crPaper').classList.toggle(
            'horizontal',
            state.orientation === 'horizontal'
        );
    });

    $('#crExport').addEventListener('click', () => {
        window.location.href =
            urls.export + '?' + buildParams().toString();
    });

    document.addEventListener('click', event => {
        if (
            !event.target.closest('.cr-pop') &&
            !event.target.closest('.cr-select-wrap') &&
            !event.target.closest('.cr-time-btn')
        ) {
            closePopups();
        }
    });

    window.addEventListener('resize', closePopups);

    setView('chart');
})();
</script>
@endsection
