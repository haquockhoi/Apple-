@extends('layouts.admin')

@section('title', 'Bảng chấm công')

@section('content')
<div class="ts-page">
    <div class="ts-head">
        <h1>Bảng chấm công</h1>

        <div class="ts-toolbar">
            <div class="ts-search" id="tsSearchWrap">
                <input type="text" id="tsSearch" placeholder="Tìm kiếm nhân viên" data-ia-on-input="h_f3b73800bbb4" autocomplete="off">
                <span class="ts-search-ic">⌕</span>
            </div>

            <div class="ts-select-wrap">
                <button type="button" class="ts-btn" data-ia-on-click="h_8d3247c1100a">
                    <span id="tsPeriodText">Theo tuần</span>
                    <span>⌄</span>
                </button>
                <div class="ts-menu" id="tsPeriodMenu">
                    <button data-ia-on-click="h_7a3a93d9b6ce">Theo ngày</button>
                    <button data-ia-on-click="h_a6296d41a938">Theo tuần ✓</button>
                    <button data-ia-on-click="h_64298b39fe11">Theo tháng</button>
                </div>
            </div>

            <div class="ts-week-nav">
                <button class="ts-small-btn" data-ia-on-click="h_120a80b40273">‹</button>
                <button class="ts-btn" id="tsWeekLabel" data-ia-on-click="h_00fcf3121787">Đang tải...</button>
                <button class="ts-small-btn" data-ia-on-click="h_fc46962eafbd">›</button>
                <div class="ts-calendar" id="tsCalendar"></div>
            </div>

            <div class="ts-spacer"></div>

            <div class="ts-select-wrap">
                <button type="button" class="ts-btn" data-ia-on-click="h_052f78a6450a">
                    <span id="tsViewText">☉ Xem theo nhân viên</span>
                    <span>⌄</span>
                </button>
                <div class="ts-menu ts-menu-right" id="tsViewMenu">
                    <button data-ia-on-click="h_702960f2e17a">Xem theo nhân viên ✓</button>
                    <button data-ia-on-click="h_be6d6f2e02b3">Xem theo ca</button>
                </div>
            </div>

            <button type="button" class="ts-btn" data-ia-on-click="h_fdcbd684e72a">☑ Duyệt chấm công</button>
            <button type="button" class="ts-more">...</button>
        </div>
    </div>

    <div class="ts-table-wrap">
        <table class="ts-table" id="tsTable"></table>
    </div>
</div>

<div class="ts-legend ia_s_6b99de8b696f" id="tsLegend">
    <span><i class="dot blue"></i>Đúng giờ</span>
    <span><i class="dot purple"></i>Đi muộn / Về sớm</span>
    <span><i class="dot red"></i>Chấm công thiếu</span>
    <span><i class="dot orange"></i>Chưa chấm công</span>
    <span><i class="dot gray"></i>Nghỉ làm</span>
</div>

{{-- Modal duyệt chấm công --}}
<div class="ts-modal" id="tsApproveModal">
    <div class="ts-modal-backdrop" data-ia-on-click="h_1f15b78d2b6b"></div>

    <div class="ts-modal-box">
        <div class="ts-modal-head">
            <h2>Yêu cầu chờ duyệt</h2>
            <button data-ia-on-click="h_1f15b78d2b6b">×</button>
        </div>

        <div class="ts-tabs">
            <button class="ts-tab active" data-ia-on-click="h_bf7172b27aa1">Nhân viên</button>
            <button class="ts-tab" data-ia-on-click="h_5ff840f5fd20">Chấm công</button>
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
                <button type="button" class="ts-filter-date" data-ia-on-click="h_37cb67536fd0">Toàn thời gian <span>›</span></button>
                <button type="button" class="ts-filter-date" data-ia-on-click="h_a1b97aa70318">Lựa chọn khác <span>▣</span></button>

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
            <button data-ia-on-click="h_1f15b78d2b6b">Xong</button>
        </div>
    </div>

    {{-- Popover Toàn thời gian --}}
    <div class="ts-time-popover" id="tsApproveTimeMenu">
        <div class="ts-time-grid">
            <div>
                <b>Theo ngày</b>
                <button data-ia-on-click="h_497e23a73760">Hôm nay</button>
                <button data-ia-on-click="h_1bbb277ff47a">Hôm qua</button>
            </div>
            <div>
                <b>Theo tuần</b>
                <button data-ia-on-click="h_22f67c888c33">Tuần này</button>
                <button data-ia-on-click="h_61301c5419c6">Tuần trước</button>
                <button data-ia-on-click="h_e77d8b35c1df">7 ngày qua</button>
            </div>
            <div>
                <b>Theo Tháng</b>
                <button data-ia-on-click="h_eff42b9d3a9c">Tháng này</button>
                <button data-ia-on-click="h_17ee16aa1179">Tháng trước</button>
                <button>Tháng này âm lịch</button>
                <button>Tháng trước âm lịch</button>
                <button data-ia-on-click="h_9fb2b0789cb0">30 ngày qua</button>
            </div>
            <div>
                <b>Theo Quý</b>
                <button data-ia-on-click="h_ff937c5e9a44">Quý này</button>
                <button data-ia-on-click="h_ffbcf39a4dd4">Quý trước</button>
            </div>
            <div>
                <b>Theo Năm</b>
                <button data-ia-on-click="h_a32461352c59">Năm nay</button>
                <button data-ia-on-click="h_196e4b302234">Năm trước</button>
                <button>Năm nay âm lịch</button>
                <button>Năm trước âm lịch</button>
                <button class="active" data-ia-on-click="h_1af963bcbc50">Toàn thời gian</button>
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
            <button type="button" class="link-btn" data-ia-on-click="h_ea298da6cff6">Hôm nay</button>
            <div>
                <button type="button" class="ghost-btn" data-ia-on-click="h_045b419b52bd">Bỏ qua</button>
                <button type="button" class="primary-btn" data-ia-on-click="h_11a503b36dc7">Đồng ý</button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/employee-setup/timesheet/index-style-1.css') }}?v=1">
<link rel="stylesheet" href="/assets/admin/employee-setup/timesheet/responsive-layout-v1.css?v=20260717_2">

<script
    src="{{ asset('assets/admin/employee-setup/timesheet/manual-script-1.js') }}?v=1"
<script src="/assets/admin/employee-setup/timesheet/responsive-layout-v1.js?v=20260717_2"></script>
    data-config="{{ json_encode(['e0'=>route('admin.employee-setup.schedule.data')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
