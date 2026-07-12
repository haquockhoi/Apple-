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
    };

    const money = value => new Intl.NumberFormat('vi-VN').format(Number(value || 0));
    const ymd = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    const dmy = d => `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`;
    const esc = value => String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch]));
    const iconStar = '<svg class="cf-icon star" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.5 14 3 9.6l6.2-.9L12 3z"></path></svg>';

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

    function renderData(data) {
        $('#cfOpening').textContent = money(data.summary.opening);
        $('#cfReceipt').textContent = money(data.summary.receipt);
        $('#cfPayment').textContent = '-' + money(data.summary.payment);
        $('#cfBalance').textContent = money(data.summary.balance);

        const body = $('#cfTableBody');
        if (!data.rows.length) {
            body.innerHTML = '<tr><td class="cf-empty" colspan="7">Không có dữ liệu phù hợp</td></tr>';
        } else {
            body.innerHTML = data.rows.map(row => `
                <tr>
                    <td><input type="checkbox" value="${row.id}"></td>
                    <td>${iconStar}</td>
                    <td><span class="cf-code" data-print="${row.id}">${esc(row.code)}</span></td>
                    <td>${esc(row.occurred_at)}</td>
                    <td>${esc(row.category_name)}</td>
                    <td>${esc(row.party_name)}</td>
                    <td class="cf-value ${row.direction}">${money(row.signed_amount)}</td>
                </tr>
            `).join('');
        }

        state.page = data.pagination.page;
        $('#cfPageLabel').textContent = data.pagination.page;
        $('#cfPrev').disabled = data.pagination.page <= 1;
        $('#cfNext').disabled = data.pagination.page >= data.pagination.last_page;
        $('#cfCountLabel').textContent = `${data.pagination.from}-${data.pagination.to} trong ${data.pagination.total} phiếu thu chi`;

        $$('#cfTableBody [data-print]').forEach(el => {
            el.addEventListener('click', () => {
                window.open(`/admin/cash-flow/${el.dataset.print}/print`, '_blank');
            });
        });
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

    function openForm(direction) {
        state.currentDirection = direction;
        state.selectedParty = null;
        $('#cfForm').reset();
        $('#cfAccounting').checked = true;
        $('#cfFormFund').value = $('input[name="cf_fund"]:checked').value === 'all' ? 'cash' : $('input[name="cf_fund"]:checked').value;
        state.formDateTime = new Date();
        state.formCalendarMonth = new Date(
            state.formDateTime.getFullYear(),
            state.formDateTime.getMonth(),
            1
        );
        syncOccurredAt();

        const isReceipt = direction === 'receipt';
        $('#cfFormTitle').textContent = isReceipt ? 'Tạo phiếu thu tiền mặt' : 'Tạo phiếu chi tiền mặt';
        $('#cfCategoryLabel').textContent = isReceipt ? 'Loại thu' : 'Loại chi';
        $('#cfUserLabel').textContent = isReceipt ? 'Người thu' : 'Người chi';
        $('#cfPartyTypeLabel').textContent = isReceipt ? 'Đối tượng nộp' : 'Đối tượng nhận';
        $('#cfPartyNameLabel').textContent = isReceipt ? 'Tên người nộp' : 'Tên người nhận';
        $('#cfFormPartySearch').placeholder = isReceipt ? 'Tìm người nộp' : 'Tìm người nhận';
        $('#cfPartyModalTitle').textContent = isReceipt ? 'Tạo người nộp' : 'Tạo người nhận';

        $('#cfFormCategory').innerHTML = '<option value="">Chọn loại ' + (isReceipt ? 'thu' : 'chi') + '</option>' +
            categories.filter(c => c.direction === direction || c.direction === 'both')
                .map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');

        $('#cfFormPartyType').value = isReceipt ? 'customer' : 'supplier';
        $('#cfFormBackdrop').classList.add('show');
    }

    function closeForm() {
        $('#cfFormBackdrop').classList.remove('show');
        $('#cfPartyResults').classList.remove('show');
        closeFormDateTimePopups();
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
            const response = await fetch(urls.store, {
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body:JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'Không thể lưu phiếu.');
            closeForm();
            toast(data.message);
            await loadData();
            if (printAfter && data.data?.print_url) window.open(data.data.print_url,'_blank');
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

    loadData();
})();
