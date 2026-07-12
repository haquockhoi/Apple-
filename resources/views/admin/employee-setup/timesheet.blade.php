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

<script
    src="{{ asset('assets/admin/employee-setup/timesheet/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.employee-setup.schedule.data')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
