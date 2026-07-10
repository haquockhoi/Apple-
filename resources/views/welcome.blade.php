<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Apple Admin - Phần mềm quản lý bán laptop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Favicon --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jfif') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('assets/split-css/welcome.blade-style-1-44d1efab.css') }}?v=1">
</head>

<body>
    <div class="landing-page">
        <header class="landing-header">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">💻</div>

                <div class="brand-text">
                    <strong>Apple</strong>
                    <span>Laptop Store Admin</span>
                </div>
            </a>

            <nav class="landing-nav">
                <a href="#">Sản phẩm</a>
                <a href="#">Giải pháp</a>
                <a href="#">Khách hàng</a>
                <a href="#">Phí dịch vụ</a>
                <a href="#">Hỗ trợ</a>
                <a href="#">Tin tức</a>
                <a href="#">Về Apple</a>
            </nav>

            <div class="auth-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="auth-btn login">
                        Vào quản trị
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="auth-logout-form">
                        @csrf

                        <button type="submit" class="auth-btn register">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="auth-btn login">
                            Đăng nhập
                        </a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="auth-btn register">
                            Đăng ký
                        </a>
                    @endif
                @endauth
            </div>
        </header>

        <main class="hero">
            <section class="hero-content">
                <div class="hero-badge">
                    ✨ Phiên bản quản lý bán laptop dành cho cửa hàng
                </div>

                <h1>
                    Phần mềm quản lý bán laptop chuyên nghiệp
                </h1>

                <p>
                    Quản lý sản phẩm, khách hàng, nhà cung cấp, đơn hàng, tồn kho và doanh thu trong một hệ thống duy nhất.
                    Giao diện thân thiện, dễ dùng, phù hợp mô hình cửa hàng laptop.
                </p>

                <div class="hero-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="primary-cta">
                            Vào trang quản trị
                        </a>

                        <a href="{{ route('admin.products.index') }}" class="secondary-cta">
                            Xem sản phẩm
                            <span>▶</span>
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="primary-cta">
                                Dùng thử miễn phí
                            </a>
                        @endif

                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="secondary-cta">
                                Khám phá
                                <span>▶</span>
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="hero-stats">
                    <div class="stat">
                        <strong>300+</strong>
                        <span>sản phẩm có thể quản lý</span>
                    </div>

                    <div class="stat">
                        <strong>10.000+</strong>
                        <span>đơn hàng xử lý mỗi tháng</span>
                    </div>
                </div>
            </section>

            <section class="hero-visual">
                <div class="circle-glow"></div>

                <div class="person-card"></div>

                <div class="floating-card one">
                    <div class="icon">💻</div>
                    <strong>Quản lý sản phẩm laptop</strong>
                </div>

                <div class="floating-card two">
                    <div class="icon">💳</div>
                    <strong>Theo dõi đơn hàng và thanh toán</strong>
                </div>

                <div class="floating-card three">
                    <div class="icon">📦</div>
                    <strong>Kiểm soát tồn kho nhanh chóng</strong>
                </div>
            </section>
        </main>

        <div class="promo">
            <span>Mới</span>
            Giao diện demo phong cách KiotViet cho Apple Admin
        </div>
    </div>
</body>
</html>