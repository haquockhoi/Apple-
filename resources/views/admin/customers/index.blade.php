@extends('layouts.admin')

@section('title', 'Khách hàng | Apple Admin')

@section('page-title', 'Khách hàng')

@section('content')
    <div class="customer-page">
        <div class="customer-page-title">
            <div>
                <h1>Khách hàng</h1>
                <p>Quản lý thông tin khách mua laptop, số điện thoại, email, địa chỉ và trạng thái giao dịch.</p>
            </div>

            <div class="customer-actions">
                <button type="button" class="btn-create" onclick="openCustomerCreateModal()">
                    + Khách hàng
                </button>

               <form id="customerImportForm" action="{{ route('admin.customers.import') }}"
      method="POST" enctype="multipart/form-data" style="display:inline;">
    @csrf
    <input id="customerImportInput" type="file" name="import_file"
           accept=".csv,.txt" style="display:none;">
    <button type="button" class="btn-normal"
            onclick="document.getElementById('customerImportInput').click()">
        📥 Import file
    </button>
</form>

<a href="{{ route('admin.customers.export') }}" class="btn-normal">
    📤 Xuất file
</a>

                
            </div>
        </div>

        @if (session('success'))
            <div class="customer-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="customer-layout">
            <aside class="customer-filter">
                <div class="filter-group">
                    <div class="filter-title-row">
                        <h3>Nhóm khách hàng</h3>
                        <a href="javascript:void(0)" onclick="openCustomerGroupModal()">Tạo mới</a>
                    </div>

                    <select class="filter-input">
                        <option>Tất cả các nhóm</option>
                    </select>
                </div>


                {{-- CUSTOMER_KIOT_TIME_CREATED_BEGIN --}}
                <div class="filter-group customer-date-filter" data-date-key="created">
                    <h3>Ngày tạo</h3>

                    <button type="button" class="customer-date-trigger filter-radio-line" data-date-mode="quick">
                        <span>
                            <i class="customer-date-radio active"></i>
                            <span class="customer-date-quick-label">Toàn thời gian</span>
                        </span>
                        <b>›</b>
                    </button>

                    <button type="button" class="customer-date-trigger filter-radio-line" data-date-mode="custom">
                        <span>
                            <i class="customer-date-radio"></i>
                            <span>Tùy chỉnh</span>
                        </span>
                        <svg class="customer-date-calendar-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M8 3V7M16 3V7M3 10H21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <input type="hidden" id="createdFrom" value="">
                    <input type="hidden" id="createdTo" value="">
                </div>
                {{-- CUSTOMER_KIOT_TIME_CREATED_END --}}

