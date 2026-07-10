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

            <label class="or-label">Kiểu hiển thị <span style="color:#0d75ed">•</span></label>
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

<script>
(() => {
    const $ = (s, root=document) => root.querySelector(s);
    const $$ = (s, root=document) => [...root.querySelectorAll(s)];
    const dataUrl = @json(route('admin.reports.orders.data'));
    const exportUrl = @json(route('admin.reports.orders.export'));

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
</script>
@endsection
