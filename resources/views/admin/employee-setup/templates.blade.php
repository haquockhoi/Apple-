@extends('layouts.admin')
@section('title', 'Thiết lập nhân viên')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>
    <div class="emp-setup-layout">
        @include('admin.employee-setup._shell', ['active' => 'salary'])

        <section class="emp-setup-main">
            <div class="dl-head">
                <a href="{{ route('admin.employee-setup.salary-config') }}" class="dl-back" title="Quay lại">‹</a>
                <h2 class="dl-title">Danh sách mẫu lương</h2>
                <button type="button" class="dl-add-btn" onclick="tplOpen()">+ Thêm mẫu lương</button>
            </div>
            <table class="dl-table">
                <thead><tr><th style="width:60px;">STT</th><th>Tên mẫu lương</th><th>Nhân viên áp dụng</th><th style="width:100px;">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($templates as $i => $t)
                        <tr data-id="{{ $t->id }}" data-name="{{ $t->name }}"
                            data-bonus="{{ $t->has_bonus ? 1 : 0 }}" data-commission="{{ $t->has_commission ? 1 : 0 }}"
                            data-allowance="{{ $t->has_allowance ? 1 : 0 }}" data-deduction="{{ $t->has_deduction ? 1 : 0 }}"
                            data-config="{{ json_encode($t->config ?? []) }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $t->name }}</td>
                            <td>0 nhân viên</td>
                            <td class="dl-actions">
                                <button type="button" class="dl-icon" onclick="tplEdit(this)" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" onclick="tplDelete({{ $t->id }})" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="dl-empty">Không có kết quả phù hợp</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</div>

