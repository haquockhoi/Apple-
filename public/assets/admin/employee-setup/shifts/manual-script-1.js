// Tách thủ công từ resources/views/admin/employee-setup/shifts.blade.php - script 1
const __apple_cfg_admin_employee_setup_shifts_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/shifts.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_shifts_blade_php_1.e0 + "";
    const STORE_URL = "" + __apple_cfg_admin_employee_setup_shifts_blade_php_1.e1 + "";
    const BASE_URL = "" + __apple_cfg_admin_employee_setup_shifts_blade_php_1.e2 + "";
    const modal = document.getElementById('slModal');
    let editId = null;

    function mins(t) { const p = (t || '').split(':'); return (+p[0]) * 60 + (+p[1] || 0); }

    window.slCalc = function () {
        const s = document.getElementById('slStart').value, e = document.getElementById('slEnd').value;
        if (!s || !e) { document.getElementById('slTotal').textContent = ''; return; }
        let d = mins(e) - mins(s); if (d <= 0) d += 1440;
        document.getElementById('slTotal').textContent = (Math.round(d / 60 * 100) / 100) + 'h';
    };

    window.slOpen = function () {
        editId = null;
        document.getElementById('slModalTitle').textContent = 'Thêm ca làm việc';
        document.getElementById('slName').value = '';
        document.getElementById('slStart').value = '07:00';
        document.getElementById('slEnd').value = '11:00';
        document.getElementById('slCStart').value = '04:00';
        document.getElementById('slCEnd').value = '14:00';
        slCalc();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.slEdit = function (btn) {
        const tr = btn.closest('tr');
        editId = tr.getAttribute('data-id');
        document.getElementById('slModalTitle').textContent = 'Sửa ca làm việc';
        document.getElementById('slName').value = tr.getAttribute('data-name') || '';
        document.getElementById('slStart').value = tr.getAttribute('data-start') || '07:00';
        document.getElementById('slEnd').value = tr.getAttribute('data-end') || '11:00';
        document.getElementById('slCStart').value = tr.getAttribute('data-cstart') || '';
        document.getElementById('slCEnd').value = tr.getAttribute('data-cend') || '';
        slCalc();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.slClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.slSave = function () {
        const name = document.getElementById('slName').value.trim();
        if (!name) { appToast('Vui lòng nhập tên ca', false); return; }
        const payload = {
            name: name,
            start_time: document.getElementById('slStart').value,
            end_time: document.getElementById('slEnd').value,
            checkin_start: document.getElementById('slCStart').value || null,
            checkin_end: document.getElementById('slCEnd').value || null,
        };
        const url = editId ? (BASE_URL + '/' + editId) : STORE_URL;
        const method = editId ? 'PUT' : 'POST';
        const btn = document.getElementById('slSaveBtn'); btn.disabled = true;
        fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); slClose(); setTimeout(function () { location.reload(); }, 500); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.slToggle = function (id, el) {
        fetch(BASE_URL + '/' + id + '/toggle', { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } })
            .then(function (r) { return r.json(); })
            .then(function (d) { if (!d.ok) { el.checked = !el.checked; appToast('Không cập nhật được', false); } })
            .catch(function () { el.checked = !el.checked; appToast('Không kết nối được máy chủ', false); });
    };

    window.slDelete = function (id) {
        const doDel = function () {
            fetch(BASE_URL + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } })
                .then(function (r) { return r.json(); })
                .then(function (d) { if (d.ok) { appToast(d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 400); } else appToast('Không xóa được', false); })
                .catch(function () { appToast('Không kết nối được máy chủ', false); });
        };
        const msg = 'Bạn có chắc muốn xóa ca làm việc này?';
        if (typeof appConfirm === 'function') {
            const r = appConfirm(msg);
            if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); });
            else if (r) doDel();
        } else if (confirm(msg)) { doDel(); }
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) slClose(); });
})();
