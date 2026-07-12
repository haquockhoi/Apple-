// Tách thủ công từ resources/views/admin/customers/index.blade.php - script 1
const __apple_cfg_admin_customers_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/customers/index.blade.php#1', error);
        return {};
    }
})();

        function toggleCustomerDetail(customerId) {
            const detailRow = document.getElementById('customer-detail-' + customerId);

            if (!detailRow) {
                return;
            }

            const clickedRow = detailRow.previousElementSibling;
            const isOpening = detailRow.classList.contains('hidden');

            document.querySelectorAll('.customer-detail-row').forEach(function (row) {
                row.classList.add('hidden');
            });

            document.querySelectorAll('.customer-row').forEach(function (row) {
                row.classList.remove('active');
            });

            if (isOpening) {
                detailRow.classList.remove('hidden');

                if (clickedRow) {
                    clickedRow.classList.add('active');
                }
            }
        }



        function openCustomerCreateModal() {
            const modal = document.getElementById('customerCreateModal');
            const form = document.getElementById('customerCreateForm');
            const alertBox = document.getElementById('customerCreateAlert');

            if (!modal || !form) {
                return;
            }

            form.reset();
            resetCustomerAvatarPreview(form);
            toggleCustomerTypeFields(form);
            const status = document.getElementById('create_customer_status');
            if (status) {
                status.checked = true;
            }

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            resetCustomerModalScroll('customerCreateModal', 'customerCreateForm');

            setTimeout(function () {
                resetCustomerModalScroll('customerCreateModal', 'customerCreateForm');

                const firstInput = document.getElementById('create_customer_name');
                if (firstInput) {
                    firstInput.focus({ preventScroll: true });
                }
            }, 50);
        }

        function closeCustomerCreateModal() {
            const modal = document.getElementById('customerCreateModal');
            const alertBox = document.getElementById('customerCreateAlert');

            if (!modal) {
                return;
            }

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function showCustomerCreateAlert(message, type) {
            const alertBox = document.getElementById('customerCreateAlert');

            if (!alertBox) {
                return;
            }

            alertBox.className = 'customer-edit-alert ' + (type || 'success');
            alertBox.textContent = message;
        }

        function openCustomerEditModal(button) {
            const modal = document.getElementById('customerEditModal');
            const form = document.getElementById('customerEditForm');
            const alertBox = document.getElementById('customerEditAlert');

            if (!modal || !form) {
                return;
            }

            form.action = button.dataset.updateUrl || '';

            document.getElementById('edit_customer_code').value = button.dataset.code || '';
            document.getElementById('edit_customer_name').value = button.dataset.name || '';
            document.getElementById('edit_customer_phone').value = button.dataset.phone || '';
            setInputValue('edit_customer_phone_2', button.dataset.phone2 || '');
            document.getElementById('edit_customer_email').value = button.dataset.email || '';
            setInputValue('edit_customer_birthday', button.dataset.birthday || '');
            setInputValue('edit_customer_gender', button.dataset.gender || '');
            setInputValue('edit_customer_facebook', button.dataset.facebook || '');
            document.getElementById('edit_customer_address').value = button.dataset.address || '';
            vnComboSet('edit_customer_province', button.dataset.province || '', true);
           vnComboSet('edit_customer_ward', button.dataset.ward || '', false);
            setInputValue('edit_customer_group', button.dataset.customerGroup || '');
            setInputValue('edit_customer_note', button.dataset.note || '');
            setRadioValue(form, 'customer_type', button.dataset.customerType || 'personal');
            setInputValue('edit_invoice_buyer_name', button.dataset.invoiceBuyerName || '');
            setInputValue('edit_invoice_tax_code', button.dataset.invoiceTaxCode || '');
            setInputValue('edit_invoice_address', button.dataset.invoiceAddress || '');
            setInputValue('edit_invoice_province', button.dataset.invoiceProvince || '');
            setInputValue('edit_invoice_ward', button.dataset.invoiceWard || '');
            setInputValue('edit_invoice_identity_number', button.dataset.invoiceIdentityNumber || '');
            setInputValue('edit_invoice_passport', button.dataset.invoicePassport || '');
            setInputValue('edit_invoice_email', button.dataset.invoiceEmail || '');
            setInputValue('edit_invoice_phone', button.dataset.invoicePhone || '');
            setInputValue('edit_customer_bank_name', button.dataset.invoiceBankName || '');
            setInputValue('edit_customer_bank_account', button.dataset.invoiceBankAccount || '');
            setCustomerAvatarPreview(form, button.dataset.avatarUrl || '');
            toggleCustomerTypeFields(form);
           const _editStatusCb = document.getElementById('edit_customer_status');
            if (_editStatusCb) _editStatusCb.checked = String(button.dataset.status || '1') === '1';

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            resetCustomerEditModalScroll();

            setTimeout(function () {
                resetCustomerEditModalScroll();

                const firstInput = document.getElementById('edit_customer_name');
                if (firstInput) {
                    firstInput.focus({ preventScroll: true });
                }
            }, 50);
        }

        function resetCustomerModalScroll(modalId, formId) {
            const modal = document.getElementById(modalId);
            const dialog = document.getElementById(formId);
            const body = modal ? modal.querySelector('.customer-edit-body') : null;

            if (body) {
                body.scrollTop = 0;
            }

            if (dialog) {
                dialog.scrollTop = 0;
            }

            if (modal) {
                modal.scrollTop = 0;
            }
        }

        function resetCustomerEditModalScroll() {
            resetCustomerModalScroll('customerEditModal', 'customerEditForm');
        }

        function closeCustomerEditModal() {
            const modal = document.getElementById('customerEditModal');
            const alertBox = document.getElementById('customerEditAlert');

            if (!modal) {
                return;
            }

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function showCustomerEditAlert(message, type) {
            const alertBox = document.getElementById('customerEditAlert');

            if (!alertBox) {
                return;
            }

            alertBox.className = 'customer-edit-alert ' + (type || 'success');
            alertBox.textContent = message;
        }


        function setInputValue(id, value) {
            const input = document.getElementById(id);

            if (input) {
                input.value = value || '';
            }
        }

        function setRadioValue(form, name, value) {
            const radio = form.querySelector('[name="' + name + '"][value="' + value + '"]');

            if (radio) {
                radio.checked = true;
            }
        }

        function previewCustomerAvatar(input) {
            const file = input.files && input.files[0];

            if (!file) {
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ảnh không được vượt quá 2MB.');
                input.value = '';
                return;
            }

            const wrapper = input.closest('.customer-edit-avatar-box');
            const preview = wrapper ? wrapper.querySelector('.customer-avatar-preview') : null;
            const placeholder = wrapper ? wrapper.querySelector('.customer-avatar-placeholder') : null;

            if (!preview || !placeholder) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };

            reader.readAsDataURL(file);
        }

        function setCustomerAvatarPreview(form, url) {
            const input = form.querySelector('.customer-avatar-input');
            const preview = form.querySelector('.customer-avatar-preview');
            const placeholder = form.querySelector('.customer-avatar-placeholder');

            if (input) {
                input.value = '';
            }

            if (!preview || !placeholder) {
                return;
            }

            if (url) {
                preview.src = url;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            } else {
                preview.src = '';
                preview.style.display = 'none';
                placeholder.style.display = 'flex';
            }
        }

        function resetCustomerAvatarPreview(form) {
            setCustomerAvatarPreview(form, '');
        }

        function toggleCustomerTypeFields(form) {
            const type = form.querySelector('[name="customer_type"]:checked')?.value || 'personal';
            const taxInput = form.querySelector('[name="invoice_tax_code"]');
            const taxField = taxInput ? taxInput.closest('.form-field') : null;

            if (taxField) {
                taxField.style.display = type === 'business' ? '' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const createForm = document.getElementById('customerCreateForm');
            const editForm = document.getElementById('customerEditForm');

            if (createForm) {
                createForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    await submitCustomerAjaxForm(
                        createForm,
                        showCustomerCreateAlert,
                        'Tạo khách hàng thành công.',
                        closeCustomerCreateModal
                    );
                });
            }

            if (editForm) {
                editForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    await submitCustomerAjaxForm(
                        editForm,
                        showCustomerEditAlert,
                        'Cập nhật khách hàng thành công.',
                        closeCustomerEditModal
                    );
                });
            }
        });

        async function submitCustomerAjaxForm(form, alertCallback, successMessage, closeCallback) {
            const submitButton = form.querySelector('.modal-save-btn');
            const originalText = submitButton ? submitButton.textContent : 'Lưu';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Đang lưu...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok || data.success === false) {
                    let message = data.message || 'Không thể lưu khách hàng.';

                    if (data.errors) {
                        const firstError = Object.values(data.errors).flat()[0];
                        if (firstError) {
                            message = firstError;
                        }
                    }

                    alertCallback(message, 'error');
                    return;
                }

                alertCallback(data.message || successMessage, 'success');

                await refreshCustomerTableWithoutReload();

                setTimeout(function () {
                    if (typeof closeCallback === 'function') {
                        closeCallback();
                    }

                    showCustomerFloatingToast(data.message || successMessage, 'success');
                }, 350);
            } catch (error) {
                alertCallback('Không gửi được dữ liệu. Kiểm tra lại kết nối/server nha.', 'error');
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            }
        }

        async function refreshCustomerTableWithoutReload() {
            try {
                const response = await fetch(window.location.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newTbody = doc.querySelector('.customer-table tbody');
                const currentTbody = document.querySelector('.customer-table tbody');

                if (newTbody && currentTbody) {
                    currentTbody.innerHTML = newTbody.innerHTML;
                }

                const newTotal = doc.querySelector('.total-text');
                const currentTotal = document.querySelector('.total-text');

                if (newTotal && currentTotal) {
                    currentTotal.innerHTML = newTotal.innerHTML;
                }

                const newPagination = doc.querySelector('.pagination-row');
                const currentPagination = document.querySelector('.pagination-row');

                if (newPagination && currentPagination) {
                    currentPagination.innerHTML = newPagination.innerHTML;
                }
            } catch (error) {
                console.warn('Không refresh được bảng khách hàng bằng Ajax.', error);
            }
        }

        function showCustomerFloatingToast(message, type = 'success') {
            let toast = document.getElementById('customerFloatingToast');

            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'customerFloatingToast';
                toast.style.position = 'fixed';
                toast.style.right = '18px';
                toast.style.bottom = '20px';
                toast.style.zIndex = '20000';
                toast.style.maxWidth = '360px';
                toast.style.padding = '12px 16px';
                toast.style.borderRadius = '8px';
                toast.style.color = '#fff';
                toast.style.fontSize = '13px';
                toast.style.fontWeight = '800';
                toast.style.boxShadow = '0 12px 30px rgba(0,0,0,.18)';
                toast.style.transition = '.2s';
                document.body.appendChild(toast);
            }

            toast.textContent = message;
            toast.style.display = 'block';
            toast.style.background = type === 'error' ? '#dc2626' : '#16a34a';

            setTimeout(function () {
                toast.style.display = 'none';
            }, 2200);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeCustomerCreateModal();
                closeCustomerEditModal();
            }
        });

        // ===== AJAX Filter + Search Khách hàng =====
