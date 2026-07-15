@extends('layouts.admin')

@section('title', 'Đơn hàng | Apple Admin')

@section('page-title', 'Đơn hàng')

@section('content')
    <div class="kiot-order-page">

        {{-- Header --}}
        <div class="kiot-page-header">
            <div>
                <h1>Đơn hàng</h1>
                <p>Quản lý đơn bán laptop, khách hàng, tổng tiền, thanh toán và trạng thái xử lý.</p>
            </div>

            <div class="kiot-actions">
                <a href="{{ route('admin.sales.index') }}" class="kiot-btn-primary-outline">
                    + Tạo đơn hàng
                </a>

                <form class="ia_s_0cd28ce9bac5" id="orderImportForm" action="{{ route('admin.orders.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input class="ia_s_c8be1ccba60b" type="file" id="orderImportInput" name="file" accept=".csv,.txt" data-ia-on-change="h_f485601edf3c">
                    <button type="button" class="kiot-btn-normal" data-ia-on-click="h_b8d46664e6c7">📥 Import file</button>
                </form>
             <button type="button" class="kiot-btn-normal" data-ia-on-click="h_819ebcf26202">📤 Xuất file</button>
               
            </div>
        </div>

        @if (session('success'))
            <div class="kiot-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="kiot-page-layout">

            {{-- Filter trái --}}
            <aside class="kiot-filter-panel">
               {{-- 1. Thời gian --}}
                <div class="filter-group orderDelivery-kiot-time-filter">
                    <h3>Thời gian</h3>

                    <input
                        type="radio"
                        id="orderTimeTimeAll"
                        name="order_time"
                        value="all"
                        hidden
                    >

                    <input
                        type="radio"
                        id="orderTimeTimeCustom"
                        name="order_time"
                        value="custom"
                        hidden
                        checked
                    >

                    <button
                        type="button"
                        id="orderTimeQuickTimeButton"
                        class="kiot-radio-line orderDelivery-time-button"
                    >
                        <span>
                            <i
                                id="orderTimeQuickTimeDot"
                                class="orderDelivery-time-dot active"
                            ></i>

                            <span id="orderTimeQuickTimeLabel">
                                Tháng này
                            </span>
                        </span>

                        <b>›</b>
                    </button>

                    <button
                        type="button"
                        id="orderTimeCustomTimeButton"
                        class="kiot-radio-line orderDelivery-time-button"
                    >
                        <span>
                            <i
                                id="orderTimeCustomTimeDot"
                                class="orderDelivery-time-dot"
                            ></i>

                            <span>Tùy chỉnh</span>
                        </span>

                        <span
                            class="orderDelivery-calendar-icon"
                            aria-hidden="true"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                width="18"
                                height="18"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="16"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />

                                <path
                                    d="M8 3V7M16 3V7M3 10H21"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </span>
                    </button>

                    <input
                        type="hidden"
                        id="orderTimeDateFrom"
                        value=""
                    >

                    <input
                        type="hidden"
                        id="orderTimeDateTo"
                        value=""
                    >
                </div>

                {{-- 2. Loại đơn hàng --}}
                <div class="filter-group">
                    <h3>Loại đơn hàng</h3>
                    <label class="kiot-check-line">
                        <input type="checkbox" name="order_type[]" value="no_delivery">
                        <span>Không giao hàng</span>
                    </label>
                    <label class="kiot-check-line">
                        <input type="checkbox" name="order_type[]" value="delivery">
                        <span>Giao hàng</span>
                    </label>
                </div>

                {{-- 3. Trạng thái đơn hàng --}}
                <div class="filter-group">
                    <h3>Trạng thái đơn hàng</h3>
                    <label class="kiot-check-line">
                        <input type="checkbox" name="order_status[]" value="processing">
                        <span>Đang xử lý</span>
                    </label>
                    <label class="kiot-check-line">
                        <input type="checkbox" name="order_status[]" value="completed">
                        <span>Hoàn thành</span>
                    </label>
                    <label class="kiot-check-line">
                        <input type="checkbox" name="order_status[]" value="failed">
                        <span>Không giao được</span>
                    </label>
                    <label class="kiot-check-line">
                        <input type="checkbox" name="order_status[]" value="cancelled">
                        <span>Đã hủy</span>
                    </label>
                </div>

                {{-- 4. Trạng thái giao hàng --}}
                <div class="filter-group">
                    <h3>Trạng thái giao hàng</h3>
                    <input type="text" class="kiot-input" placeholder="Chọn trạng thái">
                </div>

                {{-- 5. Đối tác giao hàng --}}
                <div class="filter-group">
                    <h3>Đối tác giao hàng</h3>
                    <input type="text" class="kiot-input" placeholder="Chọn đối tác giao hàng">
                </div>

                {{-- 6. Thời gian giao hàng --}}
                <div class="filter-group orderDelivery-kiot-time-filter">
                    <h3>Thời gian giao hàng</h3>

                    <input
                        type="radio"
                        id="orderDeliveryTimeAll"
                        name="orderDelivery_time"
                        value="all"
                        hidden
                        checked
                    >

                    <input
                        type="radio"
                        id="orderDeliveryTimeCustom"
                        name="orderDelivery_time"
                        value="custom"
                        hidden
                    >

                    <button
                        type="button"
                        id="orderDeliveryQuickTimeButton"
                        class="kiot-radio-line orderDelivery-time-button"
                        data-ia-on-click="h_72a178a18215"
                    >
                        <span>
                            <i
                                id="orderDeliveryQuickTimeDot"
                                class="orderDelivery-time-dot active"
                            ></i>

                            <span id="orderDeliveryQuickTimeLabel">
                                Toàn thời gian
                            </span>
                        </span>

                        <b>›</b>
                    </button>

                    <button
                        type="button"
                        id="orderDeliveryCustomTimeButton"
                        class="kiot-radio-line orderDelivery-time-button"
                        data-ia-on-click="h_c8be31b79f37"
                    >
                        <span>
                            <i
                                id="orderDeliveryCustomTimeDot"
                                class="orderDelivery-time-dot"
                            ></i>

                            <span>Tùy chỉnh</span>
                        </span>

                        <span
                            class="orderDelivery-calendar-icon"
                            aria-hidden="true"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                width="18"
                                height="18"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="16"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                                <path
                                    d="M8 3V7M16 3V7M3 10H21"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                                <path
                                    d="M8 14H8.01M12 14H12.01M16 14H16.01
                                       M8 17H8.01M12 17H12.01M16 17H16.01"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </span>
                    </button>

                    <input
                        type="hidden"
                        id="orderDeliveryDateFrom"
                        value=""
                    >

                    <input
                        type="hidden"
                        id="orderDeliveryDateTo"
                        value=""
                    >
                </div>

                {{-- 7. Khu vực giao hàng --}}
                <div class="filter-group">
                    <h3>Khu vực giao hàng</h3>
                    <select id="orderCityFilter" class="kiot-input">
                        <option value="">Tất cả</option>
                    </select>
                </div>

               {{-- 8. Phương thức thanh toán --}}
                <div class="filter-group">
                    <h3>Phương thức thanh toán</h3>
                    <select id="orderPaymentFilter" class="kiot-input">
                        <option value="">Tất cả</option>
                        <option value="Tiền mặt">Tiền mặt</option>
                        <option value="Thẻ">Thẻ</option>
                        <option value="Chuyển khoản">Chuyển khoản</option>
                        <option value="Ví">Ví</option>
                    </select>
                </div>

                {{-- 9. Người tạo --}}
                <div class="filter-group">
                    <h3>Người tạo</h3>
                    <select id="orderCreatorFilter" class="kiot-input">
                        <option value="">Tất cả</option>
                    </select>
                </div>
                {{-- 10. Người bán --}}
                <div class="filter-group">
                    <h3>Người bán</h3>
                    <select id="orderSellerFilter" class="kiot-input">
                        <option value="">Tất cả</option>
                    </select>
                </div>

                {{-- 11. Bảng giá --}}
                <div class="filter-group">
                    <h3>Bảng giá</h3>
                    <input type="text" class="kiot-input" placeholder="Chọn bảng giá">
                </div>

            {{-- 12. Kênh bán --}}
                <div class="filter-group">
                    <div class="filter-title-row">
                        <h3>Kênh bán</h3>
                        <a href="#" data-ia-on-click="h_caea5dc2fc43">Tạo mới</a>
                    </div>
                    <select id="orderChannelFilter" class="kiot-input">
                        <option value="">Tất cả</option>
                    </select>
                </div>
            </aside>
            {{-- Main --}}
            <section class="kiot-main-section">

                {{-- Search --}}
                <div class="kiot-search-row">
                    <div class="kiot-search-box">
                        <span>🔍</span>
                        <input id="orderSearchInput" type="text" placeholder="Theo mã đơn, tên khách hàng, số điện thoại">
                        <button type="button">⚙</button>
                    </div>

                    <div class="kiot-total-text">
                        Tổng: <strong id="ordersTotalText">0</strong> đơn
                    </div>
                </div>

                {{-- Table --}}
              <div class="ia_s_77037b4291f5" id="orderBulkBar">
                    <span>Đã chọn <strong id="orderSelectedCount">0</strong> đơn hàng</span>
                    <button class="ia_s_597a68f9c598" type="button" data-ia-on-click="h_79d597b28548">🗑 Xóa</button>
                </div>
                <div class="kiot-table-card">
                    <div class="kiot-table-wrap">
                        <table class="kiot-table">
                            <thead>
                                <tr>
                                    <th class="check-col">
                                        <input type="checkbox">
                                    </th>
                                    <th class="star-col">☆</th>
                                    <th>Mã đơn</th>
                                    <th>Khách hàng</th>
                                    <th>Ngày bán</th>
                                    <th>Người tạo</th>
                                    <th class="text-right">Tổng tiền</th>
                                    <th class="text-right">Khách đã trả</th>
                                    <th class="text-center">Trạng thái</th>
                                </tr>
                            </thead>

                            <tbody id="ordersTableBody">
                                <tr>
                                    <td colspan="9">
                                        <div class="api-loading-box">
                                            <div class="api-spinner"></div>
                                            <p>Đang tải dữ liệu đơn hàng...</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="kiot-pagination-row">
                    <div>
                        Hiển thị
                        <select>
                            <option>15 dòng</option>
                            <option>30 dòng</option>
                            <option>50 dòng</option>
                        </select>
                    </div>

                    <div class="text-slate-500">
                        Dữ liệu được load từ API
                    </div>
                </div>
            </section>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/admin/orders/index-style-1.css') }}?v=1">

    <script
    src="{{ asset('assets/admin/orders/manual-script-1.js') }}?v=5"
    data-config="{{ json_encode(['e0'=>route('admin.sales-channels.quick-store'),'e1'=>csrf_token(),'e2'=>asset('assets/admin/orders/index-style-2.css'),'e3'=>route('admin.api.orders.index')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

