// Tách thủ công từ resources/views/admin/cash-flow/index.blade.php - script 1
const __apple_cfg_admin_cash_flow_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/cash-flow/index.blade.php#1', error);
        return {};
    }
})();

(() => {
    const $ = s => document.querySelector(s);
    const $$ = s => [...document.querySelectorAll(s)];
    const urls = {
        data: __apple_cfg_admin_cash_flow_index_blade_php_1.e0,
        store: __apple_cfg_admin_cash_flow_index_blade_php_1.e1,
        parties: __apple_cfg_admin_cash_flow_index_blade_php_1.e2,
        storeParty: __apple_cfg_admin_cash_flow_index_blade_php_1.e3,
        export: __apple_cfg_admin_cash_flow_index_blade_php_1.e4,
        update: __apple_cfg_admin_cash_flow_index_blade_php_1.e7,
        cancel: __apple_cfg_admin_cash_flow_index_blade_php_1.e8,
        print: __apple_cfg_admin_cash_flow_index_blade_php_1.e9,
    };
    const categories = __apple_cfg_admin_cash_flow_index_blade_php_1.e5;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || __apple_cfg_admin_cash_flow_index_blade_php_1.e6;

    const state = {
        page: 1,
        perPage: 15,
        preset: 'this_month',
        from: '',
        to: '',
        accounting: 'all',
        currentDirection: 'receipt',
        selectedParty: null,
        calendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
        selectedStart: new Date(),
        selectedEnd: new Date(),
        pickingStart: false,
        timer: null,
        formDateTime: new Date(),
        formCalendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
        rows: new Map(),
        expandedId: null,
        tableScrollTop: 0,
        editingId: null,
        cancelId: null,
        printId: null,
    };

    const money = value => new Intl.NumberFormat('vi-VN').format(Number(value || 0));
    const ymd = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    const dmy = d => `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`;
    const esc = value => String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch]));
    const iconStar = '<svg class="cf-icon star" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.5 14 3 9.6l6.2-.9L12 3z"></path></svg>';
    const iconTrash = '<svg class="cf-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5M14 11v5"></path></svg>';
    const iconEdit = '<svg class="cf-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path></svg>';
    const iconPrint = '<svg class="cf-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V2h12v7"></path><rect x="6" y="14" width="12" height="8" rx="1"></rect><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><path d="M18 12h.01"></path></svg>';
    const iconMapPin = '<svg class="cf-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2"></circle></svg>';
    const iconNote = '<svg class="cf-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path></svg>';
    const routeFor = (template, id) => String(template || '').replace('__ID__', encodeURIComponent(id));
    const directionLabel = direction => direction === 'receipt' ? 'Phiếu thu' : 'Phiếu chi';
    const fundLabel = fund => ({cash:'Tiền mặt', bank:'Ngân hàng', ewallet:'Ví điện tử'}[fund] || fund || '—');
    const partyTypeLabel = type => ({customer:'Khách hàng', supplier:'Nhà cung cấp', employee:'Nhân viên', other:'Khác'}[type] || 'Khác');
    const statusLabel = status => status === 'cancelled' ? 'Đã hủy' : 'Đã thanh toán';

    function toast(message) {
        const el = $('#cfToast');
        el.textContent = message;
        el.classList.add('show');
        setTimeout(() => el.classList.remove('show'), 2500);
    }

    function setLoading(show) {
        $('#cfOverlay').classList.toggle('show', show);
    }

    function selectedValues(selector) {
        return $$(selector + ':checked').map(input => input.value);
    }

    function params() {
        const p = new URLSearchParams({
            page: state.page,
            per_page: state.perPage,
            fund_type: $('input[name="cf_fund"]:checked').value,
            preset: state.preset,
            accounting: state.accounting,
            search: $('#cfSearch').value.trim(),
            category_id: $('#cfCategory').value,
            creator_id: $('#cfCreator').value,
            employee_id: $('#cfEmployee').value,
            party_type: $('#cfPartyType').value,
            party_keyword: $('#cfPartyKeyword').value.trim(),
            party_phone: $('#cfPartyPhone').value.trim(),
            directions: selectedValues('.cf-dir').join(','),
            statuses: selectedValues('.cf-status').join(','),
            debt_statuses: selectedValues('.cf-debt').join(','),
        });
        if (state.preset === 'custom') {
            p.set('from', state.from);
            p.set('to', state.to);
        }
        return p;
    }

    async function loadData() {
        setLoading(true);
        try {
            const response = await fetch(urls.data + '?' + params().toString(), {
                headers: {'Accept':'application/json'}
            });
            if (!response.ok) throw new Error('Không tải được dữ liệu sổ quỹ.');
            const data = await response.json();
            renderData(data);
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    }

    function detailHtml(row) {
        const isReceipt = row.direction === 'receipt';
        const cancelButton = row.can_cancel
            ? `<button class="cf-detail-link danger" type="button" data-cancel-flow="${row.id}">${iconTrash}<span>Hủy</span></button>`
            : '';
        const editButton = row.can_edit
            ? `<button class="cf-btn solid cf-action-button" type="button" data-edit-flow="${row.id}">${iconEdit}<span>Chỉnh sửa</span></button>`
            : '';

        return `
            <tr class="cf-detail-row${state.expandedId === row.id ? ' show' : ''}" data-detail-id="${row.id}">
                <td colspan="7">
                    <div class="cf-detail-panel">
                        <div class="cf-detail-tab">Thông tin</div>
                        <div class="cf-detail-head">
                            <div class="cf-detail-title-wrap">
                                <strong>${directionLabel(row.direction)} ${esc(row.code)}</strong>
                                <span class="cf-status-badge ${esc(row.status)}">${statusLabel(row.status)}</span>
                                ${row.accounting ? '<span class="cf-accounting-badge">Có hạch toán</span>' : '<span class="cf-accounting-badge muted">Không hạch toán</span>'}
                            </div>
                            <span class="cf-branch-label">${iconMapPin}<span>Chi nhánh trung tâm</span></span>
                        </div>
                        <div class="cf-detail-meta">
                            <span>Người tạo: <b>${esc(row.creator_name || '—')}</b></span>
                            <span>${isReceipt ? 'Người thu' : 'Người chi'}: <b>${esc(row.employee_name || '—')}</b></span>
                            <span>Thời gian: <b>${esc(row.occurred_at)}</b></span>
                        </div>
                        <div class="cf-detail-grid">
                            <div><span>Số tiền</span><strong>${money(row.amount)}</strong></div>
                            <div><span>${isReceipt ? 'Loại thu' : 'Loại chi'}</span><strong>${esc(row.category_name)}</strong></div>
                            <div><span>${isReceipt ? 'Đối tượng nộp' : 'Đối tượng nhận'}</span><strong>${partyTypeLabel(row.party_type)}</strong></div>
                            <div><span>Phương thức thanh toán</span><strong>${fundLabel(row.fund_type)}</strong></div>
                        </div>
                        <div class="cf-detail-party">
                            <span>${isReceipt ? 'Người nộp' : 'Người nhận'}</span>
                            <strong>${esc(row.party_name || 'Khác')}${row.party_phone ? ' - ' + esc(row.party_phone) : ''}</strong>
                        </div>
                        <div class="cf-detail-note">${iconNote}<span>Ghi chú: ${esc(row.note || 'Không có')}</span></div>
                        <div class="cf-detail-actions">
                            <div>${cancelButton}</div>
                            <div class="cf-detail-actions-right">
                                ${editButton}
                                <button class="cf-btn cf-action-button" type="button" data-print-flow="${row.id}">${iconPrint}<span>In</span></button>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        `;
    }

    function renderData(data) {
        $('#cfOpening').textContent = money(data.summary.opening);
        $('#cfReceipt').textContent = money(data.summary.receipt);
        $('#cfPayment').textContent = '-' + money(data.summary.payment);
        $('#cfBalance').textContent = money(data.summary.balance);

        state.rows = new Map(data.rows.map(row => [Number(row.id), row]));
        if (state.expandedId !== null && !state.rows.has(Number(state.expandedId))) {
            state.expandedId = null;
        }

        const body = $('#cfTableBody');
        if (!data.rows.length) {
            body.innerHTML = '<tr><td class="cf-empty" colspan="7">Không có dữ liệu phù hợp</td></tr>';
        } else {
            body.innerHTML = data.rows.map(row => `
                <tr class="cf-data-row${state.expandedId === row.id ? ' active' : ''}" data-row-id="${row.id}">
                    <td><input class="cf-row-check" type="checkbox" value="${row.id}"></td>
                    <td>${iconStar}</td>
                    <td><button class="cf-code cf-code-button" type="button" data-toggle-flow="${row.id}">${esc(row.code)}</button></td>
                    <td>${esc(row.occurred_at)}</td>
                    <td>${esc(row.category_name)}</td>
                    <td>${esc(row.party_name)}</td>
                    <td class="cf-value ${row.direction}">${money(row.signed_amount)}</td>
                </tr>
                ${detailHtml(row)}
            `).join('');
        }

        state.page = data.pagination.page;
        $('#cfPageLabel').textContent = data.pagination.page;
        $('#cfPrev').disabled = data.pagination.page <= 1;
        $('#cfNext').disabled = data.pagination.page >= data.pagination.last_page;
        $('#cfCountLabel').textContent = `${data.pagination.from}-${data.pagination.to} trong ${data.pagination.total} phiếu thu chi`;
        syncDetailMode(false);
    }

    function syncDetailMode() {
        const wrap = $('.cf-table-wrap');
        const card = $('.cf-card');
        const isOpen = state.expandedId !== null;

        wrap?.classList.toggle('cf-detail-mode', isOpen);
        card?.classList.toggle('cf-detail-card-open', isOpen);

        if (!wrap) return;

        if (isOpen) {
            wrap.scrollTop = 0;
        } else {
            requestAnimationFrame(() => {
                wrap.scrollTop = Number(state.tableScrollTop || 0);
            });
        }
    }

    function toggleDetail(id) {
        const numericId = Number(id);
        const wrap = $('.cf-table-wrap');
        const isOpening = state.expandedId !== numericId;

        if (isOpening && wrap) {
            state.tableScrollTop = wrap.scrollTop;
        }

        state.expandedId = isOpening ? numericId : null;

        $$('#cfTableBody .cf-data-row').forEach(row => {
            row.classList.toggle('active', Number(row.dataset.rowId) === state.expandedId);
        });
        $$('#cfTableBody .cf-detail-row').forEach(row => {
            row.classList.toggle('show', Number(row.dataset.detailId) === state.expandedId);
        });

        syncDetailMode(isOpening);
    }

    function debounceLoad() {
        clearTimeout(state.timer);
        state.timer = setTimeout(() => {
            state.page = 1;
            loadData();
        }, 350);
    }

    function positionPopup(pop, anchor, width) {
        const rect = anchor.getBoundingClientRect();
        pop.style.width = width + 'px';
        let left = rect.right + 10;
        if (left + width > window.innerWidth - 15) left = window.innerWidth - width - 15;
        let top = rect.top;
        if (top + pop.offsetHeight > window.innerHeight - 15) top = Math.max(15, window.innerHeight - pop.offsetHeight - 15);
        pop.style.left = left + 'px';
        pop.style.top = top + 'px';
    }

    function closePopups() {
        $$('.cf-pop').forEach(pop => pop.classList.remove('show'));
    }

    $('#cfPresetBtn').addEventListener('click', event => {
        closePopups();
        const pop = $('#cfPresetPop');
        pop.classList.add('show');
        positionPopup(pop, event.currentTarget, 630);
    });

    $('#cfCustomBtn').addEventListener('click', event => {
        closePopups();
        if (state.from && state.to) {
            state.selectedStart = new Date(state.from + 'T00:00:00');
            state.selectedEnd = new Date(state.to + 'T00:00:00');
        } else {
            state.selectedStart = new Date();
            state.selectedEnd = new Date();
        }
        state.calendarMonth = new Date(state.selectedStart.getFullYear(), state.selectedStart.getMonth(), 1);
        state.pickingStart = false;
        renderCalendars();
        const pop = $('#cfRangePop');
        pop.classList.add('show');
        positionPopup(pop, event.currentTarget, 530);
    });

    $('#cfPresetPop').addEventListener('click', event => {
        const button = event.target.closest('[data-preset]');
        if (!button) return;
        const labels = {
            today:'Hôm nay', yesterday:'Hôm qua', this_week:'Tuần này',
            last_week:'Tuần trước', last_7_days:'7 ngày qua',
            this_month:'Tháng này', last_month:'Tháng trước', last_30_days:'30 ngày qua',
            this_quarter:'Quý này', last_quarter:'Quý trước',
            this_year:'Năm nay', last_year:'Năm trước', all:'Toàn thời gian'
        };
        state.preset = button.dataset.preset;
        state.from = state.to = '';
        $('#cfPresetBtn span:first-child').textContent = labels[state.preset];
        $('input[name="cf_time_mode"][value="preset"]').checked = true;
        $$('#cfPresetPop [data-preset]').forEach(x => x.classList.toggle('active', x === button));
        closePopups();
        state.page = 1;
        loadData();
    });

    function renderMonth(container, title, month) {
        container.innerHTML = '';
        title.textContent = `Tháng ${month.getMonth()+1} ${month.getFullYear()}`;
        const first = new Date(month.getFullYear(), month.getMonth(), 1);
        const offset = (first.getDay()+6)%7;
        const start = new Date(month.getFullYear(), month.getMonth(), 1-offset);

        for (let i=0;i<42;i++) {
            const date = new Date(start.getFullYear(), start.getMonth(), start.getDate()+i);
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cf-day';
            button.textContent = date.getDate();
            if (date.getMonth() !== month.getMonth()) button.classList.add('muted');

            const time = new Date(date.getFullYear(),date.getMonth(),date.getDate()).getTime();
            const startTime = state.selectedStart ? new Date(state.selectedStart.getFullYear(),state.selectedStart.getMonth(),state.selectedStart.getDate()).getTime() : null;
            const endTime = state.selectedEnd ? new Date(state.selectedEnd.getFullYear(),state.selectedEnd.getMonth(),state.selectedEnd.getDate()).getTime() : null;
            if (time === startTime || time === endTime) button.classList.add('selected');
            else if (startTime !== null && endTime !== null && time > startTime && time < endTime) button.classList.add('range');

            button.addEventListener('click', event => {
                event.stopPropagation();
                const clicked = new Date(date.getFullYear(),date.getMonth(),date.getDate());
                if (!state.pickingStart || (state.selectedStart && state.selectedEnd)) {
                    state.selectedStart = clicked;
                    state.selectedEnd = null;
                    state.pickingStart = true;
                } else {
                    if (clicked < state.selectedStart) {
                        state.selectedEnd = new Date(state.selectedStart);
                        state.selectedStart = clicked;
                    } else {
                        state.selectedEnd = clicked;
                    }
                    state.pickingStart = false;
                }
                renderCalendars();
            });
            container.appendChild(button);
        }
    }

    function renderCalendars() {
        const m1 = new Date(state.calendarMonth);
        const m2 = new Date(m1.getFullYear(),m1.getMonth()+1,1);
        renderMonth($('#cfCalDays1'),$('#cfCalTitle1'),m1);
        renderMonth($('#cfCalDays2'),$('#cfCalTitle2'),m2);
        $('#cfRangeHead').innerHTML = `Từ ngày: <strong>${state.selectedStart ? dmy(state.selectedStart) : '--'}</strong> - Đến ngày: <strong>${state.selectedEnd ? dmy(state.selectedEnd) : '--'}</strong>`;
    }

    $('[data-prev]').addEventListener('click', () => {
        state.calendarMonth = new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()-1,1);
        renderCalendars();
    });
    $('[data-next]').addEventListener('click', () => {
        state.calendarMonth = new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()+1,1);
        renderCalendars();
    });
    $('#cfTodayBtn').addEventListener('click', () => {
        state.selectedStart = new Date();
        state.selectedEnd = new Date();
        state.calendarMonth = new Date(state.selectedStart.getFullYear(),state.selectedStart.getMonth(),1);
        state.pickingStart = false;
        renderCalendars();
    });
    $('#cfRangeCancel').addEventListener('click', closePopups);
    $('#cfRangeApply').addEventListener('click', () => {
        if (!state.selectedStart) return;
        if (!state.selectedEnd) state.selectedEnd = new Date(state.selectedStart);
        state.from = ymd(state.selectedStart);
        state.to = ymd(state.selectedEnd);
        state.preset = 'custom';
        $('#cfCustomBtn span:first-child').textContent = `${dmy(state.selectedStart)} - ${dmy(state.selectedEnd)}`;
        $('input[name="cf_time_mode"][value="custom"]').checked = true;
        closePopups();
        state.page = 1;
        loadData();
    });


    const pad2 = value => String(value).padStart(2, '0');

    function formatOccurredAtDisplay(date) {
        return `${pad2(date.getDate())}/${pad2(date.getMonth() + 1)}/${date.getFullYear()} ${pad2(date.getHours())}:${pad2(date.getMinutes())}`;
    }

    function formatOccurredAtValue(date) {
        return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}T${pad2(date.getHours())}:${pad2(date.getMinutes())}`;
    }

    function syncOccurredAt() {
        $('#cfOccurredAtDisplay').value = formatOccurredAtDisplay(state.formDateTime);
        $('#cfOccurredAt').value = formatOccurredAtValue(state.formDateTime);
    }

    function closeFormDateTimePopups() {
        $('#cfFormDatePop').classList.remove('show');
        $('#cfFormTimePop').classList.remove('show');
        $('#cfDateBtn').classList.remove('active');
        $('#cfTimeBtn').classList.remove('active');
    }

    function positionFormPopup(pop, anchor, width) {
        pop.style.width = width + 'px';
        const rect = anchor.getBoundingClientRect();
        let left = rect.right - width;
        left = Math.max(12, Math.min(left, window.innerWidth - width - 12));

        pop.classList.add('show');
        const height = pop.offsetHeight;
        let top = rect.bottom + 6;

        if (top + height > window.innerHeight - 12) {
            top = Math.max(12, rect.top - height - 6);
        }

        pop.style.left = left + 'px';
        pop.style.top = top + 'px';
    }

    function sameDate(a, b) {
        return a.getFullYear() === b.getFullYear()
            && a.getMonth() === b.getMonth()
            && a.getDate() === b.getDate();
    }

    function renderFormCalendar() {
        const month = state.formCalendarMonth;
        $('#cfFormDateTitle').textContent = `Tháng ${month.getMonth() + 1} ${month.getFullYear()}`;

        const container = $('#cfFormDateDays');
        container.innerHTML = '';

        const first = new Date(month.getFullYear(), month.getMonth(), 1);
        const offset = (first.getDay() + 6) % 7;
        const start = new Date(month.getFullYear(), month.getMonth(), 1 - offset);
        const today = new Date();

        for (let index = 0; index < 42; index++) {
            const date = new Date(
                start.getFullYear(),
                start.getMonth(),
                start.getDate() + index
            );

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cf-form-day';
            button.textContent = date.getDate();

            if (date.getMonth() !== month.getMonth()) {
                button.classList.add('muted');
            }

            if (sameDate(date, today)) {
                button.classList.add('today');
            }

            if (sameDate(date, state.formDateTime)) {
                button.classList.add('selected');
            }

            button.addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();

                state.formDateTime.setFullYear(
                    date.getFullYear(),
                    date.getMonth(),
                    date.getDate()
                );

                state.formCalendarMonth = new Date(
                    date.getFullYear(),
                    date.getMonth(),
                    1
                );

                syncOccurredAt();
                closeFormDateTimePopups();
            });

            container.appendChild(button);
        }
    }

    function renderFormTimes() {
        const container = $('#cfFormTimePop');
        container.innerHTML = '';

        for (let hour = 0; hour < 24; hour++) {
            for (const minute of [0, 30]) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'cf-form-time-item';
                button.textContent = `${pad2(hour)}:${pad2(minute)}`;

                if (
                    state.formDateTime.getHours() === hour
                    && state.formDateTime.getMinutes() === minute
                ) {
                    button.classList.add('selected');
                }

                button.addEventListener('click', event => {
                    event.preventDefault();
                    event.stopPropagation();

                    state.formDateTime.setHours(hour, minute, 0, 0);
                    syncOccurredAt();
                    closeFormDateTimePopups();
                });

                container.appendChild(button);
            }
        }
    }

    $('#cfDateBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const wasOpen = $('#cfFormDatePop').classList.contains('show');
        closeFormDateTimePopups();

        if (wasOpen) return;

        state.formCalendarMonth = new Date(
            state.formDateTime.getFullYear(),
            state.formDateTime.getMonth(),
            1
        );

        renderFormCalendar();
        $('#cfDateBtn').classList.add('active');
        positionFormPopup($('#cfFormDatePop'), event.currentTarget, 320);
    });

    $('#cfTimeBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const wasOpen = $('#cfFormTimePop').classList.contains('show');
        closeFormDateTimePopups();

        if (wasOpen) return;

        renderFormTimes();
        $('#cfTimeBtn').classList.add('active');
        positionFormPopup($('#cfFormTimePop'), event.currentTarget, 168);

        const selected = $('#cfFormTimePop .selected');
        if (selected) {
            selected.scrollIntoView({block: 'center'});
        }
    });

    $('#cfFormDatePrev').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        state.formCalendarMonth = new Date(
            state.formCalendarMonth.getFullYear(),
            state.formCalendarMonth.getMonth() - 1,
            1
        );
        renderFormCalendar();
    });

    $('#cfFormDateNext').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        state.formCalendarMonth = new Date(
            state.formCalendarMonth.getFullYear(),
            state.formCalendarMonth.getMonth() + 1,
            1
        );
        renderFormCalendar();
    });

    $('#cfFormTodayBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const now = new Date();
        state.formDateTime.setFullYear(
            now.getFullYear(),
            now.getMonth(),
            now.getDate()
        );
        state.formCalendarMonth = new Date(
            now.getFullYear(),
            now.getMonth(),
            1
        );

        syncOccurredAt();
        closeFormDateTimePopups();
    });

    function parseOccurredAt(value) {
        const match = String(value || '').match(/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})/);
        if (!match) return new Date();
        return new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]), Number(match[4]), Number(match[5]), 0);
    }

    function openForm(direction, row = null) {
        state.currentDirection = direction;
        state.editingId = row ? Number(row.id) : null;
        state.selectedParty = null;
        $('#cfForm').reset();
        $('#cfAccounting').checked = true;
        $('#cfFormFund').value = $('input[name="cf_fund"]:checked').value === 'all' ? 'cash' : $('input[name="cf_fund"]:checked').value;
        state.formDateTime = row ? parseOccurredAt(row.occurred_at_value) : new Date();
        state.formCalendarMonth = new Date(
            state.formDateTime.getFullYear(),
            state.formDateTime.getMonth(),
            1
        );
        syncOccurredAt();

        const isReceipt = direction === 'receipt';
        $('#cfFormTitle').textContent = row
            ? (isReceipt ? 'Sửa phiếu thu tiền mặt' : 'Sửa phiếu chi tiền mặt')
            : (isReceipt ? 'Tạo phiếu thu tiền mặt' : 'Tạo phiếu chi tiền mặt');
        $('#cfCodeDisplay').value = row?.code || 'Tự động';
        $('#cfCategoryLabel').textContent = isReceipt ? 'Loại thu' : 'Loại chi';
        $('#cfUserLabel').textContent = isReceipt ? 'Người thu' : 'Người chi';
        $('#cfPartyTypeLabel').textContent = isReceipt ? 'Đối tượng nộp' : 'Đối tượng nhận';
        $('#cfPartyNameLabel').textContent = isReceipt ? 'Tên người nộp' : 'Tên người nhận';
        $('#cfFormPartySearch').placeholder = isReceipt ? 'Tìm người nộp' : 'Tìm người nhận';
        $('#cfPartyModalTitle').textContent = isReceipt ? 'Tạo người nộp' : 'Tạo người nhận';

        $('#cfFormCategory').innerHTML = '<option value="">Chọn loại ' + (isReceipt ? 'thu' : 'chi') + '</option>' +
            categories.filter(c => c.direction === direction || c.direction === 'both')
                .map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');

        if (row) {
            $('#cfFormCategory').value = row.category_id ?? '';
            $('#cfFormEmployee').value = row.employee_id ?? '';
            $('#cfFormPartyType').value = row.party_type || 'other';
            $('#cfFormPartySearch').value = row.party_name || '';
            $('#cfAmount').value = Number(row.amount || 0);
            $('#cfFormFund').value = row.fund_type || 'cash';
            $('#cfNote').value = row.note || '';
            $('#cfAccounting').checked = Boolean(row.accounting);
            state.selectedParty = {
                id: row.party_id || null,
                type: row.party_type || 'other',
                name: row.party_name || 'Khác',
                phone: row.party_phone || '',
            };
        } else {
            $('#cfFormPartyType').value = isReceipt ? 'customer' : 'supplier';
        }

        const editCancelButton = $('#cfEditCancel');
        if (editCancelButton) {
            editCancelButton.hidden = !row || row.status === 'cancelled';
        }

        $('#cfFormBackdrop').classList.add('show');
    }

    function closeForm() {
        $('#cfFormBackdrop').classList.remove('show');
        $('#cfPartyResults').classList.remove('show');
        closeFormDateTimePopups();
        state.editingId = null;
    }

    $('#cfReceiptBtn').addEventListener('click', () => openForm('receipt'));
    $('#cfPaymentBtn').addEventListener('click', () => openForm('payment'));
    $$('[data-close-form]').forEach(button => button.addEventListener('click', closeForm));

    let partyTimer;
    $('#cfFormPartySearch').addEventListener('input', function () {
        state.selectedParty = null;
        clearTimeout(partyTimer);
        partyTimer = setTimeout(() => searchParties(this.value.trim()), 250);
    });
    $('#cfFormPartyType').addEventListener('change', () => {
        state.selectedParty = null;
        $('#cfFormPartySearch').value = '';
        $('#cfPartyResults').classList.remove('show');
    });

    async function searchParties(q) {
        const p = new URLSearchParams({type:$('#cfFormPartyType').value,q});
        const response = await fetch(urls.parties + '?' + p.toString(), {headers:{'Accept':'application/json'}});
        const data = await response.json();
        const box = $('#cfPartyResults');
        box.innerHTML = data.items.length
            ? data.items.map(item => `<div class="cf-party-item" data-id="${item.id}" data-type="${item.type}" data-name="${esc(item.name)}" data-phone="${esc(item.phone || '')}">${esc(item.name)}<small>${esc(item.phone || '')}</small></div>`).join('')
            : '<div class="cf-party-item">Không tìm thấy</div>';
        box.classList.add('show');
        $$('#cfPartyResults [data-id]').forEach(item => item.addEventListener('click', () => {
            state.selectedParty = {
                id:Number(item.dataset.id),
                type:item.dataset.type,
                name:item.dataset.name,
                phone:item.dataset.phone,
            };
            $('#cfFormPartySearch').value = item.dataset.name;
            box.classList.remove('show');
        }));
    }

    $('#cfNewPartyLink').addEventListener('click', () => {
        $('#cfPartyForm').reset();
        $('#cfPartyBackdrop').classList.add('show');
    });
    $$('[data-close-party]').forEach(button => button.addEventListener('click', () => $('#cfPartyBackdrop').classList.remove('show')));

    $('#cfPartyForm').addEventListener('submit', async event => {
        event.preventDefault();
        setLoading(true);
        try {
            const response = await fetch(urls.storeParty, {
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body:JSON.stringify({
                    type:'other',
                    name:$('#cfNewPartyName').value.trim(),
                    phone:$('#cfNewPartyPhone').value.trim(),
                    address:$('#cfNewPartyAddress').value.trim(),
                    province:$('#cfNewPartyProvince').value.trim(),
                    ward:$('#cfNewPartyWard').value.trim(),
                    note:$('#cfNewPartyNote').value.trim(),
                })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Không thể tạo người nộp/nhận.');
            state.selectedParty = data.data;
            $('#cfFormPartyType').value = 'other';
            $('#cfFormPartySearch').value = data.data.name;
            $('#cfPartyBackdrop').classList.remove('show');
            toast(data.message);
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    });

    async function submitFlow(printAfter = false) {
        setLoading(true);
        try {
            const editingId = state.editingId;
            const payload = {
                direction:state.currentDirection,
                fund_type:$('#cfFormFund').value,
                category_id:$('#cfFormCategory').value,
                party_type:state.selectedParty?.type || $('#cfFormPartyType').value,
                party_id:state.selectedParty?.id || null,
                party_name:state.selectedParty?.name || $('#cfFormPartySearch').value.trim() || 'Khác',
                party_phone:state.selectedParty?.phone || '',
                amount:$('#cfAmount').value,
                occurred_at:$('#cfOccurredAt').value,
                employee_id:$('#cfFormEmployee').value || null,
                accounting:$('#cfAccounting').checked ? 1 : 0,
                debt_status:'no_debt',
                note:$('#cfNote').value.trim(),
            };
            const response = await fetch(editingId ? routeFor(urls.update, editingId) : urls.store, {
                method: editingId ? 'PUT' : 'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body:JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'Không thể lưu phiếu.');
            closeForm();
            toast(data.message);
            await loadData();
            if (printAfter && data.data?.id) {
                const printRow = state.rows.get(Number(data.data.id)) || {
                    id: Number(data.data.id),
                    code: data.data.code || '',
                    direction: state.currentDirection,
                    print_url: data.data.print_url || routeFor(urls.print, data.data.id),
                };
                openPrint(printRow);
            }
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    }

    $('#cfForm').addEventListener('submit', event => {
        event.preventDefault();
        submitFlow(false);
    });
    $('#cfSavePrint').addEventListener('click', () => submitFlow(true));

    function ensureDirectPrintFrame() {
        let frame = $('#cfDirectPrintFrame');

        if (!frame) {
            frame = document.createElement('iframe');
            frame.id = 'cfDirectPrintFrame';
            frame.className = 'cf-direct-print-frame';
            frame.setAttribute('aria-hidden', 'true');
            frame.setAttribute('tabindex', '-1');
            document.body.appendChild(frame);
        }

        return frame;
    }

    function openPrint(row) {
        if (!row) return;

        const baseUrl = row.print_url || routeFor(urls.print, row.id);
        const separator = String(baseUrl).includes('?') ? '&' : '?';
        const frame = ensureDirectPrintFrame();
        let printed = false;

        frame.onload = () => {
            if (printed || !frame.contentWindow || frame.src === 'about:blank') return;
            printed = true;

            window.setTimeout(() => {
                try {
                    frame.contentWindow.focus();
                    frame.contentWindow.print();
                } catch (error) {
                    toast('Không thể mở hộp thoại in.');
                } finally {
                    window.setTimeout(() => {
                        frame.onload = null;
                        frame.src = 'about:blank';
                    }, 800);
                }
            }, 120);
        };

        frame.src = `${baseUrl}${separator}embed=1&autoprint=0&_=${Date.now()}`;
    }

    function closePrint() {}

    function printCurrentFlow() {}

    function openCancel(row) {
        state.cancelId = Number(row.id);
        $('#cfCancelText').textContent = `Bạn chắc chắn muốn hủy phiếu ${row.code}?`;
        $('#cfCancelBackdrop').classList.add('show');
    }

    function closeCancel() {
        state.cancelId = null;
        $('#cfCancelBackdrop').classList.remove('show');
    }

    async function cancelFlow() {
        const row = state.rows.get(Number(state.cancelId));
        if (!row) return closeCancel();

        setLoading(true);
        try {
            const response = await fetch(routeFor(urls.cancel, row.id), {
                method:'POST',
                headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf},
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Không thể hủy phiếu.');
            closeCancel();
            state.expandedId = row.id;
            toast(data.message);
            await loadData();
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    }

    $('#cfTableBody').addEventListener('click', event => {
        const checkbox = event.target.closest('input[type="checkbox"]');
        if (checkbox) return;

        const collapseButton = event.target.closest('[data-collapse-flow]');
        if (collapseButton) {
            toggleDetail(collapseButton.dataset.collapseFlow);
            return;
        }


        const editButton = event.target.closest('[data-edit-flow]');
        if (editButton) {
            const row = state.rows.get(Number(editButton.dataset.editFlow));
            if (row?.can_edit) openForm(row.direction, row);
            return;
        }

        const cancelButton = event.target.closest('[data-cancel-flow]');
        if (cancelButton) {
            const row = state.rows.get(Number(cancelButton.dataset.cancelFlow));
            if (row?.can_cancel) openCancel(row);
            return;
        }

        const printButton = event.target.closest('[data-print-flow]');
        if (printButton) {
            const row = state.rows.get(Number(printButton.dataset.printFlow));
            if (row) openPrint(row);
            return;
        }

        const detailButton = event.target.closest('[data-toggle-flow]');
        const dataRow = event.target.closest('.cf-data-row');
        if (detailButton || dataRow) {
            toggleDetail(detailButton?.dataset.toggleFlow || dataRow?.dataset.rowId);
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;

        if ($('#cfCancelBackdrop')?.classList.contains('show')) {
            closeCancel();
            return;
        }

        if ($('#cfPartyBackdrop')?.classList.contains('show')) {
            $('#cfPartyBackdrop').classList.remove('show');
            return;
        }

        if ($('#cfFormBackdrop')?.classList.contains('show')) {
            closeForm();
            return;
        }

        if (state.expandedId !== null) {
            toggleDetail(state.expandedId);
        }
    });

    $('#cfEditCancel')?.addEventListener('click', () => {
        const row = state.rows.get(Number(state.editingId));
        if (!row) return;
        closeForm();
        openCancel(row);
    });

    $$('[data-close-cancel]').forEach(button => button.addEventListener('click', closeCancel));
    $('#cfCancelConfirm').addEventListener('click', cancelFlow);

    $$('input[name="cf_fund"],.cf-dir,.cf-status,.cf-debt').forEach(input => input.addEventListener('change', () => {
        state.page = 1;
        loadData();
    }));
    ['cfCategory','cfCreator','cfEmployee','cfPartyType','cfPerPage'].forEach(id => {
        $('#' + id).addEventListener('change', () => {
            if (id === 'cfPerPage') state.perPage = Number($('#cfPerPage').value);
            state.page = 1;
            loadData();
        });
    });
    ['cfSearch','cfPartyKeyword','cfPartyPhone'].forEach(id => $('#' + id).addEventListener('input', debounceLoad));

    $$('.cf-pill[data-accounting]').forEach(button => button.addEventListener('click', () => {
        state.accounting = button.dataset.accounting;
        $$('.cf-pill[data-accounting]').forEach(x => x.classList.toggle('active', x === button));
        state.page = 1;
        loadData();
    }));

    $('#cfPrev').addEventListener('click', () => { if (state.page > 1) { state.page--; loadData(); } });
    $('#cfNext').addEventListener('click', () => { state.page++; loadData(); });
    $('#cfExportBtn').addEventListener('click', () => {
        const p = params();
        p.delete('page');
        p.delete('per_page');
        window.location.href = urls.export + '?' + p.toString();
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.cf-pop') && !event.target.closest('.cf-time-btn')) {
            closePopups();
        }

        if (
            !event.target.closest('.cf-form-pop')
            && !event.target.closest('.cf-datetime-icon-btn')
        ) {
            closeFormDateTimePopups();
        }

        if (!event.target.closest('.cf-party-box')) {
            $('#cfPartyResults').classList.remove('show');
        }
    });


    const cashFlowTableWrap = $('.cf-table-wrap');
    cashFlowTableWrap?.addEventListener('wheel', event => {
        if (state.expandedId === null) return;
        if (Math.abs(event.deltaY) <= Math.abs(event.deltaX)) return;

        event.preventDefault();
        window.scrollBy({
            top: event.deltaY,
            left: 0,
            behavior: 'auto',
        });
    }, {passive:false});

    loadData();
})();


/* APPLE_CASH_FLOW_STICKY_FILTER_V7 */
document.addEventListener('DOMContentLoaded', () => {
    const normalize = value => String(value || '')
        .replace(/\s+/g, ' ')
        .trim()
        .toLowerCase();

    const candidates = Array.from(document.querySelectorAll(
        '.cf-sidebar, .cf-filter-sidebar, .cf-filter-panel, .cf-filters, aside, [class*="sidebar"], [class*="filter"]'
    ));

    let sidebar = candidates.find(element => {
        const text = normalize(element.textContent);
        const rect = element.getBoundingClientRect();

        return text.includes('quỹ tiền')
            && text.includes('thời gian')
            && rect.width > 150
            && rect.width < 420;
    });

    if (!sidebar) {
        sidebar = Array.from(document.querySelectorAll('div, section, aside'))
            .find(element => {
                const text = normalize(element.textContent);
                const rect = element.getBoundingClientRect();

                return text.includes('quỹ tiền')
                    && text.includes('loại chứng từ')
                    && rect.width > 150
                    && rect.width < 420;
            });
    }

    if (!sidebar) return;

    sidebar.classList.add('cf-sticky-filter-v7');

    const setStickyTop = () => {
        const header = document.querySelector('.kiot-admin-header');
        let top = 12;

        if (header) {
            const style = getComputedStyle(header);
            const rect = header.getBoundingClientRect();

            if (style.position === 'fixed' || style.position === 'sticky') {
                top = Math.max(12, Math.round(rect.bottom + 10));
            }
        }

        sidebar.style.setProperty('--cf-sticky-filter-top', `${top}px`);
        sidebar.style.setProperty(
            '--cf-sticky-filter-height',
            `calc(100vh - ${top + 12}px)`
        );
    };

    setStickyTop();
    window.addEventListener('resize', setStickyTop, { passive: true });
});
