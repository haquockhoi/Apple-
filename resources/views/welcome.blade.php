<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Apple Admin - Phần mềm quản lý bán laptop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Favicon --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jfif') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #eef7ff;
            color: #071b3a;
        }

        .landing-page {
            min-height: 100vh;
            background:
                radial-gradient(circle at 75% 30%, rgba(34, 197, 94, 0.16), transparent 32%),
                radial-gradient(circle at 45% 55%, rgba(59, 130, 246, 0.16), transparent 30%),
                linear-gradient(120deg, #f4fbff 0%, #eaf6ff 48%, #f2fff8 100%);
            overflow: hidden;
        }

        .landing-header {
            height: 88px;
            padding: 0 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .brand-logo {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, #0f172a, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 27px;
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.22);
        }

        .brand-text strong {
            display: block;
            font-size: 31px;
            line-height: 1;
            font-weight: 900;
            color: #062452;
            letter-spacing: -0.8px;
        }

        .brand-text span {
            display: block;
            margin-top: 5px;
            color: #56708f;
            font-size: 14px;
            font-weight: 600;
        }

        .landing-nav {
            display: flex;
            align-items: center;
            gap: 38px;
        }

        .landing-nav a {
            color: #1f2937;
            text-decoration: none;
            font-size: 17px;
            font-weight: 800;
            white-space: nowrap;
        }

        .landing-nav a:hover {
            color: #006df0;
        }

        .auth-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .auth-btn {
            height: 48px;
            padding: 0 25px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 17px;
            font-weight: 900;
            transition: 0.18s;
            cursor: pointer;
            font-family: inherit;
        }

        .auth-btn.login {
            background: #fff;
            color: #006df0;
            border: 2px solid #0b7cff;
        }

        .auth-btn.login:hover {
            background: #eff6ff;
        }

        .auth-btn.register {
            background: #0878f8;
            color: #fff;
            border: 2px solid #0878f8;
            box-shadow: 0 16px 30px rgba(8, 120, 248, 0.22);
        }

        .auth-btn.register:hover {
            background: #0067df;
            transform: translateY(-1px);
        }

        .auth-logout-form {
            margin: 0;
        }

        .hero {
            min-height: calc(100vh - 88px);
            padding: 70px 70px 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: center;
            position: relative;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            width: fit-content;
            padding: 10px 18px;
            border-radius: 999px;
            background: #fff;
            color: #0878f8;
            font-weight: 900;
            font-size: 15px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            margin-bottom: 24px;
        }

        .hero h1 {
            margin: 0;
            max-width: 650px;
            color: #062452;
            font-size: clamp(48px, 5.4vw, 78px);
            line-height: 1.08;
            letter-spacing: -2.2px;
            font-weight: 950;
        }

        .hero p {
            max-width: 590px;
            margin: 24px 0 0;
            color: #52677f;
            font-size: 19px;
            line-height: 1.7;
            font-weight: 600;
        }

        .hero-actions {
            margin-top: 34px;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .primary-cta {
            height: 64px;
            padding: 0 34px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: #0878f8;
            color: #fff;
            font-size: 21px;
            font-weight: 950;
            box-shadow: 0 18px 36px rgba(8, 120, 248, 0.28);
            transition: 0.18s;
        }

        .primary-cta:hover {
            background: #0067df;
            transform: translateY(-2px);
        }

        .secondary-cta {
            height: 64px;
            padding: 0 26px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            background: #dbeafe;
            color: #0878f8;
            font-size: 21px;
            font-weight: 950;
            transition: 0.18s;
        }

        .secondary-cta span {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        }

        .secondary-cta:hover {
            background: #bfdbfe;
        }

        .hero-stats {
            margin-top: 34px;
            display: flex;
            gap: 42px;
            flex-wrap: wrap;
        }

        .stat strong {
            display: block;
            color: #062452;
            font-size: 34px;
            font-weight: 950;
            letter-spacing: -0.8px;
        }

        .stat span {
            display: block;
            color: #425a75;
            font-size: 16px;
            font-weight: 700;
            margin-top: 5px;
        }

        .hero-visual {
            position: relative;
            min-height: 610px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .circle-glow {
            position: absolute;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            border: 5px solid rgba(8, 120, 248, 0.12);
            box-shadow:
                0 0 0 34px rgba(34, 197, 94, 0.08),
                0 0 0 78px rgba(8, 120, 248, 0.06);
        }

        .person-card {
            position: relative;
            z-index: 2;
            width: min(430px, 90%);
            min-height: 520px;
            border-radius: 44px;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.92), rgba(255,255,255,0.42)),
                url('https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=900&q=80');
            background-size: cover;
            background-position: center;
            box-shadow: 0 35px 70px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }

        .person-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.2), rgba(8, 120, 248, 0.13));
        }

        .floating-card {
            position: absolute;
            z-index: 4;
            min-width: 270px;
            max-width: 360px;
            padding: 22px 24px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            box-shadow: 0 24px 50px rgba(15, 23, 42, 0.16);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .floating-card .icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            flex-shrink: 0;
        }

        .floating-card strong {
            display: block;
            color: #062452;
            font-size: 20px;
            line-height: 1.35;
            font-weight: 950;
        }

        .floating-card.one {
            top: 42px;
            left: 10px;
        }

        .floating-card.two {
            right: -12px;
            top: 245px;
        }

        .floating-card.three {
            left: 24px;
            bottom: 50px;
        }

        .promo {
            position: absolute;
            left: 70px;
            bottom: 32px;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            padding: 13px 19px;
            border-radius: 999px;
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.1);
            color: #062452;
            font-weight: 900;
        }

        .promo span {
            background: #16a34a;
            color: #fff;
            padding: 8px 15px;
            border-radius: 999px;
        }

        @media (max-width: 1280px) {
            .landing-header {
                padding: 0 34px;
            }

            .landing-nav {
                gap: 22px;
            }

            .hero {
                padding: 52px 34px 40px;
            }

            .promo {
                left: 34px;
            }
        }

        @media (max-width: 1050px) {
            .landing-nav {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero-visual {
                min-height: 520px;
            }

            .floating-card.two {
                right: 20px;
            }
        }

        @media (max-width: 640px) {
            .landing-header {
                height: auto;
                padding: 20px;
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .auth-actions {
                width: 100%;
            }

            .auth-btn {
                flex: 1;
                height: 44px;
                font-size: 15px;
            }

            .hero {
                padding: 32px 20px;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero p {
                font-size: 16px;
            }

            .primary-cta,
            .secondary-cta {
                width: 100%;
                height: 56px;
                justify-content: center;
                font-size: 18px;
            }

            .hero-visual {
                display: none;
            }

            .promo {
                position: static;
                margin: 20px;
            }
        }
    </style>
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