(function () {
    const searchInput = document.getElementById('customerSearchInput');
    const importInput = document.getElementById('customerImportInput');

    // Auto submit import
    importInput?.addEventListener('change', function () {
        if (this.files.length > 0) {
            document.getElementById('customerImportForm').submit();
        }
    });

    // Trạng thái filter hiện tại
   const filterState = {
        keyword: '',
        gender: '',
        status: '',
        customer_group: '',
        customer_type: '',
        created_from: '',
        created_to: '',
        birthday_from: '',
        birthday_to: '',
        transaction_from: '',
        transaction_to: '',
        sale_from: '',
        sale_to: '',
        page: 1,
    };

    let searchTimer = null;

    // Search input
    searchInput?.addEventListener('input', function () {
        clearTimeout(searchTimer);
        filterState.keyword = this.value;
        filterState.page = 1;
        searchTimer = setTimeout(() => loadCustomers(), 400);
    });

    // Pill buttons (Giới tính, Trạng thái, Loại KH)
    document.querySelectorAll('.pill-group button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = this.closest('.filter-group');
            group.querySelectorAll('.pill-group button').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const label = group.querySelector('h3')?.textContent?.trim() || '';
            const value = this.textContent.trim();

            if (label.includes('Giới tính')) {
                filterState.gender = value === 'Tất cả' ? '' : value;
            } else if (label.includes('Trạng thái')) {
                filterState.status = value === 'Tất cả' ? '' : (value === 'Đang hoạt động' ? 'active' : 'inactive');
            } else if (label.includes('Loại khách hàng')) {
                filterState.customer_type = value === 'Tất cả' ? '' : (value === 'Cá nhân' ? 'personal' : 'business');
            }

            filterState.page = 1;
            loadCustomers();
        });
    });

 // Select nhóm khách hàng
    document.querySelector('.customer-filter select.filter-input')?.addEventListener('change', function () {
        filterState.customer_group = this.value === 'Tất cả các nhóm' ? '' : this.value;
        filterState.page = 1;
        loadCustomers();
    });


    // ===== CUSTOMER_KIOT_TIME_FILTER_V2_BEGIN =====
    (function initCustomerKiotTimeFilters() {
        const configs = {
            created: {
                group: 'created',
                fromState: 'created_from',
                toState: 'created_to',
                fromInput: 'createdFrom',
                toInput: 'createdTo',
                kind: 'past'
            },
            birthday: {
                group: 'birthday',
                fromState: 'birthday_from',
                toState: 'birthday_to',
                fromInput: 'birthdayFrom',
                toInput: 'birthdayTo',
                kind: 'future'
            },
            transaction: {
                group: 'transaction',
                fromState: 'transaction_from',
                toState: 'transaction_to',
                fromInput: 'transactionFrom',
                toInput: 'transactionTo',
                kind: 'past'
            },
            sales: {
                group: 'sales',
                fromState: 'sale_from',
                toState: 'sale_to',
                fromInput: 'saleFrom',
                toInput: 'saleTo',
                kind: 'past'
            }
        };

        const states = {
            created: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' },
            birthday: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' },
            transaction: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' },
            sales: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' }
        };

        const style = document.createElement('style');
        style.id = 'customer-kiot-time-filter-style';
        style.textContent = `
            .customer-date-trigger{
                width:100%; min-height:36px; margin-top:6px; padding:7px 10px;
                border:1px solid #d5deea; border-radius:6px; background:#fff;
                color:#334155; font:inherit; cursor:pointer; box-sizing:border-box;
                display:flex; align-items:center; justify-content:space-between;
            }
            .customer-date-trigger:hover,
            .customer-date-trigger.is-open{border-color:var(--app-primary,#a855c7);}
            .customer-date-trigger>span{display:flex;align-items:center;gap:8px;min-width:0;}
            .customer-date-trigger b{font-size:19px;font-weight:400;line-height:1;color:#475569;}
            .customer-date-radio{
                width:16px;height:16px;flex:0 0 16px;border:1.5px solid #94a3b8;
                border-radius:50%;background:#fff;position:relative;box-sizing:border-box;
            }
            .customer-date-radio.active{border-color:var(--app-primary,#a855c7);}
            .customer-date-radio.active:after{
                content:"";position:absolute;inset:3px;border-radius:50%;
                background:var(--app-primary,#a855c7);
            }
            .customer-date-calendar-icon{width:17px;height:17px;display:block;}
            .customer-date-popup{
                position:fixed;z-index:1000000;display:none;background:#fff;
                border:1px solid #e2e8f0;border-radius:10px;
                box-shadow:0 18px 45px rgba(15,23,42,.22);
                color:#1f2937;
            }
            .customer-date-popup.open{display:block;}
            #customerDateQuickPopup{width:710px;max-width:calc(100vw - 24px);padding:18px 16px 12px;}
            .customer-date-quick-grid{
                display:grid;grid-template-columns:repeat(5,minmax(105px,1fr));gap:20px;
            }
            .customer-date-quick-col h4{margin:0 0 12px;font-size:14px;font-weight:700;}
            .customer-date-preset{
                display:block;width:max-content;max-width:100%;margin:0 0 8px;
                padding:6px 13px;border:1px solid #d7dde6;border-radius:18px;
                background:#fff;color:#475569;font:inherit;font-size:13px;
                white-space:nowrap;cursor:pointer;
            }
            .customer-date-preset:hover,
            .customer-date-preset.selected{
                border-color:var(--app-primary,#a855c7);
                background:var(--app-primary,#a855c7);color:#fff;
            }
            #customerDateCalendarPopup{
                width:610px;max-width:calc(100vw - 24px);overflow:hidden;
            }
            .customer-date-summary{padding:15px 16px 8px;color:#64748b;font-size:13px;}
            .customer-date-summary strong{color:#1f2937;}
            .customer-date-months{
                display:grid;grid-template-columns:repeat(2,minmax(0,1fr));
                padding:4px 14px 10px;
            }
            .customer-date-month{padding:0 10px;}
            .customer-date-month+.customer-date-month{border-left:1px solid #edf0f4;}
            .customer-date-month-head{
                min-height:42px;display:grid;grid-template-columns:34px 1fr 34px;
                align-items:center;border-bottom:1px solid #e5e7eb;
            }
            .customer-date-month-head strong{text-align:center;font-size:14px;}
            .customer-date-nav{
                width:30px;height:30px;border:0;border-radius:6px;background:transparent;
                color:#475569;font-size:22px;cursor:pointer;
            }
            .customer-date-nav:hover{background:#f1f5f9;}
            .customer-date-week,.customer-date-days{
                display:grid;grid-template-columns:repeat(7,1fr);
            }
            .customer-date-week span{
                padding:10px 0 6px;text-align:center;color:#94a3b8;font-size:12px;
            }
            .customer-date-day{
                width:34px;height:34px;justify-self:center;margin:1px 0;padding:0;
                border:0;border-radius:50%;background:transparent;color:#1f2937;
                font-size:13px;cursor:pointer;
            }
            .customer-date-day:hover{background:#f3e8ff;color:var(--app-primary,#a855c7);}
            .customer-date-day.other{color:#a0aec0;}
            .customer-date-day.in-range{border-radius:0;background:#f3e8ff;color:#7e22ce;}
            .customer-date-day.start,.customer-date-day.end{
                border-radius:50%;background:var(--app-primary,#a855c7);
                color:#fff;font-weight:700;
            }
            .customer-date-footer{
                min-height:60px;padding:10px 16px;border-top:1px solid #e5e7eb;
                display:flex;align-items:center;gap:8px;
            }
            .customer-date-footer .spacer{flex:1;}
            .customer-date-today{border:0;background:transparent;color:var(--app-primary,#a855c7);font:inherit;cursor:pointer;}
            .customer-date-cancel,.customer-date-apply{
                min-height:38px;padding:0 16px;border-radius:7px;font:inherit;
                font-weight:600;cursor:pointer;
            }
            .customer-date-cancel{border:1px solid #cbd5e1;background:#fff;color:#334155;}
            .customer-date-apply{
                border:1px solid var(--app-primary,#a855c7);
                background:var(--app-primary,#a855c7);color:#fff;
            }
            .customer-date-apply:disabled{opacity:.45;cursor:not-allowed;}
            @media(max-width:820px){
                #customerDateQuickPopup{width:calc(100vw - 20px);max-height:70vh;overflow:auto;}
                .customer-date-quick-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
                #customerDateCalendarPopup{width:calc(100vw - 20px);max-height:78vh;overflow:auto;}
                .customer-date-months{grid-template-columns:1fr;}
                .customer-date-month+.customer-date-month{display:none;}
            }
        `;
        document.head.appendChild(style);

        document.body.insertAdjacentHTML('beforeend', `
            <div id="customerDateQuickPopup" class="customer-date-popup">
                <div id="customerDateQuickGrid" class="customer-date-quick-grid"></div>
            </div>
            <div id="customerDateCalendarPopup" class="customer-date-popup">
                <div class="customer-date-summary">
                    Từ ngày: <strong id="customerDateFromText">--/--/----</strong>
                    &nbsp;-&nbsp; Đến ngày: <strong id="customerDateToText">--/--/----</strong>
                </div>
                <div class="customer-date-months">
                    <div id="customerDateMonthLeft" class="customer-date-month"></div>
                    <div id="customerDateMonthRight" class="customer-date-month"></div>
                </div>
                <div class="customer-date-footer">
                    <button type="button" id="customerDateToday" class="customer-date-today">Hôm nay</button>
                    <span class="spacer"></span>
                    <button type="button" id="customerDateCancel" class="customer-date-cancel">Bỏ qua</button>
                    <button type="button" id="customerDateApply" class="customer-date-apply">Áp dụng</button>
                </div>
            </div>
        `);

        const quickPopup = document.getElementById('customerDateQuickPopup');
        const quickGrid = document.getElementById('customerDateQuickGrid');
        const calendarPopup = document.getElementById('customerDateCalendarPopup');
        let activeKey = null;
        let activeMode = null;
        let visibleMonth = null;
        let draftFrom = null;
        let draftTo = null;

        const weekNames = ['T2','T3','T4','T5','T6','T7','CN'];
        const monthNames = ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6','Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];

        const quickSets = {
            past: [
                ['Theo ngày', [['today','Hôm nay'],['yesterday','Hôm qua']]],
                ['Theo tuần', [['this_week','Tuần này'],['last_week','Tuần trước'],['last_7_days','7 ngày qua']]],
                ['Theo tháng', [['this_month','Tháng này'],['last_month','Tháng trước'],['last_30_days','30 ngày qua']]],
                ['Theo quý', [['this_quarter','Quý này'],['last_quarter','Quý trước']]],
                ['Theo năm', [['this_year','Năm nay'],['last_year','Năm trước'],['all','Toàn thời gian']]]
            ],
            future: [
                ['Theo ngày', [['today','Hôm nay'],['yesterday','Hôm qua'],['tomorrow','Ngày mai']]],
                ['Theo tuần', [['this_week','Tuần này'],['last_week','Tuần trước'],['next_week','Tuần sau']]],
                ['Theo tháng', [['this_month','Tháng này'],['last_month','Tháng trước'],['next_month','Tháng tới']]],
                ['Theo quý', [['this_quarter','Quý này'],['last_quarter','Quý trước'],['next_quarter','Quý sau']]],
                ['Theo năm', [['this_year','Năm nay'],['next_year','Năm sau'],['all','Toàn thời gian']]]
            ]
        };

        function cloneDate(date) {
            return date ? new Date(date.getFullYear(), date.getMonth(), date.getDate()) : null;
        }
        function addDays(date, amount) {
            const result = cloneDate(date);
            result.setDate(result.getDate() + amount);
            return result;
        }
        function parseIso(value) {
            if (!value) return null;
            const parts = String(value).split('-').map(Number);
            if (parts.length !== 3 || parts.some(Number.isNaN)) return null;
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }
        function toIso(date) {
            if (!date) return '';
            return [
                date.getFullYear(),
                String(date.getMonth() + 1).padStart(2,'0'),
                String(date.getDate()).padStart(2,'0')
            ].join('-');
        }
        function toDisplay(date) {
            if (!date) return '--/--/----';
            return [
                String(date.getDate()).padStart(2,'0'),
                String(date.getMonth() + 1).padStart(2,'0'),
                date.getFullYear()
            ].join('/');
        }
        function sameDate(a,b) {
            return !!a && !!b &&
                a.getFullYear() === b.getFullYear() &&
                a.getMonth() === b.getMonth() &&
                a.getDate() === b.getDate();
        }
        function between(date, from, to) {
            if (!date || !from || !to) return false;
            const value = cloneDate(date).getTime();
            return value > cloneDate(from).getTime() && value < cloneDate(to).getTime();
        }
        function startOfWeek(date) {
            const result = cloneDate(date);
            result.setDate(result.getDate() - ((result.getDay() + 6) % 7));
            return result;
        }
        function startOfMonth(date) {
            return new Date(date.getFullYear(), date.getMonth(), 1);
        }
        function endOfMonth(date) {
            return new Date(date.getFullYear(), date.getMonth() + 1, 0);
        }
        function startOfQuarter(date) {
            return new Date(date.getFullYear(), Math.floor(date.getMonth()/3)*3, 1);
        }
        function endOfQuarter(date) {
            const start = startOfQuarter(date);
            return new Date(start.getFullYear(), start.getMonth() + 3, 0);
        }
        function presetRange(preset) {
            const today = new Date();
            today.setHours(0,0,0,0);
            switch (preset) {
                case 'today': return [today,today];
                case 'yesterday': { const d=addDays(today,-1); return [d,d]; }
                case 'tomorrow': { const d=addDays(today,1); return [d,d]; }
                case 'this_week': { const d=startOfWeek(today); return [d,addDays(d,6)]; }
                case 'last_week': { const d=addDays(startOfWeek(today),-7); return [d,addDays(d,6)]; }
                case 'next_week': { const d=addDays(startOfWeek(today),7); return [d,addDays(d,6)]; }
                case 'last_7_days': return [addDays(today,-6),today];
                case 'this_month': return [startOfMonth(today),endOfMonth(today)];
                case 'last_month': {
                    const d=new Date(today.getFullYear(),today.getMonth()-1,1);
                    return [startOfMonth(d),endOfMonth(d)];
                }
                case 'next_month': {
                    const d=new Date(today.getFullYear(),today.getMonth()+1,1);
                    return [startOfMonth(d),endOfMonth(d)];
                }
                case 'last_30_days': return [addDays(today,-29),today];
                case 'this_quarter': return [startOfQuarter(today),endOfQuarter(today)];
                case 'last_quarter': {
                    const d=new Date(today.getFullYear(),today.getMonth()-3,1);
                    return [startOfQuarter(d),endOfQuarter(d)];
                }
                case 'next_quarter': {
                    const d=new Date(today.getFullYear(),today.getMonth()+3,1);
                    return [startOfQuarter(d),endOfQuarter(d)];
                }
                case 'this_year': return [new Date(today.getFullYear(),0,1),new Date(today.getFullYear(),11,31)];
                case 'last_year': return [new Date(today.getFullYear()-1,0,1),new Date(today.getFullYear()-1,11,31)];
                case 'next_year': return [new Date(today.getFullYear()+1,0,1),new Date(today.getFullYear()+1,11,31)];
                default: return [null,null];
            }
        }

        function groupElement(key) {
            return document.querySelector(`.customer-date-filter[data-date-key="${key}"]`);
        }
        function renderGroup(key, previewMode = null) {
            const group = groupElement(key);
            if (!group) return;
            const state = states[key];
            const mode = previewMode || state.mode;
            group.querySelector('[data-date-mode="quick"] .customer-date-radio')?.classList.toggle('active', mode === 'quick');
            group.querySelector('[data-date-mode="custom"] .customer-date-radio')?.classList.toggle('active', mode === 'custom');
            const label = group.querySelector('.customer-date-quick-label');
            if (label) label.textContent = state.label;
            group.querySelectorAll('.customer-date-trigger').forEach(btn => btn.classList.remove('is-open'));
            if (previewMode) group.querySelector(`[data-date-mode="${previewMode}"]`)?.classList.add('is-open');
        }
        function renderAllGroups() {
            Object.keys(configs).forEach(key => renderGroup(key));
        }
        function positionPopup(popup, trigger, preferredWidth) {
            popup.style.visibility = 'hidden';
            popup.classList.add('open');
            popup.style.width = Math.min(preferredWidth, window.innerWidth - 24) + 'px';
            const rect = trigger.getBoundingClientRect();
            const width = popup.offsetWidth;
            const height = popup.offsetHeight;
            let left = rect.right + 10;
            let top = rect.top - 8;
            if (left + width > window.innerWidth - 12) left = Math.max(12, rect.left);
            if (top + height > window.innerHeight - 12) top = Math.max(12, window.innerHeight - height - 12);
            popup.style.left = left + 'px';
            popup.style.top = top + 'px';
            popup.style.visibility = 'visible';
        }
        function closePopups() {
            quickPopup.classList.remove('open');
            calendarPopup.classList.remove('open');
            activeKey = null;
            activeMode = null;
            renderAllGroups();
        }
        function applyRange(key, mode, preset, label, from, to) {
            const config = configs[key];
            const state = states[key];
            state.mode = mode;
            state.preset = preset;
            state.label = label;
            state.from = toIso(from);
            state.to = toIso(to);
            filterState[config.fromState] = state.from;
            filterState[config.toState] = state.to;
            const fromInput = document.getElementById(config.fromInput);
            const toInput = document.getElementById(config.toInput);
            if (fromInput) fromInput.value = state.from;
            if (toInput) toInput.value = state.to;
            filterState.page = 1;
            renderGroup(key);
            loadCustomers();
        }
        function renderQuick(key) {
            const kind = configs[key].kind;
            const selected = states[key].preset;
            quickGrid.innerHTML = quickSets[kind].map(column => `
                <div class="customer-date-quick-col">
                    <h4>${column[0]}</h4>
                    ${column[1].map(item => `
                        <button type="button"
                            class="customer-date-preset ${selected === item[0] ? 'selected' : ''}"
                            data-preset="${item[0]}">${item[1]}</button>
                    `).join('')}
                </div>
            `).join('');
        }
        function monthHtml(monthDate, side) {
            const year = monthDate.getFullYear();
            const month = monthDate.getMonth();
            const first = new Date(year,month,1);
            const start = addDays(first,-((first.getDay()+6)%7));
            let days = '';
            for (let i=0;i<42;i++) {
                const date = addDays(start,i);
                const classes = ['customer-date-day'];
                if (date.getMonth() !== month) classes.push('other');
                if (between(date,draftFrom,draftTo)) classes.push('in-range');
                if (sameDate(date,draftFrom)) classes.push('start');
                if (sameDate(date,draftTo)) classes.push('end');
                days += `<button type="button" class="${classes.join(' ')}" data-date="${toIso(date)}">${date.getDate()}</button>`;
            }
            return `
                <div class="customer-date-month-head">
                    ${side === 'left' ? '<button type="button" class="customer-date-nav" data-move="-1">‹</button>' : '<span></span>'}
                    <strong>${monthNames[month]} ${year}</strong>
                    ${side === 'right' ? '<button type="button" class="customer-date-nav" data-move="1">›</button>' : '<span></span>'}
                </div>
                <div class="customer-date-week">${weekNames.map(v => `<span>${v}</span>`).join('')}</div>
                <div class="customer-date-days">${days}</div>
            `;
        }
        function renderCalendar() {
            const right = new Date(visibleMonth.getFullYear(),visibleMonth.getMonth()+1,1);
            document.getElementById('customerDateMonthLeft').innerHTML = monthHtml(visibleMonth,'left');
            document.getElementById('customerDateMonthRight').innerHTML = monthHtml(right,'right');
            document.getElementById('customerDateFromText').textContent = toDisplay(draftFrom);
            document.getElementById('customerDateToText').textContent = toDisplay(draftTo);
            document.getElementById('customerDateApply').disabled = !draftFrom || !draftTo;
        }

        document.querySelectorAll('.customer-date-trigger').forEach(trigger => {
            trigger.addEventListener('click', function(event) {
                event.preventDefault();
                event.stopPropagation();
                const group = this.closest('.customer-date-filter');
                const key = group?.dataset.dateKey;
                const mode = this.dataset.dateMode;
                if (!key || !configs[key]) return;

                const alreadyOpen = activeKey === key && activeMode === mode &&
                    (mode === 'quick' ? quickPopup.classList.contains('open') : calendarPopup.classList.contains('open'));
                if (alreadyOpen) {
                    closePopups();
                    return;
                }

                closePopups();
                activeKey = key;
                activeMode = mode;
                renderGroup(key, mode);

                if (mode === 'quick') {
                    renderQuick(key);
                    positionPopup(quickPopup,this,710);
                } else {
                    const state = states[key];
                    const today = new Date();
                    today.setHours(0,0,0,0);
                    draftFrom = parseIso(state.from) || cloneDate(today);
                    draftTo = parseIso(state.to) || cloneDate(today);
                    visibleMonth = new Date(draftFrom.getFullYear(),draftFrom.getMonth(),1);
                    renderCalendar();
                    positionPopup(calendarPopup,this,610);
                }
            });
        });

        quickPopup.addEventListener('click', function(event) {
            event.stopPropagation();
            const button = event.target.closest('[data-preset]');
            if (!button || !activeKey) return;
            const preset = button.dataset.preset;
            const label = button.textContent.trim();
            const range = presetRange(preset);
            applyRange(activeKey,'quick',preset,label,range[0],range[1]);
            closePopups();
        });

        calendarPopup.addEventListener('click', function(event) {
            event.stopPropagation();
            const move = event.target.closest('[data-move]');
            if (move) {
                visibleMonth = new Date(visibleMonth.getFullYear(),visibleMonth.getMonth()+Number(move.dataset.move),1);
                renderCalendar();
                return;
            }
            const day = event.target.closest('[data-date]');
            if (!day) return;
            const selected = parseIso(day.dataset.date);
            if (!draftFrom || (draftFrom && draftTo)) {
                draftFrom = selected;
                draftTo = null;
            } else if (selected.getTime() < draftFrom.getTime()) {
                draftTo = draftFrom;
                draftFrom = selected;
            } else {
                draftTo = selected;
            }
            renderCalendar();
        });

        document.getElementById('customerDateToday').addEventListener('click', function(event) {
            event.stopPropagation();
            const today = new Date();
            today.setHours(0,0,0,0);
            draftFrom = cloneDate(today);
            draftTo = cloneDate(today);
            visibleMonth = new Date(today.getFullYear(),today.getMonth(),1);
            renderCalendar();
        });
        document.getElementById('customerDateCancel').addEventListener('click', function(event) {
            event.stopPropagation();
            closePopups();
        });
        document.getElementById('customerDateApply').addEventListener('click', function(event) {
            event.stopPropagation();
            if (!activeKey || !draftFrom || !draftTo) return;
            applyRange(activeKey,'custom','custom','Toàn thời gian',draftFrom,draftTo);
            closePopups();
        });
        document.addEventListener('click', function(event) {
            if (!quickPopup.contains(event.target) && !calendarPopup.contains(event.target) &&
                !event.target.closest('.customer-date-trigger')) closePopups();
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closePopups();
        });
        window.addEventListener('resize', closePopups);
        renderAllGroups();
    })();
    // ===== CUSTOMER_KIOT_TIME_FILTER_V2_END =====


    document.getElementById('filterCreator')?.addEventListener('change', function () {
        filterState.created_by = this.value;
        filterState.page = 1;
        loadCustomers();
    });

    document.getElementById('filterProvince')?.addEventListener('change', function () {
        filterState.province = this.value;
        filterState.page = 1;
        loadCustomers();
    });

    async function loadCustomers() {
        const params = new URLSearchParams();
        if (filterState.keyword)       params.set('keyword', filterState.keyword);
        if (filterState.gender)        params.set('gender', filterState.gender);
        if (filterState.status)        params.set('status', filterState.status);
        if (filterState.customer_group) params.set('customer_group', filterState.customer_group);
       if (filterState.customer_type) params.set('customer_type', filterState.customer_type);
        if (filterState.created_from) params.set('created_from', filterState.created_from);
        if (filterState.created_to)   params.set('created_to', filterState.created_to);
        if (filterState.birthday_from) params.set('birthday_from', filterState.birthday_from);
        if (filterState.birthday_to)   params.set('birthday_to', filterState.birthday_to);
        if (filterState.transaction_from) params.set('transaction_from', filterState.transaction_from);
        if (filterState.transaction_to)   params.set('transaction_to', filterState.transaction_to);
        if (filterState.sale_from) params.set('sale_from', filterState.sale_from);
        if (filterState.sale_to)   params.set('sale_to', filterState.sale_to);
        if (filterState.province)      params.set('province', filterState.province);
        if (filterState.created_by)    params.set('created_by', filterState.created_by);
        if (filterState.page > 1)      params.set('page', filterState.page);
        const tbody = document.querySelector('.customer-table tbody');
        if (tbody) tbody.style.opacity = '0.5';

        try {
            const res = await fetch('' + __apple_cfg_admin_customers_index_blade_php_1.e0 + '?' + params.toString(), {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await res.json();
            if (!data.success) return;

            // Cập nhật total
            const totalEl = document.querySelector('.total-text strong');
            if (totalEl) totalEl.textContent = data.total;

            if (!tbody) return;

            if (!data.customers.length) {
                tbody.innerHTML = `<tr><td colspan="7">
                    <div class="empty-state">
                        <div>👥</div>
                        <h3>Không tìm thấy khách hàng</h3>
                        <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
                    </div>
                </td></tr>`;
                return;
            }

            tbody.innerHTML = `
                <tr class="summary-row">
                    <td></td><td></td><td></td><td></td>
                    <td class="text-right font-bold">0</td>
                    <td class="text-right font-bold">0</td>
                    <td class="text-right font-bold">0</td>
                </tr>
                ${data.customers.map(c => `
                <tr class="customer-row" data-id="${c.id}" onclick="toggleCustomerDetail(${c.id})">
                    <td class="text-center">
                        <input type="checkbox" class="customer-row-check" onclick="event.stopPropagation()">
                    </td>
                    <td class="code-col">${c.code || '---'}</td>
                    <td>
                        <div class="customer-name-cell">
                            <div class="customer-avatar">
                                ${c.avatar_url
                                    ? `<img src="${c.avatar_url}" alt="${c.name}">`
                                    : (c.name || 'K').charAt(0).toUpperCase()
                                }
                            </div>
                            <div><div class="customer-name">${c.name || ''}</div></div>
                        </div>
                    </td>
                    <td>${c.phone || '---'}</td>
                    <td class="text-right">0</td>
                    <td class="text-right">0</td>
                    <td class="text-right">0</td>
                </tr>`).join('')}
            `;

        } catch (e) {
            console.error('Lỗi load khách hàng:', e);
        } finally {
            if (tbody) tbody.style.opacity = '1';
        }
    }
})();


    // ===== Tạo nhóm khách hàng nhanh =====
