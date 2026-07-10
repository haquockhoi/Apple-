@extends('layouts.admin')

@section('title', 'Nhân viên | Apple Admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/employees/index.css') }}">
@endpush

@section('page-title', 'Nhân viên')

@section('content')


<div class="employee-page">
    <div class="employee-toolbar">
        <div>
            <h1 class="employee-title">Nhân viên</h1>
            <div class="employee-subtitle">
                Quản lý danh sách nhân viên, chức vụ, phòng ban, tài khoản đăng nhập và trạng thái làm việc.
            </div>
        </div>

        <div class="employee-actions">
            <button type="button" class="kiot-btn kiot-btn-primary" onclick="openEmployeeCreateModal()">
                + Nhân viên
            </button>
            <form id="employeeImportForm" action="{{ route('admin.employees.import') }}"
      method="POST" enctype="multipart/form-data" style="display:inline;">
    @csrf
    <input id="employeeImportInput" type="file" name="import_file"
           accept=".csv,.txt" style="display:none;">
    <button type="button" class="kiot-btn"
            onclick="document.getElementById('employeeImportInput').click()">
        📥 Import file
    </button>
</form>

<a href="{{ route('admin.employees.export') }}" class="kiot-btn">
    📤 Xuất file
</a>
           
        </div>
    </div>

    @if (session('success'))
        <div style="background:#ecfdf5;border:1px solid #bbf7d0;color:#15803d;padding:10px 12px;border-radius:8px;margin-bottom:10px;font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    <div class="employee-layout">
        <aside class="employee-filter">
            <div class="filter-group">
               <div class="filter-title">
    Nhóm nhân viên
    <a href="javascript:void(0)"
       style="float:right;color:#0078ff;text-decoration:none;font-weight:600;"
       onclick="openEmployeeGroupModal()">
        Tạo mới
    </a>
</div>
                <select class="filter-select">
                    <option>Tất cả các nhóm</option>
                </select>
            </div>

            <div class="filter-group">
                <div class="filter-title">Trạng thái</div>
                <div class="filter-chip-row">
                    <button class="filter-chip active" type="button">Tất cả</button>
                    <button class="filter-chip" type="button">Đang làm</button>
                    <button class="filter-chip" type="button">Đã nghỉ</button>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-title">Chức vụ</div>
               <select class="filter-select">
    <option value="">Chọn chức vụ</option>
    <option value="Quản lý">Quản lý</option>
    <option value="Nhân viên bán hàng">Nhân viên bán hàng</option>
    <option value="Nhân viên kho">Nhân viên kho</option>
    <option value="Kế toán">Kế toán</option>
    <option value="CSKH">CSKH</option>
    <option value="Marketing">Marketing</option>
    <option value="Kỹ thuật">Kỹ thuật</option>
</select>
            </div>

            <div class="filter-group">
                <div class="filter-title">Phòng ban</div>
               <select class="filter-select">
    <option value="">Chọn phòng ban</option>
    <option value="Bán hàng">Bán hàng</option>
    <option value="Kho">Kho</option>
    <option value="Kế toán">Kế toán</option>
    <option value="CSKH">CSKH</option>
    <option value="Marketing">Marketing</option>
    <option value="IT">IT</option>
    <option value="Vận hành">Vận hành</option>
