@extends('layouts.admin')

@section('title', 'Bảng hoa hồng')

@section('content')
<div class="cm-page">
    <div class="cm-title">Bảng hoa hồng</div>

    <div class="cm-layout">
        <aside class="cm-sidebar">
            <div class="cm-section-title">Kiểu hiển thị</div>
            <label class="cm-radio">
                <input type="radio" name="cmView" value="product" {{ $viewMode === 'product' ? 'checked' : '' }} onchange="cmChangeView('product')">
                Hàng hóa
            </label>
            <label class="cm-radio">
                <input type="radio" name="cmView" value="employee" {{ $viewMode === 'employee' ? 'checked' : '' }} onchange="cmChangeView('employee')">
                Nhân viên áp dụng
            </label>

            <div class="cm-section-title mt">Bảng hoa hồng</div>
            <div class="cm-search-small">
                <span>⌕</span>
                <input placeholder="Tìm kiếm bảng hoa hồng" oninput="cmFilterRule(this.value)">
            </div>

            <div class="cm-rule-list" id="cmRuleList">
                @foreach($rules as $rule)
                    <a class="cm-rule {{ $activeRule && $activeRule->id === $rule->id ? 'active' : '' }}"
                       href="{{ route('admin.commissions.index', ['view' => $viewMode, 'rule_id' => $rule->id]) }}">
                        {{ $rule->name }}
                    </a>
                @endforeach
            </div>

            <div class="cm-line"></div>
            <button type="button" class="cm-add-rule" onclick="cmOpenCreate()">⊕ Thêm bảng</button>

            @if($viewMode === 'product')
                <div class="cm-section-title mt">Nhóm hàng</div>
                <div class="cm-search-small">
                    <span>⌕</span>
                    <input placeholder="Tìm kiếm nhóm hàng">
                </div>
                <a class="cm-cat {{ empty($categoryId) ? 'active' : '' }}" href="{{ route('admin.commissions.index', ['view' => 'product', 'rule_id' => optional($activeRule)->id]) }}">Tất cả</a>
                @foreach($categories as $cat)
                    <a class="cm-cat {{ (string)$categoryId === (string)$cat->id ? 'active' : '' }}"
                       href="{{ route('admin.commissions.index', ['view' => 'product', 'rule_id' => optional($activeRule)->id, 'category_id' => $cat->id]) }}">
                        › {{ $cat->name }}
                    </a>
                @endforeach
            @else
                <div class="cm-section-title mt">Phòng ban</div>
                <div class="cm-select-disabled">Chọn phòng ban</div>
            @endif
        </aside>

        <main class="cm-main">
            <div class="cm-actions">
                <button class="cm-btn" onclick="cmOpenImport()">↪ Import</button>
                <a class="cm-btn" href="{{ route('admin.commissions.export', ['view' => $viewMode, 'rule_id' => optional($activeRule)->id]) }}">↱ Xuất file</a>
                <button class="cm-icon">☷</button>
            </div>

            <div class="cm-table-card">
                <table class="cm-table">
                    @if($viewMode === 'product')
                        <thead>
                            <tr>
                                <th style="width:42px"><input type="checkbox" checked></th>
                                <th style="width:150px">Mã hàng</th>
                                <th>Tên hàng</th>
                                <th style="width:140px">Đơn vị tính</th>
                                <th style="width:150px;text-align:right">Giá bán chung</th>
                                <th style="width:150px;text-align:right">Giá vốn</th>
                                <th style="width:170px;text-align:right">Lợi nhuận tạm tính ⓘ</th>
                                <th style="width:130px;text-align:right">% hoa hồng</th>
                            </tr>
                            <tr class="cm-filter-row">
                                <td></td>
                                <td><input placeholder="Tìm kiếm mã hàng" value="{{ $q }}"></td>
                                <td><input placeholder="Tìm kiếm tên hàng" value="{{ $q }}"></td>
                                <td colspan="5"></td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $p)
                                @php
                                    $item = $commissionMap->get($p->id);
                                    $sell = (float)($p->selling_price ?? 0);
                                    $cost = (float)($p->import_price ?? 0);
                                @endphp
                                <tr class="cm-data-row" data-id="{{ $p->id }}">
                                    <td><input type="checkbox"></td>
                                    <td>{{ $p->code }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->unit }}</td>
                                    <td class="num">{{ number_format($sell, 0, ',', '.') }}</td>
                                    <td class="num">{{ number_format($cost, 0, ',', '.') }}</td>
                                    <td class="num">{{ number_format($sell - $cost, 0, ',', '.') }}</td>
                                    <td><input class="cm-money cm-percent" value="{{ (float)($item->commission_percent ?? 0) }}"></td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="cm-empty">Không tìm thấy kết quả phù hợp</td></tr>
                            @endforelse
                        </tbody>
                    @else
                        <thead>
                            <tr>
                                <th style="width:42px"><input type="checkbox" checked></th>
                                <th style="width:160px">Loại hình</th>
                                <th style="width:170px">Mã nhân viên</th>
                                <th>Tên nhân viên</th>
                                <th style="width:170px">Phòng ban</th>
                                <th style="width:220px">Bảng hoa hồng áp dụng</th>
                                <th style="width:130px;text-align:right">% hoa hồng</th>
                            </tr>
                            <tr class="cm-filter-row">
                                <td></td>
                                <td></td>
                                <td colspan="2"><input placeholder="Tìm kiếm tên nhân viên, mã nhân viên" value="{{ $q }}"></td>
                                <td colspan="4"></td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $e)
                                @php $item = $commissionMap->get($e->id); @endphp
                                <tr class="cm-data-row" data-id="{{ $e->id }}">
                                    <td><input type="checkbox"></td>
                                    <td>Nhân viên áp dụng</td>
                                    <td>{{ $e->code }}</td>
                                    <td>{{ $e->name }}</td>
                                    <td>{{ $e->department }}</td>
                                    <td>{{ $activeRule->name ?? 'Chưa chọn bảng' }}</td>
                                    <td><input class="cm-money cm-percent" value="{{ (float)($item->commission_percent ?? 0) }}"></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="cm-empty">Không tìm thấy kết quả phù hợp</td></tr>
                            @endforelse
                        </tbody>
                    @endif
                </table>
            </div>

            @if($activeRule)
                <div class="cm-save-bar">
                    <span>Đang áp dụng bảng: <b>{{ $activeRule->name }}</b></span>
                    <button onclick="cmSaveItems()">Lưu hoa hồng</button>
                </div>
            @endif
        </main>
    </div>
