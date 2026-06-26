@extends('layouts.admin')

@section('title', 'Ngày làm & Nghỉ')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        @include('admin.employee-setup._shell', ['active' => 'calendar'])

        <section class="emp-setup-main">
            <div class="dl-page-flex">
                <div class="dl-main-col">
                    <div class="dl-section" id="wdSectionBranch">
                        <div class="dl-head">
                            <div style="flex:1">
                                <h3 class="dl-title">Ngày làm việc</h3>
                                <p class="wd-desc">Thiết lập ngày làm việc trong tuần của các chi nhánh</p>
                            </div>
                        </div>

                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th style="width:60px;">STT</th>
                                    <th>Chi nhánh làm việc</th>
                                    <th>Ngày làm việc</th>
                                    <th style="width:140px;">Trạng thái</th>
                                    <th style="width:50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($branches as $i => $b)
                                    <tr data-id="{{ $b->id }}" data-name="{{ $b->name }}" data-days="{{ json_encode($b->working_days ?? []) }}">
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $b->name }}</td>
                                        <td>{{ collect($b->working_days ?? [])->map(fn($d) => ['', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'][$d] ?? '')->implode(', ') }}</td>
                                        <td>{{ $b->is_active ? 'Đang hoạt động' : 'Ngừng hoạt động' }}</td>
                                        <td class="dl-actions">
                                            <button type="button" class="dl-icon" onclick="brOpen(this)" title="Sửa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="dl-empty">Chưa có chi nhánh nào.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="dl-section" id="wdSectionHoliday" style="margin-top:26px;">
                        <div class="dl-head">
                            <div style="flex:1">
                                <h3 class="dl-title">Ngày lễ, tết</h3>
                                <p class="wd-desc">Thiết lập các ngày lễ, tết và chính sách thưởng nếu có</p>
                            </div>
                            <button type="button" class="dl-add-btn" onclick="hOpen()">+ Thêm kỳ lễ tết</button>
                        </div>

                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th style="width:60px;">STT</th>
                                    <th>Tên kỳ lễ tết</th>
                                    <th>Từ ngày</th>
                                    <th>Đến hết ngày</th>
                                    <th>Số ngày</th>
                                    <th style="width:90px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($holidays as $i => $h)
                                    <tr data-id="{{ $h->id }}"
                                        data-name="{{ $h->name }}"
                                        data-start="{{ $h->start_date->format('Y-m-d') }}"
                                        data-end="{{ $h->end_date->format('Y-m-d') }}"
                                        data-bonus="{{ $h->bonus_enabled ? 1 : 0 }}"
                                        data-amount="{{ (int) $h->bonus_amount }}">
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $h->name }}</td>
                                        <td>{{ $h->start_date->format('d/m/Y') }}</td>
                                        <td>{{ $h->end_date->format('d/m/Y') }}</td>
                                        <td>{{ $h->start_date->diffInDays($h->end_date) + 1 }} ngày</td>
                                        <td class="dl-actions">
                                            <button type="button" class="dl-icon" onclick="hEdit(this)" title="Sửa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                            </button>
                                            <button type="button" class="dl-icon dl-del" onclick="hDelete({{ $h->id }})" title="Xóa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="dl-empty">Không có kết quả phù hợp</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <aside class="dl-rail">
                    <a href="#wdSectionBranch" class="dl-rail-item active">Ngày làm việc</a>
                    <a href="#wdSectionHoliday" class="dl-rail-item">Ngày lễ, tết</a>
                </aside>
            </div>
        </section>
    </div>
</div>

{{-- ===== Modal: Sửa ngày làm việc theo chi nhánh ===== --}}
<div id="brModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="brClose()"></div>
    <div class="emp-modal-dialog" style="width:min(560px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Ngày làm việc trong tuần</h3>
            <button type="button" class="emp-modal-x" onclick="brClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Chi nhánh</label><input type="text" id="brBranchName" disabled></div>
            <div class="emp-field">
                <label>Chọn ngày làm việc</label>
                <div class="wd-days-pick" id="brDaysPick">
                    @foreach (['T2' => 1, 'T3' => 2, 'T4' => 3, 'T5' => 4, 'T6' => 5, 'T7' => 6, 'CN' => 7] as $label => $val)
                        <label class="wd-day-chk"><input type="checkbox" value="{{ $val }}"> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="brClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="brSaveBtn" onclick="brSave()">Lưu</button>
        </div>
    </div>
</div>

{{-- ===== Modal: Thêm/Sửa kỳ lễ tết ===== --}}
<div id="hModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="hClose()"></div>
    <div class="emp-modal-dialog" style="width:min(640px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3 id="hTitle">Thêm kỳ lễ tết</h3>
            <button type="button" class="emp-modal-x" onclick="hClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên kỳ lễ tết</label><input type="text" id="hName" placeholder="Nhập tên kỳ lễ tết"></div>
            <div class="wd-chips">
                @foreach (['Tết Dương lịch', 'Tết Nguyên Đán', 'Giỗ tổ Hùng Vương', 'Ngày Giải phóng miền Nam', 'Ngày Quốc tế Lao động', 'Ngày Quốc khánh'] as $name)
                    <button type="button" class="wd-chip" onclick="document.getElementById('hName').value='{{ $name }}'">{{ $name }}</button>
                @endforeach
            </div>
            <div class="wd-daterow">
                <div class="emp-field"><label>Từ ngày</label><input type="date" id="hStart" onchange="hCalc()"></div>
                <div class="emp-field"><label>Đến hết ngày</label><input type="date" id="hEnd" onchange="hCalc()"></div>
                <div class="wd-days-count" id="hDays">(1 ngày)</div>
            </div>
            <label class="dl-radio" style="margin-top:8px;"><input type="checkbox" id="hBonus"> Thưởng lễ, tết</label>
            <div class="emp-field" style="max-width:260px;"><input type="text" id="hAmount" inputmode="numeric" value="0" oninput="hFmt(this)"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="hClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="hSaveBtn" onclick="hSave()">Lưu</button>
        </div>
    </div>
</div>

<style>
    .dl-page-flex { display: flex; gap: 24px; align-items: flex-start; }
    .dl-main-col { flex: 1; min-width: 0; }
    .dl-section .dl-head { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 14px; }
    .dl-title { margin: 0; font-size: 16px; font-weight: 800; color: #0f172a; }
    .wd-desc { margin: 4px 0 0; font-size: 13px; color: #64748b; }

    .dl-rail { width: 170px; flex-shrink: 0; border-left: 1px solid #eef2f7; padding-left: 16px; display: flex; flex-direction: column; gap: 4px; position: sticky; top: 16px; }
    .dl-rail-item { font-size: 14px; color: #64748b; text-decoration: none; padding: 6px 0 6px 12px; border-left: 2px solid transparent; margin-left: -17px; }
    .dl-rail-item:hover { color: var(--app-primary); }
    .dl-rail-item.active { color: var(--app-primary); font-weight: 700; border-left-color: var(--app-primary); }

    .wd-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .wd-chip { height: 30px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 999px; background: #fff; font-size: 13px; color: #334155; cursor: pointer; }
    .wd-chip:hover { background: var(--app-primary-soft); border-color: var(--app-primary); color: var(--app-primary); }
    .wd-daterow { display: flex; align-items: flex-end; gap: 14px; }
    .wd-daterow .emp-field { flex: 1; margin-bottom: 0; }
    .wd-days-count { font-size: 13px; color: #64748b; padding-bottom: 9px; white-space: nowrap; }
    .wd-daterow input[type="date"] { height: 38px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px; width: 100%; box-sizing: border-box; outline: none; }
    .wd-daterow input[type="date"]:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }

    .wd-days-pick { display: flex; flex-wrap: wrap; gap: 10px; }
    .wd-day-chk { display: flex; align-items: center; gap: 6px; height: 36px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; color: #334155; cursor: pointer; }
    .wd-day-chk input { width: 15px; height: 15px; accent-color: var(--app-primary); }
    .wd-day-chk:has(input:checked) { border-color: var(--app-primary); background: var(--app-primary-soft); color: var(--app-primary); }

    @media (max-width: 900px) { .dl-page-flex { flex-direction: column; } .dl-rail { display: none; } }
</style>

<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const BRANCH_BASE = "{{ url('admin/employee-setup/ngay-lam/chi-nhanh') }}";
    const HOLIDAY_STORE_URL = "{{ route('admin.employee-setup.holiday.store') }}";
    const HOLIDAY_BASE = "{{ url('admin/employee-setup/ngay-le') }}";

    const brModal = document.getElementById('brModal');
    const hModal = document.getElementById('hModal');
    let brId = null;
    let hEditId = null;

    function fetchJSON(url, opts) {
        opts = opts || {};
        opts.headers = Object.assign({ 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, opts.headers || {});
        return fetch(url, opts).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); });
    }
    function toast(msg, ok) { if (typeof appToast === 'function') appToast(msg, ok); }

    // ----- Sửa ngày làm việc chi nhánh -----
    window.brOpen = function (btn) {
        const tr = btn.closest('tr');
        brId = tr.getAttribute('data-id');
        document.getElementById('brBranchName').value = tr.getAttribute('data-name') || '';
        const days = JSON.parse(tr.getAttribute('data-days') || '[]').map(String);
        document.querySelectorAll('#brDaysPick input[type="checkbox"]').forEach(function (cb) {
            cb.checked = days.indexOf(cb.value) !== -1;
        });
        brModal.classList.add('open'); document.body.style.overflow = 'hidden';
    };
    window.brClose = function () { brModal.classList.remove('open'); document.body.style.overflow = ''; };
    window.brSave = function () {
        const days = Array.from(document.querySelectorAll('#brDaysPick input:checked')).map(function (cb) { return parseInt(cb.value, 10); });
        const btn = document.getElementById('brSaveBtn'); btn.disabled = true;
        fetchJSON(BRANCH_BASE + '/' + brId, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ working_days: days }),
        }).then(function (r) {
            btn.disabled = false;
            if (r.ok && r.d.ok) { toast(r.d.message || 'Đã lưu', true); brClose(); setTimeout(function () { location.reload(); }, 400); }
            else toast(r.d.message || 'Có lỗi xảy ra', false);
        });
    };

    // ----- Kỳ lễ tết -----
    function mins(t) { const p = (t || '').split(':'); return (+p[0]) * 60 + (+p[1] || 0); }
    window.hCalc = function () {
        const s = document.getElementById('hStart').value, e = document.getElementById('hEnd').value;
        if (!s || !e) { document.getElementById('hDays').textContent = ''; return; }
        const d = Math.round((new Date(e) - new Date(s)) / 86400000) + 1;
        document.getElementById('hDays').textContent = '(' + (d > 0 ? d : 1) + ' ngày)';
    };
    window.hFmt = function (el) {
        const n = el.value.replace(/\D/g, '');
        el.value = n ? Number(n).toLocaleString('vi-VN') : '0';
    };
    window.hOpen = function () {
        hEditId = null;
        document.getElementById('hTitle').textContent = 'Thêm kỳ lễ tết';
        document.getElementById('hName').value = '';
        document.getElementById('hStart').value = '';
        document.getElementById('hEnd').value = '';
        document.getElementById('hBonus').checked = false;
        document.getElementById('hAmount').value = '0';
        document.getElementById('hDays').textContent = '';
        hModal.classList.add('open'); document.body.style.overflow = 'hidden';
    };
    window.hEdit = function (btn) {
        const tr = btn.closest('tr');
        hEditId = tr.getAttribute('data-id');
        document.getElementById('hTitle').textContent = 'Sửa kỳ lễ tết';
        document.getElementById('hName').value = tr.getAttribute('data-name') || '';
        document.getElementById('hStart').value = tr.getAttribute('data-start') || '';
        document.getElementById('hEnd').value = tr.getAttribute('data-end') || '';
        document.getElementById('hBonus').checked = tr.getAttribute('data-bonus') === '1';
        document.getElementById('hAmount').value = Number(tr.getAttribute('data-amount') || 0).toLocaleString('vi-VN');
        hCalc();
        hModal.classList.add('open'); document.body.style.overflow = 'hidden';
    };
    window.hClose = function () { hModal.classList.remove('open'); document.body.style.overflow = ''; };
    window.hSave = function () {
        const name = document.getElementById('hName').value.trim();
        const start = document.getElementById('hStart').value;
        const end = document.getElementById('hEnd').value;
        if (!name || !start || !end) { toast('Vui lòng nhập đủ tên và ngày', false); return; }

        const payload = {
            name: name,
            start_date: start,
            end_date: end,
            bonus_enabled: document.getElementById('hBonus').checked,
            bonus_amount: parseInt(document.getElementById('hAmount').value.replace(/\D/g, ''), 10) || 0,
        };
        const url = hEditId ? (HOLIDAY_BASE + '/' + hEditId) : HOLIDAY_STORE_URL;
        const method = hEditId ? 'PUT' : 'POST';
        const btn = document.getElementById('hSaveBtn'); btn.disabled = true;

        fetchJSON(url, { method: method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
            .then(function (r) {
                btn.disabled = false;
                if (r.ok && r.d.ok) { toast(r.d.message || 'Đã lưu', true); hClose(); setTimeout(function () { location.reload(); }, 400); }
                else toast(r.d.message || 'Có lỗi xảy ra', false);
            });
    };
    window.hDelete = function (id) {
        const doDel = function () {
            fetchJSON(HOLIDAY_BASE + '/' + id, { method: 'DELETE' }).then(function (r) {
                if (r.ok && r.d.ok) { toast(r.d.message || 'Đã xóa', true); setTimeout(function () { location.reload(); }, 300); }
                else toast('Không xóa được', false);
            });
        };
        const msg = 'Bạn có chắc muốn xóa kỳ lễ tết này?';
        if (typeof appConfirm === 'function') {
            const r = appConfirm(msg);
            if (r && typeof r.then === 'function') r.then(function (ok) { if (ok) doDel(); });
            else if (r) doDel();
        } else if (confirm(msg)) { doDel(); }
    };

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (brModal.classList.contains('open')) brClose();
        if (hModal.classList.contains('open')) hClose();
    });

    document.querySelectorAll('.dl-rail-item').forEach(function (a) {
        a.addEventListener('click', function () {
            document.querySelectorAll('.dl-rail-item').forEach(function (x) { x.classList.remove('active'); });
            a.classList.add('active');
        });
    });
})();
</script>
@endsection
