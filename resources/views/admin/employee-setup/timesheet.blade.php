@extends('layouts.admin')

@section('title', 'Bảng chấm công')

@section('content')
<div class="ts-page">
    <div class="ts-head">
        <h1>Bảng chấm công</h1>

        <div class="ts-toolbar">
            <div class="ts-search" id="tsSearchWrap">
                <input type="text" id="tsSearch" placeholder="Tìm kiếm nhân viên" oninput="tsRender()" autocomplete="off">
                <span class="ts-search-ic">⌕</span>
            </div>

            <div class="ts-select-wrap">
                <button type="button" class="ts-btn" onclick="tsTogglePeriodMenu()">
                    <span id="tsPeriodText">Theo tuần</span>
                    <span>⌄</span>
                </button>
                <div class="ts-menu" id="tsPeriodMenu">
                    <button onclick="tsSetPeriod('day')">Theo ngày</button>
                    <button onclick="tsSetPeriod('week')">Theo tuần ✓</button>
                    <button onclick="tsSetPeriod('month')">Theo tháng</button>
                </div>
            </div>

            <div class="ts-week-nav">
                <button class="ts-small-btn" onclick="tsChangeWeek(-7)">‹</button>
                <button class="ts-btn" id="tsWeekLabel" onclick="tsToggleCalendar()">Đang tải...</button>
                <button class="ts-small-btn" onclick="tsChangeWeek(7)">›</button>
                <div class="ts-calendar" id="tsCalendar"></div>
            </div>

            <div class="ts-spacer"></div>

            <div class="ts-select-wrap">
                <button type="button" class="ts-btn" onclick="tsToggleViewMenu()">
                    <span id="tsViewText">☉ Xem theo nhân viên</span>
                    <span>⌄</span>
                </button>
                <div class="ts-menu ts-menu-right" id="tsViewMenu">
                    <button onclick="tsSetView('employee')">Xem theo nhân viên ✓</button>
                    <button onclick="tsSetView('shift')">Xem theo ca</button>
                </div>
            </div>

            <button type="button" class="ts-btn" onclick="tsOpenApprove()">☑ Duyệt chấm công</button>
            <button type="button" class="ts-more">...</button>
        </div>
    </div>

    <div class="ts-table-wrap">
        <table class="ts-table" id="tsTable"></table>
    </div>
</div>

<div class="ts-legend" id="tsLegend" style="display:none">
    <span><i class="dot blue"></i>Đúng giờ</span>
    <span><i class="dot purple"></i>Đi muộn / Về sớm</span>
    <span><i class="dot red"></i>Chấm công thiếu</span>
    <span><i class="dot orange"></i>Chưa chấm công</span>
    <span><i class="dot gray"></i>Nghỉ làm</span>
</div>