<div id="orderConfirmModal" class="ocm-overlay">
    <div class="ocm-dialog">
        <div class="ocm-header">
            <h3>Hủy đơn hàng</h3>
            <button type="button" id="orderConfirmClose" class="ocm-close">×</button>
        </div>
        <div class="ocm-body" id="orderConfirmMessage">Bạn có chắc chắn muốn hủy đơn này không?</div>
        <div class="ocm-footer">
            <button type="button" id="orderConfirmCancel" class="ocm-btn ocm-btn-cancel">Bỏ qua</button>
            <button type="button" id="orderConfirmOk" class="ocm-btn ocm-btn-ok">Đồng ý</button>
        </div>
    </div>
</div>

<div id="channelModal" class="ocm-overlay">
    <div class="ocm-dialog">
        <div class="ocm-header">
            <h3>Thêm kênh bán</h3>
            <button type="button" class="ocm-close" data-ia-on-click="h_007a17164772">×</button>
        </div>
        <div class="ocm-body">
            <div class="channel-form-row">
                <label>Tên</label>
                <input type="text" id="channelName" class="kiot-input" placeholder="Tên kênh bán">
            </div>
            <div class="channel-form-row">
                <label>Mô tả</label>
                <input type="text" id="channelDesc" class="kiot-input" placeholder="Mô tả">
            </div>
            <div class="channel-form-row">
                <label>Trạng thái</label>
                <div class="channel-status">
                    <label><input type="radio" name="channel_status" value="1" checked> Kích hoạt</label>
                    <label><input type="radio" name="channel_status" value="0"> Ngừng hoạt động</label>
                </div>
            </div>
            <div class="channel-form-row">
                <label>Icon</label>
                <div class="channel-icon-wrap">
                    <span id="channelIconPreview" class="channel-icon-preview">🛒</span>
                    <div class="channel-icon-list">
                        <button type="button" class="channel-icon-opt active" data-icon="🛒" data-ia-on-click="h_82770976df12">🛒</button>
                        <button type="button" class="channel-icon-opt" data-icon="🏪" data-ia-on-click="h_0065ec3e531f">🏪</button>
                        <button type="button" class="channel-icon-opt" data-icon="🌐" data-ia-on-click="h_cb1892bdfcf0">🌐</button>
                        <button type="button" class="channel-icon-opt" data-icon="📱" data-ia-on-click="h_9b0dc5c09d03">📱</button>
                        <button type="button" class="channel-icon-opt" data-icon="🛍️" data-ia-on-click="h_59c492a04348">🛍️</button>
                        <button type="button" class="channel-icon-opt" data-icon="🚚" data-ia-on-click="h_dc43d0aba41a">🚚</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="ocm-footer">
            <button type="button" class="ocm-btn ocm-btn-cancel" data-ia-on-click="h_007a17164772">Bỏ qua</button>
            <button type="button" class="ocm-btn ocm-btn-ok" data-ia-on-click="h_99f7fab115cb">Lưu</button>
        </div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/orders/manual-script-2.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route("admin.orders.bulk-destroy"),'e1'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>


