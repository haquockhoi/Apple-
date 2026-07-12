@extends('layouts.admin')

@section('title', 'Tổng quan | Apple Admin')
@section('page-title', 'Tổng quan')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/dashboard/index-style-1.css') }}?v=1">

<div class="kvdb">
    <div class="kvdb-grid">
        <main>
            <section class="kvdb-card kvdb-pad" style="margin-bottom:14px">
                <h2 class="kvdb-title">Kết quả bán hàng hôm nay</h2>
                <div class="kvdb-summary">
                    <div class="kvdb-stat">
                        <div class="kvdb-label">Doanh thu</div>
                        <div class="kvdb-value" id="sumRevenue">0</div>
                    </div>
                    <div class="kvdb-stat">
                        <div class="kvdb-label">Đơn hoàn thành</div>
                        <div class="kvdb-value" id="sumOrders">0</div>
                        <div class="kvdb-note">Hôm nay</div>
                    </div>
                    <div class="kvdb-stat">
                        <div class="kvdb-label">Doanh thu thuần</div>
                        <div class="kvdb-value" id="sumNet">0</div>
                        <div class="kvdb-note" id="sumCompare">0% so với hôm qua</div>
                    </div>
                </div>
            </section>

            <section class="kvdb-card kvdb-pad" style="margin-bottom:14px">
                <div class="kvdb-head">
                    <div style="display:flex;align-items:center;gap:9px">
                        <h2 class="kvdb-title">Doanh thu thuần</h2>
                        <span class="kvdb-number" id="chartTotal">0</span>
                    </div>
                    <select class="kvdb-select" id="mainPeriod">
                        <option value="today">Hôm nay</option>
                        <option value="yesterday">Hôm qua</option>
                        <option value="7days">7 ngày qua</option>
                        <option value="this_month" selected>Tháng này</option>
                        <option value="last_month">Tháng trước</option>
                    </select>
                </div>
                <div class="kvdb-tabs">
                    <button class="kvdb-tab active" data-group="day">Theo ngày</button>
                    <button class="kvdb-tab" data-group="hour">Theo giờ</button>
                    <button class="kvdb-tab" data-group="weekday">Theo thứ</button>
                </div>
                <div class="kvdb-main-chart">
                    <canvas id="salesChart"></canvas>
                    <div class="kvdb-empty" id="salesEmpty">Chưa có dữ liệu bán hàng trong thời gian đã chọn</div>
                </div>
            </section>

            <div class="kvdb-two">
                <section class="kvdb-card kvdb-pad">
                    <div class="kvdb-head">
                        <h2 class="kvdb-title">Top 10 hàng bán chạy</h2>
                        <div style="display:flex;gap:7px;flex-wrap:wrap">
                            <select class="kvdb-select" id="productMetric">
                                <option value="revenue">Theo doanh thu thuần</option>
                                <option value="quantity">Theo số lượng</option>
                            </select>
                            <select class="kvdb-select" id="productPeriod">
                                <option value="today">Hôm nay</option>
                                <option value="yesterday">Hôm qua</option>
                                <option value="7days">7 ngày qua</option>
                                <option value="this_month" selected>Tháng này</option>
                                <option value="last_month">Tháng trước</option>
                            </select>
                        </div>
                    </div>
                    <div class="kvdb-mini">
                        <canvas id="productChart"></canvas>
                        <div class="kvdb-empty" id="productEmpty">Chưa có dữ liệu bán hàng trong thời gian đã chọn</div>
                    </div>
                </section>

                <section class="kvdb-card kvdb-pad">
                    <div class="kvdb-head">
                        <h2 class="kvdb-title">Top 10 khách mua nhiều nhất</h2>
                        <select class="kvdb-select" id="customerPeriod">
                            <option value="today">Hôm nay</option>
                            <option value="yesterday">Hôm qua</option>
                            <option value="7days">7 ngày qua</option>
                            <option value="this_month" selected>Tháng này</option>
                            <option value="last_month">Tháng trước</option>
                        </select>
                    </div>
                    <div class="kvdb-mini">
                        <canvas id="customerChart"></canvas>
                        <div class="kvdb-empty" id="customerEmpty">Chưa có dữ liệu khách hàng trong thời gian đã chọn</div>
                    </div>
                </section>
            </div>

            <section class="kvdb-card kvdb-pad" style="margin-top:14px">
                <h2 class="kvdb-title">Tình hình cửa hàng</h2>
                <div class="kvdb-store">
                    <div><span class="kvdb-label">Sản phẩm đang bán</span><strong id="storeProducts">0</strong></div>
                    <div><span class="kvdb-label">Sản phẩm tồn kho</span><strong id="storeStock">0</strong></div>
                    <div><span class="kvdb-label">Sản phẩm sắp hết</span><strong id="storeLow">0</strong></div>
                    <div><span class="kvdb-label">Tổng khách hàng</span><strong id="storeCustomers">0</strong></div>
                </div>
            </section>
        </main>

        <aside class="kvdb-card kvdb-side">
            <div class="kvdb-side-head"><h2 class="kvdb-title">Hoạt động gần đây</h2></div>
            <div class="kvdb-activity" id="activityList"></div>
        </aside>
    </div>
</div>


<div class="kvdb-tooltip" id="dashboardChartTooltip"></div>

<div class="kvdb-load" id="dashboardLoading"><div class="kvdb-spin"></div></div>

<script
    src="{{ asset('assets/admin/dashboard/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.dashboard.data')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

<script src="{{ asset('assets/admin/dashboard/index-script-1.js') }}?v=1"></script>

@endsection
