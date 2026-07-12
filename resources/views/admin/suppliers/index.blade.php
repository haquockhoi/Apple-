@extends('layouts.admin')

@section('title', 'Nhà cung cấp | Apple Admin')
@section('page-title', 'Nhà cung cấp')

@section('content')
    <div class="kiot-supplier-page">
        <div class="kiot-page-header">
            <div>
                <h1>Nhà cung cấp</h1>
                <p>Quản lý thông tin nhà cung cấp laptop, linh kiện, phụ kiện và công nợ.</p>
            </div>

            <div class="kiot-actions">
                <button type="button" class="kiot-btn-primary-outline" onclick="openSupplierCreateModal()">
                    + Nhà cung cấp
                </button>

              <form id="supplierImportForm" action="{{ route('admin.suppliers.import') }}" method="POST" enctype="multipart/form-data" style="display:inline;">
                    @csrf
                    <input id="supplierImportInput" type="file" name="import_file" accept=".csv,.txt" style="display:none;" onchange="this.form.submit()">
                    <button type="button" class="kiot-btn-normal" onclick="document.getElementById('supplierImportInput').click()">📥 Import file</button>
                </form>
                <a href="{{ route('admin.suppliers.export') }}" class="kiot-btn-normal" style="text-decoration:none;">📤 Xuất file</a>
               
            </div>
        </div>

        @if (session('success'))
            <div class="kiot-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="kiot-page-layout">
            <aside class="kiot-filter-panel">
                <div class="filter-group">
                    <div class="filter-title-row">
                       <h3>Nhóm nhà cung cấp</h3>
                        <a href="#" onclick="openSupplierGroupModal(); return false;">Tạo mới</a>
                    </div>

                   <select class="kiot-input" id="supplierGroupFilter" onchange="onSupplierGroupChange()">
                        <option value="">Tất cả các nhóm</option>
                        @foreach ($supplierGroups as $group)
                            <option value="{{ $group }}">{{ $group }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <h3>Tổng mua</h3>

                    <label class="kiot-money-line">
                        <span>Từ</span>
                        <input type="text" placeholder="Nhập giá trị">
                    </label>

                    <label class="kiot-money-line">
                        <span>Tới</span>
                        <input type="text" placeholder="Nhập giá trị">
                    </label>
                </div>

                
                <div class="filter-group supplier-kiot-time-filter">
                    <h3>Thời gian</h3>

                    <input
                        type="radio"
                        id="supplierTimeAll"
                        name="supplier_time"
                        value="all"
                        hidden
                        @checked(!request('date_from') && !request('date_to'))
                    >

                    <input
                        type="radio"
                        id="supplierTimeCustom"
                        name="supplier_time"
                        value="custom"
                        hidden
                        @checked(request('date_from') || request('date_to'))
                    >

                    <button
                        type="button"
                        id="supplierQuickTimeButton"
                        class="kiot-radio-line supplier-time-button"
                        onclick="supplierOpenQuickTime(event)"
                    >
                        <span>
                            <i
                                id="supplierQuickTimeDot"
                                class="supplier-time-dot"
                            ></i>

                            <span id="supplierQuickTimeLabel">
                                Toàn thời gian
                            </span>
                        </span>

                        <b>›</b>
                    </button>

                    <button
                        type="button"
                        id="supplierCustomTimeButton"
                        class="kiot-radio-line supplier-time-button"
                        onclick="supplierOpenCustomCalendar(event)"
                    >
                        <span>
                            <i
                                id="supplierCustomTimeDot"
                                class="supplier-time-dot"
                            ></i>

                            <span>Tùy chỉnh</span>
                        </span>

                        
                        <span class="supplier-calendar-icon" aria-hidden="true">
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
                        id="supplierDateFrom"
                        value="{{ request('date_from') }}"
                    >

                    <input
                        type="hidden"
                        id="supplierDateTo"
                        value="{{ request('date_to') }}"
                    >
                </div>


                <div class="filter-group">
                    <h3>Nợ hiện tại</h3>

                    <label class="kiot-money-line">
                        <span>Từ</span>
                        <input type="text" placeholder="Nhập giá trị">
                    </label>

                    <label class="kiot-money-line">
                        <span>Tới</span>
                        <input type="text" placeholder="Nhập giá trị">
                    </label>
                </div>

                <div class="filter-group">
                    <h3>Trạng thái</h3>

                   <div class="kiot-pill-group" data-filter-group="supplier_status">
                        <button type="button" class="active" data-status="" onclick="onSupplierStatusPill(this)">Tất cả</button>
                        <button type="button" data-status="active" onclick="onSupplierStatusPill(this)">Đang hoạt động</button>
                        <button type="button" data-status="inactive" onclick="onSupplierStatusPill(this)">Ngừng hoạt động</button>
                    </div>
                </div>
            </aside>

            <section class="kiot-main-section">
                <div class="kiot-search-row">
                    <div class="kiot-search-box">
                        <span>🔍</span>
                      <input type="text" id="supplierSearch" placeholder="Theo mã, tên, số điện thoại" oninput="onSupplierSearchInput()">
                        <button type="button">⚙</button>
                    </div>

                    <div class="kiot-total-text">
                        Tổng: <strong>{{ $suppliers->total() }}</strong> nhà cung cấp
                    </div>
                </div>

                <div id="supplierBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                          <span>Đã chọn <strong id="supplierSelectedCount">0</strong> nhà cung cấp</span>
                          <button type="button" onclick="supplierBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
                      </div>
                      <div class="kiot-table-card">
                    <div class="kiot-table-wrap">
                        <table class="kiot-table">
                            <thead>
                                <tr>
                                   <th class="check-col"><input type="checkbox" id="supplierCheckAll" onclick="supplierToggleAll(this)"></th>
                                    <th>Mã nhà cung cấp</th>
                                    <th>Tên nhà cung cấp</th>
                                    <th>Điện thoại</th>
                                    <th>Email</th>
                                    <th class="text-right">Nợ cần trả hiện tại</th>
                                    <th class="text-right">Tổng mua</th>
                                </tr>
                            </thead>

                           <tbody id="supplierTableBody">
                                @if ($suppliers->count() > 0)
                                    <tr class="kiot-summary-row">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right font-bold">0</td>
                                        <td class="text-right font-bold">0</td>
                                    </tr>
                                @endif

                                @forelse ($suppliers as $supplier)
                                    @php
                                        $supplierCode = $supplier->code ?? 'NCC' . str_pad($supplier->id, 6, '0', STR_PAD_LEFT);
                                        $supplierPayload = [
                                            'id' => $supplier->id,
                                            'code' => $supplierCode,
                                            'name' => $supplier->name,
                                            'phone' => $supplier->phone,
                                            'email' => $supplier->email,
                                            'address' => $supplier->address,
                                            'province' => $supplier->province,
                                            'ward' => $supplier->ward,
                                            'supplier_group' => $supplier->supplier_group,
                                            'note' => $supplier->note,
                                            'status' => (bool) $supplier->status,
                                            'update_url' => route('admin.suppliers.update', $supplier),
                                            'delete_url' => route('admin.suppliers.destroy', $supplier),
                                        ];
                                    @endphp

                                    <tr id="supplier-row-{{ $supplier->id }}" class="kiot-supplier-row" onclick="toggleSupplierDetail({{ $supplier->id }})">
                                        <td class="text-center">
                                           <input type="checkbox" class="supplier-row-check" value="{{ $supplier->id }}" onclick="event.stopPropagation()">
                                        </td>

                                        <td class="code-col">{{ $supplierCode }}</td>

                                        <td>
                                            <div class="supplier-name-cell">
                                                <div class="supplier-avatar">
                                                    {{ mb_strtoupper(mb_substr($supplier->name, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <div class="supplier-title">{{ $supplier->name }}</div>
                                                    <div class="supplier-sub">
                                                        {{ $supplier->address ?? 'Chưa có địa chỉ' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>{{ $supplier->phone ?? '---' }}</td>
                                        <td>{{ $supplier->email ?? '---' }}</td>
                                        <td class="text-right">0</td>
                                        <td class="text-right">0</td>
                                    </tr>

                                    <tr id="supplier-detail-{{ $supplier->id }}" class="kiot-supplier-detail-row hidden">
                                        <td colspan="7">
                                            <div class="kiot-detail-box">
                                                <div class="kiot-detail-tabs">
                                                    <button class="active" type="button">Thông tin</button>
                                                    <button type="button">Lịch sử nhập/trả hàng</button>
                                                    <button type="button">Nợ cần trả</button>
                                                    <button type="button">Ghi chú</button>
                                                </div>

                                                <div class="kiot-detail-body">
                                                    <div class="kiot-detail-head">
                                                        <div class="kiot-detail-avatar">
                                                            {{ mb_strtoupper(mb_substr($supplier->name, 0, 1)) }}
                                                        </div>

                                                        <div>
                                                            <h2>{{ $supplier->name }}</h2>

                                                            <p>
                                                                Mã nhà cung cấp:
                                                                <strong>{{ $supplierCode }}</strong>
                                                            </p>

                                                            <div class="detail-tags">
                                                                <span>Nhà cung cấp</span>
                                                                @if ($supplier->status)
                                                                    <span class="green">Đang hoạt động</span>
                                                                @else
                                                                    <span class="gray">Ngừng hoạt động</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="kiot-detail-grid">
                                                        <div class="detail-item">
                                                            <label>Điện thoại</label>
                                                            <strong>{{ $supplier->phone ?? 'Chưa có' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Email</label>
                                                            <strong>{{ $supplier->email ?? 'Chưa có' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Khu vực</label>
                                                            <strong>{{ $supplier->province ?? 'Chưa có' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Phường/Xã</label>
                                                            <strong>{{ $supplier->ward ?? 'Chưa có' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Nhóm NCC</label>
                                                            <strong>{{ $supplier->supplier_group ?? 'Chưa có' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Người tạo</label>
                                                            <strong>{{ auth()->user()->name ?? 'admin' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Ngày tạo</label>
                                                            <strong>{{ $supplier->created_at ? $supplier->created_at->format('d/m/Y H:i') : '---' }}</strong>
                                                        </div>

                                                        <div class="detail-item">
                                                            <label>Trạng thái</label>
                                                            <strong class="supplier-status-text-{{ $supplier->id }}">{{ $supplier->status ? 'Đang hoạt động' : 'Ngừng hoạt động' }}</strong>
                                                        </div>
                                                    </div>

                                                    <div class="detail-address-box">
                                                        <label>Địa chỉ</label>
                                                        <p>{{ $supplier->address ?? 'Chưa có địa chỉ.' }}</p>
                                                    </div>

                                                    <div class="detail-note-box">
                                                        <label>Ghi chú</label>
                                                        <p>{{ $supplier->note ?? 'Chưa có ghi chú cho nhà cung cấp này.' }}</p>
                                                    </div>
                                                </div>

                                                <div class="kiot-detail-footer">
                                                    <div class="footer-left">
                                                        <button type="button"
                                                                class="footer-delete"
                                                                onclick='event.stopPropagation(); openSupplierDeleteModal(@json($supplierPayload))'>
                                                            🗑 Xóa
                                                        </button>

                                                        
                                                    </div>

                                                    <div class="footer-right">
                                                       <button type="button"
                                                                class="detail-edit-btn supplier-status-btn"
                                                                data-id="{{ $supplier->id }}"
                                                                data-status="{{ $supplier->status ? 1 : 0 }}"
                                                                onclick="event.stopPropagation(); toggleSupplierStatus(this)">
                                                            {{ $supplier->status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại' }}
                                                        </button>

                                                        <button type="button"
                                                                class="detail-edit-btn"
                                                                onclick='event.stopPropagation(); openSupplierEditModal(@json($supplierPayload))'>
                                                            ✎ Chỉnh sửa
                                                        </button>

                                                        <button type="button" class="detail-more-btn">
                                                            ⋯
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <div>🏭</div>
                                                <h3>Chưa có nhà cung cấp nào</h3>
                                                <p>Hãy thêm nhà cung cấp đầu tiên vào hệ thống.</p>
                                                <button type="button" onclick="openSupplierCreateModal()">+ Nhà cung cấp</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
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

                    @if ($suppliers->hasPages())
                        <div>{{ $suppliers->links() }}</div>
                    @endif
                </div>
            </section>
        </div>
    </div>

    {{-- Modal thêm nhà cung cấp --}}
    <div id="supplierCreateModal" class="supplier-modal-overlay hidden" onclick="closeSupplierCreateModal()">
        <div class="supplier-modal" onclick="event.stopPropagation()">
            <form id="supplierCreateForm" action="{{ route('admin.suppliers.store') }}" method="POST" class="supplier-modal-form">
                @csrf

                <div class="supplier-modal-header">
                    <h2>Thêm mới nhà cung cấp</h2>
                    <button type="button" class="supplier-modal-close" onclick="closeSupplierCreateModal()">×</button>
                </div>

                <div id="supplierCreateSuccess" class="supplier-modal-success hidden"></div>
                <div id="supplierCreateError" class="supplier-modal-error hidden"></div>

                <div class="supplier-modal-content">
                    @include('admin.suppliers._form-fields', ['mode' => 'create'])
                </div>

                <div class="supplier-modal-footer">
                  <input type="hidden" name="status" value="1">
                    <span></span>
                    <div class="supplier-footer-actions">
                        <button type="button" class="supplier-btn-cancel" onclick="closeSupplierCreateModal()">Bỏ qua</button>
                        <button type="submit" class="supplier-btn-save">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal sửa nhà cung cấp --}}
    <div id="supplierEditModal" class="supplier-modal-overlay hidden" onclick="closeSupplierEditModal()">
        <div class="supplier-modal" onclick="event.stopPropagation()">
            <form id="supplierEditForm" method="POST" class="supplier-modal-form">
                @csrf
                @method('PUT')

                <div class="supplier-modal-header">
                    <h2>Sửa nhà cung cấp</h2>
                    <button type="button" class="supplier-modal-close" onclick="closeSupplierEditModal()">×</button>
                </div>

                <div id="supplierEditSuccess" class="supplier-modal-success hidden"></div>
                <div id="supplierEditError" class="supplier-modal-error hidden"></div>

                <div class="supplier-modal-content">
                    @include('admin.suppliers._form-fields', ['mode' => 'edit'])
                </div>

                <div class="supplier-modal-footer">
                   <div></div>

                    <div class="supplier-footer-actions">
                        <button type="button" class="supplier-btn-cancel" onclick="closeSupplierEditModal()">Bỏ qua</button>
                        <button type="submit" class="supplier-btn-save">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal xóa --}}
    <div id="supplierDeleteModal" class="supplier-modal-overlay hidden" onclick="closeSupplierDeleteModal()">
        <div class="supplier-delete-dialog" onclick="event.stopPropagation()">
            <h3>Xóa nhà cung cấp</h3>
            <p>
                Bạn có chắc muốn xóa nhà cung cấp
                <strong id="supplierDeleteName"></strong> không?
            </p>

            <div class="supplier-delete-actions">
                <button type="button" class="supplier-btn-cancel" onclick="closeSupplierDeleteModal()">Bỏ qua</button>
                <button type="button" class="supplier-btn-danger" id="confirmDeleteSupplierBtn">Đồng ý xóa</button>
            </div>
        </div>
    </div>

    <div id="supplierToast" class="supplier-toast"></div>

    <link rel="stylesheet" href="{{ asset('assets/admin/suppliers/index-style-1.css') }}?v=1">

    <script
    src="{{ asset('assets/admin/suppliers/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>


<div id="supplierConfirmModal" class="scm-overlay" style="display:none;">
    <div class="scm-dialog">
        <div class="scm-header">
            <span class="scm-title">Xác nhận</span>
            <button type="button" class="scm-close" id="supplierConfirmClose">×</button>
        </div>
        <div class="scm-body" id="supplierConfirmMessage"></div>
        <div class="scm-footer">
            <button type="button" class="scm-cancel" id="supplierConfirmCancel">Bỏ qua</button>
            <button type="button" class="scm-ok" id="supplierConfirmOk">Đồng ý</button>
        </div>
    </div>
</div>

<script src="{{ asset('assets/admin/suppliers/index-script-1.js') }}?v=1"></script>

<script src="{{ asset('assets/admin/suppliers/index-script-2.js') }}?v=2"></script>

<div id="supplierGroupModal" class="scm-overlay" style="display:none;">
    <div class="scm-dialog">
        <div class="scm-header">
            <span class="scm-title">Tạo nhóm nhà cung cấp</span>
            <button type="button" class="scm-close" onclick="closeSupplierGroupModal()">×</button>
        </div>
        <div class="scm-body">
            <label style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:6px;">Tên nhóm nhà cung cấp <span style="color:#ef4444;">*</span></label>
            <input type="text" id="supplierGroupNameInput" placeholder="VD: Nhà cung cấp laptop"
                   style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:8px;padding:0 12px;font-size:14px;">
        </div>
        <div class="scm-footer">
            <button type="button" class="scm-cancel" onclick="closeSupplierGroupModal()">Bỏ qua</button>
            <button type="button" class="scm-ok" onclick="saveSupplierGroup()">Lưu</button>
        </div>
    </div>
</div>

<script src="{{ asset('assets/admin/suppliers/index-script-3.js') }}?v=3"></script>
<script
    src="{{ asset('assets/admin/suppliers/manual-script-2.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route("admin.suppliers.bulk-destroy"),'e1'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

<!-- APPLE_SUPPLIER_KIOT_TIME_BEGIN -->
<link rel="stylesheet" href="{{ asset('assets/admin/suppliers/index-style-2.css') }}?v=2">

<div
    id="supplierQuickTimePopup"
    class="supplier-time-popup"
    onclick="event.stopPropagation()"
>
    <div class="supplier-quick-grid">
        <div class="supplier-quick-column">
            <h4>Theo ngày</h4>

            <button
                type="button"
                data-preset="today"
                onclick="supplierChoosePreset('today', 'Hôm nay')"
            >
                Hôm nay
            </button>

            <button
                type="button"
                data-preset="yesterday"
                onclick="supplierChoosePreset('yesterday', 'Hôm qua')"
            >
                Hôm qua
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo tuần</h4>

            <button
                type="button"
                data-preset="this_week"
                onclick="supplierChoosePreset('this_week', 'Tuần này')"
            >
                Tuần này
            </button>

            <button
                type="button"
                data-preset="last_week"
                onclick="supplierChoosePreset('last_week', 'Tuần trước')"
            >
                Tuần trước
            </button>

            <button
                type="button"
                data-preset="last_7_days"
                onclick="supplierChoosePreset('last_7_days', '7 ngày qua')"
            >
                7 ngày qua
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo tháng</h4>

            <button
                type="button"
                data-preset="this_month"
                onclick="supplierChoosePreset('this_month', 'Tháng này')"
            >
                Tháng này
            </button>

            <button
                type="button"
                data-preset="last_month"
                onclick="supplierChoosePreset('last_month', 'Tháng trước')"
            >
                Tháng trước
            </button>

            <button
                type="button"
                data-preset="last_30_days"
                onclick="supplierChoosePreset('last_30_days', '30 ngày qua')"
            >
                30 ngày qua
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo quý</h4>

            <button
                type="button"
                data-preset="this_quarter"
                onclick="supplierChoosePreset('this_quarter', 'Quý này')"
            >
                Quý này
            </button>

            <button
                type="button"
                data-preset="last_quarter"
                onclick="supplierChoosePreset('last_quarter', 'Quý trước')"
            >
                Quý trước
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo năm</h4>

            <button
                type="button"
                data-preset="this_year"
                onclick="supplierChoosePreset('this_year', 'Năm nay')"
            >
                Năm nay
            </button>

            <button
                type="button"
                data-preset="last_year"
                onclick="supplierChoosePreset('last_year', 'Năm trước')"
            >
                Năm trước
            </button>

            <button
                type="button"
                class="selected"
                data-preset="all"
                onclick="supplierChoosePreset('all', 'Toàn thời gian')"
            >
                Toàn thời gian
            </button>
        </div>
    </div>
</div>

<div
    id="supplierCustomCalendarPopup"
    class="supplier-time-popup"
    onclick="event.stopPropagation()"
>
    <div class="supplier-calendar-summary">
        Từ ngày:
        <strong id="supplierCalendarFromText">--/--/----</strong>

        &nbsp;-&nbsp; Đến ngày:
        <strong id="supplierCalendarToText">--/--/----</strong>
    </div>

    <div class="supplier-calendar-months">
        <div
            id="supplierCalendarMonthLeft"
            class="supplier-calendar-month"
        ></div>

        <div
            id="supplierCalendarMonthRight"
            class="supplier-calendar-month"
        ></div>
    </div>

    <div class="supplier-calendar-footer">
        <button
            type="button"
            class="supplier-calendar-today"
            onclick="supplierCalendarChooseToday()"
        >
            Hôm nay
        </button>

        <span class="supplier-calendar-footer-spacer"></span>

        <button
            type="button"
            class="supplier-calendar-cancel"
            onclick="supplierCloseTimePopups()"
        >
            Bỏ qua
        </button>

        <button
            type="button"
            id="supplierCalendarApplyButton"
            class="supplier-calendar-apply"
            onclick="supplierApplyCustomCalendar()"
        >
            Áp dụng
        </button>
    </div>
</div>

<script src="{{ asset('assets/admin/suppliers/manual-script-3.js') }}?v=1"></script>
<!-- APPLE_SUPPLIER_KIOT_TIME_END -->


@endsection
