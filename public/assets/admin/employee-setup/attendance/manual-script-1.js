// Tách thủ công từ resources/views/admin/employee-setup/attendance.blade.php - script 1
const __apple_cfg_admin_employee_setup_attendance_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/attendance.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_attendance_blade_php_1.e0 + "";
    const TK_URL = "" + __apple_cfg_admin_employee_setup_attendance_blade_php_1.e1 + "";
    let timer = null;

    function v(id) { return parseInt(document.getElementById(id).value, 10) || 0; }
    function vf(id) { return parseFloat(document.getElementById(id).value) || 0; }
    function c(id) { return document.getElementById(id).checked; }

    window.tkToggleHalf = function () { document.getElementById('tkHalfOpts').style.display = c('tkHalf') ? 'block' : 'none'; };

    function save() {
        const payload = {
            standard_minutes: Math.round(vf('tkStdHours') * 60),
            half_day_enabled: c('tkHalf'),
            half_day_max_minutes: v('tkHalfMaxH') * 60 + v('tkHalfMaxM'),
            half_day_min_minutes: v('tkHalfMinH') * 60 + v('tkHalfMinM'),
            half_day_record_late: c('tkHalfLate'),
            late_enabled: c('tkLate'),
            late_minutes: v('tkLateMin'),
            early_enabled: c('tkEarly'),
            early_minutes: v('tkEarlyMin'),
            ot_before_enabled: c('tkOtBefore'),
            ot_before_minutes: v('tkOtBeforeMin'),
            ot_after_enabled: c('tkOtAfter'),
            ot_after_minutes: v('tkOtAfterMin'),
            single_inout_enabled: c('tkSingle'),
            auto_checkin: c('tkAuto'),
            checkin_no_schedule: c('tkNoSched'),
        };
        fetch(TK_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(payload)
        })
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d.ok) appToast(d.message || 'Đã lưu', true); else appToast('Có lỗi xảy ra', false); })
        .catch(function () { appToast('Không kết nối được máy chủ', false); });
    }

    function scheduleSave() { clearTimeout(timer); timer = setTimeout(save, 700); }

    document.querySelectorAll('.tk-auto').forEach(function (el) {
        el.addEventListener('change', scheduleSave);
        el.addEventListener('input', scheduleSave);
    });

    tkToggleHalf();
})();
