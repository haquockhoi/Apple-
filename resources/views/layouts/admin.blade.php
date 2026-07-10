<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Apple Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Favicon tab trình duyệt --}}
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jfif') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/admin/layouts/theme-kiot-icon.css') }}">
</head>

<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen">

        {{-- Header kiểu KiotViet --}}
        <header class="kiot-admin-header">

            {{-- Thanh trắng trên --}}
            <div class="kiot-topbar">
                <a href="{{ route('admin.dashboard') }}" class="kiot-brand">
                    <div class="kiot-brand-icon">
                        💻
                    </div>

                    <div class="kiot-brand-text">
                        <strong>Apple</strong>
                        <span>Laptop Store Admin</span>
                    </div>
                </a>

                <div class="kiot-top-actions">
                    <span class="kiot-theme-group" style="display:inline-flex;align-items:center;gap:6px;">
    <button type="button" class="kiot-top-icon" title="Chủ đề" aria-label="Chủ đề" style="padding:0;width:auto;">🎨</button>
    <span class="kiot-top-label" style="cursor:pointer;" onclick="event.stopPropagation(); this.previousElementSibling.click();">Chủ đề</span>
</span>
                    <div class="kiot-help-box" style="position:relative;display:inline-flex;">
                        <button type="button" class="kiot-top-icon" title="Hỗ trợ" onclick="event.stopPropagation(); this.closest('.kiot-help-box').classList.toggle('open')"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.2 9.2a2.8 2.8 0 0 1 5.4 1c0 1.8-2.6 2.4-2.6 2.4"/>
                       <circle cx="12" cy="16.6" r=".6" fill="currentColor"/></svg> <span class="kiot-top-label">Hỗ trợ</span></button>
                        <div class="kiot-help-menu">
                            <a href="#" class="kiot-help-item"><span>📘</span> Hướng dẫn sử dụng</a>
                            <a href="https://www.teamviewer.com/download/" target="_blank" rel="noopener" class="kiot-help-item"><span>🔵</span> Tải TeamViewer</a>
                            <a href="https://ultraviewer.net/vi/download.html" target="_blank" rel="noopener" class="kiot-help-item"><span>🟦</span> Tải UltraViewer</a>
                            <a href="https://anydesk.com/vi/downloads" target="_blank" rel="noopener" class="kiot-help-item"><span>🔴</span> Tải AnyDesk</a>
                            <a href="tel:0899019125" class="kiot-help-item kiot-help-hot"><span>📞</span> Hotline: 0899019125</a>
                        </div>
                    </div>
                    <button type="button" class="kiot-top-icon" title="Góp ý" onclick="appFeedbackOpen()"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 0 1-3.8-.9L3 21l1.9-5.7A8.38 8.38 0 0 1 4 11.5 8.5 8.5 0 0 1 12.5 3 8.38 8.38 0 0 1 21 11.5z"/></svg> <span class="kiot-top-label">Góp ý</span></button>
                   <div class="kiot-language" onclick="event.stopPropagation(); this.classList.toggle('open')" style="cursor:pointer;position:relative;">
                        <span>🇻🇳</span>
                        <strong>Tiếng Việt</strong>
                        <span>⌄</span>
                        <div class="kiot-lang-menu">
                            <a class="kiot-lang-item active"><span>🇻🇳</span> Tiếng Việt <span class="kiot-lang-check">✓</span></a>
                            <a class="kiot-lang-item" onclick="event.stopPropagation(); appToast('Tính năng đổi ngôn ngữ đang phát triển', true); this.closest('.kiot-language').classList.remove('open');"><span>🇬🇧</span> English</a>
                        </div>
                    </div>

                    <button type="button" class="kiot-top-icon" title="Cài đặt"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></button>
                   <div class="kiot-user-box">
                        <script>
                            document.addEventListener('click', function (e) {
                                document.querySelectorAll('.kiot-user-box.open').forEach(function (box) {
                                    if (!box.contains(e.target)) box.classList.remove('open');
                                });
                            });
                        </script>
                        <button type="button" class="kiot-user-avatar" onclick="event.stopPropagation(); this.closest('.kiot-user-box').classList.toggle('open')">
                           @if (!empty(auth()->user()->avatar))<img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">@else{{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}@endif
                        </button>

                        <div class="kiot-user-dropdown">
                            <div class="kiot-user-info">
                                <div class="kiot-user-circle">
                                 @if (!empty(auth()->user()->avatar))<img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">@else{{ strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}@endif
                                </div>

                                <div>
                                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                                    <span>{{ auth()->user()->email ?? 'admin@email.com' }}</span>
                                </div>
                            </div>

                            <a class="kiot-dropdown-item" href="{{ url('/profile') }}">
                                Hồ sơ cửa hàng
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="kiot-dropdown-logout">
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu xanh ngang --}}
            <div class="kiot-navbar-wrap">
                <div class="kiot-navbar">
                    <nav class="kiot-menu-scroll">
                        <a href="{{ route('admin.dashboard') }}"
                           class="kiot-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            Tổng quan
                        </a>

                        <a href="{{ route('admin.products.index') }}"
                           class="kiot-menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            Hàng hóa
                        </a>

                        {{-- Dropdown Mua hàng giống KiotViet --}}
                        <div class="kiot-menu-dropdown">
                            <a href="javascript:void(0)"
                               class="kiot-menu-link {{ request()->routeIs('admin.suppliers.*') || request()->routeIs('admin.purchase-orders.*') ? 'active' : '' }}">
                                Mua hàng
                            </a>

                            <div class="kiot-mega-menu">
                                <div class="kiot-mega-col">
                                    <div class="kiot-mega-title">
                                        Nhà cung cấp
                                    </div>

                                    <a href="{{ url('/admin/suppliers') }}" class="kiot-mega-item">
                                        Nhà cung cấp
                                    </a>

                                    @if (Route::has('admin.invoices.index'))
                                        <a href="{{ route('admin.invoices.index') }}" class="kiot-mega-item">
                                            Hóa đơn đầu vào
                                            <span class="kiot-new-badge">Mới</span>
                                        </a>
                                    @else
                                        <a href="#" class="kiot-mega-item">
                                            Hóa đơn đầu vào
                                            <span class="kiot-new-badge">Mới</span>
                                        </a>
                                    @endif
                                </div>

                                <div class="kiot-mega-divider"></div>

                                <div class="kiot-mega-col">
                                    <div class="kiot-mega-title">
                                        Mua hàng
                                    </div>

                                    @if (Route::has('admin.purchase-orders.index'))
                                        <a href="{{ route('admin.purchase-orders.index') }}" class="kiot-mega-item">
                                            Nhập hàng
                                        </a>
                                    @else
                                        <a href="#" class="kiot-mega-item">
                                            Nhập hàng
                                        </a>
                                    @endif

                                    <a href="#" class="kiot-mega-item">
                                        Trả hàng nhập
                                    </a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('admin.orders.index') }}"
                           class="kiot-menu-link {{ request()->routeIs('admin.orders.*') && !request()->routeIs('admin.orders.create') ? 'active' : '' }}">
                            Đơn hàng
                        </a>
<div class="kiot-menu-dropdown">
    <a href="{{ route('admin.customers.index') }}"
       class="kiot-menu-link {{ request()->routeIs('admin.customers.*') || request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
        Khách hàng
    </a>

   <div class="kiot-mega-menu kiot-mega-menu--narrow">
        <div class="kiot-mega-col">
            <div class="kiot-mega-title">Khách hàng</div>
            <a href="{{ route('admin.customers.index') }}" class="kiot-mega-item">
                Danh sách khách hàng
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="kiot-mega-item">
                Đánh giá
            </a>
        </div>
    </div>
</div>

                  <div class="kiot-menu-dropdown">
                            <a href="{{ route('admin.employees.index') }}"
                               class="kiot-menu-link {{ request()->routeIs('admin.employees.*') || request()->routeIs('admin.employee-setup.*') ? 'active' : '' }}">
                                Nhân viên
                            </a>

                            <div class="kiot-mega-menu kiot-mega-menu--narrow">
                                <div class="kiot-mega-col">
                               <div class="kiot-mega-title">Nhân viên</div>

<a href="{{ route('admin.employees.index') }}" class="kiot-mega-item">
    Danh sách nhân viên
</a>

<a href="{{ route('admin.employee-setup.schedule.page') }}" class="kiot-mega-item">
    Lịch làm việc
</a>

<a href="{{ route('admin.employee-setup.timesheet') }}" class="kiot-mega-item">
    Bảng chấm công
</a>
<a href="{{ route('admin.payroll-sheets.index') }}" class="kiot-mega-item">
    Bảng lương
</a>
<a href="{{ route('admin.commissions.index') }}" class="kiot-mega-item">
    Bảng hoa hồng
</a>
<a href="{{ route('admin.employee-setup.index') }}" class="kiot-mega-item">
    Thiết lập nhân viên
</a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('admin.cash-flow.index') }}" class="kiot-menu-link">
                            Sổ quỹ
                        </a>
