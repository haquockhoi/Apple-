// Tách thủ công từ resources/views/admin/payroll-sheets/index.blade.php - script 1
const __apple_cfg_admin_payroll_sheets_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/payroll-sheets/index.blade.php#1', error);
        return {};
    }
})();

(function(){
    const CSRF = "" + __apple_cfg_admin_payroll_sheets_index_blade_php_1.e0 + "";
    let cancelId = null;

    function dmy(d){ return String(d.getDate()).padStart(2,'0') + '/' + String(d.getMonth()+1).padStart(2,'0') + '/' + d.getFullYear(); }
    function iso(d){ return d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0'); }

    window.psToast = function(msg){ if(typeof appToast === 'function') appToast(msg, true); else alert(msg); };

    window.psToggleCycle = function(){ document.getElementById('psCycleMenu').classList.toggle('open'); };
    window.psSetCycle = function(value, label){
        document.getElementById('psCycleText').textContent = label;
        document.getElementById('psCycleMenu').classList.remove('open');
        const url = new URL(location.href);
        if(value === 'all') url.searchParams.delete('pay_cycle'); else url.searchParams.set('pay_cycle', value);
        location.href = url.toString();
    };

    window.psOpenAdvanced = function(){ document.getElementById('psAdvanced').classList.toggle('open'); };
    window.psApplySearch = function(){
        const v = document.getElementById('psAdvSheet').value || document.getElementById('psSearch').value;
        const url = new URL(location.href);
        if(v) url.searchParams.set('q', v); else url.searchParams.delete('q');
        location.href = url.toString();
    };

    document.getElementById('psSearch')?.addEventListener('keydown', function(e){
        if(e.key === 'Enter') psApplySearch();
    });

    document.querySelectorAll('.ps-status').forEach(function(cb){
        cb.addEventListener('change', function(){
            const url = new URL(location.href);
            url.searchParams.delete('status[]');
            document.querySelectorAll('.ps-status:checked').forEach(function(x){
                url.searchParams.append('status[]', x.value);
            });
            location.href = url.toString();
        });
    });

    window.psToggleDetail = function(id){
        const row = document.getElementById('psDetail' + id);
        if(!row) return;
        row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
    };

    function fillPeriods(){
        const sel = document.getElementById('newWorkPeriod');
        if(!sel) return;
        sel.innerHTML = '';
        const now = new Date();
        for(let i=-2;i<=2;i++){
            const d = new Date(now.getFullYear(), now.getMonth()+i, 1);
            const from = new Date(d.getFullYear(), d.getMonth(), 1);
            const to = new Date(d.getFullYear(), d.getMonth()+1, 0);
            const opt = document.createElement('option');
            opt.value = iso(from) + '|' + iso(to);
            opt.textContent = dmy(from) + ' - ' + dmy(to);
            if(i === 0) opt.selected = true;
            sel.appendChild(opt);
        }
    }

    window.psOpenCreate = function(){ fillPeriods(); document.getElementById('psCreateModal').classList.add('open'); };
    window.psCloseCreate = function(){ document.getElementById('psCreateModal').classList.remove('open'); };

    window.psStoreSheet = function(){
        const [from,to] = document.getElementById('newWorkPeriod').value.split('|');
        const scope = document.querySelector('input[name="newScope"]:checked')?.value || 'all';
        fetch("" + __apple_cfg_admin_payroll_sheets_index_blade_php_1.e1 + "", {
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({
                pay_cycle: document.getElementById('newPayCycle').value,
                work_from: from,
                work_to: to,
                scope: scope
            })
        }).then(r=>r.json()).then(d=>{
            if(d.ok && d.redirect) location.href = d.redirect;
            else psToast(d.message || 'Không tạo được bảng lương');
        }).catch(()=>psToast('Không kết nối được máy chủ'));
    };

    window.psOpenCancel = function(id, code){
        cancelId = id;
        document.getElementById('psCancelCode').textContent = code;
        document.getElementById('psCancelModal').classList.add('open');
    };
    window.psCloseCancel = function(){ cancelId = null; document.getElementById('psCancelModal').classList.remove('open'); };
    window.psCancelSheet = function(){
        if(!cancelId) return;
        fetch('/admin/payroll-sheets/' + cancelId + '/cancel', {
            method:'POST',
            headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF}
        }).then(r=>r.json()).then(d=>{
            if(d.ok) location.reload();
            else psToast(d.message || 'Không hủy được bảng lương');
        }).catch(()=>psToast('Không kết nối được máy chủ'));
    };
    window.psChangePerPage = function (value) {
    const url = new URL(location.href);
    url.searchParams.set('per_page', value);
    location.href = url.toString();
};
})();