function openCustomerGroupModal() {
    document.getElementById('customerGroupModal').classList.remove('hidden');
    document.getElementById('customerGroupNameInput').value = '';
    setTimeout(() => document.getElementById('customerGroupNameInput').focus(), 50);
}

function closeCustomerGroupModal() {
    document.getElementById('customerGroupModal').classList.add('hidden');
}

async function saveCustomerGroup() {
    const input = document.getElementById('customerGroupNameInput');
    const name = input.value.trim();
    if (!name) { input.focus(); return; }

    const btn = document.getElementById('saveCustomerGroupBtn');
    btn.disabled = true;
    btn.textContent = 'Đang lưu...';

    // Lưu vào select nhóm KH
    const select = document.querySelector('.customer-filter select.filter-input');
    if (select) {
        const option = document.createElement('option');
        option.value = name;
        option.textContent = name;
        select.appendChild(option);
    }

    // Lưu vào select trong modal tạo/sửa KH
    document.querySelectorAll('select[name="customer_group"]').forEach(sel => {
        const exists = Array.from(sel.options).find(o => o.value === name);
        if (!exists) {
            const opt = document.createElement('option');
            opt.value = name;
            opt.textContent = name;
            sel.appendChild(opt);
        }
        sel.value = name;
    });

    closeCustomerGroupModal();
    showCustomerFloatingToast('Đã thêm nhóm: ' + name);

    btn.disabled = false;
    btn.textContent = 'Lưu';
}

   function custInjectCss() {
            if (document.getElementById('cust-subtab-css')) return;
            const s = document.createElement('style');
            s.id = 'cust-subtab-css';
            s.textContent =
                '.customer-pane.hidden{display:none;}' +
                '.cust-sub-table{width:100%;border-collapse:collapse;font-size:13px;}' +
                '.cust-sub-table th{text-align:left;padding:8px 10px;background:var(--app-soft,#f1f5f9);color:#0f172a;font-weight:700;border-bottom:1px solid var(--app-border,#e2e8f0);white-space:nowrap;}' +
                '.cust-sub-table td{padding:8px 10px;border-bottom:1px solid #edf2f7;}' +
                '.cust-sub-table .text-right{text-align:right;}' +
                '.cust-empty{text-align:center;color:#94a3b8;padding:32px 12px;font-size:14px;line-height:1.8;}' +
                '.cust-tab-loading{text-align:center;color:#94a3b8;padding:24px;font-size:13px;}';
            document.head.appendChild(s);
        }

        function escapeCustHtml(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
            });
        }

        function formatCustMoney(n) {
            return Number(n || 0).toLocaleString('vi-VN');
        }

        function switchCustomerDetailTab(btn, customerId, tab) {
            custInjectCss();
            const box = btn.closest('.customer-detail-box');
            if (!box) return;
            box.querySelectorAll('.detail-tabs button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            box.querySelectorAll('.customer-pane').forEach(function (p) {
              p.style.display = (p.getAttribute('data-pane') === tab) ? '' : 'none';
            });
            if (tab === 'addr') loadCustomerAddresses(customerId);
            if (tab === 'debt') loadCustomerDebts(customerId);
        }

        async function loadCustomerAddresses(customerId) {
            const wrap = document.getElementById('custAddrWrap-' + customerId);
            if (!wrap) return;
            wrap.innerHTML = '<div class="cust-tab-loading">Đang tải...</div>';
            try {
                const res = await fetch('/admin/customers/' + customerId + '/addresses', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                const list = (data && data.addresses) ? data.addresses : [];
                if (!list.length) {
                    wrap.innerHTML = '<div class="cust-empty">📭<br>Không tìm thấy kết quả phù hợp</div>';
                    return;
                }
                let html = '<table class="cust-sub-table"><thead><tr>'
                    + '<th>Tên địa chỉ</th><th>Tên người nhận</th><th>Số điện thoại</th><th>Địa chỉ nhận</th><th>Ngày tạo</th>'
                    + '</tr></thead><tbody>';
                list.forEach(function (a) {
                    html += '<tr>'
                        + '<td>' + escapeCustHtml(a.label) + '</td>'
                        + '<td>' + escapeCustHtml(a.receiver_name) + '</td>'
                        + '<td>' + escapeCustHtml(a.phone) + '</td>'
                        + '<td>' + escapeCustHtml(a.address) + '</td>'
                        + '<td>' + escapeCustHtml(a.created_at) + '</td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
                wrap.innerHTML = html;
            } catch (e) {
                wrap.innerHTML = '<div class="cust-empty">Không tải được dữ liệu.</div>';
            }
        }

        async function loadCustomerDebts(customerId) {
            const wrap = document.getElementById('custDebtWrap-' + customerId);
            if (!wrap) return;
            wrap.innerHTML = '<div class="cust-tab-loading">Đang tải...</div>';
            try {
                const res = await fetch('/admin/customers/' + customerId + '/debts', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                const list = (data && data.transactions) ? data.transactions : [];
                if (!list.length) {
                    wrap.innerHTML = '<div class="cust-empty">📭<br>Không tìm thấy kết quả phù hợp</div>';
                    return;
                }
                let html = '<table class="cust-sub-table"><thead><tr>'
                    + '<th>Mã phiếu</th><th>Thời gian</th><th>Loại</th><th class="text-right">Giá trị</th><th class="text-right">Dư nợ khách hàng</th>'
                    + '</tr></thead><tbody>';
                list.forEach(function (t) {
                    html += '<tr>'
                        + '<td>' + escapeCustHtml(t.code) + '</td>'
                        + '<td>' + escapeCustHtml(t.time) + '</td>'
                        + '<td>' + escapeCustHtml(t.type) + '</td>'
                        + '<td class="text-right">' + formatCustMoney(t.value) + '</td>'
                        + '<td class="text-right">' + formatCustMoney(t.debt) + '</td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
                wrap.innerHTML = html;
            } catch (e) {
                wrap.innerHTML = '<div class="cust-empty">Không tải được dữ liệu.</div>';
            }
        }

        function openCustomerAddrModal(customerId) {
            window._custAddrCurrentId = customerId;
            document.getElementById('custAddrLabel').value = '';
            document.getElementById('custAddrReceiver').value = '';
            document.getElementById('custAddrPhone').value = '';
            document.getElementById('custAddrAddress').value = '';
            document.getElementById('customerAddrModal').classList.remove('hidden');
        }

        function closeCustomerAddrModal() {
            document.getElementById('customerAddrModal').classList.add('hidden');
        }

        async function saveCustomerAddr() {
            if (!window._custAddrCurrentId) return;
            const btn = document.getElementById('saveCustAddrBtn');
            btn.disabled = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value || '';
            try {
                const res = await fetch('/admin/customers/' + window._custAddrCurrentId + '/addresses', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        label: document.getElementById('custAddrLabel').value.trim(),
                        receiver_name: document.getElementById('custAddrReceiver').value.trim(),
                        phone: document.getElementById('custAddrPhone').value.trim(),
                        address: document.getElementById('custAddrAddress').value.trim()
                    })
                });
                const data = await res.json().catch(function () { return {}; });
                if (!res.ok || !data.success) {
                    if (typeof showCustomerFloatingToast === 'function') showCustomerFloatingToast(data.message || 'Không lưu được địa chỉ.');
                    return;
                }
                closeCustomerAddrModal();
                if (typeof showCustomerFloatingToast === 'function') showCustomerFloatingToast('Đã thêm địa chỉ.');
                loadCustomerAddresses(window._custAddrCurrentId);
            } catch (e) {
                if (typeof showCustomerFloatingToast === 'function') showCustomerFloatingToast('Lỗi kết nối.');
            } finally {
                btn.disabled = false;
            }
        }

        async function toggleCustomerStatus(btn) {
            const id = btn.dataset.id;
            const isActive = btn.dataset.status === '1';

           const _ok = await appConfirm(isActive
                ? 'Bạn có chắc chắn muốn ngừng hoạt động khách hàng này? Thông tin và giao dịch của khách hàng này vẫn sẽ được giữ.'
                : 'Kích hoạt lại khách hàng này?');
            if (!_ok) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value || '';

            btn.disabled = true;
            try {
                const res = await fetch('/admin/customers/' + id + '/toggle-status', {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await res.json();
                if (!data.success) { alert(data.message || 'Không cập nhật được.'); return; }

                btn.dataset.status = data.status ? '1' : '0';
                btn.innerHTML = data.status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại';

                const statusText = document.querySelector('.customer-status-' + id);
                if (statusText) statusText.textContent = data.status ? 'Đang hoạt động' : 'Ngừng hoạt động';

                if (typeof showCustomerFloatingToast === 'function') {
                    showCustomerFloatingToast(data.message);
                } else {
                    alert(data.message);
                }
            } catch (e) {
                alert('Lỗi kết nối. Vui lòng thử lại.');
            } finally {
                btn.disabled = false;
            }
        }