<!-- APPLE_ORDER_DELIVERY_TIME_BEGIN -->
<link rel="stylesheet" href="{{ asset('assets/admin/orders/index-style-3.css') }}?v=3">
<link rel="stylesheet" href="{{ asset('assets/admin/orders/top-time-popup-size-v2.css') }}?v=2">

<div
    id="orderTimeQuickTimePopup"
    class="orderDelivery-time-popup"
>
    <div class="orderDelivery-quick-grid">
        <div class="orderDelivery-quick-column">
            <h4>Theo ngày</h4>

            <button
                type="button"
                data-preset="today"
            >
                Hôm nay
            </button>

            <button
                type="button"
                data-preset="yesterday"
            >
                Hôm qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo tuần</h4>

            <button
                type="button"
                data-preset="this_week"
            >
                Tuần này
            </button>

            <button
                type="button"
                data-preset="last_week"
            >
                Tuần trước
            </button>

            <button
                type="button"
                data-preset="last_7_days"
            >
                7 ngày qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo tháng</h4>

            <button
                type="button"
                data-preset="this_month"
            >
                Tháng này
            </button>

            <button
                type="button"
                data-preset="last_month"
            >
                Tháng trước
            </button>

            <button
                type="button"
                data-preset="last_30_days"
            >
                30 ngày qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo quý</h4>

            <button
                type="button"
                data-preset="this_quarter"
            >
                Quý này
            </button>

            <button
                type="button"
                data-preset="last_quarter"
            >
                Quý trước
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo năm</h4>

            <button
                type="button"
                data-preset="this_year"
            >
                Năm nay
            </button>

            <button
                type="button"
                data-preset="last_year"
            >
                Năm trước
            </button>

            <button
                type="button"
                class="selected"
                data-preset="all"
            >
                Toàn thời gian
            </button>
        </div>
    </div>
