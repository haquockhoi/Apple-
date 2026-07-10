@extends('layouts.admin')

@section('title', 'Bảng lương')

@section('content')
<div class="ps-page">
    <div class="ps-title">Bảng lương</div>

    <div class="ps-layout">
        <aside class="ps-filter">
            <div class="ps-filter-title">Kỳ hạn trả lương</div>
            <div class="ps-select" onclick="psToggleCycle()">
                <span id="psCycleText">Chọn kỳ hạn trả lương</span>
                <span>⌄</span>
            </div>
            <div class="ps-menu" id="psCycleMenu">
                <button onclick="psSetCycle('all', 'Chọn kỳ hạn trả lương')">Chọn kỳ hạn trả lương ✓</button>
                <button onclick="psSetCycle('monthly', 'Hàng tháng')">Hàng tháng</button>
                <button onclick="psSetCycle('custom', 'Tùy chọn')">Tùy chọn</button>
            </div>

            <div class="ps-filter-title mt">Trạng thái</div>
            <label><input type="checkbox" class="ps-status" value="creating" checked> Đang tạo</label>
            <label><input type="checkbox" class="ps-status" value="draft" checked> Tạm tính</label>
            <label><input type="checkbox" class="ps-status" value="locked" checked> Đã chốt lương</label>
            <label><input type="checkbox" class="ps-status" value="cancelled"> Đã hủy</label>
        </aside>

        <main class="ps-main">
            <div class="ps-toolbar">
                <div class="ps-search">
                    <span>⌕</span>
                    <input id="psSearch" value="{{ request('q') }}" placeholder="Theo mã, tên bảng lương">
                    <button onclick="psOpenAdvanced()">≛</button>
                    <div class="ps-advanced" id="psAdvanced">
                        <input id="psAdvSheet" placeholder="Theo mã, tên bảng lương">
                        <input id="psAdvEmp" placeholder="Theo mã, tên nhân viên">
                        <div class="ps-adv-actions"><button onclick="psApplySearch()">⌕ Lọc</button></div>
                    </div>
                </div>

                <div class="ps-spacer"></div>
                <button class="ps-btn primary-soft" onclick="psOpenCreate()">＋ Bảng tính lương</button>
               <a class="ps-btn" href="{{ route('admin.payroll-sheets.export-all') }}">⇱ Xuất file</a>
                <button class="ps-icon">☷</button>
            </div>

            <div class="ps-table-wrap">
                <table class="ps-table">
                    <thead>
                        <tr>
                            <th style="width:38px"><input type="checkbox"></th>
                            <th style="width:130px">Mã</th>
                            <th>Tên</th>
                            <th style="width:130px">Kỳ hạn trả</th>
                            <th style="width:190px">Kỳ làm việc</th>
                            <th style="width:130px;text-align:right">Tổng lương</th>
                            <th style="width:130px;text-align:right">Đã trả nhân viên</th>
                            <th style="width:130px;text-align:right">Còn cần trả</th>
                            <th style="width:120px">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="ps-summary">
                            <td></td><td></td><td></td><td></td><td></td>
                            <td class="num">{{ number_format($sheets->sum('total_salary'), 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($sheets->sum('paid_amount'), 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($sheets->sum('total_salary') - $sheets->sum('paid_amount'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>

                        @forelse($sheets as $sheet)
                            <tr class="ps-row" onclick="psToggleDetail({{ $sheet->id }})">
                                <td><input type="checkbox" onclick="event.stopPropagation()"></td>
                                <td>{{ $sheet->code }}</td>
                                <td>{{ $sheet->name }}</td>
                                <td>{{ $sheet->pay_cycle === 'monthly' ? 'Hàng tháng' : 'Tùy chọn' }}</td>
                                <td>{{ $sheet->work_from->format('d/m/Y') }} - {{ $sheet->work_to->format('d/m/Y') }}</td>
                                <td class="num">{{ number_format($sheet->total_salary, 0, ',', '.') }}</td>
                                <td class="num">{{ number_format($sheet->paid_amount, 0, ',', '.') }}</td>
                                <td class="num">{{ number_format($sheet->total_salary - $sheet->paid_amount, 0, ',', '.') }}</td>
                                <td>{{ ['creating'=>'Đang tạo','draft'=>'Tạm tính','locked'=>'Đã chốt lương','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'][$sheet->status] ?? $sheet->status }}</td>
                            </tr>
                            <tr class="ps-detail-row" id="psDetail{{ $sheet->id }}" style="display:none">
                                <td colspan="9">
                                    <div class="ps-detail">
                                        <div class="ps-tabs">
                                            <button class="active">Thông tin</button>
                                            <button>Phiếu lương</button>
                                            <button>Lịch sử thanh toán</button>
                                        </div>
                                        <div class="ps-info-grid">
                                            <div><label>Mã:</label><b>{{ $sheet->code }}</b></div>
                                            <div><label>Tên:</label><b>{{ $sheet->name }}</b></div>
                                            <div><label>Kỳ hạn trả:</label><b>{{ $sheet->pay_cycle === 'monthly' ? 'Hàng tháng' : 'Tùy chọn' }}</b></div>
                                            <div><label>Kỳ làm việc:</label><b>{{ $sheet->work_from->format('d/m/Y') }} - {{ $sheet->work_to->format('d/m/Y') }}</b></div>
                                            <div><label>Ngày tạo:</label><b>{{ $sheet->created_at?->format('d/m/Y H:i:s') }}</b></div>
                                            <div><label>Người tạo:</label><b>{{ auth()->user()->name ?? 'admin' }}</b></div>
                                            <div><label>Người lập bảng:</label><b>{{ auth()->user()->name ?? 'admin' }}</b></div>
                                            <div><label>Trạng thái:</label><b>{{ ['creating'=>'Đang tạo','draft'=>'Tạm tính','locked'=>'Đã chốt lương','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'][$sheet->status] ?? $sheet->status }}</b></div>
                                            <div><label>Tổng số nhân viên:</label><b>{{ $sheet->items_count ?? $sheet->items()->count() }}</b></div>
                                            <div><label>Tổng lương:</label><b>{{ number_format($sheet->total_salary, 0, ',', '.') }}</b></div>
                                            <div><label>Đã trả nhân viên:</label><b>{{ number_format($sheet->paid_amount, 0, ',', '.') }}</b></div>
                                            <div><label>Còn cần trả:</label><b>{{ number_format($sheet->total_salary - $sheet->paid_amount, 0, ',', '.') }}</b></div>
                                            <div><label>Phạm vi áp dụng:</label><b>{{ $sheet->scope === 'all' ? 'Tất cả nhân viên' : 'Tùy chọn' }}</b></div>
                                            <div><label>Người chốt lương:</label><b>{{ $sheet->locked_by ? 'admin' : '' }}</b></div>
                                            <div class="note"><i>Ghi chú...</i></div>
                                        </div>
                                        <div class="ps-detail-actions">
                                            @if($sheet->status !== 'cancelled')
                                                <button onclick="event.stopPropagation(); psOpenCancel({{ $sheet->id }}, '{{ $sheet->code }}')">🗑 Hủy bỏ</button>
                                            @endif
                                            <span>Dữ liệu được cập nhật vào: <b>{{ now()->format('d/m/Y H:i:s') }}</b></span>
                                            <button onclick="event.stopPropagation(); location.href='{{ route('admin.payroll-sheets.edit', $sheet) }}'">☑ Xem bảng lương</button>
                                            <a onclick="event.stopPropagation()" href="{{ route('admin.payroll-sheets.export', $sheet) }}">⇱ Xuất file</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="empty">Chưa có bảng lương</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="ps-paging">
                <span>Hiển thị</span>
              <select id="psPerPage" onchange="psChangePerPage(this.value)">
    @foreach([10,15,20,30,50,100] as $n)
        <option value="{{ $n }}" {{ request('per_page', 15) == $n ? 'selected' : '' }}>
            {{ $n }} bản ghi
        </option>
    @endforeach
</select>
                <div>{{ $sheets->links() }}</div>
            </div>
        </main>
    </div>
</div>

<div class="ps-modal" id="psCreateModal">
    <div class="ps-backdrop" onclick="psCloseCreate()"></div>
    <div class="ps-create-box">
        <div class="ps-modal-head"><h2>Thêm bảng tính lương</h2><button onclick="psCloseCreate()">×</button></div>
        <div class="ps-form">
            <label>Kỳ hạn trả lương</label>
            <select id="newPayCycle">
                <option value="monthly">Hàng tháng</option>
                <option value="custom">Tùy chọn</option>
            </select>

            <label>Kỳ làm việc</label>
            <select id="newWorkPeriod"></select>

            <label>Phạm vi áp dụng</label>
            <div class="ps-radio-row">
                <label><input type="radio" name="newScope" value="all" checked> Tất cả nhân viên</label>
                <label><input type="radio" name="newScope" value="custom"> Tùy chọn</label>
            </div>
        </div>
        <div class="ps-modal-foot">
            <button onclick="psCloseCreate()">Bỏ qua</button>
            <button class="primary" onclick="psStoreSheet()">Lưu</button>
        </div>
    </div>
</div>

<div class="ps-modal" id="psCancelModal">
    <div class="ps-backdrop" onclick="psCloseCancel()"></div>
    <div class="ps-cancel-box">
        <div class="ps-modal-head"><h2>Hủy bỏ bảng lương</h2><button onclick="psCloseCancel()">×</button></div>
        <div class="ps-cancel-text">Bạn có chắc chắn muốn hủy bảng lương <b id="psCancelCode"></b> này không?</div>
        <div class="ps-modal-foot">
            <button onclick="psCloseCancel()">Bỏ qua</button>
            <button class="primary" onclick="psCancelSheet()">Đồng ý</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/payroll-sheets/index-style-1.css') }}?v=1">

<script>
(function(){
    const CSRF = "{{ csrf_token() }}";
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
        fetch("{{ route('admin.payroll-sheets.store') }}", {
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
</script>

<link rel="stylesheet" href="{{ asset('assets/admin/payroll-sheets/index-style-2.css') }}?v=2">

@endsection
