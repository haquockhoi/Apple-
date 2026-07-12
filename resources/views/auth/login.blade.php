<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập | Apple Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('assets/split-css/auth/login.blade-style-1-1b16606a.css') }}?v=1">
</head>

<body>
    <div class="login-card">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="login-body">
                <div class="logo-box">
                    <div class="logo-icon">💻</div>

                    <div class="logo-text">
                        <h1>Apple</h1>
                        <p>Laptop Store Admin</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="error-box">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @if (session('status'))
                    <div class="error-box ia_s_0ebf663b99c7">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="form-group">
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Tên đăng nhập / Email"
                        class="form-control"
                    >
                </div>

                <div class="form-group">
                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Mật khẩu"
                        class="form-control"
                    >
                </div>

                <div class="form-row">
                    <label class="remember">
                        <input type="checkbox" name="remember" checked>
                        Duy trì đăng nhập
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot">
                            Quên mật khẩu?
                        </a>
                    @endif
                </div>
            </div>

            <div class="button-row">
                <button type="submit" class="btn-login btn-manage">
                    📊 Quản lý
                </button>

                <button type="submit" class="btn-login btn-sale">
                    🛒 Bán hàng
                </button>
            </div>
        </form>
    </div>

    <div class="footer-text">
        ☎ Hỗ trợ: <strong>0899019125</strong> &nbsp;&nbsp; 🇻🇳 Tiếng Việt
    </div>
    <link rel="stylesheet" href="{{ asset('assets/refactor/inline-attributes.css') }}?v=2">
    <script src="{{ asset('assets/refactor/inline-events.js') }}?v=2"></script>
</body>
</html>