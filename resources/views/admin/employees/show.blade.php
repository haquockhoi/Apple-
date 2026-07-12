@extends('layouts.admin')

@section('title', 'Chi tiết nhân viên | Apple Admin')
@section('page-title', 'Chi tiết nhân viên')

@section('content')
@php
    $users = \App\Models\User::orderBy('name')->get();
    $employeePayload = [
        'id' => $employee->id,
        'code' => $employee->code,
        'name' => $employee->name,
        'fullname' => $employee->fullname,
        'phone' => $employee->phone,
        'email' => $employee->email,
        'gender' => $employee->gender,
        'birthday' => optional($employee->birthday)->format('Y-m-d'),
        'address' => $employee->address,
        'province' => $employee->province ?? null,
        'ward' => $employee->ward ?? null,
        'identity_number' => $employee->identity_number ?? null,
        'facebook' => $employee->facebook ?? null,
        'note' => $employee->note ?? null,
        'start_date' => $employee->start_date ?? null,
        'position' => $employee->position,
        'department' => $employee->department,
        'salary' => $employee->salary,
        'status' => (bool) $employee->status,
        'user_id' => $employee->user_id,
        'update_url' => route('admin.employees.update', $employee),
        'delete_url' => route('admin.employees.destroy', $employee),
        'index_url' => route('admin.employees.index'),
        'avatar_url' => !empty($employee->avatar) ? asset('storage/' . $employee->avatar) : null,
    ];
@endphp

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employees/show.blade-style-1-e48b2c77.css') }}?v=1">

<div class="employee-show-page">
    <div class="show-card show-header">
        <div>
            <h1 class="show-title">Nhân viên {{ $employee->code }}</h1>
            <div class="show-subtitle">Thông tin chi tiết nhân viên và tài khoản liên kết.</div>
        </div>

        <div class="show-actions">
            <a href="{{ route('admin.employees.index') }}" class="show-btn">← Quay lại</a>
            <button type="button" class="show-btn show-btn-primary" data-ia-on-click="dyn_employee_show_edit" data-ia-payload='{!! e(json_encode($employeePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}'>✎ Sửa</button>
            <button type="button" class="show-btn show-btn-danger" data-ia-on-click="dyn_employee_show_delete" data-ia-payload='{!! e(json_encode($employeePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}'>🗑 Xóa</button>
        </div>
    </div>

    <div class="show-layout">
        <main>
            <div class="show-card profile-head">
                <div class="profile-avatar">
                    @if (!empty($employee->avatar))
                        <img src="{{ asset('storage/' . $employee->avatar) }}" alt="{{ $employee->name }}">
                    @else
                        {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <div class="profile-name">{{ $employee->name }}</div>
                    <div class="profile-code">{{ $employee->code }}</div>
                    <div class="profile-badges">
                        <span class="status-badge status-active">{{ $employee->position ?: 'Nhân viên' }}</span>
                        @if ($employee->status)
                            <span class="status-badge status-active">Đang làm</span>
                        @else
                            <span class="status-badge status-inactive">Đã nghỉ</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="show-card show-section">
                <div class="section-title">Thông tin cá nhân</div>
                <div class="info-grid">
                    <div class="info-item"><div class="info-label">Mã nhân viên</div><div class="info-value">{{ $employee->code ?: 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Tên nhân viên</div><div class="info-value">{{ $employee->name ?: 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Họ tên đầy đủ</div><div class="info-value">{{ $employee->fullname ?: 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Giới tính</div><div class="info-value">{{ $employee->gender === 'male' ? 'Nam' : ($employee->gender === 'female' ? 'Nữ' : ($employee->gender ?: 'Chưa có')) }}</div></div>
                    <div class="info-item"><div class="info-label">Ngày sinh</div><div class="info-value">{{ $employee->birthday ? \Illuminate\Support\Carbon::parse($employee->birthday)->format('d/m/Y') : 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">CMND/CCCD</div><div class="info-value">{{ $employee->identity_number ?? 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Email</div><div class="info-value">{{ $employee->email ?: 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Điện thoại</div><div class="info-value">{{ $employee->phone ?: 'Chưa có' }}</div></div>
                    <div class="info-item ia_s_804ac9edc8ee"><div class="info-label">Địa chỉ</div><div class="info-value">{{ $employee->address ?: 'Chưa có' }}</div></div>
                </div>
            </div>

            <div class="show-card show-section">
                <div class="section-title">Thông tin công việc</div>
                <div class="info-grid">
                    <div class="info-item"><div class="info-label">Phòng ban</div><div class="info-value">{{ $employee->department ?: 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Chức vụ</div><div class="info-value">{{ $employee->position ?: 'Chưa có' }}</div></div>
                    <div class="info-item"><div class="info-label">Lương</div><div class="info-value">{{ number_format((float) $employee->salary, 0, ',', '.') }}</div></div>
                    <div class="info-item"><div class="info-label">Tài khoản đăng nhập</div><div class="info-value">{{ optional($employee->user)->email ?: 'Chưa liên kết' }}</div></div>
                </div>
            </div>
        </main>

        <aside>
            <div class="show-card side-card">
                <div class="section-title">Trạng thái</div>
                @if ($employee->status)
                    <span class="status-badge status-active">Đang làm việc</span>
                @else
                    <span class="status-badge status-inactive">Đã nghỉ</span>
                @endif
            </div>

            <div class="show-card side-card">
                <div class="section-title">Thông tin hệ thống</div>
                <div class="ia_s_b7878391fe23">
                    <div><strong>Ngày tạo:</strong> {{ optional($employee->created_at)->format('d/m/Y H:i') }}</div>
                    <div><strong>Cập nhật:</strong> {{ optional($employee->updated_at)->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </aside>
    </div>
</div>

<div id="showEmployeeEditModal" class="kiot-modal-backdrop">
    <div class="employee-modal">
        <form id="showEmployeeEditForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <div class="modal-title">Sửa nhân viên</div>
                <button type="button" class="modal-close" data-ia-on-click="h_85f2271798cc">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'edit'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" data-ia-on-click="h_85f2271798cc">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="showEmployeeDeleteModal" class="kiot-modal-backdrop" data-ia-on-click="h_25d462e0b441">
    <div class="employee-delete-dialog" data-ia-on-click="h_2ce8cf9589ca">
        <div class="employee-delete-head">
            <div class="employee-delete-icon">⚠</div>
            <div>
                <div class="employee-delete-title">Xác nhận xóa</div>
                <div class="employee-delete-desc">Dữ liệu sau khi xóa sẽ không thể khôi phục. Bạn có chắc muốn tiếp tục không?</div>
            </div>
        </div>

        <div class="employee-delete-body">
            <div class="employee-delete-box">
                <div class="employee-delete-box-title">DỮ LIỆU CẦN XÓA</div>
                <div class="employee-delete-name">Nhân viên: <span id="showDeleteEmployeeName"></span></div>
            </div>
        </div>

        <div class="employee-delete-footer">
            <button type="button" class="employee-delete-cancel" data-ia-on-click="h_25d462e0b441">Hủy</button>
            <button type="button" class="employee-delete-confirm" id="showConfirmDeleteEmployeeBtn">Xóa</button>
        </div>
    </div>
</div>

<div id="showEmployeeToast" class="toast-message"></div>

<script
    src="{{ asset('assets/admin/employees/show/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.employees.index')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