<div class="kiot-menu-dropdown">
    <a href="{{ route('admin.reports.end-of-day') }}" class="kiot-menu-link">
        Báo cáo
    </a>

    <div class="kiot-mega-menu">
        <div class="kiot-mega-col">
            <div class="kiot-mega-title">Báo cáo</div>
            <a href="{{ route('admin.reports.end-of-day') }}" class="kiot-mega-item">
                Cuối ngày
            </a>
            <a href="{{ route('admin.reports.sales') }}" class="kiot-mega-item">
    Bán hàng
</a>
            <a href="{{ route('admin.reports.orders') }}" class="kiot-mega-item">Đặt hàng</a>
            <a href="{{ route('admin.reports.products') }}" class="kiot-mega-item">Hàng hóa</a>
            <a href="{{ route('admin.reports.customers') }}" class="kiot-mega-item">Khách hàng</a>
        </div>
        <div class="kiot-mega-col">
            <div class="kiot-mega-title">&nbsp;</div>
            <a href="{{ route('admin.reports.suppliers') }}" class="kiot-mega-item">Nhà cung cấp</a>
            <a href="{{ route('admin.reports.employees') }}" class="kiot-mega-item">Nhân viên</a>
            <a href="{{ route('admin.reports.sales-channels') }}" class="kiot-mega-item">Kênh bán hàng</a>
            <a href="#" class="kiot-mega-item">Tài chính</a>
        </div>
    </div>
