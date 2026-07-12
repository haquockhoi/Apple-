// JS tách từ resources/views/admin/employees/index.blade.php
// Trang: Nhân viên

const employeePageConfigElement = document.getElementById('employeePageConfig');

const employeePageConfig = employeePageConfigElement
    ? JSON.parse(employeePageConfigElement.dataset.config || '{}')
    : {
        routes: {},
        csrfToken: ''
    };

const csrfToken = employeePageConfig.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    let currentStopEmployee = null;

    function showEmployeeToast(message, type = 'success') {
        const toast = document.getElementById('employeeToast');
        toast.textContent = message;
        toast.className = `toast-message show ${type === 'success' ? 'toast-success' : 'toast-error'}`;
        setTimeout(() => {
            toast.className = 'toast-message';
        }, 2200);
    }

    function resetModalScroll(modalId) {
        setTimeout(() => {
            const body = document.querySelector(`#${modalId} .modal-body`);
            if (body) body.scrollTop = 0;
        }, 40);
    }

    function toggleEmployeeDetail(id) {
        document.querySelectorAll('.employee-row').forEach(row => row.classList.remove('active'));
        document.querySelectorAll('.employee-detail-row').forEach(row => {
            if (row.id !== `employee-detail-${id}`) {
                row.style.display = 'none';
            }
        });

        const detail = document.getElementById(`employee-detail-${id}`);
        const row = document.querySelector(`[data-employee-id="${id}"]`);

        if (!detail) return;

        const isOpen = detail.style.display === 'table-row';
        detail.style.display = isOpen ? 'none' : 'table-row';

        if (!isOpen && row) {
            row.classList.add('active');
        }
    }

    function openEmployeeCreateModal() {
        const modal = document.getElementById('employeeCreateModal');
        const form = document.getElementById('employeeCreateForm');
        form.reset();
        if (typeof resetEmployeeAvatarPreview === 'function') {
            resetEmployeeAvatarPreview(form);
        }
        const status = form.querySelector('[name="status"]');
        if (status) status.checked = true;
        modal.classList.add('show');
        resetModalScroll('employeeCreateModal');
        setTimeout(() => form.querySelector('[name="name"]')?.focus(), 80);
    }

    function closeEmployeeCreateModal() {
        document.getElementById('employeeCreateModal').classList.remove('show');
    }

    function openEmployeeEditModal(employee, evt = null) {
        evt?.stopPropagation?.();

        const modal = document.getElementById('employeeEditModal');
        const form = document.getElementById('employeeEditForm');

        if (!modal || !form || !employee) {
            showEmployeeToast('Không tìm thấy dữ liệu nhân viên để sửa.', 'error');
            return;
        }

        form.action = employee.update_url || '';

        const subtitle = document.getElementById('employeeEditSubtitle');
        if (subtitle) {
            subtitle.textContent = employee.name || '';
        }

        modal.classList.add('show');

        setTimeout(() => {
            fillForm(form, employee);
            resetModalScroll('employeeEditModal');
            form.querySelector('[name="name"]')?.focus();
        }, 40);
    }

    function closeEmployeeEditModal() {
        document.getElementById('employeeEditModal')?.classList.remove('show');
    }

    function fillForm(form, employee) {
        setField(form, 'code', employee.code || '');
        setField(form, 'user_id', employee.user_id || '');
        setField(form, 'name', employee.name || '');
        setField(form, 'fullname', employee.fullname || '');
        setField(form, 'phone', employee.phone || '');
        setField(form, 'email', employee.email || '');
        setField(form, 'birthday', employee.birthday || '');
        setField(form, 'address', employee.address || '');
        setField(form, 'position', employee.position || '');
        setField(form, 'department', employee.department || '');
        setField(form, 'province', employee.province || '');
        setField(form, 'ward', employee.ward || '');
        setField(form, 'identity_number', employee.identity_number || '');
        setField(form, 'facebook', employee.facebook || '');
        setField(form, 'note', employee.note || '');
        setField(form, 'start_date', employee.start_date || '');
        setField(form, 'salary', employee.salary || 0);

        const gender = employee.gender || '';
        form.querySelectorAll('[name="gender"]').forEach(input => {
            input.checked = input.value === gender;
        });

        const status = form.querySelector('[name="status"]');
        if (status) {
            status.checked = !!employee.status;
        }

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

    function setField(form, name, value) {
        const field = form.querySelector(`[name="${name}"]`);
        if (field) field.value = value;
    }

    async function submitEmployeeForm(form, closeCallback) {
        const submitButton = form.querySelector('[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.disabled = true;
        submitButton.textContent = 'Đang lưu...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(form),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                const message = data.message || 'Không thể lưu nhân viên. Kiểm tra lại dữ liệu.';
                showEmployeeToast(message, 'error');
                return;
            }

            showEmployeeToast(data.message || 'Lưu nhân viên thành công.');
            closeCallback();
            // Ajax đã lưu thành công, không reload trang để giữ trải nghiệm modal mượt hơn.
        } catch (error) {
            showEmployeeToast('Có lỗi kết nối khi lưu nhân viên.', 'error');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    }

    document.getElementById('employeeCreateForm')?.addEventListener('submit', function (event) {
        event.preventDefault();
        submitEmployeeForm(this, closeEmployeeCreateModal);
    });

    document.getElementById('employeeEditForm')?.addEventListener('submit', function (event) {
        event.preventDefault();
        submitEmployeeForm(this, closeEmployeeEditModal);
    });

    function switchEmployeeTab(employeeId, tabName) {
        const detailRow = document.getElementById(`employee-detail-${employeeId}`);
        if (!detailRow) return;

        detailRow.querySelectorAll('.detail-tab').forEach(tab => tab.classList.remove('active'));
        const tabs = Array.from(detailRow.querySelectorAll('.detail-tab'));
        const tabIndexMap = { info: 0, schedule: 1, salary: 2, payroll: 3, debt: 4 };
        const currentTab = tabs[tabIndexMap[tabName] ?? 0];
        if (currentTab) currentTab.classList.add('active');

        detailRow.querySelectorAll('.employee-detail-pane').forEach(pane => pane.classList.remove('active'));
        const pane = detailRow.querySelector(`[data-employee-pane="${employeeId}-${tabName}"]`);
        if (pane) pane.classList.add('active');
    }

    function openEmployeeStopWorkModal(employee, evt = null) {
        evt?.stopPropagation?.();

        currentStopEmployee = employee || null;

        const nameBox = document.getElementById('stopEmployeeName');
        const modal = document.getElementById('employeeStopWorkModal');
        const confirmButton = document.getElementById('confirmStopWorkEmployeeBtn');

        if (nameBox) {
            nameBox.textContent = employee?.name || '';
        }

        if (confirmButton) {
            confirmButton.disabled = false;
            confirmButton.textContent = 'Đồng ý';
        }

        if (modal) {
            modal.classList.add('show');
        }
    }

    function closeEmployeeStopWorkModal() {
        currentStopEmployee = null;
        document.getElementById('employeeStopWorkModal')?.classList.remove('show');
    }

    document.getElementById('confirmStopWorkEmployeeBtn')?.addEventListener('click', async function (event) {
        event.preventDefault();
        event.stopPropagation();

        if (!currentStopEmployee?.update_url) {
            showEmployeeToast('Không tìm thấy đường dẫn cập nhật nhân viên.', 'error');
            return;
        }

        const button = this;
        const originalText = button.textContent;

        button.disabled = true;
        button.textContent = 'Đang xử lý...';

        try {
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('_token', csrfToken);
            formData.append('code', currentStopEmployee.code || '');
            formData.append('user_id', currentStopEmployee.user_id || '');
            formData.append('name', currentStopEmployee.name || '');
            formData.append('fullname', currentStopEmployee.fullname || '');
            formData.append('phone', currentStopEmployee.phone || '');
            formData.append('email', currentStopEmployee.email || '');
            formData.append('gender', currentStopEmployee.gender || '');
            formData.append('birthday', currentStopEmployee.birthday || '');
            formData.append('address', currentStopEmployee.address || '');
            formData.append('province', currentStopEmployee.province || '');
            formData.append('ward', currentStopEmployee.ward || '');
            formData.append('identity_number', currentStopEmployee.identity_number || '');
            formData.append('facebook', currentStopEmployee.facebook || '');
            formData.append('note', currentStopEmployee.note || '');
            formData.append('start_date', currentStopEmployee.start_date || '');
            formData.append('position', currentStopEmployee.position || '');
            formData.append('department', currentStopEmployee.department || '');
            formData.append('salary', currentStopEmployee.salary || 0);
            // Không gửi status để controller hiểu là đã nghỉ/ngừng làm việc.

            const response = await fetch(currentStopEmployee.update_url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || data.success === false) {
                showEmployeeToast(data.message || 'Không thể cập nhật trạng thái nhân viên.', 'error');
                return;
            }

            showEmployeeToast('Đã chuyển nhân viên sang trạng thái ngừng làm việc.');
            closeEmployeeStopWorkModal();
            // Ajax đã cập nhật trạng thái, không reload trang.
        } catch (error) {
            showEmployeeToast('Có lỗi kết nối khi cập nhật trạng thái nhân viên.', 'error');
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });


    function parseEmployeePayload(button) {
        try {
            return JSON.parse(button.dataset.employee || '{}');
        } catch (error) {
            showEmployeeToast('Dữ liệu nhân viên không hợp lệ.', 'error');
            return null;
        }
    }

    document.addEventListener('click', function (event) {
        if (event.defaultPrevented) return;
        const updateButton = event.target.closest('.js-employee-update');
        if (updateButton) {
            event.preventDefault();
            event.stopPropagation();
            const employee = parseEmployeePayload(updateButton);
            if (employee) openEmployeeEditModal(employee, event);
            return;
        }

        const stopButton = event.target.closest('.js-employee-stop-work');
        if (stopButton) {
            event.preventDefault();
            event.stopPropagation();
            const employee = parseEmployeePayload(stopButton);
            if (employee) openEmployeeStopWorkModal(employee, event);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeEmployeeCreateModal();
            closeEmployeeEditModal();
            closeEmployeeStopWorkModal();
        }
    });

    // ===== AJAX Search + Filter Nhân viên =====
(function () {
    const searchInput = document.querySelector('.employee-search input');
    const importInput = document.getElementById('employeeImportInput');

    // Auto submit import
    importInput?.addEventListener('change', function () {
        if (this.files.length > 0) {
            document.getElementById('employeeImportForm').submit();
        }
    });

    const filterState = {
    search: '',
    status: '',
    position: '',
    department: '',
    gender: '',
    salary_from: '',  
    salary_to: '',    
    page: 1,
};

    let searchTimer = null;

    // Search input
    searchInput?.addEventListener('input', function () {
        clearTimeout(searchTimer);
        filterState.search = this.value;
        filterState.page = 1;
        searchTimer = setTimeout(() => loadEmployees(), 400);
    });
    const salaryFromInput = document.getElementById('salaryFromInput');
const salaryToInput = document.getElementById('salaryToInput');

salaryFromInput?.addEventListener('input', function () {
    filterState.salary_from = this.value;
    filterState.page = 1;
    loadEmployees();
});

salaryToInput?.addEventListener('input', function () {
    filterState.salary_to = this.value;
    filterState.page = 1;
    loadEmployees();
});

    // Filter chips (Trạng thái, Giới tính)
    document.querySelectorAll('.filter-chip').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = this.closest('.filter-group');
            group.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const label = group.querySelector('.filter-title')?.textContent?.trim() || '';
            const value = this.textContent.trim();

            if (label.includes('Trạng thái')) {
                filterState.status = value === 'Tất cả' ? '' : (value === 'Đang làm' ? '1' : '0');
            } else if (label.includes('Giới tính')) {

    if (value === 'Nam') {
        filterState.gender = 'male';
    } else if (value === 'Nữ') {
        filterState.gender = 'female';
    } else {
        filterState.gender = '';
    }

}

            filterState.page = 1;
            loadEmployees();
        });
    });

    // Select chức vụ
    document.querySelectorAll('.filter-select').forEach(function (sel) {
        sel.addEventListener('change', function () {
            const label = this.closest('.filter-group')?.querySelector('.filter-title')?.textContent?.trim() || '';
            if (label.includes('Chức vụ')) {
                filterState.position = this.value;
            } else if (label.includes('Phòng ban')) {
                filterState.department = this.value;
            }
            filterState.page = 1;
            loadEmployees();
        });
    });

    async function loadEmployees() {
        const params = new URLSearchParams();
        if (filterState.search)     params.set('search', filterState.search);
        if (filterState.status)     params.set('status', filterState.status);
        if (filterState.position)   params.set('position', filterState.position);
        if (filterState.department) params.set('department', filterState.department);
        if (filterState.gender)     params.set('gender', filterState.gender);
        if (filterState.page > 1)   params.set('page', filterState.page);
        if (filterState.salary_from)
    params.set('salary_from', filterState.salary_from);

if (filterState.salary_to)
    params.set('salary_to', filterState.salary_to);
        

        const tbody = document.querySelector('.employee-table tbody');
        if (tbody) tbody.style.opacity = '0.5';

        try {

    console.log('Gender = ', filterState.gender);

    const res = await fetch(employeePageConfig.routes.index + '?' + params.toString(), {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        }
    });

            const data = await res.json();
            if (!data.success) return;

            // Cập nhật total
            const totalEl = document.querySelector('.employee-total strong');
            if (totalEl) totalEl.textContent = data.total;

            if (!tbody) return;

            if (!data.employees.length) {
                tbody.innerHTML = `<tr><td colspan="9">
                    <div class="empty-box">
                        <div class="empty-icon">🧑‍💼</div>
                        <div style="font-weight:800;color:#0f172a;">Không tìm thấy nhân viên</div>
                        <div style="margin-top:4px;">Thử thay đổi bộ lọc hoặc từ khóa.</div>
                    </div>
                </td></tr>`;
                return;
            }

            tbody.innerHTML = data.employees.map(e => `
                <tr class="employee-row" data-employee-id="${e.id}" onclick="toggleEmployeeDetail(${e.id})">
                   <td><input type="checkbox" class="employee-row-check" onclick="event.stopPropagation()"></td>
                    <td style="color:#94a3b8;">☆</td>
                    <td><strong>${e.code || '---'}</strong></td>
                    <td>
                        <div class="employee-name-cell">
                            <span class="avatar-dot">
                                ${e.avatar_url
                                    ? `<img src="${e.avatar_url}" alt="${e.name}">`
                                    : (e.name || 'N').charAt(0).toUpperCase()
                                }
                            </span>
                            <div>
                                <div class="employee-name-main">${e.name || ''}</div>
                                <div class="employee-name-sub">${e.fullname || 'Chưa có họ tên đầy đủ'}</div>
                            </div>
                        </div>
                    </td>
                    <td>${e.phone || '---'}</td>
                    <td>${e.email || '---'}</td>
                    <td>${e.position || '---'}</td>
                    <td>${e.department || '---'}</td>
                    <td>
                        ${e.status
                            ? '<span class="status-badge status-active">Đang làm</span>'
                            : '<span class="status-badge status-inactive">Đã nghỉ</span>'
                        }
                    </td>
                </tr>
            `).join('');

        } catch (err) {
            console.error('Lỗi load nhân viên:', err);
        } finally {
            if (tbody) tbody.style.opacity = '1';
        }
    }
})();

