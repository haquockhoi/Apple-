@extends('layouts.admin')

@section('title', 'Hồ sơ cá nhân | Apple Admin')

@section('page-title', 'Hồ sơ cá nhân')

@section('content')
@php
    $statusLabels = ['processing' => 'Đang xử lý', 'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy'];
    $bt = old('business_type', $user->business_type);
    $g = old('gender', $user->gender);
    $bday = old('birthday', $user->birthday ? \Illuminate\Support\Carbon::parse($user->birthday)->format('Y-m-d') : '');
    $idDate = old('id_issue_date', $user->id_issue_date ? \Illuminate\Support\Carbon::parse($user->id_issue_date)->format('Y-m-d') : '');
    $expiry = $user->created_at ? \Illuminate\Support\Carbon::parse($user->created_at)->addYear()->format('d/m/Y') : '—';
    $rolePackages = ['admin' => 'Gói quản trị', 'staff' => 'Gói nhân viên', 'customer' => 'Gói khách hàng'];
    $servicePackage = $rolePackages[$user->role] ?? 'Gói tiêu chuẩn';
@endphp
<div class="profile-wrap">
    <style>
        body { overflow-x: hidden; }
        .profile-wrap { width: 100vw; margin-left: calc(50% - 50vw); padding: 8px 16px 40px; box-sizing: border-box; }
        .profile-shell { display: flex; align-items: stretch; background: #fff; border: 1px solid var(--app-border, #e2e8f0); border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(15,23,42,.04); min-height: 560px; }
        .profile-side { width: 256px; flex-shrink: 0; border-right: 1px solid var(--app-border, #e2e8f0); padding: 18px 12px; }
        .profile-side-group { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: .04em; padding: 6px 10px; }
        .profile-side-item { width: 100%; display: flex; align-items: center; gap: 10px; height: 44px; padding: 0 12px; border: none; background: transparent; border-radius: 9px; color: #334155; font-size: 14px; font-weight: 600; cursor: pointer; text-align: left; }
        .profile-side-item:hover { background: var(--app-soft, #f8fafc); }
        .profile-side-item.active { background: var(--app-soft, #fff7ed); color: var(--app-primary, #ea580c); }
        .profile-side-item span { display: inline-flex; }
        .profile-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .profile-subtabs { display: flex; gap: 26px; border-bottom: 1px solid var(--app-border, #e2e8f0); padding: 0 28px; }
        .profile-subtab { height: 52px; border: none; background: transparent; border-bottom: 3px solid transparent; color: #475569; font-size: 14px; font-weight: 700; cursor: pointer; }
        .profile-subtab.active { color: var(--app-primary, #ea580c); border-bottom-color: var(--app-primary, #ea580c); }
        .profile-card { background: transparent; border: none; border-radius: 0; box-shadow: none; padding: 16px 28px; }
        .kvp-section-title { font-size: 15px; font-weight: 800; color: #0f172a; margin: 2px 0 14px; }
        .kvp-section-title.mt { margin-top: 18px; padding-top: 0; border-top: none; }
        .kvp-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px 36px; }
        .kvp-field { display: flex; flex-direction: column; min-width: 0; }
        .kvp-field label { font-size: 13px; color: #94a3b8; margin-bottom: 4px; min-height: 15px; }
        .profile-wrap .kvp-field input, .profile-wrap .kvp-field select { border: none !important; border-bottom: 1px solid #e2e8f0 !important; border-radius: 0 !important; background: transparent !important; height: 30px !important; font-size: 14px; color: #0f172a; padding: 0 0 6px !important; outline: none; width: 100%; box-shadow: none !important; }
        .profile-wrap .kvp-field input:focus, .profile-wrap .kvp-field select:focus { border-bottom-color: var(--app-primary, #ea580c) !important; box-shadow: none !important; }
        .kvp-field .ro { height: 30px; font-size: 14px; color: #475569; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; }
        .kvp-err { font-size: 12px; color: #dc2626; margin-top: 4px; }
        .profile-actions { display: flex; align-items: center; gap: 14px; margin-top: 34px; }
        .profile-save-btn { height: 42px; padding: 0 24px; border: none; border-radius: 9px; background: var(--app-primary, #ea580c); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; }
        .profile-save-btn:hover { background: var(--app-primary-dark, #c2410c); }
        .profile-saved { font-size: 13px; color: #16a34a; font-weight: 600; }
        .profile-timeline { position: relative; }
        .profile-tl-item { position: relative; display: flex; gap: 14px; padding: 0 0 18px 0; }
        .profile-tl-item:last-child { padding-bottom: 0; }
        .profile-tl-dot { width: 12px; height: 12px; border-radius: 50%; background: var(--app-primary, #ea580c); margin-top: 4px; flex-shrink: 0; position: relative; z-index: 1; }
        .profile-tl-item:not(:last-child) .profile-tl-dot::after { content: ''; position: absolute; left: 50%; top: 14px; transform: translateX(-50%); width: 2px; height: calc(100% + 18px); background: var(--app-border, #e2e8f0); }
        .profile-tl-action { font-size: 14px; font-weight: 700; color: #0f172a; }
        .profile-tl-detail { font-size: 13px; color: #475569; margin-top: 2px; }
        .profile-tl-time { font-size: 12px; color: #94a3b8; margin-top: 3px; }
        .profile-tl-empty { font-size: 14px; color: #94a3b8; padding: 8px 0; }
        .profile-tl-foot { margin-top: 16px; padding-top: 14px; border-top: 1px dashed var(--app-border, #e2e8f0); font-size: 12px; color: #94a3b8; }
        .profile-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .profile-table th { text-align: left; padding: 10px 12px; background: var(--app-soft, #f8fafc); color: #0f172a; font-weight: 700; border-bottom: 1px solid var(--app-border, #e2e8f0); white-space: nowrap; }
        .profile-table th.r, .profile-table td.r { text-align: right; }
        .profile-table td { padding: 10px 12px; border-bottom: 1px solid #edf2f7; color: #334155; }
        .profile-status { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .profile-status-completed { background: #dcfce7; color: #16a34a; }
        .profile-status-processing { background: #fef3c7; color: #d97706; }
        .profile-status-cancelled { background: #fee2e2; color: #dc2626; }
        .profile-empty { text-align: center; color: #94a3b8; padding: 40px 12px; font-size: 14px; line-height: 1.8; }
        @media (max-width: 1100px) { .kvp-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 820px) { .profile-shell { flex-direction: column; } .profile-side { width: 100%; border-right: none; border-bottom: 1px solid var(--app-border, #e2e8f0); } .kvp-grid { grid-template-columns: 1fr; } }
    </style>

    <div class="profile-shell">
        <aside class="profile-side">
            <div class="profile-side-group">Gian hàng</div>
            <button type="button" class="profile-side-item active" data-sec="shop" onclick="profileShowSection('shop', this)"><span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="10" r="3"/><path d="M6.5 18.5a6 6 0 0 1 11 0"/></svg></span> Thông tin gian hàng</button>
            <button type="button" class="profile-side-item" data-sec="purchase" onclick="profileShowSection('purchase', this)"><span><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 4v4h4"/><path d="M12 8v4l3 2"/></svg></span> Lịch sử mua hàng</button>
        </aside>

        <div class="profile-main">
            <div class="profile-section" data-sec="shop">
                <div class="profile-subtabs">
                    <button type="button" class="profile-subtab active" data-pane="info" onclick="profileShowPane('info', this)">Thông tin chung</button>
                    <button type="button" class="profile-subtab" data-pane="history" onclick="profileShowPane('history', this)">Lịch sử cập nhật</button>
                </div>

                <div class="profile-pane" data-pane="info">
                    <div class="profile-card">
                        <form method="post" action="{{ route('profile.update') }}" id="profileForm">
                            @csrf
                            @method('patch')
                            <input type="hidden" name="name" value="{{ old('name', $user->name) }}">

                            <div class="kvp-section-title">Thông tin hồ sơ</div>
                            <div class="kvp-grid">
                                <div class="kvp-field">
                                    <label>Loại hình kinh doanh</label>
                                    <select name="business_type">
                                        <option value="">--</option>
                                        <option value="Cá nhân" {{ $bt === 'Cá nhân' ? 'selected' : '' }}>Cá nhân</option>
                                        <option value="Hộ kinh doanh" {{ $bt === 'Hộ kinh doanh' ? 'selected' : '' }}>Hộ kinh doanh</option>
                                        <option value="Doanh nghiệp" {{ $bt === 'Doanh nghiệp' ? 'selected' : '' }}>Doanh nghiệp</option>
                                    </select>
                                </div>
                                <div class="kvp-field">
                                    <label>Ngày sinh</label>
                                    <input name="birthday" type="date" value="{{ $bday }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Người đại diện</label>
                                    <input name="representative" type="text" value="{{ old('representative', $user->representative) }}">
                                </div>
                                <div class="kvp-field">
                                    <label>CCCD / Hộ chiếu</label>
                                    <input name="id_number" type="text" value="{{ old('id_number', $user->id_number) }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Điện thoại</label>
                                    <input name="phone" type="text" value="{{ old('phone', $user->phone) }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Ngày cấp</label>
                                    <input name="id_issue_date" type="date" value="{{ $idDate }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Email</label>
                                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email') <span class="kvp-err">{{ $message }}</span> @enderror
                                </div>
                                <div class="kvp-field">
                                    <label>Giới tính</label>
                                    <select name="gender">
                                        <option value="">--</option>
                                        <option value="Nam" {{ $g === 'Nam' ? 'selected' : '' }}>Nam</option>
                                        <option value="Nữ" {{ $g === 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                        <option value="Khác" {{ $g === 'Khác' ? 'selected' : '' }}>Khác</option>
                                    </select>
                                </div>
                                <div class="kvp-field">
                                    <label>Nơi cấp</label>
                                    <input name="id_issue_place" type="text" value="{{ old('id_issue_place', $user->id_issue_place) }}">
                                </div>
                                <div class="kvp-field"></div>
                                <div class="kvp-field">
                                    <label>Địa chỉ</label>
                                    <input name="address" type="text" value="{{ old('address', $user->address) }}">
                                </div>
                                <div class="kvp-field"></div>
                            </div>

                            <div class="kvp-section-title mt">Thông tin gian hàng</div>
                            <div class="kvp-grid">
                                <div class="kvp-field">
                                    <label>Tên gian hàng</label>
                                    <input name="shop_name" type="text" value="{{ old('shop_name', $user->shop_name) }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Ngày hết hạn</label>
                                    <div class="ro">{{ $expiry }}</div>
                                </div>
                                <div class="kvp-field">
                                    <label>Ngành hàng</label>
                                    <input name="business_field" type="text" value="{{ old('business_field', $user->business_field) }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Gói dịch vụ</label>
                                    <div class="ro">{{ $servicePackage }}</div>
                                </div>
                                <div class="kvp-field">
                                    <label>Số chi nhánh</label>
                                    <input name="branch_count" type="text" value="{{ old('branch_count', $user->branch_count) }}">
                                </div>
                                <div class="kvp-field">
                                    <label>Tình trạng</label>
                                    <div class="ro">Đang hoạt động</div>
                                </div>
                            </div>

                            <div class="profile-actions">
                                <button type="submit" class="profile-save-btn" id="profileSaveBtn">Lưu thay đổi</button>
                                @if (session('status') === 'profile-updated')
                                    <span class="profile-saved">✓ Đã lưu.</span>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="profile-pane" data-pane="history" style="display:none;">
                    <div class="profile-card">
                        <div class="kvp-section-title">Lịch sử cập nhật</div>
                        <div class="profile-timeline">
                            @forelse ($activities ?? [] as $act)
                                <div class="profile-tl-item">
                                    <div class="profile-tl-dot"></div>
                                    <div class="profile-tl-body">
                                        <div class="profile-tl-action">{{ $act->action }}</div>
                                        @if ($act->detail)
                                            <div class="profile-tl-detail">{{ $act->detail }}</div>
                                        @endif
                                        <div class="profile-tl-time">{{ $act->created_at ? $act->created_at->format('d/m/Y H:i') : '' }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="profile-tl-empty">Chưa có lịch sử cập nhật</div>
                            @endforelse
                        </div>
                        <div class="profile-tl-foot">Tài khoản được tạo ngày {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : '---' }}</div>
                    </div>
                </div>
            </div>

            <div class="profile-section" data-sec="purchase" style="display:none;">
                <div class="profile-card">
                    <div class="kvp-section-title">Lịch sử mua hàng</div>
                    @if (count($orders ?? []) > 0)
                        <table class="profile-table">
                            <thead>
                                <tr><th>Mã đơn</th><th>Thời gian</th><th class="r">Tổng tiền</th><th>Trạng thái</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $o)
                                    <tr>
                                        <td>{{ $o->code }}</td>
                                        <td>{{ $o->created_at ? $o->created_at->format('d/m/Y H:i') : '' }}</td>
                                        <td class="r">{{ number_format($o->total_amount ?? 0, 0, ',', '.') }}</td>
                                        <td><span class="profile-status profile-status-{{ $o->status ?? 'processing' }}">{{ $statusLabels[$o->status] ?? 'Đang xử lý' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="profile-empty">📭<br>Không tìm thấy lịch sử đơn hàng nào</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function profileShowSection(sec, btn) {
            document.querySelectorAll('.profile-side-item').forEach(function (b) { b.classList.remove('active'); });
            if (btn) btn.classList.add('active');
            document.querySelectorAll('.profile-section').forEach(function (s) {
                s.style.display = (s.getAttribute('data-sec') === sec) ? '' : 'none';
            });
        }
        function profileShowPane(pane, btn) {
            var tabs = btn.closest('.profile-subtabs');
            tabs.querySelectorAll('.profile-subtab').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var section = btn.closest('.profile-section');
            section.querySelectorAll('.profile-pane').forEach(function (p) {
                p.style.display = (p.getAttribute('data-pane') === pane) ? '' : 'none';
            });
        }
    (function () {
            var form = document.getElementById('profileForm');
            if (!form) return;
            function profileToast(msg, ok) {
                var t = document.createElement('div');
                t.textContent = msg;
                t.style.cssText = 'position:fixed;top:80px;right:24px;z-index:99999;padding:12px 18px;border-radius:10px;font-size:14px;font-weight:600;color:#fff;box-shadow:0 6px 20px rgba(0,0,0,.18);background:' + (ok ? '#16a34a' : '#dc2626') + ';opacity:0;transform:translateY(-8px);transition:opacity .25s,transform .25s;';
                document.body.appendChild(t);
                requestAnimationFrame(function () { t.style.opacity = '1'; t.style.transform = 'translateY(0)'; });
                setTimeout(function () { t.style.opacity = '0'; t.style.transform = 'translateY(-8px)'; setTimeout(function () { t.remove(); }, 300); }, 2500);
            }
            function profilePrependActivity(act) {
                var tl = document.querySelector('.profile-timeline');
                if (!tl) return;
                var empty = tl.querySelector('.profile-tl-empty');
                if (empty) empty.remove();
                var item = document.createElement('div');
                item.className = 'profile-tl-item';
                item.innerHTML = '<div class="profile-tl-dot"></div><div class="profile-tl-body"><div class="profile-tl-action"></div><div class="profile-tl-detail"></div><div class="profile-tl-time"></div></div>';
                item.querySelector('.profile-tl-action').textContent = act.action || '';
                item.querySelector('.profile-tl-detail').textContent = act.detail || '';
                item.querySelector('.profile-tl-time').textContent = act.time || '';
                tl.insertBefore(item, tl.firstChild);
            }
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                var btn = document.getElementById('profileSaveBtn');
                var meta = document.querySelector('meta[name="csrf-token"]');
                if (btn) { btn.disabled = true; btn.style.opacity = '0.6'; }
                try {
                    var res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': meta ? meta.content : '' },
                        body: new FormData(form)
                    });
                    if (res.ok) {
                        var data = await res.json();
                        profileToast(data.message || '✓ Đã lưu thay đổi', true);
                        if (data.activity) { profilePrependActivity(data.activity); }
                    } else if (res.status === 422) {
                        var data = await res.json();
                        var msgs = data.errors ? Object.values(data.errors).flat() : [data.message || 'Dữ liệu không hợp lệ'];
                        profileToast(msgs[0], false);
                    } else {
                        profileToast('Lưu thất bại (mã ' + res.status + ')', false);
                    }
                } catch (err) {
                    profileToast('Lỗi kết nối, thử lại', false);
                } finally {
                    if (btn) { btn.disabled = false; btn.style.opacity = '1'; }
                }
            });
        })();
    </script>
</div>
@endsection
