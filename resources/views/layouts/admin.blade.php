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
    @stack('styles')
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
                        <script src="{{ asset('assets/admin/layouts/admin-layout-script-1.js') }}?v=1"></script>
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

    <link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-1.css') }}?v=1">

    <script src="{{ asset('assets/admin/layouts/admin-layout-script-2.js') }}?v=2"></script>

    <script>
    window._quickCategoryStoreUrl = "{{ route('admin.categories.quick-store') }}";
</script>
<script src="{{ asset('js/product-patch.js') }}"></script>


<!-- Loading overlay: logo xoay khi đang tải -->
<div id="appLoadingOverlay">
    <img src="{{ asset('images/loading-logo.png') }}" alt="Đang tải...">
</div>
<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-2.css') }}?v=2">
<script src="{{ asset('assets/admin/layouts/admin-layout-script-3.js') }}?v=3"></script>
<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-3.css') }}?v=3">
    }
</style>
<script src="{{ asset('assets/admin/layouts/admin-layout-script-4.js') }}?v=4"></script>
<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-4.css') }}?v=4">
<script src="{{ asset('assets/admin/layouts/admin-layout-script-5.js') }}?v=5"></script>

<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-5.css') }}?v=5">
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
<script src="{{ asset('assets/admin/layouts/admin-layout-script-6.js') }}?v=6"></script>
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
<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-6.css') }}?v=6">
<script src="{{ asset('assets/admin/layouts/admin-layout-script-7.js') }}?v=7"></script>
<script src="{{ asset('assets/admin/layouts/admin-layout-script-8.js') }}?v=8"></script>
    @include('partials.language-switcher')

<!-- APPLE_ACCOUNT_HEADER_LINK_START -->
<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-7.css') }}?v=7">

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
<link rel="stylesheet" href="{{ asset('assets/admin/layouts/admin-layout-style-8.css') }}?v=8">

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

<script src="{{ asset('assets/admin/layouts/admin-layout-script-9.js') }}?v=9"></script>
<!-- CUTE_NOTICE_V3_END -->
    @stack('scripts')
</body>
</html>