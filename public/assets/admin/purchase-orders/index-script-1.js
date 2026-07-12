/* Tách từ resources/views/admin/purchase-orders/index.blade.php */

function closePreview(){ document.getElementById('poPreviewModal').style.display = 'none'; }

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
    document.getElementById('poPrintArea').innerHTML = cells;
    document.getElementById('poLabelModal').style.display = 'none';
    document.getElementById('poPreviewModal').style.display = 'flex';
    if(window.JsBarcode){
        document.querySelectorAll('#poPrintArea .bc').forEach(function(s){
            try{ JsBarcode(s, s.getAttribute('data-code') || '0', {format:'CODE128', displayValue:false, height:40, margin:0}); }catch(e){}
        });
    }
}
