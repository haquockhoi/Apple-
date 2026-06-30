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

    <style>
        .customer-page {
            width: 100%;
            min-height: calc(100vh - 116px);
        }

        .customer-page-title {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 10px;
        }

        .customer-page-title h1 {
            margin: 0;
            color: #0f172a;
            font-size: 20px;
            font-weight: 900;
            line-height: 1.2;
        }

        .customer-page-title p {
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
        }

        .customer-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-create,
        .btn-normal,
        .icon-btn {
            height: 34px;
            border-radius: 7px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
            transition: .15s;
        }

        .btn-create,
        .btn-normal {
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-create {
            border-color: var(--app-primary);
            color: var(--app-primary);
        }

        .icon-btn {
            width: 34px;
        }

        .btn-create:hover,
        .btn-normal:hover,
        .icon-btn:hover {
            background: #f8fafc;
        }

        .customer-success {
            margin-bottom: 10px;
            padding: 10px 14px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #15803d;
            font-size: 14px;
            font-weight: 700;
        }

        .customer-layout {
            width: 100%;
            min-height: calc(100vh - 190px);
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        .customer-filter {
            width: 230px;
            min-width: 230px;
            height: calc(100vh - 150px);
            max-height: calc(100vh - 150px);
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            position: sticky;
            top: 128px;
        }

        .filter-group {
            margin-bottom: 15px;
        }

        .filter-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .filter-group h3,
        .filter-title-row h3 {
            margin: 0 0 7px;
            color: #0f172a;
            font-size: 12px;
            font-weight: 900;
        }

        .filter-title-row a {
            color: var(--app-primary);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .filter-subtitle {
            margin: -3px 0 6px;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
        }

        .filter-input {
            width: 100%;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 9px;
            outline: none;
            background: #fff;
            color: #334155;
            font-size: 12px;
        }

        .filter-input:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .filter-radio-line {
            min-height: 32px;
            margin-bottom: 7px;
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #334155;
            background: #fff;
            font-size: 12px;
            cursor: pointer;
        }

        .filter-radio-line span {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
        }

        .filter-radio-line input {
            accent-color: var(--app-primary);
            flex-shrink: 0;
        }

        .filter-radio-line:hover {
            background: #f8fafc;
        }

        .pill-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .pill-group button {
            min-height: 28px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #fff;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .pill-group button.active {
            border-color: var(--app-primary);
            background: var(--app-primary);
            color: #fff;
        }

        .range-input {
            height: 31px;
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
        }

        .range-input span {
            width: 42px;
            height: 100%;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 12px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .range-input input {
            min-width: 0;
            flex: 1;
            height: 100%;
            border: none;
            outline: none;
            padding: 0 8px;
            color: #334155;
            font-size: 12px;
        }

        .customer-main {
            min-width: 0;
            min-height: calc(100vh - 190px);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .customer-search-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            flex-shrink: 0;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .search-box span {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 12px;
        }

        .search-box input {
            width: 100%;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 0 38px 0 32px;
            outline: none;
            background: #fff;
            color: #334155;
            font-size: 12px;
        }

        .search-box input:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .search-box button {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 25px;
            height: 25px;
            border-radius: 5px;
            font-size: 12px;
        }

        .search-box button:hover {
            background: #f1f5f9;
        }

        .total-text {
            min-width: 115px;
            color: #64748b;
            font-size: 12px;
            white-space: nowrap;
        }

        .total-text strong {
            color: #0f172a;
            font-weight: 900;
        }

        .customer-table-card {
            width: 100%;
            flex: 1;
            min-height: calc(100vh - 260px);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .customer-table-wrap {
            width: 100%;
            flex: 1;
            min-height: calc(100vh - 260px);
            overflow-x: auto;
            overflow-y: hidden;
            background: #fff;
        }

        .customer-table {
            width: 100%;
            min-width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            color: #0f172a;
            font-size: 12px;
        }

        .customer-table thead tr {
            background: var(--app-primary-soft);
            border-bottom: 1px solid var(--app-primary-border);
        }

        .customer-table th {
            height: 38px;
            padding: 7px 8px;
            color: #0f172a;
            font-weight: 900;
            white-space: nowrap;
        }

        .customer-table td {
            height: 44px;
            padding: 7px 8px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .customer-table th:nth-child(1),
        .customer-table td:nth-child(1) {
            width: 42px;
        }

        .customer-table th:nth-child(2),
        .customer-table td:nth-child(2) {
            width: 120px;
        }

        .customer-table th:nth-child(3),
        .customer-table td:nth-child(3) {
            width: 230px;
        }

        .customer-table th:nth-child(4),
        .customer-table td:nth-child(4) {
            width: 125px;
        }

        .customer-table th:nth-child(5),
        .customer-table td:nth-child(5) {
            width: 115px;
        }

        .customer-table th:nth-child(6),
        .customer-table td:nth-child(6) {
            width: 135px;
        }

        .customer-table th:nth-child(7),
        .customer-table td:nth-child(7) {
            width: 165px;
        }

        .summary-row {
            background: #fff;
            font-weight: 800;
        }

        .summary-row td {
            height: 38px;
        }

        .customer-row {
            cursor: pointer;
        }

        .customer-row:hover {
            background: #f8fafc;
        }

        .customer-row.active {
            background: var(--app-primary-soft);
            outline: 2px solid var(--app-primary);
            outline-offset: -2px;
        }

        .code-col {
            color: #334155;
            font-weight: 800;
        }

        .customer-name-cell {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .customer-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 900;
            flex-shrink: 0;
        }

        .customer-name {
            color: #0f172a;
            font-weight: 900;
            line-height: 1.25;
        }

        .customer-sub {
            margin-top: 2px;
            color: #64748b;
            font-size: 11px;
        }

        .customer-detail-row.hidden {
            display: none;
        }

        .customer-detail-row td {
            padding: 0 !important;
            border-bottom: none !important;
        }

        .customer-detail-box {
            border: 2px solid var(--app-primary);
            border-top: none;
            background: #fff;
        }

        .detail-tabs {
            height: 44px;
            padding: 0 18px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .detail-tabs button {
            height: 44px;
            border: none;
            border-bottom: 3px solid transparent;
            background: transparent;
            color: #1f2937;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .detail-tabs button.active {
            color: var(--app-primary);
            border-bottom-color: var(--app-primary);
        }

        .detail-body {
            padding: 18px 24px 0;
        }

        .detail-top-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
        }

        .detail-left-info {
            display: flex;
            align-items: center;
            gap: 22px;
            min-width: 0;
        }

        .detail-avatar-big {
            position: relative;
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: var(--app-primary-soft);
            overflow: hidden;
            flex-shrink: 0;
        }

        .detail-avatar-head {
            position: absolute;
            top: 22px;
            left: 50%;
            width: 36px;
            height: 36px;
            transform: translateX(-50%);
            border-radius: 50%;
            background: var(--app-primary-light);
        }

        .detail-avatar-body {
            position: absolute;
            left: 50%;
            bottom: 20px;
            width: 72px;
            height: 42px;
            transform: translateX(-50%);
            border-radius: 42px 42px 18px 18px;
            background: var(--app-primary);
        }

        .detail-main-info {
            min-width: 0;
        }

        .detail-name-line {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }

        .detail-name-line h2 {
            margin: 0;
            color: #111827;
            font-size: 22px;
            font-weight: 900;
            line-height: 1.2;
        }

        .detail-name-line span {
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .detail-meta-line {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            color: #334155;
            font-size: 14px;
        }

        .detail-meta-line strong {
            color: #111827;
            font-weight: 700;
        }

        .detail-divider {
            width: 1px;
            height: 16px;
            background: #cbd5e1;
        }

        .detail-branch {
            color: #111827;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            padding-top: 8px;
        }

        .detail-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            column-gap: 34px;
            row-gap: 18px;
            margin-bottom: 20px;
        }

        .detail-field {
            min-height: 48px;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-field.full {
            grid-column: span 3;
        }

        .detail-field label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 14px;
            font-weight: 700;
        }

        .detail-field p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        .detail-invoice-link {
            padding: 8px 0 18px;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-invoice-link a {
            color: var(--app-primary);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .detail-note {
            min-height: 52px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #334155;
            font-size: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-note p {
            margin: 0;
        }

        .detail-footer {
            height: 64px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
        }

        .detail-footer-left,
        .detail-footer-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-delete {
            color: #1f2937;
            font-size: 14px;
            font-weight: 700;
        }

        .footer-delete:hover {
            color: #dc2626;
        }

        .detail-edit-btn {
            height: 36px;
            padding: 0 18px;
            border-radius: 7px;
            background: var(--app-primary);
            color: #fff;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 900;
        }

        .detail-edit-btn:hover {
            background: var(--app-primary-dark);
        }

        .detail-lock-btn {
            height: 36px;
            padding: 0 18px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: #334155;
            font-size: 14px;
            font-weight: 800;
        }

        .detail-lock-btn:hover {
            background: #f8fafc;
        }

        .empty-state {
            padding: 48px 16px;
            text-align: center;
        }

        .empty-state div {
            margin-bottom: 8px;
            font-size: 42px;
        }

        .empty-state h3 {
            color: #0f172a;
            font-size: 15px;
            font-weight: 900;
        }

        .empty-state p {
            margin-top: 5px;
            color: #64748b;
            font-size: 13px;
        }

        .empty-state a,
        .empty-state button {
            margin-top: 13px;
            height: 34px;
            padding: 0 13px;
            border: 0;
            border-radius: 7px;
            background: var(--app-primary);
            color: #fff;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
        }

        .pagination-row {
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #64748b;
            font-size: 12px;
            flex-shrink: 0;
        }

        .pagination-row select {
            height: 31px;
            margin-left: 5px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            padding: 0 7px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 900;
        }

        .customer-filter,
        .customer-table-wrap {
            scrollbar-width: none;
        }

        .customer-filter:hover,
        .customer-table-wrap:hover {
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 transparent;
        }

        .customer-filter::-webkit-scrollbar,
        .customer-table-wrap::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .customer-filter:hover::-webkit-scrollbar {
            width: 5px;
        }

        .customer-table-wrap:hover::-webkit-scrollbar {
            height: 5px;
        }

        .customer-filter::-webkit-scrollbar-track,
        .customer-table-wrap::-webkit-scrollbar-track {
            background: transparent;
        }

        .customer-filter::-webkit-scrollbar-thumb,
        .customer-table-wrap::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        .customer-filter::-webkit-scrollbar-thumb:hover,
        .customer-table-wrap::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }


        /* ===== Đồng bộ font + size giống KiotViet, bỏ ngày tạo ngoài bảng ===== */
        .customer-page,
        .customer-page button,
        .customer-page input,
        .customer-page select,
        .customer-page table,
        .customer-page textarea {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 13px;
        }

        .customer-page-title h1 {
            font-size: 20px;
            font-weight: 700;
        }

        .customer-page-title p {
            font-size: 13px;
            font-weight: 400;
        }

        .customer-table {
            font-size: 13px;
        }

        .customer-table th {
            height: 36px;
            font-size: 13px;
            font-weight: 700;
        }

        .customer-table td {
            height: 42px;
            font-size: 13px;
        }

        .customer-name {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
            line-height: 1.25;
        }

        .customer-sub {
            display: none;
        }

        .code-col {
            font-size: 13px;
            font-weight: 700;
        }

        .customer-avatar {
            width: 28px;
            height: 28px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-create,
        .btn-normal,
        .icon-btn {
            height: 32px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-create,
        .btn-normal {
            padding: 0 12px;
        }

        .icon-btn {
            width: 32px;
        }

        .filter-group h3,
        .filter-title-row h3 {
            font-size: 13px;
            font-weight: 700;
        }

        .filter-input,
        .filter-radio-line,
        .range-input,
        .range-input input,
        .pill-group button {
            font-size: 13px;
        }

        .filter-input {
            height: 32px;
        }

        .filter-radio-line {
            min-height: 32px;
        }

        .pill-group button {
            min-height: 28px;
            padding: 0 10px;
            font-weight: 600;
        }

        .detail-tabs button {
            font-size: 14px;
            font-weight: 700;
        }

        .detail-name-line h2 {
            font-size: 20px;
            font-weight: 700;
        }

        .detail-name-line span,
        .detail-meta-line,
        .detail-field label,
        .detail-field p,
        .detail-invoice-link a,
        .detail-note {
            font-size: 14px;
        }

        .detail-edit-btn,
        .detail-lock-btn,
        .footer-delete {
            height: 34px;
            font-size: 14px;
            font-weight: 700;
        }


        /* ===== Modal sửa khách hàng giống Kiot ===== */
        .customer-edit-modal.hidden {
            display: none;
        }

        .customer-edit-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .customer-edit-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, .55);
        }

        .customer-edit-dialog {
            position: relative;
            z-index: 1;
            width: min(760px, calc(100vw - 32px));
            max-height: calc(100vh - 48px);
            display: flex;
            flex-direction: column;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .32);
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .customer-edit-header {
            height: 48px;
            padding: 0 16px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .customer-edit-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .customer-edit-header button {
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            color: #334155;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .customer-edit-alert {
            margin: 10px 16px 0;
            padding: 9px 11px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
        }

        .customer-edit-alert.success {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #15803d;
        }

        .customer-edit-alert.error {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #dc2626;
        }

        .customer-edit-body {
            padding: 14px 16px 12px;
            overflow-y: auto;
            overflow-x: hidden;
            flex: 1;
            scroll-behavior: auto;
        }

        .customer-edit-body {
            scrollbar-width: none;
        }

        .customer-edit-body:hover {
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 transparent;
        }

        .customer-edit-body::-webkit-scrollbar {
            width: 0;
        }

        .customer-edit-body:hover::-webkit-scrollbar {
            width: 6px;
        }

        .customer-edit-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .customer-edit-body::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        .customer-edit-top-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 132px;
            gap: 12px;
            align-items: start;
            margin-bottom: 10px;
        }

        .customer-edit-grid.two-cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 14px;
        }

        .customer-edit-grid .full-span {
            grid-column: span 2;
        }

        .form-field label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
        }

        .form-field label span {
            color: #ef4444;
        }

        .form-field input,
        .form-field select {
            width: 100%;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 9px;
            outline: none;
            background: #fff;
            color: #0f172a;
            font-size: 13px;
        }

        .form-field input:focus,
        .form-field select:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .customer-edit-avatar-box {
            width: 116px;
            height: 116px;
            border: 1px dashed #cbd5e1;
            border-radius: 999px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            justify-self: end;
            text-align: center;
            gap: 7px;
        }

        .customer-edit-avatar-box button {
            height: 28px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .customer-edit-avatar-box small {
            max-width: 88px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.3;
        }

        .customer-edit-section {
            margin-top: 12px;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            background: #fff;
        }

        .section-title {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #111827;
            font-size: 13px;
        }

        .section-title strong {
            font-weight: 700;
        }

        .form-field.full {
            margin-bottom: 10px;
        }

        .invoice-type-row {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 16px;
            color: #334155;
            font-size: 13px;
        }

        .invoice-type-row span {
            font-weight: 600;
        }

        .invoice-type-row label {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .invoice-type-row input[type="radio"] {
    width: 16px !important;
    height: 16px !important;
    border-radius: 50% !important;
    accent-color: var(--app-primary) !important;
    flex-shrink: 0 !important;
        }

        .invoice-type-row input {
            accent-color: var(--app-primary);
        }

        .tax-field {
            position: relative;
        }

        .tax-field input {
            padding-right: 86px;
        }

        .tax-field button {
            position: absolute;
            right: 4px;
            bottom: 4px;
            height: 24px;
            padding: 0 8px;
            border: none;
            border-radius: 5px;
            background: var(--app-primary-light);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .customer-edit-footer {
            height: 54px;
            padding: 0 16px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #fff;
            flex-shrink: 0;
        }

        .customer-edit-status {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .customer-edit-status input {
            accent-color: var(--app-primary);
        }

        .customer-edit-footer-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-cancel-btn,
        .modal-save-btn {
            height: 34px;
            padding: 0 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
        }

        .modal-cancel-btn {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
        }

        .modal-save-btn {
            border: 1px solid var(--app-primary);
            background: var(--app-primary);
            color: #fff;
        }

        .modal-save-btn:disabled {
            opacity: .65;
            cursor: not-allowed;
        }


        .customer-avatar img,
        .detail-avatar-big img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .customer-avatar,
        .detail-avatar-big {
            overflow: hidden;
        }

        .customer-avatar-input {
            display: none;
        }

        .customer-edit-avatar-box {
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .customer-avatar-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .customer-avatar-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 1100px) {
            .customer-layout {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .customer-filter {
                width: 220px;
                min-width: 220px;
            }
        }

        @media (max-width: 900px) {
            .customer-page-title {
                flex-direction: column;
            }

            .customer-layout {
                grid-template-columns: 1fr;
            }

            .customer-filter {
                width: 100%;
                min-width: 0;
                height: auto;
                max-height: none;
                position: static;
            }

            .customer-search-row {
                flex-direction: column;
                align-items: stretch;
            }

            .customer-table-card,
            .customer-table-wrap {
                min-height: auto;
            }

            .detail-top-row {
                flex-direction: column;
            }

            .detail-left-info {
                align-items: flex-start;
            }

            .detail-info-grid {
                grid-template-columns: 1fr;
            }

            .detail-field.full {
                grid-column: span 1;
            }

            .detail-footer {
                height: auto;
                padding: 14px;
                align-items: flex-start;
                flex-direction: column;
            }
        }
    
/* ===== KHỞI FIX: FONT VIỆT + FORM CHỮ KHÁCH HÀNG ===== */
.customer-page,
.customer-page * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.customer-page {
    font-size: 14px;
}

.customer-page-title h1 {
    font-size: 24px;
    line-height: 1.25;
}

.customer-page-title p {
    font-size: 14px;
}

.customer-filter .filter-group h3,
.customer-filter .filter-title-row h3 {
    font-size: 14px;
    font-weight: 800;
}

.customer-page .filter-input,
.customer-page .search-box input,
.customer-page .range-input input,
.customer-page select,
.customer-page input,
.customer-page textarea,
.customer-page button {
    font-size: 14px;
}

.customer-page .filter-input,
.customer-page .search-box,
.customer-page .range-input,
.customer-page .btn-create,
.customer-page .btn-normal,
.customer-page .icon-btn {
    min-height: 36px;
}

.customer-table {
    min-width: 1050px;
    font-size: 14px;
}

.customer-table th {
    height: 42px;
    padding: 8px 12px;
    font-size: 14px;
    font-weight: 800;
    white-space: nowrap;
}

.customer-table td {
    height: 46px;
    padding: 8px 12px;
    font-size: 14px;
    white-space: nowrap;
}

.customer-table th:nth-child(1),
.customer-table td:nth-child(1) {
    width: 46px;
    text-align: center;
}

.customer-table th:nth-child(2),
.customer-table td:nth-child(2) {
    width: 150px;
}

.customer-table th:nth-child(3),
.customer-table td:nth-child(3) {
    width: 260px;
}

.customer-table th:nth-child(4),
.customer-table td:nth-child(4) {
    width: 140px;
}

.customer-table th:nth-child(5),
.customer-table td:nth-child(5),
.customer-table th:nth-child(6),
.customer-table td:nth-child(6),
.customer-table th:nth-child(7),
.customer-table td:nth-child(7) {
    width: 150px;
    text-align: right;
}

.customer-name {
    font-size: 15px;
    font-weight: 800;
}

.customer-detail-box,
.customer-detail-box * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.detail-tabs button {
    font-size: 14px;
    font-weight: 800;
}

.detail-name-line h2 {
    font-size: 20px;
    line-height: 1.25;
}

.detail-field label {
    font-size: 13px;
    font-weight: 700;
}

.detail-field p,
.detail-note p {
    font-size: 14px;
}

.customer-edit-dialog,
.customer-edit-dialog * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.customer-edit-header h2 {
    font-size: 20px;
    font-weight: 800;
}

.customer-edit-body label,
.customer-edit-section .section-title strong {
    font-size: 14px;
    font-weight: 800;
}

.customer-edit-dialog input,
.customer-edit-dialog select,
.customer-edit-dialog textarea {
    min-height: 36px;
    font-size: 14px;
}

.customer-edit-footer button {
    min-height: 36px;
    font-size: 14px;
    font-weight: 800;
}



/* ===== KHỞI FINAL FIX: GIẢM CHỮ KHÁCH HÀNG GIỐNG KIOT ===== */
.customer-page,
.customer-page * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
}

.customer-page {
    font-size: 13px !important;
}

.customer-page-title h1 {
    font-size: 20px !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
}

.customer-page-title p,
.customer-page .total-text,
.customer-page .search-box input {
    font-size: 13px !important;
}

.customer-filter {
    width: 230px !important;
    padding: 10px !important;
}

.customer-filter .filter-group h3,
.customer-filter .filter-title-row h3 {
    font-size: 13px !important;
    font-weight: 700 !important;
}

.customer-page input,
.customer-page select,
.customer-page textarea,
.customer-page button,
.customer-page .btn-create,
.customer-page .btn-normal,
.customer-page .icon-btn {
    font-size: 13px !important;
}

.customer-page .filter-input,
.customer-page .search-box,
.customer-page .range-input,
.customer-page .btn-create,
.customer-page .btn-normal,
.customer-page .icon-btn {
    height: 32px !important;
}

.customer-table {
    font-size: 13px !important;
}

.customer-table th {
    height: 36px !important;
    padding: 0 9px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
}

.customer-table td {
    height: 40px !important;
    padding: 0 9px !important;
    font-size: 13px !important;
}

.customer-name,
.customer-page .code-col {
    font-size: 14px !important;
    font-weight: 700 !important;
}

.customer-avatar {
    width: 30px !important;
    height: 30px !important;
    font-size: 13px !important;
}

.detail-name-line h2 {
    font-size: 16px !important;
    font-weight: 800 !important;
}

.detail-main-info,
.detail-meta-line,
.detail-field label,
.detail-note,
.detail-invoice-link {
    font-size: 12px !important;
}

.detail-field p {
    font-size: 13px !important;
    font-weight: 600 !important;
}

.detail-avatar-big {
    width: 72px !important;
    height: 72px !important;
}

.customer-edit-header h2 {
    font-size: 18px !important;
}

.customer-edit-dialog,
.customer-edit-dialog input,
.customer-edit-dialog select,
.customer-edit-dialog textarea,
.customer-edit-dialog button,
.customer-edit-dialog label {
    font-size: 13px !important;
}

.customer-edit-section .section-title strong {
    font-size: 14px !important;
}

/* Fix radio Loại khách hàng bị méo thành oval */
        input[name="customer_type"] {
            width: 16px !important;
            height: 16px !important;
            min-width: 16px !important;
            flex: 0 0 16px !important;
            border-radius: 50% !important;
            accent-color: var(--app-primary) !important;
            -webkit-appearance: radio !important;
            appearance: auto !important;
            margin: 0 6px 0 0 !important;
        }

    .customer-edit-status {
    display: inline-flex !important;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
    white-space: nowrap;
}
.customer-edit-status input[type="checkbox"] {
    width: 16px !important;
    height: 16px !important;
    min-width: 16px;
    min-height: 16px;
    margin: 0;
    accent-color: var(--app-primary);
    cursor: pointer;
    border-radius: 3px;
}
.customer-edit-status span {
    line-height: 1;
}

</style>

    <script>
        function toggleCustomerDetail(customerId) {
            const detailRow = document.getElementById('customer-detail-' + customerId);

            if (!detailRow) {
                return;
            }

            const clickedRow = detailRow.previousElementSibling;
            const isOpening = detailRow.classList.contains('hidden');

            document.querySelectorAll('.customer-detail-row').forEach(function (row) {
                row.classList.add('hidden');
            });

            document.querySelectorAll('.customer-row').forEach(function (row) {
                row.classList.remove('active');
            });

            if (isOpening) {
                detailRow.classList.remove('hidden');

                if (clickedRow) {
                    clickedRow.classList.add('active');
                }
            }
        }



        function openCustomerCreateModal() {
            const modal = document.getElementById('customerCreateModal');
            const form = document.getElementById('customerCreateForm');
            const alertBox = document.getElementById('customerCreateAlert');

            if (!modal || !form) {
                return;
            }

            form.reset();
            resetCustomerAvatarPreview(form);
            toggleCustomerTypeFields(form);
            const status = document.getElementById('create_customer_status');
            if (status) {
                status.checked = true;
            }

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            resetCustomerModalScroll('customerCreateModal', 'customerCreateForm');

            setTimeout(function () {
                resetCustomerModalScroll('customerCreateModal', 'customerCreateForm');

                const firstInput = document.getElementById('create_customer_name');
                if (firstInput) {
                    firstInput.focus({ preventScroll: true });
                }
            }, 50);
        }

        function closeCustomerCreateModal() {
            const modal = document.getElementById('customerCreateModal');
            const alertBox = document.getElementById('customerCreateAlert');

            if (!modal) {
                return;
            }

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function showCustomerCreateAlert(message, type) {
            const alertBox = document.getElementById('customerCreateAlert');

            if (!alertBox) {
                return;
            }

            alertBox.className = 'customer-edit-alert ' + (type || 'success');
            alertBox.textContent = message;
        }

        function openCustomerEditModal(button) {
            const modal = document.getElementById('customerEditModal');
            const form = document.getElementById('customerEditForm');
            const alertBox = document.getElementById('customerEditAlert');

            if (!modal || !form) {
                return;
            }

            form.action = button.dataset.updateUrl || '';

            document.getElementById('edit_customer_code').value = button.dataset.code || '';
            document.getElementById('edit_customer_name').value = button.dataset.name || '';
            document.getElementById('edit_customer_phone').value = button.dataset.phone || '';
            setInputValue('edit_customer_phone_2', button.dataset.phone2 || '');
            document.getElementById('edit_customer_email').value = button.dataset.email || '';
            setInputValue('edit_customer_birthday', button.dataset.birthday || '');
            setInputValue('edit_customer_gender', button.dataset.gender || '');
            setInputValue('edit_customer_facebook', button.dataset.facebook || '');
            document.getElementById('edit_customer_address').value = button.dataset.address || '';
            vnComboSet('edit_customer_province', button.dataset.province || '', true);
           vnComboSet('edit_customer_ward', button.dataset.ward || '', false);
            setInputValue('edit_customer_group', button.dataset.customerGroup || '');
            setInputValue('edit_customer_note', button.dataset.note || '');
            setRadioValue(form, 'customer_type', button.dataset.customerType || 'personal');
            setInputValue('edit_invoice_buyer_name', button.dataset.invoiceBuyerName || '');
            setInputValue('edit_invoice_tax_code', button.dataset.invoiceTaxCode || '');
            setInputValue('edit_invoice_address', button.dataset.invoiceAddress || '');
            setInputValue('edit_invoice_province', button.dataset.invoiceProvince || '');
            setInputValue('edit_invoice_ward', button.dataset.invoiceWard || '');
            setInputValue('edit_invoice_identity_number', button.dataset.invoiceIdentityNumber || '');
            setInputValue('edit_invoice_passport', button.dataset.invoicePassport || '');
            setInputValue('edit_invoice_email', button.dataset.invoiceEmail || '');
            setInputValue('edit_invoice_phone', button.dataset.invoicePhone || '');
            setInputValue('edit_customer_bank_name', button.dataset.invoiceBankName || '');
            setInputValue('edit_customer_bank_account', button.dataset.invoiceBankAccount || '');
            setCustomerAvatarPreview(form, button.dataset.avatarUrl || '');
            toggleCustomerTypeFields(form);
           const _editStatusCb = document.getElementById('edit_customer_status');
            if (_editStatusCb) _editStatusCb.checked = String(button.dataset.status || '1') === '1';

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            resetCustomerEditModalScroll();

            setTimeout(function () {
                resetCustomerEditModalScroll();

                const firstInput = document.getElementById('edit_customer_name');
                if (firstInput) {
                    firstInput.focus({ preventScroll: true });
                }
            }, 50);
        }

        function resetCustomerModalScroll(modalId, formId) {
            const modal = document.getElementById(modalId);
            const dialog = document.getElementById(formId);
            const body = modal ? modal.querySelector('.customer-edit-body') : null;

            if (body) {
                body.scrollTop = 0;
            }

            if (dialog) {
                dialog.scrollTop = 0;
            }

            if (modal) {
                modal.scrollTop = 0;
            }
        }

        function resetCustomerEditModalScroll() {
            resetCustomerModalScroll('customerEditModal', 'customerEditForm');
        }

        function closeCustomerEditModal() {
            const modal = document.getElementById('customerEditModal');
            const alertBox = document.getElementById('customerEditAlert');

            if (!modal) {
                return;
            }

            if (alertBox) {
                alertBox.className = 'customer-edit-alert hidden';
                alertBox.textContent = '';
            }

            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        function showCustomerEditAlert(message, type) {
            const alertBox = document.getElementById('customerEditAlert');

            if (!alertBox) {
                return;
            }

            alertBox.className = 'customer-edit-alert ' + (type || 'success');
            alertBox.textContent = message;
        }


        function setInputValue(id, value) {
            const input = document.getElementById(id);

            if (input) {
                input.value = value || '';
            }
        }

        function setRadioValue(form, name, value) {
            const radio = form.querySelector('[name="' + name + '"][value="' + value + '"]');

            if (radio) {
                radio.checked = true;
            }
        }

        function previewCustomerAvatar(input) {
            const file = input.files && input.files[0];

            if (!file) {
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ảnh không được vượt quá 2MB.');
                input.value = '';
                return;
            }

            const wrapper = input.closest('.customer-edit-avatar-box');
            const preview = wrapper ? wrapper.querySelector('.customer-avatar-preview') : null;
            const placeholder = wrapper ? wrapper.querySelector('.customer-avatar-placeholder') : null;

            if (!preview || !placeholder) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };

            reader.readAsDataURL(file);
        }

        function setCustomerAvatarPreview(form, url) {
            const input = form.querySelector('.customer-avatar-input');
            const preview = form.querySelector('.customer-avatar-preview');
            const placeholder = form.querySelector('.customer-avatar-placeholder');

            if (input) {
                input.value = '';
            }

            if (!preview || !placeholder) {
                return;
            }

            if (url) {
                preview.src = url;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            } else {
                preview.src = '';
                preview.style.display = 'none';
                placeholder.style.display = 'flex';
            }
        }

        function resetCustomerAvatarPreview(form) {
            setCustomerAvatarPreview(form, '');
        }

        function toggleCustomerTypeFields(form) {
            const type = form.querySelector('[name="customer_type"]:checked')?.value || 'personal';
            const taxInput = form.querySelector('[name="invoice_tax_code"]');
            const taxField = taxInput ? taxInput.closest('.form-field') : null;

            if (taxField) {
                taxField.style.display = type === 'business' ? '' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const createForm = document.getElementById('customerCreateForm');
            const editForm = document.getElementById('customerEditForm');

            if (createForm) {
                createForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    await submitCustomerAjaxForm(
                        createForm,
                        showCustomerCreateAlert,
                        'Tạo khách hàng thành công.',
                        closeCustomerCreateModal
                    );
                });
            }

            if (editForm) {
                editForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    await submitCustomerAjaxForm(
                        editForm,
                        showCustomerEditAlert,
                        'Cập nhật khách hàng thành công.',
                        closeCustomerEditModal
                    );
                });
            }
        });

        async function submitCustomerAjaxForm(form, alertCallback, successMessage, closeCallback) {
            const submitButton = form.querySelector('.modal-save-btn');
            const originalText = submitButton ? submitButton.textContent : 'Lưu';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Đang lưu...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok || data.success === false) {
                    let message = data.message || 'Không thể lưu khách hàng.';

                    if (data.errors) {
                        const firstError = Object.values(data.errors).flat()[0];
                        if (firstError) {
                            message = firstError;
                        }
                    }

                    alertCallback(message, 'error');
                    return;
                }

                alertCallback(data.message || successMessage, 'success');

                await refreshCustomerTableWithoutReload();

                setTimeout(function () {
                    if (typeof closeCallback === 'function') {
                        closeCallback();
                    }

                    showCustomerFloatingToast(data.message || successMessage, 'success');
                }, 350);
            } catch (error) {
                alertCallback('Không gửi được dữ liệu. Kiểm tra lại kết nối/server nha.', 'error');
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            }
        }

        async function refreshCustomerTableWithoutReload() {
            try {
                const response = await fetch(window.location.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newTbody = doc.querySelector('.customer-table tbody');
                const currentTbody = document.querySelector('.customer-table tbody');

                if (newTbody && currentTbody) {
                    currentTbody.innerHTML = newTbody.innerHTML;
                }

                const newTotal = doc.querySelector('.total-text');
                const currentTotal = document.querySelector('.total-text');

                if (newTotal && currentTotal) {
                    currentTotal.innerHTML = newTotal.innerHTML;
                }

                const newPagination = doc.querySelector('.pagination-row');
                const currentPagination = document.querySelector('.pagination-row');

                if (newPagination && currentPagination) {
                    currentPagination.innerHTML = newPagination.innerHTML;
                }
            } catch (error) {
                console.warn('Không refresh được bảng khách hàng bằng Ajax.', error);
            }
        }

        function showCustomerFloatingToast(message, type = 'success') {
            let toast = document.getElementById('customerFloatingToast');

            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'customerFloatingToast';
                toast.style.position = 'fixed';
                toast.style.right = '18px';
                toast.style.bottom = '20px';
                toast.style.zIndex = '20000';
                toast.style.maxWidth = '360px';
                toast.style.padding = '12px 16px';
                toast.style.borderRadius = '8px';
                toast.style.color = '#fff';
                toast.style.fontSize = '13px';
                toast.style.fontWeight = '800';
                toast.style.boxShadow = '0 12px 30px rgba(0,0,0,.18)';
                toast.style.transition = '.2s';
                document.body.appendChild(toast);
            }

            toast.textContent = message;
            toast.style.display = 'block';
            toast.style.background = type === 'error' ? '#dc2626' : '#16a34a';

            setTimeout(function () {
                toast.style.display = 'none';
            }, 2200);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeCustomerCreateModal();
                closeCustomerEditModal();
            }
        });

        // ===== AJAX Filter + Search Khách hàng =====
(function () {
    const searchInput = document.getElementById('customerSearchInput');
    const importInput = document.getElementById('customerImportInput');

    // Auto submit import
    importInput?.addEventListener('change', function () {
        if (this.files.length > 0) {
            document.getElementById('customerImportForm').submit();
        }
    });

    // Trạng thái filter hiện tại
   const filterState = {
        keyword: '',
        gender: '',
        status: '',
        customer_group: '',
        customer_type: '',
        created_from: '',
        created_to: '',
        birthday_from: '',
        birthday_to: '',
        transaction_from: '',
        transaction_to: '',
        sale_from: '',
        sale_to: '',
        page: 1,
    };

    let searchTimer = null;

    // Search input
    searchInput?.addEventListener('input', function () {
        clearTimeout(searchTimer);
        filterState.keyword = this.value;
        filterState.page = 1;
        searchTimer = setTimeout(() => loadCustomers(), 400);
    });

    // Pill buttons (Giới tính, Trạng thái, Loại KH)
    document.querySelectorAll('.pill-group button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const group = this.closest('.filter-group');
            group.querySelectorAll('.pill-group button').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const label = group.querySelector('h3')?.textContent?.trim() || '';
            const value = this.textContent.trim();

            if (label.includes('Giới tính')) {
                filterState.gender = value === 'Tất cả' ? '' : value;
            } else if (label.includes('Trạng thái')) {
                filterState.status = value === 'Tất cả' ? '' : (value === 'Đang hoạt động' ? 'active' : 'inactive');
            } else if (label.includes('Loại khách hàng')) {
                filterState.customer_type = value === 'Tất cả' ? '' : (value === 'Cá nhân' ? 'personal' : 'business');
            }

            filterState.page = 1;
            loadCustomers();
        });
    });

 // Select nhóm khách hàng
    document.querySelector('.customer-filter select.filter-input')?.addEventListener('change', function () {
        filterState.customer_group = this.value === 'Tất cả các nhóm' ? '' : this.value;
        filterState.page = 1;
        loadCustomers();
    });


    // ===== CUSTOMER_KIOT_TIME_FILTER_V2_BEGIN =====
    (function initCustomerKiotTimeFilters() {
        const configs = {
            created: {
                group: 'created',
                fromState: 'created_from',
                toState: 'created_to',
                fromInput: 'createdFrom',
                toInput: 'createdTo',
                kind: 'past'
            },
            birthday: {
                group: 'birthday',
                fromState: 'birthday_from',
                toState: 'birthday_to',
                fromInput: 'birthdayFrom',
                toInput: 'birthdayTo',
                kind: 'future'
            },
            transaction: {
                group: 'transaction',
                fromState: 'transaction_from',
                toState: 'transaction_to',
                fromInput: 'transactionFrom',
                toInput: 'transactionTo',
                kind: 'past'
            },
            sales: {
                group: 'sales',
                fromState: 'sale_from',
                toState: 'sale_to',
                fromInput: 'saleFrom',
                toInput: 'saleTo',
                kind: 'past'
            }
        };

        const states = {
            created: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' },
            birthday: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' },
            transaction: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' },
            sales: { mode: 'quick', preset: 'all', label: 'Toàn thời gian', from: '', to: '' }
        };

        const style = document.createElement('style');
        style.id = 'customer-kiot-time-filter-style';
        style.textContent = `
            .customer-date-trigger{
                width:100%; min-height:36px; margin-top:6px; padding:7px 10px;
                border:1px solid #d5deea; border-radius:6px; background:#fff;
                color:#334155; font:inherit; cursor:pointer; box-sizing:border-box;
                display:flex; align-items:center; justify-content:space-between;
            }
            .customer-date-trigger:hover,
            .customer-date-trigger.is-open{border-color:var(--app-primary,#a855c7);}
            .customer-date-trigger>span{display:flex;align-items:center;gap:8px;min-width:0;}
            .customer-date-trigger b{font-size:19px;font-weight:400;line-height:1;color:#475569;}
            .customer-date-radio{
                width:16px;height:16px;flex:0 0 16px;border:1.5px solid #94a3b8;
                border-radius:50%;background:#fff;position:relative;box-sizing:border-box;
            }
            .customer-date-radio.active{border-color:var(--app-primary,#a855c7);}
            .customer-date-radio.active:after{
                content:"";position:absolute;inset:3px;border-radius:50%;
                background:var(--app-primary,#a855c7);
            }
            .customer-date-calendar-icon{width:17px;height:17px;display:block;}
            .customer-date-popup{
                position:fixed;z-index:1000000;display:none;background:#fff;
                border:1px solid #e2e8f0;border-radius:10px;
                box-shadow:0 18px 45px rgba(15,23,42,.22);
                color:#1f2937;
            }
            .customer-date-popup.open{display:block;}
            #customerDateQuickPopup{width:710px;max-width:calc(100vw - 24px);padding:18px 16px 12px;}
            .customer-date-quick-grid{
                display:grid;grid-template-columns:repeat(5,minmax(105px,1fr));gap:20px;
            }
            .customer-date-quick-col h4{margin:0 0 12px;font-size:14px;font-weight:700;}
            .customer-date-preset{
                display:block;width:max-content;max-width:100%;margin:0 0 8px;
                padding:6px 13px;border:1px solid #d7dde6;border-radius:18px;
                background:#fff;color:#475569;font:inherit;font-size:13px;
                white-space:nowrap;cursor:pointer;
            }
            .customer-date-preset:hover,
            .customer-date-preset.selected{
                border-color:var(--app-primary,#a855c7);
                background:var(--app-primary,#a855c7);color:#fff;
            }
            #customerDateCalendarPopup{
                width:610px;max-width:calc(100vw - 24px);overflow:hidden;
            }
            .customer-date-summary{padding:15px 16px 8px;color:#64748b;font-size:13px;}
            .customer-date-summary strong{color:#1f2937;}
            .customer-date-months{
                display:grid;grid-template-columns:repeat(2,minmax(0,1fr));
                padding:4px 14px 10px;
            }
            .customer-date-month{padding:0 10px;}
            .customer-date-month+.customer-date-month{border-left:1px solid #edf0f4;}
            .customer-date-month-head{
                min-height:42px;display:grid;grid-template-columns:34px 1fr 34px;
                align-items:center;border-bottom:1px solid #e5e7eb;
            }
            .customer-date-month-head strong{text-align:center;font-size:14px;}
            .customer-date-nav{
                width:30px;height:30px;border:0;border-radius:6px;background:transparent;
                color:#475569;font-size:22px;cursor:pointer;
            }
            .customer-date-nav:hover{background:#f1f5f9;}
            .customer-date-week,.customer-date-days{
                display:grid;grid-template-columns:repeat(7,1fr);
            }
            .customer-date-week span{
                padding:10px 0 6px;text-align:center;color:#94a3b8;font-size:12px;
            }
            .customer-date-day{
                width:34px;height:34px;justify-self:center;margin:1px 0;padding:0;
                border:0;border-radius:50%;background:transparent;color:#1f2937;
                font-size:13px;cursor:pointer;
            }
            .customer-date-day:hover{background:#f3e8ff;color:var(--app-primary,#a855c7);}
            .customer-date-day.other{color:#a0aec0;}
            .customer-date-day.in-range{border-radius:0;background:#f3e8ff;color:#7e22ce;}
            .customer-date-day.start,.customer-date-day.end{
                border-radius:50%;background:var(--app-primary,#a855c7);
                color:#fff;font-weight:700;
            }
            .customer-date-footer{
                min-height:60px;padding:10px 16px;border-top:1px solid #e5e7eb;
                display:flex;align-items:center;gap:8px;
            }
            .customer-date-footer .spacer{flex:1;}
            .customer-date-today{border:0;background:transparent;color:var(--app-primary,#a855c7);font:inherit;cursor:pointer;}
            .customer-date-cancel,.customer-date-apply{
                min-height:38px;padding:0 16px;border-radius:7px;font:inherit;
                font-weight:600;cursor:pointer;
            }
            .customer-date-cancel{border:1px solid #cbd5e1;background:#fff;color:#334155;}
            .customer-date-apply{
                border:1px solid var(--app-primary,#a855c7);
                background:var(--app-primary,#a855c7);color:#fff;
            }
            .customer-date-apply:disabled{opacity:.45;cursor:not-allowed;}
            @media(max-width:820px){
                #customerDateQuickPopup{width:calc(100vw - 20px);max-height:70vh;overflow:auto;}
                .customer-date-quick-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
                #customerDateCalendarPopup{width:calc(100vw - 20px);max-height:78vh;overflow:auto;}
                .customer-date-months{grid-template-columns:1fr;}
                .customer-date-month+.customer-date-month{display:none;}
            }
        `;
        document.head.appendChild(style);

        document.body.insertAdjacentHTML('beforeend', `
            <div id="customerDateQuickPopup" class="customer-date-popup">
                <div id="customerDateQuickGrid" class="customer-date-quick-grid"></div>
            </div>
            <div id="customerDateCalendarPopup" class="customer-date-popup">
                <div class="customer-date-summary">
                    Từ ngày: <strong id="customerDateFromText">--/--/----</strong>
                    &nbsp;-&nbsp; Đến ngày: <strong id="customerDateToText">--/--/----</strong>
                </div>
                <div class="customer-date-months">
                    <div id="customerDateMonthLeft" class="customer-date-month"></div>
                    <div id="customerDateMonthRight" class="customer-date-month"></div>
                </div>
                <div class="customer-date-footer">
                    <button type="button" id="customerDateToday" class="customer-date-today">Hôm nay</button>
                    <span class="spacer"></span>
                    <button type="button" id="customerDateCancel" class="customer-date-cancel">Bỏ qua</button>
                    <button type="button" id="customerDateApply" class="customer-date-apply">Áp dụng</button>
                </div>
            </div>
        `);

        const quickPopup = document.getElementById('customerDateQuickPopup');
        const quickGrid = document.getElementById('customerDateQuickGrid');
        const calendarPopup = document.getElementById('customerDateCalendarPopup');
        let activeKey = null;
        let activeMode = null;
        let visibleMonth = null;
        let draftFrom = null;
        let draftTo = null;

        const weekNames = ['T2','T3','T4','T5','T6','T7','CN'];
        const monthNames = ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6','Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];

        const quickSets = {
            past: [
                ['Theo ngày', [['today','Hôm nay'],['yesterday','Hôm qua']]],
                ['Theo tuần', [['this_week','Tuần này'],['last_week','Tuần trước'],['last_7_days','7 ngày qua']]],
                ['Theo tháng', [['this_month','Tháng này'],['last_month','Tháng trước'],['last_30_days','30 ngày qua']]],
                ['Theo quý', [['this_quarter','Quý này'],['last_quarter','Quý trước']]],
                ['Theo năm', [['this_year','Năm nay'],['last_year','Năm trước'],['all','Toàn thời gian']]]
            ],
            future: [
                ['Theo ngày', [['today','Hôm nay'],['yesterday','Hôm qua'],['tomorrow','Ngày mai']]],
                ['Theo tuần', [['this_week','Tuần này'],['last_week','Tuần trước'],['next_week','Tuần sau']]],
                ['Theo tháng', [['this_month','Tháng này'],['last_month','Tháng trước'],['next_month','Tháng tới']]],
                ['Theo quý', [['this_quarter','Quý này'],['last_quarter','Quý trước'],['next_quarter','Quý sau']]],
                ['Theo năm', [['this_year','Năm nay'],['next_year','Năm sau'],['all','Toàn thời gian']]]
            ]
        };

        function cloneDate(date) {
            return date ? new Date(date.getFullYear(), date.getMonth(), date.getDate()) : null;
        }
        function addDays(date, amount) {
            const result = cloneDate(date);
            result.setDate(result.getDate() + amount);
            return result;
        }
        function parseIso(value) {
            if (!value) return null;
            const parts = String(value).split('-').map(Number);
            if (parts.length !== 3 || parts.some(Number.isNaN)) return null;
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }
        function toIso(date) {
            if (!date) return '';
            return [
                date.getFullYear(),
                String(date.getMonth() + 1).padStart(2,'0'),
                String(date.getDate()).padStart(2,'0')
            ].join('-');
        }
        function toDisplay(date) {
            if (!date) return '--/--/----';
            return [
                String(date.getDate()).padStart(2,'0'),
                String(date.getMonth() + 1).padStart(2,'0'),
                date.getFullYear()
            ].join('/');
        }
        function sameDate(a,b) {
            return !!a && !!b &&
                a.getFullYear() === b.getFullYear() &&
                a.getMonth() === b.getMonth() &&
                a.getDate() === b.getDate();
        }
        function between(date, from, to) {
            if (!date || !from || !to) return false;
            const value = cloneDate(date).getTime();
            return value > cloneDate(from).getTime() && value < cloneDate(to).getTime();
        }
        function startOfWeek(date) {
            const result = cloneDate(date);
            result.setDate(result.getDate() - ((result.getDay() + 6) % 7));
            return result;
        }
        function startOfMonth(date) {
            return new Date(date.getFullYear(), date.getMonth(), 1);
        }
        function endOfMonth(date) {
            return new Date(date.getFullYear(), date.getMonth() + 1, 0);
        }
        function startOfQuarter(date) {
            return new Date(date.getFullYear(), Math.floor(date.getMonth()/3)*3, 1);
        }
        function endOfQuarter(date) {
            const start = startOfQuarter(date);
            return new Date(start.getFullYear(), start.getMonth() + 3, 0);
        }
        function presetRange(preset) {
            const today = new Date();
            today.setHours(0,0,0,0);
            switch (preset) {
                case 'today': return [today,today];
                case 'yesterday': { const d=addDays(today,-1); return [d,d]; }
                case 'tomorrow': { const d=addDays(today,1); return [d,d]; }
                case 'this_week': { const d=startOfWeek(today); return [d,addDays(d,6)]; }
                case 'last_week': { const d=addDays(startOfWeek(today),-7); return [d,addDays(d,6)]; }
                case 'next_week': { const d=addDays(startOfWeek(today),7); return [d,addDays(d,6)]; }
                case 'last_7_days': return [addDays(today,-6),today];
                case 'this_month': return [startOfMonth(today),endOfMonth(today)];
                case 'last_month': {
                    const d=new Date(today.getFullYear(),today.getMonth()-1,1);
                    return [startOfMonth(d),endOfMonth(d)];
                }
                case 'next_month': {
                    const d=new Date(today.getFullYear(),today.getMonth()+1,1);
                    return [startOfMonth(d),endOfMonth(d)];
                }
                case 'last_30_days': return [addDays(today,-29),today];
                case 'this_quarter': return [startOfQuarter(today),endOfQuarter(today)];
                case 'last_quarter': {
                    const d=new Date(today.getFullYear(),today.getMonth()-3,1);
                    return [startOfQuarter(d),endOfQuarter(d)];
                }
                case 'next_quarter': {
                    const d=new Date(today.getFullYear(),today.getMonth()+3,1);
                    return [startOfQuarter(d),endOfQuarter(d)];
                }
                case 'this_year': return [new Date(today.getFullYear(),0,1),new Date(today.getFullYear(),11,31)];
                case 'last_year': return [new Date(today.getFullYear()-1,0,1),new Date(today.getFullYear()-1,11,31)];
                case 'next_year': return [new Date(today.getFullYear()+1,0,1),new Date(today.getFullYear()+1,11,31)];
                default: return [null,null];
            }
        }

        function groupElement(key) {
            return document.querySelector(`.customer-date-filter[data-date-key="${key}"]`);
        }
        function renderGroup(key, previewMode = null) {
            const group = groupElement(key);
            if (!group) return;
            const state = states[key];
            const mode = previewMode || state.mode;
            group.querySelector('[data-date-mode="quick"] .customer-date-radio')?.classList.toggle('active', mode === 'quick');
            group.querySelector('[data-date-mode="custom"] .customer-date-radio')?.classList.toggle('active', mode === 'custom');
            const label = group.querySelector('.customer-date-quick-label');
            if (label) label.textContent = state.label;
            group.querySelectorAll('.customer-date-trigger').forEach(btn => btn.classList.remove('is-open'));
            if (previewMode) group.querySelector(`[data-date-mode="${previewMode}"]`)?.classList.add('is-open');
        }
        function renderAllGroups() {
            Object.keys(configs).forEach(key => renderGroup(key));
        }
        function positionPopup(popup, trigger, preferredWidth) {
            popup.style.visibility = 'hidden';
            popup.classList.add('open');
            popup.style.width = Math.min(preferredWidth, window.innerWidth - 24) + 'px';
            const rect = trigger.getBoundingClientRect();
            const width = popup.offsetWidth;
            const height = popup.offsetHeight;
            let left = rect.right + 10;
            let top = rect.top - 8;
            if (left + width > window.innerWidth - 12) left = Math.max(12, rect.left);
            if (top + height > window.innerHeight - 12) top = Math.max(12, window.innerHeight - height - 12);
            popup.style.left = left + 'px';
            popup.style.top = top + 'px';
            popup.style.visibility = 'visible';
        }
        function closePopups() {
            quickPopup.classList.remove('open');
            calendarPopup.classList.remove('open');
            activeKey = null;
            activeMode = null;
            renderAllGroups();
        }
        function applyRange(key, mode, preset, label, from, to) {
            const config = configs[key];
            const state = states[key];
            state.mode = mode;
            state.preset = preset;
            state.label = label;
            state.from = toIso(from);
            state.to = toIso(to);
            filterState[config.fromState] = state.from;
            filterState[config.toState] = state.to;
            const fromInput = document.getElementById(config.fromInput);
            const toInput = document.getElementById(config.toInput);
            if (fromInput) fromInput.value = state.from;
            if (toInput) toInput.value = state.to;
            filterState.page = 1;
            renderGroup(key);
            loadCustomers();
        }
        function renderQuick(key) {
            const kind = configs[key].kind;
            const selected = states[key].preset;
            quickGrid.innerHTML = quickSets[kind].map(column => `
                <div class="customer-date-quick-col">
                    <h4>${column[0]}</h4>
                    ${column[1].map(item => `
                        <button type="button"
                            class="customer-date-preset ${selected === item[0] ? 'selected' : ''}"
                            data-preset="${item[0]}">${item[1]}</button>
                    `).join('')}
                </div>
            `).join('');
        }
        function monthHtml(monthDate, side) {
            const year = monthDate.getFullYear();
            const month = monthDate.getMonth();
            const first = new Date(year,month,1);
            const start = addDays(first,-((first.getDay()+6)%7));
            let days = '';
            for (let i=0;i<42;i++) {
                const date = addDays(start,i);
                const classes = ['customer-date-day'];
                if (date.getMonth() !== month) classes.push('other');
                if (between(date,draftFrom,draftTo)) classes.push('in-range');
                if (sameDate(date,draftFrom)) classes.push('start');
                if (sameDate(date,draftTo)) classes.push('end');
                days += `<button type="button" class="${classes.join(' ')}" data-date="${toIso(date)}">${date.getDate()}</button>`;
            }
            return `
                <div class="customer-date-month-head">
                    ${side === 'left' ? '<button type="button" class="customer-date-nav" data-move="-1">‹</button>' : '<span></span>'}
                    <strong>${monthNames[month]} ${year}</strong>
                    ${side === 'right' ? '<button type="button" class="customer-date-nav" data-move="1">›</button>' : '<span></span>'}
                </div>
                <div class="customer-date-week">${weekNames.map(v => `<span>${v}</span>`).join('')}</div>
                <div class="customer-date-days">${days}</div>
            `;
        }
        function renderCalendar() {
            const right = new Date(visibleMonth.getFullYear(),visibleMonth.getMonth()+1,1);
            document.getElementById('customerDateMonthLeft').innerHTML = monthHtml(visibleMonth,'left');
            document.getElementById('customerDateMonthRight').innerHTML = monthHtml(right,'right');
            document.getElementById('customerDateFromText').textContent = toDisplay(draftFrom);
            document.getElementById('customerDateToText').textContent = toDisplay(draftTo);
            document.getElementById('customerDateApply').disabled = !draftFrom || !draftTo;
        }

        document.querySelectorAll('.customer-date-trigger').forEach(trigger => {
            trigger.addEventListener('click', function(event) {
                event.preventDefault();
                event.stopPropagation();
                const group = this.closest('.customer-date-filter');
                const key = group?.dataset.dateKey;
                const mode = this.dataset.dateMode;
                if (!key || !configs[key]) return;

                const alreadyOpen = activeKey === key && activeMode === mode &&
                    (mode === 'quick' ? quickPopup.classList.contains('open') : calendarPopup.classList.contains('open'));
                if (alreadyOpen) {
                    closePopups();
                    return;
                }

                closePopups();
                activeKey = key;
                activeMode = mode;
                renderGroup(key, mode);

                if (mode === 'quick') {
                    renderQuick(key);
                    positionPopup(quickPopup,this,710);
                } else {
                    const state = states[key];
                    const today = new Date();
                    today.setHours(0,0,0,0);
                    draftFrom = parseIso(state.from) || cloneDate(today);
                    draftTo = parseIso(state.to) || cloneDate(today);
                    visibleMonth = new Date(draftFrom.getFullYear(),draftFrom.getMonth(),1);
                    renderCalendar();
                    positionPopup(calendarPopup,this,610);
                }
            });
        });

        quickPopup.addEventListener('click', function(event) {
            event.stopPropagation();
            const button = event.target.closest('[data-preset]');
            if (!button || !activeKey) return;
            const preset = button.dataset.preset;
            const label = button.textContent.trim();
            const range = presetRange(preset);
            applyRange(activeKey,'quick',preset,label,range[0],range[1]);
            closePopups();
        });

        calendarPopup.addEventListener('click', function(event) {
            event.stopPropagation();
            const move = event.target.closest('[data-move]');
            if (move) {
                visibleMonth = new Date(visibleMonth.getFullYear(),visibleMonth.getMonth()+Number(move.dataset.move),1);
                renderCalendar();
                return;
            }
            const day = event.target.closest('[data-date]');
            if (!day) return;
            const selected = parseIso(day.dataset.date);
            if (!draftFrom || (draftFrom && draftTo)) {
                draftFrom = selected;
                draftTo = null;
            } else if (selected.getTime() < draftFrom.getTime()) {
                draftTo = draftFrom;
                draftFrom = selected;
            } else {
                draftTo = selected;
            }
            renderCalendar();
        });

        document.getElementById('customerDateToday').addEventListener('click', function(event) {
            event.stopPropagation();
            const today = new Date();
            today.setHours(0,0,0,0);
            draftFrom = cloneDate(today);
            draftTo = cloneDate(today);
            visibleMonth = new Date(today.getFullYear(),today.getMonth(),1);
            renderCalendar();
        });
        document.getElementById('customerDateCancel').addEventListener('click', function(event) {
            event.stopPropagation();
            closePopups();
        });
        document.getElementById('customerDateApply').addEventListener('click', function(event) {
            event.stopPropagation();
            if (!activeKey || !draftFrom || !draftTo) return;
            applyRange(activeKey,'custom','custom','Toàn thời gian',draftFrom,draftTo);
            closePopups();
        });
        document.addEventListener('click', function(event) {
            if (!quickPopup.contains(event.target) && !calendarPopup.contains(event.target) &&
                !event.target.closest('.customer-date-trigger')) closePopups();
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closePopups();
        });
        window.addEventListener('resize', closePopups);
        renderAllGroups();
    })();
    // ===== CUSTOMER_KIOT_TIME_FILTER_V2_END =====


    document.getElementById('filterCreator')?.addEventListener('change', function () {
        filterState.created_by = this.value;
        filterState.page = 1;
        loadCustomers();
    });

    document.getElementById('filterProvince')?.addEventListener('change', function () {
        filterState.province = this.value;
        filterState.page = 1;
        loadCustomers();
    });

    async function loadCustomers() {
        const params = new URLSearchParams();
        if (filterState.keyword)       params.set('keyword', filterState.keyword);
        if (filterState.gender)        params.set('gender', filterState.gender);
        if (filterState.status)        params.set('status', filterState.status);
        if (filterState.customer_group) params.set('customer_group', filterState.customer_group);
       if (filterState.customer_type) params.set('customer_type', filterState.customer_type);
        if (filterState.created_from) params.set('created_from', filterState.created_from);
        if (filterState.created_to)   params.set('created_to', filterState.created_to);
        if (filterState.birthday_from) params.set('birthday_from', filterState.birthday_from);
        if (filterState.birthday_to)   params.set('birthday_to', filterState.birthday_to);
        if (filterState.transaction_from) params.set('transaction_from', filterState.transaction_from);
        if (filterState.transaction_to)   params.set('transaction_to', filterState.transaction_to);
        if (filterState.sale_from) params.set('sale_from', filterState.sale_from);
        if (filterState.sale_to)   params.set('sale_to', filterState.sale_to);
        if (filterState.province)      params.set('province', filterState.province);
        if (filterState.created_by)    params.set('created_by', filterState.created_by);
        if (filterState.page > 1)      params.set('page', filterState.page);
        const tbody = document.querySelector('.customer-table tbody');
        if (tbody) tbody.style.opacity = '0.5';

        try {
            const res = await fetch('{{ route("admin.customers.index") }}?' + params.toString(), {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await res.json();
            if (!data.success) return;

            // Cập nhật total
            const totalEl = document.querySelector('.total-text strong');
            if (totalEl) totalEl.textContent = data.total;

            if (!tbody) return;

            if (!data.customers.length) {
                tbody.innerHTML = `<tr><td colspan="7">
                    <div class="empty-state">
                        <div>👥</div>
                        <h3>Không tìm thấy khách hàng</h3>
                        <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
                    </div>
                </td></tr>`;
                return;
            }

            tbody.innerHTML = `
                <tr class="summary-row">
                    <td></td><td></td><td></td><td></td>
                    <td class="text-right font-bold">0</td>
                    <td class="text-right font-bold">0</td>
                    <td class="text-right font-bold">0</td>
                </tr>
                ${data.customers.map(c => `
                <tr class="customer-row" data-id="${c.id}" onclick="toggleCustomerDetail(${c.id})">
                    <td class="text-center">
                        <input type="checkbox" class="customer-row-check" onclick="event.stopPropagation()">
                    </td>
                    <td class="code-col">${c.code || '---'}</td>
                    <td>
                        <div class="customer-name-cell">
                            <div class="customer-avatar">
                                ${c.avatar_url
                                    ? `<img src="${c.avatar_url}" alt="${c.name}">`
                                    : (c.name || 'K').charAt(0).toUpperCase()
                                }
                            </div>
                            <div><div class="customer-name">${c.name || ''}</div></div>
                        </div>
                    </td>
                    <td>${c.phone || '---'}</td>
                    <td class="text-right">0</td>
                    <td class="text-right">0</td>
                    <td class="text-right">0</td>
                </tr>`).join('')}
            `;

        } catch (e) {
            console.error('Lỗi load khách hàng:', e);
        } finally {
            if (tbody) tbody.style.opacity = '1';
        }
    }
})();


    // ===== Tạo nhóm khách hàng nhanh =====
function openCustomerGroupModal() {
    document.getElementById('customerGroupModal').classList.remove('hidden');
    document.getElementById('customerGroupNameInput').value = '';
    setTimeout(() => document.getElementById('customerGroupNameInput').focus(), 50);
}

function closeCustomerGroupModal() {
    document.getElementById('customerGroupModal').classList.add('hidden');
}

async function saveCustomerGroup() {
    const input = document.getElementById('customerGroupNameInput');
    const name = input.value.trim();
    if (!name) { input.focus(); return; }

    const btn = document.getElementById('saveCustomerGroupBtn');
    btn.disabled = true;
    btn.textContent = 'Đang lưu...';

    // Lưu vào select nhóm KH
    const select = document.querySelector('.customer-filter select.filter-input');
    if (select) {
        const option = document.createElement('option');
        option.value = name;
        option.textContent = name;
        select.appendChild(option);
    }

    // Lưu vào select trong modal tạo/sửa KH
    document.querySelectorAll('select[name="customer_group"]').forEach(sel => {
        const exists = Array.from(sel.options).find(o => o.value === name);
        if (!exists) {
            const opt = document.createElement('option');
            opt.value = name;
            opt.textContent = name;
            sel.appendChild(opt);
        }
        sel.value = name;
    });

    closeCustomerGroupModal();
    showCustomerFloatingToast('Đã thêm nhóm: ' + name);

    btn.disabled = false;
    btn.textContent = 'Lưu';
}

   function custInjectCss() {
            if (document.getElementById('cust-subtab-css')) return;
            const s = document.createElement('style');
            s.id = 'cust-subtab-css';
            s.textContent =
                '.customer-pane.hidden{display:none;}' +
                '.cust-sub-table{width:100%;border-collapse:collapse;font-size:13px;}' +
                '.cust-sub-table th{text-align:left;padding:8px 10px;background:var(--app-soft,#f1f5f9);color:#0f172a;font-weight:700;border-bottom:1px solid var(--app-border,#e2e8f0);white-space:nowrap;}' +
                '.cust-sub-table td{padding:8px 10px;border-bottom:1px solid #edf2f7;}' +
                '.cust-sub-table .text-right{text-align:right;}' +
                '.cust-empty{text-align:center;color:#94a3b8;padding:32px 12px;font-size:14px;line-height:1.8;}' +
                '.cust-tab-loading{text-align:center;color:#94a3b8;padding:24px;font-size:13px;}';
            document.head.appendChild(s);
        }

        function escapeCustHtml(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
            });
        }

        function formatCustMoney(n) {
            return Number(n || 0).toLocaleString('vi-VN');
        }

        function switchCustomerDetailTab(btn, customerId, tab) {
            custInjectCss();
            const box = btn.closest('.customer-detail-box');
            if (!box) return;
            box.querySelectorAll('.detail-tabs button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            box.querySelectorAll('.customer-pane').forEach(function (p) {
              p.style.display = (p.getAttribute('data-pane') === tab) ? '' : 'none';
            });
            if (tab === 'addr') loadCustomerAddresses(customerId);
            if (tab === 'debt') loadCustomerDebts(customerId);
        }

        async function loadCustomerAddresses(customerId) {
            const wrap = document.getElementById('custAddrWrap-' + customerId);
            if (!wrap) return;
            wrap.innerHTML = '<div class="cust-tab-loading">Đang tải...</div>';
            try {
                const res = await fetch('/admin/customers/' + customerId + '/addresses', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                const list = (data && data.addresses) ? data.addresses : [];
                if (!list.length) {
                    wrap.innerHTML = '<div class="cust-empty">📭<br>Không tìm thấy kết quả phù hợp</div>';
                    return;
                }
                let html = '<table class="cust-sub-table"><thead><tr>'
                    + '<th>Tên địa chỉ</th><th>Tên người nhận</th><th>Số điện thoại</th><th>Địa chỉ nhận</th><th>Ngày tạo</th>'
                    + '</tr></thead><tbody>';
                list.forEach(function (a) {
                    html += '<tr>'
                        + '<td>' + escapeCustHtml(a.label) + '</td>'
                        + '<td>' + escapeCustHtml(a.receiver_name) + '</td>'
                        + '<td>' + escapeCustHtml(a.phone) + '</td>'
                        + '<td>' + escapeCustHtml(a.address) + '</td>'
                        + '<td>' + escapeCustHtml(a.created_at) + '</td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
                wrap.innerHTML = html;
            } catch (e) {
                wrap.innerHTML = '<div class="cust-empty">Không tải được dữ liệu.</div>';
            }
        }

        async function loadCustomerDebts(customerId) {
            const wrap = document.getElementById('custDebtWrap-' + customerId);
            if (!wrap) return;
            wrap.innerHTML = '<div class="cust-tab-loading">Đang tải...</div>';
            try {
                const res = await fetch('/admin/customers/' + customerId + '/debts', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                const list = (data && data.transactions) ? data.transactions : [];
                if (!list.length) {
                    wrap.innerHTML = '<div class="cust-empty">📭<br>Không tìm thấy kết quả phù hợp</div>';
                    return;
                }
                let html = '<table class="cust-sub-table"><thead><tr>'
                    + '<th>Mã phiếu</th><th>Thời gian</th><th>Loại</th><th class="text-right">Giá trị</th><th class="text-right">Dư nợ khách hàng</th>'
                    + '</tr></thead><tbody>';
                list.forEach(function (t) {
                    html += '<tr>'
                        + '<td>' + escapeCustHtml(t.code) + '</td>'
                        + '<td>' + escapeCustHtml(t.time) + '</td>'
                        + '<td>' + escapeCustHtml(t.type) + '</td>'
                        + '<td class="text-right">' + formatCustMoney(t.value) + '</td>'
                        + '<td class="text-right">' + formatCustMoney(t.debt) + '</td>'
                        + '</tr>';
                });
                html += '</tbody></table>';
                wrap.innerHTML = html;
            } catch (e) {
                wrap.innerHTML = '<div class="cust-empty">Không tải được dữ liệu.</div>';
            }
        }

        function openCustomerAddrModal(customerId) {
            window._custAddrCurrentId = customerId;
            document.getElementById('custAddrLabel').value = '';
            document.getElementById('custAddrReceiver').value = '';
            document.getElementById('custAddrPhone').value = '';
            document.getElementById('custAddrAddress').value = '';
            document.getElementById('customerAddrModal').classList.remove('hidden');
        }

        function closeCustomerAddrModal() {
            document.getElementById('customerAddrModal').classList.add('hidden');
        }

        async function saveCustomerAddr() {
            if (!window._custAddrCurrentId) return;
            const btn = document.getElementById('saveCustAddrBtn');
            btn.disabled = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value || '';
            try {
                const res = await fetch('/admin/customers/' + window._custAddrCurrentId + '/addresses', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        label: document.getElementById('custAddrLabel').value.trim(),
                        receiver_name: document.getElementById('custAddrReceiver').value.trim(),
                        phone: document.getElementById('custAddrPhone').value.trim(),
                        address: document.getElementById('custAddrAddress').value.trim()
                    })
                });
                const data = await res.json().catch(function () { return {}; });
                if (!res.ok || !data.success) {
                    if (typeof showCustomerFloatingToast === 'function') showCustomerFloatingToast(data.message || 'Không lưu được địa chỉ.');
                    return;
                }
                closeCustomerAddrModal();
                if (typeof showCustomerFloatingToast === 'function') showCustomerFloatingToast('Đã thêm địa chỉ.');
                loadCustomerAddresses(window._custAddrCurrentId);
            } catch (e) {
                if (typeof showCustomerFloatingToast === 'function') showCustomerFloatingToast('Lỗi kết nối.');
            } finally {
                btn.disabled = false;
            }
        }

        async function toggleCustomerStatus(btn) {
            const id = btn.dataset.id;
            const isActive = btn.dataset.status === '1';

           const _ok = await appConfirm(isActive
                ? 'Bạn có chắc chắn muốn ngừng hoạt động khách hàng này? Thông tin và giao dịch của khách hàng này vẫn sẽ được giữ.'
                : 'Kích hoạt lại khách hàng này?');
            if (!_ok) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value || '';

            btn.disabled = true;
            try {
                const res = await fetch('/admin/customers/' + id + '/toggle-status', {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await res.json();
                if (!data.success) { alert(data.message || 'Không cập nhật được.'); return; }

                btn.dataset.status = data.status ? '1' : '0';
                btn.innerHTML = data.status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại';

                const statusText = document.querySelector('.customer-status-' + id);
                if (statusText) statusText.textContent = data.status ? 'Đang hoạt động' : 'Ngừng hoạt động';

                if (typeof showCustomerFloatingToast === 'function') {
                    showCustomerFloatingToast(data.message);
                } else {
                    alert(data.message);
                }
            } catch (e) {
                alert('Lỗi kết nối. Vui lòng thử lại.');
            } finally {
                btn.disabled = false;
            }
        }
    </script>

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
<script>
        const VN_CITIES = @json($cities);
        const VN_WARDS = @json($wardsByCity);
        const vnCombos = {};

        function vnInjectCss() {
            if (document.getElementById('vn-combo-css')) return;
            const s = document.createElement('style');
            s.id = 'vn-combo-css';
            s.textContent =
                '.vn-combo{position:relative;}' +
                '.vn-combo-search{width:100%;height:40px;padding:0 12px;border:1px solid var(--app-border,#cbd5e1);border-radius:6px;background:#fff;color:#0f172a;font-size:14px;outline:none;box-sizing:border-box;}' +
                '.vn-combo-search:focus{border-color:var(--app-primary,#2563eb);}' +
                '.vn-combo-list{position:absolute;z-index:60;left:0;right:0;top:100%;margin-top:4px;max-height:240px;overflow-y:auto;background:#fff;border:1px solid var(--app-border,#cbd5e1);border-radius:8px;box-shadow:0 10px 30px rgba(15,23,42,.12);}' +
                '.vn-combo-item{padding:8px 12px;font-size:14px;cursor:pointer;color:#0f172a;}' +
                '.vn-combo-item:hover{background:var(--app-soft,#f1f5f9);}' +
                '.vn-combo-empty{padding:10px 12px;font-size:13px;color:#94a3b8;}';
            document.head.appendChild(s);
        }

        function vnBuildCombo(holderId, options, placeholder, onSelect) {
            const orig = document.getElementById(holderId);
            if (!orig || orig.dataset.vnReady === '1') return;
            const name = orig.getAttribute('name') || '';

            const wrap = document.createElement('div');
            wrap.className = 'vn-combo';
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.id = holderId;
            hidden.name = name;
            hidden.dataset.vnReady = '1';
            const search = document.createElement('input');
            search.type = 'text';
            search.className = 'vn-combo-search';
            search.placeholder = placeholder || '';
            search.autocomplete = 'off';
            const list = document.createElement('div');
            list.className = 'vn-combo-list';
            list.style.display = 'none';

            wrap.appendChild(hidden);
            wrap.appendChild(search);
            wrap.appendChild(list);
            orig.replaceWith(wrap);

            const combo = { hidden: hidden, search: search, list: list, wrap: wrap, options: options || [], onSelect: onSelect };
            vnCombos[holderId] = combo;

            function render(filter) {
                const f = (filter || '').toLowerCase().trim();
                const items = combo.options.filter(function (o) { return o.toLowerCase().indexOf(f) !== -1; });
                list.innerHTML = items.length
                    ? items.map(function (o) { return '<div class="vn-combo-item" data-v="' + o + '">' + o + '</div>'; }).join('')
                    : '<div class="vn-combo-empty">Không có kết quả</div>';
            }

            search.addEventListener('focus', function () { render(''); list.style.display = 'block'; search.select(); });
            search.addEventListener('input', function () { render(search.value); list.style.display = 'block'; });
            search.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const first = list.querySelector('.vn-combo-item');
                    if (first) { vnComboSet(holderId, first.getAttribute('data-v'), true); list.style.display = 'none'; }
                }
            });
            list.addEventListener('mousedown', function (e) {
                const it = e.target.closest('.vn-combo-item');
                if (!it) return;
                e.preventDefault();
                vnComboSet(holderId, it.getAttribute('data-v'), true);
                list.style.display = 'none';
            });
            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) { list.style.display = 'none'; search.value = hidden.value; }
            });
        }

        function vnComboSetOptions(holderId, options) {
            const c = vnCombos[holderId];
            if (c) c.options = options || [];
        }

        function vnComboSet(holderId, value, fireSelect) {
            const c = vnCombos[holderId];
            if (!c) return;
            const v = (!value || c.options.indexOf(value) !== -1) ? (value || '') : '';
            c.hidden.value = v;
            c.search.value = v;
            if (fireSelect && typeof c.onSelect === 'function') c.onSelect(v);
        }

        function vnSetupCascade(provinceId, wardId) {
            vnBuildCombo(provinceId, VN_CITIES.map(function (c) { return c.name; }), 'Chọn Tỉnh/Thành phố', function (val) {
                const city = VN_CITIES.find(function (c) { return c.name === val; });
                const wards = (city && VN_WARDS[city.id]) ? VN_WARDS[city.id] : [];
                vnComboSetOptions(wardId, wards);
                vnComboSet(wardId, '', false);
            });
            vnBuildCombo(wardId, [], 'Chọn Phường/Xã', null);
        }

        document.addEventListener('DOMContentLoaded', function () {
            vnInjectCss();
            vnSetupCascade('create_customer_province', 'create_customer_ward');
            vnSetupCascade('edit_customer_province', 'edit_customer_ward');
        });
    </script>
