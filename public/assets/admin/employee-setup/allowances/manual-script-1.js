// Tách thủ công từ resources/views/admin/employee-setup/allowances.blade.php - script 1
const __apple_cfg_admin_employee_setup_allowances_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/allowances.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_allowances_blade_php_1.e0 + "";
    const STORE = "" + __apple_cfg_admin_employee_setup_allowances_blade_php_1.e1 + "";
    const BASE = "" + __apple_cfg_admin_employee_setup_allowances_blade_php_1.e2 + "";
    const modal = document.getElementById('alModal');
    let editId = null;

    window.alFmt = function (i) { const v = i.value.replace(/\D/g, ''); i.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : ''; };
    function setR(n, v) { const e = document.querySelector('input[name="' + n + '"][value="' + v + '"]'); if (e) e.checked = true; }
    function getR(n) { const e = document.querySelector('input[name="' + n + '"]:checked'); return e ? e.value : ''; }

    window.alOpen = function () { editId = null; document.getElementById('alTitle').textContent = 'Thêm mới loại phụ cấp'; document.getElementById('alName').value = ''; setR('alType', 'fixed_monthly'); document.getElementById('alAmount').value = '0'; setR('alAType', 'vnd'); modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.alEdit = function (btn) { const tr = btn.closest('tr'); editId = tr.getAttribute('data-id'); document.getElementById('alTitle').textContent = 'Sửa loại phụ cấp'; document.getElementById('alName').value = tr.getAttribute('data-name'); setR('alType', tr.getAttribute('data-type')); document.getElementById('alAmount').value = (+(tr.getAttribute('data-amount') || 0)).toLocaleString('vi-VN'); setR('alAType', tr.getAttribute('data-atype')); modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.alClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.alSave = function () {
        const name = document.getElementById('alName').value.trim();
        if (!name) { appToast('Vui lòng nhập tên phụ cấp', false); return; }
        const payload = { name: name, type: getR('alType'), amount: parseInt((document.getElementById('alAmount').value || '').replace(/\D/g, ''), 10) || 0, amount_type: getR('alAType') };
        const url = editId ? (BASE + '/' + editId) : STORE;
        const btn = document.getElementById('alSaveBtn'); btn.disabled = true;
        fetch(url, { method: editId ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify(payload) })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
            .then(function (r) { btn.disabled = false; if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); alClose(); setTimeout(function () { location.reload(); }, 500); } else appToast(r.d.message || 'Có lỗi xảy ra', false); })
            .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.alDelete = function (id) {
        const doDel = function () { fetch(BASE + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } }).then(function (r) { return r.json(); }).then(function (d) { if (d.ok) { appToast(d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 400); } else appToast('Không xóa được', false); }).catch(function () { appToast('Không kết nối được máy chủ', false); }); };
        const msg = 'Bạn có chắc muốn xóa phụ cấp này?';
        if (typeof appConfirm === 'function') { const r = appConfirm(msg); if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); }); else if (r) doDel(); } else if (confirm(msg)) doDel();
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) alClose(); });
})();
