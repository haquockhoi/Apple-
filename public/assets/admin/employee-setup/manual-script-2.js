// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 2
const __apple_cfg_admin_employee_setup_index_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#2', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_2.e0 + "";
    const ACC_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_2.e1 + "";
    const accModal = document.getElementById('empAccountModal');
    let targetDD = null;

    const EYE_ON = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    const EYE_OFF = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>';

    window.empTogglePass = function (id, btn) {
        const inp = document.getElementById(id);
        const show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        btn.innerHTML = show ? EYE_ON : EYE_OFF;
    };

    window.empCreateAccountOpenDD = function (btn) {
        targetDD = btn.closest('.emp-account-dd');
        targetDD.classList.remove('open');
        ['accName', 'accPhone', 'accEmail', 'accUsername', 'accPass', 'accPass2'].forEach(function (id) {
            document.getElementById(id).value = '';
        });
        document.getElementById('accRole').value = '';
        document.getElementById('accPerm1').checked = true;
        document.getElementById('accPerm2').checked = true;
        accModal.classList.add('open');
    };

    window.empCreateAccountClose = function () {
        accModal.classList.remove('open');
    };

    window.empCreateAccountSave = function () {
        const name = document.getElementById('accName').value.trim();
        const phone = document.getElementById('accPhone').value.trim();
        const email = document.getElementById('accEmail').value.trim();
        const username = document.getElementById('accUsername').value.trim();
        const pass = document.getElementById('accPass').value;
        const pass2 = document.getElementById('accPass2').value;
        const role = document.getElementById('accRole').value;

        if (!name) { appToast('Vui lòng nhập tên hiển thị', false); return; }
        if (!email) { appToast('Vui lòng nhập email', false); return; }
        if (!pass) { appToast('Vui lòng nhập mật khẩu', false); return; }
        if (pass.length < 6) { appToast('Mật khẩu tối thiểu 6 ký tự', false); return; }
        if (pass !== pass2) { appToast('Mật khẩu nhập lại không khớp', false); return; }

        const btn = document.getElementById('empAccSaveBtn');
        btn.disabled = true;

        fetch(ACC_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({
                name: name, phone: phone, email: email, username: username || null,
                password: pass, password_confirmation: pass2, role_label: role
            })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) {
                const acc = r.d.account;
                function makeAccItem() {
                    const it = document.createElement('div');
                    it.className = 'emp-account-item';
                    it.setAttribute('data-id', acc.id);
                    it.setAttribute('data-search', ((acc.username || '') + ' ' + (acc.name || '')).toLowerCase());
                    it.setAttribute('onclick', 'empAccPick(this)');
                    const top = acc.username || acc.name || acc.label;
                    let html = '<div class="emp-account-name">' + top + '</div>';
                    if (acc.username && acc.name) html += '<div class="emp-account-sub">' + acc.name + '</div>';
                    it.innerHTML = html;
                    return it;
                }
                document.querySelectorAll('.emp-account-list').forEach(function (list) { list.appendChild(makeAccItem()); });
                const tplList = document.querySelector('#empStaffBlockTpl').content.querySelector('.emp-account-list');
                if (tplList) tplList.appendChild(makeAccItem());
                if (targetDD) {
                    targetDD.querySelector('.emp-staff-account').value = acc.id;
                    const ctrl = targetDD.querySelector('.emp-account-control');
                    ctrl.classList.remove('placeholder');
                    ctrl.querySelector('.emp-account-text').textContent = acc.username || acc.name || acc.label;
                }
                appToast(r.d.message || 'Đã tạo tài khoản', true);
                empCreateAccountClose();
            } else {
                appToast(r.d.message || 'Tạo tài khoản thất bại', false);
            }
        })
        .catch(function () {
            btn.disabled = false;
            appToast('Không kết nối được máy chủ', false);
        });
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && accModal.classList.contains('open')) empCreateAccountClose();
    });
})();
