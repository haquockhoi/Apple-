@extends('layouts.admin')

@section('title', 'Báo cáo kênh bán hàng')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/sales-channels/index-style-1.css') }}?v=1">

<div class="sc-page">
    <h1 class="sc-title">Báo cáo kênh bán hàng</h1>

    <div class="sc-shell">
        <aside class="sc-sidebar" id="salesChannelSidebar">
            <div class="sc-group" id="scExportGroup" style="display:none">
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

            <div class="sc-group" id="scOrientationGroup" style="display:none">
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

            <div id="scReportView" style="display:none">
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
                <span style="width:26px"></span>
            </div>
            <div class="sc-week">
                <div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div>
            </div>
            <div class="sc-days" id="scLeftDays"></div>
        </div>

        <div>
            <div class="sc-cal-head">
                <span style="width:26px"></span>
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

<script>
(() => {
    const DATA_URL = @json(route('admin.reports.sales-channels.data'));
    const EXPORT_URL = @json(route('admin.reports.sales-channels.export'));

    const state = {
        view: 'chart',
        orientation: 'vertical',
        interest: 'sales',
        timeMode: 'preset',
        preset: 'this_week',
        from: new Date(),
        to: new Date(),
        leftMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
        zoom: 1,
        sellers: [],
        selectedSellerId: '',
        channel: '',
        report: null,
    };

    const presetLabels = {
        today: 'Hôm nay',
        yesterday: 'Hôm qua',
        this_week: 'Tuần này',
        last_week: 'Tuần trước',
        last_7_days: '7 ngày qua',
        this_month: 'Tháng này',
        last_month: 'Tháng trước',
        last_30_days: '30 ngày qua',
        this_quarter: 'Quý này',
        last_quarter: 'Quý trước',
        this_year: 'Năm nay',
        last_year: 'Năm trước',
    };

    const pieColors = ['#0d6efd', '#7b61ff', '#16a34a', '#f59e0b'];

    const $ = selector => document.querySelector(selector);
    const $$ = selector => [...document.querySelectorAll(selector)];

    function pad(value) {
        return String(value).padStart(2, '0');
    }

    function toYmd(date) {
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    }

    function toDmy(date) {
        return `${pad(date.getDate())}/${pad(date.getMonth() + 1)}/${date.getFullYear()}`;
    }

    function parseYmd(value) {
        const [year, month, day] = value.split('-').map(Number);
        return new Date(year, month - 1, day);
    }

    function addMonths(date, amount) {
        return new Date(date.getFullYear(), date.getMonth() + amount, 1);
    }

    function sameDay(a, b) {
        return a && b
            && a.getFullYear() === b.getFullYear()
            && a.getMonth() === b.getMonth()
            && a.getDate() === b.getDate();
    }

    function startOfDay(date) {
        return new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[char]));
    }

    function formatMoney(value) {
        return Number(value || 0).toLocaleString('vi-VN');
    }

    function formatValue(value, type) {
        if (type === 'money') return formatMoney(value);
        if (type === 'number') return Number(value || 0).toLocaleString('vi-VN');
        return escapeHtml(value ?? '');
    }

    function params() {
        return new URLSearchParams({
            interest: state.interest,
            time_mode: state.timeMode,
            preset: state.preset,
            from: toYmd(state.from),
            to: toYmd(state.to),
            seller_id: state.selectedSellerId,
            channel: state.channel,
        });
    }

    async function loadReport() {
        $('#scLoading').classList.add('show');

        try {
            const response = await fetch(`${DATA_URL}?${params().toString()}`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const data = await response.json();
            state.report = data;
            state.sellers = Array.isArray(data.sellers) ? data.sellers : [];
            renderSellerDropdown($('#scSellerInput').value);
            renderReport(data);
        } catch (error) {
            console.error(error);
            $('#scChartTitle').textContent = 'Không tải được dữ liệu';
            $('#scChartBody').innerHTML = '<div class="sc-chart-empty">Có lỗi khi tải báo cáo. Kiểm tra log Laravel.</div>';
            $('#scTableHead').innerHTML = '';
            $('#scTableBody').innerHTML = '<tr><td class="sc-empty">Có lỗi khi tải báo cáo.</td></tr>';
        } finally {
            $('#scLoading').classList.remove('show');
        }
    }

    function renderReport(data) {
        $('#scChartTitle').textContent = data.chart_title || '';
        renderPieChart(data.chart || []);

        $('#scCreated').textContent = `Ngày lập: ${data.created_at || ''}`;
        $('#scReportTitle').textContent = data.title || '';
        $('#scRange').textContent = data.range_label || '';

        $('#scTableHead').innerHTML = `<tr>${
            (data.columns || []).map(column => `<th>${escapeHtml(column.label)}</th>`).join('')
        }</tr>`;

        let rowsHtml = '';

        if (data.rows && data.rows.length) {
            const summaryCells = data.columns.map((column, index) => {
                if (index === 0) {
                    const count = data.summary?.channel_count ?? data.summary?.item_count ?? data.rows.length;
                    const text = data.interest === 'products'
                        ? `SL mặt hàng: ${count}`
                        : `SL Kênh bán hàng: ${count}`;
                    return `<td>${text}</td>`;
                }

                const summaryValue = data.summary?.[column.key];
                if (summaryValue === undefined) return '<td></td>';

                return `<td class="${['money','number'].includes(column.type) ? 'num' : ''}">${formatValue(summaryValue, column.type)}</td>`;
            }).join('');

            rowsHtml += `<tr class="sc-summary">${summaryCells}</tr>`;

            rowsHtml += data.rows.map(row => `<tr>${
                data.columns.map(column => {
                    const cls = ['money', 'number'].includes(column.type) ? 'num' : '';
                    return `<td class="${cls}">${formatValue(row[column.key], column.type)}</td>`;
                }).join('')
            }</tr>`).join('');
        } else {
            rowsHtml = `<tr><td class="sc-empty" colspan="${Math.max(1, data.columns?.length || 1)}">Báo cáo không có dữ liệu</td></tr>`;
        }

        $('#scTableBody').innerHTML = rowsHtml;
    }

    function renderPieChart(items) {
        const filtered = items.filter(item => Number(item.value || 0) > 0);

        if (!filtered.length) {
            $('#scChartBody').innerHTML = '<div class="sc-chart-empty">Không có dữ liệu phù hợp</div>';
            return;
        }

        const total = filtered.reduce((sum, item) => sum + Number(item.value || 0), 0);
        let current = 0;
        const segments = filtered.map((item, index) => {
            const start = current;
            const end = current + Number(item.value || 0) / total * 100;
            current = end;
            return `${pieColors[index % pieColors.length]} ${start}% ${end}%`;
        });

        const legend = filtered.map((item, index) => {
            const percent = total > 0 ? Number(item.value || 0) / total * 100 : 0;
            return `
                <div class="sc-legend-row">
                    <span class="sc-legend-dot" style="background:${pieColors[index % pieColors.length]}"></span>
                    <span>${escapeHtml(item.label)}</span>
                    <span class="sc-legend-value">${percent.toFixed(2)}%</span>
                </div>
            `;
        }).join('');

        $('#scChartBody').innerHTML = `
            <div class="sc-pie-layout">
                <div class="sc-pie" style="background:conic-gradient(${segments.join(',')})"></div>
                <div class="sc-legend">${legend}</div>
            </div>
        `;
    }

    function switchView(view) {
        state.view = view;
        $$('.sc-pill').forEach(button => button.classList.toggle('active', button.dataset.view === view));
        $('#scChartView').style.display = view === 'chart' ? '' : 'none';
        $('#scReportView').style.display = view === 'report' ? '' : 'none';

        const isReport = view === 'report';
        $('#scExportGroup').style.setProperty('display', isReport ? 'block' : 'none', 'important');
        $('#scOrientationGroup').style.setProperty('display', isReport ? 'block' : 'none', 'important');
    }

    function setOrientation(value) {
        state.orientation = value;
        $('#scPaper').classList.toggle('vertical', value === 'vertical');
        $('#scPaper').classList.toggle('horizontal', value === 'horizontal');
    }

    function setTimeMode(mode) {
        state.timeMode = mode;
        $$('input[name="sc_time_mode"]').forEach(input => input.checked = input.value === mode);
        $('#scPresetBtn').classList.toggle('active', mode === 'preset');
        $('#scCustomBtn').classList.toggle('active', mode === 'custom');
    }

    function positionPopover(popover, trigger, width) {
        const sidebar = $('#salesChannelSidebar').getBoundingClientRect();
        const triggerRect = trigger.getBoundingClientRect();
        const padding = 12;
        let left = sidebar.right + 12;
        let top = triggerRect.top;

        if (left + width > window.innerWidth - padding) {
            left = Math.max(padding, window.innerWidth - width - padding);
        }

        const estimatedHeight = popover.id === 'scCalendarPopover' ? 430 : 260;
        if (top + estimatedHeight > window.innerHeight - padding) {
            top = Math.max(padding, window.innerHeight - estimatedHeight - padding);
        }

        popover.style.left = `${left}px`;
        popover.style.top = `${top}px`;
    }

    function togglePopover(popover, trigger, width) {
        const wasOpen = popover.classList.contains('open');
        closePopovers();

        if (!wasOpen) {
            positionPopover(popover, trigger, width);
            popover.classList.add('open');
        }
    }

    function closePopovers() {
        $$('.sc-popover.open').forEach(popover => popover.classList.remove('open'));
    }

    function renderCalendars() {
        const rightMonth = addMonths(state.leftMonth, 1);
        $('#scLeftTitle').textContent = `Tháng ${state.leftMonth.getMonth() + 1} ${state.leftMonth.getFullYear()}`;
        $('#scRightTitle').textContent = `Tháng ${rightMonth.getMonth() + 1} ${rightMonth.getFullYear()}`;
        $('#scLeftDays').innerHTML = calendarDays(state.leftMonth);
        $('#scRightDays').innerHTML = calendarDays(rightMonth);
        $('#scFromText').textContent = toDmy(state.from);
        $('#scToText').textContent = toDmy(state.to);

        $$('.sc-day').forEach(button => {
            button.addEventListener('click', () => {
                const selected = parseYmd(button.dataset.date);

                if (!state.from || (state.from && state.to)) {
                    state.from = selected;
                    state.to = selected;
                } else if (selected.getTime() < state.from.getTime()) {
                    state.to = state.from;
                    state.from = selected;
                } else {
                    state.to = selected;
                }

                renderCalendars();
            });
        });
    }

    function calendarDays(monthDate) {
        const first = new Date(monthDate.getFullYear(), monthDate.getMonth(), 1);
        const mondayIndex = (first.getDay() + 6) % 7;
        const start = new Date(first.getFullYear(), first.getMonth(), 1 - mondayIndex);
        let html = '';

        for (let index = 0; index < 42; index++) {
            const date = new Date(start.getFullYear(), start.getMonth(), start.getDate() + index);
            const muted = date.getMonth() !== monthDate.getMonth();
            const selected = sameDay(date, state.from) || sameDay(date, state.to);
            const inRange = state.from && state.to
                && startOfDay(date) >= startOfDay(state.from)
                && startOfDay(date) <= startOfDay(state.to);

            html += `
                <button type="button"
                    class="sc-day ${muted ? 'muted' : ''} ${inRange ? 'in-range' : ''} ${selected ? 'selected' : ''}"
                    data-date="${toYmd(date)}">${date.getDate()}</button>
            `;
        }

        return html;
    }

    function renderSellerDropdown(keyword = '') {
        const normalized = keyword.trim().toLocaleLowerCase('vi-VN');
        const filtered = state.sellers.filter(seller =>
            !normalized || seller.name.toLocaleLowerCase('vi-VN').includes(normalized)
        );

        $('#scSellerDropdown').innerHTML = `
            <button type="button" class="sc-option" data-id="" data-name="">Tất cả người bán</button>
            ${filtered.map(seller => `
                <button type="button" class="sc-option"
                    data-id="${seller.id}"
                    data-name="${escapeHtml(seller.name)}">${escapeHtml(seller.name)}</button>
            `).join('')}
        `;

        $$('#scSellerDropdown .sc-option').forEach(option => {
            option.addEventListener('click', () => {
                state.selectedSellerId = option.dataset.id;
                $('#scSellerId').value = option.dataset.id;
                $('#scSellerInput').value = option.dataset.name;
                $('#scSellerDropdown').classList.remove('open');
                loadReport();
            });
        });
    }

    function exportReport() {
        window.location.href = `${EXPORT_URL}?${params().toString()}`;
    }

    $$('.sc-pill').forEach(button => button.addEventListener('click', () => switchView(button.dataset.view)));
    $('#scOrientation').addEventListener('change', event => setOrientation(event.target.value));

    $('#scInterest').addEventListener('change', event => {
        state.interest = event.target.value;
        loadReport();
    });

    $('#scPresetBtn').addEventListener('click', event => {
        event.preventDefault();
        setTimeMode('preset');
        togglePopover($('#scPresetPopover'), $('#scPresetBtn'), 710);
    });

    $('#scCustomBtn').addEventListener('click', event => {
        event.preventDefault();
        setTimeMode('custom');
        renderCalendars();
        togglePopover($('#scCalendarPopover'), $('#scCustomBtn'), 610);
    });

    $$('[data-preset]').forEach(button => {
        button.addEventListener('click', () => {
            state.preset = button.dataset.preset;
            $('#scPresetText').textContent = presetLabels[state.preset] || 'Tuần này';
            $$('[data-preset]').forEach(item => item.classList.toggle('selected', item === button));
            closePopovers();
            loadReport();
        });
    });

    $('#scPrevMonth').addEventListener('click', () => {
        state.leftMonth = addMonths(state.leftMonth, -1);
        renderCalendars();
    });

    $('#scNextMonth').addEventListener('click', () => {
        state.leftMonth = addMonths(state.leftMonth, 1);
        renderCalendars();
    });

    $('#scTodayBtn').addEventListener('click', () => {
        const today = new Date();
        state.from = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        state.to = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        state.leftMonth = new Date(today.getFullYear(), today.getMonth(), 1);
        renderCalendars();
    });

    $('#scCancelRange').addEventListener('click', closePopovers);
    $('#scApplyRange').addEventListener('click', () => {
        setTimeMode('custom');
        closePopovers();
        loadReport();
    });

    $('#scSellerInput').addEventListener('focus', () => {
        renderSellerDropdown($('#scSellerInput').value);
        $('#scSellerDropdown').classList.add('open');
    });

    $('#scSellerInput').addEventListener('input', event => {
        state.selectedSellerId = '';
        $('#scSellerId').value = '';
        renderSellerDropdown(event.target.value);
        $('#scSellerDropdown').classList.add('open');
    });

    $('#scChannelInput').addEventListener('click', () => {
        $('#scChannelDropdown').classList.toggle('open');
    });

    $$('#scChannelDropdown .sc-option').forEach(option => {
        option.addEventListener('click', () => {
            state.channel = option.dataset.channel;
            $('#scChannelValue').value = option.dataset.channel;
            $('#scChannelInput').value = option.dataset.name;
            $('#scChannelDropdown').classList.remove('open');
            loadReport();
        });
    });

    $('#scExportBtn').addEventListener('click', exportReport);
    $('#scToolbarExport').addEventListener('click', exportReport);
    $('#scRefresh').addEventListener('click', loadReport);

    $('#scPrint').addEventListener('click', () => {
        const original = document.body.innerHTML;
        document.body.innerHTML = $('#scPaper').outerHTML;
        window.print();
        document.body.innerHTML = original;
        window.location.reload();
    });

    $('#scZoomIn').addEventListener('click', () => {
        state.zoom = Math.min(1.35, state.zoom + 0.1);
        $('#scPaper').style.transform = `scale(${state.zoom})`;
    });

    $('#scZoomOut').addEventListener('click', () => {
        state.zoom = Math.max(0.7, state.zoom - 0.1);
        $('#scPaper').style.transform = `scale(${state.zoom})`;
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('#scSellerInput') && !event.target.closest('#scSellerDropdown')) {
            $('#scSellerDropdown').classList.remove('open');
        }

        if (!event.target.closest('#scChannelInput') && !event.target.closest('#scChannelDropdown')) {
            $('#scChannelDropdown').classList.remove('open');
        }

        if (
            !event.target.closest('.sc-popover')
            && !event.target.closest('#scPresetBtn')
            && !event.target.closest('#scCustomBtn')
        ) {
            closePopovers();
        }
    });

    window.addEventListener('resize', closePopovers);

    renderCalendars();
    switchView('chart');
    setOrientation('vertical');
    loadReport();
})();
</script>
@endsection
