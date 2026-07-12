// Tách thủ công từ resources/views/admin/commissions/index.blade.php - script 1
const __apple_cfg_admin_commissions_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/commissions/index.blade.php#1', error);
        return {};
    }
})();

(function(){
    const CSRF = "" + __apple_cfg_admin_commissions_index_blade_php_1.e0 + "";
    const ACTIVE_RULE_ID = "" + __apple_cfg_admin_commissions_index_blade_php_1.e1 + "";

    function toast(msg, ok = true) {
        if (typeof appToast === 'function') appToast(msg, ok);
        else alert(msg);
    }

    window.cmChangeView = function(view) {
        const url = new URL(location.href);
        url.searchParams.set('view', view);
        location.href = url.toString();
    };

    window.cmFilterRule = function(q) {
        q = String(q || '').toLowerCase();
        document.querySelectorAll('.cm-rule').forEach(function(a){
            a.style.display = a.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    };

    window.cmOpenCreate = function(){ document.getElementById('cmCreateModal').classList.add('open'); };
    window.cmCloseCreate = function(){ document.getElementById('cmCreateModal').classList.remove('open'); };
    window.cmOpenImport = function(){ document.getElementById('cmImportModal').classList.add('open'); };
    window.cmCloseImport = function(){ document.getElementById('cmImportModal').classList.remove('open'); };

    document.querySelectorAll('input[name="cmScope"]').forEach(function(radio){
        radio.addEventListener('change', function(){
            const branch = document.getElementById('cmBranchName');
            branch.disabled = this.value !== 'branch';
            branch.style.background = this.value === 'branch' ? '#fff' : '#f1f5f9';
        });
    });
    

    window.cmStoreRule = function(){
        const name = document.getElementById('cmNewName').value.trim();
        if (!name) return toast('Vui lòng nhập tên điều kiện hoa hồng', false);

        fetch("" + __apple_cfg_admin_commissions_index_blade_php_1.e2 + "", {
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({
                name,
                scope: document.querySelector('input[name="cmScope"]:checked').value,
                branch_name: document.getElementById('cmBranchName').value,
                status: document.querySelector('input[name="cmStatus"]:checked').value
            })
        }).then(r=>r.json()).then(d=>{
            if (d.ok) {
                const url = new URL(location.href);
                url.searchParams.set('rule_id', d.rule_id);
                location.href = url.toString();
            } else toast(d.message || 'Không tạo được bảng hoa hồng', false);
        }).catch(()=>toast('Không kết nối được máy chủ', false));
    };

    window.cmSaveItems = function(){
        if (!ACTIVE_RULE_ID) return toast('Vui lòng tạo hoặc chọn bảng hoa hồng trước', false);

        const items = [];
        document.querySelectorAll('.cm-data-row').forEach(function(row){
            items.push({
                id: row.dataset.id,
                commission_percent: Number(row.querySelector('.cm-percent')?.value || 0),
                commission_amount: 0
            });
        });

        fetch('/admin/commissions/' + ACTIVE_RULE_ID + '/items', {
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify({
                view: "" + __apple_cfg_admin_commissions_index_blade_php_1.e3 + "",
                items
            })
        }).then(r=>r.json()).then(d=>toast(d.message || 'Đã lưu', !!d.ok))
          .catch(()=>toast('Không kết nối được máy chủ', false));
    };
    window.cmShowImportFileName = function(input) {
    const file = input.files && input.files[0];
    document.getElementById('cmImportFileName').textContent = file ? file.name : '';
};

window.cmSubmitImport = function() {
    const input = document.getElementById('cmImportFile');
    if (!input.files || !input.files[0]) {
        toast('Vui lòng chọn file dữ liệu', false);
        return;
    }

    const formData = new FormData();
    formData.append('file', input.files[0]);
    formData.append('view', "" + __apple_cfg_admin_commissions_index_blade_php_1.e3 + "");
    formData.append('rule_id', "" + __apple_cfg_admin_commissions_index_blade_php_1.e1 + "");

    fetch("" + __apple_cfg_admin_commissions_index_blade_php_1.e4 + "", {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF
        },
        body: formData
    })
    .then(r => r.json())
    .then(d => {
        toast(d.message || 'Đã import file', !!d.ok);
        if (d.ok) setTimeout(() => location.reload(), 700);
    })
    .catch(() => toast('Không import được file', false));
};
})();
