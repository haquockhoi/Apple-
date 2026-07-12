// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 3
const __apple_cfg_admin_employee_setup_index_blade_php_3 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#3', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_3.e0 + "";
    const SHIFT_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_3.e1 + "";
    const modal = document.getElementById('empShiftModal');
    const rows = document.getElementById('empShiftRows');
    const tpl = document.getElementById('empShiftRowTpl');

    function timeToMin(t) { const p = t.split(':'); return (+p[0]) * 60 + (+p[1]); }

    function addRow() {
        const node = tpl.content.firstElementChild.cloneNode(true);
        rows.appendChild(node);
        empShiftCalc(node.querySelector('.emp-shift-start'));
        toggleDel();
    }

    function toggleDel() {
        const rs = rows.querySelectorAll('.emp-shift-row');
        rs.forEach(function (r) {
            const d = r.querySelector('.emp-shift-del');
            if (d) d.style.display = rs.length > 1 ? 'inline-flex' : 'none';
        });
    }

    window.empShiftCalc = function (el) {
        const row = el.closest('.emp-shift-row');
        let diff = timeToMin(row.querySelector('.emp-shift-end').value) - timeToMin(row.querySelector('.emp-shift-start').value);
        if (diff <= 0) diff += 24 * 60;
        row.querySelector('.emp-shift-total').textContent = (Math.round(diff / 60 * 100) / 100) + 'h';
    };

    window.empShiftOpen = function () {
        rows.innerHTML = '';
        addRow();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.empShiftClose = function () {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.empShiftAddRow = function () { addRow(); };

    window.empShiftRemoveRow = function (btn) {
        const r = btn.closest('.emp-shift-row');
        if (r) r.remove();
        toggleDel();
    };

    window.empShiftToggleList = function () {
        const ex = document.getElementById('empShiftExisting');
        if (ex) ex.style.display = ex.style.display === 'none' ? 'block' : 'none';
    };

    window.empShiftSave = function () {
        const rs = rows.querySelectorAll('.emp-shift-row');
        const shifts = [];
        let invalid = false;
        rs.forEach(function (r) {
            const name = r.querySelector('.emp-shift-name').value.trim();
            const start = r.querySelector('.emp-shift-start').value;
            const end = r.querySelector('.emp-shift-end').value;
            if (!name) { invalid = true; return; }
            shifts.push({ name: name, start_time: start, end_time: end });
        });
        if (invalid || shifts.length === 0) { appToast('Vui lòng nhập tên cho tất cả ca', false); return; }

        const btn = document.getElementById('empShiftSaveBtn');
        btn.disabled = true;
        fetch(SHIFT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ shifts: shifts })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) {
                appToast(r.d.message || 'Đã thêm ca làm việc', true);
                empShiftClose();
                setTimeout(function () { location.reload(); }, 600);
            } else {
                appToast(r.d.message || 'Có lỗi xảy ra', false);
            }
        })
        .catch(function () {
            btn.disabled = false;
            appToast('Không kết nối được máy chủ', false);
        });
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) empShiftClose();
    });
})();
