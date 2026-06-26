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

<style>
.ts-page { width: 100%; max-width: 1360px; margin: 0 auto; padding: 0 6px 40px; }
body:has(.ts-page) .kiot-topbar,
body:has(.ts-page) .kiot-navbar,
main.kiot-admin-main:has(.ts-page) {
    max-width: none !important;
    padding-left: 120px !important;
    padding-right: 120px !important;
}
.ts-head h1 { font-size: 18px; margin: 0 0 14px; font-weight: 800; color: #111827; }
.ts-toolbar { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; }
.ts-spacer { flex: 1; }

.ts-search { position: relative; width: 230px; }
.ts-search input {
    width: 100%; height: 36px; border: 1px solid #cbd5e1; border-radius: 6px;
    padding: 0 34px 0 38px; outline: none; background: #fff; font-size: 14px;
}
.ts-search input:focus { border-color: #0b74de; }
.ts-search-ic { position: absolute; left: 13px; top: 8px; color: #64748b; }

.ts-btn, .ts-small-btn, .ts-more {
    height: 36px; border: 1px solid #cbd5e1; background: #fff; border-radius: 6px;
    padding: 0 13px; font-weight: 600; color: #0f172a; cursor: pointer;
}
.ts-small-btn { width: 34px; padding: 0; font-size: 18px; }
.ts-more { width: 36px; padding: 0; font-weight: 800; }
.ts-btn:hover, .ts-small-btn:hover, .ts-more:hover { background: #f8fafc; }

.ts-select-wrap, .ts-week-nav { position: relative; display: flex; align-items: center; gap: 4px; }
.ts-menu {
    display: none; position: absolute; top: 40px; left: 0; min-width: 130px; background: #fff;
    border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 12px 30px rgba(15,23,42,.18);
    z-index: 20; overflow: hidden;
}
.ts-menu.open { display: block; }
.ts-menu-right { left: auto; right: 0; min-width: 185px; }
.ts-menu button {
    display: block; width: 100%; padding: 11px 14px; border: 0; background: #fff;
    text-align: left; cursor: pointer; font-weight: 600; color: #334155;
}
.ts-menu button:hover { background: #f1f5f9; }

.ts-calendar {
    display: none; position: absolute; top: 42px; left: 40px; width: 330px; background: #fff;
    border-radius: 12px; box-shadow: 0 16px 40px rgba(15,23,42,.2); padding: 16px; z-index: 30;
}
.ts-calendar.open { display: block; }
.ts-cal-title { display: inline-block; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-weight: 700; }
.ts-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; margin-top: 14px; text-align: center; }
.ts-cal-grid b { font-size: 13px; color: #475569; padding: 5px 0; }
.ts-cal-grid span { padding: 8px 0; border-radius: 8px; font-size: 14px; cursor: pointer; }
.ts-cal-grid span:hover { background: #eaf3ff; }
.ts-cal-grid span.active { background: #476781; color: #fff; font-weight: 700; }
.ts-cal-grid span.in-week { background: #e8f1ff; }

.ts-table-wrap { background: #fff; border-radius: 8px; overflow: auto; min-height: 520px; }
.ts-table { width: 100%; border-collapse: collapse; min-width: 920px; }
.ts-table th {
    background: #eef3f8; height: 38px; padding: 0 12px; text-align: left;
    font-size: 13px; color: #0f172a; border-bottom: 1px solid #d5dee8; font-weight: 800;
}
.ts-table td {
    height: 58px; padding: 8px 12px; border-bottom: 1px solid #e5e7eb;
    color: #334155; font-size: 14px; vertical-align: middle;
}
.ts-table tr:hover td { background: #f8fbff; }
.ts-emp-name { font-weight: 800; color: #111827; }
.ts-emp-code { color: #64748b; margin-top: 2px; }
.ts-muted { color: #64748b; }
.ts-empty { text-align: center; color: #64748b; padding: 32px !important; }
.ts-money { text-align: right; color: #0f172a; font-weight: 800; }
.ts-shift-left { width: 150px; font-weight: 800; color: #0f172a; border-right: 1px solid #e5e7eb; }
.ts-shift-time { display: block; color: #64748b; font-weight: 500; margin-top: 3px; }
.ts-legend {
    position: fixed; left: 50%; bottom: 64px; transform: translateX(-50%);
    display: flex; gap: 18px; background: #fff; border-radius: 999px;
    padding: 10px 18px; box-shadow: 0 12px 35px rgba(15,23,42,.18);
    font-size: 13px; color: #475569; z-index: 5;
}
.ts-legend span { display: flex; align-items: center; gap: 6px; white-space: nowrap; }
.dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
.blue { background: #1683ff; } .purple { background: #8b5cf6; } .red { background: #ef4444; }
.orange { background: #f59e0b; } .gray { background: #94a3b8; }

.ts-modal { display: none; position: fixed; inset: 0; z-index: 9999; }
.ts-modal.open { display: block; }
.ts-modal-backdrop { position: absolute; inset: 0; background: rgba(0,0,0,.52); }
.ts-modal-box {
    position: relative; width: min(1030px, calc(100vw - 80px)); height: min(610px, calc(100vh - 80px));
    margin: 42px auto; background: #fff; border-radius: 10px; box-shadow: 0 20px 60px rgba(0,0,0,.25);
    display: flex; flex-direction: column; overflow: visible;
}
.ts-modal-head { height: 60px; padding: 0 22px; display: flex; align-items: center; justify-content: space-between; }
.ts-modal-head h2 { margin: 0; font-size: 18px; font-weight: 800; }
.ts-modal-head button { border: 0; background: transparent; font-size: 24px; cursor: pointer; }
.ts-tabs { height: 42px; display: flex; align-items: end; gap: 18px; padding: 0 22px; border-bottom: 1px solid #e5e7eb; background:#fff; }
.ts-tab { border: 0; background: transparent; padding: 0 0 10px; font-weight: 700; color: #64748b; cursor: pointer; }
.ts-tab.active { color: #1f4f7a; border-bottom: 2px solid #1f4f7a; }
.ts-modal-body {
    flex: 1; display: grid; grid-template-columns: 220px 1fr; gap: 10px;
    padding: 22px; overflow: visible; background:#fff;
}
.ts-filter { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; position: relative; overflow: visible; background:#fff; z-index: 3; }
.ts-filter-title { font-weight: 800; margin: 10px 0 7px; color: #0f172a; }
.ts-filter label { display: block; margin: 7px 0; color: #334155; }
.ts-filter input[type="radio"], .ts-filter input[type="checkbox"] { accent-color: #0b74de; }
.ts-filter-input, .ts-filter-date {
    width: 100%; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 11px;
    background: #fff; outline: none; text-align: left; color: #334155;
}
.ts-filter-date { margin-bottom: 6px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; }
.ts-approve-table-wrap { overflow: auto; min-height: 340px; background:#fff; z-index: 1; }
.ts-approve-table { width: 100%; border-collapse: collapse; min-width: 650px; }
.ts-approve-table th { background: #eef0f3; height: 36px; padding: 0 10px; font-size: 13px; text-align: left; }
.ts-approve-table td { border-bottom: 1px solid #e5e7eb; padding: 13px 10px; color: #64748b; text-align: center; }

.ts-time-popover {
    display: none; position: absolute; left: 250px; top: 205px; width: 670px; background: #fff;
    border-radius: 10px; padding: 16px; box-shadow: 0 14px 40px rgba(15,23,42,.2); z-index: 10030;
}
.ts-time-popover.open { display: block; }
.ts-time-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; }
.ts-time-grid b { display: block; text-align: center; margin-bottom: 8px; }
.ts-time-grid button {
    display: block; width: 100%; height: 31px; margin: 7px 0; border: 1px solid #cbd5e1;
    border-radius: 999px; background: #fff; cursor: pointer; font-weight: 600; color: #475569;
}
.ts-time-grid button.active { background: #476781; color: #fff; }

.ts-range-popover {
    display: none; position: absolute; left: 250px; top: 205px; width: 540px; background: #fff;
    border-radius: 10px; box-shadow: 0 14px 40px rgba(15,23,42,.22); z-index: 10040; overflow: hidden;
}
.ts-range-popover.open { display: block; }
.ts-range-head { padding: 14px 18px 8px; color: #111827; }
.ts-range-calendars { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; padding: 12px 22px 18px; }
.ts-range-cal-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
.ts-range-title { text-align: center; font-weight: 800; flex:1; }
.ts-range-arrow {
    width:28px;height:28px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:pointer;color:#476781;font-weight:800;
}
.ts-range-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 7px; text-align: center; }
.ts-range-grid b { font-size: 13px; color: #475569; }
.ts-range-grid .sun { color: #ef4444; }
.ts-range-grid span { height: 28px; line-height: 28px; border-radius: 999px; cursor: pointer; color:#334155; }
.ts-range-grid span.muted { color:#b8c0cc; }
.ts-range-grid span:hover { background: #eaf3ff; }
.ts-range-grid span.active { background: #476781; color: #fff; font-weight: 800; }
.ts-range-grid span.in-range { background:#e8f1ff; }
.ts-range-foot {
    border-top: 1px solid #e5e7eb; padding: 10px 18px;
    display: flex; justify-content: space-between; align-items: center;
}
.link-btn { border: 0; background: transparent; color: #1f4f7a; font-weight: 700; cursor: pointer; }
.ghost-btn, .primary-btn {
    height: 34px; padding: 0 14px; border-radius: 7px; font-weight: 700; cursor: pointer;
}
.ghost-btn { border: 1px solid #cbd5e1; background: #fff; }
.primary-btn { border: 1px solid #476781; background: #476781; color: #fff; }

.ts-modal-foot {
    height: 58px; border-top: 1px solid #e5e7eb; display: flex;
    justify-content: flex-end; align-items: center; padding: 0 22px; background:#fff;
}
.ts-modal-foot button {
    height: 36px; padding: 0 18px; border: 1px solid #cbd5e1;
    border-radius: 7px; background: #fff; cursor: pointer; font-weight: 700;
}

@media (max-width: 900px) {
    body:has(.ts-page) .kiot-topbar,
    body:has(.ts-page) .kiot-navbar,
    main.kiot-admin-main:has(.ts-page) {
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
    .ts-toolbar { flex-wrap: wrap; }
    .ts-spacer { display: none; }
    .ts-modal-body { grid-template-columns: 1fr; }
    .ts-time-popover, .ts-range-popover { left: 18px; right: 18px; width: auto; top: 220px; }
}
</style>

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
