@extends('layouts.admin')

@section('title', 'Thiết lập nhân viên')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        <aside class="emp-setup-sidebar">
            <div class="emp-side-group">Thiết lập</div>
            <a href="{{ route('admin.employee-setup.index') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
                Khởi tạo
            </a>
            <a href="{{ route('admin.employee-setup.attendance-config') }}" class="emp-side-item active">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                Chấm công
            </a>
            <a href="{{ route('admin.employee-setup.salary-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M14.5 9a2.5 2.5 0 0 0-2.5-1.5c-1.4 0-2.5.8-2.5 2s1.1 1.8 2.5 2 2.5.8 2.5 2-1.1 2-2.5 2A2.5 2.5 0 0 1 9.5 15M12 6v1.5M12 16.5V18"/></svg></span>
                Tính lương
            </a>
            <a href="{{ route('admin.employee-setup.workdays-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 15h2M14 15h2"/></svg></span>
                Ngày làm &amp; Nghỉ
            </a>
            <div class="emp-side-group">Tiện ích</div>
            <a href="{{ route('admin.employee-setup.zalo-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg></span>
                Zalo mini app
            </a>
            <a href="{{ route('admin.employee-setup.device-config') }}" class="emp-side-item">
                <span class="emp-side-ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 11v4M9 7.5a6 6 0 0 1 6 0M7 5a9 9 0 0 1 10 0M9 18a6 6 0 0 0 6-3M7 16a4 4 0 0 0 .5 2"/></svg></span>
                Máy chấm công
            </a>
        </aside>

        <section class="emp-setup-main">
            <div class="sl-head">
                <a href="{{ route('admin.employee-setup.attendance-config') }}" class="sl-back" title="Quay lại">‹</a>
                <h2 class="sl-title">Danh sách ca làm việc</h2>
                <button type="button" class="sl-add-btn" data-ia-on-click="h_9ce21ce4b6d3">+ Thêm ca làm việc</button>
            </div>

            <table class="sl-table">
                <thead>
                    <tr>
                        <th class="ia_s_2b12d8628e6d">STT</th>
                        <th>Ca làm việc</th>
                        <th>Thời gian</th>
                        <th>Tổng giờ làm việc</th>
                        <th class="ia_s_80ffd2959976">Hoạt động</th>
                        <th class="ia_s_af1d16440246">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $i => $s)
                        <tr data-id="{{ $s->id }}"
                            data-name="{{ $s->name }}"
                            data-start="{{ substr($s->start_time, 0, 5) }}"
                            data-end="{{ substr($s->end_time, 0, 5) }}"
                            data-cstart="{{ $s->checkin_start ? substr($s->checkin_start, 0, 5) : '' }}"
                            data-cend="{{ $s->checkin_end ? substr($s->checkin_end, 0, 5) : '' }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $s->name }}</td>
                            <td>{{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}</td>
                            <td>{{ rtrim(rtrim(number_format($s->total_hours, 2), '0'), '.') }} giờ</td>
                            <td><label class="emp-switch"><input type="checkbox" {{ $s->is_active ? 'checked' : '' }} data-ia-on-change="dyn_sl_toggle" data-ia-id="{{ $s->id }}"><span class="emp-switch-slider"></span></label></td>
                            <td class="sl-actions">
                                <button type="button" class="sl-icon" data-ia-on-click="h_f4a9d173aaed" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="sl-icon sl-del" data-ia-on-click="dyn_sl_delete" data-ia-id="{{ $s->id }}" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="sl-empty">Chưa có ca làm việc nào. Bấm "+ Thêm ca làm việc" để tạo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</div>

{{-- ===== Modal: Thêm / Sửa ca làm việc ===== --}}
<div id="slModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_dddc7c1542be"></div>
    <div class="emp-modal-dialog ia_s_ca15f589d2c1">
        <div class="emp-modal-head">
            <h3 id="slModalTitle">Thêm ca làm việc</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_dddc7c1542be">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên</label><input type="text" id="slName" placeholder="Nhập tên ca"></div>

            <div class="emp-field">
                <label>Giờ làm việc</label>
                <div class="sl-time-row">
                    <input type="time" id="slStart" value="07:00" data-ia-on-change="h_cae5f05ab7af">
                    <span class="sl-to">Đến</span>
                    <input type="time" id="slEnd" value="11:00" data-ia-on-change="h_cae5f05ab7af">
                    <span class="sl-total" id="slTotal">4h</span>
                </div>
            </div>

            <div class="emp-field">
                <label>Giờ cho phép chấm công</label>
                <div class="sl-time-row">
                    <input type="time" id="slCStart" value="04:00">
                    <span class="sl-to">Đến</span>
                    <input type="time" id="slCEnd" value="14:00">
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_dddc7c1542be">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="slSaveBtn" data-ia-on-click="h_b218973bd9c7">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/shifts.blade-style-1-bae52e0f.css') }}?v=1">

<script
    src="{{ asset('assets/admin/employee-setup/shifts/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employee-setup.shift-list.store'),'e2'=>url('admin/employee-setup/ca-lam-viec')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection