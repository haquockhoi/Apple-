// Tách thủ công từ resources/views/admin/purchase-orders/index.blade.php - script 3
const __apple_cfg_admin_purchase_orders_index_blade_php_3 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/purchase-orders/index.blade.php#3', error);
        return {};
    }
})();

        function poBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function poHeaderCheck() {
            return document.querySelector('.kiot-table thead input[type="checkbox"]');
        }
        function poGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.po-row-check'));
        }
        function poUpdateBulkBar() {
            const checks = poGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('poBulkBar');
            const count = document.getElementById('poSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = poHeaderCheck();
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('po-row-check')) {
                poUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = poHeaderCheck();
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    poGetChecks().forEach(function (c) { c.checked = all.checked; });
                    poUpdateBulkBar();
                });
            }
        });
        async function poBulkDelete() {
            const ids = poGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' phiếu nhập đã chọn? Tồn kho sẽ được trừ lại. Hành động này không thể hoàn tác.', { title: 'Xóa phiếu nhập', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('' + __apple_cfg_admin_purchase_orders_index_blade_php_3.e0 + '', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '' + __apple_cfg_admin_purchase_orders_index_blade_php_3.e1 + ''
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    poBulkToast(result.message || 'Không thể xóa phiếu nhập.', true);
                    return;
                }
                poBulkToast(result.message || 'Đã xóa phiếu nhập.');
                setTimeout(function () { location.reload(); }, 800);
            } catch (e) {
                poBulkToast('Có lỗi khi xóa.', true);
            }
        }
