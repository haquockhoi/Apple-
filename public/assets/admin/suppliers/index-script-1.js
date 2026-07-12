/* Tách từ resources/views/admin/suppliers/index.blade.php */

function supplierConfirmDialog(message) {
        return new Promise(function (resolve) {
            const box = document.getElementById('supplierConfirmModal');
            const msg = document.getElementById('supplierConfirmMessage');
            const okBtn = document.getElementById('supplierConfirmOk');
            const cancelBtn = document.getElementById('supplierConfirmCancel');
            const closeBtn = document.getElementById('supplierConfirmClose');
            if (!box || !msg || !okBtn) { resolve(window.confirm(message)); return; }
            msg.textContent = message;
            box.style.display = 'flex';
            function done(result) {
                box.style.display = 'none';
                okBtn.onclick = null;
                if (cancelBtn) cancelBtn.onclick = null;
                if (closeBtn) closeBtn.onclick = null;
                box.onclick = null;
                resolve(result);
            }
            okBtn.onclick = function () { done(true); };
            if (cancelBtn) cancelBtn.onclick = function () { done(false); };
            if (closeBtn) closeBtn.onclick = function () { done(false); };
            box.onclick = function (e) { if (e.target === box) done(false); };
        });
    }

    async function toggleSupplierStatus(btn) {
        const id = btn.dataset.id;
        const isActive = btn.dataset.status === '1';
        const ok = await supplierConfirmDialog(isActive
            ? 'Bạn có chắc chắn muốn ngừng hoạt động nhà cung cấp này? Thông tin và công nợ vẫn được giữ lại.'
            : 'Bạn có chắc chắn muốn kích hoạt lại nhà cung cấp này?');
        if (!ok) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value || '';
        btn.disabled = true;
        try {
            const res = await fetch('/admin/suppliers/' + id + '/toggle-status', {
                method: 'PATCH',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            if (!data.success) { alert(data.message || 'Không cập nhật được.'); return; }
            btn.dataset.status = data.status ? '1' : '0';
            btn.innerHTML = data.status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại';
            const statusText = document.querySelector('.supplier-status-text-' + id);
            if (statusText) statusText.textContent = data.status ? 'Đang hoạt động' : 'Ngừng hoạt động';
        } catch (e) {
            alert('Lỗi kết nối. Vui lòng thử lại.');
        } finally {
            btn.disabled = false;
        }
    }
