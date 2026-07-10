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
            <button type="button" class="show-btn show-btn-primary" onclick='openShowEmployeeEditModal(@json($employeePayload))'>✎ Sửa</button>
            <button type="button" class="show-btn show-btn-danger" onclick='openShowEmployeeDeleteModal(@json($employeePayload))'>🗑 Xóa</button>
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
                    <div class="info-item" style="grid-column:1 / -1;"><div class="info-label">Địa chỉ</div><div class="info-value">{{ $employee->address ?: 'Chưa có' }}</div></div>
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
                <div style="line-height:1.9;color:#334155;">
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
                <button type="button" class="modal-close" onclick="closeShowEmployeeEditModal()">×</button>
            </div>

            <div class="modal-tabs">
                <div class="modal-tab active">Thông tin</div>
                <div class="modal-tab">Thiết lập lương</div>
            </div>

            <div class="modal-body">
                @include('admin.employees._form-fields', ['mode' => 'edit'])
            </div>

            <div class="modal-footer">
                <button type="button" class="kiot-btn" onclick="closeShowEmployeeEditModal()">Bỏ qua</button>
                <button type="submit" class="kiot-btn kiot-btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="showEmployeeDeleteModal" class="kiot-modal-backdrop" onclick="closeShowEmployeeDeleteModal()">
    <div class="employee-delete-dialog" onclick="event.stopPropagation()">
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
            <button type="button" class="employee-delete-cancel" onclick="closeShowEmployeeDeleteModal()">Hủy</button>
            <button type="button" class="employee-delete-confirm" id="showConfirmDeleteEmployeeBtn">Xóa</button>
        </div>
    </div>
</div>

<div id="showEmployeeToast" class="toast-message"></div>

<script>
    const showCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    let showCurrentDeleteUrl = null;
    let showAfterDeleteUrl = '{{ route('admin.employees.index') }}';

    function showEmployeeToast(message, type = 'success') {
        const toast = document.getElementById('showEmployeeToast');
        toast.textContent = message;
        toast.className = `toast-message show ${type === 'success' ? 'toast-success' : 'toast-error'}`;
        setTimeout(() => toast.className = 'toast-message', 2200);
    }

    function setShowField(form, name, value) {
        const field = form.querySelector(`[name="${name}"]`);
        if (field) field.value = value ?? '';
    }

    function fillShowEmployeeForm(form, employee) {
        setShowField(form, 'code', employee.code || '');
        setShowField(form, 'user_id', employee.user_id || '');
        setShowField(form, 'name', employee.name || '');
        setShowField(form, 'fullname', employee.fullname || '');
        setShowField(form, 'phone', employee.phone || '');
        setShowField(form, 'email', employee.email || '');
        setShowField(form, 'birthday', employee.birthday || '');
        setShowField(form, 'address', employee.address || '');
        setShowField(form, 'position', employee.position || '');
        setShowField(form, 'department', employee.department || '');
        setShowField(form, 'province', employee.province || '');
        setShowField(form, 'ward', employee.ward || '');
        setShowField(form, 'identity_number', employee.identity_number || '');
        setShowField(form, 'facebook', employee.facebook || '');
        setShowField(form, 'note', employee.note || '');
        setShowField(form, 'start_date', employee.start_date || '');
        setShowField(form, 'salary', employee.salary || 0);

        form.querySelectorAll('[name="gender"]').forEach(input => {
            input.checked = input.value === (employee.gender || '');
        });

        const status = form.querySelector('[name="status"]');
        if (status) status.checked = !!employee.status;

        if (typeof resetEmployeeAvatarPreview === 'function') {
            resetEmployeeAvatarPreview(form);
        }

        const avatarPreview = form.querySelector('.employee-avatar-preview');
        const avatarPlaceholder = form.querySelector('.employee-avatar-placeholder');

        if (avatarPreview && avatarPlaceholder && employee.avatar_url) {
            avatarPreview.src = employee.avatar_url;
            avatarPreview.style.display = 'block';
            avatarPlaceholder.style.display = 'none';
        }
    }

    function openShowEmployeeEditModal(employee) {
        const modal = document.getElementById('showEmployeeEditModal');
        const form = document.getElementById('showEmployeeEditForm');

        if (!modal || !form) return;

        form.action = employee.update_url;
        modal.classList.add('show');

        setTimeout(() => {
            fillShowEmployeeForm(form, employee);
            const body = modal.querySelector('.modal-body');
            if (body) body.scrollTop = 0;
            form.querySelector('[name="name"]')?.focus();
        }, 40);
    }

    function closeShowEmployeeEditModal() {
        document.getElementById('showEmployeeEditModal')?.classList.remove('show');
    }

    document.getElementById('showEmployeeEditForm')?.addEventListener('submit', async function (event) {
        event.preventDefault();

        const submitButton = this.querySelector('[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.disabled = true;
        submitButton.textContent = 'Đang lưu...';

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': showCsrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(this),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                showEmployeeToast(data.message || 'Không thể cập nhật nhân viên.', 'error');
                return;
            }

            showEmployeeToast(data.message || 'Cập nhật nhân viên thành công.');
            closeShowEmployeeEditModal();
            setTimeout(() => window.location.reload(), 600);
        } catch (error) {
            showEmployeeToast('Có lỗi kết nối khi cập nhật nhân viên.', 'error');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    });

    function openShowEmployeeDeleteModal(employee) {
        showCurrentDeleteUrl = employee.delete_url || null;
        showAfterDeleteUrl = employee.index_url || '{{ route('admin.employees.index') }}';
        document.getElementById('showDeleteEmployeeName').textContent = employee.name || '';
        document.getElementById('showConfirmDeleteEmployeeBtn').disabled = false;
        document.getElementById('showConfirmDeleteEmployeeBtn').textContent = 'Xóa';
        document.getElementById('showEmployeeDeleteModal')?.classList.add('show');
    }

    function closeShowEmployeeDeleteModal() {
        showCurrentDeleteUrl = null;
        document.getElementById('showEmployeeDeleteModal')?.classList.remove('show');
    }

    document.getElementById('showConfirmDeleteEmployeeBtn')?.addEventListener('click', async function (event) {
        event.preventDefault();
        event.stopPropagation();

        if (!showCurrentDeleteUrl) {
            showEmployeeToast('Không tìm thấy đường dẫn xóa nhân viên.', 'error');
            return;
        }

        const button = this;
        const originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Đang xóa...';

        try {
            const formData = new FormData();
            formData.append('_method', 'DELETE');
            formData.append('_token', showCsrfToken);

            const response = await fetch(showCurrentDeleteUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': showCsrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || data.success === false) {
                showEmployeeToast(data.message || 'Không thể xóa nhân viên.', 'error');
                return;
            }

            showEmployeeToast(data.message || 'Xóa nhân viên thành công.');
            closeShowEmployeeDeleteModal();
            setTimeout(() => window.location.href = showAfterDeleteUrl, 500);
        } catch (error) {
            showEmployeeToast('Có lỗi kết nối khi xóa nhân viên.', 'error');
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeShowEmployeeEditModal();
            closeShowEmployeeDeleteModal();
        }
    });
</script>
@endsection