</div>

<div class="cm-modal" id="cmCreateModal">
    <div class="cm-backdrop" onclick="cmCloseCreate()"></div>
    <div class="cm-create-box">
        <div class="cm-modal-head">
            <h2>Thêm mới điều kiện hoa hồng</h2>
            <button onclick="cmCloseCreate()">×</button>
        </div>
        <div class="cm-form">
            <label>Tên</label>
            <input id="cmNewName">

            <label>Phạm vi áp dụng</label>
            <div class="cm-form-radios">
                <label><input type="radio" name="cmScope" value="all" checked> Toàn hệ thống</label>
                <label><input type="radio" name="cmScope" value="branch"> Chi nhánh</label>
            </div>
            <input id="cmBranchName" class="cm-branch" placeholder="Chọn chi nhánh áp dụng" disabled>

            <label>Trạng thái</label>
            <div class="cm-form-radios">
                <label><input type="radio" name="cmStatus" value="active" checked> Áp dụng</label>
                <label><input type="radio" name="cmStatus" value="inactive"> Ngừng áp dụng</label>
            </div>
        </div>
        <div class="cm-modal-foot">
            <button onclick="cmCloseCreate()">Bỏ qua</button>
            <button class="primary" onclick="cmStoreRule()">Lưu</button>
        </div>
    </div>
</div>

<div class="cm-modal" id="cmImportModal">
    <div class="cm-backdrop" onclick="cmCloseImport()"></div>
    <div class="cm-import-box">
        <div class="cm-modal-head">
            <h2>Thêm sản phẩm từ file excel</h2>
            <button onclick="cmCloseImport()">×</button>
        </div>
        <form id="cmImportForm" enctype="multipart/form-data">
    <div class="cm-import-body">
        Tải về file mẫu: <a href="javascript:void(0)">Excel file</a>

        <input
            type="file"
            id="cmImportFile"
            name="file"
            accept=".xlsx,.xls,.csv"
            style="display:none"
            onchange="cmShowImportFileName(this)"
        >

        <div id="cmImportFileName" style="margin-top:16px;color:#334155;font-weight:700;"></div>
    </div>

    <div class="cm-modal-foot">
        <button type="button" class="primary" onclick="document.getElementById('cmImportFile').click()">
            Chọn file dữ liệu
        </button>

        <button type="button" class="primary" onclick="cmSubmitImport()">
            Import
        </button>
    </div>
</form>
    </div>
</div>