<script>
        function customerBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function customerHeaderCheck() {
            return document.querySelector('.customer-table thead input[type="checkbox"]');
        }
        function customerGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.customer-row-check'));
        }
        function customerUpdateBulkBar() {
            const checks = customerGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('customerBulkBar');
            const count = document.getElementById('customerSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = customerHeaderCheck();
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('customer-row-check')) {
                customerUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = customerHeaderCheck();
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    customerGetChecks().forEach(function (c) { c.checked = all.checked; });
                    customerUpdateBulkBar();
                });
            }
        });
        async function customerBulkDelete() {
            const ids = customerGetChecks().filter(function (c) { return c.checked; })
                .map(function (c) { const tr = c.closest('tr'); return tr ? tr.getAttribute('data-id') : null; })
                .filter(function (v) { return v; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' khách hàng đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa khách hàng', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('{{ route("admin.customers.bulk-destroy") }}', {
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
                    customerBulkToast(result.message || 'Không thể xóa khách hàng.', true);
                    return;
                }
                customerBulkToast(result.message || 'Đã xóa khách hàng.');
                const all = customerHeaderCheck();
                if (all) all.checked = false;
                if (typeof loadCustomers === 'function') { await loadCustomers(); }
                customerUpdateBulkBar();
            } catch (e) {
                customerBulkToast('Có lỗi khi xóa.', true);
            }
        }
    </script>
@endsection

{{-- CUSTOMER_CREATE_MODAL_WIDE_BEGIN --}}
@push('styles')
<style>
/*
 * Chỉ chỉnh popup Tạo/Thêm khách hàng.
 * Không ảnh hưởng popup sửa khách hàng, AJAX, controller hoặc database.
 */
#customerCreateModal .customer-edit-dialog {
    width: min(1240px, calc(100vw - 56px)) !important;
    max-width: 1240px !important;
    min-width: 900px !important;
    max-height: 88vh !important;
    border-radius: 10px !important;
}

/* Phần đầu: hai cột thông tin + ảnh đại diện */
#customerCreateModal .customer-edit-top-grid {
    grid-template-columns:
        minmax(0, 1.2fr)
        minmax(0, 1.2fr)
        180px !important;
    column-gap: 18px !important;
    row-gap: 14px !important;
    align-items: start !important;
}

