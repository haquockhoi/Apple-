// Tách thủ công từ resources/views/admin/employee-setup/zalo.blade.php - script 1
const __apple_cfg_admin_employee_setup_zalo_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/zalo.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_zalo_blade_php_1.e0 + "";
    const STORE_URL = "" + __apple_cfg_admin_employee_setup_zalo_blade_php_1.e1 + "";

    function toast(msg, ok) { if (typeof appToast === 'function') appToast(msg, ok); }

    window.zlSave = function () {
        const payload = {
            zalo_enabled: document.getElementById('zlEnabled').checked,
            zalo_allow_attendance: document.getElementById('zlAllowAttendance').checked,
            zalo_allow_salary: document.getElementById('zlAllowSalary').checked,
        };
        fetch(STORE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload),
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (r) {
            if (r.ok && r.d.ok) toast(r.d.message || 'Đã lưu', true);
            else toast((r.d && r.d.message) || 'Có lỗi xảy ra', false);
        })
        .catch(function () { toast('Không kết nối được máy chủ', false); });
    };

    window.zlShareLink = function () {
        const link = window.location.origin + '/cham-cong';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(link).then(function () { toast('Đã copy đường dẫn chấm công', true); });
        } else {
            toast('Đường dẫn: ' + link, true);
        }
    };
})();
