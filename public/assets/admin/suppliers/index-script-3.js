/* Tách từ resources/views/admin/suppliers/index.blade.php */

function openSupplierGroupModal() {
        const box = document.getElementById('supplierGroupModal');
        const input = document.getElementById('supplierGroupNameInput');
        if (input) input.value = '';
        if (box) box.style.display = 'flex';
        setTimeout(function () { input && input.focus(); }, 50);
    }
    function closeSupplierGroupModal() {
        const box = document.getElementById('supplierGroupModal');
        if (box) box.style.display = 'none';
    }
    function onSupplierGroupChange() {
        applySupplierFilters();
    }
    function saveSupplierGroup() {
        const input = document.getElementById('supplierGroupNameInput');
        const name = (input ? input.value : '').trim();
        if (!name) { input && input.focus(); return; }

        const select = document.getElementById('supplierGroupFilter');
        if (select) {
            const exists = Array.from(select.options).some(o => o.value === name);
            if (!exists) {
                const opt = document.createElement('option');
                opt.value = name;
                opt.textContent = name;
                select.appendChild(opt);
            }
            select.value = name;
        }
        closeSupplierGroupModal();
        applySupplierFilters();
    }
