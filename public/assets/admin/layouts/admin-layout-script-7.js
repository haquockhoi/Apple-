/* Tách từ resources/views/layouts/admin.blade.php */

let _appConfirmResolve = null;
    function appConfirm(message, opts) {
        opts = opts || {};
        return new Promise(function (resolve) {
            const modal = document.getElementById('appConfirmModal');
            if (!modal) { resolve(window.confirm(message)); return; }
            document.getElementById('appConfirmMessage').textContent = message || 'Bạn có chắc chắn?';
            document.getElementById('appConfirmTitle').textContent = opts.title || 'Xác nhận';
            modal.querySelector('.app-confirm-ok').textContent = opts.okText || 'Đồng ý';
            modal.querySelector('.app-confirm-cancel').textContent = opts.cancelText || 'Bỏ qua';
            _appConfirmResolve = resolve;
            modal.classList.add('open');
        });
    }
    function appConfirmAccept() {
        const r = _appConfirmResolve; _appConfirmResolve = null;
        document.getElementById('appConfirmModal')?.classList.remove('open');
        if (r) r(true);
    }
    function appConfirmCancel() {
        const r = _appConfirmResolve; _appConfirmResolve = null;
        document.getElementById('appConfirmModal')?.classList.remove('open');
        if (r) r(false);
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.getElementById('appConfirmModal')?.classList.contains('open')) appConfirmCancel();
    });
