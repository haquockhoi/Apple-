// Tách thủ công từ resources/views/admin/employees/show.blade.php - script 1
const __apple_cfg_admin_employees_show_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employees/show.blade.php#1', error);
        return {};
    }
})();

    const showCsrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' + __apple_cfg_admin_employees_show_blade_php_1.e0 + '';
    let showCurrentDeleteUrl = null;
    let showAfterDeleteUrl = '' + __apple_cfg_admin_employees_show_blade_php_1.e1 + '';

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
        showAfterDeleteUrl = employee.index_url || '' + __apple_cfg_admin_employees_show_blade_php_1.e1 + '';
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
