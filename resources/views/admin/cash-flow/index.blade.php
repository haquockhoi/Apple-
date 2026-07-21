@extends('layouts.admin')

@section('title', 'Sổ quỹ')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/split-css/admin/cash-flow/index.blade-style-1-7f07570f.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('assets/admin/cash-flow/detail-actions-v5.css') }}?v=6">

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
                <input id="cfPartyKeyword" class="cf-input ia_s_8a77e5a31140" placeholder="Tên, mã người nộp/nhận">
                <input id="cfPartyPhone" class="cf-input ia_s_8a77e5a31140" placeholder="Số điện thoại">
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
                                <th class="ia_s_3872989743da"><input id="cfCheckAll" type="checkbox"></th>
                                <th class="ia_s_3872989743da"><svg class="cf-icon star" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.5 14 3 9.6l6.2-.9L12 3z"></path></svg></th>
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
                    <select id="cfPerPage" class="cf-select ia_s_9f5135bd372f">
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
                        <input id="cfCodeDisplay" class="cf-input" value="Tự động" disabled>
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
            <div class="cf-modal-actions cf-form-modal-actions">
                <div class="cf-modal-actions-left">
                    <button id="cfEditCancel" class="cf-detail-link danger" type="button" hidden>
                        <svg class="cf-action-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5M14 11v5"></path></svg>
                        <span>Hủy</span>
                    </button>
                </div>
                <div class="cf-modal-actions-right">
                    <button class="cf-btn" data-close-form type="button">Bỏ qua</button>
                    <button id="cfSavePrint" class="cf-btn" type="button">Lưu &amp; In</button>
                    <button id="cfSave" class="cf-btn solid" type="submit">Lưu</button>
                </div>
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

<div id="cfCancelBackdrop" class="cf-modal-backdrop">
    <div class="cf-modal small cf-cancel-modal">
        <div class="cf-modal-head">
            <span>Hủy phiếu</span>
            <button class="cf-close" data-close-cancel type="button" aria-label="Đóng"><svg class="cf-icon" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"></path></svg></button>
        </div>
        <div class="cf-modal-body">
            <p id="cfCancelText" class="cf-cancel-text"></p>
        </div>
        <div class="cf-modal-actions">
            <button class="cf-btn" data-close-cancel type="button">Bỏ qua</button>
            <button id="cfCancelConfirm" class="cf-btn solid" type="button">Đồng ý</button>
        </div>
    </div>
</div>


<div id="cfOverlay" class="cf-overlay"><div class="cf-spinner"></div></div>
<div id="cfToast" class="cf-toast"></div>

<script
    src="{{ asset('assets/admin/cash-flow/manual-script-1.js') }}?v=7"
    data-config="{{ json_encode(['e0'=>route('admin.cash-flow.data'),'e1'=>route('admin.cash-flow.store'),'e2'=>route('admin.cash-flow.parties'),'e3'=>route('admin.cash-flow.parties.store'),'e4'=>route('admin.cash-flow.export'),'e5'=>$categories,'e6'=>csrf_token(),'e7'=>route('admin.cash-flow.update',['cashFlow'=>'__ID__']),'e8'=>route('admin.cash-flow.cancel',['cashFlow'=>'__ID__']),'e9'=>route('admin.cash-flow.print',['cashFlow'=>'__ID__'])], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