<div id="tplModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="tplClose()"></div>
    <div class="emp-modal-dialog" style="width:min(880px,calc(100vw - 32px));">
        <div class="emp-modal-head"><h3 id="tplTitle">Thêm mới mẫu áp dụng</h3><button type="button" class="emp-modal-x" onclick="tplClose()">&times;</button></div>
        <div class="emp-modal-body">
            <div class="tpl-row"><label class="tpl-row-label">Mẫu áp dụng</label><input type="text" id="tplName" class="tpl-name" placeholder="VD: Mẫu lương nhân viên hành chính"></div>

            {{-- Thưởng --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Thưởng</div><div class="tpl-card-sub">Thiết lập thưởng theo doanh thu cho nhân viên</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplBonus" onchange="tplToggle('bonus')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secBonus" style="display:none;">
                    <div class="tpl-grid2">
                        <div class="emp-field"><label>Loại thưởng</label><select id="bonusType"><option value="personal_revenue">Theo doanh thu cá nhân</option><option value="store_revenue">Theo doanh thu cửa hàng</option></select></div>
                        <div class="emp-field"><label>Hình thức</label><select id="bonusMethod"><option value="total_revenue">Tính theo mức tổng doanh thu</option><option value="each_level">Tính theo từng mức đạt được</option></select></div>
                    </div>
                    <table class="tpl-tbl"><thead><tr><th>Loại hình</th><th>Doanh thu</th><th>Thưởng</th><th style="width:40px;"></th></tr></thead><tbody id="bonusRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addBonusRow()">+ Thêm thưởng</a>
                </div>
            </div>

            {{-- Hoa hồng --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Hoa hồng</div><div class="tpl-card-sub">Thiết lập mức hoa hồng theo sản phẩm hoặc dịch vụ</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplCommission" onchange="tplToggle('commission')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secCommission" style="display:none;">
                    <table class="tpl-tbl"><thead><tr><th>Loại hình</th><th>Doanh thu</th><th>Hoa hồng thụ hưởng</th><th style="width:40px;"></th></tr></thead><tbody id="commissionRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addCommissionRow()">+ Thêm hoa hồng</a>
                </div>
            </div>

            {{-- Phụ cấp --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Phụ cấp</div><div class="tpl-card-sub">Thiết lập khoản hỗ trợ làm việc như ăn trưa, đi lại, điện thoại, ...</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplAllowance" onchange="tplToggle('allowance')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secAllowance" style="display:none;">
                    <table class="tpl-tbl"><thead><tr><th>Tên phụ cấp</th><th>Loại phụ cấp</th><th>Phụ cấp thụ hưởng</th><th style="width:40px;"></th></tr></thead><tbody id="allowanceRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addAllowanceRow()">+ Thêm phụ cấp</a>
                </div>
            </div>

            {{-- Giảm trừ --}}
            <div class="tpl-sec">
                <div class="tpl-sec-head">
                    <div><div class="tpl-card-title">Giảm trừ</div><div class="tpl-card-sub">Thiết lập khoản giảm trừ như đi muộn, về sớm, vi phạm nội quy, ...</div></div>
                    <label class="emp-switch"><input type="checkbox" id="tplDeduction" onchange="tplToggle('deduction')"><span class="emp-switch-slider"></span></label>
                </div>
                <div class="tpl-sec-body" id="secDeduction" style="display:none;">
                    <table class="tpl-tbl"><thead><tr><th>Tên giảm trừ</th><th>Loại giảm trừ</th><th>Khoản giảm trừ</th><th style="width:40px;"></th></tr></thead><tbody id="deductionRows"></tbody></table>
                    <a class="tpl-addrow" onclick="addDeductionRow()">+ Thêm giảm trừ</a>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" onclick="tplClose()">Bỏ qua</button><button type="button" class="emp-btn-save" id="tplSaveBtn" onclick="tplSave()">Lưu</button></div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/templates.blade-style-1-aec1df09.css') }}?v=1">

<script>
const TPL_ALLOWANCES = @json($allowances);
const TPL_DEDUCTIONS = @json($deductions);
(function () {
    const CSRF = "{{ csrf_token() }}";
    const STORE = "{{ route('admin.employee-setup.template-list.store') }}";
    const BASE = "{{ url('admin/employee-setup/mau-luong') }}";
    const modal = document.getElementById('tplModal');
    let editId = null;

    function esc(s) { return (s || '').replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
    function money(n) { return (+(String(n).replace(/\D/g, '')) || 0).toLocaleString('vi-VN'); }
    function intVal(s) { return parseInt(String(s).replace(/\D/g, ''), 10) || 0; }
    const DEL = '<button type="button" class="tpl-delrow" onclick="this.closest(\'tr\').remove()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>';
    window.tplFmt = function (i) { const v = i.value.replace(/\D/g, ''); i.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : ''; };

    function allowanceOpts(sel) { let h = '<option value="">Chọn loại phụ cấp</option>'; TPL_ALLOWANCES.forEach(function (a) { h += '<option value="' + a.id + '"' + (String(a.id) === String(sel) ? ' selected' : '') + '>' + esc(a.name) + '</option>'; }); return h; }
    function deductionOpts(sel) { let h = '<option value="">Chọn loại giảm trừ</option>'; TPL_DEDUCTIONS.forEach(function (d) { h += '<option value="' + d.id + '"' + (String(d.id) === String(sel) ? ' selected' : '') + '>' + esc(d.name) + '</option>'; }); return h; }

    window.addBonusRow = function (d) { d = d || {}; const tr = document.createElement('tr'); tr.innerHTML =
        '<td><input type="text" class="tpl-in b-kind" value="' + esc(d.kind || 'Tư vấn bán hàng') + '"></td>' +
        '<td><div class="tpl-from"><span>Từ</span><input type="text" class="tpl-in b-from" inputmode="numeric" value="' + money(d.from || 0) + '" oninput="tplFmt(this)"></div></td>' +
        '<td><div class="tpl-from"><input type="text" class="tpl-in b-val" inputmode="numeric" value="' + (intVal(d.value || 0)) + '"><span>% Doanh thu</span></div></td>' +
        '<td>' + DEL + '</td>'; document.getElementById('bonusRows').appendChild(tr); };

    window.addCommissionRow = function (d) { d = d || {}; const tr = document.createElement('tr'); tr.innerHTML =
        '<td><input type="text" class="tpl-in c-kind" value="' + esc(d.kind || 'Tư vấn bán hàng') + '"></td>' +
        '<td><div class="tpl-from"><span>Từ</span><input type="text" class="tpl-in c-from" inputmode="numeric" value="' + money(d.from || 0) + '" oninput="tplFmt(this)"></div></td>' +
        '<td><div class="tpl-from"><input type="text" class="tpl-in c-val" inputmode="numeric" value="' + (intVal(d.value || 0)) + '"><span>% hoa hồng</span></div></td>' +
        '<td>' + DEL + '</td>'; document.getElementById('commissionRows').appendChild(tr); };

    window.addAllowanceRow = function (d) { d = d || {}; const tr = document.createElement('tr'); tr.innerHTML =
        '<td><select class="a-id">' + allowanceOpts(d.allowance_id) + '</select></td>' +
        '<td><select class="a-type"><option value="fixed_daily"' + (d.type === 'fixed_daily' ? ' selected' : '') + '>Phụ cấp cố định theo ngày</option><option value="fixed_monthly"' + (!d.type || d.type === 'fixed_monthly' ? ' selected' : '') + '>Phụ cấp hàng tháng cố định</option><option value="monthly_standard_day"' + (d.type === 'monthly_standard_day' ? ' selected' : '') + '>Hàng tháng theo ngày công chuẩn</option></select></td>' +
        '<td><input type="text" class="tpl-in a-amount" inputmode="numeric" value="' + money(d.amount || 0) + '" oninput="tplFmt(this)"></td>' +
        '<td>' + DEL + '</td>'; document.getElementById('allowanceRows').appendChild(tr); };

    window.addDeductionRow = function (d) { d = d || {}; const tr = document.createElement('tr'); tr.innerHTML =
        '<td><select class="d-id">' + deductionOpts(d.deduction_id) + '</select></td>' +
        '<td><select class="d-type"><option value="late"' + (!d.type || d.type === 'late' ? ' selected' : '') + '>Đi muộn</option><option value="early"' + (d.type === 'early' ? ' selected' : '') + '>Về sớm</option><option value="fixed"' + (d.type === 'fixed' ? ' selected' : '') + '>Cố định</option></select></td>' +
        '<td><input type="text" class="tpl-in d-amount" inputmode="numeric" value="' + money(d.amount || 0) + '" oninput="tplFmt(this)"></td>' +
        '<td>' + DEL + '</td>'; document.getElementById('deductionRows').appendChild(tr); };

    const MAP = {
        bonus: { cb: 'tplBonus', body: 'secBonus', rows: 'bonusRows', add: window.addBonusRow },
        commission: { cb: 'tplCommission', body: 'secCommission', rows: 'commissionRows', add: window.addCommissionRow },
        allowance: { cb: 'tplAllowance', body: 'secAllowance', rows: 'allowanceRows', add: window.addAllowanceRow },
        deduction: { cb: 'tplDeduction', body: 'secDeduction', rows: 'deductionRows', add: window.addDeductionRow },
    };

    window.tplToggle = function (sec) {
        const m = MAP[sec];
        const on = document.getElementById(m.cb).checked;
        document.getElementById(m.body).style.display = on ? 'block' : 'none';
        if (on && document.getElementById(m.rows).children.length === 0) m.add();
    };

    function clearAll() {
        ['bonusRows', 'commissionRows', 'allowanceRows', 'deductionRows'].forEach(function (id) { document.getElementById(id).innerHTML = ''; });
        ['tplBonus', 'tplCommission', 'tplAllowance', 'tplDeduction'].forEach(function (id) { document.getElementById(id).checked = false; });
        ['secBonus', 'secCommission', 'secAllowance', 'secDeduction'].forEach(function (id) { document.getElementById(id).style.display = 'none'; });
        document.getElementById('bonusType').value = 'personal_revenue';
        document.getElementById('bonusMethod').value = 'total_revenue';
    }

    window.tplOpen = function () {
        editId = null;
        document.getElementById('tplTitle').textContent = 'Thêm mới mẫu áp dụng';
        document.getElementById('tplName').value = '';
        clearAll();
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.tplEdit = function (btn) {
        const tr = btn.closest('tr');
        editId = tr.getAttribute('data-id');
        document.getElementById('tplTitle').textContent = 'Sửa mẫu áp dụng';
        document.getElementById('tplName').value = tr.getAttribute('data-name') || '';
        clearAll();
        let cfg = {}; try { cfg = JSON.parse(tr.getAttribute('data-config') || '{}'); } catch (e) { cfg = {}; }

        if (tr.getAttribute('data-bonus') === '1') {
            document.getElementById('tplBonus').checked = true; document.getElementById('secBonus').style.display = 'block';
            if (cfg.bonus) { document.getElementById('bonusType').value = cfg.bonus.type || 'personal_revenue'; document.getElementById('bonusMethod').value = cfg.bonus.method || 'total_revenue'; (cfg.bonus.rows || []).forEach(addBonusRow); }
            if (document.getElementById('bonusRows').children.length === 0) addBonusRow();
        }
        if (tr.getAttribute('data-commission') === '1') {
            document.getElementById('tplCommission').checked = true; document.getElementById('secCommission').style.display = 'block';
            ((cfg.commission && cfg.commission.rows) || []).forEach(addCommissionRow);
            if (document.getElementById('commissionRows').children.length === 0) addCommissionRow();
        }
        if (tr.getAttribute('data-allowance') === '1') {
            document.getElementById('tplAllowance').checked = true; document.getElementById('secAllowance').style.display = 'block';
            ((cfg.allowance && cfg.allowance.rows) || []).forEach(addAllowanceRow);
            if (document.getElementById('allowanceRows').children.length === 0) addAllowanceRow();
        }
        if (tr.getAttribute('data-deduction') === '1') {
            document.getElementById('tplDeduction').checked = true; document.getElementById('secDeduction').style.display = 'block';
            ((cfg.deduction && cfg.deduction.rows) || []).forEach(addDeductionRow);
            if (document.getElementById('deductionRows').children.length === 0) addDeductionRow();
        }
        modal.classList.add('open'); document.body.style.overflow = 'hidden';
    };

    window.tplClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    function collect(rowsId, fn) { const out = []; document.querySelectorAll('#' + rowsId + ' tr').forEach(function (tr) { out.push(fn(tr)); }); return out; }

    window.tplSave = function () {
        const name = document.getElementById('tplName').value.trim();
        if (!name) { appToast('Vui lòng nhập tên mẫu áp dụng', false); return; }
        const hasBonus = document.getElementById('tplBonus').checked;
        const hasComm = document.getElementById('tplCommission').checked;
        const hasAllow = document.getElementById('tplAllowance').checked;
        const hasDed = document.getElementById('tplDeduction').checked;

        const config = {
            bonus: { type: document.getElementById('bonusType').value, method: document.getElementById('bonusMethod').value, rows: collect('bonusRows', function (tr) { return { kind: tr.querySelector('.b-kind').value, from: intVal(tr.querySelector('.b-from').value), value: intVal(tr.querySelector('.b-val').value) }; }) },
            commission: { rows: collect('commissionRows', function (tr) { return { kind: tr.querySelector('.c-kind').value, from: intVal(tr.querySelector('.c-from').value), value: intVal(tr.querySelector('.c-val').value) }; }) },
            allowance: { rows: collect('allowanceRows', function (tr) { return { allowance_id: tr.querySelector('.a-id').value || null, type: tr.querySelector('.a-type').value, amount: intVal(tr.querySelector('.a-amount').value) }; }) },
            deduction: { rows: collect('deductionRows', function (tr) { return { deduction_id: tr.querySelector('.d-id').value || null, type: tr.querySelector('.d-type').value, amount: intVal(tr.querySelector('.d-amount').value) }; }) },
        };

        const payload = { name: name, has_bonus: hasBonus, has_commission: hasComm, has_allowance: hasAllow, has_deduction: hasDed, config: config };
        const url = editId ? (BASE + '/' + editId) : STORE;
        const btn = document.getElementById('tplSaveBtn'); btn.disabled = true;
        fetch(url, { method: editId ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify(payload) })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
            .then(function (r) { btn.disabled = false; if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); tplClose(); setTimeout(function () { location.reload(); }, 500); } else appToast(r.d.message || 'Có lỗi xảy ra', false); })
            .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.tplDelete = function (id) {
        const doDel = function () { fetch(BASE + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } }).then(function (r) { return r.json(); }).then(function (d) { if (d.ok) { appToast(d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 400); } else appToast('Không xóa được', false); }).catch(function () { appToast('Không kết nối được máy chủ', false); }); };
        const msg = 'Bạn có chắc muốn xóa mẫu lương này?';
        if (typeof appConfirm === 'function') { const r = appConfirm(msg); if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); }); else if (r) doDel(); } else if (confirm(msg)) doDel();
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) tplClose(); });
})();
</script>
@endsection