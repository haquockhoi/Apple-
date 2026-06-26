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
                <div class="filter-group">
                    <h3>Thời gian giao hàng</h3>
                    <label class="kiot-radio-line">
                        <span><input type="radio" name="delivery_time" checked> Toàn thời gian</span>
                        <b>›</b>
                    </label>
                    <label class="kiot-radio-line">
                        <span><input type="radio" name="delivery_time"> Tùy chỉnh</span>
                        <b>📅</b>
                    </label>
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

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-y: auto;
        }

        .kiot-order-page {
            width: 100%;
            min-height: calc(100vh - 116px);
            padding-bottom: 0;
        }

        .kiot-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 10px;
        }

        .kiot-page-header h1 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
        }

        .kiot-page-header p {
            margin-top: 4px;
            font-size: 14px;
            color: #64748b;
        }

        .kiot-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kiot-btn-primary-outline,
        .kiot-btn-normal,
        .kiot-icon-btn {
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-size: 14px;
            font-weight: 700;
            transition: .15s;
        }

        .kiot-btn-primary-outline {
            display: inline-flex;
            align-items: center;
            padding: 0 16px;
            border-color: var(--app-primary);
            color: var(--app-primary);
            text-decoration: none;
        }

        .kiot-btn-normal {
            padding: 0 14px;
        }

        .kiot-icon-btn {
            width: 38px;
        }

        .kiot-btn-primary-outline:hover,
        .kiot-btn-normal:hover,
        .kiot-icon-btn:hover {
            background: #f8fafc;
        }

        .kiot-success {
            margin-bottom: 10px;
            padding: 10px 14px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #15803d;
            font-size: 14px;
            font-weight: 600;
        }

        .kiot-page-layout {
            width: 100%;
            min-height: calc(100vh - 190px);
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        .kiot-filter-panel {
            width: 230px;
            min-width: 230px;
            height: calc(100vh - 150px);
            max-height: calc(100vh - 150px);
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            position: sticky;
            top: 128px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .filter-group {
            margin-bottom: 16px;
        }

        .filter-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .filter-title-row h3 {
            margin-bottom: 8px;
        }

        .filter-title-row a {
            color: var(--app-primary);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .filter-group h3 {
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
        }

        .kiot-input {
            width: 100%;
            height: 36px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 0 10px;
            font-size: 13px;
            outline: none;
            color: #334155;
            background: #fff;
        }

        .kiot-input:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .kiot-radio-line {
            min-height: 36px;
            margin-bottom: 8px;
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: #334155;
            background: #fff;
            cursor: pointer;
        }

        .kiot-radio-line span {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .kiot-radio-line input {
            accent-color: var(--app-primary);
            flex-shrink: 0;
        }

        .kiot-radio-line:hover {
            background: #f8fafc;
        }

        .kiot-money-line {
            display: flex;
            align-items: center;
            height: 36px;
            margin-bottom: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            overflow: hidden;
            background: #fff;
        }

        .kiot-money-line span {
            width: 48px;
            height: 100%;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .kiot-money-line input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            padding: 0 10px;
            font-size: 13px;
        }

        .kiot-pill-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .kiot-pill-group button {
            min-height: 30px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #fff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .15s;
        }

        .kiot-pill-group button:hover {
            background: var(--app-primary-soft);
            border-color: var(--app-primary-light);
            color: var(--app-primary-dark);
        }

        .kiot-pill-group button.active {
            background: var(--app-primary);
            border-color: var(--app-primary);
            color: #fff;
        }

        .kiot-main-section {
            min-width: 0;
            min-height: calc(100vh - 190px);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .kiot-search-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            flex-shrink: 0;
        }

        .kiot-search-box {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        .kiot-search-box span {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #94a3b8;
        }

        .kiot-search-box input {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 0 42px 0 36px;
            font-size: 14px;
            outline: none;
        }

        .kiot-search-box input:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .kiot-search-box button {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border-radius: 6px;
        }

        .kiot-search-box button:hover {
            background: #f1f5f9;
        }

        .kiot-total-text {
            white-space: nowrap;
            font-size: 14px;
            color: #64748b;
        }

        .kiot-total-text strong {
            color: #0f172a;
            font-weight: 800;
        }

        .kiot-table-card {
            width: 100%;
            flex: 1;
            min-height: calc(100vh - 260px);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            display: flex;
            flex-direction: column;
        }

        .kiot-table-wrap {
            width: 100%;
            flex: 1;
            min-height: calc(100vh - 260px);
            overflow-x: auto;
            overflow-y: hidden;
            background: #fff;
        }

        .kiot-table {
            width: 100%;
            min-width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 13px;
            color: #0f172a;
        }

        .kiot-table thead tr {
            background: var(--app-primary-soft);
            border-bottom: 1px solid var(--app-primary-border);
        }

        .kiot-table th {
            height: 42px;
            padding: 8px 10px;
            color: #0f172a;
            font-weight: 800;
            white-space: nowrap;
        }

        .kiot-table td {
            height: 44px;
            padding: 8px 10px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kiot-table th:nth-child(1),
        .kiot-table td:nth-child(1) {
            width: 38px;
        }

        .kiot-table th:nth-child(2),
        .kiot-table td:nth-child(2) {
            width: 38px;
        }

        .kiot-table th:nth-child(3),
        .kiot-table td:nth-child(3) {
            width: 105px;
        }

        .kiot-table th:nth-child(4),
        .kiot-table td:nth-child(4) {
            width: 210px;
        }

        .kiot-table th:nth-child(5),
        .kiot-table td:nth-child(5) {
            width: 105px;
        }

        .kiot-table th:nth-child(6),
        .kiot-table td:nth-child(6) {
            width: 120px;
        }

        .kiot-table th:nth-child(7),
        .kiot-table td:nth-child(7) {
            width: 120px;
        }

        .kiot-table th:nth-child(8),
        .kiot-table td:nth-child(8) {
            width: 120px;
        }

        .kiot-table th:nth-child(9),
        .kiot-table td:nth-child(9) {
            width: 115px;
        }

        .kiot-summary-row {
            background: #ffffff;
            font-weight: 700;
        }

        .kiot-summary-row td {
            height: 38px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kiot-table tbody tr.kiot-order-row {
            cursor: pointer;
        }

        .kiot-table tbody tr.kiot-order-row:hover {
            background: #f8fafc;
        }

        .check-col {
            width: 38px;
        }

        .star-col {
            width: 38px;
        }

        .star {
            color: #94a3b8;
            font-size: 17px;
        }

        .code-col {
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
        }

        .customer-name-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .customer-avatar {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .customer-title {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .customer-sub {
            margin-top: 2px;
            font-size: 12px;
            color: #64748b;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            height: 24px;
            padding: 0 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .status-badge.green {
            background: #f0fdf4;
            color: #15803d;
        }

        .status-badge.yellow {
            background: #fefce8;
            color: #a16207;
        }

        .status-badge.red {
            background: #fef2f2;
            color: #b91c1c;
        }

        .api-loading-box {
            min-height: 260px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 14px;
            font-weight: 700;
        }

        .api-spinner {
            width: 34px;
            height: 34px;
            border: 4px solid var(--app-primary-soft);
            border-top-color: var(--app-primary);
            border-radius: 999px;
            animation: apiSpin 0.8s linear infinite;
        }

        @keyframes apiSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .api-empty-state {
            padding: 70px 16px;
            text-align: center;
        }

        .api-empty-state div {
            font-size: 46px;
            margin-bottom: 10px;
        }

        .api-empty-state h3 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .api-empty-state p {
            margin-top: 5px;
            color: #64748b;
            font-size: 14px;
        }

        .kiot-pagination-row {
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #64748b;
            font-size: 13px;
            flex-shrink: 0;
        }

        .kiot-pagination-row select {
            margin-left: 5px;
            height: 34px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 0 8px;
            background: #fff;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 800;
        }

        .font-semibold {
            font-weight: 600;
        }


        /* ===== Order detail xổ xuống giống Kiot ===== */
        .kiot-order-row.active {
            background: var(--app-primary-soft);
            outline: 2px solid var(--app-primary);
            outline-offset: -2px;
        }

        .kiot-order-detail-row.hidden {
            display: none;
        }

        .kiot-order-detail-row td {
            padding: 0 !important;
            border-bottom: none !important;
            white-space: normal !important;
        }

        .order-detail-box {
            border: 2px solid var(--app-primary);
            border-top: none;
            background: #fff;
        }

        .order-detail-tabs {
            height: 44px;
            padding: 0 18px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .order-detail-tabs button {
            height: 44px;
            border: none;
            border-bottom: 3px solid transparent;
            background: transparent;
            color: #1f2937;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .order-detail-tabs button.active {
            color: var(--app-primary);
            border-bottom-color: var(--app-primary);
        }

        .order-detail-body {
            padding: 18px 24px 16px;
        }

        .order-detail-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .order-title-line {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex-wrap: wrap;
        }

        .order-title-line h2 {
            margin: 0;
            color: #111827;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.2;
        }

        .open-icon {
            color: var(--app-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .order-code-text {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .branch-text {
            padding-top: 3px;
            color: #111827;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .order-meta-grid {
            display: grid;
            grid-template-columns: 1fr 1.25fr 1.25fr;
            gap: 12px 24px;
            margin-bottom: 22px;
        }

        .order-meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: #334155;
            font-size: 14px;
        }

        .order-meta-item label {
            color: #475569;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-meta-item span {
            color: #111827;
            font-size: 14px;
            font-weight: 500;
            min-width: 0;
        }

        .order-meta-item select,
        .order-date-box {
            width: 100%;
            min-width: 0;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #334155;
            padding: 0 10px;
            font-size: 14px;
        }

        .order-date-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: #64748b;
        }

        /* ===== FIX BẢNG SẢN PHẨM TRONG CHI TIẾT ĐƠN HÀNG ===== */
        .order-items-table-wrap {
            margin-top: 8px;
            border-top: 1px solid #e5e7eb;
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            background: #fff;
        }

        .order-items-table {
            width: 100%;
            min-width: 1120px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 14px;
            color: #111827;
        }

        .order-items-table thead tr {
            background: var(--app-primary-soft);
            border-bottom: 1px solid var(--app-primary-border);
        }

        .order-items-table th,
        .order-items-table td {
            box-sizing: border-box;
            vertical-align: middle;
            white-space: nowrap !important;
        }

        .order-items-table th {
            height: 42px;
            padding: 8px 14px;
            color: #111827;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.2;
            text-align: left;
            overflow: visible;
        }

        .order-items-table td {
            height: 46px;
            padding: 8px 14px;
            border-bottom: 1px solid #e5e7eb !important;
            color: #111827;
            font-size: 14px;
            line-height: 1.25;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Mã hàng */
        .order-items-table th:nth-child(1),
        .order-items-table td:nth-child(1) {
            width: 140px !important;
            min-width: 140px !important;
            max-width: 140px !important;
            text-align: left !important;
        }

        /* Tên hàng */
        .order-items-table th:nth-child(2),
        .order-items-table td:nth-child(2) {
            width: 285px !important;
            min-width: 285px !important;
            max-width: 285px !important;
            text-align: left !important;
        }

        /* Số lượng */
        .order-items-table th:nth-child(3),
        .order-items-table td:nth-child(3) {
            width: 115px !important;
            min-width: 115px !important;
            max-width: 115px !important;
            text-align: center !important;
        }

        /* Đơn giá */
        .order-items-table th:nth-child(4),
        .order-items-table td:nth-child(4) {
            width: 155px !important;
            min-width: 155px !important;
            max-width: 155px !important;
            text-align: right !important;
        }

        /* Giảm giá */
        .order-items-table th:nth-child(5),
        .order-items-table td:nth-child(5) {
            width: 135px !important;
            min-width: 135px !important;
            max-width: 135px !important;
            text-align: right !important;
        }

        /* Giá bán */
        .order-items-table th:nth-child(6),
        .order-items-table td:nth-child(6) {
            width: 155px !important;
            min-width: 155px !important;
            max-width: 155px !important;
            text-align: right !important;
        }

        /* Thành tiền */
        .order-items-table th:nth-child(7),
        .order-items-table td:nth-child(7) {
            width: 175px !important;
            min-width: 175px !important;
            max-width: 175px !important;
            text-align: right !important;
            font-weight: 800;
        }

        .order-items-table td:nth-child(2) {
            white-space: normal !important;
            overflow: visible;
            text-overflow: unset;
            line-height: 1.3;
        }

        .order-item-empty {
            height: 54px !important;
            color: #64748b !important;
            text-align: center;
            font-weight: 600;
        }

        .order-bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 28px;
            margin-top: 16px;
            align-items: start;
        }

        .order-bottom-grid textarea {
            width: 100%;
            height: 92px;
            resize: none;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px;
            outline: none;
            color: #334155;
            font-size: 14px;
        }

        .order-bottom-grid textarea:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .order-total-box {
            display: flex;
            flex-direction: column;
            gap: 10px;
            color: #111827;
            font-size: 14px;
        }

        .order-total-box div {
            display: flex;
            justify-content: space-between;
            gap: 18px;
        }

        .order-total-box span {
            color: #334155;
        }

        .order-total-box strong {
            color: #111827;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-total-box .paid strong {
            font-weight: 900;
        }

        .order-detail-footer {
            min-height: 58px;
            padding: 0 24px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #fff;
        }

        .order-footer-left,
        .order-footer-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .order-footer-left button,
        .order-footer-right button {
            height: 34px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: #334155;
            padding: 0 12px;
            font-size: 14px;
            font-weight: 700;
        }


        .order-footer-right a.primary {
            height: 34px;
            border: 1px solid var(--app-primary);
            border-radius: 7px;
            background: var(--app-primary);
            color: #fff;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 900;
            line-height: 1;
        }

        .order-footer-right a.primary:hover {
            background: var(--app-primary-dark);
            border-color: var(--app-primary-dark);
            color: #fff;
        }

        .order-footer-left button {
            border-color: transparent;
            padding: 0 4px;
        }

        .order-footer-right button.primary {
            border-color: var(--app-primary);
            background: var(--app-primary);
            color: #fff;
            padding: 0 16px;
            font-weight: 900;
        }

        .order-footer-left button:hover,
        .order-footer-right button:hover {
            background: #f8fafc;
        }

        .order-footer-right button.primary:hover {
            background: var(--app-primary-dark);
        }

        .kiot-order-page,
        .kiot-order-page button,
        .kiot-order-page input,
        .kiot-order-page select,
        .kiot-order-page textarea,
        .kiot-order-page table {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }


        /* ===== Scrollbar giống Kiot: mặc định ẩn, hover mới hiện mảnh ===== */
        .kiot-filter-panel,
        .kiot-table-wrap {
            scrollbar-width: none;
        }

        .kiot-filter-panel:hover,
        .kiot-table-wrap:hover {
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 transparent;
        }

        .kiot-filter-panel::-webkit-scrollbar,
        .kiot-table-wrap::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .kiot-filter-panel:hover::-webkit-scrollbar {
            width: 5px;
        }

        .kiot-table-wrap:hover::-webkit-scrollbar {
            height: 5px;
        }

        .kiot-filter-panel::-webkit-scrollbar-track,
        .kiot-table-wrap::-webkit-scrollbar-track {
            background: transparent;
        }

        .kiot-filter-panel::-webkit-scrollbar-thumb,
        .kiot-table-wrap::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        .kiot-filter-panel::-webkit-scrollbar-thumb:hover,
        .kiot-table-wrap::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        @media (max-width: 1200px) {
            .kiot-page-layout {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .kiot-filter-panel {
                width: 220px;
                min-width: 220px;
            }
        }

        @media (max-width: 1024px) {
            .kiot-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kiot-page-layout {
                grid-template-columns: 1fr;
            }

            .kiot-filter-panel {
                width: 100%;
                min-width: 0;
                height: auto;
                max-height: none;
                position: static;
            }

            .kiot-search-row {
                flex-direction: column;
                align-items: stretch;
            }

            .kiot-total-text {
                text-align: left;
            }

            .kiot-table-card,
            .kiot-table-wrap {
                min-height: auto;
            }
        }

    .kiot-check-line {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 2px;
    font-size: 13px;
    color: #334155;
    cursor: pointer;
}
.kiot-check-line input[type="checkbox"] {
    width: 16px;
    height: 16px;
    flex: 0 0 auto;
    margin: 0;
    cursor: pointer;
}

.ocm-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); align-items:center; justify-content:center; z-index:100001; }
.ocm-overlay.show { display:flex; }
.ocm-dialog { background:#fff; border-radius:12px; width:420px; max-width:92vw; box-shadow:0 20px 50px rgba(0,0,0,.25); overflow:hidden; }
.ocm-header { display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid #eef2f7; }
.ocm-header h3 { margin:0; font-size:17px; color:#1e293b; }
.ocm-close { border:none; background:none; font-size:22px; cursor:pointer; color:#94a3b8; line-height:1; }
.ocm-body { padding:20px; font-size:14px; color:#334155; }
.ocm-footer { display:flex; justify-content:flex-end; gap:10px; padding:14px 20px; border-top:1px solid #eef2f7; }
.ocm-btn { padding:8px 18px; border-radius:8px; font-size:14px; cursor:pointer; border:1px solid transparent; }
.ocm-btn-cancel { background:#fff; border-color:#cbd5e1; color:#475569; }
.ocm-btn-ok { background:var(--app-primary); color:#fff; }
#orderToastContainer { position:fixed; bottom:20px; right:20px; display:flex; flex-direction:column; gap:10px; z-index:100000; }
.order-toast { display:flex; align-items:center; gap:10px; min-width:280px; max-width:380px; padding:14px 18px; border-radius:10px; background:#fff; box-shadow:0 8px 24px rgba(0,0,0,.15); font-size:14px; color:#1e293b; border-left:4px solid #16a34a; opacity:0; transform:translateX(40px); transition:opacity .3s ease, transform .3s ease; }
.order-toast.show { opacity:1; transform:translateX(0); }
.order-toast-error { border-left-color:#dc2626; }
.order-toast-icon { width:22px; height:22px; flex:0 0 auto; display:flex; align-items:center; justify-content:center; border-radius:50%; background:#16a34a; color:#fff; font-size:13px; font-weight:bold; }
.order-toast-error .order-toast-icon { background:#dc2626; }

/* ===== Modal Thêm kênh bán ===== */
.channel-form-row { display:flex; align-items:flex-start; gap:12px; margin-bottom:14px; }
.channel-form-row > label { width:84px; flex:0 0 84px; padding-top:8px; font-size:14px; font-weight:700; color:#475569; }
.channel-form-row .kiot-input { flex:1; height:38px; }
.channel-status { display:flex; gap:18px; padding-top:8px; font-size:14px; color:#334155; }
.channel-status label { display:flex; align-items:center; gap:6px; cursor:pointer; }
.channel-icon-wrap { display:flex; align-items:center; gap:14px; }
.channel-icon-preview { width:48px; height:48px; border:1px dashed #cbd5e1; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:24px; }
.channel-icon-list { display:flex; flex-wrap:wrap; gap:6px; }
.channel-icon-opt { width:36px; height:36px; border:1px solid #e2e8f0; border-radius:8px; background:#fff; font-size:18px; cursor:pointer; }
.channel-icon-opt:hover { background:#f1f5f9; }
.channel-icon-opt.active { border-color:var(--app-primary); box-shadow:0 0 0 1px var(--app-primary); }
    </style>

    <script>
        let allApiOrders = [];

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.kiot-pill-group').forEach(function (group) {
                const buttons = group.querySelectorAll('button');

                buttons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        buttons.forEach(function (btn) {
                            btn.classList.remove('active');
                        });

                        this.classList.add('active');
                    });
                });
            });

         const searchInput = document.getElementById('orderSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', applyOrderFilters);
            }
          // Checkbox Loại đơn + Trạng thái đơn
            document.querySelectorAll('input[name="order_type[]"], input[name="order_status[]"]').forEach(function (cb) {
                cb.addEventListener('change', applyOrderFilters);
            });
            // Thời gian (radio + ngày tùy chỉnh)
            document.querySelectorAll('input[name="order_time"]').forEach(function (rd) {
                rd.addEventListener('change', function () {
                    const customBox = document.getElementById('orderTimeCustom');
                    if (customBox) {
                        customBox.style.display = (this.value === 'custom') ? 'block' : 'none';
                    }
                    applyOrderFilters();
                });
            });
            ['orderDateFrom', 'orderDateTo'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.addEventListener('change', applyOrderFilters);
            });
          // Người tạo + Người bán
            ['orderCreatorFilter', 'orderSellerFilter'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.addEventListener('change', applyOrderFilters);
            });
            // Khu vực + Phương thức thanh toán + Kênh bán
            ['orderCityFilter', 'orderPaymentFilter', 'orderChannelFilter'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.addEventListener('change', applyOrderFilters);
            });
            loadOrdersFromApi();
        });

        function getCheckedOrderValues(name) {
            return Array.from(document.querySelectorAll('input[name="' + name + '"]:checked'))
                .map(function (cb) { return cb.value; });
        }

        function applyOrderFilters() {
            const keyword = (document.getElementById('orderSearchInput')?.value || '').trim().toLowerCase();
            const types = getCheckedOrderValues('order_type[]');
            const statuses = getCheckedOrderValues('order_status[]');
            const cityVal = document.getElementById('orderCityFilter')?.value || '';
            const paymentVal = document.getElementById('orderPaymentFilter')?.value || '';
            const creatorVal = document.getElementById('orderCreatorFilter')?.value || '';
            const sellerVal = document.getElementById('orderSellerFilter')?.value || '';
            const channelVal = document.getElementById('orderChannelFilter')?.value || '';

            if (typeof showAppLoading === 'function') showAppLoading();

            const filtered = allApiOrders.filter(function (order) {
                if (keyword) {
                    const hay = String(order.code ?? '').toLowerCase()
                        + ' ' + String(order.customer_name ?? '').toLowerCase()
                        + ' ' + String(order.customer_phone ?? '').toLowerCase();
                    if (!hay.includes(keyword)) return false;
                }
                if (types.length) {
                    const isDelivery = String(order.sale_type ?? '').toLowerCase().includes('giao hàng');
                    const ok = (types.includes('delivery') && isDelivery)
                        || (types.includes('no_delivery') && !isDelivery);
                    if (!ok) return false;
                }
                if (statuses.length && !statuses.includes(order.status)) return false;
                if (cityVal && String(order.city_id ?? '') !== cityVal) return false;
                if (paymentVal && String(order.payment_method ?? '') !== paymentVal) return false;
                if (creatorVal && String(order.user_id ?? '') !== creatorVal) return false;
                if (sellerVal && String(order.user_id ?? '') !== sellerVal) return false;
                if (channelVal && String(order.sale_type ?? '') !== channelVal) return false;
                return true;
            });

            window.__ordersFiltered = filtered;
            renderOrdersTable(filtered);

            if (typeof hideAppLoading === 'function') {
                setTimeout(hideAppLoading, 200);
            }
        }

        // ===== ĐỔ DROPDOWN BỘ LỌC =====
        function populateOrderPeopleFilters() {
            // Người tạo + Người bán (cùng tập user_id vì schema chỉ có user_id)
            const userMap = new Map();
            allApiOrders.forEach(function (o) {
                if (o.user_id != null && o.user_name) userMap.set(String(o.user_id), o.user_name);
            });
            fillSelect('orderCreatorFilter', userMap);
            fillSelect('orderSellerFilter', userMap);

            // Khu vực giao hàng (Tỉnh/TP)
            const cityMap = new Map();
            allApiOrders.forEach(function (o) {
                if (o.city_id != null && o.city_name) cityMap.set(String(o.city_id), o.city_name);
            });
            fillSelect('orderCityFilter', cityMap);

            // Kênh bán: ưu tiên danh sách từ API, fallback sale_type trong đơn
            let names = (window.__salesChannels || []).map(function (c) { return c.name; });
            if (!names.length) {
                names = Array.from(new Set(allApiOrders.map(function (o) { return o.sale_type; }).filter(Boolean)));
            }
            rebuildChannelSelect(names);
        }

        function fillSelect(id, map) {
            const sel = document.getElementById(id);
            if (!sel) return;
            const current = sel.value;
            let html = '<option value="">Tất cả</option>';
            map.forEach(function (label, value) {
                html += '<option value="' + escapeHtml(value) + '">' + escapeHtml(label) + '</option>';
            });
            sel.innerHTML = html;
            sel.value = current;
        }

        function rebuildChannelSelect(names) {
            const sel = document.getElementById('orderChannelFilter');
            if (!sel) return;
            const current = sel.value;
            let html = '<option value="">Tất cả</option>';
            names.forEach(function (n) {
                html += '<option value="' + escapeHtml(n) + '">' + escapeHtml(n) + '</option>';
            });
            sel.innerHTML = html;
            sel.value = current;
        }

        // ===== MODAL THÊM KÊNH BÁN =====
        let __channelIcon = '🛒';

        function openChannelModal(e) {
            if (e) e.preventDefault();
            const modal = document.getElementById('channelModal');
            if (!modal) return;
            document.getElementById('channelName').value = '';
            document.getElementById('channelDesc').value = '';
            const act = document.querySelector('input[name="channel_status"][value="1"]');
            if (act) act.checked = true;
            selectChannelIcon('🛒');
            modal.classList.add('show');
        }

        function closeChannelModal() {
            const modal = document.getElementById('channelModal');
            if (modal) modal.classList.remove('show');
        }

        function selectChannelIcon(icon) {
            __channelIcon = icon;
            document.querySelectorAll('.channel-icon-opt').forEach(function (b) {
                b.classList.toggle('active', b.dataset.icon === icon);
            });
            const preview = document.getElementById('channelIconPreview');
            if (preview) preview.textContent = icon;
        }

        function submitChannel() {
            const name = (document.getElementById('channelName').value || '').trim();
            if (!name) { showOrderToast('Vui lòng nhập tên kênh bán.', 'error'); return; }
            const desc = document.getElementById('channelDesc').value || '';
            const isActive = document.querySelector('input[name="channel_status"]:checked')?.value === '1';

            if (typeof showAppLoading === 'function') showAppLoading();
            fetch("{{ route('admin.sales-channels.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name: name, description: desc, icon: __channelIcon, is_active: isActive ? 1 : 0 })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.success) {
                    window.__salesChannels = window.__salesChannels || [];
                    window.__salesChannels.push({ id: data.channel.id, name: data.channel.name });
                    const sel = document.getElementById('orderChannelFilter');
                    if (sel) {
                        const opt = document.createElement('option');
                        opt.value = data.channel.name;
                        opt.textContent = data.channel.name;
                        sel.appendChild(opt);
                        sel.value = data.channel.name;
                        applyOrderFilters();
                    }
                    showOrderToast(data.message || 'Đã thêm kênh bán.', 'success');
                    closeChannelModal();
                } else {
                    showOrderToast((data && data.message) ? data.message : 'Thêm kênh bán thất bại.', 'error');
                }
            })
            .catch(function () { showOrderToast('Thêm kênh bán thất bại, vui lòng thử lại.', 'error'); })
            .finally(function () { if (typeof hideAppLoading === 'function') hideAppLoading(); });
        }
        // ===== HỦY ĐƠN =====
        async function cancelOrder(orderId, code) {
            const ok = await orderConfirmDialog('Bạn có chắc chắn muốn hủy đơn ' + code + ' này không?');
            if (!ok) return;
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); });
            const url = (order && order.status_url) ? order.status_url : ('/admin/orders/' + orderId + '/status');

            if (typeof showAppLoading === 'function') showAppLoading();
            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: 'cancelled' })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.success) {
                    if (order) { order.status = 'cancelled'; order.status_text = 'Đã hủy'; }
                    showOrderToast('Đã hủy đơn ' + code + '.', 'success');
                    applyOrderFilters();
                } else {
                    showOrderToast('Hủy đơn thất bại.', 'error');
                }
            })
            .catch(function () { showOrderToast('Hủy đơn thất bại, vui lòng thử lại.', 'error'); })
            .finally(function () { if (typeof hideAppLoading === 'function') hideAppLoading(); });
        }

        // ===== LƯU GHI CHÚ =====
        function saveOrder(detailId, orderId, code) {
            const detail = document.getElementById(detailId);
            const textarea = detail ? detail.querySelector('textarea') : null;
            const note = textarea ? textarea.value : '';
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); });

            if (typeof showAppLoading === 'function') showAppLoading();
            fetch('/admin/orders/' + orderId + '/note', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ note: note })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (order) order.note = note;
                showOrderToast((data && data.message) ? data.message : ('Hóa đơn ' + code + ' được cập nhật thành công'), 'success');
            })
            .catch(function () { showOrderToast('Lưu thất bại, vui lòng thử lại.', 'error'); })
            .finally(function () { if (typeof hideAppLoading === 'function') hideAppLoading(); });
        }

        // ===== IN HÓA ĐƠN =====
        function printOrder(orderId, detailId) {
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); }) || {};
            const detail = document.getElementById(detailId);
            let rows = '';
            if (detail) {
                detail.querySelectorAll('table tbody tr').forEach(function (tr) {
                    const c = tr.querySelectorAll('td');
                    if (c.length < 7) return;
                    rows += '<tr><td>' + escapeHtml(c[1].textContent.trim())
                        + '</td><td style="text-align:center">' + escapeHtml(c[2].textContent.trim())
                        + '</td><td style="text-align:right">' + escapeHtml(c[5].textContent.trim())
                        + '</td><td style="text-align:right">' + escapeHtml(c[6].textContent.trim()) + '</td></tr>';
                });
            }
            const win = window.open('', '_blank', 'width=420,height=640');
            if (!win) { showOrderToast('Trình duyệt chặn cửa sổ in. Cho phép pop-up nhé.', 'error'); return; }
            win.document.write(`
                <html><head><title>Hóa đơn ${escapeHtml(order.code ?? '')}</title>
                <style>
                    * { font-family: Arial, sans-serif; }
                    body { width: 320px; margin: 0 auto; padding: 12px; color:#000; }
                    h2 { text-align:center; margin: 4px 0; }
                    .shop { text-align:center; font-size:12px; margin-bottom:10px; }
                    .meta { font-size:12px; margin-bottom:8px; line-height:1.6; }
                    table { width:100%; border-collapse:collapse; font-size:12px; }
                    th, td { padding:4px 2px; border-bottom:1px dashed #999; }
                    th { text-align:left; border-bottom:1px solid #000; }
                    .totals { font-size:13px; margin-top:10px; }
                    .totals div { display:flex; justify-content:space-between; padding:2px 0; }
                    .totals .grand { font-weight:bold; border-top:1px solid #000; padding-top:4px; }
                    .thanks { text-align:center; font-style:italic; font-size:12px; margin-top:14px; }
                </style></head><body>
                <h2>APPLE STORE</h2>
                <div class="shop">HÓA ĐƠN BÁN HÀNG<br>Số HĐ: ${escapeHtml(order.code ?? '')}<br>Ngày: ${escapeHtml(order.order_date ?? '')}</div>
                <div class="meta">
                    Khách hàng: ${escapeHtml(order.customer_name ?? 'Khách lẻ')}<br>
                    SĐT: ${escapeHtml(order.customer_phone ?? '-')}<br>
                    Người bán: ${escapeHtml(order.seller_name ?? order.user_name ?? '-')}
                </div>
                <table>
                    <thead><tr><th>Tên hàng</th><th style="text-align:center">SL</th><th style="text-align:right">Đơn giá</th><th style="text-align:right">T.Tiền</th></tr></thead>
                    <tbody>${rows || '<tr><td colspan="4" style="text-align:center">Không có sản phẩm</td></tr>'}</tbody>
                </table>
                <div class="totals">
                    <div><span>Tổng tiền hàng</span><span>${escapeHtml(order.total_amount ?? '0')}</span></div>
                    <div><span>Giảm giá</span><span>${escapeHtml(order.discount_amount ?? '0')}</span></div>
                    <div class="grand"><span>Khách cần trả</span><span>${escapeHtml(order.total_amount ?? '0')}</span></div>
                </div>
                <div class="thanks">Cảm ơn và hẹn gặp lại!</div>
                </body></html>
            `);
            win.document.close();
            win.focus();
            setTimeout(function () { win.print(); }, 250);
        }

        // ===== MODAL XÁC NHẬN + TOAST =====
        function orderConfirmDialog(message) {
            return new Promise(function (resolve) {
                const modal = document.getElementById('orderConfirmModal');
                if (!modal) { resolve(window.confirm(message)); return; }
                const msgEl = document.getElementById('orderConfirmMessage');
                if (msgEl) msgEl.textContent = message;
                modal.classList.add('show');
                const okBtn = document.getElementById('orderConfirmOk');
                const cancelBtn = document.getElementById('orderConfirmCancel');
                const closeBtn = document.getElementById('orderConfirmClose');
                function cleanup(result) {
                    modal.classList.remove('show');
                    okBtn.removeEventListener('click', onOk);
                    cancelBtn.removeEventListener('click', onCancel);
                    closeBtn.removeEventListener('click', onCancel);
                    resolve(result);
                }
                function onOk() { cleanup(true); }
                function onCancel() { cleanup(false); }
                okBtn.addEventListener('click', onOk);
                cancelBtn.addEventListener('click', onCancel);
                closeBtn.addEventListener('click', onCancel);
            });
        }

        function showOrderToast(message, type) {
            let container = document.getElementById('orderToastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'orderToastContainer';
                document.body.appendChild(container);
            }
            const toast = document.createElement('div');
            toast.className = 'order-toast ' + (type === 'error' ? 'order-toast-error' : 'order-toast-success');
            toast.innerHTML = '<span class="order-toast-icon">' + (type === 'error' ? '!' : '✓') + '</span><span>' + escapeHtml(message) + '</span>';
            container.appendChild(toast);
            setTimeout(function () { toast.classList.add('show'); }, 10);
            setTimeout(function () {
                toast.classList.remove('show');
                setTimeout(function () { toast.remove(); }, 300);
            }, 3000);
        }

        // ===== XUẤT FILE CHI TIẾT ĐƠN =====
        function exportOrderDetail(orderId, detailId) {
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); }) || {};
            const detail = document.getElementById(detailId);
            const rows = [];

            rows.push(['CHI TIẾT HÓA ĐƠN']);
            rows.push(['Mã hóa đơn', order.code ?? '']);
            rows.push(['Khách hàng', order.customer_name ?? '']);
            rows.push(['Số điện thoại', order.customer_phone ?? '']);
            rows.push(['Ngày bán', order.order_date ?? '']);
            rows.push(['Người bán', order.seller_name ?? order.user_name ?? '']);
            rows.push(['Trạng thái', order.status_text ?? '']);
            rows.push([]);
            rows.push(['Mã hàng', 'Tên hàng', 'Số lượng', 'Đơn giá', 'Giảm giá', 'Giá bán', 'Thành tiền']);

            if (detail) {
                detail.querySelectorAll('table tbody tr').forEach(function (tr) {
                    const c = tr.querySelectorAll('td');
                    if (c.length < 7) return;
                    rows.push([
                        c[0].textContent.trim(),
                        c[1].textContent.trim(),
                        c[2].textContent.trim(),
                        c[3].textContent.trim(),
                        c[4].textContent.trim(),
                        c[5].textContent.trim(),
                        c[6].textContent.trim()
                    ]);
                });
            }

            rows.push([]);
            rows.push(['Tổng tiền hàng', order.total_amount ?? '0']);
            rows.push(['Giảm giá hóa đơn', order.discount_amount ?? '0']);
            rows.push(['Khách cần trả', order.total_amount ?? '0']);

            downloadCsv(rows, 'ChiTietDonHang_' + (order.code ?? 'don') + '.csv');
            showOrderToast('Đã xuất file đơn ' + (order.code ?? '') + '.', 'success');
        }

        function downloadCsv(rows, filename) {
            const csv = rows.map(function (r) {
                return r.map(function (cell) {
                    const s = String(cell ?? '');
                    if (/[",\n]/.test(s)) {
                        return '"' + s.replace(/"/g, '""') + '"';
                    }
                    return s;
                }).join(',');
            }).join('\r\n');

            const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        // ===== XUẤT FILE DANH SÁCH ĐƠN (theo bộ lọc) =====
        function exportOrdersList() {
            const list = (window.__ordersFiltered && window.__ordersFiltered.length !== undefined)
                ? window.__ordersFiltered
                : allApiOrders;

            if (!list || !list.length) {
                showOrderToast('Không có đơn nào để xuất.', 'error');
                return;
            }

            const rows = [];
            rows.push(['Mã đơn', 'Khách hàng', 'Số điện thoại', 'Ngày bán', 'Người tạo', 'Người bán', 'Tổng tiền', 'Khách đã trả', 'Trạng thái']);
            list.forEach(function (o) {
                rows.push([
                    o.code ?? '',
                    o.customer_name ?? '',
                    o.customer_phone ?? '',
                    o.order_date ?? '',
                    o.user_name ?? '',
                    o.seller_name ?? '',
                    o.total_amount ?? '0',
                    o.paid_amount ?? o.total_amount ?? '0',
                    o.status_text ?? ''
                ]);
            });

            const d = new Date();
            const stamp = d.getFullYear() + ('0' + (d.getMonth() + 1)).slice(-2) + ('0' + d.getDate()).slice(-2);
            downloadCsv(rows, 'DanhSachDonHang_' + stamp + '.csv');
            showOrderToast('Đã xuất ' + list.length + ' đơn hàng.', 'success');
        }

        async function loadOrdersFromApi() {
            const tbody = document.getElementById('ordersTableBody');

            if (!tbody) {
                return;
            }

            try {
                const response = await fetch("{{ route('admin.api.orders.index') }}", {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Không gọi được API đơn hàng.');
                }

                const result = await response.json();

                if (!result.success) {
                    throw new Error('API không trả về dữ liệu hợp lệ.');
                }
         allApiOrders = result.orders || [];
                window.__salesChannels = result.channels || [];
                populateOrderPeopleFilters();
                renderOrdersTable(allApiOrders);
            } catch (error) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9">
                            <div class="api-empty-state">
                                <div>⚠️</div>
                                <h3>Không tải được dữ liệu</h3>
                                <p>${escapeHtml(error.message)}</p>
                            </div>
                        </td>
                    </tr>
                `;

                updateOrdersTotal(0);
            }
        }

        function renderOrdersTable(orders) {
            const tbody = document.getElementById('ordersTableBody');

            if (!tbody) {
                return;
            }

            updateOrdersTotal(orders.length);

            if (!orders || orders.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9">
                            <div class="api-empty-state">
                                <div>🧾</div>
                                <h3>Chưa có đơn hàng nào</h3>
                                <p>Hãy tạo đơn hàng đầu tiên để bán laptop và trừ tồn kho.</p>
                            </div>
                        </td>
                    </tr>
                `;

                return;
            }

            let totalAmount = 0;
            let paidAmount = 0;

            orders.forEach(function (order) {
                totalAmount += moneyToNumber(order.total_amount);
                paidAmount += moneyToNumber(order.paid_amount ?? order.total_amount);
            });

            let html = `
                <tr class="kiot-summary-row">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="font-bold">Tổng</td>
                    <td class="text-right font-bold">${formatMoney(totalAmount)}</td>
                    <td class="text-right font-bold">${formatMoney(paidAmount)}</td>
                    <td></td>
                </tr>
            `;

            orders.forEach(function (order, index) {
                const statusClass = getStatusClass(order.status);
                const customerAvatar = String(order.customer_name ?? 'K').charAt(0).toUpperCase();
                const safeDetailId = 'order-detail-' + makeSafeId(order.id ?? order.code ?? index);
                const safeRowId = 'order-row-' + makeSafeId(order.id ?? order.code ?? index);
                const orderItems = normalizeOrderItems(order);

                html += `
                    <tr id="${safeRowId}" class="kiot-order-row" onclick="toggleOrderDetail('${safeDetailId}', '${safeRowId}')">
                        <td class="text-center">
                          <input type="checkbox" class="order-row-check" value="${order.id ?? ''}" onclick="event.stopPropagation()">
                        </td>

                        <td class="text-center star">☆</td>

                        <td class="code-col">
                            ${escapeHtml(order.code ?? '')}
                        </td>

                        <td>
                            <div class="customer-name-cell">
                                <div class="customer-avatar">
                                    ${escapeHtml(customerAvatar)}
                                </div>

                                <div style="min-width: 0;">
                                    <div class="customer-title">
                                        ${escapeHtml(order.customer_name ?? 'Khách lẻ')}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>${escapeHtml(order.order_date ?? '')}</td>

                        <td>${escapeHtml(order.user_name ?? '')}</td>

                        <td class="text-right font-semibold">
                            ${escapeHtml(order.total_amount ?? '0')}
                        </td>

                        <td class="text-right">
                            ${escapeHtml(order.paid_amount ?? order.total_amount ?? '0')}
                        </td>

                        <td class="text-center">
                            <span class="status-badge ${statusClass}">
                                ${escapeHtml(order.status_text ?? 'Đang xử lý')}
                            </span>
                        </td>
                    </tr>

                    <tr id="${safeDetailId}" class="kiot-order-detail-row hidden">
                        <td colspan="9">
                            <div class="order-detail-box">
                                <div class="order-detail-tabs">
                                    <button type="button" class="active" onclick="event.stopPropagation(); switchOrderDetailTab(this, 'info')">Thông tin</button>
                                    <button type="button" onclick="event.stopPropagation(); switchOrderDetailTab(this, 'payment')">Lịch sử thanh toán</button>
                                </div>

                               <div class="order-detail-body order-pane" data-pane="info">
                                    <div class="order-detail-heading">
                                        <div class="order-title-line">
                                            <h2>${escapeHtml(order.customer_name ?? 'Khách lẻ')}</h2>
                                            <span class="open-icon">↗</span>
                                            <span class="order-code-text">${escapeHtml(order.code ?? '')}</span>
                                            <span class="status-badge ${statusClass}">
                                                ${escapeHtml(order.status_text ?? 'Đang xử lý')}
                                            </span>
                                        </div>

                                        <div class="branch-text">
                                            Chi nhánh trung tâm
                                        </div>
                                    </div>

                                    <div class="order-meta-grid">
                                        <div class="order-meta-item">
                                            <label>Người tạo:</label>
                                            <span>${escapeHtml(order.user_name ?? 'admin apple')}</span>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Người bán:</label>
                                            <select onclick="event.stopPropagation()">
                                                <option>${escapeHtml(order.seller_name ?? order.user_name ?? 'admin apple')}</option>
                                            </select>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Ngày bán:</label>
                                            <div class="order-date-box">
                                                ${escapeHtml(order.order_date ?? '')}
                                                <span>📅</span>
                                                <span>🕘</span>
                                            </div>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Kênh bán:</label>
                                            <select onclick="event.stopPropagation()">
                                                <option>${escapeHtml(order.sale_type ?? 'Bán trực tiếp')}</option>
                                            </select>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Bảng giá:</label>
                                            <span>Bảng giá chung</span>
                                        </div>
                                    </div>

                                    <div class="order-items-table-wrap">
                                        <table class="order-items-table">
                                            <colgroup>
                                                <col style="width: 140px;">
                                                <col style="width: 285px;">
                                                <col style="width: 115px;">
                                                <col style="width: 155px;">
                                                <col style="width: 135px;">
                                                <col style="width: 155px;">
                                                <col style="width: 175px;">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th>Mã hàng</th>
                                                    <th>Tên hàng</th>
                                                    <th class="text-right">Số lượng</th>
                                                    <th class="text-right">Đơn giá</th>
                                                    <th class="text-right">Giảm giá</th>
                                                    <th class="text-right">Giá bán</th>
                                                    <th class="text-right">Thành tiền</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                ${renderOrderItems(orderItems)}
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="order-bottom-grid">
                                        <textarea onclick="event.stopPropagation()" placeholder="Ghi chú...">${escapeHtml(order.note ?? '')}</textarea>

                                        <div class="order-total-box">
                                            <div>
                                                <span>Tổng tiền hàng</span>
                                                <strong>${escapeHtml(order.total_amount ?? '0')}</strong>
                                            </div>

                                            <div>
                                                <span>Giảm giá hóa đơn</span>
                                                <strong>${escapeHtml(order.discount_amount ?? '0')}</strong>
                                            </div>

                                            <div>
                                                <span>Khách cần trả</span>
                                                <strong>${escapeHtml(order.total_amount ?? '0')}</strong>
                                            </div>

                                            <div class="paid">
                                                <span>Khách đã trả</span>
                                                <strong>${escapeHtml(order.paid_amount ?? order.total_amount ?? '0')}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                             <div class="order-detail-body order-pane" data-pane="payment" style="display:none;">
                                      ${renderOrderPayments(order)}
                                  </div>

                                  <div class="order-detail-footer">
                                    <div class="order-footer-left">
                                        <button type="button" onclick="event.stopPropagation(); cancelOrder('${order.id}', '${order.code ?? ''}')">🗑 Hủy</button>
                                      <button type="button" onclick="event.stopPropagation(); window.open('/admin/sales?copy_id=' + encodeURIComponent('${order.id}'), '_blank')">📋 Sao chép</button>
                                        <button type="button" onclick="event.stopPropagation(); exportOrderDetail('${order.id}', '${safeDetailId}')">📄 Xuất file</button>
                                    </div>
                                    <div class="order-footer-right">
                                        <a href="/admin/sales?order_id=${encodeURIComponent(order.id)}"
                                           class="primary order-edit-link"
                                           onclick="event.stopPropagation()">
                                            ✎ Chỉnh sửa
                                        </a>
                                        <button type="button" onclick="event.stopPropagation(); saveOrder('${safeDetailId}', '${order.id}', '${order.code ?? ''}')">💾 Lưu</button>
                                     <button type="button" onclick="event.stopPropagation(); window.open('/admin/sales?return_id=' + encodeURIComponent('${order.id}'), '_blank')">↩ Trả hàng</button>
                                        <button type="button" onclick="event.stopPropagation(); printOrder('${order.id}', '${safeDetailId}')">🖨 In</button>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

      function switchOrderDetailTab(btn, tab) {
            const box = btn.closest('.order-detail-box');
            if (!box) return;
            box.querySelectorAll('.order-detail-tabs button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            box.querySelectorAll('.order-pane').forEach(function (p) {
                p.style.display = (p.getAttribute('data-pane') === tab) ? '' : 'none';
            });
        }

        function renderOrderPayments(order) {
            function toNum(v) { return Number(String(v == null ? '' : v).replace(/[^\d]/g, '')) || 0; }
            const paid = toNum(order.paid_amount ?? order.customer_need_pay ?? order.total_amount);
            if (!paid) {
                return '<div style="text-align:center;color:#94a3b8;padding:32px;font-size:14px;line-height:1.8;">📭<br>Không tìm thấy lịch sử thanh toán nào phù hợp</div>';
            }
            const method = order.payment_method ? escapeHtml(order.payment_method) : 'Tiền mặt';
            const statusTxt = (order.status === 'completed') ? 'Đã thanh toán' : escapeHtml(order.status_text || '');
            const code = 'TT' + (order.code ? String(order.code).replace(/[^0-9A-Za-z]/g, '') : '');
            const value = escapeHtml(order.paid_amount ?? order.total_amount ?? '0');
            return '<div class="order-items-table-wrap"><table class="order-items-table"><thead><tr>'
                + '<th>Mã phiếu</th><th>Thời gian</th><th>Người tạo</th><th class="text-right">Giá trị phiếu</th><th>Phương thức</th><th>Trạng thái</th><th class="text-right">Tiền thu/chi</th>'
                + '</tr></thead><tbody><tr>'
                + '<td>' + escapeHtml(code) + '</td>'
                + '<td>' + escapeHtml(order.order_date ?? '') + '</td>'
                + '<td>' + escapeHtml(order.user_name ?? '') + '</td>'
                + '<td class="text-right">' + value + '</td>'
                + '<td>' + method + '</td>'
                + '<td>' + statusTxt + '</td>'
                + '<td class="text-right">' + value + '</td>'
                + '</tr></tbody></table></div>';
        }

        function toggleOrderDetail(detailId, rowId) {
            const detailRow = document.getElementById(detailId);
            const clickedRow = document.getElementById(rowId);

            if (!detailRow || !clickedRow) {
                return;
            }

            const isOpening = detailRow.classList.contains('hidden');

            document.querySelectorAll('.kiot-order-detail-row').forEach(function (row) {
                row.classList.add('hidden');
            });

            document.querySelectorAll('.kiot-order-row').forEach(function (row) {
                row.classList.remove('active');
            });

            if (isOpening) {
                detailRow.classList.remove('hidden');
                clickedRow.classList.add('active');
            }
        }

        function normalizeOrderItems(order) {
            if (Array.isArray(order.items)) {
                return order.items;
            }

            if (Array.isArray(order.order_items)) {
                return order.order_items;
            }

            if (Array.isArray(order.products)) {
                return order.products;
            }

            return [];
        }

        function renderOrderItems(items) {
            if (!items || items.length === 0) {
                return `
                    <tr>
                        <td colspan="7" class="order-item-empty">
                            Chưa có dữ liệu chi tiết sản phẩm từ API.
                        </td>
                    </tr>
                `;
            }

            return items.map(function (item) {
                const productCode = item.product_code ?? item.code ?? item.sku ?? '---';
                const productName = item.product_name ?? item.name ?? item.product?.name ?? 'Sản phẩm';
                const quantity = item.quantity ?? item.qty ?? 1;
                const unitPrice = item.selling_price ?? item.unit_price ?? item.price ?? 0;
                const discount = item.discount ?? item.discount_amount ?? 0;
                const salePrice = item.sale_price ?? item.selling_price ?? item.unit_price ?? item.price ?? 0;
                const total = item.total_price ?? item.total ?? moneyToNumber(salePrice) * Number(quantity || 0);

                return `
                    <tr>
                        <td>${escapeHtml(productCode)}</td>
                        <td>${escapeHtml(productName)}</td>
                        <td class="text-right">${escapeHtml(quantity)}</td>
                        <td class="text-right">${escapeHtml(formatValueAsMoney(unitPrice))}</td>
                        <td class="text-right">${escapeHtml(formatValueAsMoney(discount))}</td>
                        <td class="text-right">${escapeHtml(formatValueAsMoney(salePrice))}</td>
                        <td class="text-right font-bold">${escapeHtml(formatValueAsMoney(total))}</td>
                    </tr>
                `;
            }).join('');
        }

        function makeSafeId(value) {
            return String(value ?? '')
                .replaceAll(' ', '-')
                .replace(/[^a-zA-Z0-9_-]/g, '');
        }

        function formatValueAsMoney(value) {
            if (typeof value === 'number') {
                return formatMoney(value);
            }

            const valueString = String(value ?? '0');

            if (valueString.includes('.') || valueString.includes(',')) {
                return valueString;
            }

            return formatMoney(Number(valueString) || 0);
        }

        function updateOrdersTotal(total) {
            const totalElement = document.getElementById('ordersTotalText');

            if (totalElement) {
                totalElement.innerText = total;
            }
        }

        function getStatusClass(status) {
            if (status === 'completed') {
                return 'green';
            }

            if (status === 'cancelled') {
                return 'red';
            }

            return 'yellow';
        }

        function moneyToNumber(value) {
            return Number(String(value ?? '0').replaceAll('.', '').replaceAll(',', '')) || 0;
        }

        function formatMoney(number) {
            return new Intl.NumberFormat('vi-VN').format(number);
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }
    </script>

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

<script>
        function orderBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function orderHeaderCheck() {
            return document.querySelector('.kiot-table thead input[type="checkbox"]');
        }
        function orderGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.order-row-check'));
        }
        function orderUpdateBulkBar() {
            const checks = orderGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('orderBulkBar');
            const count = document.getElementById('orderSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = orderHeaderCheck();
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('order-row-check')) {
                orderUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = orderHeaderCheck();
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    orderGetChecks().forEach(function (c) { c.checked = all.checked; });
                    orderUpdateBulkBar();
                });
            }
        });
        async function orderBulkDelete() {
            const ids = orderGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; }).filter(function (v) { return v; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' đơn hàng đã chọn? Tồn kho sẽ được cộng lại. Hành động này không thể hoàn tác.', { title: 'Xóa đơn hàng', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('{{ route("admin.orders.bulk-destroy") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: ids })
                });
                const result = await res.json().catch(function () { return {}; });
                if (!res.ok || !result.success) {
                    orderBulkToast(result.message || 'Không thể xóa đơn hàng.', true);
                    return;
                }
                orderBulkToast(result.message || 'Đã xóa đơn hàng.');
                const all = orderHeaderCheck();
                if (all) all.checked = false;
                if (typeof loadOrdersFromApi === 'function') { await loadOrdersFromApi(); }
                orderUpdateBulkBar();
            } catch (e) {
                orderBulkToast('Có lỗi khi xóa.', true);
            }
        }
    </script>
@endsection
 
