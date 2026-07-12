/* Tách từ resources/views/admin/suppliers/index.blade.php */

let currentSupplierStatus = '';
    let supplierSearchTimer = null;

    function onSupplierSearchInput() {
        clearTimeout(supplierSearchTimer);
        supplierSearchTimer = setTimeout(applySupplierFilters, 350);
    }

    function onSupplierStatusPill(btn) {
        currentSupplierStatus = btn.dataset.status || '';
        applySupplierFilters();
    }

    function onSupplierTimeModeChange() {
        const isCustom =
            document.getElementById('supplierTimeCustom')?.checked;

        const dateRange =
            document.getElementById('supplierCustomDateRange');

        const dateFrom =
            document.getElementById('supplierDateFrom');

        const dateTo =
            document.getElementById('supplierDateTo');

        if (dateRange) {
            dateRange.style.display = isCustom ? 'grid' : 'none';
        }

        if (!isCustom) {
            if (dateFrom) dateFrom.value = '';
            if (dateTo) dateTo.value = '';

            applySupplierFilters();
        }
    }

    async function applySupplierFilters() {
        const params = new URLSearchParams();

        const search =
            document.getElementById('supplierSearch')?.value.trim();

        if (search) {
            params.set('search', search);
        }

        if (currentSupplierStatus) {
            params.set('status', currentSupplierStatus);
        }

        const group =
            document.getElementById('supplierGroupFilter')?.value;

        if (group) {
            params.set('supplier_group', group);
        }

        const isCustom =
            document.getElementById('supplierTimeCustom')?.checked;

        if (isCustom) {
            const dateFrom =
                document.getElementById('supplierDateFrom')?.value;

            const dateTo =
                document.getElementById('supplierDateTo')?.value;

            if (dateFrom) {
                params.set('date_from', dateFrom);
            }

            if (dateTo) {
                params.set('date_to', dateTo);
            }
        }

        const tbody = document.getElementById('supplierTableBody');
        if (tbody) tbody.style.opacity = '0.5';

        try {
            const res = await fetch('/admin/suppliers?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newBody = doc.getElementById('supplierTableBody');
            if (newBody && tbody) tbody.innerHTML = newBody.innerHTML;
        } catch (e) {
            console.error(e);
        } finally {
            if (tbody) tbody.style.opacity = '1';
        }
    }
