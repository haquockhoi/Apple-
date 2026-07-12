// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 6
const __apple_cfg_admin_employee_setup_index_blade_php_6 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#6', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_6.e0 + "";
    const SAL_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_6.e1 + "";
    const modal = document.getElementById('empSalaryModal');

    window.empSalaryOpen = function () { modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.empSalaryClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.empSalFmt = function (input) {
        const v = input.value.replace(/\D/g, '');
        input.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    };

    window.empSalBulkApply = function (type) {
        if (!type) return;
        document.querySelectorAll('#empSalaryModal .emp-sal-type').forEach(function (s) { s.value = type; });
    };

    function digits(el) { return parseInt((el.value || '').replace(/\D/g, ''), 10) || 0; }

    window.empSalarySave = function () {
        const rows = document.querySelectorAll('#empSalaryModal .emp-sal-row');
        const salaries = [];
        rows.forEach(function (r) {
            const main = digits(r.querySelector('.emp-sal-main'));
            if (main <= 0) return;
            salaries.push({
                employee_id: +r.getAttribute('data-id'),
                salary_type: r.querySelector('.emp-sal-type').value,
                main_salary: main,
                overtime: digits(r.querySelector('.emp-sal-ot')),
                bonus: digits(r.querySelector('.emp-sal-bonus')),
                commission: digits(r.querySelector('.emp-sal-comm')),
                allowance: digits(r.querySelector('.emp-sal-allow')),
                deduction: digits(r.querySelector('.emp-sal-ded')),
            });
        });
        if (!salaries.length) { appToast('Hãy nhập Lương chính cho ít nhất 1 nhân viên', false); return; }

        const btn = document.getElementById('empSalSaveBtn'); btn.disabled = true;
        fetch(SAL_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ salaries: salaries })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); empSalaryClose(); setTimeout(function () { location.reload(); }, 600); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) empSalaryClose(); });
})();
