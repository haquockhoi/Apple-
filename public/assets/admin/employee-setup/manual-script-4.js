// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 4
const __apple_cfg_admin_employee_setup_index_blade_php_4 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#4', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_4.e0 + "";
    const DATA_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_4.e1 + "";
    const STORE_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_4.e2 + "";
    const DESTROY_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_4.e3 + "";

    const modal = document.getElementById('empSchedModal');
    const addModal = document.getElementById('empSchedAddModal');
    let weekStart = null, lastData = null, curShift = null, curDate = null;

    function escapeHtml(s) { return (s || '').replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  function shiftWeek(ws, days) {
        const dt = new Date(ws + 'T00:00:00');
        dt.setDate(dt.getDate() + days);
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + d;
    }
    function dateLabel(date) {
        const dt = new Date(date + 'T00:00:00');
        const iso = dt.getDay() === 0 ? 7 : dt.getDay();
        const wd = iso === 7 ? 'Chủ nhật' : 'Thứ ' + (iso + 1);
        return wd + ', ' + String(dt.getDate()).padStart(2, '0') + '/' + String(dt.getMonth() + 1).padStart(2, '0') + '/' + dt.getFullYear();
    }

    function fetchWeek(ws) {
        fetch(DATA_URL + (ws ? ('?week_start=' + ws) : ''), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { lastData = d; weekStart = d.week_start; renderGrid(d); })
            .catch(function () { appToast('Không tải được lịch', false); });
    }

    function renderGrid(data) {
        document.getElementById('empSchedWeekLabel').textContent = data.week_label;
        let html = '<table class="emp-sched-table"><thead><tr><th class="emp-sched-corner">Ca làm việc</th>';
        data.days.forEach(function (d) {
            html += '<th><span class="emp-sched-dayname">' + d.label + '</span> <span class="emp-sched-daynum' + (d.today ? ' today' : '') + '">' + d.day + '</span></th>';
        });
        html += '</tr></thead><tbody>';
        if (!data.shifts.length) {
            html += '<tr><td colspan="8" class="emp-sched-empty">Chưa có ca làm việc — hãy tạo ca trước nhé.</td></tr>';
        } else {
            data.shifts.forEach(function (s) {
                html += '<tr><td class="emp-sched-shift"><div class="emp-sched-shift-name">' + escapeHtml(s.name) + '</div><div class="emp-sched-shift-time">' + s.start + ' - ' + s.end + '</div></td>';
                data.days.forEach(function (d) {
                    const arr = (data.cells && data.cells[s.id + '_' + d.date]) || [];
                    let cell = '<td class="emp-sched-cell" onclick="empSchedOpenAdd(' + s.id + ',\'' + d.date + '\')">';
                    arr.forEach(function (a) {
                        cell += '<span class="emp-sched-chip">' + escapeHtml(a.name) + '<button type="button" class="emp-sched-chip-x" onclick="event.stopPropagation(); empSchedRemove(' + a.id + ')">×</button></span>';
                    });
                    cell += '<span class="emp-sched-add-hint">+ Thêm nhân viên</span></td>';
                    html += cell;
                });
                html += '</tr>';
            });
        }
        html += '</tbody></table>';
        document.getElementById('empSchedGrid').innerHTML = html;
    }

    window.empSchedOpen = function () { modal.classList.add('open'); document.body.style.overflow = 'hidden'; fetchWeek(null); };
    window.empSchedClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };
    window.empSchedPrev = function () { fetchWeek(shiftWeek(weekStart, -7)); };
    window.empSchedNext = function () { fetchWeek(shiftWeek(weekStart, 7)); };
    window.empSchedJumpOpen = function () { const j = document.getElementById('empSchedJump'); if (j.showPicker) j.showPicker(); else j.focus(); };
    window.empSchedJumpTo = function (v) { if (v) fetchWeek(v); };

    window.empSchedOpenAdd = function (shiftId, date) {
        curShift = shiftId; curDate = date;
        const s = lastData.shifts.find(function (x) { return x.id === shiftId; });
        document.getElementById('empSchedAddSub').textContent = (s ? s.name + ' (' + s.start + ' - ' + s.end + ')' : '') + ' | ' + dateLabel(date);

        const assigned = ((lastData.cells && lastData.cells[shiftId + '_' + date]) || []).map(function (a) { return String(a.employee_id); });
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp-cb').forEach(function (cb) { cb.checked = assigned.indexOf(cb.value) !== -1; });
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp').forEach(function (l) { l.style.display = ''; });
        const si = addModal.querySelector('.emp-sched-search input'); if (si) si.value = '';

        document.getElementById('empSchedRepeat').checked = false;
        document.getElementById('empSchedRepeatOpts').style.display = 'none';
        document.getElementById('empSchedEnd').value = '';
        document.getElementById('empSchedHoliday').checked = false;
        const iso = (function () { const dt = new Date(date + 'T00:00:00'); return dt.getDay() === 0 ? 7 : dt.getDay(); })();
        document.querySelectorAll('.emp-sched-days button').forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-d') == iso); });

        addModal.classList.add('open');
    };
    window.empSchedAddClose = function () { addModal.classList.remove('open'); };
    window.empSchedToggleRepeat = function () { document.getElementById('empSchedRepeatOpts').style.display = document.getElementById('empSchedRepeat').checked ? 'block' : 'none'; };
    window.empSchedToggleDay = function (b) { b.classList.toggle('on'); };
    window.empSchedSelectAllDays = function () { document.querySelectorAll('.emp-sched-days button').forEach(function (b) { b.classList.add('on'); }); };
    window.empSchedEmpFilter = function (input) {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp').forEach(function (l) {
            l.style.display = (l.getAttribute('data-search') || '').indexOf(q) !== -1 ? '' : 'none';
        });
    };

    window.empSchedAddSave = function () {
        const ids = [];
        document.querySelectorAll('#empSchedEmpList .emp-sched-emp-cb:checked').forEach(function (cb) { ids.push(+cb.value); });
        const repeat = document.getElementById('empSchedRepeat').checked;
        const weekdays = [];
        if (repeat) document.querySelectorAll('.emp-sched-days button.on').forEach(function (b) { weekdays.push(+b.getAttribute('data-d')); });
        const endDate = document.getElementById('empSchedEnd').value || null;

        const btn = document.getElementById('empSchedAddSaveBtn'); btn.disabled = true;
        fetch(STORE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ shift_id: curShift, date: curDate, employee_ids: ids, repeat: repeat, weekdays: weekdays, end_date: endDate })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); empSchedAddClose(); fetchWeek(weekStart); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.empSchedRemove = function (id) {
        fetch(DESTROY_URL + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (d.ok) fetchWeek(weekStart); })
            .catch(function () { appToast('Không xóa được', false); });
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (addModal.classList.contains('open')) empSchedAddClose();
            else if (modal.classList.contains('open')) empSchedClose();
        }
    });
})();
