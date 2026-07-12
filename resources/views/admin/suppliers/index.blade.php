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
                <button type="button" class="kiot-btn-primary-outline" data-ia-on-click="h_5aa474b02188">
                    + Nhà cung cấp
                </button>

              <form class="ia_s_0cd28ce9bac5" id="supplierImportForm" action="{{ route('admin.suppliers.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input class="ia_s_c8be1ccba60b" id="supplierImportInput" type="file" name="import_file" accept=".csv,.txt" data-ia-on-change="h_f485601edf3c">
                    <button type="button" class="kiot-btn-normal" data-ia-on-click="h_11aa11db1c48">📥 Import file</button>
                </form>
                <a href="{{ route('admin.suppliers.export') }}" class="kiot-btn-normal ia_s_4edeb9e71d86">📤 Xuất file</a>
               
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
                        <a href="#" data-ia-on-click="h_1acfcd79ab1a">Tạo mới</a>
                    </div>

                   <select class="kiot-input" id="supplierGroupFilter" data-ia-on-change="h_73a214d1f8b2">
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
                        data-ia-on-click="h_5e9605cf947a"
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
                        data-ia-on-click="h_0a4a481cbaa3"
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
                        <button type="button" class="active" data-status="" data-ia-on-click="h_6edb37326535">Tất cả</button>
                        <button type="button" data-status="active" data-ia-on-click="h_6edb37326535">Đang hoạt động</button>
                        <button type="button" data-status="inactive" data-ia-on-click="h_6edb37326535">Ngừng hoạt động</button>
                    </div>
                </div>
            </aside>

            <section class="kiot-main-section">
                <div class="kiot-search-row">
                    <div class="kiot-search-box">
                        <span>🔍</span>
                      <input type="text" id="supplierSearch" placeholder="Theo mã, tên, số điện thoại" data-ia-on-input="h_45c5b3cfb8c9">
                        <button type="button">⚙</button>
                    </div>

                    <div class="kiot-total-text">
                        Tổng: <strong>{{ $suppliers->total() }}</strong> nhà cung cấp
                    </div>
                </div>

                <div class="ia_s_77037b4291f5" id="supplierBulkBar">
                          <span>Đã chọn <strong id="supplierSelectedCount">0</strong> nhà cung cấp</span>
                          <button class="ia_s_597a68f9c598" type="button" data-ia-on-click="h_710e84babf06">🗑 Xóa</button>
                      </div>
                      <div class="kiot-table-card">
                    <div class="kiot-table-wrap">
                        <table class="kiot-table">
                            <thead>
                                <tr>
                                   <th class="check-col"><input type="checkbox" id="supplierCheckAll" data-ia-on-click="h_7109c8686971"></th>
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

                                    <tr id="supplier-row-{{ $supplier->id }}" class="kiot-supplier-row" data-ia-on-click="dyn_supplier_toggle" data-ia-id="{{ $supplier->id }}">
                                        <td class="text-center">
                                           <input type="checkbox" class="supplier-row-check" value="{{ $supplier->id }}" data-ia-on-click="h_2ce8cf9589ca">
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
                                                                data-ia-on-click="dyn_supplier_delete" data-ia-payload='{!! e(json_encode($supplierPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}'>
                                                            🗑 Xóa
                                                        </button>

                                                        
                                                    </div>

                                                    <div class="footer-right">
                                                       <button type="button"
                                                                class="detail-edit-btn supplier-status-btn"
                                                                data-id="{{ $supplier->id }}"
                                                                data-status="{{ $supplier->status ? 1 : 0 }}"
                                                                data-ia-on-click="h_78260cd239f3">
                                                            {{ $supplier->status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại' }}
                                                        </button>

                                                        <button type="button"
                                                                class="detail-edit-btn"
                                                                data-ia-on-click="dyn_supplier_edit" data-ia-payload='{!! e(json_encode($supplierPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}'>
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
                                                <button type="button" data-ia-on-click="h_5aa474b02188">+ Nhà cung cấp</button>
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
    <div id="supplierCreateModal" class="supplier-modal-overlay hidden" data-ia-on-click="h_30a57f14c607">
        <div class="supplier-modal" data-ia-on-click="h_2ce8cf9589ca">
            <form id="supplierCreateForm" action="{{ route('admin.suppliers.store') }}" method="POST" class="supplier-modal-form">
                @csrf

                <div class="supplier-modal-header">
                    <h2>Thêm mới nhà cung cấp</h2>
                    <button type="button" class="supplier-modal-close" data-ia-on-click="h_30a57f14c607">×</button>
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
                        <button type="button" class="supplier-btn-cancel" data-ia-on-click="h_30a57f14c607">Bỏ qua</button>
                        <button type="submit" class="supplier-btn-save">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal sửa nhà cung cấp --}}
    <div id="supplierEditModal" class="supplier-modal-overlay hidden" data-ia-on-click="h_ed9d5710ba5f">
        <div class="supplier-modal" data-ia-on-click="h_2ce8cf9589ca">
            <form id="supplierEditForm" method="POST" class="supplier-modal-form">
                @csrf
                @method('PUT')

                <div class="supplier-modal-header">
                    <h2>Sửa nhà cung cấp</h2>
                    <button type="button" class="supplier-modal-close" data-ia-on-click="h_ed9d5710ba5f">×</button>
                </div>

                <div id="supplierEditSuccess" class="supplier-modal-success hidden"></div>
                <div id="supplierEditError" class="supplier-modal-error hidden"></div>

                <div class="supplier-modal-content">
                    @include('admin.suppliers._form-fields', ['mode' => 'edit'])
                </div>

                <div class="supplier-modal-footer">
                   <div></div>

                    <div class="supplier-footer-actions">
                        <button type="button" class="supplier-btn-cancel" data-ia-on-click="h_ed9d5710ba5f">Bỏ qua</button>
                        <button type="submit" class="supplier-btn-save">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal xóa --}}
    <div id="supplierDeleteModal" class="supplier-modal-overlay hidden" data-ia-on-click="h_5361be7f90bf">
        <div class="supplier-delete-dialog" data-ia-on-click="h_2ce8cf9589ca">
            <h3>Xóa nhà cung cấp</h3>
            <p>
                Bạn có chắc muốn xóa nhà cung cấp
                <strong id="supplierDeleteName"></strong> không?
            </p>

            <div class="supplier-delete-actions">
                <button type="button" class="supplier-btn-cancel" data-ia-on-click="h_5361be7f90bf">Bỏ qua</button>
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