</div>

<div
    id="orderTimeCustomCalendarPopup"
    class="orderDelivery-time-popup"
>
    <div class="orderDelivery-calendar-summary">
        Từ ngày:
        <strong id="orderTimeCalendarFromText">--/--/----</strong>

        &nbsp;-&nbsp; Đến ngày:
        <strong id="orderTimeCalendarToText">--/--/----</strong>
    </div>

    <div class="orderDelivery-calendar-months">
        <div
            id="orderTimeCalendarMonthLeft"
            class="orderDelivery-calendar-month"
        ></div>

        <div
            id="orderTimeCalendarMonthRight"
            class="orderDelivery-calendar-month"
        ></div>
    </div>

    <div class="orderDelivery-calendar-footer">
        <button
            type="button"
            class="orderDelivery-calendar-today"
        >
            Hôm nay
        </button>

        <span class="orderDelivery-calendar-footer-spacer"></span>

        <button
            type="button"
            class="orderDelivery-calendar-cancel"
        >
            Bỏ qua
        </button>

        <button
            type="button"
            id="orderTimeCalendarApplyButton"
            class="orderDelivery-calendar-apply"
        >
            Áp dụng
        </button>
    </div>
</div>


<div
    id="orderDeliveryQuickTimePopup"
    class="orderDelivery-time-popup"
    data-ia-on-click="h_2ce8cf9589ca"
