async function applyQuickCategory() {
    const input = document.getElementById('categoryQuickInput');
    const name  = (input?.value || '').trim();
    if (!name) { input?.focus(); return; }

    const allSelects = document.querySelectorAll('select[name="category_id"]');
    let existingId = null;
    allSelects.forEach(function(select) {
        const found = Array.from(select.options).find(function(o) {
            return o.textContent.trim().toLowerCase() === name.toLowerCase() && o.value;
        });
        if (found) existingId = found.value;
    });

    if (existingId) {
        allSelects.forEach(function(select) { select.value = existingId; });
        closeCategoryQuickModal();
        showProductToast('Nhóm hàng đã tồn tại, đã chọn sẵn.');
        return;
    }

    const saveBtn = document.querySelector('#categoryQuickModal .brand-mini-save');
    if (saveBtn) { saveBtn.disabled = true; saveBtn.innerText = 'Đang lưu...'; }

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value || '';
        const url = window._quickCategoryStoreUrl || '/admin/categories/quick-store';
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ name: name }),
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            alert(result.errors?.name?.[0] || result.message || 'Không tạo được nhóm hàng.');
            return;
        }
        const newId = result.category.id;
        const newName = result.category.name;
        document.querySelectorAll('select[name="category_id"]').forEach(function(select) {
            const already = Array.from(select.options).find(function(o) {
                return String(o.value) === String(newId);
            });
            if (!already) {
                const option = document.createElement('option');
                option.value = newId;
                option.textContent = newName;
                select.appendChild(option);
            }
            select.value = newId;
        });
        closeCategoryQuickModal();
        showProductToast('Đã tạo nhóm hàng: ' + newName);
    } catch (error) {
        console.error(error);
        alert('Lỗi kết nối. Vui lòng thử lại.');
    } finally {
        if (saveBtn) { saveBtn.disabled = false; saveBtn.innerText = 'Áp dụng'; }
    }
}