// ===== Tạo nhóm nhân viên =====
function openEmployeeGroupModal() {
    const modal = document.getElementById('employeeGroupModal');
    const input = document.getElementById('employeeGroupNameInput');
    const error = document.getElementById('employeeGroupError');
    if (input) input.value = '';
    if (error) error.style.display = 'none';
    modal?.classList.add('show');
    setTimeout(() => input?.focus(), 50);
}

function closeEmployeeGroupModal() {
    document.getElementById('employeeGroupModal')?.classList.remove('show');
}

async function saveEmployeeGroup() {
    const input  = document.getElementById('employeeGroupNameInput');
    const error  = document.getElementById('employeeGroupError');
    const btn    = document.getElementById('saveEmployeeGroupBtn');
    const name   = input?.value.trim();

    if (!name) {
        input?.focus();
        return;
    }

    btn.disabled    = true;
    btn.textContent = 'Đang lưu...';
    error.style.display = 'none';

    try {
        const res = await fetch(employeePageConfig.routes.quickStore, {
            method: 'POST',
            headers: {
                'Content-Type'    : 'application/json',
                'Accept'          : 'application/json',
                'X-CSRF-TOKEN'    : csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ name }),
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            error.textContent   = data.errors?.name?.[0] || data.message || 'Không tạo được nhóm.';
            error.style.display = 'block';
            return;
        }

        // Append vào select nhóm nhân viên
        const select = document.querySelector('.employee-filter select.filter-select');
        if (select) {
            const option = document.createElement('option');
            option.value       = data.group.name;
            option.textContent = data.group.name;
            select.appendChild(option);
            select.value = data.group.name;
        }

        closeEmployeeGroupModal();
        showEmployeeToast('Đã tạo nhóm: ' + data.group.name);

    } catch (err) {
        error.textContent   = 'Lỗi kết nối. Vui lòng thử lại.';
        error.style.display = 'block';
    } finally {
        btn.disabled    = false;
        btn.textContent = 'Lưu';
    }
}

