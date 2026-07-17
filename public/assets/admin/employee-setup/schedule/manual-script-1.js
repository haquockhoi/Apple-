// APPLE_SCHEDULE_MODAL_KIOT_REAL_PAGE_V1
// Tách thủ công từ resources/views/admin/employee-setup/schedule.blade.php - script 1
const __apple_cfg_admin_employee_setup_schedule_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/schedule.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_schedule_blade_php_1.e0 + "";
    const DATA_URL = "" + __apple_cfg_admin_employee_setup_schedule_blade_php_1.e1 + "";
    const STORE_URL = "" + __apple_cfg_admin_employee_setup_schedule_blade_php_1.e2 + "";
    const DESTROY_BASE = "" + __apple_cfg_admin_employee_setup_schedule_blade_php_1.e3 + "";
    const CREATE_SHIFT_URL = "" + __apple_cfg_admin_employee_setup_schedule_blade_php_1.e4 + "";

    const DOW_SHORT = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

    let weekStart = mondayOf(new Date());
    let calMonth = new Date(weekStart);
    let viewMode = 'employee';
    let searchTerm = '';
    let data = null;
    let modalCtx = null;
    let similarEmployeeIds = new Set();

    const modal = document.getElementById('lvModal');

    function pad(n) { return n < 10 ? '0' + n : '' + n; }
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function addDays(d, n) { const r = new Date(d); r.setDate(r.getDate() + n); return r; }
    function mondayOf(d) { const dow = (d.getDay() + 6) % 7; return addDays(d, -dow); }
    function fmtShort(d) { return pad(d.getDate()) + '/' + pad(d.getMonth() + 1); }
    function vnd(n) { return Math.round(n).toLocaleString('vi-VN') + 'đ'; }
    function esc(s) {
        return (s ?? '').toString().replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function fetchJSON(url, opts) {
        opts = opts || {};
        opts.headers = Object.assign({ 'Accept': 'application/json' }, opts.headers || {});
        if (opts.method && opts.method !== 'GET') opts.headers['X-CSRF-TOKEN'] = CSRF;
        return fetch(url, opts).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); });
    }

    function lvApiMessage(data, fallback) {
        if (data && data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            const firstValue = firstKey ? data.errors[firstKey] : null;
            if (Array.isArray(firstValue) && firstValue[0]) return firstValue[0];
        }
        return (data && data.message) || fallback;
    }

    function lvLoad() {
        fetchJSON(DATA_URL + '?week_start=' + iso(weekStart)).then(function (r) {
            if (!r.ok) { if (typeof appToast === 'function') appToast('Không tải được lịch làm việc', false); return; }
            data = r.d;
            document.getElementById('lvWeekLabel').textContent = data.week_label;
            lvRenderGrid();
        });
    }

    window.lvWeek = function (delta) { weekStart = addDays(weekStart, delta); calMonth = new Date(weekStart); lvLoad(); };
    window.lvThisWeek = function () { weekStart = mondayOf(new Date()); calMonth = new Date(weekStart); lvLoad(); };

    // ----- Lịch chọn tuần -----
    window.lvToggleCalendar = function () {
        const cal = document.getElementById('lvCalendar');
        cal.classList.toggle('open');
        if (cal.classList.contains('open')) lvRenderCalendar();
    };

    function lvRenderCalendar() {
        const cal = document.getElementById('lvCalendar');
        const monthNames = ['Thg 1', 'Thg 2', 'Thg 3', 'Thg 4', 'Thg 5', 'Thg 6', 'Thg 7', 'Thg 8', 'Thg 9', 'Thg 10', 'Thg 11', 'Thg 12'];
        const y = calMonth.getFullYear(), m = calMonth.getMonth();
        const startGrid = mondayOf(new Date(y, m, 1));
        const weekEnd = addDays(weekStart, 6);

        let html = '<div class="lv-cal-nav"><button type="button" onclick="lvCalMonth(-1)">‹</button><span>' + monthNames[m] + ' ' + y + '</span><button type="button" onclick="lvCalMonth(1)">›</button></div>';
        html += '<div class="lv-cal-grid">';
        DOW_SHORT.forEach(function (d, i) { html += '<div class="dow' + (i === 6 ? ' sun' : '') + '">' + d + '</div>'; });

        for (let i = 0; i < 42; i++) {
            const d = addDays(startGrid, i);
            const inMonth = d.getMonth() === m;
            const inWeek = d >= weekStart && d <= weekEnd;
            const isEdge = iso(d) === iso(weekStart) || iso(d) === iso(weekEnd);
            let cls = 'lv-cal-day';
            if (!inMonth) cls += ' muted';
            if (inWeek) cls += ' in-week';
            if (isEdge) cls += ' edge';
            html += '<div class="' + cls + '" onclick="lvCalPick(\'' + iso(d) + '\')">' + d.getDate() + '</div>';
        }
        html += '</div>';
        cal.innerHTML = html;
    }
    window.lvCalMonth = function (delta) { calMonth.setMonth(calMonth.getMonth() + delta); lvRenderCalendar(); };
    window.lvCalPick = function (dateStr) {
        weekStart = mondayOf(new Date(dateStr + 'T00:00:00'));
        calMonth = new Date(weekStart);
        document.getElementById('lvCalendar').classList.remove('open');
        lvLoad();
    };

    document.addEventListener('click', function (e) {
        const nav = document.getElementById('lvWeekNav');
        if (nav && !nav.contains(e.target)) document.getElementById('lvCalendar').classList.remove('open');
        const sWrap = document.getElementById('lvSearchWrap');
        if (sWrap && !sWrap.contains(e.target)) document.getElementById('lvSearchList').classList.remove('open');
    });

    // ----- Tìm kiếm nhân viên -----
    window.lvSearchFocus = function () { lvRenderSearchList(); document.getElementById('lvSearchList').classList.add('open'); };
    window.lvSearchInput = function () {
        searchTerm = document.getElementById('lvSearch').value.trim().toLowerCase();
        lvRenderSearchList();
        document.getElementById('lvSearchList').classList.add('open');
        lvRenderGrid();
    };
    function lvRenderSearchList() {
        const box = document.getElementById('lvSearchList');
        if (!data) { box.innerHTML = ''; return; }
        const list = data.employees.filter(function (e) {
            return !searchTerm || e.name.toLowerCase().includes(searchTerm) || (e.code || '').toLowerCase().includes(searchTerm);
        });
        box.innerHTML = list.length
            ? list.map(function (e) { return '<div class="lv-search-item" onclick="lvSearchPick(' + e.id + ')"><b>' + esc(e.name) + '</b><span>' + esc(e.code || '') + '</span></div>'; }).join('')
            : '<div class="lv-search-item">Không tìm thấy nhân viên</div>';
    }
    window.lvSearchPick = function (employeeId) {
        const emp = data.employees.find(function (e) { return e.id === employeeId; });
        document.getElementById('lvSearch').value = emp ? emp.name : '';
        searchTerm = emp ? emp.name.toLowerCase() : '';
        document.getElementById('lvSearchList').classList.remove('open');
        if (viewMode !== 'employee') { viewMode = 'employee'; document.getElementById('lvViewMode').value = 'employee'; }
        lvRenderGrid();
    };

    // ----- Render lưới -----
    window.lvRender = function () { viewMode = document.getElementById('lvViewMode').value; lvRenderGrid(); };

    function lvRenderGrid() {
        const root = document.getElementById('lvGrid');
        if (!data) { root.innerHTML = ''; return; }
        root.innerHTML = viewMode === 'shift' ? lvBuildShiftView() : lvBuildEmployeeView();
    }

    function lvDayHeaderHtml() {
        return data.days.map(function (d) {
            return '<th class="lv-day-th">' + d.label + ' <span class="lv-day-num' + (d.today ? ' today' : '') + '">' + d.day + '</span></th>';
        }).join('');
    }

    function lvBuildShiftView() {
        let html = '<thead><tr><th class="lv-row-label">Ca làm việc</th>' + lvDayHeaderHtml() + '</tr></thead><tbody>';
        if (!data.shifts.length) {
            html += '<tr class="lv-empty-row"><td colspan="' + (data.days.length + 1) + '">Chưa có ca làm việc nào đang hoạt động.</td></tr>';
        }
        data.shifts.forEach(function (shift) {
            html += '<tr><td class="lv-row-label"><div class="lv-row-name">' + esc(shift.name) + '</div><div class="lv-row-time">' + shift.start + ' - ' + shift.end + '</div></td>';
            data.days.forEach(function (day) {
                const key = shift.id + '_' + day.date;
                const list = (data.cells[key] || []).filter(lvMatchSearchItem);
                html += '<td class="lv-cell" onclick="lvOpenShiftModal(' + shift.id + ',\'' + day.date + '\')">';
                list.forEach(function (it) { html += lvChipHtml(it.id, it.name); });
                html += '<span class="lv-add-link">+ Thêm nhân viên</span></td>';
            });
            html += '</tr>';
        });
        html += '</tbody>';
        return html;
    }

    function lvBuildEmployeeView() {
        let html = '<thead><tr><th class="lv-row-label">Nhân viên</th>' + lvDayHeaderHtml() +
            '<th class="lv-salary-col">Lương dự kiến <span title="Lương dự kiến = (Lương tháng ÷ Công chuẩn/tháng) × Tổng công đã làm trong tuần. 1 công = 8 giờ làm.">ⓘ</span></th></tr></thead><tbody>';
        html += '<tr class="lv-total-row"><td class="lv-row-label"></td>' + data.days.map(function () { return '<td></td>'; }).join('') +
            '<td class="lv-salary-col">' + vnd(data.total_expected_salary || 0) + '</td></tr>';

        const employees = data.employees.filter(function (e) {
            return !searchTerm || e.name.toLowerCase().includes(searchTerm) || (e.code || '').toLowerCase().includes(searchTerm);
        });

        if (!employees.length) {
            html += '<tr class="lv-empty-row"><td colspan="' + (data.days.length + 2) + '">Không tìm thấy nhân viên phù hợp.</td></tr>';
        }

        employees.forEach(function (emp) {
            html += '<tr><td class="lv-row-label"><div class="lv-row-name">' + esc(emp.name) + '</div><div class="lv-row-code">' + esc(emp.code || '') + '</div></td>';
            data.days.forEach(function (day) {
                html += '<td class="lv-cell" onclick="lvOpenEmployeeModal(' + emp.id + ',\'' + day.date + '\')">';
                data.shifts.forEach(function (shift) {
                    const found = (data.cells[shift.id + '_' + day.date] || []).find(function (it) { return it.employee_id === emp.id; });
                    if (found) html += lvChipHtml(found.id, shift.name);
                });
                html += '<span class="lv-add-link">+ Thêm ca</span></td>';
            });
            html += '<td class="lv-salary-col">' + (emp.salary_configured
                ? '<div class="lv-salary-amount">' + vnd(emp.expected_salary) + '</div>'
                : '<div class="lv-salary-empty">Chưa thiết lập lương</div>') + '</td></tr>';
        });
        html += '</tbody>';
        return html;
    }

    function lvChipHtml(scheduleId, label) {
        return '<div class="lv-chip" onclick="event.stopPropagation()"><span>' + esc(label) + '</span><span class="lv-chip-x" onclick="lvRemoveSchedule(' + scheduleId + ')" title="Gỡ khỏi ca">&times;</span></div>';
    }

    function lvMatchSearchItem(it) {
        return !searchTerm || (it.name || '').toLowerCase().includes(searchTerm);
    }

    window.lvRemoveSchedule = function (scheduleId) {
        fetchJSON(DESTROY_BASE + '/' + scheduleId, { method: 'DELETE' }).then(function (r) {
            if (r.ok && r.d.ok) { if (typeof appToast === 'function') appToast('Đã gỡ khỏi ca', true); lvLoad(); }
            else if (typeof appToast === 'function') appToast('Không gỡ được, thử lại sau', false);
        });
    };

    // ----- Modal -----
    function lvDateLabel(date) {
        const d = data.days.find(function (x) { return x.date === date; });
        return d ? d.label + ' ' + fmtShort(new Date(date + 'T00:00:00')) : date;
    }


    function lvTimeToMinutes(value) {
        const parts = String(value || '').split(':');
        return (Number(parts[0]) || 0) * 60 + (Number(parts[1]) || 0);
    }

    function lvShiftRange(shift) {
        const start = lvTimeToMinutes(shift.start);
        let end = lvTimeToMinutes(shift.end);
        if (end <= start) end += 24 * 60;
        return { start: start, end: end };
    }

    function lvRangesOverlap(a, b) {
        return a.start < b.end && a.end > b.start;
    }

    function lvSelectedShiftObjects() {
        if (!modalCtx || modalCtx.type !== 'employee') return [];
        return data.shifts.filter(function (shift) { return modalCtx.selected.has(shift.id); });
    }

    function lvSelectedShiftsOverlapMessage(shifts) {
        for (let i = 0; i < shifts.length; i += 1) {
            for (let k = i + 1; k < shifts.length; k += 1) {
                if (lvRangesOverlap(lvShiftRange(shifts[i]), lvShiftRange(shifts[k]))) {
                    return 'Ca “' + shifts[i].name + '” bị trùng giờ với ca “' + shifts[k].name + '”.';
                }
            }
        }
        return '';
    }

    function lvExistingShiftIds(employeeId, date) {
        const ids = [];
        data.shifts.forEach(function (shift) {
            const list = data.cells[shift.id + '_' + date] || [];
            if (list.some(function (item) { return Number(item.employee_id) === Number(employeeId); })) {
                ids.push(shift.id);
            }
        });
        return ids;
    }

    function lvEmployeeConflictMessage(employeeId, desiredShiftIds, preserveExisting) {
        const employee = data.employees.find(function (item) { return Number(item.id) === Number(employeeId); });
        const desired = data.shifts.filter(function (shift) { return desiredShiftIds.has(shift.id); });
        const pairMessage = lvSelectedShiftsOverlapMessage(desired);
        if (pairMessage) return (employee ? employee.name + ': ' : '') + pairMessage;

        if (!preserveExisting) return '';

        const existingIds = new Set(lvExistingShiftIds(employeeId, modalCtx.date));
        const existingUnchanged = data.shifts.filter(function (shift) {
            return existingIds.has(shift.id) && !desiredShiftIds.has(shift.id);
        });

        for (let i = 0; i < desired.length; i += 1) {
            for (let k = 0; k < existingUnchanged.length; k += 1) {
                if (lvRangesOverlap(lvShiftRange(desired[i]), lvShiftRange(existingUnchanged[k]))) {
                    return (employee ? employee.name + ': ' : '')
                        + 'ca “' + desired[i].name + '” bị trùng giờ với ca đang có “'
                        + existingUnchanged[k].name + '”.';
                }
            }
        }
        return '';
    }

    function lvWeekdayIso(dateString) {
        const d = new Date(dateString + 'T00:00:00');
        return d.getDay() === 0 ? 7 : d.getDay();
    }

    function lvResetModalOptions(type) {
        const shiftTools = document.getElementById('lvShiftModeTools');
        const options = document.getElementById('lvEmployeeScheduleOptions');
        const search = document.getElementById('lvModalSearch');
        const createPanel = document.getElementById('lvCreateShiftPanel');
        const repeat = document.getElementById('lvRepeatWeekly');
        const similar = document.getElementById('lvSimilarEmployeesToggle');
        const similarPanel = document.getElementById('lvSimilarEmployeesPanel');

        if (shiftTools) shiftTools.hidden = type !== 'employee';
        if (options) options.hidden = type !== 'employee';
        if (search) search.placeholder = type === 'employee'
            ? 'Tìm theo tên ca làm việc...'
            : 'Tìm theo tên hoặc mã nhân viên...';
        if (createPanel) createPanel.hidden = true;
        if (repeat) repeat.checked = false;
        if (similar) similar.checked = false;
        if (similarPanel) similarPanel.hidden = true;
        similarEmployeeIds = new Set();
        const similarSearch = document.getElementById('lvSimilarEmployeeSearch');
        if (similarSearch) similarSearch.value = '';
    }

    function lvRenderSimilarEmployees() {
        const box = document.getElementById('lvSimilarEmployeeList');
        if (!box || !modalCtx || modalCtx.type !== 'employee') return;
        const term = (document.getElementById('lvSimilarEmployeeSearch')?.value || '').trim().toLowerCase();
        const employees = data.employees.filter(function (employee) {
            if (Number(employee.id) === Number(modalCtx.employeeId)) return false;
            return !term
                || employee.name.toLowerCase().includes(term)
                || String(employee.code || '').toLowerCase().includes(term);
        });
        box.innerHTML = employees.length ? employees.map(function (employee) {
            const checked = similarEmployeeIds.has(employee.id) ? 'checked' : '';
            return '<label class="lv-similar-employee-item">'
                + '<input type="checkbox" data-employee-id="' + employee.id + '" ' + checked + '>'
                + '<span><b>' + esc(employee.name) + '</b><small>' + esc(employee.code || '') + '</small></span>'
                + '</label>';
        }).join('') : '<div class="lv-similar-empty">Không tìm thấy nhân viên khác</div>';
    }

    window.lvOpenShiftModal = function (shiftId, date) {
        const shift = data.shifts.find(function (s) { return s.id === shiftId; });
        const list = data.cells[shiftId + '_' + date] || [];
        modalCtx = { type: 'shift', shiftId: shiftId, date: date, selected: new Set(list.map(function (it) { return it.employee_id; })) };
        document.getElementById('lvModalTitle').textContent = 'Gán nhân viên';
        document.getElementById('lvModalSubtitle').textContent = (shift ? shift.name : '') + ' · ' + lvDateLabel(date);
        document.getElementById('lvModalSearch').value = '';
        lvResetModalOptions('shift');
        lvModalRenderList();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.lvOpenEmployeeModal = function (employeeId, date) {
        const emp = data.employees.find(function (e) { return e.id === employeeId; });
        const selected = new Set();
        data.shifts.forEach(function (s) {
            const list = data.cells[s.id + '_' + date] || [];
            if (list.some(function (it) { return it.employee_id === employeeId; })) selected.add(s.id);
        });
        modalCtx = { type: 'employee', employeeId: employeeId, date: date, selected: selected };
        document.getElementById('lvModalTitle').textContent = 'Thêm lịch làm việc';
        document.getElementById('lvModalSubtitle').textContent = (emp ? emp.name : '') + ' · ' + lvDateLabel(date);
        document.getElementById('lvModalSearch').value = '';
        lvResetModalOptions('employee');
        lvModalRenderList();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.lvModalRenderList = function () {
        const box = document.getElementById('lvModalList');
        const term = document.getElementById('lvModalSearch').value.trim().toLowerCase();
        let items;
        if (modalCtx.type === 'shift') {
            items = data.employees.filter(function (e) { return !term || e.name.toLowerCase().includes(term) || (e.code || '').toLowerCase().includes(term); });
        } else {
            items = data.shifts.filter(function (s) { return !term || s.name.toLowerCase().includes(term); });
        }
        if (!items.length) { box.innerHTML = '<div class="lv-search-item">Không có dữ liệu</div>'; return; }
        box.innerHTML = items.map(function (it) {
            const checked = modalCtx.selected.has(it.id) ? 'checked' : '';
            const label = modalCtx.type === 'shift'
                ? (it.code ? esc(it.code) + ' - ' : '') + esc(it.name)
                : esc(it.name) + ' (' + it.start + ' - ' + it.end + ')';
            return '<div class="lv-modal-item" onclick="lvModalToggle(' + it.id + ')"><input type="checkbox" ' + checked + '><span>' + label + '</span></div>';
        }).join('');
    };

    window.lvModalToggle = function (id) {
        if (modalCtx.selected.has(id)) {
            modalCtx.selected.delete(id);
        } else {
            modalCtx.selected.add(id);
            if (modalCtx.type === 'employee') {
                const message = lvSelectedShiftsOverlapMessage(lvSelectedShiftObjects());
                if (message) {
                    modalCtx.selected.delete(id);
                    if (typeof appToast === 'function') appToast(message, false);
                }
            }
        }
        lvModalRenderList();
    };

    window.lvToggleCreateShift = function () {
        const panel = document.getElementById('lvCreateShiftPanel');
        if (panel) panel.hidden = !panel.hidden;
    };

    window.lvCreateShiftCancel = function () {
        const panel = document.getElementById('lvCreateShiftPanel');
        if (panel) panel.hidden = true;
    };

    window.lvCreateShiftSave = function () {
        const name = (document.getElementById('lvNewShiftName')?.value || '').trim();
        const start = document.getElementById('lvNewShiftStart')?.value || '';
        const end = document.getElementById('lvNewShiftEnd')?.value || '';
        const button = document.getElementById('lvCreateShiftSave');

        if (!name || !start || !end) {
            if (typeof appToast === 'function') appToast('Nhập đủ tên ca, giờ vào và giờ ra', false);
            return;
        }
        if (start === end) {
            if (typeof appToast === 'function') appToast('Giờ vào và giờ ra không được giống nhau', false);
            return;
        }

        if (button) button.disabled = true;
        fetchJSON(CREATE_SHIFT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name: name, start_time: start, end_time: end })
        }).then(function (result) {
            if (!result.ok || !result.d.ok) {
                throw new Error(lvApiMessage(result.d, 'Không tạo được ca làm việc'));
            }
            return fetchJSON(DATA_URL + '?week_start=' + iso(weekStart));
        }).then(function (result) {
            if (!result.ok) throw new Error('Đã tạo ca nhưng chưa tải lại được danh sách');
            data = result.d;
            const created = data.shifts.slice().reverse().find(function (shift) {
                return shift.name === name && shift.start === start && shift.end === end;
            });
            if (created && modalCtx && modalCtx.type === 'employee') modalCtx.selected.add(created.id);
            document.getElementById('lvNewShiftName').value = '';
            document.getElementById('lvCreateShiftPanel').hidden = true;
            lvModalRenderList();
            if (typeof appToast === 'function') appToast('Đã thêm ca làm việc', true);
        }).catch(function (error) {
            if (typeof appToast === 'function') appToast(error.message || 'Không tạo được ca làm việc', false);
        }).finally(function () {
            if (button) button.disabled = false;
        });
    };

    window.lvToggleRepeatWeekly = function () {
        return Boolean(document.getElementById('lvRepeatWeekly')?.checked);
    };

    window.lvToggleSimilarEmployees = function () {
        const enabled = Boolean(document.getElementById('lvSimilarEmployeesToggle')?.checked);
        const panel = document.getElementById('lvSimilarEmployeesPanel');
        if (panel) panel.hidden = !enabled;
        if (!enabled) similarEmployeeIds = new Set();
        lvRenderSimilarEmployees();
    };

    window.lvModalClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; modalCtx = null; };

    window.lvModalSave = function () {
        const btn = document.getElementById('lvModalSaveBtn');
        btn.disabled = true;

        if (modalCtx.type === 'shift') {
            fetchJSON(STORE_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ shift_id: modalCtx.shiftId, date: modalCtx.date, employee_ids: Array.from(modalCtx.selected) }),
            }).then(function (r) {
                btn.disabled = false;
                if (r.ok && r.d.ok) { if (typeof appToast === 'function') appToast(r.d.message || 'Đã lưu', true); lvModalClose(); lvLoad(); }
                else if (typeof appToast === 'function') appToast((r.d && r.d.message) || 'Có lỗi xảy ra', false);
            });
            return;
        }

        const desiredShiftIds = new Set(Array.from(modalCtx.selected).map(Number));
        if (!desiredShiftIds.size) {
            btn.disabled = false;
            if (typeof appToast === 'function') appToast('Hãy chọn ít nhất một ca làm việc', false);
            return;
        }

        const overlapMessage = lvEmployeeConflictMessage(modalCtx.employeeId, desiredShiftIds, false);
        if (overlapMessage) {
            btn.disabled = false;
            if (typeof appToast === 'function') appToast(overlapMessage, false);
            return;
        }

        const useSimilar = Boolean(document.getElementById('lvSimilarEmployeesToggle')?.checked);
        const extraIds = useSimilar ? Array.from(similarEmployeeIds).map(Number) : [];
        for (let i = 0; i < extraIds.length; i += 1) {
            const conflict = lvEmployeeConflictMessage(extraIds[i], desiredShiftIds, true);
            if (conflict) {
                btn.disabled = false;
                if (typeof appToast === 'function') appToast(conflict, false);
                return;
            }
        }

        const repeat = Boolean(document.getElementById('lvRepeatWeekly')?.checked);
        const targetIds = [Number(modalCtx.employeeId)].concat(extraIds);
        const removals = [];
        const additions = [];

        data.shifts.forEach(function (shift) {
            const current = (data.cells[shift.id + '_' + modalCtx.date] || []).map(function (item) { return Number(item.employee_id); });
            const next = new Set(current);
            const wantPrimary = desiredShiftIds.has(shift.id);
            const hasPrimary = next.has(Number(modalCtx.employeeId));

            if (wantPrimary) next.add(Number(modalCtx.employeeId));
            else next.delete(Number(modalCtx.employeeId));

            if (useSimilar && wantPrimary) {
                extraIds.forEach(function (employeeId) { next.add(employeeId); });
            }

            const nextIds = Array.from(next);
            const changed = nextIds.length !== current.length || nextIds.some(function (id) { return current.indexOf(id) === -1; });
            const shouldRepeat = repeat && wantPrimary;
            if (!changed && !shouldRepeat) return;

            const request = {
                shift_id: shift.id,
                date: modalCtx.date,
                employee_ids: nextIds,
                repeat: shouldRepeat,
                weekdays: shouldRepeat ? [lvWeekdayIso(modalCtx.date)] : [],
                end_date: null,
                repeat_employee_ids: shouldRepeat ? targetIds : [],
                prevent_overlap: wantPrimary
            };

            (wantPrimary ? additions : removals).push(request);
        });

        const operations = removals.concat(additions);
        let chain = Promise.resolve();
        operations.forEach(function (payload) {
            chain = chain.then(function () {
                return fetchJSON(STORE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                }).then(function (result) {
                    if (!result.ok || !result.d.ok) {
                        throw new Error(lvApiMessage(result.d, 'Không lưu được lịch làm việc'));
                    }
                });
            });
        });

        chain.then(function () {
            if (typeof appToast === 'function') appToast('Đã lưu lịch làm việc', true);
            lvModalClose();
            lvLoad();
        }).catch(function (error) {
            if (typeof appToast === 'function') appToast(error.message || 'Có lỗi xảy ra', false);
            lvLoad();
        }).finally(function () {
            btn.disabled = false;
        });
    };

    // ----- Import / Export -----
    window.lvExport = function () {
        if (!data) return;
        const rows = [['Ngay', 'Ca', 'TenNV', 'shift_id', 'employee_id']];
        Object.keys(data.cells).forEach(function (key) {
            const idx = key.indexOf('_');
            const shiftId = key.substring(0, idx);
            const date = key.substring(idx + 1);
            const shift = data.shifts.find(function (s) { return String(s.id) === shiftId; });
            data.cells[key].forEach(function (it) {
                rows.push([date, shift ? shift.name : shiftId, it.name, shiftId, it.employee_id]);
            });
        });
        const csv = rows.map(function (r) { return r.map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(','); }).join('\n');
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'lich-lam-viec_' + iso(weekStart) + '.csv';
        a.click();
        URL.revokeObjectURL(a.href);
    };

    window.lvImport = function () { document.getElementById('lvImportFile').click(); };
    window.lvImportFile = function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function () {
            const lines = String(reader.result).split(/\r?\n/).filter(Boolean);
            lines.shift();
            const groups = {};
            lines.forEach(function (line) {
                const cols = line.split(',').map(function (c) { return c.replace(/^"|"$/g, '').replace(/""/g, '"'); });
                const date = cols[0], shiftId = cols[3], employeeId = cols[4];
                if (!date || !shiftId || !employeeId) return;
                const key = date + '|' + shiftId;
                if (!groups[key]) groups[key] = new Set();
                groups[key].add(parseInt(employeeId, 10));
            });
            const calls = Object.keys(groups).map(function (key) {
                const p = key.split('|');
                return fetchJSON(STORE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ shift_id: p[1], date: p[0], employee_ids: Array.from(groups[key]) }),
                });
            });
            Promise.all(calls).then(function () {
                if (typeof appToast === 'function') appToast('Import hoàn tất', true);
                lvLoad();
            });
        };
        reader.readAsText(file, 'UTF-8');
        e.target.value = '';
    };

    document.getElementById('lvAddShiftButton')?.addEventListener('click', window.lvToggleCreateShift);
    document.getElementById('lvCreateShiftCancel')?.addEventListener('click', window.lvCreateShiftCancel);
    document.getElementById('lvCreateShiftSave')?.addEventListener('click', window.lvCreateShiftSave);
    document.getElementById('lvSimilarEmployeesToggle')?.addEventListener('change', window.lvToggleSimilarEmployees);
    document.getElementById('lvSimilarEmployeeSearch')?.addEventListener('input', lvRenderSimilarEmployees);
    document.getElementById('lvSimilarEmployeeList')?.addEventListener('change', function (event) {
        const input = event.target.closest('input[data-employee-id]');
        if (!input) return;
        const employeeId = Number(input.getAttribute('data-employee-id'));
        if (input.checked) similarEmployeeIds.add(employeeId);
        else similarEmployeeIds.delete(employeeId);
    });

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) lvModalClose(); });

    lvLoad();
})();
