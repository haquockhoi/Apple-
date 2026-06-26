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
                <h2 class="dl-title">Danh mục phụ cấp</h2>
                <button type="button" class="dl-add-btn" onclick="alOpen()">+ Thêm phụ cấp</button>
            </div>
            <table class="dl-table">
                <thead><tr><th style="width:60px;">STT</th><th>Tên phụ cấp</th><th>Loại phụ cấp</th><th>Phụ cấp thụ hưởng</th><th style="width:100px;">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($allowances as $i => $a)
                        <tr data-id="{{ $a->id }}" data-name="{{ $a->name }}" data-type="{{ $a->type }}" data-amount="{{ (int) $a->amount }}" data-atype="{{ $a->amount_type }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $a->name }}</td>
                            <td>@switch($a->type)@case('fixed_daily')Cố định theo ngày @break @case('monthly_standard_day')Hàng tháng theo ngày công chuẩn @break @default Hàng tháng cố định @endswitch</td>
                            <td>{{ number_format($a->amount, 0, '', '.') }} {{ $a->amount_type === 'percent' ? '% lương chính' : 'đ' }}</td>
                            <td class="dl-actions">
                                <button type="button" class="dl-icon" onclick="alEdit(this)" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" onclick="alDelete({{ $a->id }})" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="dl-empty">Không có kết quả phù hợp</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</div>

<div id="alModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="alClose()"></div>
    <div class="emp-modal-dialog" style="width:min(620px,calc(100vw - 32px));">
        <div class="emp-modal-head"><h3 id="alTitle">Thêm mới loại phụ cấp</h3><button type="button" class="emp-modal-x" onclick="alClose()">&times;</button></div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên phụ cấp</label><input type="text" id="alName" placeholder="Nhập tên phụ cấp"></div>
            <div class="emp-field">
                <label>Loại phụ cấp</label>
                <label class="dl-radio"><input type="radio" name="alType" value="fixed_daily"> Phụ cấp cố định theo ngày</label>
                <label class="dl-radio"><input type="radio" name="alType" value="fixed_monthly" checked> Phụ cấp hàng tháng cố định</label>
                <label class="dl-radio"><input type="radio" name="alType" value="monthly_standard_day"> Phụ cấp hàng tháng tính trên số ngày công chuẩn</label>
            </div>
            <div class="dl-grid2">
                <div class="emp-field"><label>Phụ cấp thụ hưởng</label><input type="text" id="alAmount" inputmode="numeric" value="0" oninput="alFmt(this)"></div>
                <div class="emp-field">
                    <label>Hình thức thụ hưởng</label>
                    <div class="dl-radios-h">
                        <label class="dl-radio"><input type="radio" name="alAType" value="vnd" checked> VND</label>
                        <label class="dl-radio"><input type="radio" name="alAType" value="percent"> % Lương chính</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" onclick="alClose()">Bỏ qua</button><button type="button" class="emp-btn-save" id="alSaveBtn" onclick="alSave()">Lưu</button></div>
    </div>
</div>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const STORE = "{{ route('admin.employee-setup.allowance-list.store') }}";
    const BASE = "{{ url('admin/employee-setup/phu-cap') }}";
    const modal = document.getElementById('alModal');
    let editId = null;

    window.alFmt = function (i) { const v = i.value.replace(/\D/g, ''); i.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : ''; };
    function setR(n, v) { const e = document.querySelector('input[name="' + n + '"][value="' + v + '"]'); if (e) e.checked = true; }
    function getR(n) { const e = document.querySelector('input[name="' + n + '"]:checked'); return e ? e.value : ''; }

    window.alOpen = function () { editId = null; document.getElementById('alTitle').textContent = 'Thêm mới loại phụ cấp'; document.getElementById('alName').value = ''; setR('alType', 'fixed_monthly'); document.getElementById('alAmount').value = '0'; setR('alAType', 'vnd'); modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.alEdit = function (btn) { const tr = btn.closest('tr'); editId = tr.getAttribute('data-id'); document.getElementById('alTitle').textContent = 'Sửa loại phụ cấp'; document.getElementById('alName').value = tr.getAttribute('data-name'); setR('alType', tr.getAttribute('data-type')); document.getElementById('alAmount').value = (+(tr.getAttribute('data-amount') || 0)).toLocaleString('vi-VN'); setR('alAType', tr.getAttribute('data-atype')); modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.alClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.alSave = function () {
        const name = document.getElementById('alName').value.trim();
        if (!name) { appToast('Vui lòng nhập tên phụ cấp', false); return; }
        const payload = { name: name, type: getR('alType'), amount: parseInt((document.getElementById('alAmount').value || '').replace(/\D/g, ''), 10) || 0, amount_type: getR('alAType') };
        const url = editId ? (BASE + '/' + editId) : STORE;
        const btn = document.getElementById('alSaveBtn'); btn.disabled = true;
        fetch(url, { method: editId ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify(payload) })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
            .then(function (r) { btn.disabled = false; if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); alClose(); setTimeout(function () { location.reload(); }, 500); } else appToast(r.d.message || 'Có lỗi xảy ra', false); })
            .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.alDelete = function (id) {
        const doDel = function () { fetch(BASE + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } }).then(function (r) { return r.json(); }).then(function (d) { if (d.ok) { appToast(d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 400); } else appToast('Không xóa được', false); }).catch(function () { appToast('Không kết nối được máy chủ', false); }); };
        const msg = 'Bạn có chắc muốn xóa phụ cấp này?';
        if (typeof appConfirm === 'function') { const r = appConfirm(msg); if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); }); else if (r) doDel(); } else if (confirm(msg)) doDel();
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) alClose(); });
})();
</script>
@endsection