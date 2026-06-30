@extends('layouts.admin')

@section('title', 'Hồ sơ tài khoản | Apple Admin')

@section('content')
@php
    $birthdayInput = $user->birthday ? \Illuminate\Support\Carbon::parse($user->birthday)->format('Y-m-d') : '';
    $birthdayText = $user->birthday ? \Illuminate\Support\Carbon::parse($user->birthday)->format('d/m/Y') : 'Chưa có';

    $accountPhoneRaw = preg_replace('/\s+/', '', (string) $user->phone);
    $accountPhoneLocal = preg_replace('/^(?:\+?84|0)/', '', $accountPhoneRaw);
@endphp
<div class="acc-page">
    <h1 class="acc-title">Tài khoản</h1>

    @if(!$addressDataReady)
        <div class="acc-alert">Dữ liệu tỉnh/thành và phường/xã chưa được đồng bộ. Chạy lệnh seeder trong hướng dẫn cài đặt.</div>
    @endif

    <section class="acc-card">
        <div class="acc-card-head"><h2>Thông tin người dùng</h2><button class="acc-btn" type="button" onclick="accOpen('profileModal')">Chỉnh sửa</button></div>
        <div class="acc-info-grid">
            <div class="acc-info"><span>Tên hiển thị</span><strong id="viewName">{{ $user->name ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Tên đăng nhập</span><strong id="viewUsername">{{ $user->username ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Vai trò</span><strong>{{ $roleLabel }}</strong></div>
            <div class="acc-info"><span>Điện thoại</span><strong id="viewPhone">{{ $user->phone ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Email</span><strong id="viewEmail">{{ $user->email ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Sinh nhật</span><strong id="viewBirthday">{{ $birthdayText }}</strong></div>
            <div class="acc-info acc-span-3"><span>Địa chỉ</span><strong id="viewAddress">{{ collect([$user->address, $ward?->name, $province?->name])->filter()->implode(', ') ?: 'Chưa có' }}</strong></div>
            <div class="acc-note acc-span-3"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg><span id="viewNote">{{ $user->profile_note ?: 'Chưa có ghi chú' }}</span></div>
        </div>
    </section>

    <section class="acc-card">
        <div class="acc-card-head"><h2>Đăng nhập và bảo mật</h2></div>
        <div class="acc-security-row">
            <div class="acc-security-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.8 12.2 7.7-7.7 2 2-1.8 1.8 1.2 1.2-2.1 2.1-1.2-1.2-2.5 2.5"/></svg></div>
            <div class="acc-security-main"><strong>Mật khẩu</strong><p>Để bảo mật tài khoản tốt hơn, hãy sử dụng mật khẩu mạnh và thay đổi định kỳ.</p></div>
            <button class="acc-btn" type="button" onclick="accOpen('passwordModal')">Đổi mật khẩu</button>
        </div>
        <div class="acc-security-row">
            <div class="acc-security-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></div>
            <div class="acc-security-main"><strong>Xác thực 2 lớp cho tài khoản của bạn</strong><p>Yêu cầu mã xác thực khi đăng nhập trên thiết bị lạ.</p></div>
            <label class="acc-switch"><input id="twoFactorToggle" type="checkbox" {{ $user->two_factor_enabled ? 'checked' : '' }} onchange="accToggleTwoFactor(this)"><span></span></label>
        </div>
    </section>

    <section class="acc-card">
        <div class="acc-card-head"><h2>Các thiết bị đã đăng nhập</h2>@if($sessions->count()>1)<button class="acc-btn danger-text" onclick="accRevokeOthers()">Đăng xuất thiết bị khác</button>@endif</div>
        <div id="deviceList">
            @forelse($sessions as $session)
                <div class="acc-device" data-session="{{ $session->id }}">
                    <div class="acc-device-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div>
                    <div class="acc-device-main">
                        <div><strong>{{ $session->name }}</strong>@if($session->is_current)<span class="acc-badge current">Thiết bị hiện tại</span>@elseif($session->is_confirmed)<span class="acc-badge ok">Đã kiểm tra</span>@else<span class="acc-badge warn">Chưa kiểm tra</span>@endif</div>
                        <p>{{ $session->ip_address }} · {{ $session->last_activity_text }}</p>
                    </div>
                    <div class="acc-device-actions">
                        @if(!$session->is_confirmed)<button class="acc-btn" onclick="accConfirmDevice('{{ $session->id }}')">Kiểm tra</button>@endif
                        <button class="acc-icon-btn" title="Đăng xuất thiết bị" onclick="accRevokeDevice('{{ $session->id }}', {{ $session->is_current ? 'true' : 'false' }})"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg></button>
                    </div>
                </div>
            @empty
                <div class="acc-empty">Không tìm thấy phiên đăng nhập trong bảng sessions.</div>
            @endforelse
        </div>
    </section>
</div>

<div class="acc-modal" id="profileModal">
    <div class="acc-backdrop" onclick="accClose('profileModal')"></div>
    <form id="profileForm" class="acc-dialog wide">
        <div class="acc-dialog-head"><h3>Sửa thông tin của {{ $user->username ?: $user->name }}</h3><button type="button" onclick="accClose('profileModal')">×</button></div>
        <div class="acc-dialog-body">
            <div class="acc-form-grid">
                <label><span>Tên hiển thị</span><input name="name" value="{{ $user->name }}" required></label>
                <label><span>Tên đăng nhập</span><input name="username" value="{{ $user->username }}"></label>
                <label><span>Vai trò</span><input value="{{ $roleLabel }}" disabled class="disabled"></label>
                <label class="acc-phone-field">
                    <span>Điện thoại</span>

                    <div class="acc-phone-control">
                        <button
                            type="button"
                            class="acc-country-trigger"
                            id="accCountryTrigger"
                            aria-label="Chọn mã quốc gia"
                        >
                            <img class="acc-country-flag" id="accCountryFlag" src="/images/flags/vn.svg" alt="Việt Nam">
                            <span class="acc-country-prefix" id="accCountryPrefix">+84</span>

                            <svg
                                width="12"
                                height="12"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <input
                            id="accountPhone"
                            name="phone"
                            type="tel"
                            inputmode="numeric"
                            autocomplete="tel"
                            value="{{ $accountPhoneLocal }}"
                            placeholder="Nhập số điện thoại"
                        >

                        <div class="acc-country-menu" id="accCountryMenu">
                            <button
                                type="button"
                                data-flag="🇻🇳"
                                data-prefix="+84"
                                data-country="Việt Nam"
                            >
                                <span class="acc-country-option-flag">🇻🇳</span>
                                <span class="acc-country-option-name">Việt Nam</span>
                                <small>+84</small>
                                <strong class="acc-country-check">✓</strong>
                            </button>

                            <button
                                type="button"
                                data-flag="🇺🇸"
                                data-prefix="+1"
                                data-country="United States"
                            >
                                <span class="acc-country-option-flag">🇺🇸</span>
                                <span class="acc-country-option-name">United States</span>
                                <small>+1</small>
                                <strong class="acc-country-check"></strong>
                            </button>

                            <button
                                type="button"
                                data-flag="🇬🇧"
                                data-prefix="+44"
                                data-country="United Kingdom"
                            >
                                <span class="acc-country-option-flag">🇬🇧</span>
                                <span class="acc-country-option-name">United Kingdom</span>
                                <small>+44</small>
                                <strong class="acc-country-check"></strong>
                            </button>

                            <button
                                type="button"
                                data-flag="🇦🇺"
                                data-prefix="+61"
                                data-country="Australia"
                            >
                                <span class="acc-country-option-flag">🇦🇺</span>
                                <span class="acc-country-option-name">Australia</span>
                                <small>+61</small>
                                <strong class="acc-country-check"></strong>
                            </button>
                        </div>
                    </div>
                </label>
                <label><span>Email</span><input name="email" type="email" value="{{ $user->email }}"></label>
                <label><span>Sinh nhật</span><input name="birthday" type="date" value="{{ $birthdayInput }}"></label>
                <label class="acc-autocomplete"><span>Khu vực</span><input id="provinceInput" value="{{ $province?->name }}" autocomplete="off" placeholder="Chọn Tỉnh/Thành phố"><input type="hidden" name="account_province_code" id="provinceCode" value="{{ $user->account_province_code }}"><div class="acc-suggest" id="provinceSuggest"></div></label>
                <label class="acc-autocomplete"><span>Phường/Xã</span><input id="wardInput" value="{{ $ward?->name }}" autocomplete="off" placeholder="Chọn Phường/Xã"><input type="hidden" name="account_ward_code" id="wardCode" value="{{ $user->account_ward_code }}"><div class="acc-suggest" id="wardSuggest"></div></label>
                <label><span>Địa chỉ</span><input name="address" value="{{ $user->address }}"></label>
                <label class="acc-span-3"><span>Ghi chú</span><textarea name="profile_note" rows="3" placeholder="Nhập ghi chú">{{ $user->profile_note }}</textarea></label>
            </div>
            <div class="acc-form-error" id="profileError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" onclick="accClose('profileModal')">Hủy</button><button class="acc-btn primary" type="submit">Lưu</button></div>
    </form>
</div>

<div class="acc-modal" id="passwordModal">
    <div class="acc-backdrop" onclick="accClose('passwordModal')"></div>
    <form id="passwordForm" class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Đổi mật khẩu</h3><button type="button" onclick="accClose('passwordModal')">×</button></div>
        <div class="acc-dialog-body">
            <label class="acc-password"><span>Mật khẩu hiện tại</span><input name="current_password" type="password" required><button type="button" onclick="accShowPassword(this)">◉</button></label>
            <label class="acc-password"><span>Mật khẩu mới</span><input name="password" type="password" required minlength="8"><button type="button" onclick="accShowPassword(this)">◉</button></label>
            <label class="acc-password"><span>Nhập lại mật khẩu mới</span><input name="password_confirmation" type="password" required><button type="button" onclick="accShowPassword(this)">◉</button></label>
            <label class="acc-check"><input name="logout_other_devices" type="checkbox" value="1" checked> Đăng xuất khỏi các thiết bị khác</label>
            <div class="acc-form-error" id="passwordError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" onclick="accClose('passwordModal')">Hủy</button><button class="acc-btn primary" type="submit">Lưu</button></div>
    </form>
</div>

<div class="acc-modal" id="twoFactorModal">
    <div class="acc-backdrop" onclick="accCancelTwoFactor()"></div>
    <form id="twoFactorForm" class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Thiết lập xác thực 2 lớp</h3><button type="button" onclick="accCancelTwoFactor()">×</button></div>
        <div class="acc-dialog-body">
            <p class="acc-help">Mở Google Authenticator, Microsoft Authenticator hoặc ứng dụng TOTP khác, sau đó nhập khóa bên dưới.</p>
            <div class="acc-secret"><span>Khóa thiết lập</span><strong id="twoFactorSecret">Đang tạo...</strong><button type="button" onclick="accCopySecret()">Sao chép</button></div>
            <label><span>Mã xác thực 6 số</span><input name="code" inputmode="numeric" maxlength="6" placeholder="000000" required></label>
            <div class="acc-form-error" id="twoFactorError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" onclick="accCancelTwoFactor()">Bỏ qua</button><button class="acc-btn primary" type="submit">Bật xác thực</button></div>
    </form>
</div>

<div class="acc-modal" id="recoveryModal">
    <div class="acc-backdrop"></div>
    <div class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Mã khôi phục</h3></div>
        <div class="acc-dialog-body"><p class="acc-help">Lưu các mã này ở nơi an toàn. Mỗi mã chỉ sử dụng được một lần.</p><div class="acc-recovery" id="recoveryCodes"></div></div>
        <div class="acc-dialog-foot"><button class="acc-btn primary" onclick="accClose('recoveryModal');location.reload()">Tôi đã lưu</button></div>
    </div>
</div>

<style>
:root{--acc-primary:#9a32df;--acc-primary-dark:#7f24c4;--acc-border:#e3e8ef;--acc-muted:#718096}.acc-page{width:min(1040px,calc(100% - 36px));margin:0 auto;padding:16px 0 70px}.acc-title{font-size:24px;font-weight:800;margin:0 0 18px;color:#151b2b}.acc-alert{background:#fff7dc;border:1px solid #f0d675;color:#725810;border-radius:8px;padding:11px 14px;margin-bottom:14px;font-size:13px}.acc-card{background:#fff;border:1px solid #e7ebf0;border-radius:10px;margin-bottom:16px;box-shadow:0 1px 2px rgba(15,23,42,.03);overflow:hidden}.acc-card-head{min-height:62px;padding:0 22px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--acc-border)}.acc-card-head h2{font-size:17px;margin:0;font-weight:800}.acc-btn{height:38px;padding:0 16px;border:1px solid #ccd5df;background:#fff;border-radius:8px;color:#273142;font-weight:700;cursor:pointer}.acc-btn:hover{background:#f7f9fb}.acc-btn.primary{background:var(--acc-primary);border-color:var(--acc-primary);color:#fff}.acc-btn.primary:hover{background:var(--acc-primary-dark)}.danger-text{color:#dc2626}.acc-info-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0 28px;padding:8px 22px 18px}.acc-info{padding:13px 0;border-bottom:1px solid var(--acc-border);min-width:0}.acc-info span{display:block;font-size:12px;color:#697587;margin-bottom:7px}.acc-info strong{display:block;font-size:14px;font-weight:500;overflow-wrap:anywhere}.acc-span-3{grid-column:span 3}.acc-note{display:flex;align-items:center;gap:10px;padding-top:13px;color:#475569;font-size:13px}.acc-security-row{display:flex;align-items:center;gap:16px;padding:18px 22px;border-bottom:1px solid var(--acc-border)}.acc-security-row:last-child{border-bottom:0}.acc-security-icon{width:34px;color:#111827;flex:0 0 auto}.acc-security-main{flex:1}.acc-security-main strong{font-size:14px}.acc-security-main p{margin:4px 0 0;color:#697587;font-size:13px;line-height:1.45}.acc-switch{position:relative;width:42px;height:23px;display:block;flex:0 0 auto}.acc-switch input{display:none}.acc-switch span{position:absolute;inset:0;border-radius:20px;background:#b8c0ca;cursor:pointer;transition:.2s}.acc-switch span:before{content:"";position:absolute;width:19px;height:19px;left:2px;top:2px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.25);transition:.2s}.acc-switch input:checked+span{background:var(--acc-primary)}.acc-switch input:checked+span:before{transform:translateX(19px)}.acc-device{display:flex;align-items:center;gap:15px;padding:16px 22px;border-bottom:1px solid var(--acc-border)}.acc-device:last-child{border-bottom:0}.acc-device-icon{width:38px;height:38px;border-radius:50%;background:#f3f6f9;display:flex;align-items:center;justify-content:center}.acc-device-main{flex:1;min-width:0}.acc-device-main strong{font-size:14px}.acc-device-main p{margin:5px 0 0;color:#778293;font-size:12px}.acc-badge{display:inline-flex;margin-left:9px;font-size:11px;padding:3px 7px;border-radius:12px}.acc-badge.current,.acc-badge.ok{background:#e7f8ee;color:#168447}.acc-badge.warn{background:#fff0e6;color:#c25b13}.acc-device-actions{display:flex;gap:8px;align-items:center}.acc-icon-btn{width:38px;height:38px;border:1px solid #ccd5df;border-radius:8px;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer}.acc-icon-btn:hover{color:#dc2626;border-color:#f0a1a1}.acc-empty{padding:30px;text-align:center;color:#778293}.acc-modal{position:fixed;inset:0;z-index:120000;display:none;align-items:center;justify-content:center;padding:20px}.acc-modal.open{display:flex}.acc-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.57)}.acc-dialog{position:relative;z-index:1;width:min(760px,calc(100vw - 32px));max-height:calc(100vh - 40px);background:#fff;border-radius:12px;box-shadow:0 24px 75px rgba(15,23,42,.32);overflow:auto}.acc-dialog.small{width:min(520px,calc(100vw - 32px))}.acc-dialog.wide{width:min(860px,calc(100vw - 32px))}.acc-dialog-head{display:flex;align-items:center;justify-content:space-between;padding:17px 22px;border-bottom:1px solid var(--acc-border)}.acc-dialog-head h3{margin:0;font-size:19px}.acc-dialog-head button{border:0;background:none;font-size:24px;color:#596579;cursor:pointer}.acc-dialog-body{padding:20px 22px}.acc-dialog-foot{display:flex;justify-content:flex-end;gap:9px;padding:13px 22px;border-top:1px solid var(--acc-border);background:#fbfcfd}.acc-form-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px 12px}.acc-dialog label{display:block;position:relative}.acc-dialog label>span{display:block;font-size:12px;margin-bottom:6px;color:#384355}.acc-dialog input,.acc-dialog textarea{width:100%;border:1px solid #cfd7e1;border-radius:7px;padding:0 11px;font-size:14px;outline:none}.acc-dialog input{height:38px}.acc-dialog textarea{padding-top:10px;resize:vertical}.acc-dialog input:focus,.acc-dialog textarea:focus{border-color:var(--acc-primary);box-shadow:0 0 0 2px rgba(154,50,223,.09)}.acc-phone-field{position:relative}
.acc-phone-control{position:relative;display:flex;width:100%;height:38px}
.acc-country-trigger{
    width:112px;
    height:38px;
    flex:0 0 112px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    padding:0 9px;
    border:1px solid #cfd7e1;
    border-right:0;
    border-radius:7px 0 0 7px;
    background:#fff;
    color:#273142;
    cursor:pointer;
    font-size:13px
}
.acc-country-trigger:hover{background:#f7f8fa}
.acc-country-flag{font-size:17px;line-height:1}
.acc-country-prefix{font-size:13px;color:#4b5563}
.acc-phone-control>input{
    flex:1;
    min-width:0;
    border-radius:0 7px 7px 0!important
}
.acc-phone-control:focus-within .acc-country-trigger{
    border-color:var(--acc-primary);
    box-shadow:0 0 0 2px rgba(154,50,223,.09)
}
.acc-country-menu{
    position:absolute;
    left:0;
    top:44px;
    z-index:80;
    width:280px;
    max-height:230px;
    overflow-y:auto;
    display:none;
    padding:5px 0;
    background:#fff;
    border:1px solid #d4dce5;
    border-radius:8px;
    box-shadow:0 14px 34px rgba(15,23,42,.22)
}
.acc-country-menu.show{display:block}
.acc-country-menu button{
    width:100%;
    min-height:42px;
    display:grid;
    grid-template-columns:28px 1fr auto 20px;
    align-items:center;
    gap:7px;
    padding:7px 11px;
    border:0;
    background:#fff;
    text-align:left;
    cursor:pointer;
    color:#273142
}
.acc-country-menu button:hover,
.acc-country-menu button.active{background:#f6f1fa}
.acc-country-option-flag{font-size:18px}
.acc-country-option-name{font-size:13px}
.acc-country-menu small{font-size:13px;color:#8a94a3}
.acc-country-check{color:var(--acc-primary);font-size:17px}
.acc-dialog .disabled{background:#f1f3f6}.acc-suggest{position:absolute;left:0;right:0;top:63px;background:#fff;border:1px solid #d4dce5;border-radius:8px;box-shadow:0 12px 28px rgba(15,23,42,.18);display:none;max-height:210px;overflow:auto;z-index:20}.acc-suggest.show{display:block}.acc-suggest button{width:100%;border:0;background:#fff;text-align:left;padding:10px 12px;cursor:pointer;font-size:13px}.acc-suggest button:hover{background:#f4f6f8}.acc-form-error{color:#dc2626;font-size:13px;margin-top:12px;white-space:pre-line}.acc-password{margin-bottom:14px}.acc-password input{padding-right:42px}.acc-password button{position:absolute;right:4px;bottom:3px;width:34px;height:32px;border:0;background:none;cursor:pointer;color:#64748b}.acc-check{display:flex!important;align-items:center;gap:8px;font-size:13px}.acc-check input{width:auto;height:auto}.acc-help{font-size:13px;color:#5f6c7c;line-height:1.55;margin:0 0 16px}.acc-secret{background:#f5f1fb;border:1px solid #ddc9ef;border-radius:9px;padding:12px;margin-bottom:14px}.acc-secret span{display:block;font-size:11px;color:#6b7280}.acc-secret strong{display:block;font-size:15px;letter-spacing:1.2px;margin:5px 0;overflow-wrap:anywhere}.acc-secret button{border:0;background:none;color:#7d24c8;font-weight:700;padding:0;cursor:pointer}.acc-recovery{display:grid;grid-template-columns:1fr 1fr;gap:8px}.acc-recovery code{background:#f3f5f7;border:1px solid #dde3e9;border-radius:7px;padding:9px;text-align:center}.acc-toast-box{position:fixed;top:76px;right:20px;z-index:140000}.acc-toast{margin-bottom:8px;padding:12px 16px;border-radius:8px;color:#fff;font-size:13px;font-weight:700;box-shadow:0 10px 30px rgba(0,0,0,.18)}@media(max-width:760px){.acc-info-grid,.acc-form-grid{grid-template-columns:1fr}.acc-span-3{grid-column:span 1}.acc-device{align-items:flex-start}.acc-device-actions{flex-direction:column}.acc-page{width:calc(100% - 20px)}}

/* Quốc kỳ tại ô số điện thoại */
.acc-country-flag{
    display:block!important;
    width:24px!important;
    height:16px!important;
    min-width:24px!important;
    object-fit:cover;
    border-radius:2px;
    box-shadow:0 0 0 1px rgba(15,23,42,.15);
}

.acc-country-option-flag{
    display:flex;
    align-items:center;
    justify-content:center;
    width:26px;
}

.acc-country-option-flag img{
    display:block;
    width:24px;
    height:16px;
    object-fit:cover;
    border-radius:2px;
    box-shadow:0 0 0 1px rgba(15,23,42,.15);
}

</style>
<script>
const ACC={csrf:@json(csrf_token()),urls:{profile:@json(route('admin.account.profile')),password:@json(route('admin.account.password')),prepare2fa:@json(route('admin.account.two-factor.prepare')),enable2fa:@json(route('admin.account.two-factor.enable')),disable2fa:@json(route('admin.account.two-factor.disable')),provinces:@json(route('admin.account.addresses.provinces')),wards:@json(route('admin.account.addresses.wards')),sessions:@json(url('/admin/account/sessions'))}};
function accOpen(id){document.getElementById(id)?.classList.add('open')}function accClose(id){document.getElementById(id)?.classList.remove('open')}function accToast(msg,ok=true){let b=document.querySelector('.acc-toast-box');if(!b){b=document.createElement('div');b.className='acc-toast-box';document.body.appendChild(b)}const t=document.createElement('div');t.className='acc-toast';t.style.background=ok?'#16a34a':'#dc2626';t.textContent=msg;b.appendChild(t);setTimeout(()=>t.remove(),3000)}function accErrorText(data){if(data?.errors)return Object.values(data.errors).flat().join('\n');return data?.message||'Có lỗi xảy ra.'}async function accFetch(url,opt={}){opt.headers={Accept:'application/json','X-CSRF-TOKEN':ACC.csrf,...(opt.headers||{})};const r=await fetch(url,opt);const d=await r.json().catch(()=>({message:'Máy chủ trả về dữ liệu không hợp lệ.'}));if(!r.ok)throw d;return d}
function accShowPassword(btn){const input=btn.parentElement.querySelector('input');input.type=input.type==='password'?'text':'password'}
function debounce(fn,wait=250){let t;return(...a)=>{clearTimeout(t);t=setTimeout(()=>fn(...a),wait)}}function esc(s){return String(s??'').replace(/[&<>'"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]))}
function setupSuggest(inputId,boxId,urlBuilder,onChoose){const input=document.getElementById(inputId),box=document.getElementById(boxId);const load=debounce(async()=>{try{const d=await accFetch(urlBuilder(input.value));box.innerHTML=d.items.map(x=>`<button type="button" data-code="${esc(x.code)}" data-name="${esc(x.name)}">${esc(x.name)}</button>`).join('')||'<button type="button" disabled>Không tìm thấy dữ liệu</button>';box.classList.add('show')}catch(e){box.classList.remove('show')}},180);input.addEventListener('input',load);input.addEventListener('focus',load);box.addEventListener('click',e=>{const b=e.target.closest('button[data-code]');if(!b)return;onChoose(b.dataset.code,b.dataset.name);box.classList.remove('show')})}
setupSuggest('provinceInput','provinceSuggest',q=>ACC.urls.provinces+'?q='+encodeURIComponent(q),(code,name)=>{document.getElementById('provinceCode').value=code;document.getElementById('provinceInput').value=name;document.getElementById('wardCode').value='';document.getElementById('wardInput').value=''});setupSuggest('wardInput','wardSuggest',q=>ACC.urls.wards+'?province_code='+encodeURIComponent(document.getElementById('provinceCode').value)+'&q='+encodeURIComponent(q),(code,name)=>{document.getElementById('wardCode').value=code;document.getElementById('wardInput').value=name});document.addEventListener('click',e=>document.querySelectorAll('.acc-suggest.show').forEach(x=>{if(!x.parentElement.contains(e.target))x.classList.remove('show')}));
const accCountryTrigger=document.getElementById('accCountryTrigger');
const accCountryMenu=document.getElementById('accCountryMenu');
const accCountryFlag=document.getElementById('accCountryFlag');
const accCountryPrefix=document.getElementById('accCountryPrefix');

const accFlagMap={
    '+84':'/images/flags/vn.svg',
    '+1':'/images/flags/us.svg',
    '+44':'/images/flags/gb.svg',
    '+61':'/images/flags/au.svg'
};

function accSetCountryFlag(prefix){
    if(!accCountryFlag)return;

    accCountryFlag.src=
        accFlagMap[String(prefix||'').trim()]
        || accFlagMap['+84'];
}

/* Đổi emoji trong danh sách thành ảnh SVG thật */
document
    .querySelectorAll('#accCountryMenu button[data-prefix]')
    .forEach(button=>{
        const holder=button.querySelector(
            '.acc-country-option-flag'
        );

        if(!holder)return;

        const prefix=String(
            button.dataset.prefix||''
        ).trim();

        const image=document.createElement('img');

        image.src=
            accFlagMap[prefix]
            || accFlagMap['+84'];

        image.alt=
            button.dataset.country
            || prefix;

        holder.replaceChildren(image);
    });

accSetCountryFlag(
    accCountryPrefix?.textContent?.trim()||'+84'
);


accCountryTrigger?.addEventListener('click',e=>{
    e.preventDefault();
    e.stopPropagation();
    accCountryMenu?.classList.toggle('show');
});

accCountryMenu?.addEventListener('click',e=>{
    const option=e.target.closest('button[data-prefix]');
    if(!option)return;

    accSetCountryFlag(option.dataset.prefix);
    accCountryPrefix.textContent=option.dataset.prefix;

    accCountryMenu.querySelectorAll('button[data-prefix]').forEach(button=>{
        const check=button.querySelector('.acc-country-check');
        button.classList.toggle('active',button===option);
        if(check)check.textContent=button===option?'✓':'';
    });

    accCountryMenu.classList.remove('show');
});

document.addEventListener('click',e=>{
    if(!e.target.closest('.acc-phone-control')){
        accCountryMenu?.classList.remove('show');
    }
});


function accSetView(id,value,emptyText='Chưa có'){
    const element=document.getElementById(id);
    if(element)element.textContent=String(value||'').trim()||emptyText;
}

function accFormatBirthday(value){
    const raw=String(value||'').trim();
    if(!raw)return 'Chưa có';

    const parts=raw.split('-');
    if(parts.length!==3)return raw;

    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

function accApplyProfileView(form,formData){
    const getValue=name=>{
        const formValue=formData.get(name);

        if(formValue!==null && typeof formValue!=='object'){
            return String(formValue).trim();
        }

        return String(form.elements[name]?.value||'').trim();
    };

    const name=getValue('name');
    const username=getValue('username');
    const phone=getValue('phone');
    const email=getValue('email');
    const birthday=getValue('birthday');
    const address=getValue('address');
    const note=getValue('profile_note');

    const province=String(
        document.getElementById('provinceInput')?.value||''
    ).trim();

    const ward=String(
        document.getElementById('wardInput')?.value||''
    ).trim();

    accSetView('viewName',name);
    accSetView('viewUsername',username);
    accSetView('viewPhone',phone);
    accSetView('viewEmail',email);
    accSetView('viewBirthday',accFormatBirthday(birthday));

    const fullAddress=[address,ward,province]
        .filter(value=>value)
        .join(', ');

    accSetView('viewAddress',fullAddress);
    accSetView('viewNote',note,'Chưa có ghi chú');

    const modalTitle=document.querySelector(
        '#profileModal .acc-dialog-head h3'
    );

    if(modalTitle){
        modalTitle.textContent=
            'Sửa thông tin của '+(username||name||'tài khoản');
    }

    /*
     * Cập nhật tên và email trên menu tài khoản phía trên
     * mà không cần tải lại trang.
     */
    document.querySelectorAll('.kiot-user-info strong').forEach(element=>{
        if(name)element.textContent=name;
    });

    document.querySelectorAll('.kiot-user-info span').forEach(element=>{
        if(email)element.textContent=email;
    });
}

document.getElementById('profileForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('profileError');err.textContent='';const fd=new FormData(e.currentTarget);
let localPhone=String(document.getElementById('accountPhone')?.value||'').replace(/[^0-9]/g,'');
const selectedPrefix=String(document.getElementById('accCountryPrefix')?.textContent||'+84').trim();
const prefixDigits=selectedPrefix.replace(/[^0-9]/g,'');

localPhone=localPhone.replace(/^0+/,'');

if(prefixDigits && localPhone.startsWith(prefixDigits)){
    localPhone=localPhone.slice(prefixDigits.length);
}

fd.set('phone',localPhone?selectedPrefix+localPhone:'');
fd.append('_method','PATCH');try{const d=await accFetch(ACC.urls.profile,{method:'POST',body:fd});accToast(d.message);accClose('profileModal');accApplyProfileView(e.currentTarget,fd)}catch(x){err.textContent=accErrorText(x)}});
document.getElementById('passwordForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('passwordError');err.textContent='';const fd=new FormData(e.currentTarget);fd.append('_method','PUT');try{const d=await accFetch(ACC.urls.password,{method:'POST',body:fd});accToast(d.message);e.currentTarget.reset();accClose('passwordModal')}catch(x){err.textContent=accErrorText(x)}});
async function accToggleTwoFactor(toggle){if(toggle.checked){try{accOpen('twoFactorModal');const d=await accFetch(ACC.urls.prepare2fa,{method:'POST'});document.getElementById('twoFactorSecret').textContent=d.secret}catch(e){toggle.checked=false;accClose('twoFactorModal');accToast(accErrorText(e),false)}}else{const password=prompt('Nhập mật khẩu hiện tại để tắt xác thực hai lớp:');if(!password){toggle.checked=true;return}const fd=new FormData();fd.append('current_password',password);fd.append('_method','DELETE');try{const d=await accFetch(ACC.urls.disable2fa,{method:'POST',body:fd});accToast(d.message)}catch(e){toggle.checked=true;accToast(accErrorText(e),false)}}}
function accCancelTwoFactor(){document.getElementById('twoFactorToggle').checked={{ $user->two_factor_enabled ? 'true' : 'false' }};accClose('twoFactorModal')}function accCopySecret(){navigator.clipboard.writeText(document.getElementById('twoFactorSecret').textContent);accToast('Đã sao chép khóa thiết lập.')}
document.getElementById('twoFactorForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('twoFactorError');err.textContent='';const fd=new FormData(e.currentTarget);try{const d=await accFetch(ACC.urls.enable2fa,{method:'POST',body:fd});accClose('twoFactorModal');document.getElementById('recoveryCodes').innerHTML=d.recovery_codes.map(c=>`<code>${esc(c)}</code>`).join('');accOpen('recoveryModal');accToast(d.message)}catch(x){err.textContent=accErrorText(x)}});
async function accConfirmDevice(id){try{const d=await accFetch(ACC.urls.sessions+'/'+encodeURIComponent(id)+'/confirm',{method:'POST'});accToast(d.message);location.reload()}catch(e){accToast(accErrorText(e),false)}}async function accRevokeDevice(id,current){if(!confirm(current?'Đăng xuất thiết bị hiện tại?':'Ngừng phiên đăng nhập trên thiết bị này?'))return;try{const fd=new FormData();fd.append('_method','DELETE');const d=await accFetch(ACC.urls.sessions+'/'+encodeURIComponent(id),{method:'POST',body:fd});accToast(d.message);if(d.redirect)location.href=d.redirect;else document.querySelector(`[data-session="${CSS.escape(id)}"]`)?.remove()}catch(e){accToast(accErrorText(e),false)}}async function accRevokeOthers(){if(!confirm('Đăng xuất tất cả thiết bị khác?'))return;try{const fd=new FormData();fd.append('_method','DELETE');const d=await accFetch(ACC.urls.sessions,{method:'POST',body:fd});accToast(d.message);location.reload()}catch(e){accToast(accErrorText(e),false)}}
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.acc-modal.open').forEach(m=>m.classList.remove('open'))});
</script>
@endsection