</div>
                        <a href="#" class="kiot-menu-link">
                            Bán online
                        </a>

                        @if (Route::has('admin.invoices.index'))
                            <a href="{{ route('admin.invoices.index') }}"
                               class="kiot-menu-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                                Thuế & Kế toán
                            </a>
                        @else
                            <a href="#" class="kiot-menu-link">
                                Thuế & Kế toán
                            </a>
                        @endif
                    </nav>

                    <a href="{{ route('admin.sales.index') }}" class="kiot-sale-btn">
                        🛒 Bán hàng
                    </a>
                </div>
            </div>
        </header>

        {{-- Nội dung trang --}}
        <main class="kiot-admin-main">
            @yield('content')
        </main>
    </div>

    {{-- Delete Confirm Modal dùng chung --}}
    <div id="deleteModal"
         class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/55 px-4">

        <div class="rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden"
             style="width: 420px; max-width: calc(100vw - 32px);">

            <div class="px-6 py-5 border-b border-slate-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-xl shrink-0">
                        ⚠️
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Xác nhận xóa
                        </h3>

                        <p class="text-sm text-slate-500 mt-1 leading-5">
                            Dữ liệu sau khi xóa sẽ không thể khôi phục. Bạn có chắc muốn tiếp tục không?
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
                        Dữ liệu cần xóa
                    </p>

                    <p id="deleteItemName"
                       class="mt-2 text-sm font-bold text-slate-800 break-words">
                    </p>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="h-10 px-4 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 transition">
                    Hủy
                </button>

                <button type="button"
                        onclick="submitDeleteForm()"
                        class="h-10 px-4 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">
                    Xóa
                </button>
            </div>
        </div>
    </div>

    <style>

        /* ===== FIX FONT TIẾNG VIỆT ĐỒNG BỘ TOÀN ADMIN ===== */
        :root {
            --admin-font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        html,
        body,
        button,
        input,
        select,
        textarea,
        table,
        .kiot-admin-main,
        .kiot-admin-main * {
            font-family: var(--admin-font-family) !important;
        }

        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
        }

        .kiot-admin-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #fff;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
        }

        .kiot-topbar {
            width: 100%;
            max-width: 1540px;
            height: 64px;
            margin: 0 auto;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }

        .kiot-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            min-width: 220px;
        }

        .kiot-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #0369a1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .kiot-brand-text strong {
            display: block;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.05;
        }

        .kiot-brand-text span {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-top: 3px;
        }

        .kiot-top-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .kiot-top-icon {
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            cursor: pointer;
            transition: .15s;
        }

        .kiot-top-icon:hover {
            background: #f1f5f9;
        }

        .kiot-language {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #0f172a;
            font-size: 14px;
            white-space: nowrap;
        }

        .kiot-language strong {
            font-weight: 700;
        }

        .kiot-user-box {
            position: relative;
        }

       .kiot-user-avatar {
            padding: 0;
            overflow: hidden;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary-dark);
            border: none;
            font-weight: 900;
            cursor: pointer;
        }

        .kiot-user-dropdown {
            position: absolute;
            right: 0;
            top: 46px;
            width: 285px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.18);
            overflow: hidden;
            display: none;
        }

     .kiot-user-box.open .kiot-user-dropdown {
            display: block;
        }

        .kiot-user-info {
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kiot-user-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            flex-shrink: 0;
        }

        .kiot-user-info strong {
            display: block;
            font-size: 15px;
            color: #0f172a;
        }

        .kiot-user-info span {
            display: block;
            margin-top: 3px;
            font-size: 13px;
            color: #64748b;
        }

        .kiot-dropdown-item,
        .kiot-dropdown-logout {
            width: 100%;
            height: 46px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            border: none;
            background: #fff;
            text-align: left;
            color: #0f172a;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .kiot-dropdown-item:hover,
        .kiot-dropdown-logout:hover {
            background: #f8fafc;
        }

        .kiot-dropdown-logout {
            color: #dc2626;
            border-top: 1px solid #e2e8f0;
        }

        .kiot-navbar-wrap {
            width: 100%;
            background: var(--app-primary);
        }

        .kiot-navbar {
            width: 100%;
            max-width: 1540px;
            height: 52px;
            margin: 0 auto;
            padding: 0 16px;
            background: var(--app-primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        
        .kiot-menu-scroll {
            height: 100%;
            display: flex;
            align-items: center;
            gap: 4px;
            overflow-x: visible;
            overflow-y: visible;
            white-space: nowrap;
            flex: 1;
        }

        .kiot-menu-link {
            height: 40px;
            padding: 0 16px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
            transition: .15s;
        }

        .kiot-menu-link:hover {
            background: rgba(0, 0, 0, 0.13);
            color: #fff;
        }

        .kiot-menu-link.active {
            background: var(--app-primary-dark);
            color: #fff;
        }

        .kiot-menu-dropdown {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .kiot-menu-dropdown:hover .kiot-mega-menu,
        .kiot-mega-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* Cầu vô hình nối menu cha xuống menu con, tránh rớt hover */
        .kiot-mega-menu::before {
            content: "";
            position: absolute;
            left: 0;
            bottom: 100%;
            width: 100%;
            height: 16px;
        }

        .kiot-mega-menu {
            position: absolute;
            top: 52px;
            left: 0;
            width: 520px;
            min-height: 142px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.20);
            display: grid;
            grid-template-columns: 1fr 1px 1fr;
            padding: 16px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            pointer-events: none;
            transition: .16s ease;
            z-index: 999;
        }
        
        .kiot-mega-menu--narrow {
            width: 240px;
            min-height: auto;
            grid-template-columns: 1fr;
        }
        
        .kiot-mega-col {
            padding: 0 18px;
        }

        .kiot-mega-title {
            color: #64748b;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .kiot-mega-item {
            position: relative;
            min-height: 38px;
            padding: 9px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #1f2937;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 6px;
        }

        .kiot-mega-item:hover {
            color: var(--app-primary);
        }

        .kiot-mega-divider {
            width: 1px;
            background: #e5e7eb;
        }

        .kiot-new-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 18px;
            padding: 0 6px;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            font-size: 11px;
            font-weight: 800;
        }

        .kiot-sale-btn {
            height: 38px;
            padding: 0 24px;
            border-radius: 8px;
            background: #fff;
            color: var(--app-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 900;
            white-space: nowrap;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
        }

        .kiot-sale-btn:hover {
            background: var(--app-primary-soft);
        }

        .kiot-admin-main {
            width: 100%;
            max-width: 1540px;
            margin: 0 auto;
            padding: 18px 14px 36px;
            background: #eef2f7;
            min-height: calc(100vh - 116px);
        }


        /* ===== Layout rộng hơn giống KiotViet ===== */
        .kiot-topbar,
        .kiot-navbar,
        .kiot-admin-main {
            max-width: 1540px !important;
        }

        .kiot-admin-main {
            width: 100% !important;
            margin: 0 auto !important;
        }



        /* =========================================================
           GLOBAL UI STANDARD - Chuẩn hóa font / button / input / table
           Dùng chung cho toàn bộ admin để tránh chỗ to chỗ nhỏ.
        ========================================================= */
        html,
        body,
        .kiot-admin-main,
        .kiot-admin-main * {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            font-size: 13px;
            color: #0f172a;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        button {
            border: none;
            outline: none;
            cursor: pointer;
            background: transparent;
        }

        input,
        select,
        textarea {
            outline: none;
        }

        /* Layout chung */
        .kiot-admin-main {
            max-width: 1540px !important;
            padding: 14px 14px 28px !important;
        }

        .kiot-page-header,
        .customer-page-title,
        .kiot-product-page .kiot-page-header {
            margin-bottom: 10px !important;
        }

        .kiot-page-header h1,
        .customer-page-title h1,
        .customer-page h1,
        .kiot-product-page h1,
        .kiot-order-page h1,
        .kiot-supplier-page h1 {
            margin: 0 !important;
            font-size: 20px !important;
            line-height: 1.25 !important;
            font-weight: 800 !important;
            color: #0f172a !important;
        }

        .kiot-page-header p,
        .customer-page-title p,
        .kiot-product-page .kiot-page-header p,
        .kiot-order-page .kiot-page-header p,
        .kiot-supplier-page .kiot-page-header p {
            margin-top: 3px !important;
            font-size: 13px !important;
            line-height: 1.35 !important;
            font-weight: 400 !important;
            color: #64748b !important;
        }

        /* Button chuẩn toàn hệ thống */
        .kiot-btn-primary-outline,
        .kiot-btn-normal,
        .kiot-icon-btn,
        .btn-create,
        .btn-normal,
        .icon-btn,
        .detail-edit-btn,
        .detail-view-btn,
        .detail-print-btn,
        .detail-more-btn,
        .detail-lock-btn,
        .modal-btn-cancel,
        .modal-btn-secondary,
        .modal-btn-primary,
        .btn-back,
        .btn-cancel,
        .btn-save {
            min-height: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            white-space: nowrap !important;
        }

        .kiot-btn-primary-outline,
        .btn-create {
            padding: 0 13px !important;
            border: 1px solid var(--app-primary) !important;
            background: #fff !important;
            color: var(--app-primary) !important;
        }

        .kiot-btn-normal,
        .btn-normal,
        .detail-view-btn,
        .detail-print-btn,
        .modal-btn-cancel,
        .modal-btn-secondary,
        .btn-back,
        .btn-cancel {
            padding: 0 12px !important;
            border: 1px solid #cbd5e1 !important;
            background: #fff !important;
            color: #334155 !important;
        }

        .kiot-icon-btn,
        .icon-btn,
        .detail-more-btn {
            width: 32px !important;
            padding: 0 !important;
            border: 1px solid #cbd5e1 !important;
            background: #fff !important;
            color: #334155 !important;
        }

        .detail-edit-btn,
        .modal-btn-primary,
        .btn-save {
            padding: 0 14px !important;
            border: 1px solid var(--app-primary) !important;
            background: var(--app-primary) !important;
            color: #fff !important;
        }

        .kiot-btn-primary-outline:hover,
        .kiot-btn-normal:hover,
        .kiot-icon-btn:hover,
        .btn-create:hover,
        .btn-normal:hover,
        .icon-btn:hover,
        .detail-view-btn:hover,
        .detail-print-btn:hover,
        .modal-btn-cancel:hover,
        .modal-btn-secondary:hover,
        .btn-back:hover,
        .btn-cancel:hover {
            background: #f8fafc !important;
        }

        .detail-edit-btn:hover,
        .modal-btn-primary:hover,
        .btn-save:hover {
            background: var(--app-primary-dark) !important;
            border-color: var(--app-primary-dark) !important;
        }

        /* Input / select / textarea chuẩn */
        .kiot-input,
        .filter-input,
        .search-box input,
        .kiot-search-box input,
        .product-field input,
        .product-field select,
        .form-group input,
        .form-group select,
        .range-input,
        .kiot-money-line {
            min-height: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
        }

        .kiot-input,
        .filter-input,
        .search-box input,
        .kiot-search-box input,
        .product-field input,
        .product-field select,
        .form-group input,
        .form-group select,
        .form-group textarea,
        .product-field textarea {
            border: 1px solid #cbd5e1 !important;
            background: #fff !important;
            color: #0f172a !important;
        }

        .kiot-input:focus,
        .filter-input:focus,
        .search-box input:focus,
        .kiot-search-box input:focus,
        .product-field input:focus,
        .product-field select:focus,
        .product-field textarea:focus,
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--app-primary) !important;
            box-shadow: 0 0 0 1px var(--app-primary) !important;
        }

        textarea,
        .form-group textarea,
        .product-field textarea {
            min-height: 88px !important;
            height: auto !important;
            border-radius: 6px !important;
            font-size: 13px !important;
            line-height: 1.45 !important;
        }

        /* Filter chuẩn */
        .filter-group {
            margin-bottom: 14px !important;
        }

        .filter-group h3,
        .filter-title-row h3 {
            margin: 0 0 7px !important;
            color: #0f172a !important;
            font-size: 13px !important;
            line-height: 1.25 !important;
            font-weight: 800 !important;
        }

        .filter-title-row a,
        .label-row a {
            color: var(--app-primary) !important;
            font-size: 12px !important;
            font-weight: 700 !important;
        }

        .kiot-radio-line,
        .filter-radio-line {
            min-height: 32px !important;
            margin-bottom: 7px !important;
            padding: 6px 8px !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 6px !important;
            background: #fff !important;
            color: #334155 !important;
            font-size: 13px !important;
        }

        .kiot-pill-group button,
        .pill-group button {
            min-height: 28px !important;
            height: 28px !important;
            padding: 0 10px !important;
            border-radius: 999px !important;
            font-size: 12px !important;
            font-weight: 700 !important;
        }

        /* Table chuẩn toàn hệ thống */
        .kiot-table,
        .customer-table,
        .order-table,
        .orders-table,
        .items-box table {
            font-size: 13px !important;
            color: #0f172a !important;
        }

        .kiot-table th,
        .customer-table th,
        .order-table th,
        .orders-table th,
        .items-box th {
            height: 36px !important;
            padding: 7px 8px !important;
            background: var(--app-primary-soft) !important;
            color: #0f172a !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            white-space: nowrap !important;
        }

        .kiot-table td,
        .customer-table td,
        .order-table td,
        .orders-table td,
        .items-box td {
            height: 42px !important;
            padding: 7px 8px !important;
            border-bottom: 1px solid #edf2f7 !important;
            color: #0f172a !important;
            font-size: 13px !important;
            vertical-align: middle !important;
        }

        .kiot-summary-row td,
        .summary-row td {
            height: 36px !important;
            font-weight: 800 !important;
        }

        /* Nền trắng bảng kéo xuống, dùng chung cho các trang list */
        .kiot-main-section,
        .customer-main,
        .order-main,
        .orders-main {
            min-height: calc(100vh - 190px) !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .kiot-table-card,
        .customer-table-card,
        .order-table-card,
        .orders-table-card {
            flex: 1 !important;
            min-height: calc(100vh - 265px) !important;
            background: #fff !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
        }

        .kiot-table-wrap,
        .customer-table-wrap,
        .order-table-wrap,
        .orders-table-wrap {
            flex: 1 !important;
            min-height: 100% !important;
            background: #fff !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
        }

        /* Scrollbar nhỏ kiểu Kiot */
        .kiot-filter-panel,
        .customer-filter,
        .kiot-table-wrap,
        .customer-table-wrap,
        .order-table-wrap,
        .orders-table-wrap {
            scrollbar-width: none;
        }

        .kiot-filter-panel:hover,
        .customer-filter:hover,
        .kiot-table-wrap:hover,
        .customer-table-wrap:hover,
        .order-table-wrap:hover,
        .orders-table-wrap:hover {
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 transparent;
        }

        .kiot-filter-panel::-webkit-scrollbar,
        .customer-filter::-webkit-scrollbar,
        .kiot-table-wrap::-webkit-scrollbar,
        .customer-table-wrap::-webkit-scrollbar,
        .order-table-wrap::-webkit-scrollbar,
        .orders-table-wrap::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .kiot-filter-panel:hover::-webkit-scrollbar,
        .customer-filter:hover::-webkit-scrollbar {
            width: 5px;
        }

        .kiot-table-wrap:hover::-webkit-scrollbar,
        .customer-table-wrap:hover::-webkit-scrollbar,
        .order-table-wrap:hover::-webkit-scrollbar,
        .orders-table-wrap:hover::-webkit-scrollbar {
            height: 5px;
        }

        .kiot-filter-panel::-webkit-scrollbar-thumb,
        .customer-filter::-webkit-scrollbar-thumb,
        .kiot-table-wrap::-webkit-scrollbar-thumb,
        .customer-table-wrap::-webkit-scrollbar-thumb,
        .order-table-wrap::-webkit-scrollbar-thumb,
        .orders-table-wrap::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        /* Detail panel chuẩn */
        .kiot-detail-tabs button,
        .detail-tabs button {
            height: 40px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
        }

        .kiot-detail-head h2,
        .detail-head h2,
        .detail-name-line h2 {
            font-size: 18px !important;
            font-weight: 800 !important;
        }

        .detail-item label,
        .detail-field label,
        .detail-address-box label,
        .detail-note-box label,
        .detail-supplier-box label {
            font-size: 12px !important;
            color: #64748b !important;
            font-weight: 700 !important;
        }

        .detail-item strong,
        .detail-field p,
        .detail-address-box p,
        .detail-note-box p,
        .detail-supplier-box p {
            font-size: 13px !important;
            color: #0f172a !important;
        }


        /* =========================================================
           KIOT PRO FINAL OVERRIDE - Đồng bộ layout toàn admin
           Mục tiêu: nhìn giống KiotViet hơn, không trang to trang nhỏ.
        ========================================================= */

        :root {
            --kiot-blue: var(--app-primary);
            --kiot-blue-dark: var(--app-primary-dark);
            --kiot-bg: #eef2f7;
            --kiot-border: #d6e1ef;
            --kiot-border-soft: #e5edf6;
            --kiot-text: #0f172a;
            --kiot-muted: #64748b;
            --kiot-white: #ffffff;
            --kiot-radius: 6px;
            --kiot-page-max: 1320px;
            --kiot-filter-width: 220px;
            --kiot-control-height: 32px;
            --kiot-font-size: 13px;
        }

        html {
            background: var(--kiot-bg);
            overflow-y: scroll;
        }

        body {
            background: var(--kiot-bg) !important;
            color: var(--kiot-text) !important;
            font-size: var(--kiot-font-size) !important;
            line-height: 1.35 !important;
            -webkit-font-smoothing: antialiased;
            text-rendering: geometricPrecision;
        }

        .kiot-topbar,
        .kiot-navbar {
            max-width: none !important;
            padding-left: max(16px, calc((100vw - var(--kiot-page-max)) / 2)) !important;
            padding-right: max(16px, calc((100vw - var(--kiot-page-max)) / 2)) !important;
        }

        .kiot-topbar {
            height: 60px !important;
        }

        .kiot-navbar {
            height: 46px !important;
        }

        .kiot-navbar-wrap {
            box-shadow: inset 0 -1px 0 rgba(255, 255, 255, .12);
        }

        .kiot-menu-scroll {
            gap: 2px !important;
        }

        .kiot-menu-link {
            height: 38px !important;
            padding: 0 15px !important;
            border-radius: 7px !important;
            font-size: 13px !important;
            font-weight: 800 !important;
        }

        .kiot-sale-btn {
            height: 34px !important;
            min-width: 128px !important;
            padding: 0 18px !important;
            border-radius: 7px !important;
            font-size: 13px !important;
        }

        .kiot-admin-main {
            max-width: none !important;
            width: 100% !important;
            min-height: calc(100vh - 106px) !important;
            padding: 14px max(16px, calc((100vw - var(--kiot-page-max)) / 2)) 28px !important;
            background: var(--kiot-bg) !important;
        }

        /* Một khung chuẩn cho mọi trang list */
        .employee-page,
        .customer-page,
        .kiot-product-page,
        .kiot-order-page,
        .kiot-supplier-page,
        .supplier-page,
        .order-page,
        .orders-page,
        .product-page,
        .purchase-order-page {
            width: 100% !important;
            max-width: var(--kiot-page-max) !important;
            margin: 0 auto !important;
            color: var(--kiot-text) !important;
            font-size: var(--kiot-font-size) !important;
        }

        /* Header title chuẩn */
        .employee-toolbar,
        .customer-page-title,
        .kiot-page-header,
        .page-header,
        .product-header,
        .order-header,
        .supplier-header {
            min-height: 46px !important;
            margin-bottom: 10px !important;
            display: flex !important;
            align-items: flex-end !important;
            justify-content: space-between !important;
            gap: 12px !important;
        }

        .employee-title,
        .customer-page-title h1,
        .kiot-page-header h1,
        .page-header h1,
        .product-header h1,
        .order-header h1,
        .supplier-header h1 {
            font-size: 20px !important;
            line-height: 1.2 !important;
            font-weight: 800 !important;
            letter-spacing: -0.01em !important;
            color: var(--kiot-text) !important;
            margin: 0 !important;
        }

        .employee-subtitle,
        .customer-page-title p,
        .kiot-page-header p,
        .page-header p,
        .product-header p,
        .order-header p,
        .supplier-header p {
            margin: 3px 0 0 !important;
            font-size: 13px !important;
            line-height: 1.3 !important;
            color: var(--kiot-muted) !important;
            font-weight: 400 !important;
        }

        /* Layout list 2 cột giống Kiot */
        .employee-layout,
        .customer-layout,
        .kiot-product-layout,
        .kiot-order-layout,
        .supplier-layout,
        .order-layout,
        .product-layout {
            display: grid !important;
            grid-template-columns: var(--kiot-filter-width) minmax(0, 1fr) !important;
            gap: 12px !important;
            align-items: start !important;
            width: 100% !important;
        }

        .employee-filter,
        .customer-filter,
        .kiot-filter-panel,
        .supplier-filter,
        .order-filter,
        .product-filter {
            width: var(--kiot-filter-width) !important;
            min-width: var(--kiot-filter-width) !important;
            background: #fff !important;
            border: 1px solid var(--kiot-border) !important;
            border-radius: 7px !important;
            padding: 11px !important;
            min-height: calc(100vh - 190px) !important;
            max-height: calc(100vh - 132px) !important;
            overflow-y: auto !important;
        }

        .employee-main,
        .customer-main,
        .kiot-main-section,
        .supplier-main,
        .order-main,
        .product-main {
            min-width: 0 !important;
            width: 100% !important;
            min-height: calc(100vh - 190px) !important;
        }

        /* Toolbar / search / actions */
        .employee-actions,
        .customer-actions,
        .kiot-actions,
        .page-actions,
        .product-actions,
        .order-actions,
        .supplier-actions {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 7px !important;
            flex-wrap: wrap !important;
        }

        .employee-search-row,
        .customer-search-row,
        .kiot-search-row,
        .search-row,
        .product-search-row,
        .order-search-row,
        .supplier-search-row {
            min-height: 34px !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            margin-bottom: 8px !important;
        }

        .employee-search,
        .customer-search,
        .kiot-search-box,
        .search-box,
        .product-search,
        .order-search,
        .supplier-search {
            height: var(--kiot-control-height) !important;
            min-height: var(--kiot-control-height) !important;
            border: 1px solid var(--kiot-border) !important;
            border-radius: 6px !important;
            background: #fff !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 0 10px !important;
            color: #64748b !important;
        }

        .employee-search input,
        .customer-search input,
        .kiot-search-box input,
        .search-box input,
        .product-search input,
        .order-search input,
        .supplier-search input {
            height: 100% !important;
            border: 0 !important;
            outline: 0 !important;
            background: transparent !important;
            font-size: 13px !important;
            color: var(--kiot-text) !important;
        }

        /* Button chuẩn Kiot */
        .kiot-btn,
        .kiot-btn-primary-outline,
        .kiot-btn-normal,
        .btn-create,
        .btn-normal,
        .btn-back,
        .btn-cancel,
        .btn-save,
        .modal-btn-cancel,
        .modal-btn-primary,
        .modal-btn-secondary,
        .detail-edit-btn,
        .detail-view-btn,
        .detail-print-btn,
        .detail-lock-btn {
            height: var(--kiot-control-height) !important;
            min-height: var(--kiot-control-height) !important;
            border-radius: 6px !important;
            padding: 0 12px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            white-space: nowrap !important;
            box-shadow: none !important;
        }

        .kiot-icon-btn,
        .icon-btn,
        .detail-more-btn {
            width: var(--kiot-control-height) !important;
            height: var(--kiot-control-height) !important;
            min-width: var(--kiot-control-height) !important;
            min-height: var(--kiot-control-height) !important;
            border-radius: 6px !important;
            padding: 0 !important;
            font-size: 14px !important;
            border: 1px solid var(--kiot-border) !important;
            background: #fff !important;
            color: #334155 !important;
        }

        .kiot-btn-primary,
        .btn-create,
        .btn-save,
        .modal-btn-primary,
        .detail-edit-btn {
            background: var(--kiot-blue) !important;
            border-color: var(--kiot-blue) !important;
            color: #fff !important;
        }

        .kiot-btn-primary-outline {
            background: #fff !important;
            border-color: var(--kiot-blue) !important;
            color: var(--kiot-blue) !important;
        }

        .kiot-btn-normal,
        .btn-normal,
        .btn-back,
        .btn-cancel,
        .modal-btn-cancel,
        .modal-btn-secondary,
        .detail-view-btn,
        .detail-print-btn {
            background: #fff !important;
            border: 1px solid var(--kiot-border) !important;
            color: #334155 !important;
        }

        .kiot-btn:hover,
        .kiot-icon-btn:hover,
        .btn-normal:hover,
        .btn-back:hover,
        .btn-cancel:hover,
        .modal-btn-cancel:hover,
        .modal-btn-secondary:hover,
        .detail-view-btn:hover,
        .detail-print-btn:hover {
            filter: none !important;
            background: #f8fafc !important;
        }

        .kiot-btn-primary:hover,
        .btn-create:hover,
        .btn-save:hover,
        .modal-btn-primary:hover,
        .detail-edit-btn:hover {
            background: var(--kiot-blue-dark) !important;
            border-color: var(--kiot-blue-dark) !important;
            color: #fff !important;
        }

        /* Form controls */
        .kiot-input,
        .filter-input,
        .filter-select,
        .supplier-input,
        .customer-input,
        .employee-input,
        .product-input,
        .product-select,
        .range-input,
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        select {
            height: var(--kiot-control-height);
            min-height: var(--kiot-control-height);
            border: 1px solid var(--kiot-border);
            border-radius: 6px;
            font-size: 13px;
            color: var(--kiot-text);
        }

        textarea.kiot-input,
        textarea.supplier-input,
        textarea.customer-input,
        textarea.employee-input,
        textarea.product-input {
            min-height: 74px !important;
            height: auto !important;
        }

        /* Table card kéo nền trắng kín như Kiot */
        .employee-table-wrap,
        .customer-table-card,
        .kiot-table-card,
        .supplier-table-card,
        .order-table-card,
        .orders-table-card,
        .product-table-card {
            background: #fff !important;
            border: 1px solid #cfe0f5 !important;
            border-radius: 7px !important;
            min-height: calc(100vh - 236px) !important;
            overflow: hidden !important;
        }

        .employee-table-scroll,
        .customer-table-wrap,
        .kiot-table-wrap,
        .supplier-table-wrap,
        .order-table-wrap,
        .orders-table-wrap,
        .product-table-wrap {
            min-height: calc(100vh - 238px) !important;
            background: #fff !important;
            overflow-x: auto !important;
        }

        .employee-table,
        .customer-table,
        .kiot-table,
        .supplier-table,
        .order-table,
        .orders-table,
        .product-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 13px !important;
            color: var(--kiot-text) !important;
        }

        .employee-table th,
        .customer-table th,
        .kiot-table th,
        .supplier-table th,
        .order-table th,
        .orders-table th,
        .product-table th {
            height: 36px !important;
            padding: 0 10px !important;
            background: var(--app-primary-soft) !important;
            border-bottom: 1px solid #bdd7f5 !important;
            color: var(--kiot-text) !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            white-space: nowrap !important;
        }

        .employee-table td,
        .customer-table td,
        .kiot-table td,
        .supplier-table td,
        .order-table td,
        .orders-table td,
        .product-table td {
            height: 42px !important;
            padding: 0 10px !important;
            border-bottom: 1px solid #e5eaf0 !important;
            color: var(--kiot-text) !important;
            font-size: 13px !important;
            vertical-align: middle !important;
        }

        .employee-row:hover,
        .customer-row:hover,
        .supplier-row:hover,
        .order-row:hover,
        .product-row:hover,
        .kiot-table tbody tr:hover {
            background: #f8fbff !important;
        }

        /* Modal chuẩn Kiot */
        .kiot-modal-backdrop {
            background: rgba(15, 23, 42, .58) !important;
            z-index: 9999 !important;
        }

        .employee-modal,
        .customer-modal,
        .supplier-modal,
        .product-modal,
        .order-modal {
            border-radius: 10px !important;
            box-shadow: 0 24px 72px rgba(15, 23, 42, .28) !important;
            overflow: hidden !important;
        }

        .modal-header {
            height: 58px !important;
            padding: 0 18px !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .modal-title {
            font-size: 18px !important;
            font-weight: 800 !important;
        }

        .modal-tabs {
            height: 38px !important;
            padding: 0 18px !important;
        }

        .modal-tab {
            font-size: 13px !important;
            padding-bottom: 9px !important;
        }

        .modal-body {
            background: #f1f5f9 !important;
        }

        .modal-card {
            border-radius: 8px !important;
            padding: 16px !important;
        }

        .modal-card-title {
            font-size: 16px !important;
            margin-bottom: 14px !important;
        }

        .modal-footer {
            height: 58px !important;
            padding: 0 18px !important;
        }

        /* Employee page riêng: trước đang nhỏ hơn trang khác */
        .employee-page {
            max-width: var(--kiot-page-max) !important;
        }

        .employee-table {
            min-width: 1060px !important;
        }

        .employee-filter {
            min-height: calc(100vh - 190px) !important;
        }

        .employee-table-wrap {
            min-height: calc(100vh - 238px) !important;
        }

        .employee-table-scroll {
            min-height: calc(100vh - 238px) !important;
        }

        /* Avatar đẹp hơn */
        .avatar-dot {
            width: 30px !important;
            height: 30px !important;
            margin-right: 8px !important;
            border-radius: 50% !important;
            overflow: hidden !important;
        }

        .detail-avatar {
            width: 72px !important;
            height: 72px !important;
            border-radius: 50% !important;
            overflow: hidden !important;
        }

        @media (max-width: 1100px) {
            .employee-layout,
            .customer-layout,
            .kiot-product-layout,
            .kiot-order-layout,
            .supplier-layout,
            .order-layout,
            .product-layout {
                grid-template-columns: 1fr !important;
            }

            .employee-filter,
            .customer-filter,
            .kiot-filter-panel,
            .supplier-filter,
            .order-filter,
            .product-filter {
                width: 100% !important;
                min-width: 0 !important;
                min-height: auto !important;
                max-height: none !important;
            }
        }

        @media (max-width: 1100px) {
            .kiot-top-actions {
                gap: 8px;
            }

            .kiot-language {
                display: none;
            }

            .kiot-sale-btn {
                display: none;
            }

            .kiot-menu-scroll {
                overflow-x: auto;
                overflow-y: visible;
            }

            .kiot-mega-menu {
                width: 440px;
            }
        }

        @media (max-width: 768px) {
            .kiot-topbar {
                padding: 0 14px;
            }

            .kiot-brand-text span {
                display: none;
            }

            .kiot-top-icon {
                display: none;
            }

            .kiot-navbar {
                padding: 0 10px;
            }

            .kiot-menu-link {
                padding: 0 14px;
                font-size: 14px;
            }

            .kiot-mega-menu {
                width: 360px;
                grid-template-columns: 1fr;
            }

            .kiot-mega-divider {
                display: none;
            }

            .kiot-admin-main {
                padding: 14px;
            }
        }
    </style>

    <script>
        let deleteFormId = null;

        function openDeleteModal(formId, itemName) {
            deleteFormId = formId;

            const itemNameElement = document.getElementById('deleteItemName');
            const modalElement = document.getElementById('deleteModal');

            if (itemNameElement) {
                itemNameElement.innerText = itemName || 'Không rõ dữ liệu';
            }

            if (modalElement) {
                modalElement.classList.remove('hidden');
                modalElement.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDeleteModal() {
            deleteFormId = null;

            const modalElement = document.getElementById('deleteModal');

            if (modalElement) {
                modalElement.classList.add('hidden');
                modalElement.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }

        function submitDeleteForm() {
            if (!deleteFormId) {
                return;
            }

            const formElement = document.getElementById(deleteFormId);

            if (formElement) {
                formElement.submit();
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });

        document.addEventListener('click', function (event) {
            const modalElement = document.getElementById('deleteModal');

            if (!modalElement || modalElement.classList.contains('hidden')) {
                return;
            }

            if (event.target === modalElement) {
                closeDeleteModal();
            }
        });
    </script>

    <script>
    window._quickCategoryStoreUrl = "{{ route('admin.categories.quick-store') }}";
</script>
<script src="{{ asset('js/product-patch.js') }}"></script>


<!-- Loading overlay: logo xoay khi đang tải -->
<div id="appLoadingOverlay">
    <img src="{{ asset('images/loading-logo.png') }}" alt="Đang tải...">
</div>
<style>
    #appLoadingOverlay {
        position: fixed; inset: 0;
        background: rgba(255, 255, 255, 0.65);
        display: none; align-items: center; justify-content: center;
        z-index: 99999;
    }
    #appLoadingOverlay.show { display: flex; }
    #appLoadingOverlay img {
        width: 36px; height: 36px; object-fit: contain;
        animation: appSpin 0.8s linear infinite;
    }
    @keyframes appSpin { to { transform: rotate(360deg); } }
</style>
<script>
    function showAppLoading() {
        document.getElementById('appLoadingOverlay')?.classList.add('show');
    }
    function hideAppLoading() {
        document.getElementById('appLoadingOverlay')?.classList.remove('show');
    }
</script>
<style>
  .section-title, .supplier-section-title { cursor: pointer; }

    .gender-row {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .gender-row label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        font-size: 14px;
        color: #334155;
    }
    .gender-row input[type="radio"] {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px;
        min-height: 16px;
        margin: 0 !important;
        padding: 0 !important;
        flex: 0 0 auto;
        accent-color: var(--app-primary);
     -webkit-appearance: auto;
        appearance: auto;
        border-radius: 50%;
        cursor: pointer;
    }

    .emp-status-check {
        height: 34px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
    }
    .emp-status-check input[type="checkbox"] {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px;
        min-height: 16px;
        margin: 0 !important;
        flex: 0 0 auto;
        accent-color: var(--app-primary);
        border-radius: 3px;
        cursor: pointer;
    }
</style>
    }
</style>
<script>
document.addEventListener('click', function (e) {
    const title = e.target.closest('.section-title, .supplier-section-title');
    if (!title) return;

    e.preventDefault();
    e.stopPropagation();

    const card = title.parentElement;
    if (!card) return;

    const collapsed = title.classList.toggle('is-collapsed');

    let sib = title.nextElementSibling;
    while (sib && !sib.matches('.section-title, .supplier-section-title')) {
        sib.style.display = collapsed ? 'none' : '';
        sib = sib.nextElementSibling;
    }

    title.querySelectorAll('button, span').forEach(function (el) {
        const t = el.textContent.trim();
        if (t === '⌃' || t === '⌄' || t === '^') {
            el.textContent = collapsed ? '⌄' : '⌃';
        }
    });
});
</script>
<style>
    :root {
        --app-primary: #0074f0;
        --app-primary-dark: #005ec7;
        --app-primary-light: color-mix(in srgb, var(--app-primary) 60%, #ffffff);
        --app-primary-border: color-mix(in srgb, var(--app-primary) 30%, #ffffff);
        --app-primary-soft: color-mix(in srgb, var(--app-primary) 10%, #ffffff);
    }

    /* Đổi màu các phần tử hard-code ở từng trang theo theme */
  * { accent-color: var(--app-primary); }
    input[type="checkbox"], input[type="radio"] { accent-color: var(--app-primary) !important; }
    
    .pill-group button.active, .filter-chip.active { background: var(--app-primary) !important; border-color: var(--app-primary) !important; color: #fff !important; }
    .modal-save-btn, .detail-edit-btn { background: var(--app-primary) !important; border-color: var(--app-primary) !important; color: #fff !important; }
    .detail-tabs button.active { color: var(--app-primary) !important; border-bottom-color: var(--app-primary) !important; }
    .filter-input:focus, .search-box input:focus, .form-field input:focus, .form-field select:focus, .kiot-input:focus { border-color: var(--app-primary) !important; box-shadow: 0 0 0 1px var(--app-primary) !important; }
    .filter-title-row a, .detail-invoice-link a { color: var(--app-primary) !important; }
    .customer-row.active { outline-color: var(--app-primary) !important; }
    .customer-detail-box { border-color: var(--app-primary) !important; }

    /* Nút + bảng chọn chủ đề */
    #themeBtn {
        width: 32px; height: 32px; border: none; border-radius: 8px;
        background: rgba(255,255,255,.18); color: #fff; font-size: 16px;
        cursor: pointer; margin-left: 8px; flex-shrink: 0;
    }
    #themeBtn:hover { background: rgba(255,255,255,.3); }
    #themePanel {
        position: fixed; z-index: 99999; display: none;
        grid-template-columns: repeat(3, 34px); gap: 10px;
        padding: 14px; border-radius: 10px; background: #fff;
        box-shadow: 0 12px 34px rgba(15,23,42,.25); border: 1px solid #e2e8f0;
    }
    #themePanel.open { display: grid; }
    #themePanel button {
        width: 34px; height: 34px; border-radius: 8px; border: 2px solid transparent;
        cursor: pointer; position: relative;
    }
    #themePanel button.current { border-color: #0f172a; }
    #themePanel button.current::after { content: '✓'; position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 900; }
</style>
<script>
(function () {
    const COLORS = [
    { p: '#0074f0', d: '#005ec7' },
        { p: '#1e293b', d: '#0f172a' },
        { p: '#16a34a', d: '#15803d' },
        { p: '#9333ea', d: '#7e22ce' },
        { p: '#dc2626', d: '#b91c1c' },
        { p: '#64748b', d: '#475569' },
        { p: '#0d9488', d: '#0f766e' },
        { p: '#ea580c', d: '#c2410c' },
        { p: '#db2777', d: '#be185d' }
    ];

    function applyTheme(p, d) {
        document.documentElement.style.setProperty('--app-primary', p);
        document.documentElement.style.setProperty('--app-primary-dark', d);
    }

    let current = null;
    try { current = JSON.parse(localStorage.getItem('appTheme')); } catch (e) {}
    if (current && current.p) applyTheme(current.p, current.d);

    document.addEventListener('DOMContentLoaded', function () {
        const header = document.querySelector('.kiot-admin-header');
        if (!header) return;

      let btn = null;
        header.querySelectorAll('button, a, span, div').forEach(function (el) {
            if (!btn && el.children.length === 0 && el.textContent.trim() === '🎨') {
                btn = el;
            }
        });
        if (!btn) {
            btn = document.createElement('button');
            btn.id = 'themeBtn';
            btn.type = 'button';
            btn.title = 'Chủ đề';
            btn.textContent = '🎨';
            header.appendChild(btn);
        }
        btn.style.cursor = 'pointer';

        const panel = document.createElement('div');
        panel.id = 'themePanel';
        COLORS.forEach(function (c) {
            const sw = document.createElement('button');
            sw.type = 'button';
            sw.style.background = c.p;
            if (current && current.p === c.p) sw.classList.add('current');
            sw.addEventListener('click', function () {
                applyTheme(c.p, c.d);
              localStorage.setItem('appTheme', JSON.stringify(c));
                location.reload();
            });
            panel.appendChild(sw);
        });
        document.body.appendChild(panel);

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const r = btn.getBoundingClientRect();
            panel.style.top = (r.bottom + 8) + 'px';
            panel.style.right = (window.innerWidth - r.right) + 'px';
            panel.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!panel.contains(e.target) && e.target !== btn) panel.classList.remove('open');
        });
    });
})();
</script>

<style>
    .kiot-top-icon { display: inline-flex; align-items: center; gap: 7px; width: auto; padding: 0 10px; }
    .kiot-top-icon svg { display: block; flex-shrink: 0; }
    .kiot-top-label { font-size: 14px; font-weight: 600; color: #475569; white-space: nowrap; }
    .kiot-help-menu, .kiot-lang-menu { position: absolute; top: calc(100% + 10px); right: 0; min-width: 240px; background: #fff; border: 1px solid #e8edf3; border-radius: 12px; box-shadow: 0 16px 40px rgba(15,23,42,.16); padding: 8px; display: none; z-index: 9000; }
    .kiot-help-box.open .kiot-help-menu, .kiot-language.open .kiot-lang-menu { display: block; }
    .kiot-help-item, .kiot-lang-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 9px; font-size: 14px; color: #334155; text-decoration: none; cursor: pointer; white-space: nowrap; }
    .kiot-help-item:hover, .kiot-lang-item:hover { background: #f4f7fb; }
    .kiot-help-hot { color: var(--app-primary, #ea580c); font-weight: 700; margin-top: 4px; border-top: 1px solid #eef2f7; }
    .kiot-lang-menu { min-width: 180px; }
    .kiot-lang-item.active { color: var(--app-primary, #ea580c); font-weight: 700; }
    .kiot-lang-check { margin-left: auto; }
    .fb-modal { position: fixed; inset: 0; z-index: 100001; display: none; align-items: flex-start; justify-content: center; padding: 80px 16px 16px; }
    .fb-modal.open { display: flex; }
    .fb-backdrop { position: absolute; inset: 0; background: rgba(15,23,42,.5); }
    .fb-dialog { position: relative; z-index: 1; width: min(540px, 100%); background: #fff; border-radius: 14px; box-shadow: 0 24px 60px rgba(15,23,42,.3); padding: 22px 24px 24px; }
    .fb-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
    .fb-head h3 { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; }
    .fb-close { border: none; background: transparent; font-size: 22px; line-height: 1; color: #94a3b8; cursor: pointer; }
    .fb-label { font-size: 14px; color: #475569; margin: 14px 0 10px; }
    .fb-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .fb-chip { padding: 7px 14px; border: 1px solid #d8e0ea; border-radius: 999px; background: #fff; font-size: 13px; color: #475569; cursor: pointer; }
    .fb-chip.on { background: var(--app-soft, #fff7ed); border-color: var(--app-primary, #ea580c); color: var(--app-primary, #ea580c); font-weight: 700; }
    .fb-text { width: 100%; min-height: 110px; border: 1px solid #d8e0ea; border-radius: 10px; padding: 10px 12px; font-size: 14px; resize: vertical; outline: none; box-sizing: border-box; }
    .fb-text:focus, .fb-phone:focus { border-color: var(--app-primary, #ea580c); }
    .fb-phone { width: 100%; height: 42px; border: 1px solid #d8e0ea; border-radius: 10px; padding: 0 12px; font-size: 14px; outline: none; box-sizing: border-box; }
    .fb-send { width: 100%; height: 46px; margin-top: 18px; border: none; border-radius: 10px; background: var(--app-primary, #ea580c); color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
    .fb-send:hover { background: var(--app-primary-dark, #c2410c); }
    .fb-foot { text-align: center; font-size: 13px; color: #94a3b8; margin-top: 14px; }
    .fb-foot b { color: #475569; }
    #appToastBox { position: fixed; top: 80px; right: 24px; z-index: 100002; display: flex; flex-direction: column; gap: 10px; }
    .app-toast { padding: 12px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; color: #fff; box-shadow: 0 6px 20px rgba(0,0,0,.18); opacity: 0; transform: translateY(-8px); transition: opacity .25s, transform .25s; }
    .app-toast.show { opacity: 1; transform: translateY(0); }
</style>
<div id="appFeedbackModal" class="fb-modal">
    <div class="fb-backdrop" onclick="appFeedbackClose()"></div>
    <div class="fb-dialog">
        <div class="fb-head"><h3>Góp ý về Apple Admin</h3><button type="button" class="fb-close" onclick="appFeedbackClose()">×</button></div>
        <div class="fb-label">Chọn tính năng bạn muốn góp ý</div>
        <div class="fb-chips" id="fbChips">
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Giao diện</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Bán online</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Quản lý hàng hóa</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Bán hàng</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Nhập hàng</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Kiểm kho</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Xem báo cáo</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Công nợ khách hàng</button>
            <button type="button" class="fb-chip" onclick="this.classList.toggle('on')">Khác</button>
        </div>
        <div class="fb-label">Chi tiết góp ý của bạn</div>
        <textarea class="fb-text" id="fbText" placeholder="Nhập nội dung góp ý..."></textarea>
        <div class="fb-label">Chúng tôi có thể liên hệ với bạn qua số điện thoại nào?</div>
        <input type="text" class="fb-phone" id="fbPhone" value="0899019125">
        <button type="button" class="fb-send" onclick="appFeedbackSend()">Gửi</button>
        <div class="fb-foot">Nếu bạn đang cần hỗ trợ gấp, hãy liên hệ <b>0899019125</b></div>
    </div>
</div>
<script>
    function appToast(msg, ok) {
        var box = document.getElementById('appToastBox');
        if (!box) { box = document.createElement('div'); box.id = 'appToastBox'; document.body.appendChild(box); }
        var t = document.createElement('div');
        t.className = 'app-toast';
        t.style.background = ok === false ? '#dc2626' : '#16a34a';
        t.textContent = msg;
        box.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('show'); });
        setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 300); }, 2800);
    }
    function appFeedbackOpen() { document.getElementById('appFeedbackModal').classList.add('open'); }
    function appFeedbackClose() { document.getElementById('appFeedbackModal').classList.remove('open'); }
    function appFeedbackSend() {
        var text = document.getElementById('fbText').value.trim();
        var chips = document.querySelectorAll('#fbChips .fb-chip.on').length;
        if (!text && !chips) { appToast('Vui lòng chọn tính năng hoặc nhập nội dung góp ý', false); return; }
        appFeedbackClose();
        document.getElementById('fbText').value = '';
        document.querySelectorAll('#fbChips .fb-chip.on').forEach(function (c) { c.classList.remove('on'); });
        appToast('✓ Đã gửi góp ý, cảm ơn bạn!', true);
    }
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.kiot-help-box.open').forEach(function (b) { if (!b.contains(e.target)) b.classList.remove('open'); });
        document.querySelectorAll('.kiot-language.open').forEach(function (b) { if (!b.contains(e.target)) b.classList.remove('open'); });
    });
</script>
{{-- Modal xác nhận dùng chung (kiểu Kiot) --}}
<div id="appConfirmModal" class="app-confirm-modal" aria-hidden="true">
    <div class="app-confirm-backdrop" onclick="appConfirmCancel()"></div>
    <div class="app-confirm-dialog">
        <div class="app-confirm-header">
            <h3 id="appConfirmTitle">Xác nhận</h3>
            <button type="button" class="app-confirm-close" onclick="appConfirmCancel()">×</button>
        </div>
        <div class="app-confirm-body">
            <p id="appConfirmMessage"></p>
        </div>
        <div class="app-confirm-footer">
            <button type="button" class="app-confirm-cancel" onclick="appConfirmCancel()">Bỏ qua</button>
            <button type="button" class="app-confirm-ok" onclick="appConfirmAccept()">Đồng ý</button>
        </div>
    </div>
</div>
<style>
    .app-confirm-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 20px; }
    .app-confirm-modal.open { display: flex; }
    .app-confirm-backdrop { position: absolute; inset: 0; background: rgba(15,23,42,.55); }
    .app-confirm-dialog { position: relative; z-index: 1; width: min(440px, calc(100vw - 32px)); background: #fff; border-radius: 12px; box-shadow: 0 24px 60px rgba(15,23,42,.3); overflow: hidden; }
    .app-confirm-header { display: flex; align-items: center; justify-content: space-between; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; }
    .app-confirm-header h3 { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; }
    .app-confirm-close { width: 30px; height: 30px; border: none; background: transparent; color: #64748b; font-size: 22px; line-height: 1; cursor: pointer; border-radius: 6px; }
    .app-confirm-close:hover { background: #f1f5f9; }
    .app-confirm-body { padding: 20px; color: #334155; font-size: 14px; line-height: 1.5; }
    .app-confirm-body p { margin: 0; }
    .app-confirm-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 13px 20px; border-top: 1px solid #e2e8f0; background: #f8fafc; }
    .app-confirm-footer button { height: 38px; padding: 0 18px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; }
    .app-confirm-cancel { border: 1px solid #cbd5e1; background: #fff; color: #334155; }
    .app-confirm-cancel:hover { background: #f1f5f9; }
    .app-confirm-ok { border: 1px solid var(--app-primary); background: var(--app-primary); color: #fff; }
    .app-confirm-ok:hover { background: var(--app-primary-dark); }
</style>
<script>
    let _appConfirmResolve = null;
    function appConfirm(message, opts) {
        opts = opts || {};
        return new Promise(function (resolve) {
            const modal = document.getElementById('appConfirmModal');
            if (!modal) { resolve(window.confirm(message)); return; }
            document.getElementById('appConfirmMessage').textContent = message || 'Bạn có chắc chắn?';
            document.getElementById('appConfirmTitle').textContent = opts.title || 'Xác nhận';
            modal.querySelector('.app-confirm-ok').textContent = opts.okText || 'Đồng ý';
            modal.querySelector('.app-confirm-cancel').textContent = opts.cancelText || 'Bỏ qua';
            _appConfirmResolve = resolve;
            modal.classList.add('open');
        });
    }
    function appConfirmAccept() {
        const r = _appConfirmResolve; _appConfirmResolve = null;
        document.getElementById('appConfirmModal')?.classList.remove('open');
        if (r) r(true);
    }
    function appConfirmCancel() {
        const r = _appConfirmResolve; _appConfirmResolve = null;
        document.getElementById('appConfirmModal')?.classList.remove('open');
        if (r) r(false);
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.getElementById('appConfirmModal')?.classList.contains('open')) appConfirmCancel();
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.supplier-modal').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            const title = e.target.closest('.supplier-section-title');
            if (!title) return;
            const collapsed = title.classList.toggle('is-collapsed');
            let sib = title.nextElementSibling;
            while (sib && !sib.matches('.section-title, .supplier-section-title')) {
                sib.style.display = collapsed ? 'none' : '';
                sib = sib.nextElementSibling;
            }
            title.querySelectorAll('button, span').forEach(function (el) {
                const t = el.textContent.trim();
                if (t === '⌃' || t === '⌄' || t === '^') {
                    el.textContent = collapsed ? '⌄' : '⌃';
                }
            });
        });
    });
});
</script>
    @include('partials.language-switcher')

<!-- APPLE_ACCOUNT_HEADER_LINK_START -->
<style>
    /*
     * Hàng thông tin tài khoản nằm đầu menu avatar.
     * JavaScript sẽ tự nhận diện hàng chứa tên và email người đăng nhập.
     */
    .apple-account-header-link {
        position: relative !important;
        cursor: pointer !important;
        padding-right: 42px !important;
        transition: background-color .15s ease !important;
        box-sizing: border-box !important;
    }

    .apple-account-header-link:hover {
        background: #f5f7fa !important;
    }

    .apple-account-header-link::after {
        content: "›";
        position: absolute;
        right: 17px;
        top: 50%;
        transform: translateY(-52%);
        color: #64748b;
        font-size: 25px;
        font-family: Arial, sans-serif;
        font-weight: 400;
        line-height: 1;
    }

    .apple-account-header-link:hover::after {
        color: #9333ea;
    }

    .apple-account-header-link:focus {
        outline: 2px solid rgba(147, 51, 234, .22);
        outline-offset: -2px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const accountUrl = @json(route('admin.account.index'));
    const accountEmail = @json(auth()->user()->email ?? '');
    const accountName = @json(
        auth()->user()->name
        ?? auth()->user()->username
        ?? ''
    );

    function cleanText(value) {
        return String(value || '').replace(/\s+/g, ' ').trim();
    }

    function isVisible(element) {
        if (!element) return false;

        const style = window.getComputedStyle(element);
        const rect = element.getBoundingClientRect();

        return style.display !== 'none'
            && style.visibility !== 'hidden'
            && rect.width > 0
            && rect.height > 0;
    }

    function findAccountHeader() {
        if (!accountEmail) return null;

        const emailElements = Array.from(
            document.querySelectorAll('body *')
        ).filter(function (element) {
            return element.children.length === 0
                && cleanText(element.textContent) === cleanText(accountEmail)
                && isVisible(element);
        });

        for (const emailElement of emailElements) {
            let element = emailElement;

            /*
             * Đi ngược lên các thẻ cha để tìm khối có:
             * - email;
             * - tên người dùng;
             * - chiều cao giống hàng đầu menu avatar.
             */
            for (let level = 0; level < 7 && element; level++) {
                const rect = element.getBoundingClientRect();
                const text = cleanText(element.textContent);

                const containsEmail = text.includes(cleanText(accountEmail));
                const containsName =
                    !accountName || text.includes(cleanText(accountName));

                const validSize =
                    rect.width >= 190 &&
                    rect.width <= 500 &&
                    rect.height >= 48 &&
                    rect.height <= 125;

                if (
                    containsEmail &&
                    containsName &&
                    validSize &&
                    isVisible(element)
                ) {
                    return element;
                }

                element = element.parentElement;
            }
        }

        return null;
    }

    function enhanceAccountHeader() {
        const header = findAccountHeader();

        if (!header || header.dataset.appleAccountHeaderReady === '1') {
            return;
        }

        header.dataset.appleAccountHeaderReady = '1';
        header.classList.add('apple-account-header-link');
        header.setAttribute('role', 'link');
        header.setAttribute('tabindex', '0');
        header.setAttribute(
            'aria-label',
            'Mở trang quản lý tài khoản'
        );

        header.addEventListener('click', function (event) {
            /*
             * Không chặn nếu người dùng bấm vào liên kết hoặc nút con
             * đã có chức năng riêng.
             */
            const interactive = event.target.closest(
                'a, button, input, select, textarea'
            );

            if (interactive && interactive !== header) {
                return;
            }

            window.location.href = accountUrl;
        });

        header.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                window.location.href = accountUrl;
            }
        });
    }

    enhanceAccountHeader();

    /*
     * Menu avatar thường chỉ xuất hiện sau khi bấm.
     * Theo dõi giao diện để sửa ngay khi menu được mở.
     */
    const observer = new MutationObserver(function () {
        enhanceAccountHeader();
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['class', 'style']
    });

    document.addEventListener('click', function () {
        window.setTimeout(enhanceAccountHeader, 20);
        window.setTimeout(enhanceAccountHeader, 150);
    });
});
</script>
<!-- APPLE_ACCOUNT_HEADER_LINK_END -->


<!-- CUTE_NOTICE_V3_BEGIN -->
<style>
#appleCuteNotice[hidden]{display:none!important}
#appleCuteNotice{
    position:fixed;inset:0;z-index:999999;
    display:grid;place-items:center;padding:20px
}
.apple-cute-backdrop{
    position:absolute;inset:0;
    background:rgba(25,27,38,.52);
    backdrop-filter:blur(4px);
    -webkit-backdrop-filter:blur(4px)
}
.apple-cute-card{
    position:relative;width:min(430px,calc(100vw - 32px));
    overflow:hidden;border-radius:22px;background:#fff;
    box-shadow:0 28px 90px rgba(20,18,35,.34);
    border:1px solid rgba(155,81,224,.14);
    transform:translateY(16px) scale(.96);opacity:0;
    transition:.24s ease
}
#appleCuteNotice.is-open .apple-cute-card{
    transform:translateY(0) scale(1);opacity:1
}
.apple-cute-head{
    min-height:155px;display:grid;place-items:center;
    background:linear-gradient(135deg,#f6e9ff,#efe0ff 55%,#fff7fc);
    position:relative;overflow:hidden
}
.apple-cute-head:before,.apple-cute-head:after{
    content:"";position:absolute;border-radius:999px
}
.apple-cute-head:before{
    width:130px;height:130px;left:-55px;top:-58px;
    background:rgba(255,190,75,.20)
}
.apple-cute-head:after{
    width:120px;height:120px;right:-42px;bottom:-58px;
    background:rgba(85,190,255,.18)
}
.apple-cute-icon{
    width:78px;height:78px;border-radius:24px;
    display:grid;place-items:center;color:#fff;
    font-size:40px;font-weight:900;
    background:linear-gradient(145deg,#b267eb,#8740c9);
    box-shadow:0 15px 30px rgba(135,64,201,.30);
    transform:rotate(-4deg)
}
.apple-cute-spark{
    position:absolute;color:#f5b82e;font-size:25px;
    animation:appleCuteSpark 1.6s ease-in-out infinite
}
.apple-cute-spark.s1{transform:translate(-62px,-43px)}
.apple-cute-spark.s2{transform:translate(62px,-34px);animation-delay:.35s}
.apple-cute-spark.s3{transform:translate(59px,43px);color:#59b9f6;animation-delay:.7s}
@keyframes appleCuteSpark{
    0%,100%{opacity:.55;scale:.82}
    50%{opacity:1;scale:1.18}
}
.apple-cute-close{
    position:absolute;right:13px;top:12px;z-index:3;
    width:36px;height:36px;border:0;border-radius:50%;
    background:rgba(255,255,255,.82);font-size:23px;
    color:#565d6d;cursor:pointer
}
.apple-cute-body{padding:27px 30px 29px;text-align:center}
.apple-cute-title{
    margin:0;color:#202739;font-size:22px;font-weight:800
}
.apple-cute-message{
    margin:10px auto 0;max-width:345px;
    color:#6d7588;font-size:15px;line-height:1.55
}
.apple-cute-button{
    width:100%;min-height:47px;margin-top:22px;
    border:0;border-radius:13px;color:#fff;
    font-size:15px;font-weight:800;cursor:pointer;
    background:linear-gradient(135deg,#a457df,#8135c3);
    box-shadow:0 11px 24px rgba(129,53,195,.25)
}
.apple-cute-button:hover{transform:translateY(-1px)}
body.apple-cute-open{overflow:hidden}
</style>

<div id="appleCuteNotice" hidden aria-hidden="true">
    <div class="apple-cute-backdrop" data-apple-cute-close></div>

    <section class="apple-cute-card"
             role="dialog"
             aria-modal="true"
             aria-labelledby="appleCuteTitle"
             aria-describedby="appleCuteMessage">
        <button type="button"
                class="apple-cute-close"
                aria-label="Đóng"
                data-apple-cute-close>×</button>

        <div class="apple-cute-head">
            <span class="apple-cute-spark s1">✦</span>
            <span class="apple-cute-spark s2">✦</span>
            <span class="apple-cute-spark s3">✦</span>
            <div class="apple-cute-icon">✓</div>
        </div>

        <div class="apple-cute-body">
            <h3 class="apple-cute-title" id="appleCuteTitle">
                Gửi góp ý thành công
            </h3>

            <p class="apple-cute-message" id="appleCuteMessage">
                Cảm ơn anh đã góp ý. Ý kiến của anh đã được ghi nhận.
            </p>

            <button type="button"
                    class="apple-cute-button"
                    data-apple-cute-close>
                Tuyệt vời ✨
            </button>
        </div>
    </section>
</div>

<script>
(function () {
    const root = document.getElementById('appleCuteNotice');
    if (!root) return;

    const titleNode = document.getElementById('appleCuteTitle');
    const messageNode = document.getElementById('appleCuteMessage');

    let lastMessage = '';
    let lastShownAt = 0;

    function normalize(value) {
        return String(value || '')
            .replace(/\s+/g, ' ')
            .replace(/^[✓✔☑✅•\-\s]+/, '')
            .trim();
    }

    function openCuteNotice(message, title) {
        const cleanMessage = normalize(message);
        const now = Date.now();

        if (!cleanMessage) return;
        if (cleanMessage === lastMessage && now - lastShownAt < 1200) return;

        lastMessage = cleanMessage;
        lastShownAt = now;

        titleNode.textContent = title || 'Gửi góp ý thành công';
        messageNode.textContent = cleanMessage;

        root.hidden = false;
        root.setAttribute('aria-hidden', 'false');
        document.body.classList.add('apple-cute-open');

        requestAnimationFrame(function () {
            root.classList.add('is-open');
        });
    }

    function closeCuteNotice() {
        root.classList.remove('is-open');
        root.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('apple-cute-open');

        setTimeout(function () {
            root.hidden = true;
        }, 230);
    }

    window.showCuteNotice = function (message, options) {
        options = options || {};
        openCuteNotice(message, options.title || '');
    };

    root.querySelectorAll('[data-apple-cute-close]').forEach(function (node) {
        node.addEventListener('click', closeCuteNotice);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !root.hidden) {
            closeCuteNotice();
        }
    });

    function isVisible(element) {
        if (!(element instanceof HTMLElement)) return false;

        const style = window.getComputedStyle(element);

        return style.display !== 'none'
            && style.visibility !== 'hidden'
            && style.opacity !== '0'
            && element.getClientRects().length > 0;
    }

    function isFeedbackSuccess(text) {
        const value = normalize(text).toLowerCase();

        return value.includes('đã gửi góp ý')
            || value.includes('gửi góp ý thành công')
            || value.includes('cảm ơn bạn');
    }

    function convertElement(element) {
        if (!(element instanceof HTMLElement)) return;
        if (element.closest('#appleCuteNotice')) return;
        if (!isVisible(element)) return;

        const text = normalize(element.textContent);

        if (!text || text.length > 180 || !isFeedbackSuccess(text)) return;

        element.style.setProperty('display', 'none', 'important');
        element.style.setProperty('visibility', 'hidden', 'important');
        element.setAttribute('aria-hidden', 'true');

        openCuteNotice(text, 'Gửi góp ý thành công');
    }

    function scan(rootNode) {
        if (!(rootNode instanceof HTMLElement)) return;

        convertElement(rootNode);

        rootNode.querySelectorAll(
            '.toast,.toast-message,.notification,.alert,.snackbar,' +
            '[role="alert"],[role="status"],[class*="toast"],' +
            '[class*="notification"],[class*="message"]'
        ).forEach(convertElement);
    }

    function scanPage() {
        document.querySelectorAll(
            '.toast,.toast-message,.notification,.alert,.snackbar,' +
            '[role="alert"],[role="status"],[class*="toast"],' +
            '[class*="notification"],[class*="message"],' +
            'body > div,body > aside,body > section'
        ).forEach(convertElement);
    }

    const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            mutation.addedNodes.forEach(function (node) {
                if (node instanceof HTMLElement) scan(node);
                if (node instanceof Text && node.parentElement) {
                    convertElement(node.parentElement);
                }
            });

            if (mutation.target instanceof HTMLElement) {
                convertElement(mutation.target);
            }
        });
    });

    function start() {
        observer.observe(document.body, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true,
            attributeFilter: ['class','style','hidden','aria-hidden']
        });

        scanPage();
        window.setInterval(scanPage, 650);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
</script>
<!-- CUTE_NOTICE_V3_END -->
</body>
</html>