>
    <div class="orderDelivery-quick-grid">
        <div class="orderDelivery-quick-column">
            <h4>Theo ngày</h4>

            <button
                type="button"
                data-preset="today"
                data-ia-on-click="h_ce995b0c2c9b"
            >
                Hôm nay
            </button>

            <button
                type="button"
                data-preset="yesterday"
                data-ia-on-click="h_41d12e0fa099"
            >
                Hôm qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo tuần</h4>

            <button
                type="button"
                data-preset="this_week"
                data-ia-on-click="h_32e11c125557"
            >
                Tuần này
            </button>

            <button
                type="button"
                data-preset="last_week"
                data-ia-on-click="h_a07cfb779eed"
            >
                Tuần trước
            </button>

            <button
                type="button"
                data-preset="last_7_days"
                data-ia-on-click="h_69351e149d01"
            >
                7 ngày qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo tháng</h4>

            <button
                type="button"
                data-preset="this_month"
                data-ia-on-click="h_4e0b0ca13b3e"
            >
                Tháng này
            </button>

            <button
                type="button"
                data-preset="last_month"
                data-ia-on-click="h_216bc7dc75d7"
            >
                Tháng trước
            </button>

            <button
                type="button"
                data-preset="last_30_days"
                data-ia-on-click="h_4e6c5acbe6ce"
            >
                30 ngày qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo quý</h4>

            <button
                type="button"
                data-preset="this_quarter"
                data-ia-on-click="h_4db1e45a5383"
            >
                Quý này
            </button>

            <button
                type="button"
                data-preset="last_quarter"
                data-ia-on-click="h_4c65b1c15e16"
            >
                Quý trước
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo năm</h4>

            <button
                type="button"
                data-preset="this_year"
                data-ia-on-click="h_01d772a04f92"
            >
                Năm nay
            </button>

            <button
                type="button"
                data-preset="last_year"
                data-ia-on-click="h_d062c7d0545d"
            >
                Năm trước
            </button>

            <button
                type="button"
                class="selected"
                data-preset="all"
                data-ia-on-click="h_5ea125de8519"
            >
                Toàn thời gian
            </button>
        </div>
    </div>
</div>

<div
    id="orderDeliveryCustomCalendarPopup"
    class="orderDelivery-time-popup"
    data-ia-on-click="h_2ce8cf9589ca"
>
    <div class="orderDelivery-calendar-summary">
        Từ ngày:
        <strong id="orderDeliveryCalendarFromText">--/--/----</strong>

        &nbsp;-&nbsp; Đến ngày:
        <strong id="orderDeliveryCalendarToText">--/--/----</strong>
    </div>

    <div class="orderDelivery-calendar-months">
        <div
            id="orderDeliveryCalendarMonthLeft"
            class="orderDelivery-calendar-month"
        ></div>

        <div
            id="orderDeliveryCalendarMonthRight"
            class="orderDelivery-calendar-month"
        ></div>
    </div>

    <div class="orderDelivery-calendar-footer">
        <button
            type="button"
            class="orderDelivery-calendar-today"
            data-ia-on-click="h_c8ccd21a2b45"
        >
            Hôm nay
        </button>

        <span class="orderDelivery-calendar-footer-spacer"></span>

        <button
            type="button"
            class="orderDelivery-calendar-cancel"
            data-ia-on-click="h_506750939233"
        >
            Bỏ qua
        </button>

        <button
            type="button"
            id="orderDeliveryCalendarApplyButton"
            class="orderDelivery-calendar-apply"
            data-ia-on-click="h_ead93aa1da8a"
        >
            Áp dụng
        </button>
    </div>
</div>

<script src="{{ asset('assets/admin/orders/order-time-filter.js') }}?v=1"></script>
<script src="{{ asset('assets/admin/orders/index-script-1.js') }}?v=1"></script>
<script src="{{ asset('assets/admin/orders/top-time-popup-size-v2.js') }}?v=2"></script>
<!-- APPLE_ORDER_DELIVERY_TIME_END -->

@endsection
 