// Filter lương
let salaryTimer = null;

document.getElementById('salaryFromInput')?.addEventListener('input', function () {
    clearTimeout(salaryTimer);
    filterState.salary_from = this.value;
    salaryTimer = setTimeout(() => loadEmployees(), 600);
});

document.getElementById('salaryToInput')?.addEventListener('input', function () {
    clearTimeout(salaryTimer);
    filterState.salary_to = this.value;
    salaryTimer = setTimeout(() => loadEmployees(), 600);
});

function employeeBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function employeeGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.employee-row-check'));
        }
        function employeeUpdateBulkBar() {
            const checks = employeeGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('employeeBulkBar');
            const count = document.getElementById('employeeSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = document.getElementById('employeeCheckAll');
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('employee-row-check')) {
                employeeUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = document.getElementById('employeeCheckAll');
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    employeeGetChecks().forEach(function (c) { c.checked = all.checked; });
                    employeeUpdateBulkBar();
                });
            }
        });
        async function employeeBulkDelete() {
            const ids = employeeGetChecks().filter(function (c) { return c.checked; })
                .map(function (c) { const tr = c.closest('tr'); return tr ? tr.getAttribute('data-employee-id') : null; })
                .filter(function (v) { return v; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' nhân viên đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa nhân viên', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch(employeePageConfig.routes.bulkDestroy, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    employeeBulkToast(result.message || 'Không thể xóa nhân viên.', true);
                    return;
                }
                employeeBulkToast(result.message || 'Đã xóa nhân viên.');
                const all = document.getElementById('employeeCheckAll');
                if (all) all.checked = false;
                if (typeof loadEmployees === 'function') { await loadEmployees(); }
                employeeUpdateBulkBar();
            } catch (e) {
                employeeBulkToast('Có lỗi khi xóa.', true);
            }
        }
