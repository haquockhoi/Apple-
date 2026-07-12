// Tách thủ công từ resources/views/admin/suppliers/index.blade.php - script 1
const __apple_cfg_admin_suppliers_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/suppliers/index.blade.php#1', error);
        return {};
    }
})();

        let currentSupplierDeleteUrl = null;
        let currentSupplierDeleteId = null;

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.kiot-pill-group').forEach(function (group) {
                const buttons = group.querySelectorAll('button');

                buttons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        buttons.forEach(function (btn) {
                            btn.classList.remove('active');
                        });

                        this.classList.add('active');
                    });
                });
            });

            bindSupplierAjaxForm('supplierCreateForm', closeSupplierCreateModal, 'supplierCreateSuccess', 'supplierCreateError');
            bindSupplierAjaxForm('supplierEditForm', closeSupplierEditModal, 'supplierEditSuccess', 'supplierEditError');

            document.getElementById('confirmDeleteSupplierBtn')?.addEventListener('click', submitSupplierDelete);
        });

        function toggleSupplierDetail(supplierId) {
            const detailRow = document.getElementById('supplier-detail-' + supplierId);
            const clickedRow = detailRow ? detailRow.previousElementSibling : null;

            if (!detailRow || !clickedRow) {
                return;
            }

            const isOpening = detailRow.classList.contains('hidden');

            document.querySelectorAll('.kiot-supplier-detail-row').forEach(function (row) {
                row.classList.add('hidden');
            });

            document.querySelectorAll('.kiot-supplier-row').forEach(function (row) {
                row.classList.remove('active');
            });

            if (isOpening) {
                detailRow.classList.remove('hidden');
                clickedRow.classList.add('active');

                detailRow.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }

        function openSupplierCreateModal() {
            const modal = document.getElementById('supplierCreateModal');
            const form = document.getElementById('supplierCreateForm');

            if (!modal || !form) return;

            form.reset();

            const status = form.querySelector('[name="status"]');
            if (status) status.checked = true;

            clearSupplierMessages('supplierCreateSuccess', 'supplierCreateError');

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            resetSupplierModalScroll(modal);

            setTimeout(function () {
                form.querySelector('[name="name"]')?.focus();
            }, 60);
        }

        function closeSupplierCreateModal() {
            document.getElementById('supplierCreateModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function openSupplierEditModal(supplier) {
            const modal = document.getElementById('supplierEditModal');
            const form = document.getElementById('supplierEditForm');

            if (!modal || !form || !supplier) return;

            form.action = supplier.update_url || '';

            setSupplierFormValue(form, 'code', supplier.code || '');
            setSupplierFormValue(form, 'name', supplier.name || '');
            setSupplierFormValue(form, 'phone', supplier.phone || '');
            setSupplierFormValue(form, 'email', supplier.email || '');
            setSupplierFormValue(form, 'address', supplier.address || '');
            setSupplierFormValue(form, 'province', supplier.province || '');
            setSupplierFormValue(form, 'ward', supplier.ward || '');
            setSupplierFormValue(form, 'supplier_group', supplier.supplier_group || '');
            setSupplierFormValue(form, 'note', supplier.note || '');

            const statusInput = form.querySelector('[name="status"]');
            if (statusInput) {
                statusInput.checked = !!supplier.status;
            }

            clearSupplierMessages('supplierEditSuccess', 'supplierEditError');

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            resetSupplierModalScroll(modal);

            setTimeout(function () {
                form.querySelector('[name="name"]')?.focus();
            }, 60);
        }

        function closeSupplierEditModal() {
            document.getElementById('supplierEditModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function setSupplierFormValue(form, name, value) {
            const field = form.querySelector(`[name="${name}"]`);
            if (field) field.value = value || '';
        }

        function resetSupplierModalScroll(modal) {
            setTimeout(function () {
                const body = modal.querySelector('.supplier-modal-content');

                if (body) body.scrollTop = 0;
                modal.scrollTop = 0;
            }, 30);
        }

        function clearSupplierMessages(successId, errorId) {
            const successBox = document.getElementById(successId);
            const errorBox = document.getElementById(errorId);

            if (successBox) {
                successBox.classList.add('hidden');
                successBox.innerHTML = '';
            }

            if (errorBox) {
                errorBox.classList.add('hidden');
                errorBox.innerHTML = '';
            }
        }

        function showSupplierMessage(boxId, message, type = 'success') {
            const box = document.getElementById(boxId);

            if (!box) return;

            box.innerHTML = message;
            box.classList.remove('hidden');
        }

        function buildSupplierErrorHtml(result) {
            let html = '<strong>Có lỗi xảy ra:</strong>';

            if (result && result.errors) {
                html += '<ul>';

                Object.keys(result.errors).forEach(function (field) {
                    result.errors[field].forEach(function (message) {
                        html += '<li>' + escapeSupplierHtml(message) + '</li>';
                    });
                });

                html += '</ul>';
            } else {
                html += '<div style="margin-top: 6px;">' + escapeSupplierHtml(result?.message || 'Không thể lưu nhà cung cấp.') + '</div>';
            }

            return html;
        }

        function bindSupplierAjaxForm(formId, closeCallback, successId, errorId) {
            const form = document.getElementById(formId);

            if (!form) return;

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                const submitButton = form.querySelector('.supplier-btn-save');
                const originalText = submitButton ? submitButton.innerText : 'Lưu';

                clearSupplierMessages(successId, errorId);

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerText = 'Đang lưu...';
                }

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json().catch(function () {
                        return {};
                    });

                    if (!response.ok || !result.success) {
                        showSupplierMessage(errorId, buildSupplierErrorHtml(result), 'error');
                        return;
                    }

                    showSupplierMessage(successId, result.message || 'Lưu nhà cung cấp thành công.', 'success');
                    showSupplierToast(result.message || 'Lưu nhà cung cấp thành công.', 'success');

                    if (result.supplier) {
                        updateSupplierRowInTable(result.supplier);
                    }

                    setTimeout(function () {
                        closeCallback();
                    }, 350);
                } catch (error) {
                    showSupplierMessage(errorId, 'Không gửi được dữ liệu. Vui lòng thử lại.', 'error');
                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.innerText = originalText;
                    }
                }
            });
        }

        function openSupplierDeleteModal(supplier) {
            currentSupplierDeleteUrl = supplier.delete_url || null;
            currentSupplierDeleteId = supplier.id || null;

            const name = document.getElementById('supplierDeleteName');
            if (name) name.textContent = supplier.name || '';

            document.getElementById('supplierDeleteModal')?.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSupplierDeleteModal() {
            currentSupplierDeleteUrl = null;
            currentSupplierDeleteId = null;
            document.getElementById('supplierDeleteModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        async function submitSupplierDelete() {
            if (!currentSupplierDeleteUrl) return;

            const button = document.getElementById('confirmDeleteSupplierBtn');
            const oldText = button ? button.innerText : 'Đồng ý xóa';

            if (button) {
                button.disabled = true;
                button.innerText = 'Đang xóa...';
            }

            try {
                const formData = new FormData();
                formData.append('_method', 'DELETE');
                formData.append('_token', '' + __apple_cfg_admin_suppliers_index_blade_php_1.e0 + '');

                const response = await fetch(currentSupplierDeleteUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok || !result.success) {
                    showSupplierToast(result.message || 'Không thể xóa nhà cung cấp.', 'error');
                    return;
                }

                showSupplierToast(result.message || 'Xóa nhà cung cấp thành công.', 'success');

                removeSupplierRowFromTable(currentSupplierDeleteId);

                setTimeout(function () {
                    closeSupplierDeleteModal();
                }, 250);
            } catch (error) {
                showSupplierToast('Không gửi được yêu cầu xóa. Vui lòng thử lại.', 'error');
            } finally {
                if (button) {
                    button.disabled = false;
                    button.innerText = oldText;
                }
            }
        }


        function updateSupplierRowInTable(supplier) {
            if (!supplier || !supplier.id) {
                return;
            }

            const row = document.getElementById('supplier-row-' + supplier.id);
            const detailRow = document.getElementById('supplier-detail-' + supplier.id);

            if (!row) {
                return;
            }

            const code = supplier.code || supplier.supplier_code || ('NCC' + String(supplier.id).padStart(6, '0'));
            const name = supplier.name || '';
            const address = supplier.address || 'Chưa có địa chỉ';

            const cells = row.querySelectorAll('td');

            if (cells[1]) {
                cells[1].textContent = code;
            }

            const title = row.querySelector('.supplier-title');
            if (title) {
                title.textContent = name;
            }

            const sub = row.querySelector('.supplier-sub');
            if (sub) {
                sub.textContent = address;
            }

            const avatar = row.querySelector('.supplier-avatar');
            if (avatar) {
                avatar.textContent = name ? name.trim().charAt(0).toUpperCase() : 'N';
            }

            if (cells[3]) {
                cells[3].textContent = supplier.phone || '---';
            }

            if (cells[4]) {
                cells[4].textContent = supplier.email || '---';
            }

            if (detailRow) {
                const detailTitle = detailRow.querySelector('.kiot-detail-head h2');
                if (detailTitle) {
                    detailTitle.textContent = name;
                }

                const detailAvatar = detailRow.querySelector('.kiot-detail-avatar');
                if (detailAvatar) {
                    detailAvatar.textContent = name ? name.trim().charAt(0).toUpperCase() : 'N';
                }

                const detailValues = detailRow.querySelectorAll('.detail-item strong');

                if (detailValues[0]) detailValues[0].textContent = supplier.phone || 'Chưa có';
                if (detailValues[1]) detailValues[1].textContent = supplier.email || 'Chưa có';
                if (detailValues[2]) detailValues[2].textContent = supplier.province || 'Chưa có';
                if (detailValues[3]) detailValues[3].textContent = supplier.ward || 'Chưa có';
                if (detailValues[4]) detailValues[4].textContent = supplier.supplier_group || 'Chưa có';
                if (detailValues[7]) detailValues[7].textContent = supplier.status ? 'Đang hoạt động' : 'Ngừng hoạt động';

                const addressBox = detailRow.querySelector('.detail-address-box p');
                if (addressBox) {
                    addressBox.textContent = supplier.address || 'Chưa có địa chỉ.';
                }

                const noteBox = detailRow.querySelector('.detail-note-box p');
                if (noteBox) {
                    noteBox.textContent = supplier.note || 'Chưa có ghi chú cho nhà cung cấp này.';
                }
            }
        }

        function removeSupplierRowFromTable(supplierId) {
            if (!supplierId) {
                return;
            }

            const row = document.getElementById('supplier-row-' + supplierId);
            const detailRow = document.getElementById('supplier-detail-' + supplierId);

            if (detailRow) {
                detailRow.remove();
            }

            if (row) {
                row.remove();
            }
        }

        function showSupplierToast(message, type = 'success') {
            const toast = document.getElementById('supplierToast');

            if (!toast) return;

            toast.textContent = message;
            toast.className = 'supplier-toast show ' + type;

            setTimeout(function () {
                toast.className = 'supplier-toast';
            }, 2200);
        }

        function escapeSupplierHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSupplierCreateModal();
                closeSupplierEditModal();
                closeSupplierDeleteModal();
            }
        });