<div class="filter-group">
                    <h3>Người tạo</h3>
                    <select class="filter-input" id="filterCreator">
                        <option value="">Tất cả người tạo</option>
                        @foreach ($creators as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <h3>Loại khách hàng</h3>

                    <div class="pill-group">
                        <button type="button" class="active">Tất cả</button>
                        <button type="button">Cá nhân</button>
                        <button type="button">Công ty</button>
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Giới tính</h3>

                    <div class="pill-group">
                        <button type="button" class="active">Tất cả</button>
                        <button type="button">Nam</button>
                        <button type="button">Nữ</button>
                    </div>
                </div>


                {{-- CUSTOMER_KIOT_TIME_BIRTHDAY_BEGIN --}}
                <div class="filter-group customer-date-filter" data-date-key="birthday">
                    <h3>Sinh nhật</h3>

                    <button type="button" class="customer-date-trigger filter-radio-line" data-date-mode="quick">
                        <span>
                            <i class="customer-date-radio active"></i>
                            <span class="customer-date-quick-label">Toàn thời gian</span>
                        </span>
                        <b>›</b>
                    </button>

                    <button type="button" class="customer-date-trigger filter-radio-line" data-date-mode="custom">
                        <span>
                            <i class="customer-date-radio"></i>
                            <span>Tùy chỉnh</span>
                        </span>
                        <svg class="customer-date-calendar-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M8 3V7M16 3V7M3 10H21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <input type="hidden" id="birthdayFrom" value="">
                    <input type="hidden" id="birthdayTo" value="">
                </div>
                {{-- CUSTOMER_KIOT_TIME_BIRTHDAY_END --}}


                {{-- CUSTOMER_KIOT_TIME_TRANSACTION_BEGIN --}}
                <div class="filter-group customer-date-filter" data-date-key="transaction">
                    <h3>Ngày giao dịch cuối</h3>

                    <button type="button" class="customer-date-trigger filter-radio-line" data-date-mode="quick">
                        <span>
                            <i class="customer-date-radio active"></i>
                            <span class="customer-date-quick-label">Toàn thời gian</span>
                        </span>
                        <b>›</b>
                    </button>

                    <button type="button" class="customer-date-trigger filter-radio-line" data-date-mode="custom">
                        <span>
                            <i class="customer-date-radio"></i>
                            <span>Tùy chỉnh</span>
                        </span>
                        <svg class="customer-date-calendar-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M8 3V7M16 3V7M3 10H21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <input type="hidden" id="transactionFrom" value="">
                    <input type="hidden" id="transactionTo" value="">
                </div>
                {{-- CUSTOMER_KIOT_TIME_TRANSACTION_END --}}

<div class="filter-group">
                    <h3>Tổng bán</h3>
                    <div class="filter-subtitle">Giá trị</div>

                    <div class="range-input">
                        <span>Từ</span>
                        <input type="number" placeholder="Nhập giá trị">
                    </div>

                    <div class="range-input">
                        <span>Tới</span>
                        <input type="number" placeholder="Nhập giá trị">
                    </div>
                </div>


                {{-- CUSTOMER_KIOT_TIME_SALES_BEGIN --}}
                <div class="filter-group customer-date-filter" data-date-key="sales">
                    <h3>Thời gian</h3>

                    <button type="button"
                            class="customer-date-trigger filter-radio-line"
                            data-date-mode="quick">
                        <span>
                            <i class="customer-date-radio active"></i>
                            <span class="customer-date-quick-label">Toàn thời gian</span>
                        </span>
                        <b>›</b>
                    </button>

                    <button type="button"
                            class="customer-date-trigger filter-radio-line"
                            data-date-mode="custom">
                        <span>
                            <i class="customer-date-radio"></i>
                            <span>Tùy chỉnh</span>
                        </span>

                        <svg class="customer-date-calendar-icon"
                             viewBox="0 0 24 24"
                             fill="none"
                             aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"
                                  stroke="currentColor" stroke-width="1.8"/>
                            <path d="M8 3V7M16 3V7M3 10H21"
                                  stroke="currentColor"
                                  stroke-width="1.8"
                                  stroke-linecap="round"/>
                        </svg>
                    </button>

                    <input type="hidden" id="saleFrom" value="">
                    <input type="hidden" id="saleTo" value="">
                </div>
                {{-- CUSTOMER_KIOT_TIME_SALES_END --}}

<div class="filter-group">
                    <h3>Nợ hiện tại</h3>

                    <div class="range-input">
                        <span>Từ</span>
                        <input type="number" placeholder="Nhập giá trị">
                    </div>

                    <div class="range-input">
                        <span>Tới</span>
                        <input type="number" placeholder="Nhập giá trị">
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Khu vực giao hàng</h3>
                    <select class="filter-input" id="filterProvince">
                        <option value="">Tất cả khu vực</option>
                        @foreach ($provinces as $p)
                            <option value="{{ $p }}">{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <h3>Trạng thái</h3>

                    <div class="pill-group">
                        <button type="button" class="active">Tất cả</button>
                        <button type="button">Đang hoạt động</button>
                        <button type="button">Ngừng hoạt động</button>
                    </div>
                </div>
            </aside>

            <section class="customer-main">
                <div class="customer-search-row">
                    <div class="search-box">
                        <span>🔍</span>
                        <input type="text" id="customerSearchInput" placeholder="Theo mã, tên, số điện thoại">
                        <button type="button">⚙</button>
                    </div>

                    <div class="total-text">
                        Tổng: <strong>{{ $customers->total() }}</strong> khách hàng
                    </div>
                </div>

                <div id="customerBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                    <span>Đã chọn <strong id="customerSelectedCount">0</strong> khách hàng</span>
                    <button type="button" onclick="customerBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
                </div>
                <div class="customer-table-card">
                    <div class="customer-table-wrap">
                        <table class="customer-table">
                            <thead>
                                <tr>
                                    <th class="check-col">
                                        <input type="checkbox">
                                    </th>
                                    <th>Mã khách hàng</th>
                                    <th>Tên khách hàng</th>
                                    <th>Điện thoại</th>
                                    <th class="text-right">Nợ hiện tại</th>
                                    <th class="text-right">Tổng bán</th>
                                    <th class="text-right">Tổng bán trừ trả hàng</th>
                                </tr>
                            </thead>

                            <tbody>
                                @if ($customers->count() > 0)
                                    <tr class="summary-row">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right font-bold">0</td>
                                        <td class="text-right font-bold">0</td>
                                        <td class="text-right font-bold">0</td>
                                    </tr>
                                @endif

                                @forelse ($customers as $customer)
                                    @php
                                        $customerCode = $customer->code
                                            ?? $customer->customer_code
                                            ?? 'KH' . str_pad($customer->id, 6, '0', STR_PAD_LEFT);

                                        $customerName = $customer->name ?? 'Khách hàng';
                                        $customerPhone = $customer->phone ?? 'Chưa có';
                                        $customerEmail = $customer->email ?? 'Chưa có';
                                        $customerAddress = $customer->address ?? 'Chưa có';
                                        $customerStatus = ($customer->status ?? true) ? 'Đang hoạt động' : 'Ngừng hoạt động';
                                        $customerCreatedDate = $customer->created_at ? $customer->created_at->format('d/m/Y') : '---';
                                    @endphp

                                    <tr class="customer-row" data-id="{{ $customer->id }}" onclick="toggleCustomerDetail({{ $customer->id }})">
                                        <td class="text-center">
                                           <input type="checkbox" class="customer-row-check" onclick="event.stopPropagation()">
                                        </td>

                                        <td class="code-col">
                                            {{ $customerCode }}
                                        </td>

                                        <td>
                                            <div class="customer-name-cell">
                                                <div class="customer-avatar">
                                                    @if (!empty($customer->avatar))
                                                        <img src="{{ asset('storage/' . $customer->avatar) }}" alt="{{ $customerName }}">
                                                    @else
                                                        {{ strtoupper(mb_substr($customerName, 0, 1)) }}
                                                    @endif
                                                </div>

                                                <div>
                                                    <div class="customer-name">
                                                        {{ $customerName }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $customer->phone ?? '---' }}
                                        </td>

                                        <td class="text-right">
                                            {{ number_format($customer->current_debt ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="text-right">
                                            {{ number_format($customer->total_sales ?? 0, 0, ',', '.') }}
                                        </td>

                                        <td class="text-right">
                                            {{ number_format($customer->total_sales_after_return ?? $customer->total_sales ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>

                                    <tr id="customer-detail-{{ $customer->id }}" class="customer-detail-row hidden">
                                        <td colspan="7">
                                            <div class="customer-detail-box">
                                                <div class="detail-tabs">
                                                  <button type="button" class="active" onclick="event.stopPropagation(); switchCustomerDetailTab(this, {{ $customer->id }}, 'info')">Thông tin</button>
                                                <button type="button" onclick="event.stopPropagation(); switchCustomerDetailTab(this, {{ $customer->id }}, 'addr')">Địa chỉ nhận hàng</button>
                                                   <button type="button" onclick="event.stopPropagation(); switchCustomerDetailTab(this, {{ $customer->id }}, 'debt')">Nợ cần thu từ khách</button>
                                                </div>

                                               <div class="detail-body customer-pane" style="display:none;" data-cust="{{ $customer->id }}" data-pane="addr">
                                                      <div class="cust-sub-wrap" id="custAddrWrap-{{ $customer->id }}"><div class="cust-tab-loading">Đang tải...</div></div>
                                                      <div style="display:flex;justify-content:flex-end;margin-top:12px;">
                                                          <button type="button" class="detail-edit-btn" onclick="event.stopPropagation(); openCustomerAddrModal({{ $customer->id }})">+ Địa chỉ mới</button>
                                                      </div>
                                                  </div>

                                                  <div class="detail-body customer-pane" style="display:none;" data-cust="{{ $customer->id }}" data-pane="debt">
                                                      <div class="cust-sub-wrap" id="custDebtWrap-{{ $customer->id }}"><div class="cust-tab-loading">Đang tải...</div></div>
                                                  </div>

                                                  <div class="detail-body customer-pane" data-cust="{{ $customer->id }}" data-pane="info">
                                                    <div class="detail-top-row">
                                                        <div class="detail-left-info">
                                                            <div class="detail-avatar-big">
                                                                @if (!empty($customer->avatar))
                                                                    <img src="{{ asset('storage/' . $customer->avatar) }}" alt="{{ $customerName }}">
                                                                @else
                                                                    <div class="detail-avatar-head"></div>
                                                                    <div class="detail-avatar-body"></div>
                                                                @endif
                                                            </div>

                                                            <div class="detail-main-info">
                                                                <div class="detail-name-line">
                                                                    <h2>{{ $customerName }}</h2>
                                                                    <span>{{ $customerCode }}</span>
                                                                </div>

                                                                <div class="detail-meta-line">
                                                                    <span>
                                                                        Người tạo:
                                                                        <strong>{{ $customer->creator_name ?? auth()->user()->name ?? 'admin apple' }}</strong>
                                                                    </span>

                                                                    <span class="detail-divider"></span>

                                                                    <span>
                                                                        Ngày tạo:
                                                                        <strong>{{ $customerCreatedDate }}</strong>
                                                                    </span>

                                                                    <span class="detail-divider"></span>

                                                                   <span>
    Nhóm khách:
    <strong>{{ $customer->customer_group ?: 'Chưa có' }}</strong>
</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="detail-branch">
                                                            Chi nhánh trung tâm
                                                        </div>
                                                    </div>

                                                    <div class="detail-info-grid">
                                                        <div class="detail-field">
                                                            <label>Điện thoại</label>
                                                            <p>{{ $customerPhone }}</p>
                                                        </div>

                                                        <div class="detail-field">
                                                            <label>Sinh nhật</label>
                                                            <p>{{ $customer->birthday ?? 'Chưa có' }}</p>
                                                        </div>

                                                        <div class="detail-field">
                                                            <label>Giới tính</label>
                                                            <p>{{ $customer->gender ?? 'Chưa có' }}</p>
                                                        </div>

                                                        <div class="detail-field">
                                                            <label>Email</label>
                                                            <p>{{ $customerEmail }}</p>
                                                        </div>

                                                        <div class="detail-field">
                                                            <label>Facebook</label>
                                                            <p>{{ $customer->facebook ?? 'Chưa có' }}</p>
                                                        </div>

                                                        <div class="detail-field">
                                                            <label>Trạng thái</label>
                                                            <p class="customer-status-{{ $customer->id }}">{{ $customerStatus }}</p>
                                                        </div>

                                                        <div class="detail-field full">
                                                            <label>Địa chỉ</label>
                                                            <p>{{ $customerAddress }}</p>
                                                        </div>
                                                    </div>

                                                    <div class="detail-invoice-link">
                                                        <a href="javascript:void(0)">Thêm thông tin xuất hóa đơn</a>
                                                    </div>

                                                    <div class="detail-note">
                                                        <span>✎</span>
                                                        <p>{{ $customer->note ?? 'Chưa có ghi chú' }}</p>
                                                    </div>
                                                </div>

                                                <div class="detail-footer">
                                                    <div class="detail-footer-left">
                                                        <form id="delete-customer-{{ $customer->id }}"
                                                              action="{{ route('admin.customers.destroy', $customer) }}"
                                                              method="POST">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="button"
                                                                    onclick="event.stopPropagation(); openDeleteModal('delete-customer-{{ $customer->id }}', 'Khách hàng: {{ $customerName }}')"
                                                                    class="footer-delete">
                                                                🗑 Xóa
                                                            </button>
                                                        </form>
                                                    </div>

                                                    <div class="detail-footer-right">
                                                        <button type="button"
                                                                class="detail-edit-btn"
                                                                onclick="event.stopPropagation(); openCustomerEditModal(this)"
                                                                data-update-url="{{ route('admin.customers.update', $customer) }}"
                                                                data-code="{{ e($customerCode) }}"
                                                                data-name="{{ e($customerName) }}"
                                                                data-phone="{{ e($customer->phone ?? '') }}"
                                                                data-phone-2="{{ e($customer->phone_2 ?? '') }}"
                                                                data-email="{{ e($customer->email ?? '') }}"
                                                                data-birthday="{{ $customer->birthday ? \Illuminate\Support\Carbon::parse($customer->birthday)->format('Y-m-d') : '' }}"
                                                                data-gender="{{ e($customer->gender ?? '') }}"
                                                                data-facebook="{{ e($customer->facebook ?? '') }}"
                                                                data-address="{{ e($customer->address ?? '') }}"
                                                                data-province="{{ e($customer->province ?? '') }}"
                                                                data-ward="{{ e($customer->ward ?? '') }}"
                                                                data-customer-group="{{ e($customer->customer_group ?? '') }}"
                                                                data-note="{{ e($customer->note ?? '') }}"
                                                                data-customer-type="{{ e($customer->customer_type ?? 'personal') }}"
                                                                data-invoice-buyer-name="{{ e($customer->invoice_buyer_name ?? '') }}"
                                                                data-invoice-tax-code="{{ e($customer->invoice_tax_code ?? '') }}"
                                                                data-invoice-address="{{ e($customer->invoice_address ?? '') }}"
                                                                data-invoice-province="{{ e($customer->invoice_province ?? '') }}"
                                                                data-invoice-ward="{{ e($customer->invoice_ward ?? '') }}"
                                                                data-invoice-identity-number="{{ e($customer->invoice_identity_number ?? '') }}"
                                                                data-invoice-passport="{{ e($customer->invoice_passport ?? '') }}"
                                                                data-invoice-email="{{ e($customer->invoice_email ?? '') }}"
                                                                data-invoice-phone="{{ e($customer->invoice_phone ?? '') }}"
                                                                data-invoice-bank-name="{{ e($customer->invoice_bank_name ?? '') }}"
                                                                data-invoice-bank-account="{{ e($customer->invoice_bank_account ?? '') }}"
                                                                data-avatar-url="{{ !empty($customer->avatar) ? asset('storage/' . $customer->avatar) : '' }}"
                                                                data-status="{{ ($customer->status ?? true) ? 1 : 0 }}">
                                                            ✎ Chỉnh sửa
                                                        </button>

                                                        <form action="{{ route('admin.customers.toggle-status', $customer) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ $customer->status ? 'Ngừng hoạt động khách hàng này?' : 'Kích hoạt lại khách hàng này?' }}')">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="button" class="detail-lock-btn"
                                                                data-id="{{ $customer->id }}"
                                                                data-status="{{ $customer->status ? 1 : 0 }}"
                                                                onclick="toggleCustomerStatus(this)">
                                                            {{ $customer->status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại' }}
                                                        </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <div>👥</div>
                                                <h3>Chưa có khách hàng nào</h3>
                                                <p>Hãy thêm khách hàng đầu tiên vào hệ thống.</p>
                                                <button type="button" onclick="openCustomerCreateModal()">+ Khách hàng</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="pagination-row">
                    <div>
                        Hiển thị
                        <select>
                            <option>15 dòng</option>
                            <option>30 dòng</option>
                            <option>50 dòng</option>
                        </select>
                    </div>

                    @if ($customers->hasPages())
                        <div>
                            {{ $customers->links() }}
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>


    {{-- Modal thêm khách hàng kiểu Kiot --}}
    <div id="customerCreateModal" class="customer-edit-modal hidden" aria-hidden="true">
        <div class="customer-edit-backdrop" onclick="closeCustomerCreateModal()"></div>

        <form id="customerCreateForm" class="customer-edit-dialog" method="POST" action="{{ route('admin.customers.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="customer-edit-header">
                <h2>Thêm khách hàng</h2>
                <button type="button" onclick="closeCustomerCreateModal()" aria-label="Đóng">×</button>
            </div>

            <div id="customerCreateAlert" class="customer-edit-alert hidden"></div>

            <div class="customer-edit-body">
                <div class="customer-edit-top-grid">
                    <div class="form-field">
                        <label>Tên khách hàng <span>*</span></label>
                        <input type="text" name="name" id="create_customer_name" required placeholder="Nhập tên khách hàng">
                    </div>

                    <div class="form-field">
                        <label>Mã khách hàng</label>
                        <input type="text" name="code" id="create_customer_code" placeholder="Tự động nếu bỏ trống">
                    </div>

                    <label class="customer-edit-avatar-box">
                        <input
                            type="file"
                            name="avatar"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="customer-avatar-input"
                            onchange="previewCustomerAvatar(this)"
                        >

                        <img class="customer-avatar-preview" src="" alt="Ảnh khách hàng" style="display:none;">

                        <div class="customer-avatar-placeholder">
                           <button type="button" onclick="this.closest('label').querySelector('input[type=file]').click()">Thêm ảnh</button>
                            <small>Ảnh không được vượt quá 2MB</small>
                        </div>
                    </label>
                </div>

                <div class="customer-edit-grid two-cols">
                    <div class="form-field">
                        <label>Điện thoại 1 <span>*</span></label>
                        <input type="text" name="phone" id="create_customer_phone" required placeholder="Nhập số điện thoại">
                    </div>

                    <div class="form-field">
                        <label>Điện thoại 2</label>
                        <input type="text" name="phone_2" id="create_customer_phone_2" placeholder="Nhập điện thoại 2">
                    </div>

                    <div class="form-field">
                        <label>Sinh nhật</label>
                        <input type="date" name="birthday" id="create_customer_birthday">
                    </div>

                    <div class="form-field">
                        <label>Giới tính</label>
                        <select name="gender" id="create_customer_gender">
                            <option value="">Chọn giới tính</option>
                            <option value="Nam">Nam</option>
                            <option value="Nữ">Nữ</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label>Email</label>
                        <input type="email" name="email" id="create_customer_email" placeholder="email@gmail.com">
                    </div>

                    <div class="form-field">
                        <label>Facebook</label>
                        <input type="text" name="facebook" id="create_customer_facebook" placeholder="facebook.com/username">
                    </div>
                </div>

                <div class="customer-edit-section">
                    <div class="section-title">
                        <strong>Địa chỉ</strong>
                        <span>⌃</span>
                    </div>

                    <div class="form-field full">
                        <label>Địa chỉ</label>
                        <input type="text" name="address" id="create_customer_address" placeholder="Nhập địa chỉ">
                    </div>

                    <div class="customer-edit-grid two-cols">
                        <div class="form-field">
                            <label>Khu vực</label>
                            <select name="province" id="create_customer_province">
                                <option value="">Chọn Tỉnh/Thành phố</option>
                                <option value="Hồ Chí Minh">Hồ Chí Minh</option>
                                <option value="Cần Thơ">Cần Thơ</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Phường/Xã</label>
                            <select name="ward" id="create_customer_ward">
                                <option value="">Chọn Phường/Xã</option>
                                <option value="Phường 1">Phường 1</option>
                                <option value="Phường 2">Phường 2</option>
                                <option value="Phường An Khánh">Phường An Khánh</option>
                                <option value="Xã Bình Minh">Xã Bình Minh</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="customer-edit-section">
                    <div class="section-title">
                        <strong>Nhóm khách hàng, ghi chú</strong>
                        <span>⌃</span>
                    </div>

                    <div class="form-field full">
                        <label>Nhóm khách hàng</label>
                        <select name="customer_group" id="create_customer_group">
                            <option value="">Chọn nhóm khách hàng</option>
                            <option value="Khách lẻ">Khách lẻ</option>
                            <option value="Khách thân thiết">Khách thân thiết</option>
                            <option value="Công ty">Công ty</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>

                    <div class="form-field full">
                        <label>Ghi chú</label>
                        <input type="text" name="note" id="create_customer_note" placeholder="Nhập ghi chú">
                    </div>
                </div>

                <div class="customer-edit-section">
                    <div class="section-title">
                        <strong>Thông tin xuất hóa đơn</strong>
                        <span>⌃</span>
                    </div>

                    <div class="invoice-type-row">
                        <span>Loại khách hàng</span>
                        <label>
                            <input type="radio" name="customer_type" value="personal" checked onchange="toggleCustomerTypeFields(this.form)">
                            Cá nhân
                        </label>
                        <label>
                            <input type="radio" name="customer_type" value="business" onchange="toggleCustomerTypeFields(this.form)">
                            Tổ chức/ Hộ kinh doanh
                        </label>
                    </div>

                    <div class="customer-edit-grid two-cols">
                        <div class="form-field">
                            <label>Tên người mua</label>
                            <input type="text" name="invoice_buyer_name" id="create_invoice_buyer_name" placeholder="Nhập tên người mua">
                        </div>

                        <div class="form-field tax-field">
                            <label>Mã số thuế</label>
                            <input type="text" name="invoice_tax_code" id="create_invoice_tax_code" placeholder="Nhập mã số thuế">
                            <button type="button">Tra cứu MST</button>
                        </div>

                        <div class="form-field full-span">
                            <label>Địa chỉ</label>
                            <input type="text" name="invoice_address" id="create_invoice_address" placeholder="Nhập địa chỉ">
                        </div>

                        <div class="form-field">
                            <label>Tỉnh/Thành phố</label>
                            <select name="invoice_province" id="create_invoice_province">
                                <option value="">Tìm Tỉnh/Thành phố</option>
                                <option value="Hồ Chí Minh">Hồ Chí Minh</option>
                                <option value="Cần Thơ">Cần Thơ</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Phường/Xã</label>
                            <select name="invoice_ward" id="create_invoice_ward">
                                <option value="">Tìm Phường/Xã</option>
                                <option value="Phường 1">Phường 1</option>
                                <option value="Phường 2">Phường 2</option>
                                <option value="Phường An Khánh">Phường An Khánh</option>
                                <option value="Xã Bình Minh">Xã Bình Minh</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Số CCCD/CMND</label>
                            <input type="text" name="invoice_identity_number" id="create_invoice_identity_number" placeholder="Nhập số CCCD/CMND">
                        </div>

                        <div class="form-field">
                            <label>Số hộ chiếu</label>
                            <input type="text" name="invoice_passport" id="create_invoice_passport" placeholder="Nhập số hộ chiếu">
                        </div>

                        <div class="form-field">
                            <label>Email</label>
                            <input type="email" name="invoice_email" id="create_invoice_email" placeholder="email@gmail.com">
                        </div>

                        <div class="form-field">
                            <label>Số điện thoại</label>
                            <input type="text" name="invoice_phone" id="create_invoice_phone" placeholder="Nhập số điện thoại">
                        </div>

                        <div class="form-field">
                            <label>Ngân hàng</label>
                            <select name="invoice_bank_name" id="create_customer_bank_name">
                                <option value="">Chọn ngân hàng</option>
                                <option value="Vietcombank">Vietcombank</option>
                                <option value="VietinBank">VietinBank</option>
                                <option value="BIDV">BIDV</option>
                                <option value="Agribank">Agribank</option>
                                <option value="Techcombank">Techcombank</option>
                                <option value="ACB">ACB</option>
                                <option value="MB Bank">MB Bank</option>
                                <option value="VPBank">VPBank</option>
                                <option value="Sacombank">Sacombank</option>
                                <option value="TPBank">TPBank</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Số tài khoản ngân hàng</label>
                            <input type="text" name="invoice_bank_account" id="create_customer_bank_account" placeholder="Nhập số tài khoản ngân hàng">
                        </div>
                    </div>
                </div>
            </div>

            <div class="customer-edit-footer">
                <label class="customer-edit-status">
                    <input type="checkbox" name="status" id="create_customer_status" value="1" checked>
                    <span>Đang hoạt động</span>
                </label>

                <div class="customer-edit-footer-actions">
                    <button type="button" class="modal-cancel-btn" onclick="closeCustomerCreateModal()">Bỏ qua</button>
                    <button type="submit" class="modal-save-btn">Lưu</button>
                </div>
            </div>
        </form>
    </div>


    {{-- Modal sửa khách hàng kiểu Kiot --}}
    <div id="customerEditModal" class="customer-edit-modal hidden" aria-hidden="true">
        <div class="customer-edit-backdrop" onclick="closeCustomerEditModal()"></div>

        <form id="customerEditForm" class="customer-edit-dialog" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="customer-edit-header">
                <h2>Sửa khách hàng</h2>
                <button type="button" onclick="closeCustomerEditModal()" aria-label="Đóng">×</button>
            </div>

            <div id="customerEditAlert" class="customer-edit-alert hidden"></div>

            <div class="customer-edit-body">
                <div class="customer-edit-top-grid">
                    <div class="form-field">
                        <label>Tên khách hàng <span>*</span></label>
                        <input type="text" name="name" id="edit_customer_name" required>
                    </div>

                    <div class="form-field">
                        <label>Mã khách hàng</label>
                        <input type="text" name="code" id="edit_customer_code">
                    </div>

                    <label class="customer-edit-avatar-box">
                        <input
                            type="file"
                            name="avatar"
                            accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="customer-avatar-input"
                            onchange="previewCustomerAvatar(this)"
                        >

                        <img class="customer-avatar-preview" src="" alt="Ảnh khách hàng" style="display:none;">

                        <div class="customer-avatar-placeholder">
                            <button type="button" onclick="this.closest('label').querySelector('input[type=file]').click()">Thêm ảnh</button>
                            <small>Ảnh không được vượt quá 2MB</small>
                        </div>
                    </label>
                </div>

                <div class="customer-edit-grid two-cols">
                    <div class="form-field">
                        <label>Điện thoại 1 <span>*</span></label>
                        <input type="text" name="phone" id="edit_customer_phone" required>
                    </div>

                    <div class="form-field">
                        <label>Điện thoại 2</label>
                        <input type="text" name="phone_2" id="edit_customer_phone_2" placeholder="Nhập điện thoại 2">
                    </div>

                    <div class="form-field">
                        <label>Sinh nhật</label>
                        <input type="date" name="birthday" id="edit_customer_birthday">
                    </div>

                    <div class="form-field">
                        <label>Giới tính</label>
                        <select name="gender" id="edit_customer_gender">
                            <option value="">Chọn giới tính</option>
                            <option value="Nam">Nam</option>
                            <option value="Nữ">Nữ</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label>Email</label>
                        <input type="email" name="email" id="edit_customer_email" placeholder="email@gmail.com">
                    </div>

                    <div class="form-field">
                        <label>Facebook</label>
                        <input type="text" name="facebook" id="edit_customer_facebook" placeholder="facebook.com/username">
                    </div>
                </div>

                <div class="customer-edit-section">
                    <div class="section-title">
                        <strong>Địa chỉ</strong>
                        <span>⌃</span>
                    </div>

                    <div class="form-field full">
                        <label>Địa chỉ</label>
                        <input type="text" name="address" id="edit_customer_address" placeholder="Nhập địa chỉ">
                    </div>

                    <div class="customer-edit-grid two-cols">
                        <div class="form-field">
                            <label>Khu vực</label>
                            <select name="province" id="edit_customer_province">
                                <option value="">Chọn Tỉnh/Thành phố</option>
                                <option value="Hồ Chí Minh">Hồ Chí Minh</option>
                                <option value="Cần Thơ">Cần Thơ</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Phường/Xã</label>
                            <select name="ward" id="edit_customer_ward">
                                <option value="">Chọn Phường/Xã</option>
                                <option value="Phường 1">Phường 1</option>
                                <option value="Phường 2">Phường 2</option>
                                <option value="Phường An Khánh">Phường An Khánh</option>
                                <option value="Xã Bình Minh">Xã Bình Minh</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="customer-edit-section">
                    <div class="section-title">
                        <strong>Nhóm khách hàng, ghi chú</strong>
                        <span>⌃</span>
                    </div>

                    <div class="form-field full">
                        <label>Nhóm khách hàng</label>
                        <select name="customer_group" id="edit_customer_group">
                            <option value="">Chọn nhóm khách hàng</option>
                            <option value="Khách lẻ">Khách lẻ</option>
                            <option value="Khách thân thiết">Khách thân thiết</option>
                            <option value="Công ty">Công ty</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>

                    <div class="form-field full">
                        <label>Ghi chú</label>
                        <input type="text" name="note" id="edit_customer_note" placeholder="Nhập ghi chú">
                    </div>
                </div>

                <div class="customer-edit-section">
                    <div class="section-title">
                        <strong>Thông tin xuất hóa đơn</strong>
                        <span>⌃</span>
                    </div>

                    <div class="invoice-type-row">
                        <span>Loại khách hàng</span>
                        <label>
                            <input type="radio" name="customer_type" value="personal" checked onchange="toggleCustomerTypeFields(this.form)">
                            Cá nhân
                        </label>
                        <label>
                            <input type="radio" name="customer_type" value="business" onchange="toggleCustomerTypeFields(this.form)">
                            Tổ chức/ Hộ kinh doanh
                        </label>
                    </div>

                    <div class="customer-edit-grid two-cols">
                        <div class="form-field">
                            <label>Tên người mua</label>
                            <input type="text" name="invoice_buyer_name" id="edit_invoice_buyer_name" placeholder="Nhập tên người mua">
                        </div>

                        <div class="form-field tax-field">
                            <label>Mã số thuế</label>
                            <input type="text" name="invoice_tax_code" id="edit_invoice_tax_code" placeholder="Nhập mã số thuế">
                            <button type="button">Tra cứu MST</button>
                        </div>

                        <div class="form-field full-span">
                            <label>Địa chỉ</label>
                            <input type="text" name="invoice_address" id="edit_invoice_address" placeholder="Nhập địa chỉ">
                        </div>

                        <div class="form-field">
                            <label>Tỉnh/Thành phố</label>
                            <select name="invoice_province" id="edit_invoice_province">
                                <option value="">Tìm Tỉnh/Thành phố</option>
                                <option value="Hồ Chí Minh">Hồ Chí Minh</option>
                                <option value="Cần Thơ">Cần Thơ</option>
                                <option value="Hà Nội">Hà Nội</option>
                                <option value="Đà Nẵng">Đà Nẵng</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Phường/Xã</label>
                            <select name="invoice_ward" id="edit_invoice_ward">
                                <option value="">Tìm Phường/Xã</option>
                                <option value="Phường 1">Phường 1</option>
                                <option value="Phường 2">Phường 2</option>
                                <option value="Phường An Khánh">Phường An Khánh</option>
                                <option value="Xã Bình Minh">Xã Bình Minh</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Số CCCD/CMND</label>
                            <input type="text" name="invoice_identity_number" id="edit_invoice_identity_number" placeholder="Nhập số CCCD/CMND">
                        </div>

                        <div class="form-field">
                            <label>Số hộ chiếu</label>
                            <input type="text" name="invoice_passport" id="edit_invoice_passport" placeholder="Nhập số hộ chiếu">
                        </div>

                        <div class="form-field">
                            <label>Email</label>
                            <input type="email" name="invoice_email" id="edit_invoice_email" placeholder="email@gmail.com">
                        </div>

                        <div class="form-field">
                            <label>Số điện thoại</label>
                            <input type="text" name="invoice_phone" id="edit_invoice_phone" placeholder="Nhập số điện thoại">
                        </div>

                        <div class="form-field">
                            <label>Ngân hàng</label>
                            <select name="invoice_bank_name" id="edit_customer_bank_name">
                                <option value="">Chọn ngân hàng</option>
                                <option value="Vietcombank">Vietcombank</option>
                                <option value="VietinBank">VietinBank</option>
                                <option value="BIDV">BIDV</option>
                                <option value="Agribank">Agribank</option>
                                <option value="Techcombank">Techcombank</option>
                                <option value="ACB">ACB</option>
                                <option value="MB Bank">MB Bank</option>
                                <option value="VPBank">VPBank</option>
                                <option value="Sacombank">Sacombank</option>
                                <option value="TPBank">TPBank</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div class="form-field">
                            <label>Số tài khoản ngân hàng</label>
                            <input type="text" name="invoice_bank_account" id="edit_customer_bank_account" placeholder="Nhập số tài khoản ngân hàng">
                        </div>
                    </div>
                </div>
            </div>

            <div class="customer-edit-footer">
                <label class="customer-edit-status">
                    <input type="checkbox" name="status" id="edit_customer_status" value="1">
                    <span>Đang hoạt động</span>
                </label>

                <div class="customer-edit-footer-actions">
                    <button type="button" class="modal-cancel-btn" onclick="closeCustomerEditModal()">Bỏ qua</button>
                    <button type="submit" class="modal-save-btn">Lưu</button>
                </div>
            </div>
        </form>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/admin/customers/index-style-1.css') }}?v=1">

    <script
    src="{{ asset('assets/admin/customers/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route("admin.customers.index")], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

    {{-- Modal thêm địa chỉ nhận hàng --}}
<div id="customerAddrModal" class="customer-edit-modal hidden" onclick="closeCustomerAddrModal()">
    <div class="customer-edit-backdrop"></div>
    <div class="customer-edit-dialog" style="max-width:480px;" onclick="event.stopPropagation()">
        <div class="customer-edit-header">
            <h2>Thêm địa chỉ nhận hàng</h2>
            <button type="button" onclick="closeCustomerAddrModal()">×</button>
        </div>
        <div class="customer-edit-body" style="padding:16px;display:grid;gap:12px;">
            <div class="form-field">
                <label>Tên địa chỉ</label>
                <input type="text" id="custAddrLabel" placeholder="VD: Nhà riêng, Công ty..." style="width:100%;height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
            <div class="form-field">
                <label>Tên người nhận</label>
                <input type="text" id="custAddrReceiver" placeholder="Tên người nhận" style="width:100%;height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
            <div class="form-field">
                <label>Số điện thoại</label>
                <input type="text" id="custAddrPhone" placeholder="Số điện thoại" style="width:100%;height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
            <div class="form-field">
                <label>Địa chỉ nhận</label>
                <input type="text" id="custAddrAddress" placeholder="Số nhà, đường, phường/xã..." style="width:100%;height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
        </div>
        <div class="customer-edit-footer">
            <div></div>
            <div class="customer-edit-footer-actions">
                <button type="button" class="modal-cancel-btn" onclick="closeCustomerAddrModal()">Bỏ qua</button>
                <button type="button" class="modal-save-btn" id="saveCustAddrBtn" onclick="saveCustomerAddr()">Lưu</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal tạo nhóm khách hàng nhanh --}}
<div id="customerGroupModal" class="customer-edit-modal hidden" onclick="closeCustomerGroupModal()">
    <div class="customer-edit-backdrop"></div>
    <div class="customer-edit-dialog" style="max-width:400px;" onclick="event.stopPropagation()">
        <div class="customer-edit-header">
            <h2>Tạo nhóm khách hàng</h2>
            <button type="button" onclick="closeCustomerGroupModal()">×</button>
        </div>
        <div class="customer-edit-body" style="padding:16px;">
            <div class="form-field">
                <label>Tên nhóm khách hàng <span>*</span></label>
                <input type="text" id="customerGroupNameInput"
                       placeholder="VD: Khách VIP, Khách thân thiết..."
                       style="width:100%;height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
        </div>
        <div class="customer-edit-footer">
            <div></div>
            <div class="customer-edit-footer-actions">
                <button type="button" class="modal-cancel-btn" onclick="closeCustomerGroupModal()">Bỏ qua</button>
                <button type="button" class="modal-save-btn" id="saveCustomerGroupBtn" onclick="saveCustomerGroup()">Lưu</button>
            </div>
        </div>
    </div>
</div>
<script
    src="{{ asset('assets/admin/customers/manual-script-2.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>$cities,'e1'=>$wardsByCity], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
<script
    src="{{ asset('assets/admin/customers/manual-script-3.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route("admin.customers.bulk-destroy"),'e1'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection

{{-- CUSTOMER_CREATE_MODAL_WIDE_BEGIN --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/customers/index-style-2.css') }}?v=2">
@endpush
{{-- CUSTOMER_CREATE_MODAL_WIDE_END --}}
