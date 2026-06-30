<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực hai lớp | Apple Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *{box-sizing:border-box}body{margin:0;font-family:Inter,Arial,sans-serif;background:#eef3f8;color:#172033}.tfa-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}.tfa-card{width:min(460px,100%);background:#fff;border-radius:14px;box-shadow:0 24px 70px rgba(15,23,42,.18);overflow:hidden}.tfa-head{padding:24px 28px 18px;border-bottom:1px solid #e8edf3}.tfa-head h1{font-size:21px;margin:0 0 8px}.tfa-head p{font-size:14px;color:#667085;margin:0;line-height:1.5}.tfa-body{padding:24px 28px}.tfa-label{display:block;font-size:13px;font-weight:700;margin-bottom:7px}.tfa-input{width:100%;height:46px;border:1px solid #cfd8e3;border-radius:8px;padding:0 13px;font-size:17px;letter-spacing:4px;outline:none}.tfa-input:focus{border-color:#8f36df;box-shadow:0 0 0 3px rgba(143,54,223,.12)}.tfa-error{margin-top:8px;color:#dc2626;font-size:13px}.tfa-switch{border:0;background:none;color:#7c2bd3;padding:0;margin-top:14px;font-weight:700;cursor:pointer}.tfa-actions{display:flex;justify-content:flex-end;gap:10px;padding:16px 28px;border-top:1px solid #e8edf3;background:#fafbfc}.tfa-btn{height:42px;padding:0 20px;border-radius:8px;border:1px solid #cfd8e3;background:#fff;font-weight:700;cursor:pointer}.tfa-btn.primary{border-color:#9236d9;background:#9236d9;color:#fff}.tfa-help{margin-top:16px;font-size:12px;color:#7c8798;line-height:1.5}
    </style>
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
            <div id="tfaRecoveryBox" style="display:none">
                <label class="tfa-label">Mã khôi phục</label>
                <input class="tfa-input" name="recovery_code" style="letter-spacing:1px" placeholder="XXXXX-XXXXX">
            </div>
            @error('code')<div class="tfa-error">{{ $message }}</div>@enderror
            <button type="button" class="tfa-switch" onclick="toggleRecovery()">Dùng mã khôi phục</button>
            <div class="tfa-help">Mỗi mã khôi phục chỉ dùng được một lần.</div>
        </div>
        <div class="tfa-actions">
            <button type="button" class="tfa-btn" onclick="document.getElementById('logoutForm').submit()">Đăng xuất</button>
            <button class="tfa-btn primary" type="submit">Xác nhận</button>
        </div>
    </form>
    <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none">@csrf</form>
</div>
<script>
function toggleRecovery(){const a=document.getElementById('tfaCodeBox'),b=document.getElementById('tfaRecoveryBox');const recovery=b.style.display==='none';a.style.display=recovery?'none':'';b.style.display=recovery?'':'none';document.querySelector('[name="'+(recovery?'recovery_code':'code')+'"]').focus();event.currentTarget.textContent=recovery?'Dùng mã từ ứng dụng xác thực':'Dùng mã khôi phục';}
</script>
</body>
</html>
