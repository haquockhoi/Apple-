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
            <button type="button" class="kiot-btn kiot-btn-primary" data-ia-on-click="h_249788ac5d4d">
                + Nhân viên
            </button>
            <form class="ia_s_0cd28ce9bac5" id="employeeImportForm" action="{{ route('admin.employees.import') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    <input class="ia_s_c8be1ccba60b" id="employeeImportInput" type="file" name="import_file"
           accept=".csv,.txt">
    <button type="button" class="kiot-btn"
            data-ia-on-click="h_3d986df59ca9">
        📥 Import file
    </button>
</form>

<a href="{{ route('admin.employees.export') }}" class="kiot-btn">
    📤 Xuất file
</a>
           
        </div>
    </div>

    @if (session('success'))
        <div class="ia_s_282201146335">
            {{ session('success') }}
        </div>
    @endif

    <div class="employee-layout">
        <aside class="employee-filter">
            <div class="filter-group">
               <div class="filter-title">
    Nhóm nhân viên
    <a class="ia_s_d245f622ff41" href="javascript:void(0)"
      
       data-ia-on-click="h_eaa085ebaa87">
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
                <div class="ia_s_2b3381ac6112">
                    <button class="kiot-btn ia_s_1550827b196e" type="button">Từ</button>
                   <input class="filter-input" id="salaryFromInput" placeholder="Nhập giá trị">
                </div>
                <div class="ia_s_d83d8aa26dc5">
                    <button class="kiot-btn ia_s_1550827b196e" type="button">Tới</button>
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

      <div class="ia_s_77037b4291f5" id="employeeBulkBar">
                <span>Đã chọn <strong id="employeeSelectedCount">0</strong> nhân viên</span>
                <button class="ia_s_597a68f9c598" type="button" data-ia-on-click="h_bf5a6ae6e1ab">🗑 Xóa</button>
            </div>
            <div class="employee-table-wrap">
                <div class="employee-table-scroll">
                    <table class="employee-table">
                        <thead>
                            <tr>
                              <th class="ia_s_dc6e62a444f6"><input type="checkbox" id="employeeCheckAll"></th>
                                <th class="ia_s_2f5e11e6a509">★</th>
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

                                <tr class="employee-row" data-employee-id="{{ $employee->id }}" data-ia-on-click="dyn_employee_toggle" data-ia-id="{{ $employee->id }}">
                                   <td><input type="checkbox" class="employee-row-check" data-ia-on-click="h_2ce8cf9589ca"></td>
                                    <td class="ia_s_aa3ee35a7236">☆</td>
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

                                <tr id="employee-detail-{{ $employee->id }}" class="employee-detail-row ia_s_c8be1ccba60b">
                                    <td colspan="9">
                                        <div class="employee-detail">
                                            <div class="detail-tabs">
                                                <button type="button" class="detail-tab active" data-ia-on-click="dyn_employee_tab_info" data-ia-id="{{ $employee->id }}">Thông tin</button>
                                                <button type="button" class="detail-tab" data-ia-on-click="dyn_employee_tab_schedule" data-ia-id="{{ $employee->id }}">Lịch làm việc</button>
                                                <button type="button" class="detail-tab" data-ia-on-click="dyn_employee_tab_salary" data-ia-id="{{ $employee->id }}">Thiết lập lương</button>
                                                <button type="button" class="detail-tab" data-ia-on-click="dyn_employee_tab_payroll" data-ia-id="{{ $employee->id }}">Phiếu lương</button>
                                                <button type="button" class="detail-tab" data-ia-on-click="dyn_employee_tab_debt" data-ia-id="{{ $employee->id }}">Nợ và tạm ứng</button>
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
                                                        <div class="ia_s_48013b9ff416">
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
                                                <div class="ia_s_5bfd641986d3">
                                                    <button type="button" class="kiot-btn" data-ia-on-click="h_2ce8cf9589ca">‹</button>
                                                    <button type="button" class="kiot-btn" data-ia-on-click="h_2ce8cf9589ca">Tuần này</button>
                                                    <button type="button" class="kiot-btn" data-ia-on-click="h_2ce8cf9589ca">›</button>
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
                                                <select class="filter-select ia_s_6a71e4b878c9"><option>Tất cả trạng thái</option></select>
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
                                                <div class="ia_s_495e07e40ae3">
                                                    <button type="button" class="kiot-btn kiot-btn-primary" data-ia-on-click="h_2ce8cf9589ca">Thanh toán lương</button>
                                                    <button type="button" class="kiot-btn" data-ia-on-click="h_2ce8cf9589ca">Xuất file nợ lương</button>
                                                </div>
                                            </div>

                                            <div class="detail-actions">
                                                <div class="detail-actions-left">
                                                    <button
                                                        type="button"
                                                        class="kiot-btn js-employee-stop-work"
                                                        data-ia-on-click="dyn_employee_stop" data-ia-payload='{!! e(json_encode($employeePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}'
                                                        data-employee='@json($employeePayload)'>
                                                        ⚭ Ngừng làm việc
                                                    </button>
                                                </div>
                                                <div class="detail-actions-right">
                                                    <button
                                                        type="button"
                                                        class="kiot-btn kiot-btn-primary js-employee-update"
                                                        data-ia-on-click="dyn_employee_edit" data-ia-payload='{!! e(json_encode($employeePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}'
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
                                            <div class="ia_s_90a4f38409f0">Chưa có nhân viên nào</div>
                                            <div class="ia_s_a3a5568692be">Thêm nhân viên đầu tiên vào hệ thống.</div>
                                            <button type="button" class="kiot-btn kiot-btn-primary ia_s_88b9d5c61441" data-ia-on-click="h_249788ac5d4d">+ Thêm nhân viên</button>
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
                    <div class="ia_s_690f054c4e44">{{ $employees->links() }}</div>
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
                <button type="button" class="modal-close" data-ia-on-click="h_ca3ba09a074d">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'create'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" data-ia-on-click="h_ca3ba09a074d">Bỏ qua</button>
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
                <button type="button" class="modal-close" data-ia-on-click="h_22c4d1a5359f">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'edit'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" data-ia-on-click="h_22c4d1a5359f">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="employeeStopWorkModal" class="kiot-modal-backdrop" data-ia-on-click="h_55d0d1d87935">
    <div class="employee-stop-dialog" data-ia-on-click="h_2ce8cf9589ca">
        <div class="employee-stop-header">
            <div class="employee-stop-title">Xác nhận nhân viên ngừng làm việc?</div>
            <button type="button" class="employee-stop-close" data-ia-on-click="h_55d0d1d87935">×</button>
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
            <button type="button" class="employee-stop-cancel" data-ia-on-click="h_55d0d1d87935">Bỏ qua</button>
            <button type="button" class="employee-stop-confirm" id="confirmStopWorkEmployeeBtn">Đồng ý</button>
        </div>
    </div>
