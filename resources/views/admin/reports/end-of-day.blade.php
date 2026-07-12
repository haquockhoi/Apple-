@extends('layouts.admin')

@section('title', 'Báo cáo cuối ngày')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/end-of-day/index-style-1.css') }}?v=1">

<link rel="stylesheet" href="{{ asset('assets/admin/reports/end-of-day/index-style-2.css') }}?v=2">


<div class="report-page">
    <aside class="report-sidebar">
        <div class="fg">
            <label>Kiểu hiển thị <span style="color:#0d6efd">•</span></label>
            <div class="report-pill">Báo cáo</div>
        </div>

        <hr class="sidebar-line">

        <div class="fg">
            <select id="displayMode">
                <option value="vertical" {{ $display === 'vertical' ? 'selected' : '' }}>Hiển thị dọc</option>
                <option value="horizontal" {{ $display === 'horizontal' ? 'selected' : '' }}>Hiển thị ngang</option>
            </select>
        </div>

        <div class="fg">
            <label>Mối quan tâm</label>
            <select id="reportConcern">
                <option value="sales">Bán hàng</option>
                <option value="orders">Đặt hàng</option>
                <option value="products">Hàng hóa</option>
                <option value="customers">Khách hàng</option>
                <option value="employees">Nhân viên</option>
                <option value="finance">Tài chính</option>
            </select>
        </div>

        <div class="fg">
            <label>Thời gian</label>

            <label class="radio-row">
                <input id="timeSingle" type="radio" name="time_type" value="single" checked>
                <div class="field-icon" style="flex:1">
                    <input id="singleDate" type="text" value="{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}" readonly>
                    <span>›</span>
                </div>
            </label>

            <div class="date-row">
                <div class="field-icon"><input id="fromTime" type="text" placeholder="Từ" readonly><span>◷</span></div>
                <div class="field-icon"><input id="toTime" type="text" placeholder="Đến" readonly><span>◷</span></div>
            </div>

            <label class="radio-row">
                <input id="timeCustom" type="radio" name="time_type" value="custom">
                <div class="field-icon" style="flex:1">
                    <input id="customRange" type="text" value="Tùy chỉnh" readonly>
                    <span>▣</span>
                </div>
            </label>
        </div>

        <div class="fg"><label>Khách hàng</label><input id="customerKeyword" type="text" placeholder="Theo mã, tên, số điện thoại"></div>

        <div class="fg">
            <label>Nhân viên</label>
            <select id="employeeFilter"><option value="">Chọn nhân viên</option><option>nguyễn đức hiếu</option><option>T</option></select>
        </div>

        <div class="fg">
            <label>Người tạo</label>
            <select id="creatorFilter"><option value="">Chọn người tạo</option><option>admin</option><option>banana</option></select>
        </div>

        <div class="fg">
            <label>Phương thức thanh toán</label>
            <select id="paymentFilter"><option value="">Chọn phương thức thanh toán</option><option>Tiền mặt</option><option>Thẻ</option><option>Chuyển khoản</option><option>Ví</option></select>
        </div>

        <div class="fg">
            <label>Phương thức bán hàng</label>
            <select id="saleMethodFilter"><option value="">Chọn phương thức bán hàng</option><option>Không giao hàng</option><option>Giao hàng</option></select>
        </div>
    </aside>

    <section class="report-main">
        <div class="report-toolbar">
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-1"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m15 14 5-5-5-5"/><path d="M20 9H10a6 6 0 0 0 0 12h1"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M11 19 4 12l7-7"/><path d="M20 19 13 12l7-7"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></span>
            <input value="1" style="width:36px;height:24px;text-align:center;border:0"><span>/ 1</span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m13 19 7-7-7-7"/><path d="m4 19 7-7-7-7"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
            <span id="reportExportButton"
                  class="report-tool"
                  title="Xuất báo cáo bằng Queue">
                <svg viewBox="0 0 24 24">
                    <path d="M12 13v8"/>
                    <path d="M8 17l4 4 4-4"/>
                    <path d="M20.4 16.4A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3"/>
                </svg>
            </span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M5 12h14"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M16 3h3a2 2 0 0 1 2 2v3"/><path d="M8 21H5a2 2 0 0 1-2-2v-3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/></svg></span>
        </div>

        <div id="paper" class="paper {{ $display === 'horizontal' ? 'horizontal' : 'vertical' }}">
            <div class="paper-body">
                <div class="report-created">Ngày lập: {{ now()->format('d/m/Y H:i') }}</div>
                <div class="report-title">Báo cáo cuối ngày về bán hàng</div>
                <div class="report-sub"></div>
                <table id="reportTable" class="report-table">
                    <thead id="reportHead"></thead>
                    <tbody id="reportBody"></tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div id="reportExportToast"
     class="report-export-toast"
     role="status">
</div>

<div id="dateModal" class="rp-pop rp-date">
    <b>Chọn ngày: <span id="dateModalText"></span></b>
    <div class="rp-cal-head"><button type="button" id="prevMonth">‹</button><b id="monthTitle"></b><button type="button" id="nextMonth">›</button></div>
    <div id="calendarGrid" class="rp-cal-grid"></div>
</div>

<div id="timeModal" class="rp-pop rp-time"></div>

<script
    src="{{ asset('assets/admin/reports/end-of-day/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.reports.end-of-day.data'),'e1'=>route('admin.reports.end-of-day.export.create'),'e2'=>route('admin.reports.end-of-day.export.status', ['token' => '__TOKEN__']),'e3'=>route('admin.reports.end-of-day.export.download', ['token' => '__TOKEN__']),'e4'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection


