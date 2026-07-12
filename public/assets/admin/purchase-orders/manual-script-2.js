// Tách thủ công từ resources/views/admin/purchase-orders/index.blade.php - script 2
const __apple_cfg_admin_purchase_orders_index_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/purchase-orders/index.blade.php#2', error);
        return {};
    }
})();

function poToast(msg, ok){
    const t = document.getElementById('poToast');
    if(!t) return;
    t.textContent = msg;
    t.style.background = ok === false ? '#dc2626' : '#16a34a';
    t.classList.add('show');
    clearTimeout(window._poToastTimer);
    window._poToastTimer = setTimeout(function(){ t.classList.remove('show'); }, 2600);
}

function savePurchaseDetail(id){
    const ta = document.getElementById('pdNote-' + id);
    const note = ta ? ta.value : '';
    const meta = document.querySelector('meta[name="csrf-token"]');
    const token = meta ? meta.content : (document.querySelector('input[name="_token"]') ? document.querySelector('input[name="_token"]').value : '');
    fetch('/admin/purchase-orders/' + id + '/quick-update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ note: note })
    })
    .then(function(r){ return r.json(); })
    .then(function(d){ poToast(d.message || 'Đã lưu phiếu nhập.', true); })
    .catch(function(){ poToast('Lưu thất bại, thử lại nhé.', false); });
}

let poLabelData = [];
function openLabelModal(btn){
    try { poLabelData = JSON.parse(btn.dataset.labels || '[]'); } catch(e){ poLabelData = []; }
    const tb = document.getElementById('poLabelRows');
    tb.innerHTML = poLabelData.map(function(it, i){
        return '<tr><td>' + (it.code || '') + '</td><td>' + (it.name || '') + '</td><td class="text-center"><input type="number" min="0" class="po-label-qty" data-i="' + i + '" value="' + (it.qty || 1) + '" style="width:90px;padding:5px 7px;border:1px solid #cbd5e1;border-radius:5px;text-align:right;"></td></tr>';
    }).join('');
    document.getElementById('poLabelModal').style.display = 'flex';
}
function closeLabelModal(){ document.getElementById('poLabelModal').style.display = 'none'; }

function printLabels(){
    document.querySelectorAll('.po-label-qty').forEach(function(inp){
        const i = parseInt(inp.dataset.i);
        if(poLabelData[i]) poLabelData[i].qty = Math.max(0, parseInt(inp.value) || 0);
    });
    let cells = '';
    poLabelData.forEach(function(it){
        for(let k = 0; k < (it.qty || 0); k++){
            const price = (it.price || 0).toLocaleString('vi-VN');
            cells += '<div class="lbl"><div class="lbl-name">' + (it.name || '') + '</div>' +
                     '<svg class="bc" data-code="' + (it.code || '') + '"></svg>' +
                     '<div class="lbl-code">' + (it.code || '') + '</div>' +
                     '<div class="lbl-price">Giá: ' + price + ' đ</div></div>';
        }
    });
    if(!cells){ poToast('Chưa có tem nào để in.', false); return; }
    const w = window.open('', '_blank');
    w.document.write('<!doctype html><html><head><meta charset="utf-8"><title>In tem mã</title>' +
        '<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>' +
        '<link rel="stylesheet" href="' + __apple_cfg_admin_purchase_orders_index_blade_php_2.e0 + '?v=3"></head><body>' +
        '<div class="bar"><button onclick="window.print()">🖨 In</button></div>' +
        '<div class="sheet">' + cells + '</div>' +
        '<script>window.onload=function(){try{document.querySelectorAll(".bc").forEach(function(s){JsBarcode(s,s.getAttribute("data-code")||"0",{format:"CODE128",displayValue:false,height:40,margin:0});});}catch(e){}};<\/script>' +
        '</body></html>');
    w.document.close();
    closeLabelModal();
    poToast('Đã mở bản in tem.', true);
}
