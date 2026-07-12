// Tách thủ công từ resources/views/admin/payroll-sheets/edit.blade.php - script 1
const __apple_cfg_admin_payroll_sheets_edit_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/payroll-sheets/edit.blade.php#1', error);
        return {};
    }
})();

(function(){
    const CSRF = "" + __apple_cfg_admin_payroll_sheets_edit_blade_php_1.e0 + "";

    function num(v){ return Number(String(v || '0').replaceAll('.', '').replaceAll(',', '')) || 0; }
    function fmt(v){ return new Intl.NumberFormat('vi-VN').format(Math.round(v)); }

    window.peCalc = function(){
        let sums = {main:0,overtime:0,commission:0,allowance:0,bonus:0,income:0,deduction:0,net:0};

        document.querySelectorAll('.pe-item').forEach(function(row){
            const main = num(row.querySelector('.main_salary').value);
            const overtime = num(row.querySelector('.overtime').value);
            const commission = num(row.querySelector('.commission').value);
            const allowance = num(row.querySelector('.allowance').value);
            const bonus = num(row.querySelector('.bonus').value);
            const deduction = num(row.querySelector('.deduction').value);
            const income = main + overtime + commission + allowance + bonus;
            const net = Math.max(0, income - deduction);

            row.querySelector('.total_income').textContent = fmt(income);
            row.querySelector('.net_salary').textContent = fmt(net);

            sums.main += main; sums.overtime += overtime; sums.commission += commission;
            sums.allowance += allowance; sums.bonus += bonus; sums.income += income;
            sums.deduction += deduction; sums.net += net;
        });

        document.getElementById('sumMain').textContent = fmt(sums.main);
        document.getElementById('sumOvertime').textContent = fmt(sums.overtime);
        document.getElementById('sumCommission').textContent = fmt(sums.commission);
        document.getElementById('sumAllowance').textContent = fmt(sums.allowance);
        document.getElementById('sumBonus').textContent = fmt(sums.bonus);
        document.getElementById('sumIncome').textContent = fmt(sums.income);
        document.getElementById('sumDeduction').textContent = fmt(sums.deduction);
        document.getElementById('sumNet').textContent = fmt(sums.net);
    };

    function payload(){
        const items = [];
        document.querySelectorAll('.pe-item').forEach(function(row){
            items.push({
                id: row.dataset.id,
                main_salary: num(row.querySelector('.main_salary').value),
                overtime: num(row.querySelector('.overtime').value),
                commission: num(row.querySelector('.commission').value),
                allowance: num(row.querySelector('.allowance').value),
                bonus: num(row.querySelector('.bonus').value),
                deduction: num(row.querySelector('.deduction').value),
            });
        });
        return {items};
    }

    window.peSave = function(){
        fetch("" + __apple_cfg_admin_payroll_sheets_edit_blade_php_1.e1 + "", {
            method:'PUT',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
            body:JSON.stringify(payload())
        }).then(r=>r.json()).then(d=>{
            if(typeof appToast === 'function') appToast(d.message || 'Đã lưu', !!d.ok);
            else alert(d.message || 'Đã lưu');
        });
    };

    window.peLock = function(){
        peSave();
        setTimeout(function(){
            fetch("" + __apple_cfg_admin_payroll_sheets_edit_blade_php_1.e2 + "", {method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF}})
                .then(r=>r.json()).then(d=>{ if(d.ok) location.href="" + __apple_cfg_admin_payroll_sheets_edit_blade_php_1.e3 + ""; });
        }, 300);
    };

    window.pePay = function(){
        fetch("" + __apple_cfg_admin_payroll_sheets_edit_blade_php_1.e4 + "", {method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF}})
            .then(r=>r.json()).then(d=>{ if(d.ok) location.reload(); });
    };

    window.peFilter = function(){
        const q = document.getElementById('peSearch').value.toLowerCase();
        document.querySelectorAll('.pe-item').forEach(function(row){
            row.style.display = row.dataset.name.includes(q) ? '' : 'none';
        });
    };

    peCalc();
})();
