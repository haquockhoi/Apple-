// Tách thủ công từ resources/views/admin/reports/customers.blade.php - script 1
const __apple_cfg_admin_reports_customers_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/customers.blade.php#1', error);
        return {};
    }
})();

(() => {
    const $ = selector => document.querySelector(selector);
    const $$ = selector => [...document.querySelectorAll(selector)];

    const urls = {
        data: __apple_cfg_admin_reports_customers_blade_php_1.e0,
        export: __apple_cfg_admin_reports_customers_blade_php_1.e1,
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
