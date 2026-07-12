<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực hai lớp | Apple Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/split-css/auth/account-two-factor-challenge.blade-style-1-7f42cef5.css') }}?v=1">
</head>
<body>
<div class="tfa-page">
    <form class="tfa-card" method="POST" action="{{ route('account.two-factor.verify') }}">
        @csrf
        <div class="tfa-head">
            <h1>Xác thực hai lớp</h1>
            <p>Nhập mã 6 số trong ứng dụng xác thực để tiếp tục đăng nhập tài khoản <strong>{{ $user->username ?: $user->email }}</strong>.</p>
        </div>
        <div class="tfa-body">
            <div id="tfaCodeBox">
                <label class="tfa-label">Mã xác thực</label>
                <input class="tfa-input" name="code" inputmode="numeric" maxlength="6" autocomplete="one-time-code" autofocus placeholder="000000">
            </div>
            <div class="ia_s_6b99de8b696f" id="tfaRecoveryBox">
                <label class="tfa-label">Mã khôi phục</label>
                <input class="tfa-input ia_s_c5934502ee1c" name="recovery_code" placeholder="XXXXX-XXXXX">
            </div>
            @error('code')<div class="tfa-error">{{ $message }}</div>@enderror
            <button type="button" class="tfa-switch" data-ia-on-click="h_4bd2437269cb">Dùng mã khôi phục</button>
            <div class="tfa-help">Mỗi mã khôi phục chỉ dùng được một lần.</div>
        </div>
        <div class="tfa-actions">
            <button type="button" class="tfa-btn" data-ia-on-click="h_7830c5ebd537">Đăng xuất</button>
            <button class="tfa-btn primary" type="submit">Xác nhận</button>
        </div>
    </form>
    <form class="ia_s_6b99de8b696f" id="logoutForm" method="POST" action="{{ route('logout') }}">@csrf</form>
</div>
<script src="{{ asset('assets/auth/account-two-factor-challenge/manual-script-1.js') }}?v=1"></script>
    <link rel="stylesheet" href="{{ asset('assets/refactor/inline-attributes.css') }}?v=2">
    <script src="{{ asset('assets/refactor/inline-events.js') }}?v=2"></script>
</body>
</html>