<style>
.cm-page {
    width: 100%;
    max-width: 1360px;
    margin: 0 auto;
    padding-bottom: 40px;
}
body:has(.cm-page) .kiot-topbar,
body:has(.cm-page) .kiot-navbar,
main.kiot-admin-main:has(.cm-page) {
    max-width: none !important;
    padding-left: 120px !important;
    padding-right: 120px !important;
}
.cm-title { font-size: 18px; font-weight: 800; margin: 0 0 14px; color: #0f172a; }
.cm-layout { display: grid; grid-template-columns: 220px minmax(0,1fr); gap: 10px; }
.cm-sidebar { background: #fff; border-radius: 8px; padding: 14px 12px; min-height: 620px; }
.cm-section-title { font-weight: 800; margin: 0 0 10px; color: #0f172a; }
.cm-section-title.mt { margin-top: 24px; }
.cm-radio { display:block; margin:11px 0; color:#334155; }
.cm-radio input { accent-color:#476781; }
.cm-search-small { height:34px; border:1px solid #cbd5e1; border-radius:7px; display:flex; align-items:center; gap:7px; padding:0 9px; background:#fff; }
.cm-search-small input { border:0; outline:0; min-width:0; width:100%; }
.cm-rule-list { margin-top:10px; max-height:120px; overflow:auto; }
.cm-rule { display:block; padding:8px 9px; border-radius:6px; color:#334155; text-decoration:none; font-weight:600; }
.cm-rule.active,.cm-rule:hover { background:#eef3f8; color:#0b74de; }
.cm-line { border-top:1px solid #d8dee6; margin:18px 0 10px; }
.cm-add-rule { border:0; background:transparent; font-weight:800; cursor:pointer; padding:7px 0; }
.cm-cat { display:block; padding:7px 4px; color:#0f172a; text-decoration:none; }
.cm-cat.active { font-weight:800; }
.cm-select-disabled { height:34px; border:1px solid #cbd5e1; border-radius:7px; display:flex; align-items:center; padding:0 10px; color:#64748b; background:#f8fafc; }

.cm-main { min-width:0; }
.cm-actions { height:34px; display:flex; justify-content:flex-end; gap:8px; margin-bottom:12px; }
.cm-btn,.cm-icon { height:34px; border:1px solid #cbd5e1; background:#fff; border-radius:7px; padding:0 14px; font-weight:700; color:#334155; text-decoration:none; display:inline-flex; align-items:center; cursor:pointer; }
.cm-icon { width:34px; padding:0; justify-content:center; }
.cm-table-card { background:#fff; border:1px solid #e2e8f0; border-radius:8px; overflow:auto; min-height:610px; }
.cm-table { width:100%; border-collapse:collapse; min-width:940px; }
.cm-table th { background:#eef3f8; height:38px; padding:0 12px; text-align:left; font-size:13px; color:#0f172a; }
.cm-table td { height:44px; padding:7px 12px; border-bottom:1px solid #e5e7eb; color:#334155; font-size:14px; }
.cm-filter-row td { height:42px; border-bottom:1px solid #d5dee8; }
.cm-filter-row input {
    height: 30px;
    border: 0;
    border-bottom: 1px solid #d9e2ef;
    outline: 0;
    width: 100%;
    max-width: 100%;
    padding: 0 4px;
    background: transparent;
    font-size: 11px;
    color: #334155;
    box-sizing: border-box;
}

.cm-filter-row input::placeholder {
    font-size: 11px;
    color: #9aa5b1;
}
.cm-empty { text-align:center; color:#64748b; padding:22px!important; }
.cm-table .num { text-align:right; }
.cm-money { width:90px; height:30px; border:1px solid #cbd5e1; border-radius:7px; text-align:right; padding:0 8px; }
.cm-save-bar { margin-top:10px; height:42px; display:flex; justify-content:flex-end; align-items:center; gap:12px; }
.cm-save-bar button { height:34px; border:0; border-radius:7px; padding:0 16px; background:#476781; color:#fff; font-weight:800; cursor:pointer; }

.cm-modal { display:none; position:fixed; inset:0; z-index:9999; }
.cm-modal.open { display:block; }
.cm-backdrop { position:absolute; inset:0; background:rgba(0,0,0,.52); }
.cm-create-box,.cm-import-box { position:relative; margin:70px auto; background:#fff; border-radius:10px; box-shadow:0 20px 60px rgba(0,0,0,.25); }
.cm-create-box { width:570px; }
.cm-import-box { width:430px; }
.cm-modal-head { height:58px; display:flex; align-items:center; justify-content:space-between; padding:0 20px; }
.cm-modal-head h2 { margin:0; font-size:18px; font-weight:800; }
.cm-modal-head button { border:0; background:transparent; font-size:24px; cursor:pointer; }
.cm-form { display:grid; grid-template-columns:110px 1fr; gap:16px; padding:12px 20px 28px; align-items:center; }
.cm-form > label { font-weight:800; }
.cm-form input[type="text"], .cm-form > input { height:34px; border:1px solid #cbd5e1; border-radius:7px; padding:0 10px; }
.cm-form-radios { display:flex; flex-direction:column; gap:12px; }
.cm-form-radios label { font-weight:500; }
.cm-form-radios input { accent-color:#476781; }
.cm-branch { grid-column:2; background:#f1f5f9; color:#64748b; }
.cm-import-body { padding:20px; min-height:72px; }
.cm-modal-foot { height:56px; border-top:1px solid #e5e7eb; display:flex; justify-content:flex-end; align-items:center; gap:8px; padding:0 20px; }
.cm-modal-foot button { height:36px; padding:0 16px; border:1px solid #cbd5e1; border-radius:7px; background:#fff; font-weight:800; cursor:pointer; }
.cm-modal-foot button.primary { background:#476781; color:#fff; border-color:#476781; }
</style>

<script>
(function(){
    const CSRF = "{{ csrf_token() }}";
    const ACTIVE_RULE_ID = "{{ optional($activeRule)->id }}";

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

        fetch("{{ route('admin.commissions.store-rule') }}", {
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
                view: "{{ $viewMode }}",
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
    formData.append('view', "{{ $viewMode }}");
    formData.append('rule_id', "{{ optional($activeRule)->id }}");

    fetch("{{ route('admin.commissions.import') }}", {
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
</script>
@endsection
