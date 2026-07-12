// Tách thủ công từ resources/views/admin/purchase-returns/create.blade.php - script 1
const __apple_cfg_admin_purchase_returns_create_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/purchase-returns/create.blade.php#1', error);
        return {};
    }
})();

const PRODUCTS = __apple_cfg_admin_purchase_returns_create_blade_php_1.e0;
let cart = __apple_cfg_admin_purchase_returns_create_blade_php_1.e1;
cart = (cart || []).map(function(c){
    return { id: c.id, code: c.code || '', name: c.name || '', unit: c.unit || '', qty: parseInt(c.qty) || 1, price: parseFloat(c.price) || 0 };
});

function fmt(n){ return (Math.round(n) || 0).toLocaleString('vi-VN'); }

function renderCart(){
    const tb = document.getElementById('prItems');
    if(!cart.length){
        tb.innerHTML = '<tr><td colspan="8" class="pr-empty">Chưa có hàng trả. Tìm và thêm sản phẩm ở ô trên.</td></tr>';
        updateTotals();
        return;
    }
    tb.innerHTML = cart.map(function(it, idx){
        return '<tr>'
            + '<td>' + (idx+1) + '</td>'
            + '<td>' + it.code + '<input type="hidden" name="product_id[]" value="' + it.id + '"></td>'
            + '<td class="pr-name">' + it.name + '</td>'
            + '<td>' + it.unit + '</td>'
            + '<td><input type="number" min="1" class="pr-qty" value="' + it.qty + '" onchange="changeQty(' + idx + ', this.value)"><input type="hidden" name="quantity[]" value="' + it.qty + '"></td>'
            + '<td><input type="number" min="0" class="pr-price" value="' + it.price + '" onchange="changePrice(' + idx + ', this.value)"><input type="hidden" name="return_price[]" value="' + it.price + '"></td>'
            + '<td class="pr-line-total">' + fmt(it.qty * it.price) + '</td>'
            + '<td><span class="pr-del" onclick="removeItem(' + idx + ')">&times;</span></td>'
            + '</tr>';
    }).join('');
    updateTotals();
}

function changeQty(i, v){ cart[i].qty = Math.max(1, parseInt(v) || 1); renderCart(); }
function changePrice(i, v){ cart[i].price = Math.max(0, parseFloat(v) || 0); renderCart(); }
function removeItem(i){ cart.splice(i, 1); renderCart(); }

function addProduct(p){
    const ex = cart.find(function(c){ return c.id === p.id; });
    if(ex){ ex.qty++; }
    else { cart.push({ id: p.id, code: p.code, name: p.name, unit: p.unit, qty: 1, price: p.price }); }
    document.getElementById('prProductSearch').value = '';
    document.getElementById('prSearchResults').style.display = 'none';
    renderCart();
}

function updateTotals(){
    const total = cart.reduce(function(s, it){ return s + it.qty * it.price; }, 0);
    document.getElementById('prTotalGoods').textContent = fmt(total);
    document.getElementById('prTotalPay').textContent = fmt(total);
}

let lastMatches = [];
const prSearch = document.getElementById('prProductSearch');
const prResults = document.getElementById('prSearchResults');
prSearch.addEventListener('input', function(){
    const kw = this.value.trim().toLowerCase();
    if(!kw){ prResults.style.display = 'none'; return; }
    lastMatches = PRODUCTS.filter(function(p){
        return (p.name || '').toLowerCase().includes(kw) || (p.code || '').toLowerCase().includes(kw);
    }).slice(0, 8);
    if(!lastMatches.length){
        prResults.innerHTML = '<div class="pr-result-empty">Không tìm thấy sản phẩm</div>';
        prResults.style.display = 'block';
        return;
    }
    prResults.innerHTML = lastMatches.map(function(p, i){
        return '<div class="pr-result" onclick="addProductByIdx(' + i + ')"><span>' + p.name + '</span><span style="color:#999">' + p.code + '</span></div>';
    }).join('');
    prResults.style.display = 'block';
});
function addProductByIdx(i){ addProduct(lastMatches[i]); }

document.addEventListener('click', function(e){
    if(!e.target.closest('.pr-search-box')){ prResults.style.display = 'none'; }
});

function submitPR(status){
    if(!cart.length){ alert('Vui lòng thêm ít nhất 1 sản phẩm để trả.'); return; }
    document.getElementById('prStatus').value = status;
    document.getElementById('prForm').submit();
}

renderCart();
