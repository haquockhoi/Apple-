// Tách thủ công từ resources/views/admin/employee-setup/deductions.blade.php - script 1
const __apple_cfg_admin_employee_setup_deductions_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/deductions.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_deductions_blade_php_1.e0 + "";
    const STORE = "" + __apple_cfg_admin_employee_setup_deductions_blade_php_1.e1 + "";
    const BASE = "" + __apple_cfg_admin_employee_setup_deductions_blade_php_1.e2 + "";
    const modal = document.getElementById('ddModal');
    let editId = null;

    window.ddFmt = function (i) { const v = i.value.replace(/\D/g, ''); i.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : ''; };
    function setR(n, v) { const e = document.querySelector('input[name="' + n + '"][value="' + v + '"]'); if (e) e.checked = true; }
    function getR(n) { const e = document.querySelector('input[name="' + n + '"]:checked'); return e ? e.value : ''; }

    window.ddOpen = function () { editId = null; document.getElementById('ddTitle').textContent = 'Thêm loại giảm trừ'; document.getElementById('ddName').value = ''; setR('ddType', 'late'); setR('ddCond', 'count'); document.getElementById('ddBlock').value = '1'; document.getElementById('ddAmount').value = '0'; modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.ddEdit = function (btn) { const tr = btn.closest('tr'); editId = tr.getAttribute('data-id'); document.getElementById('ddTitle').textContent = 'Sửa loại giảm trừ'; document.getElementById('ddName').value = tr.getAttribute('data-name'); setR('ddType', tr.getAttribute('data-type')); setR('ddCond', tr.getAttribute('data-cond')); document.getElementById('ddBlock').value = tr.getAttribute('data-block') || '1'; document.getElementById('ddAmount').value = (+(tr.getAttribute('data-amount') || 0)).toLocaleString('vi-VN'); modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.ddClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.ddSave = function () {
        const name = document.getElementById('ddName').value.trim();
        if (!name) { appToast('Vui lòng nhập tên loại giảm trừ', false); return; }
        const payload = { name: name, type: getR('ddType'), condition: getR('ddCond'), block_minutes: parseInt(document.getElementById('ddBlock').value, 10) || 1, amount: parseInt((document.getElementById('ddAmount').value || '').replace(/\D/g, ''), 10) || 0 };
        const url = editId ? (BASE + '/' + editId) : STORE;
        const btn = document.getElementById('ddSaveBtn'); btn.disabled = true;
        fetch(url, { method: editId ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify(payload) })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
            .then(function (r) { btn.disabled = false; if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); ddClose(); setTimeout(function () { location.reload(); }, 500); } else appToast(r.d.message || 'Có lỗi xảy ra', false); })
            .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.ddDelete = function (id) {
        const doDel = function () { fetch(BASE + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } }).then(function (r) { return r.json(); }).then(function (d) { if (d.ok) { appToast(d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 400); } else appToast('Không xóa được', false); }).catch(function () { appToast('Không kết nối được máy chủ', false); }); };
        const msg = 'Bạn có chắc muốn xóa giảm trừ này?';
        if (typeof appConfirm === 'function') { const r = appConfirm(msg); if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); }); else if (r) doDel(); } else if (confirm(msg)) doDel();
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) ddClose(); });
})();
