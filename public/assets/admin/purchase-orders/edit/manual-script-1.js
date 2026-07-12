// Tách thủ công từ resources/views/admin/purchase-orders/edit.blade.php - script 1
const __apple_cfg_admin_purchase_orders_edit_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/purchase-orders/edit.blade.php#1', error);
        return {};
    }
})();

    const PRODUCTS = __apple_cfg_admin_purchase_orders_edit_blade_php_1.e0;
    let cart = __apple_cfg_admin_purchase_orders_edit_blade_php_1.e1;

    const itemsEl = document.getElementById('poItems');
    const emptyEl = document.getElementById('poEmpty');
    const searchEl = document.getElementById('poProductSearch');
    const dropdownEl = document.getElementById('poProductDropdown');

    function fmt(n) { return Number(n || 0).toLocaleString('vi-VN'); }
    function escapeHtml(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

    function renderDropdown(q) {
        q = (q || '').trim().toLowerCase();
        if (!q) { dropdownEl.style.display = 'none'; dropdownEl.innerHTML = ''; return; }
        const matches = PRODUCTS.filter(p => (p.code || '').toLowerCase().includes(q) || (p.name || '').toLowerCase().includes(q)).slice(0, 8);
        if (matches.length === 0) {
            dropdownEl.innerHTML = '<div class="po-dd-empty">Không tìm thấy hàng hóa</div>';
        } else {
            dropdownEl.innerHTML = matches.map(p =>
                '<div class="po-dd-item" onmousedown="addProduct(' + p.id + ')">' +
                '<div class="po-dd-main"><span class="po-dd-code">' + escapeHtml(p.code) + '</span> ' + escapeHtml(p.name) + '</div>' +
                '<div class="po-dd-sub">Tồn: ' + fmt(p.stock) + ' • Giá nhập: ' + fmt(p.import_price) + '</div>' +
                '</div>'
            ).join('');
        }
        dropdownEl.style.display = 'block';
    }

    function addProduct(id) {
        const p = PRODUCTS.find(x => x.id === id);
        if (!p) return;
        const existing = cart.find(c => c.id === id);
        if (existing) { existing.qty = (Number(existing.qty) || 0) + 1; }
        else { cart.push({ id: p.id, code: p.code, name: p.name, unit: p.unit, qty: 1, price: p.import_price }); }
        searchEl.value = '';
        dropdownEl.style.display = 'none';
        render();
        searchEl.focus();
    }

    function removeItem(i) { cart.splice(i, 1); render(); }
    function updateQty(i, v) { cart[i].qty = v; updateLine(i); }
    function updatePrice(i, v) { cart[i].price = v; updateLine(i); }

    function updateLine(i) {
        const rows = itemsEl.querySelectorAll('tr');
        if (rows[i]) rows[i].querySelector('.po-line-total').innerText = fmt((Number(cart[i].qty) || 0) * (Number(cart[i].price) || 0));
        recalc();
    }

    function recalc() {
        let subtotal = 0;
        cart.forEach(c => subtotal += (Number(c.qty) || 0) * (Number(c.price) || 0));
        document.getElementById('poCount').innerText = cart.length;
        document.getElementById('poSubtotal').innerText = fmt(subtotal);
        document.getElementById('poPayable').innerText = fmt(subtotal);
    }

    function render() {
        if (cart.length === 0) {
            itemsEl.innerHTML = '';
            emptyEl.style.display = 'block';
        } else {
            emptyEl.style.display = 'none';
            itemsEl.innerHTML = cart.map((c, i) =>
                '<tr>' +
                '<td class="po-c">' + (i + 1) + '</td>' +
                '<td>' + escapeHtml(c.code) + '<input type="hidden" name="product_id[]" value="' + c.id + '"></td>' +
                '<td>' + escapeHtml(c.name) + '</td>' +
                '<td class="po-c">' + escapeHtml(c.unit) + '</td>' +
                '<td><input type="number" min="1" class="po-qty" name="quantity[]" value="' + c.qty + '" oninput="updateQty(' + i + ', this.value)"></td>' +
                '<td><input type="number" min="0" class="po-price" name="import_price[]" value="' + c.price + '" oninput="updatePrice(' + i + ', this.value)"></td>' +
                '<td class="po-r po-line-total">' + fmt((Number(c.qty) || 0) * (Number(c.price) || 0)) + '</td>' +
                '<td class="po-c"><button type="button" class="po-x" onclick="removeItem(' + i + ')">×</button></td>' +
                '</tr>'
            ).join('');
        }
        recalc();
    }

    function submitPO() {
        if (cart.length === 0) { alert('Phiếu nhập phải có ít nhất 1 hàng hóa.'); return; }
        itemsEl.querySelectorAll('tr').forEach(tr => {
            const q = tr.querySelector('input[name="quantity[]"]');
            const pr = tr.querySelector('input[name="import_price[]"]');
            if (q) { let n = parseInt(q.value); if (isNaN(n) || n < 1) q.value = 1; }
            if (pr) { let n = Number(pr.value); if (isNaN(n) || n < 0) pr.value = 0; }
        });
        document.getElementById('poForm').submit();
    }

    searchEl.addEventListener('input', e => renderDropdown(e.target.value));
    searchEl.addEventListener('focus', e => renderDropdown(e.target.value));
    searchEl.addEventListener('blur', () => setTimeout(() => { dropdownEl.style.display = 'none'; }, 150));

    render();
