// Tách thủ công từ resources/views/admin/reports/orders.blade.php - script 1
const __apple_cfg_admin_reports_orders_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/orders.blade.php#1', error);
        return {};
    }
})();

(() => {
    const $ = (s, root=document) => root.querySelector(s);
    const $$ = (s, root=document) => [...root.querySelectorAll(s)];
    const dataUrl = __apple_cfg_admin_reports_orders_blade_php_1.e0;
    const exportUrl = __apple_cfg_admin_reports_orders_blade_php_1.e1;

    const state = {
        view: 'chart',
        orderPreset: 'this_week',
        deliveryPreset: 'all',
        orderFrom: '',
        orderTo: '',
        deliveryFrom: '',
        deliveryTo: '',
        rangeTarget: 'order',
        calendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
        selectedStart: null,
        selectedEnd: null,
        lastData: null,
    };

    function positionPop(pop, anchor, width) {
        const r = anchor.getBoundingClientRect();
        pop.style.width = width + 'px';
        let left = r.left;
        if (left + width > window.innerWidth - 20) left = window.innerWidth - width - 20;
        pop.style.left = Math.max(20, left) + 'px';
        pop.style.top = (r.bottom + 8) + 'px';
    }

    let openPopupKey = null;

    function closeAll() {
        $('#orPresetPop').classList.remove('show');
        $('#orRangeModal').classList.remove('show');
        openPopupKey = null;
    }

    function showPreset(target, anchor) {
        const key = 'preset:' + target;

        if (openPopupKey === key) {
            closeAll();
            return;
        }

        closeAll();
        openPopupKey = key;
        state.rangeTarget = target;

        const pop = $('#orPresetPop');
        positionPop(pop, anchor, 710);
        pop.classList.add('show');

        $$('#orPresetPop [data-preset]').forEach(button => {
            const currentPreset = target === 'order'
                ? state.orderPreset
                : state.deliveryPreset;

            button.classList.toggle(
                'active',
                button.dataset.preset === currentPreset
            );
        });
    }

    function showRange(target, anchor) {
        const key = 'range:' + target;

        if (openPopupKey === key) {
            closeAll();
            return;
        }

        closeAll();
        openPopupKey = key;
        state.rangeTarget = target;

        const today = new Date();
        const fromValue = target === 'order'
            ? state.orderFrom
            : state.deliveryFrom;
        const toValue = target === 'order'
            ? state.orderTo
            : state.deliveryTo;

        state.selectedStart = fromValue
            ? new Date(fromValue + 'T00:00:00')
            : new Date(today);

        state.selectedEnd = toValue
            ? new Date(toValue + 'T00:00:00')
            : new Date(today);

        state.calendarMonth = new Date(
            state.selectedStart.getFullYear(),
            state.selectedStart.getMonth(),
            1
        );

        renderCalendars();

        const pop = $('#orRangeModal');
        positionPop(pop, anchor, 610);
        pop.classList.add('show');
    }

    function ymd(d) {
        return [d.getFullYear(), String(d.getMonth()+1).padStart(2,'0'), String(d.getDate()).padStart(2,'0')].join('-');
    }

    function dmy(d) {
        return [String(d.getDate()).padStart(2,'0'), String(d.getMonth()+1).padStart(2,'0'), d.getFullYear()].join('/');
    }

    function renderMonth(container, title, month) {
        container.innerHTML = '';

        const year = month.getFullYear();
        const monthIndex = month.getMonth();

        title.textContent = `Tháng ${monthIndex + 1} ${year}`;

        const firstDay = new Date(year, monthIndex, 1);

        // Đổi Chủ nhật = 0 thành vị trí cuối tuần.
        const mondayIndex = (firstDay.getDay() + 6) % 7;

        const gridStart = new Date(year, monthIndex, 1 - mondayIndex);

        for (let index = 0; index < 42; index++) {
            const date = new Date(
                gridStart.getFullYear(),
                gridStart.getMonth(),
                gridStart.getDate() + index
            );

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'or-day';
            button.textContent = date.getDate();

            if (date.getMonth() !== monthIndex) {
                button.classList.add('muted');
            }

            const currentTime = new Date(
                date.getFullYear(),
                date.getMonth(),
                date.getDate()
            ).getTime();

            const startTime = state.selectedStart
                ? new Date(
                    state.selectedStart.getFullYear(),
                    state.selectedStart.getMonth(),
                    state.selectedStart.getDate()
                ).getTime()
                : null;

            const endTime = state.selectedEnd
                ? new Date(
                    state.selectedEnd.getFullYear(),
                    state.selectedEnd.getMonth(),
                    state.selectedEnd.getDate()
                ).getTime()
                : null;

            if (
                currentTime === startTime ||
                currentTime === endTime
            ) {
                button.classList.add('selected');
            } else if (
                startTime !== null &&
                endTime !== null &&
                currentTime > startTime &&
                currentTime < endTime
            ) {
                button.classList.add('range');
            }

            button.addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();

                const clickedDate = new Date(
                    date.getFullYear(),
                    date.getMonth(),
                    date.getDate()
                );

                /*
                 * Lịch vừa mở đang có sẵn ngày hôm nay.
                 * Click đầu tiên sẽ bắt đầu chọn lại khoảng thời gian.
                 */
                if (
                    !state.selectedStart ||
                    state.selectedEnd
                ) {
                    state.selectedStart = clickedDate;
                    state.selectedEnd = null;
                } else {
                    if (clickedDate < state.selectedStart) {
                        state.selectedEnd = new Date(state.selectedStart);
                        state.selectedStart = clickedDate;
                    } else {
                        state.selectedEnd = clickedDate;
                    }
                }

                renderCalendars();
            });

            container.appendChild(button);
        }
    }

    function renderCalendars() {
        const m1 = new Date(state.calendarMonth);
        const m2 = new Date(m1.getFullYear(), m1.getMonth() + 1, 1);
        renderMonth($('#orCalDays1'), $('#orCalTitle1'), m1);
        renderMonth($('#orCalDays2'), $('#orCalTitle2'), m2);
        $('#orRangeCaption').textContent =
            `Từ ngày: ${state.selectedStart ? dmy(state.selectedStart) : '--'} - Đến ngày: ${state.selectedEnd ? dmy(state.selectedEnd) : '--'}`;
    }

    function filters() {
        return {
            interest: $('#orInterest').value,
            orientation: $('#orOrientation').value,
            merge_product: $('#orMergeProduct').checked ? 1 : 0,
            group_category: $('#orGroupCategory').checked ? 1 : 0,
            order_preset: state.orderPreset,
            order_from: state.orderFrom,
            order_to: state.orderTo,
            delivery_preset: state.deliveryPreset,
            delivery_from: state.deliveryFrom,
            delivery_to: state.deliveryTo,
            status: $('#orStatus').value,
            customer: $('#orCustomer').value.trim(),
            product: $('#orProduct').value.trim(),
            product_type: $('#orProductType').value,
            employee: $('#orEmployee').value,
        };
    }

    function queryString() {
        const p = new URLSearchParams();
        Object.entries(filters()).forEach(([k,v]) => {
            if (v !== '' && v !== null && v !== undefined) p.set(k, v);
        });
        return p.toString();
    }

    async function loadReport() {
        $('#orLoading').classList.remove('or-hide');
        try {
            const res = await fetch(dataUrl + '?' + queryString(), {
                headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            state.lastData = await res.json();
            renderAll(state.lastData);
        } catch (e) {
            console.error(e);
            $('#orChartBox').innerHTML = '<div style="padding:30px;color:#b91c1c">Không tải được dữ liệu báo cáo.</div>';
        } finally {
            $('#orLoading').classList.add('or-hide');
        }
    }

    function formatMoney(v) {
        return Number(v || 0).toLocaleString('vi-VN');
    }

    function renderAll(data) {
        $('#orChartTitle').textContent = data.title || 'Báo cáo đặt hàng';
        renderChart(data.chart || []);
        renderReport(data);
    }

    function renderChart(items) {
        const box = $('#orChartBox');
        box.innerHTML = '';
        if (!items.length) {
            box.innerHTML = '<div style="align-self:center;width:100%;text-align:center;color:#64748b">Không có dữ liệu phù hợp</div>';
            return;
        }
        const max = Math.max(...items.map(i => Number(i.value || 0)), 1);
        items.forEach(item => {
            const wrap = document.createElement('div');
            wrap.className = 'or-bar-wrap';
            const bar = document.createElement('div');
            bar.className = 'or-bar';
            bar.style.height = Math.max(2, (Number(item.value || 0) / max) * 88) + '%';
            bar.title = `${item.label}: ${formatMoney(item.value)}`;
            const label = document.createElement('div');
            label.className = 'or-bar-label';
            label.textContent = item.label;
            wrap.append(bar, label);
            box.appendChild(wrap);
        });
    }

    function renderReport(data) {
        $('#orCreated').textContent = 'Ngày lập: ' + (data.generated_at || '');
        $('#orReportTitle').textContent = data.title || '';
        $('#orReportSub').innerHTML = `${data.range_label || ''}<br>Chi nhánh: Chi nhánh trung tâm`;
        $('#orPaper').className = 'or-paper ' + (data.orientation === 'horizontal' ? 'horizontal' : '');

        const columns = data.columns || [];
        $('#orHead').innerHTML = '<tr>' + columns.map(c => `<th>${escapeHtml(c.label)}</th>`).join('') + '</tr>';

        let body = '';
        if (columns.length) {
            body += '<tr class="or-summary">' + columns.map(c => {
                let value = data.summary?.[c.key] ?? '';
                if (c.type === 'money') value = formatMoney(value);
                if (c.type === 'number') value = Number(value || 0).toLocaleString('vi-VN');
                return `<td>${escapeHtml(String(value))}</td>`;
            }).join('') + '</tr>';
        }

        if (!(data.rows || []).length) {
            body += `<tr><td class="or-empty" colspan="${Math.max(columns.length,1)}">Báo cáo không có dữ liệu</td></tr>`;
        } else {
            body += data.rows.map(row => '<tr>' + columns.map(c => {
                let value = row[c.key] ?? '';
                if (c.type === 'money') value = formatMoney(value);
                if (c.type === 'number') value = Number(value || 0).toLocaleString('vi-VN');
                return `<td>${escapeHtml(String(value))}</td>`;
            }).join('') + '</tr>').join('');
        }
        $('#orBody').innerHTML = body;
    }

    function escapeHtml(v) {
        return v.replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch]));
    }

    function switchView(view) {
        state.view = view;
        $$('.or-pill').forEach(b => b.classList.toggle('active', b.dataset.view === view));
        $('#orChartView').classList.toggle('or-hide', view !== 'chart');
        $('#orReportView').classList.toggle('or-hide', view !== 'report');
    }

    let timer;
    function debounceLoad() {
        clearTimeout(timer);
        timer = setTimeout(loadReport, 350);
    }

    $$('.or-pill').forEach(b => b.addEventListener('click', () => switchView(b.dataset.view)));
    $('#orOrderPresetBtn').addEventListener('click', e => showPreset('order', e.currentTarget));
    $('#orOrderCustomBtn').addEventListener('click', e => showRange('order', e.currentTarget));
    $('#orDeliveryPresetBtn').addEventListener('click', e => showPreset('delivery', e.currentTarget));
    $('#orDeliveryCustomBtn').addEventListener('click', e => showRange('delivery', e.currentTarget));

    $('#orPresetPop').addEventListener('click', e => {
        const b = e.target.closest('[data-preset]');
        if (!b) return;
        const preset = b.dataset.preset;
        const labels = {
            today:'Hôm nay', yesterday:'Hôm qua', this_week:'Tuần này',
            last_week:'Tuần trước', last_7_days:'7 ngày qua',
            this_month:'Tháng này', last_month:'Tháng trước', all:'Toàn thời gian'
        };
        if (state.rangeTarget === 'order') {
            state.orderPreset = preset;
            state.orderFrom = state.orderTo = '';
            $('#orOrderPresetBtn span:first-child').textContent = labels[preset];
            $('input[name="order_time_mode"][value="preset"]').checked = true;
        } else {
            state.deliveryPreset = preset;
            state.deliveryFrom = state.deliveryTo = '';
            $('#orDeliveryPresetBtn span:first-child').textContent = labels[preset];
            $('input[name="delivery_time_mode"][value="preset"]').checked = true;
        }
        closeAll();
        loadReport();
    });

    $('[data-cal-prev]').addEventListener('click', () => {
        state.calendarMonth = new Date(state.calendarMonth.getFullYear(), state.calendarMonth.getMonth()-1, 1);
        renderCalendars();
    });
    $('[data-cal-next]').addEventListener('click', () => {
        state.calendarMonth = new Date(state.calendarMonth.getFullYear(), state.calendarMonth.getMonth()+1, 1);
        renderCalendars();
    });
    $('#orRangeCancel').addEventListener('click', closeAll);
    $('#orRangeApply').addEventListener('click', () => {
        if (!state.selectedStart) return;
        if (!state.selectedEnd) state.selectedEnd = new Date(state.selectedStart);
        const from = ymd(state.selectedStart), to = ymd(state.selectedEnd);
        const label = `${dmy(state.selectedStart)} - ${dmy(state.selectedEnd)}`;

        if (state.rangeTarget === 'order') {
            state.orderPreset = 'custom';
            state.orderFrom = from;
            state.orderTo = to;
            $('#orOrderCustomBtn span:first-child').textContent = label;
            $('input[name="order_time_mode"][value="custom"]').checked = true;
        } else {
            state.deliveryPreset = 'custom';
            state.deliveryFrom = from;
            state.deliveryTo = to;
            $('#orDeliveryCustomBtn span:first-child').textContent = label;
            $('input[name="delivery_time_mode"][value="custom"]').checked = true;
        }
        closeAll();
        loadReport();
    });

    $('#orExport').addEventListener('click', () => {
        window.location.href = exportUrl + '?' + queryString();
    });

    ['orOrientation','orInterest','orStatus','orProductType','orEmployee','orMergeProduct','orGroupCategory']
        .forEach(id => $('#' + id).addEventListener('change', loadReport));
    ['orCustomer','orProduct'].forEach(id => $('#' + id).addEventListener('input', debounceLoad));

    document.addEventListener('click', e => {
        if (!e.target.closest('.or-pop') && !e.target.closest('.or-time-btn')) closeAll();
    });

    loadReport();
})();
