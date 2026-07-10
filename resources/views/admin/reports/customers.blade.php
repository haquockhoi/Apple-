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