</select>
            </div>

            <div class="filter-group">
                <div class="filter-title">Giới tính</div>
                <div class="filter-chip-row">
                    <button class="filter-chip active" type="button">Tất cả</button>
                    <button class="filter-chip" type="button">Nam</button>
                    <button class="filter-chip" type="button">Nữ</button>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-title">Lương</div>
                <div style="display:grid;grid-template-columns:40px 1fr;gap:6px;margin-bottom:8px;">
                    <button class="kiot-btn" type="button" style="height:32px;padding:0;">Từ</button>
                   <input class="filter-input" id="salaryFromInput" placeholder="Nhập giá trị">
                </div>
                <div style="display:grid;grid-template-columns:40px 1fr;gap:6px;">
                    <button class="kiot-btn" type="button" style="height:32px;padding:0;">Tới</button>
                  <input class="filter-input" id="salaryToInput" placeholder="Nhập giá trị">
                </div>
            </div>
        </aside>

        <main class="employee-main">
            <div class="employee-search-row">
                <div class="employee-search">
                    🔍
                    <input type="text" placeholder="Theo mã, tên, số điện thoại, email">
                    ⚙
                </div>
                <div class="employee-total">Tổng: <strong>{{ $employees->total() }}</strong> nhân viên</div>
            </div>

      <div id="employeeBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                <span>Đã chọn <strong id="employeeSelectedCount">0</strong> nhân viên</span>
                <button type="button" onclick="employeeBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
            </div>
            <div class="employee-table-wrap">
                <div class="employee-table-scroll">
                    <table class="employee-table">
                        <thead>
                            <tr>
                              <th style="width:36px;"><input type="checkbox" id="employeeCheckAll"></th>
                                <th style="width:34px;">★</th>
                                <th>Mã nhân viên</th>
                                <th>Tên nhân viên</th>
                                <th>Điện thoại</th>
                                <th>Email</th>
                                <th>Chức vụ</th>
                                <th>Phòng ban</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($employees as $employee)
                                @php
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
                                        'avatar_url' => !empty($employee->avatar) ? asset('storage/' . $employee->avatar) : null,
                                    ];
                                @endphp

                                <tr class="employee-row" data-employee-id="{{ $employee->id }}" onclick="toggleEmployeeDetail({{ $employee->id }})">
                                   <td><input type="checkbox" class="employee-row-check" onclick="event.stopPropagation()"></td>
                                    <td style="color:#94a3b8;">☆</td>
                                    <td><strong>{{ $employee->code }}</strong></td>
                                    <td>
                                        <div class="employee-name-cell">
                                            <span class="avatar-dot">
                                                @if (!empty($employee->avatar))
                                                    <img src="{{ asset('storage/' . $employee->avatar) }}" alt="{{ $employee->name }}">
                                                @else
                                                    {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                                @endif
                                            </span>
                                            <div>
                                                <div class="employee-name-main">{{ $employee->name }}</div>
                                                <div class="employee-name-sub">{{ $employee->fullname ?: 'Chưa có họ tên đầy đủ' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $employee->phone ?: '---' }}</td>
                                    <td>{{ $employee->email ?: '---' }}</td>
                                    <td>{{ $employee->position ?: '---' }}</td>
                                    <td>{{ $employee->department ?: '---' }}</td>
                                    <td>
                                        @if ($employee->status)
                                            <span class="status-badge status-active">Đang làm</span>
                                        @else
                                            <span class="status-badge status-inactive">Đã nghỉ</span>
                                        @endif
                                    </td>

                                </tr>

                                <tr id="employee-detail-{{ $employee->id }}" class="employee-detail-row" style="display:none;">
                                    <td colspan="9">
                                        <div class="employee-detail">
                                            <div class="detail-tabs">
                                                <button type="button" class="detail-tab active" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'info')">Thông tin</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'schedule')">Lịch làm việc</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'salary')">Thiết lập lương</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'payroll')">Phiếu lương</button>
                                                <button type="button" class="detail-tab" onclick="event.stopPropagation(); switchEmployeeTab({{ $employee->id }}, 'debt')">Nợ và tạm ứng</button>
                                            </div>

                                            <div class="employee-detail-pane active" data-employee-pane="{{ $employee->id }}-info">
                                                <div class="detail-head">
                                                    <div class="detail-avatar">
                                                        @if (!empty($employee->avatar))
                                                            <img src="{{ asset('storage/' . $employee->avatar) }}" alt="{{ $employee->name }}">
                                                        @else
                                                            {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div>
                                                            <span class="detail-name">{{ $employee->name }}</span>
                                                            <span class="detail-code">{{ $employee->code }}</span>
                                                        </div>
                                                        <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;">
                                                            <span class="status-badge status-active">{{ $employee->position ?: 'Nhân viên' }}</span>
                                                            @if ($employee->status)
                                                                <span class="status-badge status-active">Đang làm</span>
                                                            @else
                                                                <span class="status-badge status-inactive">Đã nghỉ</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="detail-grid">
                                                    <div><div class="detail-label">Điện thoại</div><div class="detail-value">{{ $employee->phone ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Chi nhánh trả lương</div><div class="detail-value">Chi nhánh trung tâm</div></div>
                                                    <div><div class="detail-label">Chi nhánh làm việc</div><div class="detail-value">Chi nhánh trung tâm</div></div>
                                                    <div><div class="detail-label">Phòng ban</div><div class="detail-value">{{ $employee->department ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Chức danh</div><div class="detail-value">{{ $employee->position ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Tài khoản KiotViet</div><div class="detail-value">{{ optional($employee->user)->email ?: 'Chưa liên kết' }}</div></div>
                                                    <div><div class="detail-label">Số CMND/CCCD</div><div class="detail-value">{{ $employee->identity_number ?? 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Ngày sinh</div><div class="detail-value">{{ $employee->birthday ? \Illuminate\Support\Carbon::parse($employee->birthday)->format('d/m/Y') : 'Chưa có' }}</div></div>
                                                    <div>
                                                        <div class="detail-label">Giới tính</div>
                                                        <div class="detail-value">
                                                            @if (in_array($employee->gender, ['male', 'Nam'])) Nam
                                                            @elseif (in_array($employee->gender, ['female', 'Nữ'])) Nữ
                                                            @else Chưa có @endif
                                                        </div>
                                                    </div>
                                                    <div><div class="detail-label">Địa chỉ</div><div class="detail-value">{{ $employee->address ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Email</div><div class="detail-value">{{ $employee->email ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Facebook</div><div class="detail-value">{{ $employee->facebook ?? 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Ngày bắt đầu làm việc</div><div class="detail-value">{{ $employee->start_date ? \Illuminate\Support\Carbon::parse($employee->start_date)->format('d/m/Y') : 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Mã chấm công</div><div class="detail-value">{{ $employee->code ?: 'Chưa có' }}</div></div>
                                                    <div><div class="detail-label">Thiết bị di động</div><div class="detail-value">Chưa có</div></div>
                                                    <div class="form-full"><div class="detail-label">✎ Ghi chú:</div><div class="detail-value">{{ $employee->note ?? 'Chưa có ghi chú' }}</div></div>
                                                </div>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-schedule">
                                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">‹</button>
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">Tuần này</button>
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">›</button>
                                                </div>
                                                <table class="kiot-detail-table">
                                                    <thead><tr><th>Ca</th><th>Thứ hai</th><th>Thứ ba</th><th>Thứ tư</th><th>Thứ năm</th><th>Thứ sáu</th><th>Thứ bảy</th><th>Chủ nhật</th></tr></thead>
                                                    <tbody><tr><td colspan="8" class="kiot-empty-line">Nhân viên chưa có lịch làm việc</td></tr></tbody>
                                                </table>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-salary">
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Loại lương: Theo ca làm việc</div><div class="kiot-info-card-sub">Mức lương: {{ number_format((float) $employee->salary, 0, ',', '.') }}/ca</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Lương làm thêm giờ:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Mẫu áp dụng:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Thưởng:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Hoa hồng:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Phụ cấp:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                                <div class="kiot-info-card"><div class="kiot-info-card-title">Giảm trừ:</div><div class="kiot-info-card-sub">Không áp dụng</div></div>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-payroll">
                                                <select class="filter-select" style="width:150px;margin-bottom:10px;"><option>Tất cả trạng thái</option></select>
                                                <table class="kiot-detail-table">
                                                    <thead><tr><th>Mã phiếu</th><th>Kỳ làm việc</th><th>Tổng lương</th><th>Đã trả</th><th>Còn cần trả</th><th>Trạng thái</th></tr></thead>
                                                    <tbody><tr><td colspan="6" class="kiot-empty-line">Không tìm thấy kết quả phù hợp</td></tr></tbody>
                                                </table>
                                            </div>

                                            <div class="employee-detail-pane" data-employee-pane="{{ $employee->id }}-debt">
                                                <table class="kiot-detail-table">
                                                    <thead><tr><th>Mã phiếu</th><th>Thời gian</th><th>Loại phiếu</th><th>Giá trị</th><th>Nợ và tạm ứng</th></tr></thead>
                                                    <tbody><tr><td colspan="5" class="kiot-empty-line">Không tìm thấy kết quả phù hợp</td></tr></tbody>
                                                </table>
                                                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                                                    <button type="button" class="kiot-btn kiot-btn-primary" onclick="event.stopPropagation()">Thanh toán lương</button>
                                                    <button type="button" class="kiot-btn" onclick="event.stopPropagation()">Xuất file nợ lương</button>
                                                </div>
                                            </div>

                                            <div class="detail-actions">
                                                <div class="detail-actions-left">
                                                    <button
                                                        type="button"
                                                        class="kiot-btn js-employee-stop-work"
                                                        onclick='event.preventDefault(); event.stopPropagation(); openEmployeeStopWorkModal(@json($employeePayload), event);'
                                                        data-employee='@json($employeePayload)'>
                                                        ⚭ Ngừng làm việc
                                                    </button>
                                                </div>
                                                <div class="detail-actions-right">
                                                    <button
                                                        type="button"
                                                        class="kiot-btn kiot-btn-primary js-employee-update"
                                                        onclick='event.preventDefault(); event.stopPropagation(); openEmployeeEditModal(@json($employeePayload), event);'
                                                        data-employee='@json($employeePayload)'>
                                                        ✎ Cập nhật
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-box">
                                            <div class="empty-icon">🧑‍💼</div>
                                            <div style="font-weight:800;color:#0f172a;">Chưa có nhân viên nào</div>
                                            <div style="margin-top:4px;">Thêm nhân viên đầu tiên vào hệ thống.</div>
                                            <button type="button" class="kiot-btn kiot-btn-primary" style="margin-top:14px;" onclick="openEmployeeCreateModal()">+ Thêm nhân viên</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination-row">
                <span>Hiển thị</span>
                <button type="button" class="kiot-btn">15 dòng</button>
                @if ($employees->hasPages())
                    <div style="margin-left:auto;">{{ $employees->links() }}</div>
                @endif
            </div>
        </main>
    </div>
</div>

<div id="employeeCreateModal" class="kiot-modal-backdrop">
    <div class="employee-modal">
        <form id="employeeCreateForm" action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <div class="modal-title">Thêm mới nhân viên</div>
                <button type="button" class="modal-close" onclick="closeEmployeeCreateModal()">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'create'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" onclick="closeEmployeeCreateModal()">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="employeeEditModal" class="kiot-modal-backdrop">
    <div class="employee-modal">
      <form id="employeeEditForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <div>
                    <div class="modal-title">Cập nhật nhân viên</div>
                    <div class="modal-subtitle" id="employeeEditSubtitle"></div>
                </div>
                <button type="button" class="modal-close" onclick="closeEmployeeEditModal()">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'edit'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" onclick="closeEmployeeEditModal()">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="employeeStopWorkModal" class="kiot-modal-backdrop" onclick="closeEmployeeStopWorkModal()">
    <div class="employee-stop-dialog" onclick="event.stopPropagation()">
        <div class="employee-stop-header">
            <div class="employee-stop-title">Xác nhận nhân viên ngừng làm việc?</div>
            <button type="button" class="employee-stop-close" onclick="closeEmployeeStopWorkModal()">×</button>
        </div>
        <div class="employee-stop-body">
            <p>
                Hệ thống sẽ ghi nhận nhân viên <strong id="stopEmployeeName"></strong> đã hiệu ngừng làm việc.
                Lịch làm việc, dữ liệu ca đã chấm công, phiếu lương nếu có của nhân viên này sẽ vẫn được giữ lại.
                Đồng thời, lịch làm việc và dữ liệu ca chưa chấm công sẽ bị hủy.
            </p>
            <p>Bạn có chắc chắn ngừng làm việc nhân viên này?</p>
        </div>
        <div class="employee-stop-footer">
            <button type="button" class="employee-stop-cancel" onclick="closeEmployeeStopWorkModal()">Bỏ qua</button>
            <button type="button" class="employee-stop-confirm" id="confirmStopWorkEmployeeBtn">Đồng ý</button>
        </div>
    </div>
</div>

<div id="employeeToast" class="toast-message"></div>




{{-- Modal tạo nhóm nhân viên --}}
<div id="employeeGroupModal" class="kiot-modal-backdrop" onclick="closeEmployeeGroupModal()">
    <div class="employee-stop-dialog" onclick="event.stopPropagation()">
        <div class="employee-stop-header">
            <div class="employee-stop-title">Tạo nhóm nhân viên</div>
            <button type="button" class="employee-stop-close" onclick="closeEmployeeGroupModal()">×</button>
        </div>
        <div class="employee-stop-body">
            <label style="display:block;margin-bottom:6px;font-weight:700;color:#334155;font-size:13px;">
                Tên nhóm nhân viên <span style="color:red;">*</span>
            </label>
            <input type="text" id="employeeGroupNameInput"
                   class="filter-input"
                   placeholder="VD: Bộ phận kinh doanh, Nhân viên kho..."
                   style="width:100%;margin-bottom:8px;">
            <div id="employeeGroupError" style="color:#dc2626;font-size:12px;display:none;"></div>
        </div>
        <div class="employee-stop-footer">
            <button type="button" class="employee-stop-cancel" onclick="closeEmployeeGroupModal()">Bỏ qua</button>
            <button type="button" class="employee-stop-confirm" id="saveEmployeeGroupBtn" onclick="saveEmployeeGroup()">Lưu</button>
        </div>
    </div>
</div>

@endsection


@push('scripts')
    <script id="employeePageConfig" type="application/json">
        {!! json_encode([
            'csrfToken' => csrf_token(),
            'routes' => [
                'index' => route('admin.employees.index'),
                'quickStore' => route('admin.employee-groups.quick-store'),
                'bulkDestroy' => route('admin.employees.bulk-destroy'),
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
    <script src="{{ asset('assets/admin/employees/index.js') }}" defer></script>
@endpush

