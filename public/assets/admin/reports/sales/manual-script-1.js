// Tách thủ công từ resources/views/admin/reports/sales.blade.php - script 1
const __apple_cfg_admin_reports_sales_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/sales.blade.php#1', error);
        return {};
    }
})();

(() => {
    const DATA_URL = __apple_cfg_admin_reports_sales_blade_php_1.e0;
    const EXPORT_URL = __apple_cfg_admin_reports_sales_blade_php_1.e1;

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
