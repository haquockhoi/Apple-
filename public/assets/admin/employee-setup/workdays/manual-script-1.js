// Tách thủ công từ resources/views/admin/employee-setup/workdays.blade.php - script 1
const __apple_cfg_admin_employee_setup_workdays_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/workdays.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_workdays_blade_php_1.e0 + "";
    const BRANCH_BASE = "" + __apple_cfg_admin_employee_setup_workdays_blade_php_1.e1 + "";
    const HOLIDAY_STORE_URL = "" + __apple_cfg_admin_employee_setup_workdays_blade_php_1.e2 + "";
    const HOLIDAY_BASE = "" + __apple_cfg_admin_employee_setup_workdays_blade_php_1.e3 + "";

    const brModal = document.getElementById('brModal');
    const hModal = document.getElementById('hModal');
    let brId = null;
    let hEditId = null;

    function fetchJSON(url, opts) {
        opts = opts || {};
        opts.headers = Object.assign({ 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, opts.headers || {});
        return fetch(url, opts).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); });
    }
    function toast(msg, ok) { if (typeof appToast === 'function') appToast(msg, ok); }

    // ----- Sửa ngày làm việc chi nhánh -----
    window.brOpen = function (btn) {
        const tr = btn.closest('tr');
        brId = tr.getAttribute('data-id');
        document.getElementById('brBranchName').value = tr.getAttribute('data-name') || '';
        const days = JSON.parse(tr.getAttribute('data-days') || '[]').map(String);
        document.querySelectorAll('#brDaysPick input[type="checkbox"]').forEach(function (cb) {
            cb.checked = days.indexOf(cb.value) !== -1;
        });
        brModal.classList.add('open'); document.body.style.overflow = 'hidden';
    };
    window.brClose = function () { brModal.classList.remove('open'); document.body.style.overflow = ''; };
    window.brSave = function () {
        const days = Array.from(document.querySelectorAll('#brDaysPick input:checked')).map(function (cb) { return parseInt(cb.value, 10); });
        const btn = document.getElementById('brSaveBtn'); btn.disabled = true;
        fetchJSON(BRANCH_BASE + '/' + brId, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ working_days: days }),
        }).then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { toast(r.d.message || 'Đã lưu', true); brClose(); setTimeout(function () { location.reload(); }, 400); }
            else toast(r.d.message || 'Có lỗi xảy ra', false);
        });
    };

    // ----- Kỳ lễ tết -----
    function mins(t) { const p = (t || '').split(':'); return (+p[0]) * 60 + (+p[1] || 0); }
    window.hCalc = function () {
        const s = document.getElementById('hStart').value, e = document.getElementById('hEnd').value;
        if (!s || !e) { document.getElementById('hDays').textContent = ''; return; }
        const d = Math.round((new Date(e) - new Date(s)) / 86400000) + 1;
        document.getElementById('hDays').textContent = '(' + (d > 0 ? d : 1) + ' ngày)';
    };
    window.hFmt = function (el) {
        const n = el.value.replace(/\D/g, '');
        el.value = n ? Number(n).toLocaleString('vi-VN') : '0';
    };
    window.hOpen = function () {
        hEditId = null;
        document.getElementById('hTitle').textContent = 'Thêm kỳ lễ tết';
        document.getElementById('hName').value = '';
        document.getElementById('hStart').value = '';
        document.getElementById('hEnd').value = '';
        document.getElementById('hBonus').checked = false;
        document.getElementById('hAmount').value = '0';
        document.getElementById('hDays').textContent = '';
        hModal.classList.add('open'); document.body.style.overflow = 'hidden';
    };
    window.hEdit = function (btn) {
        const tr = btn.closest('tr');
        hEditId = tr.getAttribute('data-id');
        document.getElementById('hTitle').textContent = 'Sửa kỳ lễ tết';
        document.getElementById('hName').value = tr.getAttribute('data-name') || '';
        document.getElementById('hStart').value = tr.getAttribute('data-start') || '';
        document.getElementById('hEnd').value = tr.getAttribute('data-end') || '';
        document.getElementById('hBonus').checked = tr.getAttribute('data-bonus') === '1';
        document.getElementById('hAmount').value = Number(tr.getAttribute('data-amount') || 0).toLocaleString('vi-VN');
        hCalc();
        hModal.classList.add('open'); document.body.style.overflow = 'hidden';
    };
    window.hClose = function () { hModal.classList.remove('open'); document.body.style.overflow = ''; };
    window.hSave = function () {
        const name = document.getElementById('hName').value.trim();
        const start = document.getElementById('hStart').value;
        const end = document.getElementById('hEnd').value;
        if (!name || !start || !end) { toast('Vui lòng nhập đủ tên và ngày', false); return; }

        const payload = {
            name: name,
            start_date: start,
            end_date: end,
            bonus_enabled: document.getElementById('hBonus').checked,
            bonus_amount: parseInt(document.getElementById('hAmount').value.replace(/\D/g, ''), 10) || 0,
        };
        const url = hEditId ? (HOLIDAY_BASE + '/' + hEditId) : HOLIDAY_STORE_URL;
        const method = hEditId ? 'PUT' : 'POST';
        const btn = document.getElementById('hSaveBtn'); btn.disabled = true;

        fetchJSON(url, { method: method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
            .then(function (r) {
                btn.disabled = false;
                if (r.ok && r.d.ok) { toast(r.d.message || 'Đã lưu', true); hClose(); setTimeout(function () { location.reload(); }, 400); }
                else toast(r.d.message || 'Có lỗi xảy ra', false);
            });
    };
    window.hDelete = function (id) {
        const doDel = function () {
            fetchJSON(HOLIDAY_BASE + '/' + id, { method: 'DELETE' }).then(function (r) {
                if (r.ok && r.d.ok) { toast(r.d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 300); }
                else toast('Không xóa được', false);
            });
        };
        const msg = 'Bạn có chắc muốn xóa kỳ lễ tết này?';
        if (typeof appConfirm === 'function') {
            const r = appConfirm(msg);
            if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); });
            else if (r) doDel();
        } else if (confirm(msg)) { doDel(); }
    };

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (brModal.classList.contains('open')) brClose();
        if (hModal.classList.contains('open')) hClose();
    });

    document.querySelectorAll('.dl-rail-item').forEach(function (a) {
        a.addEventListener('click', function () {
            document.querySelectorAll('.dl-rail-item').forEach(function (x) { x.classList.remove('active'); });
            a.classList.add('active');
        });
    });
})();
