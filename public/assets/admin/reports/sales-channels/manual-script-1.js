// Tách thủ công từ resources/views/admin/reports/sales-channels.blade.php - script 1
const __apple_cfg_admin_reports_sales_channels_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/sales-channels.blade.php#1', error);
        return {};
    }
})();

(() => {
    const DATA_URL = __apple_cfg_admin_reports_sales_channels_blade_php_1.e0;
    const EXPORT_URL = __apple_cfg_admin_reports_sales_channels_blade_php_1.e1;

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
