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
        <div class="acc-card-head"><h2>Thông tin người dùng</h2><button class="acc-btn" type="button" data-ia-on-click="h_cf5fe4969db2">Chỉnh sửa</button></div>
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
            <button class="acc-btn" type="button" data-ia-on-click="h_207ba624a412">Đổi mật khẩu</button>
        </div>
        <div class="acc-security-row">
            <div class="acc-security-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></div>
            <div class="acc-security-main"><strong>Xác thực 2 lớp cho tài khoản của bạn</strong><p>Yêu cầu mã xác thực khi đăng nhập trên thiết bị lạ.</p></div>
            <label class="acc-switch"><input id="twoFactorToggle" type="checkbox" {{ $user->two_factor_enabled ? 'checked' : '' }} data-ia-on-change="h_7ba2ce220309"><span></span></label>
        </div>
    </section>

    <section class="acc-card">
        <div class="acc-card-head"><h2>Các thiết bị đã đăng nhập</h2>@if($sessions->count()>1)<button class="acc-btn danger-text" data-ia-on-click="h_8fa2a5457581">Đăng xuất thiết bị khác</button>@endif</div>
        <div id="deviceList">
            @forelse($sessions as $session)
                <div class="acc-device" data-session="{{ $session->id }}">
                    <div class="acc-device-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div>
                    <div class="acc-device-main">
                        <div><strong>{{ $session->name }}</strong>@if($session->is_current)<span class="acc-badge current">Thiết bị hiện tại</span>@elseif($session->is_confirmed)<span class="acc-badge ok">Đã kiểm tra</span>@else<span class="acc-badge warn">Chưa kiểm tra</span>@endif</div>
                        <p>{{ $session->ip_address }} · {{ $session->last_activity_text }}</p>
                    </div>
                    <div class="acc-device-actions">
                        @if(!$session->is_confirmed)<button class="acc-btn" data-ia-on-click="dyn_account_confirm_device" data-ia-id="{{ $session->id }}">Kiểm tra</button>@endif
                        <button class="acc-icon-btn" title="Đăng xuất thiết bị" data-ia-on-click="dyn_account_revoke_device" data-ia-id="{{ $session->id }}" data-ia-current="{{ $session->is_current ? 'true' : 'false' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg></button>
                    </div>
                </div>
            @empty
                <div class="acc-empty">Không tìm thấy phiên đăng nhập trong bảng sessions.</div>
            @endforelse
        </div>
    </section>
</div>

<div class="acc-modal" id="profileModal">
    <div class="acc-backdrop" data-ia-on-click="h_95be5afee20b"></div>
    <form id="profileForm" class="acc-dialog wide">
        <div class="acc-dialog-head"><h3>Sửa thông tin của {{ $user->username ?: $user->name }}</h3><button type="button" data-ia-on-click="h_95be5afee20b">×</button></div>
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
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" data-ia-on-click="h_95be5afee20b">Hủy</button><button class="acc-btn primary" type="submit">Lưu</button></div>
    </form>
</div>

<div class="acc-modal" id="passwordModal">
    <div class="acc-backdrop" data-ia-on-click="h_f729b92973b5"></div>
    <form id="passwordForm" class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Đổi mật khẩu</h3><button type="button" data-ia-on-click="h_f729b92973b5">×</button></div>
        <div class="acc-dialog-body">
            <label class="acc-password"><span>Mật khẩu hiện tại</span><input name="current_password" type="password" required><button type="button" data-ia-on-click="h_2c6e0c0d5b38">◉</button></label>
            <label class="acc-password"><span>Mật khẩu mới</span><input name="password" type="password" required minlength="8"><button type="button" data-ia-on-click="h_2c6e0c0d5b38">◉</button></label>
            <label class="acc-password"><span>Nhập lại mật khẩu mới</span><input name="password_confirmation" type="password" required><button type="button" data-ia-on-click="h_2c6e0c0d5b38">◉</button></label>
            <label class="acc-check"><input name="logout_other_devices" type="checkbox" value="1" checked> Đăng xuất khỏi các thiết bị khác</label>
            <div class="acc-form-error" id="passwordError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" data-ia-on-click="h_f729b92973b5">Hủy</button><button class="acc-btn primary" type="submit">Lưu</button></div>
    </form>
</div>

<div class="acc-modal" id="twoFactorModal">
    <div class="acc-backdrop" data-ia-on-click="h_468bea254fcf"></div>
    <form id="twoFactorForm" class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Thiết lập xác thực 2 lớp</h3><button type="button" data-ia-on-click="h_468bea254fcf">×</button></div>
        <div class="acc-dialog-body">
            <p class="acc-help">Mở Google Authenticator, Microsoft Authenticator hoặc ứng dụng TOTP khác, sau đó nhập khóa bên dưới.</p>
            <div class="acc-secret"><span>Khóa thiết lập</span><strong id="twoFactorSecret">Đang tạo...</strong><button type="button" data-ia-on-click="h_ca0a5a3ce024">Sao chép</button></div>
            <label><span>Mã xác thực 6 số</span><input name="code" inputmode="numeric" maxlength="6" placeholder="000000" required></label>
            <div class="acc-form-error" id="twoFactorError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" data-ia-on-click="h_468bea254fcf">Bỏ qua</button><button class="acc-btn primary" type="submit">Bật xác thực</button></div>
    </form>
</div>

<div class="acc-modal" id="recoveryModal">
    <div class="acc-backdrop"></div>
    <div class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Mã khôi phục</h3></div>
        <div class="acc-dialog-body"><p class="acc-help">Lưu các mã này ở nơi an toàn. Mỗi mã chỉ sử dụng được một lần.</p><div class="acc-recovery" id="recoveryCodes"></div></div>
        <div class="acc-dialog-foot"><button class="acc-btn primary" data-ia-on-click="h_d91974d7fd78">Tôi đã lưu</button></div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/account/index.blade-style-1-b0fa2074.css') }}?v=1">
<script
    src="{{ asset('assets/admin/account/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.account.profile'),'e2'=>route('admin.account.password'),'e3'=>route('admin.account.two-factor.prepare'),'e4'=>route('admin.account.two-factor.enable'),'e5'=>route('admin.account.two-factor.disable'),'e6'=>route('admin.account.addresses.provinces'),'e7'=>route('admin.account.addresses.wards'),'e8'=>url('/admin/account/sessions'),'e9'=>(bool)$user->two_factor_enabled], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
