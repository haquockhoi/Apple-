@extends('layouts.admin')

@section('title', 'Cập nhật bảng tính lương')

@section('content')
<div class="pe-page">
    <div class="pe-head">
        <button onclick="location.href='{{ route('admin.payroll-sheets.index') }}'">‹</button>
        <h1>Cập nhật bảng tính lương</h1>
        <div class="pe-search">
            <span>⌕</span>
            <input id="peSearch" placeholder="Tìm nhân viên theo mã hoặc tên" oninput="peFilter()">
            <span>⌄</span>
        </div>
        <div class="pe-spacer"></div>
        <button class="pe-btn" onclick="peSave()">▣ Lưu tạm</button>
        <button class="pe-btn" onclick="pePay()">▣ Thanh toán</button>
        <button class="pe-btn primary" onclick="peLock()">✓ Chốt lương</button>
        <button class="pe-icon">☰</button>
    </div>

    <div class="pe-table-wrap">
        <table class="pe-table" id="peTable">
            <thead>
                <tr>
                    <th style="width:45px"></th>
                    <th style="width:60px">STT</th>
                    <th style="width:210px">Tên nhân viên</th>
                    <th>Lương chính</th>
                    <th>Làm thêm</th>
                    <th>Hoa hồng</th>
                    <th>Phụ cấp</th>
                    <th>Thưởng</th>
                    <th>Tổng thu nhập</th>
                    <th>Giảm trừ</th>
                    <th>Lương thực nhận ⓘ</th>
                </tr>
            </thead>
            <tbody>
                <tr class="pe-total">
                    <td></td><td></td><td></td>
                    <td id="sumMain">0</td>
                    <td id="sumOvertime">0</td>
                    <td id="sumCommission">0</td>
                    <td id="sumAllowance">0</td>
                    <td id="sumBonus">0</td>
                    <td id="sumIncome">0</td>
                    <td id="sumDeduction">0</td>
                    <td id="sumNet">0</td>
                </tr>

                @foreach($sheet->items as $index => $item)
                <tr class="pe-item" data-name="{{ strtolower(($item->employee->name ?? '') . ' ' . ($item->employee->code ?? '')) }}" data-id="{{ $item->id }}">
                    <td><button class="pe-trash">♲</button></td>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="pe-emp-name">{{ $item->employee->name ?? '—' }}</div>
                        <div class="pe-emp-code">{{ $item->employee->code ?? '' }}</div>
                    </td>
                    <td><input class="money main_salary" value="{{ (float)$item->main_salary }}" oninput="peCalc()"></td>
                    <td><input class="money overtime" value="{{ (float)$item->overtime }}" oninput="peCalc()"></td>
                    <td><input class="money commission" value="{{ (float)$item->commission }}" oninput="peCalc()"></td>
                    <td><input class="money allowance" value="{{ (float)$item->allowance }}" oninput="peCalc()"></td>
                    <td><input class="money bonus" value="{{ (float)$item->bonus }}" oninput="peCalc()"></td>
                    <td class="total_income">0</td>
                    <td><input class="money deduction" value="{{ (float)$item->deduction }}" oninput="peCalc()"></td>
                    <td class="net_salary">0</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
.pe-page { width:100%; }
body:has(.pe-page) .kiot-topbar,
body:has(.pe-page) .kiot-navbar,
main.kiot-admin-main:has(.pe-page){ max-width:none!important; padding-left:16px!important; padding-right:16px!important; }
.pe-head { display:flex; align-items:center; gap:10px; margin-bottom:12px; }
.pe-head > button:first-child { width:34px; height:34px; border:0; background:transparent; font-size:30px; cursor:pointer; }
.pe-head h1 { font-size:20px; margin:0 12px 0 0; }
.pe-search { position:relative; width:430px; }
.pe-search input { width:100%; height:36px; border:1px solid #cbd5e1; border-radius:7px; padding:0 36px; }
.pe-search span:first-child { position:absolute; left:12px; top:8px; color:#64748b; }
.pe-search span:last-child { position:absolute; right:12px; top:8px; color:#64748b; }
.pe-spacer { flex:1; }
.pe-btn,.pe-icon { height:36px; border:1px solid #cbd5e1; border-radius:7px; background:#fff; padding:0 14px; font-weight:700; color:#334155; cursor:pointer; }
.pe-btn.primary { background:#476781; color:#fff; border-color:#476781; }
.pe-icon { width:36px; padding:0; }
.pe-table-wrap { background:#fff; overflow:auto; min-height:600px; }
.pe-table { width:100%; min-width:1250px; border-collapse:collapse; }
.pe-table th { background:#eef3f8; height:38px; padding:0 10px; font-size:13px; text-align:left; border-bottom:1px solid #d5dee8; }
.pe-table td { height:58px; border-bottom:1px solid #e5e7eb; padding:8px 10px; }
.pe-table .pe-total td { height:42px; font-weight:800; text-align:right; }
.pe-emp-name { font-weight:700; color:#334155; }
.pe-emp-code { color:#64748b; margin-top:3px; }
.money { height:34px; width:120px; border:1px solid #cbd5e1; border-radius:7px; padding:0 10px; text-align:right; }
.total_income,.net_salary { text-align:right; font-weight:600; }
.pe-trash { border:0; background:transparent; cursor:pointer; color:#64748b; }
</style>

<script>
(function(){
    const CSRF = "{{ csrf_token() }}";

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
        fetch("{{ route('admin.payroll-sheets.update', $sheet) }}", {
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
            fetch("{{ route('admin.payroll-sheets.lock', $sheet) }}", {method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF}})
                .then(r=>r.json()).then(d=>{ if(d.ok) location.href="{{ route('admin.payroll-sheets.index') }}"; });
        }, 300);
    };

    window.pePay = function(){
        fetch("{{ route('admin.payroll-sheets.pay', $sheet) }}", {method:'POST', headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF}})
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
</script>
@endsection