{{-- Modal duyệt chấm công --}}
<div class="ts-modal" id="tsApproveModal">
    <div class="ts-modal-backdrop" onclick="tsCloseApprove()"></div>

    <div class="ts-modal-box">
        <div class="ts-modal-head">
            <h2>Yêu cầu chờ duyệt</h2>
            <button onclick="tsCloseApprove()">×</button>
        </div>

        <div class="ts-tabs">
            <button class="ts-tab active" onclick="tsApproveTab('employee', this)">Nhân viên</button>
            <button class="ts-tab" onclick="tsApproveTab('attendance', this)">Chấm công</button>
        </div>

        <div class="ts-modal-body">
            <div class="ts-filter">
                <div id="tsEmployeeRequestTypes">
                    <div class="ts-filter-title">Loại yêu cầu</div>
                    <label><input type="checkbox"> Tạo hồ sơ mới</label>
                    <label><input type="checkbox"> Cập nhật SĐT</label>
                    <label><input type="checkbox"> Thiết bị mới</label>
                </div>

                <div class="ts-filter-title">Trạng thái yêu cầu</div>
                <label><input type="radio" name="status" checked> Chưa duyệt</label>
                <label><input type="radio" name="status"> Đã duyệt</label>

                <div class="ts-filter-title">Nhân viên</div>
                <input class="ts-filter-input" placeholder="Tìm kiếm nhân viên">

                <div class="ts-filter-title">Thời gian</div>
                <button type="button" class="ts-filter-date" onclick="tsToggleApproveTimeMenu()">Toàn thời gian <span>›</span></button>
                <button type="button" class="ts-filter-date" onclick="tsToggleRangePopover()">Lựa chọn khác <span>▣</span></button>

                <div class="ts-filter-title">Chi nhánh</div>
                <input class="ts-filter-input" placeholder="Chọn chi nhánh" value="">
            </div>

            <div class="ts-approve-table-wrap">
                <table class="ts-approve-table" id="tsApproveTable">
                    <thead>
                        <tr>
                            <th><input type="checkbox"></th>
                            <th>Thời gian</th>
                            <th>Tên nhân viên</th>
                            <th id="tsApproveTypeCol">Loại yêu cầu</th>
                            <th>Nội dung</th>
                            <th>Xác nhận</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="ts-empty">Không có kết quả phù hợp</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="ts-modal-foot">
            <button onclick="tsCloseApprove()">Xong</button>
        </div>
    </div>

    {{-- Popover Toàn thời gian --}}
    <div class="ts-time-popover" id="tsApproveTimeMenu">
        <div class="ts-time-grid">
            <div>
                <b>Theo ngày</b>
                <button onclick="tsPickQuickRange('today')">Hôm nay</button>
                <button onclick="tsPickQuickRange('yesterday')">Hôm qua</button>
            </div>
            <div>
                <b>Theo tuần</b>
                <button onclick="tsPickQuickRange('this_week')">Tuần này</button>
                <button onclick="tsPickQuickRange('last_week')">Tuần trước</button>
                <button onclick="tsPickQuickRange('last_7')">7 ngày qua</button>
            </div>
            <div>
                <b>Theo Tháng</b>
                <button onclick="tsPickQuickRange('this_month')">Tháng này</button>
                <button onclick="tsPickQuickRange('last_month')">Tháng trước</button>
                <button>Tháng này âm lịch</button>
                <button>Tháng trước âm lịch</button>
                <button onclick="tsPickQuickRange('last_30')">30 ngày qua</button>
            </div>
            <div>
                <b>Theo Quý</b>
                <button onclick="tsPickQuickRange('this_quarter')">Quý này</button>
                <button onclick="tsPickQuickRange('last_quarter')">Quý trước</button>
            </div>
            <div>
                <b>Theo Năm</b>
                <button onclick="tsPickQuickRange('this_year')">Năm nay</button>
                <button onclick="tsPickQuickRange('last_year')">Năm trước</button>
                <button>Năm nay âm lịch</button>
                <button>Năm trước âm lịch</button>
                <button class="active" onclick="tsPickQuickRange('all')">Toàn thời gian</button>
            </div>
        </div>
    </div>

    {{-- Popover Lựa chọn khác --}}
    <div class="ts-range-popover" id="tsRangePopover">
        <div class="ts-range-head">
            <b>Từ ngày: <span id="tsFromText"></span> - Đến ngày: <span id="tsToText"></span></b>
        </div>

        <div class="ts-range-calendars" id="tsRangeCalendars"></div>

        <div class="ts-range-foot">
            <button type="button" class="link-btn" onclick="tsRangeToday()">Hôm nay</button>
            <div>
                <button type="button" class="ghost-btn" onclick="tsCloseRangePopover()">Bỏ qua</button>
                <button type="button" class="primary-btn" onclick="tsApplyRangePopover()">Đồng ý</button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/timesheet/index-style-1.css') }}?v=1">