</div>

<div id="employeeToast" class="toast-message"></div>




{{-- Modal tạo nhóm nhân viên --}}
<div id="employeeGroupModal" class="kiot-modal-backdrop" data-ia-on-click="h_0c0797cfcf92">
    <div class="employee-stop-dialog" data-ia-on-click="h_2ce8cf9589ca">
        <div class="employee-stop-header">
            <div class="employee-stop-title">Tạo nhóm nhân viên</div>
            <button type="button" class="employee-stop-close" data-ia-on-click="h_0c0797cfcf92">×</button>
        </div>
        <div class="employee-stop-body">
            <label class="ia_s_7738d2cac078">
                Tên nhóm nhân viên <span class="ia_s_0d7010b7732e">*</span>
            </label>
            <input type="text" id="employeeGroupNameInput"
                   class="filter-input ia_s_bc3f71b13fc2"
                   placeholder="VD: Bộ phận kinh doanh, Nhân viên kho..."
                  >
            <div class="ia_s_12d27c5628c6" id="employeeGroupError"></div>
        </div>
        <div class="employee-stop-footer">
            <button type="button" class="employee-stop-cancel" data-ia-on-click="h_0c0797cfcf92">Bỏ qua</button>
            <button type="button" class="employee-stop-confirm" id="saveEmployeeGroupBtn" data-ia-on-click="h_3136ff4bac4b">Lưu</button>
        </div>
    </div>
</div>

@endsection


@push('scripts')
    <div id="employeePageConfig" hidden
     data-config="{{ json_encode([
            'csrfToken' => csrf_token(),
            'routes' => [
                'index' => route('admin.employees.index'),
                'quickStore' => route('admin.employee-groups.quick-store'),
                'bulkDestroy' => route('admin.employees.bulk-destroy'),
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"></div>
    <script src="{{ asset('assets/admin/employees/index.js') }}" defer></script>
@endpush

