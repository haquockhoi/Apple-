// Tách thủ công từ resources/views/admin/customers/index.blade.php - script 3
const __apple_cfg_admin_customers_index_blade_php_3 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/customers/index.blade.php#3', error);
        return {};
    }
})();

        function customerBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function customerHeaderCheck() {
            return document.querySelector('.customer-table thead input[type="checkbox"]');
        }
        function customerGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.customer-row-check'));
        }
        function customerUpdateBulkBar() {
            const checks = customerGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('customerBulkBar');
            const count = document.getElementById('customerSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = customerHeaderCheck();
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('customer-row-check')) {
                customerUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = customerHeaderCheck();
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    customerGetChecks().forEach(function (c) { c.checked = all.checked; });
                    customerUpdateBulkBar();
                });
            }
        });
        async function customerBulkDelete() {
            const ids = customerGetChecks().filter(function (c) { return c.checked; })
                .map(function (c) { const tr = c.closest('tr'); return tr ? tr.getAttribute('data-id') : null; })
                .filter(function (v) { return v; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' khách hàng đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa khách hàng', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('' + __apple_cfg_admin_customers_index_blade_php_3.e0 + '', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '' + __apple_cfg_admin_customers_index_blade_php_3.e1 + ''
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    customerBulkToast(result.message || 'Không thể xóa khách hàng.', true);
                    return;
                }
                customerBulkToast(result.message || 'Đã xóa khách hàng.');
                const all = customerHeaderCheck();
                if (all) all.checked = false;
                if (typeof loadCustomers === 'function') { await loadCustomers(); }
                customerUpdateBulkBar();
            } catch (e) {
                customerBulkToast('Có lỗi khi xóa.', true);
            }
        }