/* Các hàng hai cột bên dưới */
#customerCreateModal .customer-edit-grid.two-cols {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    column-gap: 18px !important;
    row-gap: 14px !important;
}

/* Nội dung có khoảng thở giống Kiot */
#customerCreateModal .customer-edit-body {
    padding: 18px 24px 24px !important;
}

/* Header và footer thẳng hàng với nội dung */
#customerCreateModal .customer-edit-header,
#customerCreateModal .customer-edit-footer {
    padding-left: 24px !important;
    padding-right: 24px !important;
}

/* Ảnh đại diện lớn và cân đối hơn */
#customerCreateModal .customer-edit-avatar-box {
    width: 170px !important;
    min-width: 170px !important;
    height: 170px !important;
    justify-self: end !important;
}

/* Các khối Địa chỉ, Nhóm KH, Xuất hóa đơn */
#customerCreateModal .customer-edit-section {
    margin-top: 16px !important;
    padding: 14px 16px 16px !important;
    border-radius: 8px !important;
}

/* Ô nhập liệu cân đối */
#customerCreateModal .form-field input:not([type="radio"]):not([type="checkbox"]),
#customerCreateModal .form-field select,
#customerCreateModal .form-field textarea {
    width: 100% !important;
    min-width: 0 !important;
}

/* Màn hình nhỏ vẫn không bị tràn */
@media (max-width: 1100px) {
    #customerCreateModal .customer-edit-dialog {
        width: calc(100vw - 24px) !important;
        min-width: 0 !important;
        max-height: 92vh !important;
    }

    #customerCreateModal .customer-edit-top-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    #customerCreateModal .customer-edit-avatar-box {
        grid-column: 1 / -1;
        justify-self: center !important;
    }
}

@media (max-width: 700px) {
    #customerCreateModal .customer-edit-top-grid,
    #customerCreateModal .customer-edit-grid.two-cols {
        grid-template-columns: 1fr !important;
    }

    #customerCreateModal .customer-edit-body {
        padding: 14px 16px 18px !important;
    }

    #customerCreateModal .customer-edit-header,
    #customerCreateModal .customer-edit-footer {
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
}
</style>
@endpush
{{-- CUSTOMER_CREATE_MODAL_WIDE_END --}}
