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

<style>
    .employee-show-page {
        max-width: 1240px;
        margin: 0 auto;
        color: #172b4d;
        font-size: 14px;
    }

    .show-card {
        background: #fff;
        border: 1px solid #dbe3ef;
        border-radius: 14px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .show-header {
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 16px;
    }

    .show-title {
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
    }

    .show-subtitle {
        color: #64748b;
        margin-top: 6px;
    }

    .show-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .show-btn,
    .kiot-btn {
        height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        cursor: pointer;
        transition: .15s;
    }

    .show-btn:hover,
    .kiot-btn:hover {
        background: #f8fafc;
    }

    .show-btn-primary,
    .kiot-btn-primary {
        background: #0078ff;
        border-color: #0078ff;
        color: #fff;
    }

    .show-btn-primary:hover,
    .kiot-btn-primary:hover {
        background: #0067dc;
        color: #fff;
    }

    .show-btn-danger,
    .kiot-btn-danger {
        background: #fff;
        border-color: #fecaca;
        color: #dc2626;
    }

    .show-btn-danger:hover,
    .kiot-btn-danger:hover {
        background: #fef2f2;
    }

    .show-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 16px;
    }

    .profile-head {
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 16px;
    }

    .profile-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        background: #e8f1ff;
        color: #0078ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        font-weight: 900;
        overflow: hidden;
        flex-shrink: 0;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-name {
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
    }

    .profile-code {
        color: #475569;
        font-weight: 800;
        margin-top: 4px;
    }

    .profile-badges {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .status-badge {
        height: 24px;
        border-radius: 999px;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        font-size: 12px;
        font-weight: 900;
    }

    .status-active {
        color: #15803d;
        background: #dcfce7;
    }

    .status-inactive {
        color: #b91c1c;
        background: #fee2e2;
    }

    .show-section {
        padding: 22px 24px;
        margin-bottom: 16px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 16px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .info-item {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 13px 14px;
        min-height: 70px;
    }

    .info-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .info-value {
        color: #0f172a;
        font-weight: 900;
        word-break: break-word;
    }

    .side-card {
        padding: 22px;
        margin-bottom: 16px;
    }

    .kiot-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, .58);
        padding: 24px;
    }

    .kiot-modal-backdrop.show {
        display: flex;
    }

    .employee-modal {
        width: min(1180px, 96vw);
        max-height: 92vh;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .25);
        overflow: hidden;
    }

    .employee-modal form {
        height: 92vh;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        height: 72px;
        padding: 0 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
    }

    .modal-close {
        border: 0;
        background: transparent;
        font-size: 28px;
        color: #334155;
        cursor: pointer;
        line-height: 1;
    }

    .modal-tabs {
        display: flex;
        gap: 34px;
        padding: 0 24px;
        height: 44px;
        align-items: end;
        border-bottom: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .modal-tab {
        padding-bottom: 11px;
        color: #64748b;
        font-weight: 800;
        font-size: 15px;
    }

    .modal-tab.active {
        color: #0078ff;
        border-bottom: 2px solid #0078ff;
    }

    .modal-body {
        background: #f1f5f9;
        overflow-y: auto;
        padding: 20px 24px;
        flex: 1;
        min-height: 0;
    }

    .modal-footer {
        background: #fff;
        border-top: 1px solid #e2e8f0;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 0 24px;
        flex-shrink: 0;
    }

    .modal-footer .kiot-btn {
        min-width: 84px;
    }

    .toast-message {
        position: fixed;
        right: 18px;
        bottom: 20px;
        z-index: 10000;
        padding: 12px 16px;
        border-radius: 8px;
        color: #fff;
        font-weight: 800;
        display: none;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .18);
    }

    .toast-message.show {
        display: block;
    }

    .toast-success { background: #16a34a; }
    .toast-error { background: #dc2626; }

    .employee-delete-dialog {
        width: min(440px, 94vw);
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .32);
        overflow: hidden;
    }

    .employee-delete-head {
        display: flex;
        gap: 12px;
        padding: 20px 22px 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .employee-delete-icon {
        font-size: 26px;
        line-height: 1;
        color: #eab308;
        flex-shrink: 0;
    }

    .employee-delete-title {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.2;
    }

    .employee-delete-desc {
        margin-top: 6px;
        color: #64748b;
        line-height: 1.5;
    }

    .employee-delete-body {
        padding: 18px 22px;
    }

    .employee-delete-box {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        padding: 18px;
    }

    .employee-delete-box-title {
        color: #64748b;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: .04em;
        margin-bottom: 12px;
    }

    .employee-delete-name {
        font-size: 15px;
        font-weight: 900;
        color: #0f172a;
    }

    .employee-delete-footer {
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 14px 22px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .employee-delete-cancel,
    .employee-delete-confirm {
        height: 32px;
        min-width: 72px;
        border-radius: 999px;
        border: 0;
        font-weight: 900;
        cursor: pointer;
    }

    .employee-delete-cancel { background: #fff; color: #0f172a; }
    .employee-delete-confirm { background: #dc2626; color: #fff; }
    .employee-delete-confirm:disabled { opacity: .65; cursor: not-allowed; }

    @media (max-width: 900px) {
        .show-layout, .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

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
