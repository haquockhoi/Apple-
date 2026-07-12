// Tách thủ công từ resources/views/admin/products/index.blade.php - script 2
const __apple_cfg_admin_products_index_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/products/index.blade.php#2', error);
        return {};
    }
})();

        function productGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('input.product-checkbox'));
        }
        function productUpdateBulkBar() {
            const checks = productGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('productBulkBar');
            const count = document.getElementById('productSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = document.getElementById('selectAllProducts');
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        function productToggleAll(cb) {
            productGetChecks().forEach(function (c) { c.checked = cb.checked; });
            productUpdateBulkBar();
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.matches && e.target.matches('input.product-checkbox')) {
                productUpdateBulkBar();
            }
        });
        async function productBulkDelete() {
            const ids = productGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' hàng hóa đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa hàng hóa', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('' + __apple_cfg_admin_products_index_blade_php_2.e0 + '', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '' + __apple_cfg_admin_products_index_blade_php_2.e1 + ''
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    if (typeof showProductToast === 'function') showProductToast(result.message || 'Không thể xóa hàng hóa.');
                    return;
                }
                if (typeof showProductToast === 'function') showProductToast(result.message || 'Đã xóa hàng hóa.');
                const all = document.getElementById('selectAllProducts');
                if (all) all.checked = false;
                if (typeof loadProductsByAjax === 'function') { await loadProductsByAjax(); }
                productUpdateBulkBar();
            } catch (e) {
                if (typeof showProductToast === 'function') showProductToast('Có lỗi khi xóa.');
            }
        }
