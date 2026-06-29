@extends('layouts.admin')

@section('title', 'Sổ quỹ')

@section('content')
<style>
:root{
    --cf-blue:#0d75ed;
    --cf-border:#d9e1ea;
    --cf-text:#172033;
    --cf-muted:#667085;
    --cf-bg:#f2f5f9;
}
.cf-page{background:var(--cf-bg);min-height:calc(100vh - 118px);padding:12px 18px 18px;font-family:Arial,sans-serif;color:var(--cf-text)}
.cf-title{font-size:24px;font-weight:700;margin:0 0 12px}
.cf-layout{display:grid;grid-template-columns:224px minmax(0,1fr);gap:12px}
.cf-sidebar{background:#fff;border-radius:10px;padding:14px 12px;height:calc(100vh - 170px);overflow:auto;box-shadow:0 1px 2px rgba(16,24,40,.05)}
.cf-main{min-width:0}
.cf-section{padding-bottom:13px;margin-bottom:13px;border-bottom:1px solid #edf0f4}
.cf-section:last-child{border-bottom:0}
.cf-label{font-size:14px;font-weight:700;margin-bottom:8px;display:block}
.cf-radio,.cf-check{display:flex;align-items:center;gap:8px;margin:8px 0;font-size:14px}
.cf-radio input,.cf-check input{width:16px;height:16px;accent-color:var(--cf-blue)}
.cf-time-row{display:flex;align-items:center;gap:8px;margin:8px 0}
.cf-time-btn,.cf-input,.cf-select{width:100%;height:36px;border:1px solid var(--cf-border);border-radius:7px;background:#fff;padding:0 10px;font-size:14px;box-sizing:border-box}
.cf-time-btn{display:flex;align-items:center;justify-content:space-between;cursor:pointer}
.cf-pills{display:flex;gap:7px;flex-wrap:wrap}
.cf-pill{border:1px solid var(--cf-border);border-radius:18px;background:#fff;padding:7px 13px;cursor:pointer}
.cf-pill.active{background:var(--cf-blue);color:#fff;border-color:var(--cf-blue)}
.cf-toolbar{display:flex;gap:10px;align-items:center;margin-bottom:10px}
.cf-search-wrap{position:relative;flex:1;max-width:430px}
.cf-search-wrap .cf-search-icon{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#667085;display:flex;pointer-events:none}
.cf-search{padding-left:36px}
.cf-toolbar-actions{margin-left:auto;display:flex;gap:8px;align-items:center}
.cf-icon{width:16px;height:16px;display:inline-block;flex:0 0 auto;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.cf-icon.star{width:17px;height:17px;color:#7d8b9b}
.cf-btn{height:36px;border:1px solid var(--cf-border);background:#fff;border-radius:7px;padding:0 13px;cursor:pointer;font-weight:600;display:inline-flex;align-items:center;justify-content:center;gap:6px}
.cf-btn.primary{border-color:var(--cf-blue);color:var(--cf-blue)}
.cf-btn.solid{background:var(--cf-blue);border-color:var(--cf-blue);color:#fff}
.cf-summary{display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border-radius:10px;margin-bottom:10px;padding:14px 16px;box-shadow:0 1px 2px rgba(16,24,40,.05)}
.cf-summary-item{text-align:right}
.cf-summary-item span{display:block;color:#667085;font-size:13px;margin-bottom:6px}
.cf-summary-item strong{font-size:17px}
.cf-summary-item.receipt strong{color:#0d75ed}
.cf-summary-item.payment strong{color:#ef2b2d}
.cf-summary-item.balance strong{color:#059c3f}
.cf-card{background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 1px 2px rgba(16,24,40,.05)}
.cf-table-wrap{overflow:auto;max-height:calc(100vh - 350px)}
.cf-table{width:100%;border-collapse:collapse;min-width:980px;font-size:14px}
.cf-table thead{position:sticky;top:0;z-index:3;background:#dfeefd}
.cf-table th,.cf-table td{padding:11px 10px;border-bottom:1px solid #edf0f4;text-align:left;white-space:nowrap}
.cf-table th:last-child,.cf-table td:last-child{text-align:right}
.cf-table tbody tr:hover{background:#f8fafc}
.cf-code{color:#0d75ed;font-weight:600;cursor:pointer}
.cf-value.payment{color:#111}
.cf-value.receipt{color:#111}
.cf-empty{text-align:center!important;color:#667085;padding:60px!important}
.cf-pagination{display:flex;align-items:center;gap:10px;padding:10px 12px;border-top:1px solid #edf0f4;font-size:13px}
.cf-pagination .spacer{flex:1}
.cf-page-btn{width:32px;height:30px;border:1px solid var(--cf-border);background:#fff;border-radius:6px;cursor:pointer}
.cf-page-btn:disabled{opacity:.4;cursor:not-allowed}
.cf-pop{position:fixed;z-index:5000;background:#fff;border-radius:10px;box-shadow:0 16px 42px rgba(16,24,40,.24);display:none}
.cf-pop.show{display:block}
.cf-preset-pop{width:630px;padding:18px}
.cf-preset-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:18px}
.cf-preset-grid h4{margin:0 0 8px;font-size:14px}
.cf-preset-grid button{display:block;margin:7px 0;border:1px solid var(--cf-border);border-radius:18px;background:#fff;padding:7px 12px;cursor:pointer}
.cf-preset-grid button.active{background:var(--cf-blue);color:#fff;border-color:var(--cf-blue)}
.cf-range-pop{width:530px;padding:14px}
.cf-range-head{font-size:14px;margin-bottom:12px}
.cf-cal-wrap{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.cf-cal-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.cf-cal-head button{width:28px;height:28px;border:1px solid var(--cf-border);background:#fff;border-radius:6px;cursor:pointer}
.cf-week,.cf-days{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;text-align:center}
.cf-week span{font-size:12px;color:#94a3b8;padding:5px 0}
.cf-day{width:31px;height:31px;border:0;background:#fff;border-radius:50%;cursor:pointer}
.cf-day.muted{color:#b9c2cc}
.cf-day.selected{background:var(--cf-blue);color:#fff}
.cf-day.range{background:#dbeafe}
.cf-range-actions{display:flex;align-items:center;justify-content:space-between;border-top:1px solid #edf0f4;margin:12px -14px -14px;padding:12px 14px}
.cf-range-actions-right{display:flex;gap:8px}
.cf-overlay{position:fixed;inset:0;background:rgba(255,255,255,.62);z-index:9000;display:none;align-items:center;justify-content:center}
.cf-overlay.show{display:flex}
.cf-spinner{width:48px;height:48px;border:5px solid #d8e7fb;border-top-color:var(--cf-blue);border-radius:50%;animation:cfSpin .8s linear infinite}
@keyframes cfSpin{to{transform:rotate(360deg)}}
.cf-modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:8000;display:none;align-items:center;justify-content:center;padding:20px}
.cf-modal-backdrop.show{display:flex}
.cf-modal{width:820px;max-width:100%;background:#fff;border-radius:10px;box-shadow:0 20px 60px rgba(0,0,0,.3);overflow:hidden}
.cf-modal.small{width:570px}
.cf-modal-head{display:flex;justify-content:space-between;align-items:center;padding:18px 20px;font-weight:700;font-size:18px}
.cf-close{border:0;background:none;font-size:24px;cursor:pointer}
.cf-modal-body{padding:0 20px 16px}
.cf-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px}
.cf-field label{display:block;font-size:13px;margin-bottom:5px}
.cf-field.full{grid-column:1/-1}
.cf-textarea{height:64px;padding-top:9px;resize:vertical}
.cf-inline-link{float:right;color:var(--cf-blue);cursor:pointer;font-size:12px}
.cf-modal-actions{display:flex;justify-content:flex-end;gap:8px;border-top:1px solid #edf0f4;padding:14px 20px}
.cf-party-box{position:relative}
.cf-party-results{position:absolute;left:0;right:0;top:38px;background:#fff;border:1px solid var(--cf-border);border-radius:7px;box-shadow:0 12px 30px rgba(16,24,40,.18);max-height:220px;overflow:auto;display:none;z-index:20}
.cf-party-results.show{display:block}
.cf-party-item{padding:9px 10px;cursor:pointer}
.cf-party-item:hover{background:#f1f5f9}
.cf-party-item small{display:block;color:#667085;margin-top:3px}
.cf-toast{position:fixed;right:20px;bottom:20px;z-index:10000;background:#111827;color:#fff;padding:12px 16px;border-radius:8px;display:none}
.cf-toast.show{display:block}

/* Bộ chọn ngày giờ riêng, không dùng giao diện mặc định của trình duyệt */
.cf-datetime-wrap{position:relative}
.cf-datetime-display{padding-right:78px;cursor:default;background:#fff}
.cf-datetime-actions{position:absolute;right:4px;top:4px;display:flex;align-items:center;gap:2px}
.cf-datetime-icon-btn{width:30px;height:28px;border:0;background:transparent;border-radius:5px;color:#475467;display:flex;align-items:center;justify-content:center;cursor:pointer}
.cf-datetime-icon-btn:hover,.cf-datetime-icon-btn.active{background:#eef6ff;color:var(--cf-blue)}
.cf-form-pop{position:fixed;z-index:8800;background:#fff;border:1px solid #e4e7ec;border-radius:9px;box-shadow:0 14px 38px rgba(16,24,40,.22);display:none}
.cf-form-pop.show{display:block}
.cf-form-date-pop{width:320px;padding:12px}
.cf-form-date-head{display:grid;grid-template-columns:30px 1fr 30px;align-items:center;gap:6px;margin-bottom:8px}
.cf-form-date-head strong{text-align:center;font-size:14px}
.cf-form-date-head button{width:30px;height:30px;border:1px solid var(--cf-border);background:#fff;border-radius:6px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#475467}
.cf-form-date-head button:hover{border-color:var(--cf-blue);color:var(--cf-blue)}
.cf-form-week,.cf-form-days{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;text-align:center}
.cf-form-week span{font-size:12px;color:#98a2b3;padding:5px 0}
.cf-form-day{height:34px;border:0;background:#fff;border-radius:50%;cursor:pointer;font-size:13px;color:#101828}
.cf-form-day:hover{background:#eef6ff;color:var(--cf-blue)}
.cf-form-day.muted{color:#c2c8d0}
.cf-form-day.today{font-weight:700;color:var(--cf-blue)}
.cf-form-day.selected{background:var(--cf-blue);color:#fff;font-weight:700}
.cf-form-date-footer{border-top:1px solid #edf0f4;margin:10px -12px -12px;padding:10px 12px;display:flex;justify-content:flex-start}
.cf-form-date-footer button{border:0;background:transparent;color:var(--cf-blue);font-weight:600;cursor:pointer;padding:4px}
.cf-form-time-pop{width:168px;max-height:260px;overflow:auto;padding:6px}
.cf-form-time-item{width:100%;height:34px;border:0;background:#fff;border-radius:6px;text-align:left;padding:0 12px;cursor:pointer;color:#101828}
.cf-form-time-item:hover{background:#eef6ff;color:var(--cf-blue)}
.cf-form-time-item.selected{background:#e7f2ff;color:var(--cf-blue);font-weight:700}
.cf-close{display:flex;align-items:center;justify-content:center;width:32px;height:32px;border:0;background:transparent;border-radius:6px;color:#475467;cursor:pointer}
.cf-close:hover{background:#f2f4f7;color:#101828}
.cf-icon-only{display:inline-flex;align-items:center;justify-content:center;color:#667085}

@media(max-width:1100px){.cf-layout{grid-template-columns:210px minmax(0,1fr)}.cf-summary{grid-template-columns:repeat(2,1fr);gap:14px}}
</style>

<div class="cf-page">
    <h1 class="cf-title">Sổ quỹ tiền mặt</h1>

    <div class="cf-layout">
        <aside class="cf-sidebar">
            <div class="cf-section">
                <span class="cf-label">Quỹ tiền</span>
                <label class="cf-radio"><input type="radio" name="cf_fund" value="cash" checked> Tiền mặt</label>
                <label class="cf-radio"><input type="radio" name="cf_fund" value="bank"> Ngân hàng</label>
                <label class="cf-radio"><input type="radio" name="cf_fund" value="ewallet"> Ví điện tử</label>
                <label class="cf-radio"><input type="radio" name="cf_fund" value="all"> Tổng quỹ</label>
            </div>

            <div class="cf-section">
                <span class="cf-label">Thời gian</span>
                <div class="cf-time-row">
                    <input type="radio" name="cf_time_mode" value="preset" checked>
                    <button id="cfPresetBtn" class="cf-time-btn" type="button"><span>Tháng này</span><span class="cf-icon-only"><svg class="cf-icon" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"></path></svg></span></button>
                </div>
                <div class="cf-time-row">
                    <input type="radio" name="cf_time_mode" value="custom">
                    <button id="cfCustomBtn" class="cf-time-btn" type="button"><span>Tùy chỉnh</span><span class="cf-icon-only"><svg class="cf-icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path></svg></span></button>
                </div>
            </div>

            <div class="cf-section">
                <span class="cf-label">Loại chứng từ</span>
                <label class="cf-check"><input class="cf-dir" type="checkbox" value="receipt"> Phiếu thu</label>
                <label class="cf-check"><input class="cf-dir" type="checkbox" value="payment"> Phiếu chi</label>
            </div>

            <div class="cf-section">
                <span class="cf-label">Loại thu chi</span>
                <select id="cfCategory" class="cf-select">
                    <option value="">Chọn loại thu chi</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cf-section">
                <span class="cf-label">Trạng thái</span>
                <label class="cf-check"><input class="cf-status" type="checkbox" value="paid" checked> Đã thanh toán</label>
                <label class="cf-check"><input class="cf-status" type="checkbox" value="cancelled"> Đã hủy</label>
            </div>

            <div class="cf-section">
                <span class="cf-label">Hạch toán kết quả kinh doanh</span>
                <div class="cf-pills">
                    <button class="cf-pill active" data-accounting="all" type="button">Tất cả</button>
                    <button class="cf-pill" data-accounting="yes" type="button">Có</button>
                    <button class="cf-pill" data-accounting="no" type="button">Không</button>
                </div>
            </div>

            <div class="cf-section">
                <span class="cf-label">Người tạo</span>
                <select id="cfCreator" class="cf-select">
                    <option value="">Chọn người tạo</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cf-section">
                <span class="cf-label">Nhân viên</span>
                <select id="cfEmployee" class="cf-select">
                    <option value="">Chọn nhân viên</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->fullname ?: $employee->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cf-section">
                <span class="cf-label">Người nộp/nhận</span>
                <select id="cfPartyType" class="cf-select">
                    <option value="all">Tất cả</option>
                    <option value="customer">Khách hàng</option>
                    <option value="supplier">Nhà cung cấp</option>
                    <option value="employee">Nhân viên</option>
                    <option value="other">Khác</option>
                </select>
                <input id="cfPartyKeyword" class="cf-input" style="margin-top:8px" placeholder="Tên, mã người nộp/nhận">
                <input id="cfPartyPhone" class="cf-input" style="margin-top:8px" placeholder="Số điện thoại">
            </div>

            <div class="cf-section">
                <span class="cf-label">Công nợ đối tác</span>
                <label class="cf-check"><input class="cf-debt" type="checkbox" value="counted" checked> Tính vào công nợ</label>
                <label class="cf-check"><input class="cf-debt" type="checkbox" value="not_counted" checked> Không tính vào công nợ</label>
                <label class="cf-check"><input class="cf-debt" type="checkbox" value="no_debt" checked> Không có công nợ</label>
            </div>
        </aside>

        <main class="cf-main">
            <div class="cf-toolbar">
                <div class="cf-search-wrap">
                    <span class="cf-search-icon" aria-hidden="true">
                        <svg class="cf-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    </span>
                    <input id="cfSearch" class="cf-input cf-search" placeholder="Theo mã phiếu">
                </div>
                <div class="cf-toolbar-actions">
                    <button id="cfReceiptBtn" class="cf-btn primary" type="button">
                        <svg class="cf-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg>
                        <span>Phiếu thu</span>
                    </button>
                    <button id="cfPaymentBtn" class="cf-btn primary" type="button">
                        <svg class="cf-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg>
                        <span>Phiếu chi</span>
                    </button>
                    <button id="cfExportBtn" class="cf-btn" type="button">
                        <svg class="cf-icon" viewBox="0 0 24 24"><path d="M12 3v12"></path><path d="m7 10 5 5 5-5"></path><path d="M5 21h14"></path></svg>
                        <span>Xuất file</span>
                    </button>
                </div>
            </div>

            <div class="cf-summary">
                <div class="cf-summary-item"><span>Quỹ đầu kỳ</span><strong id="cfOpening">0</strong></div>
                <div class="cf-summary-item receipt"><span>Tổng thu</span><strong id="cfReceipt">0</strong></div>
                <div class="cf-summary-item payment"><span>Tổng chi</span><strong id="cfPayment">0</strong></div>
                <div class="cf-summary-item balance"><span>Tồn quỹ</span><strong id="cfBalance">0</strong></div>
            </div>

            <div class="cf-card">
                <div class="cf-table-wrap">
                    <table class="cf-table">
                        <thead>
                            <tr>
                                <th style="width:36px"><input id="cfCheckAll" type="checkbox"></th>
                                <th style="width:36px"><svg class="cf-icon star" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.5 14 3 9.6l6.2-.9L12 3z"></path></svg></th>
                                <th>Mã phiếu</th>
                                <th>Thời gian</th>
                                <th>Loại thu chi</th>
                                <th>Người nộp/nhận</th>
                                <th>Giá trị</th>
                            </tr>
                        </thead>
                        <tbody id="cfTableBody"></tbody>
                    </table>
                </div>
                <div class="cf-pagination">
                    <span>Hiển thị</span>
                    <select id="cfPerPage" class="cf-select" style="width:78px;height:31px">
                        <option>15</option><option>30</option><option>50</option><option>100</option>
                    </select>
                    <button id="cfPrev" class="cf-page-btn" type="button" aria-label="Trang trước"><svg class="cf-icon" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg></button>
                    <span id="cfPageLabel">1</span>
                    <button id="cfNext" class="cf-page-btn" type="button" aria-label="Trang sau"><svg class="cf-icon" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"></path></svg></button>
                    <span class="spacer"></span>
                    <span id="cfCountLabel">0 phiếu thu chi</span>
                </div>
            </div>
        </main>
    </div>
</div>

<div id="cfPresetPop" class="cf-pop cf-preset-pop">
    <div class="cf-preset-grid">
        <div><h4>Theo ngày</h4><button data-preset="today">Hôm nay</button><button data-preset="yesterday">Hôm qua</button></div>
        <div><h4>Theo tuần</h4><button data-preset="this_week">Tuần này</button><button data-preset="last_week">Tuần trước</button><button data-preset="last_7_days">7 ngày qua</button></div>
        <div><h4>Theo tháng</h4><button data-preset="this_month" class="active">Tháng này</button><button data-preset="last_month">Tháng trước</button><button data-preset="last_30_days">30 ngày qua</button></div>
        <div><h4>Theo quý</h4><button data-preset="this_quarter">Quý này</button><button data-preset="last_quarter">Quý trước</button></div>
        <div><h4>Theo năm</h4><button data-preset="this_year">Năm nay</button><button data-preset="last_year">Năm trước</button><button data-preset="all">Toàn thời gian</button></div>
    </div>
</div>

<div id="cfRangePop" class="cf-pop cf-range-pop">
    <div id="cfRangeHead" class="cf-range-head"></div>
    <div class="cf-cal-wrap">
        <div>
            <div class="cf-cal-head"><button type="button" data-prev aria-label="Tháng trước"><svg class="cf-icon" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg></button><strong id="cfCalTitle1"></strong><span></span></div>
            <div class="cf-week"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>
            <div id="cfCalDays1" class="cf-days"></div>
        </div>
        <div>
            <div class="cf-cal-head"><span></span><strong id="cfCalTitle2"></strong><button type="button" data-next aria-label="Tháng sau"><svg class="cf-icon" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"></path></svg></button></div>
            <div class="cf-week"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>
            <div id="cfCalDays2" class="cf-days"></div>
        </div>
    </div>
    <div class="cf-range-actions">
        <button id="cfTodayBtn" class="cf-btn" type="button">Hôm nay</button>
        <div class="cf-range-actions-right">
            <button id="cfRangeCancel" class="cf-btn" type="button">Bỏ qua</button>
            <button id="cfRangeApply" class="cf-btn solid" type="button">Áp dụng</button>
        </div>
    </div>
</div>

<div id="cfFormBackdrop" class="cf-modal-backdrop">
    <div class="cf-modal">
        <div class="cf-modal-head">
            <span id="cfFormTitle">Tạo phiếu thu tiền mặt</span>
            <button class="cf-close" data-close-form type="button" aria-label="Đóng"><svg class="cf-icon" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"></path></svg></button>
        </div>
        <form id="cfForm">
            <div class="cf-modal-body">
                <div class="cf-form-grid">
                    <div class="cf-field">
                        <label>Mã phiếu</label>
                        <input class="cf-input" value="Tự động" disabled>
                    </div>
                    <div class="cf-field">
                        <label>Thời gian</label>
                        <div class="cf-datetime-wrap">
                            <input id="cfOccurredAtDisplay" class="cf-input cf-datetime-display" type="text" readonly required>
                            <input id="cfOccurredAt" name="occurred_at" type="hidden">
                            <div class="cf-datetime-actions">
                                <button id="cfDateBtn" class="cf-datetime-icon-btn" type="button" aria-label="Chọn ngày">
                                    <svg class="cf-icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18"></path></svg>
                                </button>
                                <button id="cfTimeBtn" class="cf-datetime-icon-btn" type="button" aria-label="Chọn giờ">
                                    <svg class="cf-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="cf-field">
                        <label id="cfCategoryLabel">Loại thu</label>
                        <select id="cfFormCategory" name="category_id" class="cf-select" required></select>
                    </div>
                    <div class="cf-field">
                        <label id="cfUserLabel">Người thu</label>
                        <select id="cfFormEmployee" name="employee_id" class="cf-select">
                            <option value="">Không chọn</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->fullname ?: $employee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cf-field">
                        <label id="cfPartyTypeLabel">Đối tượng nộp</label>
                        <select id="cfFormPartyType" name="party_type" class="cf-select">
                            <option value="customer">Khách hàng</option>
                            <option value="supplier">Nhà cung cấp</option>
                            <option value="employee">Nhân viên</option>
                            <option value="other">Khác</option>
                        </select>
                    </div>
                    <div class="cf-field">
                        <label><span id="cfPartyNameLabel">Tên người nộp</span><span id="cfNewPartyLink" class="cf-inline-link">Tạo mới</span></label>
                        <div class="cf-party-box">
                            <input id="cfFormPartySearch" class="cf-input" placeholder="Tìm người nộp">
                            <div id="cfPartyResults" class="cf-party-results"></div>
                        </div>
                    </div>
                    <div class="cf-field">
                        <label>Số tiền</label>
                        <input id="cfAmount" name="amount" type="number" min="1" class="cf-input" required>
                    </div>
                    <div class="cf-field">
                        <label>Quỹ tiền</label>
                        <select id="cfFormFund" name="fund_type" class="cf-select">
                            <option value="cash">Tiền mặt</option>
                            <option value="bank">Ngân hàng</option>
                            <option value="ewallet">Ví điện tử</option>
                        </select>
                    </div>
                    <div class="cf-field full">
                        <label>Ghi chú</label>
                        <textarea id="cfNote" name="note" class="cf-input cf-textarea" placeholder="Nhập ghi chú"></textarea>
                    </div>
                    <div class="cf-field full">
                        <label class="cf-check"><input id="cfAccounting" type="checkbox" checked> Hạch toán kết quả kinh doanh</label>
                    </div>
                </div>
            </div>
            <div class="cf-modal-actions">
                <button class="cf-btn" data-close-form type="button">Bỏ qua</button>
                <button id="cfSavePrint" class="cf-btn" type="button">Lưu & In</button>
                <button id="cfSave" class="cf-btn solid" type="submit">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="cfFormDatePop" class="cf-form-pop cf-form-date-pop">
    <div class="cf-form-date-head">
        <button id="cfFormDatePrev" type="button" aria-label="Tháng trước">
            <svg class="cf-icon" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
        </button>
        <strong id="cfFormDateTitle"></strong>
        <button id="cfFormDateNext" type="button" aria-label="Tháng sau">
            <svg class="cf-icon" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"></path></svg>
        </button>
    </div>
    <div class="cf-form-week"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div>
    <div id="cfFormDateDays" class="cf-form-days"></div>
    <div class="cf-form-date-footer"><button id="cfFormTodayBtn" type="button">Hôm nay</button></div>
</div>

<div id="cfFormTimePop" class="cf-form-pop cf-form-time-pop"></div>

<div id="cfPartyBackdrop" class="cf-modal-backdrop">
    <div class="cf-modal small">
        <div class="cf-modal-head"><span id="cfPartyModalTitle">Tạo người nộp</span><button class="cf-close" data-close-party type="button" aria-label="Đóng"><svg class="cf-icon" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"></path></svg></button></div>
        <form id="cfPartyForm">
            <div class="cf-modal-body">
                <div class="cf-form-grid">
                    <div class="cf-field"><label>Tên người nộp/nhận</label><input id="cfNewPartyName" class="cf-input" required></div>
                    <div class="cf-field"><label>Điện thoại</label><input id="cfNewPartyPhone" class="cf-input"></div>
                    <div class="cf-field full"><label>Địa chỉ</label><input id="cfNewPartyAddress" class="cf-input"></div>
                    <div class="cf-field"><label>Khu vực</label><input id="cfNewPartyProvince" class="cf-input"></div>
                    <div class="cf-field"><label>Phường/Xã</label><input id="cfNewPartyWard" class="cf-input"></div>
                    <div class="cf-field full"><label>Ghi chú</label><textarea id="cfNewPartyNote" class="cf-input cf-textarea"></textarea></div>
                </div>
            </div>
            <div class="cf-modal-actions">
                <button class="cf-btn" data-close-party type="button">Bỏ qua</button>
                <button class="cf-btn solid" type="submit">Lưu</button>
            </div>
        </form>
    </div>
</div>

<div id="cfOverlay" class="cf-overlay"><div class="cf-spinner"></div></div>
<div id="cfToast" class="cf-toast"></div>

<script>
(() => {
    const $ = s => document.querySelector(s);
    const $$ = s => [...document.querySelectorAll(s)];
    const urls = {
        data: @json(route('admin.cash-flow.data')),
        store: @json(route('admin.cash-flow.store')),
        parties: @json(route('admin.cash-flow.parties')),
        storeParty: @json(route('admin.cash-flow.parties.store')),
        export: @json(route('admin.cash-flow.export')),
    };
    const categories = @json($categories);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());

    const state = {
        page: 1,
        perPage: 15,
        preset: 'this_month',
        from: '',
        to: '',
        accounting: 'all',
        currentDirection: 'receipt',
        selectedParty: null,
        calendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
        selectedStart: new Date(),
        selectedEnd: new Date(),
        pickingStart: false,
        timer: null,
        formDateTime: new Date(),
        formCalendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
    };

    const money = value => new Intl.NumberFormat('vi-VN').format(Number(value || 0));
    const ymd = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
    const dmy = d => `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`;
    const esc = value => String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[ch]));
    const iconStar = '<svg class="cf-icon star" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.5 14 3 9.6l6.2-.9L12 3z"></path></svg>';

    function toast(message) {
        const el = $('#cfToast');
        el.textContent = message;
        el.classList.add('show');
        setTimeout(() => el.classList.remove('show'), 2500);
    }

    function setLoading(show) {
        $('#cfOverlay').classList.toggle('show', show);
    }

    function selectedValues(selector) {
        return $$(selector + ':checked').map(input => input.value);
    }

    function params() {
        const p = new URLSearchParams({
            page: state.page,
            per_page: state.perPage,
            fund_type: $('input[name="cf_fund"]:checked').value,
            preset: state.preset,
            accounting: state.accounting,
            search: $('#cfSearch').value.trim(),
            category_id: $('#cfCategory').value,
            creator_id: $('#cfCreator').value,
            employee_id: $('#cfEmployee').value,
            party_type: $('#cfPartyType').value,
            party_keyword: $('#cfPartyKeyword').value.trim(),
            party_phone: $('#cfPartyPhone').value.trim(),
            directions: selectedValues('.cf-dir').join(','),
            statuses: selectedValues('.cf-status').join(','),
            debt_statuses: selectedValues('.cf-debt').join(','),
        });
        if (state.preset === 'custom') {
            p.set('from', state.from);
            p.set('to', state.to);
        }
        return p;
    }

    async function loadData() {
        setLoading(true);
        try {
            const response = await fetch(urls.data + '?' + params().toString(), {
                headers: {'Accept':'application/json'}
            });
            if (!response.ok) throw new Error('Không tải được dữ liệu sổ quỹ.');
            const data = await response.json();
            renderData(data);
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    }

    function renderData(data) {
        $('#cfOpening').textContent = money(data.summary.opening);
        $('#cfReceipt').textContent = money(data.summary.receipt);
        $('#cfPayment').textContent = '-' + money(data.summary.payment);
        $('#cfBalance').textContent = money(data.summary.balance);

        const body = $('#cfTableBody');
        if (!data.rows.length) {
            body.innerHTML = '<tr><td class="cf-empty" colspan="7">Không có dữ liệu phù hợp</td></tr>';
        } else {
            body.innerHTML = data.rows.map(row => `
                <tr>
                    <td><input type="checkbox" value="${row.id}"></td>
                    <td>${iconStar}</td>
                    <td><span class="cf-code" data-print="${row.id}">${esc(row.code)}</span></td>
                    <td>${esc(row.occurred_at)}</td>
                    <td>${esc(row.category_name)}</td>
                    <td>${esc(row.party_name)}</td>
                    <td class="cf-value ${row.direction}">${money(row.signed_amount)}</td>
                </tr>
            `).join('');
        }

        state.page = data.pagination.page;
        $('#cfPageLabel').textContent = data.pagination.page;
        $('#cfPrev').disabled = data.pagination.page <= 1;
        $('#cfNext').disabled = data.pagination.page >= data.pagination.last_page;
        $('#cfCountLabel').textContent = `${data.pagination.from}-${data.pagination.to} trong ${data.pagination.total} phiếu thu chi`;

        $$('#cfTableBody [data-print]').forEach(el => {
            el.addEventListener('click', () => {
                window.open(`/admin/cash-flow/${el.dataset.print}/print`, '_blank');
            });
        });
    }

    function debounceLoad() {
        clearTimeout(state.timer);
        state.timer = setTimeout(() => {
            state.page = 1;
            loadData();
        }, 350);
    }

    function positionPopup(pop, anchor, width) {
        const rect = anchor.getBoundingClientRect();
        pop.style.width = width + 'px';
        let left = rect.right + 10;
        if (left + width > window.innerWidth - 15) left = window.innerWidth - width - 15;
        let top = rect.top;
        if (top + pop.offsetHeight > window.innerHeight - 15) top = Math.max(15, window.innerHeight - pop.offsetHeight - 15);
        pop.style.left = left + 'px';
        pop.style.top = top + 'px';
    }

    function closePopups() {
        $$('.cf-pop').forEach(pop => pop.classList.remove('show'));
    }

    $('#cfPresetBtn').addEventListener('click', event => {
        closePopups();
        const pop = $('#cfPresetPop');
        pop.classList.add('show');
        positionPopup(pop, event.currentTarget, 630);
    });

    $('#cfCustomBtn').addEventListener('click', event => {
        closePopups();
        if (state.from && state.to) {
            state.selectedStart = new Date(state.from + 'T00:00:00');
            state.selectedEnd = new Date(state.to + 'T00:00:00');
        } else {
            state.selectedStart = new Date();
            state.selectedEnd = new Date();
        }
        state.calendarMonth = new Date(state.selectedStart.getFullYear(), state.selectedStart.getMonth(), 1);
        state.pickingStart = false;
        renderCalendars();
        const pop = $('#cfRangePop');
        pop.classList.add('show');
        positionPopup(pop, event.currentTarget, 530);
    });

    $('#cfPresetPop').addEventListener('click', event => {
        const button = event.target.closest('[data-preset]');
        if (!button) return;
        const labels = {
            today:'Hôm nay', yesterday:'Hôm qua', this_week:'Tuần này',
            last_week:'Tuần trước', last_7_days:'7 ngày qua',
            this_month:'Tháng này', last_month:'Tháng trước', last_30_days:'30 ngày qua',
            this_quarter:'Quý này', last_quarter:'Quý trước',
            this_year:'Năm nay', last_year:'Năm trước', all:'Toàn thời gian'
        };
        state.preset = button.dataset.preset;
        state.from = state.to = '';
        $('#cfPresetBtn span:first-child').textContent = labels[state.preset];
        $('input[name="cf_time_mode"][value="preset"]').checked = true;
        $$('#cfPresetPop [data-preset]').forEach(x => x.classList.toggle('active', x === button));
        closePopups();
        state.page = 1;
        loadData();
    });

    function renderMonth(container, title, month) {
        container.innerHTML = '';
        title.textContent = `Tháng ${month.getMonth()+1} ${month.getFullYear()}`;
        const first = new Date(month.getFullYear(), month.getMonth(), 1);
        const offset = (first.getDay()+6)%7;
        const start = new Date(month.getFullYear(), month.getMonth(), 1-offset);

        for (let i=0;i<42;i++) {
            const date = new Date(start.getFullYear(), start.getMonth(), start.getDate()+i);
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cf-day';
            button.textContent = date.getDate();
            if (date.getMonth() !== month.getMonth()) button.classList.add('muted');

            const time = new Date(date.getFullYear(),date.getMonth(),date.getDate()).getTime();
            const startTime = state.selectedStart ? new Date(state.selectedStart.getFullYear(),state.selectedStart.getMonth(),state.selectedStart.getDate()).getTime() : null;
            const endTime = state.selectedEnd ? new Date(state.selectedEnd.getFullYear(),state.selectedEnd.getMonth(),state.selectedEnd.getDate()).getTime() : null;
            if (time === startTime || time === endTime) button.classList.add('selected');
            else if (startTime !== null && endTime !== null && time > startTime && time < endTime) button.classList.add('range');

            button.addEventListener('click', event => {
                event.stopPropagation();
                const clicked = new Date(date.getFullYear(),date.getMonth(),date.getDate());
                if (!state.pickingStart || (state.selectedStart && state.selectedEnd)) {
                    state.selectedStart = clicked;
                    state.selectedEnd = null;
                    state.pickingStart = true;
                } else {
                    if (clicked < state.selectedStart) {
                        state.selectedEnd = new Date(state.selectedStart);
                        state.selectedStart = clicked;
                    } else {
                        state.selectedEnd = clicked;
                    }
                    state.pickingStart = false;
                }
                renderCalendars();
            });
            container.appendChild(button);
        }
    }

    function renderCalendars() {
        const m1 = new Date(state.calendarMonth);
        const m2 = new Date(m1.getFullYear(),m1.getMonth()+1,1);
        renderMonth($('#cfCalDays1'),$('#cfCalTitle1'),m1);
        renderMonth($('#cfCalDays2'),$('#cfCalTitle2'),m2);
        $('#cfRangeHead').innerHTML = `Từ ngày: <strong>${state.selectedStart ? dmy(state.selectedStart) : '--'}</strong> - Đến ngày: <strong>${state.selectedEnd ? dmy(state.selectedEnd) : '--'}</strong>`;
    }

    $('[data-prev]').addEventListener('click', () => {
        state.calendarMonth = new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()-1,1);
        renderCalendars();
    });
    $('[data-next]').addEventListener('click', () => {
        state.calendarMonth = new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()+1,1);
        renderCalendars();
    });
    $('#cfTodayBtn').addEventListener('click', () => {
        state.selectedStart = new Date();
        state.selectedEnd = new Date();
        state.calendarMonth = new Date(state.selectedStart.getFullYear(),state.selectedStart.getMonth(),1);
        state.pickingStart = false;
        renderCalendars();
    });
    $('#cfRangeCancel').addEventListener('click', closePopups);
    $('#cfRangeApply').addEventListener('click', () => {
        if (!state.selectedStart) return;
        if (!state.selectedEnd) state.selectedEnd = new Date(state.selectedStart);
        state.from = ymd(state.selectedStart);
        state.to = ymd(state.selectedEnd);
        state.preset = 'custom';
        $('#cfCustomBtn span:first-child').textContent = `${dmy(state.selectedStart)} - ${dmy(state.selectedEnd)}`;
        $('input[name="cf_time_mode"][value="custom"]').checked = true;
        closePopups();
        state.page = 1;
        loadData();
    });


    const pad2 = value => String(value).padStart(2, '0');

    function formatOccurredAtDisplay(date) {
        return `${pad2(date.getDate())}/${pad2(date.getMonth() + 1)}/${date.getFullYear()} ${pad2(date.getHours())}:${pad2(date.getMinutes())}`;
    }

    function formatOccurredAtValue(date) {
        return `${date.getFullYear()}-${pad2(date.getMonth() + 1)}-${pad2(date.getDate())}T${pad2(date.getHours())}:${pad2(date.getMinutes())}`;
    }

    function syncOccurredAt() {
        $('#cfOccurredAtDisplay').value = formatOccurredAtDisplay(state.formDateTime);
        $('#cfOccurredAt').value = formatOccurredAtValue(state.formDateTime);
    }

    function closeFormDateTimePopups() {
        $('#cfFormDatePop').classList.remove('show');
        $('#cfFormTimePop').classList.remove('show');
        $('#cfDateBtn').classList.remove('active');
        $('#cfTimeBtn').classList.remove('active');
    }

    function positionFormPopup(pop, anchor, width) {
        pop.style.width = width + 'px';
        const rect = anchor.getBoundingClientRect();
        let left = rect.right - width;
        left = Math.max(12, Math.min(left, window.innerWidth - width - 12));

        pop.classList.add('show');
        const height = pop.offsetHeight;
        let top = rect.bottom + 6;

        if (top + height > window.innerHeight - 12) {
            top = Math.max(12, rect.top - height - 6);
        }

        pop.style.left = left + 'px';
        pop.style.top = top + 'px';
    }

    function sameDate(a, b) {
        return a.getFullYear() === b.getFullYear()
            && a.getMonth() === b.getMonth()
            && a.getDate() === b.getDate();
    }

    function renderFormCalendar() {
        const month = state.formCalendarMonth;
        $('#cfFormDateTitle').textContent = `Tháng ${month.getMonth() + 1} ${month.getFullYear()}`;

        const container = $('#cfFormDateDays');
        container.innerHTML = '';

        const first = new Date(month.getFullYear(), month.getMonth(), 1);
        const offset = (first.getDay() + 6) % 7;
        const start = new Date(month.getFullYear(), month.getMonth(), 1 - offset);
        const today = new Date();

        for (let index = 0; index < 42; index++) {
            const date = new Date(
                start.getFullYear(),
                start.getMonth(),
                start.getDate() + index
            );

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'cf-form-day';
            button.textContent = date.getDate();

            if (date.getMonth() !== month.getMonth()) {
                button.classList.add('muted');
            }

            if (sameDate(date, today)) {
                button.classList.add('today');
            }

            if (sameDate(date, state.formDateTime)) {
                button.classList.add('selected');
            }

            button.addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();

                state.formDateTime.setFullYear(
                    date.getFullYear(),
                    date.getMonth(),
                    date.getDate()
                );

                state.formCalendarMonth = new Date(
                    date.getFullYear(),
                    date.getMonth(),
                    1
                );

                syncOccurredAt();
                closeFormDateTimePopups();
            });

            container.appendChild(button);
        }
    }

    function renderFormTimes() {
        const container = $('#cfFormTimePop');
        container.innerHTML = '';

        for (let hour = 0; hour < 24; hour++) {
            for (const minute of [0, 30]) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'cf-form-time-item';
                button.textContent = `${pad2(hour)}:${pad2(minute)}`;

                if (
                    state.formDateTime.getHours() === hour
                    && state.formDateTime.getMinutes() === minute
                ) {
                    button.classList.add('selected');
                }

                button.addEventListener('click', event => {
                    event.preventDefault();
                    event.stopPropagation();

                    state.formDateTime.setHours(hour, minute, 0, 0);
                    syncOccurredAt();
                    closeFormDateTimePopups();
                });

                container.appendChild(button);
            }
        }
    }

    $('#cfDateBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const wasOpen = $('#cfFormDatePop').classList.contains('show');
        closeFormDateTimePopups();

        if (wasOpen) return;

        state.formCalendarMonth = new Date(
            state.formDateTime.getFullYear(),
            state.formDateTime.getMonth(),
            1
        );

        renderFormCalendar();
        $('#cfDateBtn').classList.add('active');
        positionFormPopup($('#cfFormDatePop'), event.currentTarget, 320);
    });

    $('#cfTimeBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const wasOpen = $('#cfFormTimePop').classList.contains('show');
        closeFormDateTimePopups();

        if (wasOpen) return;

        renderFormTimes();
        $('#cfTimeBtn').classList.add('active');
        positionFormPopup($('#cfFormTimePop'), event.currentTarget, 168);

        const selected = $('#cfFormTimePop .selected');
        if (selected) {
            selected.scrollIntoView({block: 'center'});
        }
    });

    $('#cfFormDatePrev').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        state.formCalendarMonth = new Date(
            state.formCalendarMonth.getFullYear(),
            state.formCalendarMonth.getMonth() - 1,
            1
        );
        renderFormCalendar();
    });

    $('#cfFormDateNext').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        state.formCalendarMonth = new Date(
            state.formCalendarMonth.getFullYear(),
            state.formCalendarMonth.getMonth() + 1,
            1
        );
        renderFormCalendar();
    });

    $('#cfFormTodayBtn').addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();

        const now = new Date();
        state.formDateTime.setFullYear(
            now.getFullYear(),
            now.getMonth(),
            now.getDate()
        );
        state.formCalendarMonth = new Date(
            now.getFullYear(),
            now.getMonth(),
            1
        );

        syncOccurredAt();
        closeFormDateTimePopups();
    });

    function openForm(direction) {
        state.currentDirection = direction;
        state.selectedParty = null;
        $('#cfForm').reset();
        $('#cfAccounting').checked = true;
        $('#cfFormFund').value = $('input[name="cf_fund"]:checked').value === 'all' ? 'cash' : $('input[name="cf_fund"]:checked').value;
        state.formDateTime = new Date();
        state.formCalendarMonth = new Date(
            state.formDateTime.getFullYear(),
            state.formDateTime.getMonth(),
            1
        );
        syncOccurredAt();

        const isReceipt = direction === 'receipt';
        $('#cfFormTitle').textContent = isReceipt ? 'Tạo phiếu thu tiền mặt' : 'Tạo phiếu chi tiền mặt';
        $('#cfCategoryLabel').textContent = isReceipt ? 'Loại thu' : 'Loại chi';
        $('#cfUserLabel').textContent = isReceipt ? 'Người thu' : 'Người chi';
        $('#cfPartyTypeLabel').textContent = isReceipt ? 'Đối tượng nộp' : 'Đối tượng nhận';
        $('#cfPartyNameLabel').textContent = isReceipt ? 'Tên người nộp' : 'Tên người nhận';
        $('#cfFormPartySearch').placeholder = isReceipt ? 'Tìm người nộp' : 'Tìm người nhận';
        $('#cfPartyModalTitle').textContent = isReceipt ? 'Tạo người nộp' : 'Tạo người nhận';

        $('#cfFormCategory').innerHTML = '<option value="">Chọn loại ' + (isReceipt ? 'thu' : 'chi') + '</option>' +
            categories.filter(c => c.direction === direction || c.direction === 'both')
                .map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');

        $('#cfFormPartyType').value = isReceipt ? 'customer' : 'supplier';
        $('#cfFormBackdrop').classList.add('show');
    }

    function closeForm() {
        $('#cfFormBackdrop').classList.remove('show');
        $('#cfPartyResults').classList.remove('show');
        closeFormDateTimePopups();
    }

    $('#cfReceiptBtn').addEventListener('click', () => openForm('receipt'));
    $('#cfPaymentBtn').addEventListener('click', () => openForm('payment'));
    $$('[data-close-form]').forEach(button => button.addEventListener('click', closeForm));

    let partyTimer;
    $('#cfFormPartySearch').addEventListener('input', function () {
        state.selectedParty = null;
        clearTimeout(partyTimer);
        partyTimer = setTimeout(() => searchParties(this.value.trim()), 250);
    });
    $('#cfFormPartyType').addEventListener('change', () => {
        state.selectedParty = null;
        $('#cfFormPartySearch').value = '';
        $('#cfPartyResults').classList.remove('show');
    });

    async function searchParties(q) {
        const p = new URLSearchParams({type:$('#cfFormPartyType').value,q});
        const response = await fetch(urls.parties + '?' + p.toString(), {headers:{'Accept':'application/json'}});
        const data = await response.json();
        const box = $('#cfPartyResults');
        box.innerHTML = data.items.length
            ? data.items.map(item => `<div class="cf-party-item" data-id="${item.id}" data-type="${item.type}" data-name="${esc(item.name)}" data-phone="${esc(item.phone || '')}">${esc(item.name)}<small>${esc(item.phone || '')}</small></div>`).join('')
            : '<div class="cf-party-item">Không tìm thấy</div>';
        box.classList.add('show');
        $$('#cfPartyResults [data-id]').forEach(item => item.addEventListener('click', () => {
            state.selectedParty = {
                id:Number(item.dataset.id),
                type:item.dataset.type,
                name:item.dataset.name,
                phone:item.dataset.phone,
            };
            $('#cfFormPartySearch').value = item.dataset.name;
            box.classList.remove('show');
        }));
    }

    $('#cfNewPartyLink').addEventListener('click', () => {
        $('#cfPartyForm').reset();
        $('#cfPartyBackdrop').classList.add('show');
    });
    $$('[data-close-party]').forEach(button => button.addEventListener('click', () => $('#cfPartyBackdrop').classList.remove('show')));

    $('#cfPartyForm').addEventListener('submit', async event => {
        event.preventDefault();
        setLoading(true);
        try {
            const response = await fetch(urls.storeParty, {
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body:JSON.stringify({
                    type:'other',
                    name:$('#cfNewPartyName').value.trim(),
                    phone:$('#cfNewPartyPhone').value.trim(),
                    address:$('#cfNewPartyAddress').value.trim(),
                    province:$('#cfNewPartyProvince').value.trim(),
                    ward:$('#cfNewPartyWard').value.trim(),
                    note:$('#cfNewPartyNote').value.trim(),
                })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Không thể tạo người nộp/nhận.');
            state.selectedParty = data.data;
            $('#cfFormPartyType').value = 'other';
            $('#cfFormPartySearch').value = data.data.name;
            $('#cfPartyBackdrop').classList.remove('show');
            toast(data.message);
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    });

    async function submitFlow(printAfter = false) {
        setLoading(true);
        try {
            const payload = {
                direction:state.currentDirection,
                fund_type:$('#cfFormFund').value,
                category_id:$('#cfFormCategory').value,
                party_type:state.selectedParty?.type || $('#cfFormPartyType').value,
                party_id:state.selectedParty?.id || null,
                party_name:state.selectedParty?.name || $('#cfFormPartySearch').value.trim() || 'Khác',
                party_phone:state.selectedParty?.phone || '',
                amount:$('#cfAmount').value,
                occurred_at:$('#cfOccurredAt').value,
                employee_id:$('#cfFormEmployee').value || null,
                accounting:$('#cfAccounting').checked ? 1 : 0,
                debt_status:'no_debt',
                note:$('#cfNote').value.trim(),
            };
            const response = await fetch(urls.store, {
                method:'POST',
                headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
                body:JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'Không thể lưu phiếu.');
            closeForm();
            toast(data.message);
            await loadData();
            if (printAfter && data.data?.print_url) window.open(data.data.print_url,'_blank');
        } catch (error) {
            toast(error.message);
        } finally {
            setLoading(false);
        }
    }

    $('#cfForm').addEventListener('submit', event => {
        event.preventDefault();
        submitFlow(false);
    });
    $('#cfSavePrint').addEventListener('click', () => submitFlow(true));

    $$('input[name="cf_fund"],.cf-dir,.cf-status,.cf-debt').forEach(input => input.addEventListener('change', () => {
        state.page = 1;
        loadData();
    }));
    ['cfCategory','cfCreator','cfEmployee','cfPartyType','cfPerPage'].forEach(id => {
        $('#' + id).addEventListener('change', () => {
            if (id === 'cfPerPage') state.perPage = Number($('#cfPerPage').value);
            state.page = 1;
            loadData();
        });
    });
    ['cfSearch','cfPartyKeyword','cfPartyPhone'].forEach(id => $('#' + id).addEventListener('input', debounceLoad));

    $$('.cf-pill[data-accounting]').forEach(button => button.addEventListener('click', () => {
        state.accounting = button.dataset.accounting;
        $$('.cf-pill[data-accounting]').forEach(x => x.classList.toggle('active', x === button));
        state.page = 1;
        loadData();
    }));

    $('#cfPrev').addEventListener('click', () => { if (state.page > 1) { state.page--; loadData(); } });
    $('#cfNext').addEventListener('click', () => { state.page++; loadData(); });
    $('#cfExportBtn').addEventListener('click', () => {
        const p = params();
        p.delete('page');
        p.delete('per_page');
        window.location.href = urls.export + '?' + p.toString();
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.cf-pop') && !event.target.closest('.cf-time-btn')) {
            closePopups();
        }

        if (
            !event.target.closest('.cf-form-pop')
            && !event.target.closest('.cf-datetime-icon-btn')
        ) {
            closeFormDateTimePopups();
        }

        if (!event.target.closest('.cf-party-box')) {
            $('#cfPartyResults').classList.remove('show');
        }
    });

    loadData();
})();
</script>
@endsection
