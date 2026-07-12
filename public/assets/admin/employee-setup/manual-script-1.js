// Tách thủ công từ resources/views/admin/employee-setup/index.blade.php - script 1
const __apple_cfg_admin_employee_setup_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#1', error);
        return {};
    }
})();

(function () {
    const CSRF = "" + __apple_cfg_admin_employee_setup_index_blade_php_1.e0 + "";
    const STORE_URL = "" + __apple_cfg_admin_employee_setup_index_blade_php_1.e1 + "";

    const modal = document.getElementById('empStaffModal');
    const list = document.getElementById('empStaffList');
    const tpl = document.getElementById('empStaffBlockTpl');

    function addBlock() {
        const node = tpl.content.firstElementChild.cloneNode(true);
        list.appendChild(node);
        renumber();
    }

    function renumber() {
        const blocks = list.querySelectorAll('.emp-staff-block');
        blocks.forEach(function (b, i) {
            b.querySelector('.emp-staff-no').textContent = (i + 1);
            const del = b.querySelector('.emp-staff-del');
            if (del) del.style.display = blocks.length > 1 ? 'inline-flex' : 'none';
        });
    }

    window.empAddStaffOpen = function () {
        list.innerHTML = '';
        addBlock();
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.empAddStaffClose = function () {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.empAddStaffBlock = function () {
        addBlock();
    };

    window.empRemoveStaffBlock = function (btn) {
        const block = btn.closest('.emp-staff-block');
        if (block) block.remove();
        renumber();
    };

    window.empAddStaffSave = function () {
        const blocks = list.querySelectorAll('.emp-staff-block');
        const employees = [];
        let invalid = false;

        blocks.forEach(function (b) {
            const name = b.querySelector('.emp-staff-name').value.trim();
            const phone = b.querySelector('.emp-staff-phone').value.trim();
            const userId = b.querySelector('.emp-staff-account').value;
            if (!name) { invalid = true; return; }
            employees.push({ name: name, phone: phone, user_id: userId || null });
        });

        if (invalid || employees.length === 0) {
            appToast('Vui lòng nhập tên cho tất cả nhân viên', false);
            return;
        }

        const btn = document.getElementById('empStaffSaveBtn');
        btn.disabled = true;

        fetch(STORE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ employees: employees })
        })
        .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
        .then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) {
                appToast(r.d.message || 'Đã thêm nhân viên', true);
                empAddStaffClose();
                setTimeout(function () { location.reload(); }, 600);
            } else {
                appToast(r.d.message || 'Có lỗi xảy ra, vui lòng kiểm tra lại', false);
            }
        })
        .catch(function () {
            btn.disabled = false;
            appToast('Không kết nối được máy chủ', false);
        });
    };

    /* ====== JS dropdown tài khoản (PHẦN BỊ THIẾU) ====== */
    window.empAccToggle = function (ctrl) {
        const dd = ctrl.closest('.emp-account-dd');
        const wasOpen = dd.classList.contains('open');
        document.querySelectorAll('.emp-account-dd.open').forEach(function (d) { d.classList.remove('open'); });
        if (!wasOpen) {
            dd.classList.add('open');
            const s = dd.querySelector('.emp-account-search input');
            if (s) { s.value = ''; empAccFilter(s); setTimeout(function () { s.focus(); }, 0); }
        }
    };

    window.empAccPick = function (item) {
        const dd = item.closest('.emp-account-dd');
        const id = item.getAttribute('data-id') || '';
        dd.querySelector('.emp-staff-account').value = id;
        const ctrl = dd.querySelector('.emp-account-control');
        const nameEl = item.querySelector('.emp-account-name');
        ctrl.querySelector('.emp-account-text').textContent = id ? (nameEl ? nameEl.textContent : item.textContent.trim()) : 'Chọn Tài khoản';
        ctrl.classList.toggle('placeholder', !id);
        dd.classList.remove('open');
    };

    window.empAccFilter = function (input) {
        const q = input.value.trim().toLowerCase();
        const list = input.closest('.emp-account-panel').querySelector('.emp-account-list');
        list.querySelectorAll('.emp-account-item').forEach(function (it) {
            if (it.classList.contains('is-default')) { it.style.display = q ? 'none' : ''; return; }
            const s = it.getAttribute('data-search') || '';
            it.style.display = s.indexOf(q) !== -1 ? '' : 'none';
        });
    };

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.emp-account-dd')) {
            document.querySelectorAll('.emp-account-dd.open').forEach(function (d) { d.classList.remove('open'); });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) empAddStaffClose();
    });
})();
