// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 7
const __apple_cfg_admin_employee_setup_index_blade_php_7 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#7', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_7.e0 + "";
    const PAY_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_7.e1 + "";
    const modal = document.getElementById('empPayrollModal');

    function pad(n) { return String(n).padStart(2, '0'); }
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function vn(d) { return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) + '/' + d.getFullYear(); }

    window.empPayBuildPeriods = function () {
        const startDay = +document.getElementById('payStartDay').value;
        const now = new Date();
        let html = '';
        for (let off = -3; off <= 6; off++) {
            const start = new Date(now.getFullYear(), now.getMonth() + off, startDay);
            const end = new Date(now.getFullYear(), now.getMonth() + off + 1, startDay);
            end.setDate(end.getDate() - 1);
            html += '<option value="' + iso(start) + '|' + iso(end) + '"' + (off === 0 ? ' selected' : '') + '>' + vn(start) + ' - ' + vn(end) + '</option>';
        }
        document.getElementById('payPeriod').innerHTML = html;
    };

    window.empPayCycle = function () {
        const v = document.getElementById('payCycle').value;
        document.getElementById('payPeriodWrap').style.display = v === 'monthly' ? '' : 'none';
        document.getElementById('payCustomWrap').style.display = v === 'custom' ? 'block' : 'none';
    };

    window.empPayrollOpen = function () {
        document.getElementById('payStartDay').value = '1';
        document.getElementById('payCycle').value = 'monthly';
        document.getElementById('payFrom').value = '';
        document.getElementById('payTo').value = '';
        empPayBuildPeriods();
        empPayCycle();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.empPayrollClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.empPayrollSave = function () {
        const cycle = document.getElementById('payCycle').value;
        let periodStart, periodEnd;
        if (cycle === 'monthly') {
            const parts = (document.getElementById('payPeriod').value || '').split('|');
            periodStart = parts[0]; periodEnd = parts[1];
            if (!periodStart || !periodEnd) { appToast('Hãy chọn kỳ làm việc', false); return; }
        } else {
            periodStart = document.getElementById('payFrom').value;
            periodEnd = document.getElementById('payTo').value;
            if (!periodStart || !periodEnd) { appToast('Hãy chọn đủ Từ ngày / Đến ngày', false); return; }
        }

        const btn = document.getElementById('empPaySaveBtn'); btn.disabled = true;
        fetch(PAY_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ start_day: +document.getElementById('payStartDay').value, pay_cycle: cycle, period_start: periodStart, period_end: periodEnd })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã tạo bảng lương', true); empPayrollClose(); setTimeout(function () { location.reload(); }, 600); }
            else appToast(r.d.message || 'Có lỗi xảy ra', false);
        })
        .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) empPayrollClose(); });
})();
