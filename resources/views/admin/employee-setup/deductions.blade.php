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
                <h2 class="dl-title">Danh mục giảm trừ</h2>
                <button type="button" class="dl-add-btn" onclick="ddOpen()">+ Thêm giảm trừ</button>
            </div>
            <table class="dl-table">
                <thead><tr><th style="width:60px;">STT</th><th>Tên giảm trừ</th><th>Loại giảm trừ</th><th>Mức giảm trừ</th><th style="width:100px;">Thao tác</th></tr></thead>
                <tbody>
                    @forelse($deductions as $i => $d)
                        <tr data-id="{{ $d->id }}" data-name="{{ $d->name }}" data-type="{{ $d->type }}" data-cond="{{ $d->condition }}" data-block="{{ $d->block_minutes }}" data-amount="{{ (int) $d->amount }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $d->name }}</td>
                            <td>@switch($d->type)@case('early')Về sớm @break @case('fixed')Cố định @break @default Đi muộn @endswitch</td>
                            <td>{{ number_format($d->amount, 0, '', '.') }} đ</td>
                            <td class="dl-actions">
                                <button type="button" class="dl-icon" onclick="ddEdit(this)" title="Sửa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg></button>
                                <button type="button" class="dl-icon dl-del" onclick="ddDelete({{ $d->id }})" title="Xóa"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></button>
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

<div id="ddModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="ddClose()"></div>
    <div class="emp-modal-dialog" style="width:min(620px,calc(100vw - 32px));">
        <div class="emp-modal-head"><h3 id="ddTitle">Thêm loại giảm trừ</h3><button type="button" class="emp-modal-x" onclick="ddClose()">&times;</button></div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên loại giảm trừ</label><input type="text" id="ddName" placeholder="Nhập tên loại giảm trừ"></div>
            <div class="emp-field">
                <label>Loại giảm trừ</label>
                <div class="dl-radios-h">
                    <label class="dl-radio"><input type="radio" name="ddType" value="late" checked> Đi muộn</label>
                    <label class="dl-radio"><input type="radio" name="ddType" value="early"> Về sớm</label>
                    <label class="dl-radio"><input type="radio" name="ddType" value="fixed"> Cố định</label>
                </div>
            </div>
            <div class="emp-field">
                <label>Điều kiện</label>
                <label class="dl-radio"><input type="radio" name="ddCond" value="count" checked> Theo số lần</label>
                <label class="dl-radio"><input type="radio" name="ddCond" value="block"> Theo block <input type="text" id="ddBlock" class="dl-block-input" inputmode="numeric" value="1"> phút</label>
                <label class="dl-radio"><input type="radio" name="ddCond" value="salary_coef"> Theo hệ số lương</label>
            </div>
            <div class="emp-field"><label>Khoản giảm trừ</label><input type="text" id="ddAmount" inputmode="numeric" value="0" oninput="ddFmt(this)"></div>
        </div>
        <div class="emp-modal-foot"><button type="button" class="emp-btn-cancel" onclick="ddClose()">Bỏ qua</button><button type="button" class="emp-btn-save" id="ddSaveBtn" onclick="ddSave()">Lưu</button></div>
    </div>
</div>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const STORE = "{{ route('admin.employee-setup.deduction-list.store') }}";
    const BASE = "{{ url('admin/employee-setup/giam-tru') }}";
    const modal = document.getElementById('ddModal');
    let editId = null;

    window.ddFmt = function (i) { const v = i.value.replace(/\D/g, ''); i.value = v ? v.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : ''; };
    function setR(n, v) { const e = document.querySelector('input[name="' + n + '"][value="' + v + '"]'); if (e) e.checked = true; }
    function getR(n) { const e = document.querySelector('input[name="' + n + '"]:checked'); return e ? e.value : ''; }

    window.ddOpen = function () { editId = null; document.getElementById('ddTitle').textContent = 'Thêm loại giảm trừ'; document.getElementById('ddName').value = ''; setR('ddType', 'late'); setR('ddCond', 'count'); document.getElementById('ddBlock').value = '1'; document.getElementById('ddAmount').value = '0'; modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.ddEdit = function (btn) { const tr = btn.closest('tr'); editId = tr.getAttribute('data-id'); document.getElementById('ddTitle').textContent = 'Sửa loại giảm trừ'; document.getElementById('ddName').value = tr.getAttribute('data-name'); setR('ddType', tr.getAttribute('data-type')); setR('ddCond', tr.getAttribute('data-cond')); document.getElementById('ddBlock').value = tr.getAttribute('data-block') || '1'; document.getElementById('ddAmount').value = (+(tr.getAttribute('data-amount') || 0)).toLocaleString('vi-VN'); modal.classList.add('open'); document.body.style.overflow = 'hidden'; };
    window.ddClose = function () { modal.classList.remove('open'); document.body.style.overflow = ''; };

    window.ddSave = function () {
        const name = document.getElementById('ddName').value.trim();
        if (!name) { appToast('Vui lòng nhập tên loại giảm trừ', false); return; }
        const payload = { name: name, type: getR('ddType'), condition: getR('ddCond'), block_minutes: parseInt(document.getElementById('ddBlock').value, 10) || 1, amount: parseInt((document.getElementById('ddAmount').value || '').replace(/\D/g, ''), 10) || 0 };
        const url = editId ? (BASE + '/' + editId) : STORE;
        const btn = document.getElementById('ddSaveBtn'); btn.disabled = true;
        fetch(url, { method: editId ? 'PUT' : 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify(payload) })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, d: d }; }); })
            .then(function (r) { btn.disabled = false; if (r.ok && r.d.ok) { appToast(r.d.message || 'Đã lưu', true); ddClose(); setTimeout(function () { location.reload(); }, 500); } else appToast(r.d.message || 'Có lỗi xảy ra', false); })
            .catch(function () { btn.disabled = false; appToast('Không kết nối được máy chủ', false); });
    };

    window.ddDelete = function (id) {
        const doDel = function () { fetch(BASE + '/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } }).then(function (r) { return r.json(); }).then(function (d) { if (d.ok) { appToast(d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 400); } else appToast('Không xóa được', false); }).catch(function () { appToast('Không kết nối được máy chủ', false); }); };
        const msg = 'Bạn có chắc muốn xóa giảm trừ này?';
        if (typeof appConfirm === 'function') { const r = appConfirm(msg); if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); }); else if (r) doDel(); } else if (confirm(msg)) doDel();
    };

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) ddClose(); });
})();
</script>
@endsection