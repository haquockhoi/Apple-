// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 5
const __apple_cfg_admin_employee_setup_index_blade_php_5 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#5', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_5.e0 + "";
    const ATT_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_5.e1 + "";
    const modal = document.getElementById('empAttModal');

    window.empAttOpen = function () { modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.empAttClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.empAttSave = function () {
        const payload = {
            zalo_enabled: document.getElementById('attZalo').checked,
            zalo_allow_attendance: document.getElementById('attZaloAtt').checked,
            zalo_allow_salary: document.getElementById('attZaloSalary').checked,
            fingerprint_enabled: document.getElementById('attFinger').checked,
            auto_enabled: document.getElementById('attAuto').checked,
        };
        const btn = document.getElementById('empAttSaveBtn'); btn.disabled = true;
        fetch(ATT_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); empAttClose(); setTimeout(function () { location.reload(); }, 600); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) empAttClose(); });
})();
