// Tách thủ công từ resources/views/admin/employee-setup/salary-config.blade.php - script 1
const __apple_cfg_admin_employee_setup_salary_config_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/salary-config.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_salary_config_blade_php_1.e0 + "";
    const URL = "" + __apple_cfg_admin_employee_setup_salary_config_blade_php_1.e1 + "";
    let timer = null;

    function save() {
        const rev = document.querySelector('input[name="scRevenue"]:checked');
        const payload = {
            pay_start_day: +document.getElementById('scStartDay').value,
            auto_create: document.getElementById('scAutoCreate').checked,
            auto_update: document.getElementById('scAutoUpdate').checked,
            revenue_basis: rev ? rev.value : 'after_discount',
        };
        fetch(URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d.ok) appToast(d.message || 'Đã lưu', true); else appToast('Có lỗi xảy ra', false); })
        .catch(function () { appToast('Không kết nối được máy chủ', false); });
    }
    function scheduleSave() { clearTimeout(timer); timer = setTimeout(save, 700); }

    document.querySelectorAll('.sc-auto').forEach(function (el) {
        el.addEventListener('change', scheduleSave);
        el.addEventListener('input', scheduleSave);
    });
})();