<div id="supplierConfirmModal" class="scm-overlay ia_s_c8be1ccba60b">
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

<div id="supplierGroupModal" class="scm-overlay ia_s_c8be1ccba60b">
    <div class="scm-dialog">
        <div class="scm-header">
            <span class="scm-title">Tạo nhóm nhà cung cấp</span>
            <button type="button" class="scm-close" data-ia-on-click="h_39917818439c">×</button>
        </div>
        <div class="scm-body">
            <label class="ia_s_20ae939c60a8">Tên nhóm nhà cung cấp <span class="ia_s_9dd1207e5849">*</span></label>
            <input class="ia_s_5f4f461a06e8" type="text" id="supplierGroupNameInput" placeholder="VD: Nhà cung cấp laptop"
                  >
        </div>
        <div class="scm-footer">
            <button type="button" class="scm-cancel" data-ia-on-click="h_39917818439c">Bỏ qua</button>
            <button type="button" class="scm-ok" data-ia-on-click="h_c76270eae061">Lưu</button>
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
    data-ia-on-click="h_2ce8cf9589ca"
>
    <div class="supplier-quick-grid">
        <div class="supplier-quick-column">
            <h4>Theo ngày</h4>

            <button
                type="button"
                data-preset="today"
                data-ia-on-click="h_c963feca45d8"
            >
                Hôm nay
            </button>

            <button
                type="button"
                data-preset="yesterday"
                data-ia-on-click="h_5a3205f0a1c9"
            >
                Hôm qua
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo tuần</h4>

            <button
                type="button"
                data-preset="this_week"
                data-ia-on-click="h_d66466f5244d"
            >
                Tuần này
            </button>

            <button
                type="button"
                data-preset="last_week"
                data-ia-on-click="h_52c503eda06e"
            >
                Tuần trước
            </button>

            <button
                type="button"
                data-preset="last_7_days"
                data-ia-on-click="h_a00f6d7e6765"
            >
                7 ngày qua
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo tháng</h4>

            <button
                type="button"
                data-preset="this_month"
                data-ia-on-click="h_81739aca7560"
            >
                Tháng này
            </button>

            <button
                type="button"
                data-preset="last_month"
                data-ia-on-click="h_47f5fade3452"
            >
                Tháng trước
            </button>

            <button
                type="button"
                data-preset="last_30_days"
                data-ia-on-click="h_038a29e2c88e"
            >
                30 ngày qua
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo quý</h4>

            <button
                type="button"
                data-preset="this_quarter"
                data-ia-on-click="h_651e5aeb233e"
            >
                Quý này
            </button>

            <button
                type="button"
                data-preset="last_quarter"
                data-ia-on-click="h_f62b2a0d5264"
            >
                Quý trước
            </button>
        </div>

        <div class="supplier-quick-column">
            <h4>Theo năm</h4>

            <button
                type="button"
                data-preset="this_year"
                data-ia-on-click="h_713a9750a234"
            >
                Năm nay
            </button>

            <button
                type="button"
                data-preset="last_year"
                data-ia-on-click="h_4043bf7516a0"
            >
                Năm trước
            </button>

            <button
                type="button"
                class="selected"
                data-preset="all"
                data-ia-on-click="h_f959f9d7efbc"
            >
                Toàn thời gian
            </button>
        </div>
    </div>
</div>

<div
    id="supplierCustomCalendarPopup"
    class="supplier-time-popup"
    data-ia-on-click="h_2ce8cf9589ca"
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
            data-ia-on-click="h_2ce3d6f1e607"
        >
            Hôm nay
        </button>

        <span class="supplier-calendar-footer-spacer"></span>

        <button
            type="button"
            class="supplier-calendar-cancel"
            data-ia-on-click="h_d730d3d5b79f"
        >
            Bỏ qua
        </button>

        <button
            type="button"
            id="supplierCalendarApplyButton"
            class="supplier-calendar-apply"
            data-ia-on-click="h_e76af3bd8955"
        >
            Áp dụng
        </button>
    </div>
</div>

<script src="{{ asset('assets/admin/suppliers/manual-script-3.js') }}?v=1"></script>
<!-- APPLE_SUPPLIER_KIOT_TIME_END -->


@endsection
