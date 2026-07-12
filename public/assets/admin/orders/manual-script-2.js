// Tách thủ công từ resources/views/admin/orders/index.blade.php - script 2
const __apple_cfg_admin_orders_index_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/orders/index.blade.php#2', error);
        return {};
    }
})();

        function orderBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function orderHeaderCheck() {
            return document.querySelector('.kiot-table thead input[type="checkbox"]');
        }
        function orderGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.order-row-check'));
        }
        function orderUpdateBulkBar() {
            const checks = orderGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('orderBulkBar');
            const count = document.getElementById('orderSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = orderHeaderCheck();
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('order-row-check')) {
                orderUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = orderHeaderCheck();
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    orderGetChecks().forEach(function (c) { c.checked = all.checked; });
                    orderUpdateBulkBar();
                });
            }
        });
        async function orderBulkDelete() {
            const ids = orderGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; }).filter(function (v) { return v; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' đơn hàng đã chọn? Tồn kho sẽ được cộng lại. Hành động này không thể hoàn tác.', { title: 'Xóa đơn hàng', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('' + __apple_cfg_admin_orders_index_blade_php_2.e0 + '', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '' + __apple_cfg_admin_orders_index_blade_php_2.e1 + ''
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    orderBulkToast(result.message || 'Không thể xóa đơn hàng.', true);
                    return;
                }
                orderBulkToast(result.message || 'Đã xóa đơn hàng.');
                const all = orderHeaderCheck();
                if (all) all.checked = false;
                if (typeof loadOrdersFromApi === 'function') { await loadOrdersFromApi(); }
                orderUpdateBulkBar();
            } catch (e) {
                orderBulkToast('Có lỗi khi xóa.', true);
            }
        }