<script>
(function () {
    const DATA_URL = "{{ route('admin.employee-setup.schedule.data') }}";

    let weekStart = startOfWeek(new Date());
    let data = null;
    let viewMode = 'employee';
    let periodMode = 'week';

    let rangeBaseMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
    let rangeFrom = new Date();
    let rangeTo = new Date();
    let pickingEnd = false;

    function pad(n) { return String(n).padStart(2, '0'); }
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function dmy(d) { return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear(); }
    function sameDate(a,b){ return iso(a) === iso(b); }
    function clone(d){ return new Date(d.getFullYear(), d.getMonth(), d.getDate()); }

    function startOfWeek(d) {
        const x = new Date(d.getFullYear(), d.getMonth(), d.getDate());
        const day = x.getDay() || 7;
        x.setDate(x.getDate() - day + 1);
        return x;
    }
    function money(v) {
        if (v === null || v === undefined || v === '') return 'Chưa thiết lập lương';
        return new Intl.NumberFormat('vi-VN').format(v) + 'đ';
    }

    function schedulesForEmployee(empId) {
        if (!data) return [];
        const arr = [];
        Object.keys(data.cells || {}).forEach(function (key) {
            (data.cells[key] || []).forEach(function (it) {
                if (Number(it.employee_id) === Number(empId)) arr.push(it);
            });
        });
        return arr;
    }

    function load() {
        document.getElementById('tsWeekLabel').textContent = 'Đang tải...';
        fetch(DATA_URL + '?week_start=' + iso(weekStart), { headers: { Accept: 'application/json' } })
            .then(r => r.json())
            .then(d => {
                data = d;
                document.getElementById('tsWeekLabel').textContent = d.week_label || 'Theo tuần';
                renderCalendar();
                tsRender();
            })
            .catch(() => {
                document.getElementById('tsTable').innerHTML = '<tr><td class="ts-empty">Không tải được dữ liệu chấm công</td></tr>';
            });
    }

    window.tsRender = function () {
        if (!data) return;
        document.getElementById('tsLegend').style.display = viewMode === 'shift' ? 'flex' : 'none';

        if (viewMode === 'shift') renderShiftMode();
        else renderEmployeeMode();
    };

    function renderEmployeeMode() {
        const q = document.getElementById('tsSearch').value.trim().toLowerCase();
        let employees = data.employees || [];
        if (q) {
            employees = employees.filter(e =>
                String(e.name || '').toLowerCase().includes(q) ||
                String(e.code || '').toLowerCase().includes(q)
            );
        }

        let html = `
            <thead>
                <tr>
                    <th style="width:220px">Nhân viên</th>
                    <th style="width:170px">Loại lương</th>
                    <th>Đi làm</th>
                    <th>Nghỉ làm</th>
                    <th>Đi muộn</th>
                    <th>Về sớm</th>
                    <th>Làm thêm</th>
                    <th style="width:160px;text-align:right">Lương dự kiến ⓘ</th>
                </tr>
            </thead>
            <tbody>
        `;

        if (!employees.length) {
            html += `<tr><td colspan="8" class="ts-empty">Không có nhân viên phù hợp</td></tr>`;
        } else {
            employees.forEach(emp => {
                const assigned = schedulesForEmployee(emp.id);
                const workText = assigned.length
                    ? `Có ${assigned.length} ca làm việc trong tuần`
                    : 'Nhân viên chưa có dữ liệu chấm công';

                html += `
                    <tr>
                        <td>
                            <div class="ts-emp-name">${emp.name || '—'}</div>
                            <div class="ts-emp-code">${emp.code || ''}</div>
                        </td>
                        <td>${emp.salary_configured ? 'Theo ca làm việc' : 'Chưa thiết lập'}</td>
                        <td colspan="5" class="ts-muted">${workText}</td>
                        <td class="ts-money">${money(emp.expected_salary)}</td>
                    </tr>
                `;
            });
        }

        html += '</tbody>';
        document.getElementById('tsTable').innerHTML = html;
    }

    function renderShiftMode() {
        const days = data.days || [];
        const shifts = data.shifts || [];

        let html = '<thead><tr><th style="width:150px">Ca làm việc</th>';
        days.forEach(d => html += `<th>${d.label} &nbsp; ${d.day}</th>`);
        html += '</tr></thead><tbody>';

        if (!shifts.length) {
            html += `<tr><td colspan="${days.length + 1}" class="ts-empty">Chưa có ca làm việc</td></tr>`;
        } else {
            shifts.forEach(shift => {
                html += `<tr><td class="ts-shift-left">${shift.name}<span class="ts-shift-time">${shift.start} - ${shift.end}</span></td>`;

                days.forEach(day => {
                    const key = shift.id + '_' + day.date;
                    const list = data.cells[key] || [];
                    if (list.length) {
                        html += '<td>' + list.map(e => `<div class="ts-emp-name">${e.name}</div>`).join('') + '</td>';
                    } else {
                        html += `<td class="ts-muted">Chưa có dữ liệu</td>`;
                    }
                });

                html += '</tr>';
            });
        }

        html += '</tbody>';
        document.getElementById('tsTable').innerHTML = html;
    }

    window.tsChangeWeek = function (days) {
        weekStart.setDate(weekStart.getDate() + days);
        load();
    };

    window.tsTogglePeriodMenu = function () {
        document.getElementById('tsPeriodMenu').classList.toggle('open');
        document.getElementById('tsViewMenu').classList.remove('open');
    };

    window.tsSetPeriod = function (mode) {
        periodMode = mode;
        const map = { day: 'Theo ngày', week: 'Theo tuần', month: 'Theo tháng' };
        document.getElementById('tsPeriodText').textContent = map[mode];
        document.getElementById('tsPeriodMenu').classList.remove('open');
    };

    window.tsToggleViewMenu = function () {
        document.getElementById('tsViewMenu').classList.toggle('open');
        document.getElementById('tsPeriodMenu').classList.remove('open');
    };

    window.tsSetView = function (mode) {
        viewMode = mode;
        document.getElementById('tsViewText').textContent = mode === 'shift' ? '▣ Xem theo ca' : '☉ Xem theo nhân viên';
        document.getElementById('tsViewMenu').classList.remove('open');
        tsRender();
    };

    window.tsToggleCalendar = function () {
        document.getElementById('tsCalendar').classList.toggle('open');
    };

    function renderCalendar() {
        const cal = document.getElementById('tsCalendar');
        const base = new Date(weekStart.getFullYear(), weekStart.getMonth(), 1);
        const month = base.getMonth();
        const year = base.getFullYear();
        const firstDay = base.getDay() || 7;
        const cursor = new Date(year, month, 1 - firstDay + 1);

        let html = `<div class="ts-cal-title">Thg ${month + 1} ${year}</div>`;
        html += `<div class="ts-cal-grid">
            <b>T2</b><b>T3</b><b>T4</b><b>T5</b><b>T6</b><b>T7</b><b style="color:red">CN</b>
        `;

        const weekEnd = new Date(weekStart);
        weekEnd.setDate(weekEnd.getDate() + 6);

        for (let i = 0; i < 42; i++) {
            const d = new Date(cursor);
            d.setDate(cursor.getDate() + i);
            const inWeek = d >= weekStart && d <= weekEnd;
            const active = iso(d) === iso(new Date());
            html += `<span class="${inWeek ? 'in-week' : ''} ${active ? 'active' : ''}" onclick="tsPickDate('${iso(d)}')">${d.getDate()}</span>`;
        }

        html += '</div>';
        cal.innerHTML = html;
    }

    window.tsPickDate = function (date) {
        weekStart = startOfWeek(new Date(date));
        document.getElementById('tsCalendar').classList.remove('open');
        load();
    };

    window.tsOpenApprove = function () {
        document.getElementById('tsApproveModal').classList.add('open');
    };

    window.tsCloseApprove = function () {
        document.getElementById('tsApproveModal').classList.remove('open');
        closeAllApprovePopovers();
    };

    window.tsApproveTab = function (tab, btn) {
        document.querySelectorAll('.ts-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const typeBox = document.getElementById('tsEmployeeRequestTypes');
        const typeCol = document.getElementById('tsApproveTypeCol');

        if (tab === 'attendance') {
            typeBox.style.display = 'none';
            typeCol.textContent = 'Nội dung';
        } else {
            typeBox.style.display = 'block';
            typeCol.textContent = 'Loại yêu cầu';
        }
    };

    function closeAllApprovePopovers() {
        document.getElementById('tsApproveTimeMenu')?.classList.remove('open');
        document.getElementById('tsRangePopover')?.classList.remove('open');
    }

    window.tsToggleApproveTimeMenu = function () {
        if (window.event) window.event.stopPropagation();
        document.getElementById('tsRangePopover').classList.remove('open');
        document.getElementById('tsApproveTimeMenu').classList.toggle('open');
    };

    window.tsToggleRangePopover = function () {
        if (window.event) window.event.stopPropagation();
        document.getElementById('tsApproveTimeMenu').classList.remove('open');
        renderRangePicker();
        document.getElementById('tsRangePopover').classList.toggle('open');
    };

    window.tsCloseRangePopover = function () {
        if (window.event) window.event.stopPropagation();
        document.getElementById('tsRangePopover').classList.remove('open');
    };

    window.tsApplyRangePopover = function () {
        if (window.event) window.event.stopPropagation();
        document.getElementById('tsRangePopover').classList.remove('open');
        if (typeof appToast === 'function') appToast('Đã chọn thời gian: ' + dmy(rangeFrom) + ' - ' + dmy(rangeTo), true);
    };

    window.tsRangeToday = function () {
        if (window.event) window.event.stopPropagation();
        rangeFrom = new Date();
        rangeTo = new Date();
        rangeBaseMonth = new Date(rangeFrom.getFullYear(), rangeFrom.getMonth(), 1);
        pickingEnd = false;
        renderRangePicker();
    };

    window.tsPickQuickRange = function(type) {
        const now = new Date();
        let from = clone(now), to = clone(now);

        if (type === 'yesterday') { from.setDate(from.getDate() - 1); to = clone(from); }
        if (type === 'this_week') { from = startOfWeek(now); to = clone(from); to.setDate(to.getDate() + 6); }
        if (type === 'last_week') { from = startOfWeek(now); from.setDate(from.getDate() - 7); to = clone(from); to.setDate(to.getDate() + 6); }
        if (type === 'last_7') { from.setDate(from.getDate() - 6); }
        if (type === 'this_month') { from = new Date(now.getFullYear(), now.getMonth(), 1); to = new Date(now.getFullYear(), now.getMonth() + 1, 0); }
        if (type === 'last_month') { from = new Date(now.getFullYear(), now.getMonth() - 1, 1); to = new Date(now.getFullYear(), now.getMonth(), 0); }
        if (type === 'last_30') { from.setDate(from.getDate() - 29); }
        if (type === 'this_quarter') {
            const q = Math.floor(now.getMonth() / 3) * 3;
            from = new Date(now.getFullYear(), q, 1);
            to = new Date(now.getFullYear(), q + 3, 0);
        }
        if (type === 'last_quarter') {
            const q = Math.floor(now.getMonth() / 3) * 3 - 3;
            from = new Date(now.getFullYear(), q, 1);
            to = new Date(now.getFullYear(), q + 3, 0);
        }
        if (type === 'this_year') { from = new Date(now.getFullYear(), 0, 1); to = new Date(now.getFullYear(), 11, 31); }
        if (type === 'last_year') { from = new Date(now.getFullYear() - 1, 0, 1); to = new Date(now.getFullYear() - 1, 11, 31); }
        if (type === 'all') { closeAllApprovePopovers(); return; }

        rangeFrom = from; rangeTo = to;
        document.getElementById('tsApproveTimeMenu').classList.remove('open');
        if (typeof appToast === 'function') appToast('Đã chọn thời gian: ' + dmy(rangeFrom) + ' - ' + dmy(rangeTo), true);
    };

    function renderRangePicker() {
        document.getElementById('tsFromText').textContent = dmy(rangeFrom);
        document.getElementById('tsToText').textContent = dmy(rangeTo);

        const wrap = document.getElementById('tsRangeCalendars');
        wrap.innerHTML = renderOneRangeMonth(rangeBaseMonth, true) + renderOneRangeMonth(new Date(rangeBaseMonth.getFullYear(), rangeBaseMonth.getMonth() + 1, 1), false);
    }

    function renderOneRangeMonth(base, isLeft) {
        const month = base.getMonth();
        const year = base.getFullYear();
        const firstDay = base.getDay() || 7;
        const cursor = new Date(year, month, 1 - firstDay + 1);

        let html = '<div class="ts-range-cal">';
        html += '<div class="ts-range-cal-top">';
        html += isLeft ? '<button class="ts-range-arrow" onclick="tsMoveRangeMonth(-1)">‹</button>' : '<span style="width:28px"></span>';
        html += '<div class="ts-range-title">Tháng ' + (month + 1) + ' ' + year + '</div>';
        html += !isLeft ? '<button class="ts-range-arrow" onclick="tsMoveRangeMonth(1)">›</button>' : '<span style="width:28px"></span>';
        html += '</div>';

        html += '<div class="ts-range-grid">';
        html += '<b>T2</b><b>T3</b><b>T4</b><b>T5</b><b>T6</b><b>T7</b><b class="sun">CN</b>';

        for (let i = 0; i < 42; i++) {
            const d = new Date(cursor);
            d.setDate(cursor.getDate() + i);
            const muted = d.getMonth() !== month;
            const active = sameDate(d, rangeFrom) || sameDate(d, rangeTo);
            const inRange = d >= rangeFrom && d <= rangeTo;
            html += '<span class="' + (muted ? 'muted ' : '') + (active ? 'active ' : '') + (inRange ? 'in-range ' : '') + '" onclick="tsPickRangeDate(\'' + iso(d) + '\')">' + d.getDate() + '</span>';
        }

        html += '</div></div>';
        return html;
    }

    window.tsMoveRangeMonth = function(delta) {
        if (window.event) window.event.stopPropagation();
        rangeBaseMonth = new Date(rangeBaseMonth.getFullYear(), rangeBaseMonth.getMonth() + delta, 1);
        renderRangePicker();
    };

    window.tsPickRangeDate = function(date) {
        if (window.event) window.event.stopPropagation();
        const d = new Date(date);
        if (!pickingEnd) {
            rangeFrom = d;
            rangeTo = d;
            pickingEnd = true;
        } else {
            if (d < rangeFrom) {
                rangeTo = rangeFrom;
                rangeFrom = d;
            } else {
                rangeTo = d;
            }
            pickingEnd = false;
        }
        renderRangePicker();
    };
document.getElementById('tsRangePopover')?.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    document.getElementById('tsApproveTimeMenu')?.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.ts-select-wrap')) {
            document.getElementById('tsPeriodMenu')?.classList.remove('open');
            document.getElementById('tsViewMenu')?.classList.remove('open');
        }

        if (!e.target.closest('.ts-week-nav')) {
            document.getElementById('tsCalendar')?.classList.remove('open');
        }

        if (
            !e.target.closest('.ts-filter-date') &&
            !e.target.closest('.ts-time-popover') &&
            !e.target.closest('.ts-range-popover')
        ) {
            closeAllApprovePopovers();
        }
    });

    renderRangePicker();
    load();
})();
</script>
@endsection
