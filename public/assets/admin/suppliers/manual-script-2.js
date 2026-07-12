// Tách thủ công từ resources/views/admin/suppliers/index.blade.php - script 2
const __apple_cfg_admin_suppliers_index_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/suppliers/index.blade.php#2', error);
        return {};
    }
})();

        function supplierGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.supplier-row-check'));
        }
        function supplierUpdateBulkBar() {
            const checks = supplierGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('supplierBulkBar');
            const count = document.getElementById('supplierSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = document.getElementById('supplierCheckAll');
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        function supplierToggleAll(cb) {
            supplierGetChecks().forEach(function (c) { c.checked = cb.checked; });
            supplierUpdateBulkBar();
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('supplier-row-check')) {
                supplierUpdateBulkBar();
            }
        });
        async function supplierBulkDelete() {
            const ids = supplierGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' nhà cung cấp đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa nhà cung cấp', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('' + __apple_cfg_admin_suppliers_index_blade_php_2.e0 + '', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '' + __apple_cfg_admin_suppliers_index_blade_php_2.e1 + ''
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    showSupplierToast(result.message || 'Không thể xóa nhà cung cấp.', 'error');
                    return;
                }
                showSupplierToast(result.message || 'Đã xóa nhà cung cấp.', 'success');
                const all = document.getElementById('supplierCheckAll');
                if (all) all.checked = false;
                if (typeof applySupplierFilters === 'function') { await applySupplierFilters(); }
                supplierUpdateBulkBar();
            } catch (e) {
                showSupplierToast('Có lỗi khi xóa.', 'error');
            }
        }
