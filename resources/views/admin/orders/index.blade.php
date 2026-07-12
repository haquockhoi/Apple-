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

                <form id="orderImportForm" action="{{ route('admin.orders.import') }}" method="POST" enctype="multipart/form-data" style="display:inline;">
                    @csrf
                    <input type="file" id="orderImportInput" name="file" accept=".csv,.txt" style="display:none;" onchange="this.form.submit()">
                    <button type="button" class="kiot-btn-normal" onclick="document.getElementById('orderImportInput').click()">📥 Import file</button>
                </form>
             <button type="button" class="kiot-btn-normal" onclick="exportOrdersList()">📤 Xuất file</button>
               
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
                <div class="filter-group">
                    <h3>Thời gian</h3>
                    <label class="kiot-radio-line">
                        <span><input type="radio" name="order_time" value="this_month" checked> Tháng này</span>
                        <b>›</b>
                    </label>
                    <label class="kiot-radio-line">
                        <span><input type="radio" name="order_time" value="custom"> Tùy chỉnh</span>
                        <b>📅</b>
                    </label>
                    <div id="orderTimeCustom" style="display:none; margin-top:8px;">
                        <input type="date" id="orderDateFrom" class="kiot-input" style="margin-bottom:6px;">
                        <input type="date" id="orderDateTo" class="kiot-input">
                    </div>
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
                        onclick="orderDeliveryOpenQuickTime(event)"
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
                        onclick="orderDeliveryOpenCustomCalendar(event)"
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
                        <a href="#" onclick="openChannelModal(event)">Tạo mới</a>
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
              <div id="orderBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                    <span>Đã chọn <strong id="orderSelectedCount">0</strong> đơn hàng</span>
                    <button type="button" onclick="orderBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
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
    src="{{ asset('assets/admin/orders/manual-script-1.js') }}?v=1"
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
            <button type="button" class="ocm-close" onclick="closeChannelModal()">×</button>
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
                        <button type="button" class="channel-icon-opt active" data-icon="🛒" onclick="selectChannelIcon('🛒')">🛒</button>
                        <button type="button" class="channel-icon-opt" data-icon="🏪" onclick="selectChannelIcon('🏪')">🏪</button>
                        <button type="button" class="channel-icon-opt" data-icon="🌐" onclick="selectChannelIcon('🌐')">🌐</button>
                        <button type="button" class="channel-icon-opt" data-icon="📱" onclick="selectChannelIcon('📱')">📱</button>
                        <button type="button" class="channel-icon-opt" data-icon="🛍️" onclick="selectChannelIcon('🛍️')">🛍️</button>
                        <button type="button" class="channel-icon-opt" data-icon="🚚" onclick="selectChannelIcon('🚚')">🚚</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="ocm-footer">
            <button type="button" class="ocm-btn ocm-btn-cancel" onclick="closeChannelModal()">Bỏ qua</button>
            <button type="button" class="ocm-btn ocm-btn-ok" onclick="submitChannel()">Lưu</button>
        </div>
    </div>
</div>

<script
    src="{{ asset('assets/admin/orders/manual-script-2.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route("admin.orders.bulk-destroy"),'e1'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>


<!-- APPLE_ORDER_DELIVERY_TIME_BEGIN -->
<link rel="stylesheet" href="{{ asset('assets/admin/orders/index-style-3.css') }}?v=3">

<div
    id="orderDeliveryQuickTimePopup"
    class="orderDelivery-time-popup"
    onclick="event.stopPropagation()"
>
    <div class="orderDelivery-quick-grid">
        <div class="orderDelivery-quick-column">
            <h4>Theo ngày</h4>

            <button
                type="button"
                data-preset="today"
                onclick="orderDeliveryChoosePreset('today', 'Hôm nay')"
            >
                Hôm nay
            </button>

            <button
                type="button"
                data-preset="yesterday"
                onclick="orderDeliveryChoosePreset('yesterday', 'Hôm qua')"
            >
                Hôm qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo tuần</h4>

            <button
                type="button"
                data-preset="this_week"
                onclick="orderDeliveryChoosePreset('this_week', 'Tuần này')"
            >
                Tuần này
            </button>

            <button
                type="button"
                data-preset="last_week"
                onclick="orderDeliveryChoosePreset('last_week', 'Tuần trước')"
            >
                Tuần trước
            </button>

            <button
                type="button"
                data-preset="last_7_days"
                onclick="orderDeliveryChoosePreset('last_7_days', '7 ngày qua')"
            >
                7 ngày qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo tháng</h4>

            <button
                type="button"
                data-preset="this_month"
                onclick="orderDeliveryChoosePreset('this_month', 'Tháng này')"
            >
                Tháng này
            </button>

            <button
                type="button"
                data-preset="last_month"
                onclick="orderDeliveryChoosePreset('last_month', 'Tháng trước')"
            >
                Tháng trước
            </button>

            <button
                type="button"
                data-preset="last_30_days"
                onclick="orderDeliveryChoosePreset('last_30_days', '30 ngày qua')"
            >
                30 ngày qua
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo quý</h4>

            <button
                type="button"
                data-preset="this_quarter"
                onclick="orderDeliveryChoosePreset('this_quarter', 'Quý này')"
            >
                Quý này
            </button>

            <button
                type="button"
                data-preset="last_quarter"
                onclick="orderDeliveryChoosePreset('last_quarter', 'Quý trước')"
            >
                Quý trước
            </button>
        </div>

        <div class="orderDelivery-quick-column">
            <h4>Theo năm</h4>

            <button
                type="button"
                data-preset="this_year"
                onclick="orderDeliveryChoosePreset('this_year', 'Năm nay')"
            >
                Năm nay
            </button>

            <button
                type="button"
                data-preset="last_year"
                onclick="orderDeliveryChoosePreset('last_year', 'Năm trước')"
            >
                Năm trước
            </button>

            <button
                type="button"
                class="selected"
                data-preset="all"
                onclick="orderDeliveryChoosePreset('all', 'Toàn thời gian')"
            >
                Toàn thời gian
            </button>
        </div>
    </div>
</div>

<div
    id="orderDeliveryCustomCalendarPopup"
    class="orderDelivery-time-popup"
    onclick="event.stopPropagation()"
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
            onclick="orderDeliveryCalendarChooseToday()"
        >
            Hôm nay
        </button>

        <span class="orderDelivery-calendar-footer-spacer"></span>

        <button
            type="button"
            class="orderDelivery-calendar-cancel"
            onclick="orderDeliveryCloseTimePopups()"
        >
            Bỏ qua
        </button>

        <button
            type="button"
            id="orderDeliveryCalendarApplyButton"
            class="orderDelivery-calendar-apply"
            onclick="orderDeliveryApplyCustomCalendar()"
        >
            Áp dụng
        </button>
    </div>
</div>

<script src="{{ asset('assets/admin/orders/index-script-1.js') }}?v=1"></script>
<!-- APPLE_ORDER_DELIVERY_TIME_END -->

@endsection
 
