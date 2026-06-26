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

                <div class="filter-group">
                    <h3>Thời gian</h3>

                    <label class="kiot-radio-line">
                        <span>
                            <input type="radio" name="supplier_time" checked>
                            Toàn thời gian
                        </span>
                        <b>›</b>
                    </label>

                    <label class="kiot-radio-line">
                        <span>
                            <input type="radio" name="supplier_time">
                            Tùy chỉnh
                        </span>
                        <b>📅</b>
                    </label>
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

    <style>
        html { scroll-behavior: smooth; }
        body { overflow-y: auto; }

        .kiot-supplier-page {
            width: 100%;
            max-width: none;
            min-height: calc(100vh - 96px);
            padding-bottom: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .kiot-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 10px;
        }

        .kiot-page-header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .kiot-page-header p {
            margin-top: 4px;
            font-size: 13px;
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
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            transition: .15s;
            cursor: pointer;
        }

        .kiot-btn-primary-outline {
            display: inline-flex;
            align-items: center;
            padding: 0 12px;
            border-color: var(--app-primary);
            color: var(--app-primary);
        }

        .kiot-btn-normal { padding: 0 12px; }
        .kiot-icon-btn { width: 32px; }

        .kiot-btn-primary-outline:hover,
        .kiot-btn-normal:hover,
        .kiot-icon-btn:hover { background: #f8fafc; }

        .kiot-success {
            margin-bottom: 10px;
            padding: 10px 14px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #15803d;
            font-size: 13px;
            font-weight: 700;
        }

        .kiot-page-layout {
            width: 100%;
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }

        .kiot-filter-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            height: calc(100vh - 190px);
            max-height: calc(100vh - 190px);
            overflow-y: auto;
            overflow-x: hidden;
            position: sticky;
            top: 88px;
        }

        .filter-group { margin-bottom: 15px; }

        .filter-group h3,
        .filter-title-row h3 {
            margin: 0 0 8px;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .filter-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .filter-title-row a {
            font-size: 12px;
            color: var(--app-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .kiot-input {
            width: 100%;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 9px;
            font-size: 13px;
            outline: none;
            color: #334155;
            background: #fff;
        }

        .kiot-input:focus,
        .supplier-field input:focus,
        .supplier-field textarea:focus,
        .supplier-field select:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .kiot-radio-line {
            min-height: 32px;
            margin-bottom: 7px;
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: #334155;
            cursor: pointer;
        }

        .kiot-radio-line span {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .kiot-money-line {
            display: flex;
            align-items: center;
            height: 32px;
            margin-bottom: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
        }

        .kiot-money-line span {
            width: 42px;
            height: 100%;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
        }

        .kiot-money-line input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            padding: 0 8px;
            font-size: 13px;
        }

        .kiot-pill-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .kiot-pill-group button {
            min-height: 28px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #fff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .kiot-pill-group button.active {
            background: var(--app-primary);
            border-color: var(--app-primary);
            color: #fff;
        }

        .kiot-main-section {
            min-width: 0;
            min-height: calc(100vh - 215px);
            display: flex;
            flex-direction: column;
        }

        .kiot-search-row {
            display: flex;
            align-items: center;
            gap: 10px;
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
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: #94a3b8;
        }

        .kiot-search-box input {
            width: 100%;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 0 38px 0 32px;
            font-size: 13px;
            outline: none;
        }

        .kiot-search-box button {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 25px;
            height: 25px;
            border-radius: 5px;
        }

        .kiot-total-text {
            white-space: nowrap;
            font-size: 13px;
            color: #64748b;
        }

        .kiot-total-text strong {
            color: #0f172a;
            font-weight: 800;
        }

        .kiot-table-card {
            flex: 1;
            min-height: calc(100vh - 285px);
            height: calc(100vh - 285px);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .kiot-table-wrap {
            width: 100%;
            flex: 1;
            height: 100%;
            background: #fff;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .kiot-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 13px;
        }

        .kiot-table thead tr {
            background: var(--app-primary-soft);
            border-bottom: 1px solid var(--app-primary-border);
        }

        .kiot-table th {
            height: 36px;
            padding: 7px 10px;
            color: #0f172a;
            font-weight: 700;
            white-space: nowrap;
        }

        .kiot-table td {
            height: 42px;
            padding: 7px 10px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .kiot-table th:nth-child(1),
        .kiot-table td:nth-child(1) { width: 42px; }
        .kiot-table th:nth-child(2),
        .kiot-table td:nth-child(2) { width: 150px; }
        .kiot-table th:nth-child(3),
        .kiot-table td:nth-child(3) { width: 260px; }
        .kiot-table th:nth-child(4),
        .kiot-table td:nth-child(4) { width: 145px; }
        .kiot-table th:nth-child(5),
        .kiot-table td:nth-child(5) { width: 220px; }
        .kiot-table th:nth-child(6),
        .kiot-table td:nth-child(6) { width: 170px; }
        .kiot-table th:nth-child(7),
        .kiot-table td:nth-child(7) { width: 135px; }

        .kiot-summary-row {
            background: #fff;
            font-weight: 700;
        }

        .kiot-supplier-row { cursor: pointer; }
        .kiot-supplier-row:hover { background: #f8fafc; }
        .kiot-supplier-row.active {
            background: var(--app-primary-soft);
            outline: 1px solid var(--app-primary);
            outline-offset: -1px;
        }

        .code-col {
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
        }

        .supplier-name-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .supplier-avatar {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .supplier-title {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }

        .supplier-sub {
            margin-top: 2px;
            font-size: 12px;
            color: #64748b;
        }

        .kiot-supplier-detail-row.hidden { display: none; }
        .kiot-supplier-detail-row td {
            padding: 0;
            border-bottom: 1px solid var(--app-primary);
        }

        .kiot-detail-box {
            border: 2px solid var(--app-primary);
            border-top: none;
            background: #fff;
        }

        .kiot-detail-tabs {
            height: 40px;
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 0 18px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kiot-detail-tabs button {
            height: 40px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            border-bottom: 2px solid transparent;
        }

        .kiot-detail-tabs button.active {
            color: var(--app-primary);
            border-bottom-color: var(--app-primary);
        }

        .kiot-detail-body { padding: 16px 18px; }

        .kiot-detail-head {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 18px;
        }

        .kiot-detail-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--app-primary-soft);
            color: var(--app-primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 900;
            flex-shrink: 0;
        }

        .kiot-detail-head h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
        }

        .kiot-detail-head p {
            margin-top: 8px;
            font-size: 13px;
            color: #64748b;
        }

        .detail-tags {
            margin-top: 8px;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .detail-tags span {
            display: inline-flex;
            align-items: center;
            height: 23px;
            padding: 0 8px;
            border-radius: 4px;
            background: #f1f5f9;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .detail-tags span.green { background: #f0fdf4; color: #15803d; }
        .detail-tags span.gray { background: #f1f5f9; color: #64748b; }

        .kiot-detail-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px 26px;
        }

        .detail-item {
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-item label,
        .detail-address-box label,
        .detail-note-box label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            color: #64748b;
            font-weight: 700;
        }

        .detail-item strong {
            font-size: 13px;
            color: #0f172a;
            font-weight: 800;
        }

        .detail-address-box,
        .detail-note-box {
            margin-top: 16px;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
        }

        .detail-address-box p,
        .detail-note-box p {
            margin: 0;
            font-size: 13px;
            color: #334155;
            line-height: 1.6;
        }

        .kiot-detail-footer {
            min-height: 52px;
            padding: 10px 18px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-left,
        .footer-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-delete,
        .footer-copy {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
        }

        .footer-delete { color: #b91c1c; }

        .detail-edit-btn,
        .detail-more-btn {
            height: 34px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .detail-edit-btn {
            display: inline-flex;
            align-items: center;
            padding: 0 14px;
            background: var(--app-primary);
            color: #fff;
        }

        .detail-more-btn {
            width: 34px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            font-size: 18px;
        }

        .empty-state {
            padding: 48px 16px;
            text-align: center;
        }

        .empty-state div {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .empty-state h3 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .empty-state p {
            margin-top: 5px;
            color: #64748b;
            font-size: 14px;
        }

        .empty-state button {
            display: inline-flex;
            align-items: center;
            margin-top: 14px;
            height: 34px;
            padding: 0 14px;
            border-radius: 7px;
            background: var(--app-primary);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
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
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 0 8px;
            background: #fff;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 900; }

        .kiot-filter-panel,
        .kiot-table-wrap,
        .supplier-modal-content {
            scrollbar-width: none;
        }

        .kiot-filter-panel:hover,
        .kiot-table-wrap:hover,
        .supplier-modal-content:hover {
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 transparent;
        }

        .kiot-filter-panel::-webkit-scrollbar,
        .kiot-table-wrap::-webkit-scrollbar,
        .supplier-modal-content::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .kiot-filter-panel:hover::-webkit-scrollbar,
        .supplier-modal-content:hover::-webkit-scrollbar { width: 5px; }
        .kiot-table-wrap:hover::-webkit-scrollbar { height: 5px; }

        .kiot-filter-panel::-webkit-scrollbar-thumb,
        .kiot-table-wrap::-webkit-scrollbar-thumb,
        .supplier-modal-content::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        .supplier-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, .58);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .supplier-modal-overlay.hidden,
        .supplier-modal .hidden,
        .supplier-delete-dialog .hidden {
            display: none !important;
        }

        .supplier-modal {
            width: min(760px, calc(100vw - 36px));
            max-height: min(86vh, 760px);
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 18px 60px rgba(15, 23, 42, .35);
            overflow: hidden;
        }

        .supplier-modal-form {
            max-height: min(86vh, 760px);
            display: flex;
            flex-direction: column;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #0f172a;
        }

        .supplier-modal-header {
            height: 48px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
            flex-shrink: 0;
        }

        .supplier-modal-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
        }

        .supplier-modal-close {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            color: #334155;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .supplier-modal-close:hover { background: #f1f5f9; }

        .supplier-modal-success,
        .supplier-modal-error {
            margin: 10px 18px 0;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        .supplier-modal-success {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #15803d;
        }

        .supplier-modal-error {
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
        }

        .supplier-modal-error ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .supplier-modal-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 16px 18px 74px;
            background: #fff;
        }

        .supplier-form-row {
            display: grid;
            gap: 14px;
            margin-bottom: 12px;
        }

        .supplier-form-row.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .supplier-field {
            min-width: 0;
            margin-bottom: 10px;
        }

        .supplier-field.half {
            max-width: calc(50% - 7px);
        }

        .supplier-field label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .supplier-field label span { color: #dc2626; }

        .supplier-field input,
        .supplier-field textarea,
        .supplier-field select {
            width: 100%;
            min-width: 0;
            height: 32px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #0f172a;
            outline: none;
            padding: 0 9px;
            font-size: 13px;
        }

        .supplier-field textarea {
            height: auto;
            min-height: 70px;
            padding: 9px;
            resize: vertical;
        }

        .supplier-field input:disabled {
            background: #f8fafc;
            color: #94a3b8;
        }

        .supplier-section-card {
            margin-top: 10px;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
        }

        .supplier-section-title {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .supplier-section-title h3 {
            margin: 0;
            color: #0f172a;
            font-size: 13px;
            font-weight: 800;
        }

        .supplier-section-title button {
            color: #334155;
            font-weight: 800;
        }

        .supplier-modal-footer {
            height: 58px;
            padding: 10px 18px;
            border-top: 1px solid #e5e7eb;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-shrink: 0;
        }

        .supplier-checkbox {
            height: 32px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .supplier-checkbox input { accent-color: var(--app-primary); }

        .supplier-footer-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .supplier-btn-cancel,
        .supplier-btn-save,
        .supplier-btn-danger {
            height: 34px;
            padding: 0 16px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .supplier-btn-cancel {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
        }

        .supplier-btn-save {
            background: var(--app-primary);
            color: #fff;
        }

        .supplier-btn-danger {
            background: #dc2626;
            color: #fff;
        }

        .supplier-btn-save:hover { background: var(--app-primary-dark); }
        .supplier-btn-cancel:hover { background: #f8fafc; }

        .supplier-btn-save:disabled,
        .supplier-btn-danger:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        .supplier-delete-dialog {
            width: min(430px, calc(100vw - 36px));
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 18px 60px rgba(15, 23, 42, .35);
            padding: 24px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .supplier-delete-dialog h3 {
            margin: 0 0 12px;
            color: #dc2626;
            font-size: 18px;
            font-weight: 900;
        }

        .supplier-delete-dialog p {
            margin: 0;
            color: #334155;
            line-height: 1.6;
            font-size: 14px;
        }

        .supplier-delete-actions {
            margin-top: 22px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .supplier-toast {
            position: fixed;
            right: 18px;
            bottom: 20px;
            z-index: 10000;
            display: none;
            max-width: 360px;
            padding: 12px 16px;
            border-radius: 8px;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .18);
        }

        .supplier-toast.show { display: block; }
        .supplier-toast.success { background: #16a34a; }
        .supplier-toast.error { background: #dc2626; }

        @media (max-width: 1024px) {
            .kiot-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kiot-page-layout {
                grid-template-columns: 1fr;
            }

            .kiot-filter-panel {
                position: static;
                width: 100%;
                height: auto;
                max-height: none;
            }

            .kiot-search-row {
                flex-direction: column;
                align-items: stretch;
            }

            .kiot-detail-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kiot-detail-footer {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 720px) {
            .supplier-form-row.two,
            .kiot-detail-grid {
                grid-template-columns: 1fr;
            }

            .supplier-field.half {
                max-width: none;
            }

            .supplier-modal-footer {
                height: auto;
                align-items: flex-start;
                flex-direction: column;
            }
        }
    
/* ===== KHỞI FIX: FONT VIỆT + FORM CHỮ NHÀ CUNG CẤP ===== */
.kiot-supplier-page,
.kiot-supplier-page * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.kiot-supplier-page {
    font-size: 14px;
}

.kiot-supplier-page .kiot-page-header h1 {
    font-size: 24px;
    line-height: 1.25;
}

.kiot-supplier-page .kiot-page-header p {
    font-size: 14px;
}

.kiot-supplier-page .filter-group h3,
.kiot-supplier-page .filter-title-row h3 {
    font-size: 14px;
    font-weight: 800;
}

.kiot-supplier-page .kiot-input,
.kiot-supplier-page .kiot-search-box input,
.kiot-supplier-page .kiot-money-line input,
.kiot-supplier-page select,
.kiot-supplier-page input,
.kiot-supplier-page textarea,
.kiot-supplier-page button {
    font-size: 14px;
}

.kiot-supplier-page .kiot-input,
.kiot-supplier-page .kiot-search-box,
.kiot-supplier-page .kiot-money-line,
.kiot-supplier-page .kiot-btn-primary-outline,
.kiot-supplier-page .kiot-btn-normal,
.kiot-supplier-page .kiot-icon-btn {
    min-height: 36px;
}

.kiot-supplier-page .kiot-table {
    min-width: 1050px;
    font-size: 14px;
}

.kiot-supplier-page .kiot-table th {
    height: 42px;
    padding: 8px 12px;
    font-size: 14px;
    font-weight: 800;
    white-space: nowrap;
}

.kiot-supplier-page .kiot-table td {
    height: 46px;
    padding: 8px 12px;
    font-size: 14px;
    white-space: nowrap;
}

.kiot-supplier-page .kiot-table th:nth-child(1),
.kiot-supplier-page .kiot-table td:nth-child(1) {
    width: 46px;
    text-align: center;
}

.kiot-supplier-page .kiot-table th:nth-child(2),
.kiot-supplier-page .kiot-table td:nth-child(2) {
    width: 170px;
}

.kiot-supplier-page .kiot-table th:nth-child(3),
.kiot-supplier-page .kiot-table td:nth-child(3) {
    width: 280px;
}

.kiot-supplier-page .kiot-table th:nth-child(4),
.kiot-supplier-page .kiot-table td:nth-child(4) {
    width: 145px;
}

.kiot-supplier-page .kiot-table th:nth-child(5),
.kiot-supplier-page .kiot-table td:nth-child(5) {
    width: 220px;
}

.kiot-supplier-page .kiot-table th:nth-child(6),
.kiot-supplier-page .kiot-table td:nth-child(6),
.kiot-supplier-page .kiot-table th:nth-child(7),
.kiot-supplier-page .kiot-table td:nth-child(7) {
    width: 165px;
    text-align: right;
}

.kiot-supplier-page .supplier-title {
    font-size: 15px;
    font-weight: 800;
}

.kiot-supplier-page .supplier-sub {
    font-size: 13px;
}

.kiot-supplier-page .kiot-detail-box,
.kiot-supplier-page .kiot-detail-box * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.kiot-supplier-page .kiot-detail-tabs button {
    font-size: 14px;
    font-weight: 800;
}

.kiot-supplier-page .kiot-detail-head h2 {
    font-size: 20px;
    line-height: 1.25;
}

.kiot-supplier-page .detail-item label,
.kiot-supplier-page .detail-address-box label,
.kiot-supplier-page .detail-note-box label {
    font-size: 13px;
    font-weight: 700;
}

.kiot-supplier-page .detail-item strong,
.kiot-supplier-page .detail-address-box p,
.kiot-supplier-page .detail-note-box p {
    font-size: 14px;
}

.supplier-modal,
.supplier-modal * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.supplier-modal-header h2 {
    font-size: 20px;
    font-weight: 800;
}

.supplier-field label,
.supplier-section-title strong {
    font-size: 14px;
    font-weight: 800;
}

.supplier-modal input,
.supplier-modal select,
.supplier-modal textarea {
    min-height: 36px;
    font-size: 14px;
}

.supplier-modal-footer button {
    min-height: 36px;
    font-size: 14px;
    font-weight: 800;
}



/* ===== KHỞI FINAL FIX: GIẢM CHỮ NHÀ CUNG CẤP GIỐNG KIOT ===== */
.kiot-supplier-page,
.kiot-supplier-page * {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
}

.kiot-supplier-page {
    font-size: 13px !important;
}

.kiot-supplier-page .kiot-page-header h1 {
    font-size: 20px !important;
    line-height: 1.25 !important;
    font-weight: 800 !important;
}

.kiot-supplier-page .kiot-page-header p,
.kiot-supplier-page .kiot-total-text,
.kiot-supplier-page .kiot-search-box input {
    font-size: 13px !important;
}

.kiot-supplier-page .kiot-filter-panel {
    width: 230px !important;
    padding: 10px !important;
}

.kiot-supplier-page .filter-group h3,
.kiot-supplier-page .filter-title-row h3 {
    font-size: 13px !important;
    font-weight: 700 !important;
}

.kiot-supplier-page input,
.kiot-supplier-page select,
.kiot-supplier-page textarea,
.kiot-supplier-page button,
.kiot-supplier-page .kiot-btn-primary-outline,
.kiot-supplier-page .kiot-btn-normal,
.kiot-supplier-page .kiot-icon-btn {
    font-size: 13px !important;
}

.kiot-supplier-page .kiot-input,
.kiot-supplier-page .kiot-search-box,
.kiot-supplier-page .kiot-money-line,
.kiot-supplier-page .kiot-btn-primary-outline,
.kiot-supplier-page .kiot-btn-normal,
.kiot-supplier-page .kiot-icon-btn {
    height: 32px !important;
}

.kiot-supplier-page .kiot-table {
    font-size: 13px !important;
}

.kiot-supplier-page .kiot-table th {
    height: 36px !important;
    padding: 0 9px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
}

.kiot-supplier-page .kiot-table td {
    height: 40px !important;
    padding: 0 9px !important;
    font-size: 13px !important;
}

.kiot-supplier-page .supplier-title,
.kiot-supplier-page .code-col {
    font-size: 14px !important;
    font-weight: 700 !important;
}

.kiot-supplier-page .supplier-sub,
.kiot-supplier-page .detail-item label,
.kiot-supplier-page .detail-address-box label,
.kiot-supplier-page .detail-note-box label {
    font-size: 12px !important;
}

.kiot-supplier-page .supplier-avatar {
    width: 30px !important;
    height: 30px !important;
    font-size: 13px !important;
}

.kiot-supplier-page .kiot-detail-head h2 {
    font-size: 16px !important;
    font-weight: 800 !important;
}

.kiot-supplier-page .kiot-detail-avatar {
    width: 62px !important;
    height: 62px !important;
    font-size: 24px !important;
}

.kiot-supplier-page .kiot-detail-grid {
    gap: 10px 20px !important;
}

.kiot-supplier-page .supplier-modal-header h2,
.kiot-supplier-page .supplier-delete-dialog h3 {
    font-size: 18px !important;
}

.kiot-supplier-page .supplier-field label,
.kiot-supplier-page .supplier-checkbox,
.kiot-supplier-page .supplier-modal-form {
    font-size: 13px !important;
}



.scm-overlay { position: fixed; inset: 0; background: rgba(15,23,42,.45); display: flex; align-items: center; justify-content: center; z-index: 100000; padding: 24px; }
.scm-dialog { width: 460px; max-width: 92vw; background: #fff; border-radius: 10px; box-shadow: 0 24px 60px rgba(0,0,0,.25); }
.scm-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #eef2f7; }
.scm-title { font-size: 17px; font-weight: 800; color: #0f172a; }
.scm-close { border: none; background: none; font-size: 22px; line-height: 1; color: #94a3b8; cursor: pointer; }
.scm-body { padding: 18px 20px; font-size: 14px; color: #334155; line-height: 1.55; }
.scm-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 14px 20px; border-top: 1px solid #eef2f7; }
.scm-cancel { height: 38px; padding: 0 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-weight: 700; cursor: pointer; }
.scm-ok { height: 38px; padding: 0 20px; border-radius: 8px; border: none; background: var(--app-primary); color: #fff; font-weight: 700; cursor: pointer; }
.supplier-status-btn { background:#fff !important; color:#334155 !important; border:1px solid #cbd5e1 !important; }

</style>

    <script>
        let currentSupplierDeleteUrl = null;
        let currentSupplierDeleteId = null;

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

            bindSupplierAjaxForm('supplierCreateForm', closeSupplierCreateModal, 'supplierCreateSuccess', 'supplierCreateError');
            bindSupplierAjaxForm('supplierEditForm', closeSupplierEditModal, 'supplierEditSuccess', 'supplierEditError');

            document.getElementById('confirmDeleteSupplierBtn')?.addEventListener('click', submitSupplierDelete);
        });

        function toggleSupplierDetail(supplierId) {
            const detailRow = document.getElementById('supplier-detail-' + supplierId);
            const clickedRow = detailRow ? detailRow.previousElementSibling : null;

            if (!detailRow || !clickedRow) {
                return;
            }

            const isOpening = detailRow.classList.contains('hidden');

            document.querySelectorAll('.kiot-supplier-detail-row').forEach(function (row) {
                row.classList.add('hidden');
            });

            document.querySelectorAll('.kiot-supplier-row').forEach(function (row) {
                row.classList.remove('active');
            });

            if (isOpening) {
                detailRow.classList.remove('hidden');
                clickedRow.classList.add('active');

                detailRow.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        }

        function openSupplierCreateModal() {
            const modal = document.getElementById('supplierCreateModal');
            const form = document.getElementById('supplierCreateForm');

            if (!modal || !form) return;

            form.reset();

            const status = form.querySelector('[name="status"]');
            if (status) status.checked = true;

            clearSupplierMessages('supplierCreateSuccess', 'supplierCreateError');

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            resetSupplierModalScroll(modal);

            setTimeout(function () {
                form.querySelector('[name="name"]')?.focus();
            }, 60);
        }

        function closeSupplierCreateModal() {
            document.getElementById('supplierCreateModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function openSupplierEditModal(supplier) {
            const modal = document.getElementById('supplierEditModal');
            const form = document.getElementById('supplierEditForm');

            if (!modal || !form || !supplier) return;

            form.action = supplier.update_url || '';

            setSupplierFormValue(form, 'code', supplier.code || '');
            setSupplierFormValue(form, 'name', supplier.name || '');
            setSupplierFormValue(form, 'phone', supplier.phone || '');
            setSupplierFormValue(form, 'email', supplier.email || '');
            setSupplierFormValue(form, 'address', supplier.address || '');
            setSupplierFormValue(form, 'province', supplier.province || '');
            setSupplierFormValue(form, 'ward', supplier.ward || '');
            setSupplierFormValue(form, 'supplier_group', supplier.supplier_group || '');
            setSupplierFormValue(form, 'note', supplier.note || '');

            const statusInput = form.querySelector('[name="status"]');
            if (statusInput) {
                statusInput.checked = !!supplier.status;
            }

            clearSupplierMessages('supplierEditSuccess', 'supplierEditError');

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            resetSupplierModalScroll(modal);

            setTimeout(function () {
                form.querySelector('[name="name"]')?.focus();
            }, 60);
        }

        function closeSupplierEditModal() {
            document.getElementById('supplierEditModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        function setSupplierFormValue(form, name, value) {
            const field = form.querySelector(`[name="${name}"]`);
            if (field) field.value = value || '';
        }

        function resetSupplierModalScroll(modal) {
            setTimeout(function () {
                const body = modal.querySelector('.supplier-modal-content');

                if (body) body.scrollTop = 0;
                modal.scrollTop = 0;
            }, 30);
        }

        function clearSupplierMessages(successId, errorId) {
            const successBox = document.getElementById(successId);
            const errorBox = document.getElementById(errorId);

            if (successBox) {
                successBox.classList.add('hidden');
                successBox.innerHTML = '';
            }

            if (errorBox) {
                errorBox.classList.add('hidden');
                errorBox.innerHTML = '';
            }
        }

        function showSupplierMessage(boxId, message, type = 'success') {
            const box = document.getElementById(boxId);

            if (!box) return;

            box.innerHTML = message;
            box.classList.remove('hidden');
        }

        function buildSupplierErrorHtml(result) {
            let html = '<strong>Có lỗi xảy ra:</strong>';

            if (result && result.errors) {
                html += '<ul>';

                Object.keys(result.errors).forEach(function (field) {
                    result.errors[field].forEach(function (message) {
                        html += '<li>' + escapeSupplierHtml(message) + '</li>';
                    });
                });

                html += '</ul>';
            } else {
                html += '<div style="margin-top: 6px;">' + escapeSupplierHtml(result?.message || 'Không thể lưu nhà cung cấp.') + '</div>';
            }

            return html;
        }

        function bindSupplierAjaxForm(formId, closeCallback, successId, errorId) {
            const form = document.getElementById(formId);

            if (!form) return;

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                const submitButton = form.querySelector('.supplier-btn-save');
                const originalText = submitButton ? submitButton.innerText : 'Lưu';

                clearSupplierMessages(successId, errorId);

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerText = 'Đang lưu...';
                }

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json().catch(function () {
                        return {};
                    });

                    if (!response.ok || !result.success) {
                        showSupplierMessage(errorId, buildSupplierErrorHtml(result), 'error');
                        return;
                    }

                    showSupplierMessage(successId, result.message || 'Lưu nhà cung cấp thành công.', 'success');
                    showSupplierToast(result.message || 'Lưu nhà cung cấp thành công.', 'success');

                    if (result.supplier) {
                        updateSupplierRowInTable(result.supplier);
                    }

                    setTimeout(function () {
                        closeCallback();
                    }, 350);
                } catch (error) {
                    showSupplierMessage(errorId, 'Không gửi được dữ liệu. Vui lòng thử lại.', 'error');
                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.innerText = originalText;
                    }
                }
            });
        }

        function openSupplierDeleteModal(supplier) {
            currentSupplierDeleteUrl = supplier.delete_url || null;
            currentSupplierDeleteId = supplier.id || null;

            const name = document.getElementById('supplierDeleteName');
            if (name) name.textContent = supplier.name || '';

            document.getElementById('supplierDeleteModal')?.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSupplierDeleteModal() {
            currentSupplierDeleteUrl = null;
            currentSupplierDeleteId = null;
            document.getElementById('supplierDeleteModal')?.classList.add('hidden');
            document.body.style.overflow = '';
        }

        async function submitSupplierDelete() {
            if (!currentSupplierDeleteUrl) return;

            const button = document.getElementById('confirmDeleteSupplierBtn');
            const oldText = button ? button.innerText : 'Đồng ý xóa';

            if (button) {
                button.disabled = true;
                button.innerText = 'Đang xóa...';
            }

            try {
                const formData = new FormData();
                formData.append('_method', 'DELETE');
                formData.append('_token', '{{ csrf_token() }}');

                const response = await fetch(currentSupplierDeleteUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json().catch(function () {
                    return {};
                });

                if (!response.ok || !result.success) {
                    showSupplierToast(result.message || 'Không thể xóa nhà cung cấp.', 'error');
                    return;
                }

                showSupplierToast(result.message || 'Xóa nhà cung cấp thành công.', 'success');

                removeSupplierRowFromTable(currentSupplierDeleteId);

                setTimeout(function () {
                    closeSupplierDeleteModal();
                }, 250);
            } catch (error) {
                showSupplierToast('Không gửi được yêu cầu xóa. Vui lòng thử lại.', 'error');
            } finally {
                if (button) {
                    button.disabled = false;
                    button.innerText = oldText;
                }
            }
        }


        function updateSupplierRowInTable(supplier) {
            if (!supplier || !supplier.id) {
                return;
            }

            const row = document.getElementById('supplier-row-' + supplier.id);
            const detailRow = document.getElementById('supplier-detail-' + supplier.id);

            if (!row) {
                return;
            }

            const code = supplier.code || supplier.supplier_code || ('NCC' + String(supplier.id).padStart(6, '0'));
            const name = supplier.name || '';
            const address = supplier.address || 'Chưa có địa chỉ';

            const cells = row.querySelectorAll('td');

            if (cells[1]) {
                cells[1].textContent = code;
            }

            const title = row.querySelector('.supplier-title');
            if (title) {
                title.textContent = name;
            }

            const sub = row.querySelector('.supplier-sub');
            if (sub) {
                sub.textContent = address;
            }

            const avatar = row.querySelector('.supplier-avatar');
            if (avatar) {
                avatar.textContent = name ? name.trim().charAt(0).toUpperCase() : 'N';
            }

            if (cells[3]) {
                cells[3].textContent = supplier.phone || '---';
            }

            if (cells[4]) {
                cells[4].textContent = supplier.email || '---';
            }

            if (detailRow) {
                const detailTitle = detailRow.querySelector('.kiot-detail-head h2');
                if (detailTitle) {
                    detailTitle.textContent = name;
                }

                const detailAvatar = detailRow.querySelector('.kiot-detail-avatar');
                if (detailAvatar) {
                    detailAvatar.textContent = name ? name.trim().charAt(0).toUpperCase() : 'N';
                }

                const detailValues = detailRow.querySelectorAll('.detail-item strong');

                if (detailValues[0]) detailValues[0].textContent = supplier.phone || 'Chưa có';
                if (detailValues[1]) detailValues[1].textContent = supplier.email || 'Chưa có';
                if (detailValues[2]) detailValues[2].textContent = supplier.province || 'Chưa có';
                if (detailValues[3]) detailValues[3].textContent = supplier.ward || 'Chưa có';
                if (detailValues[4]) detailValues[4].textContent = supplier.supplier_group || 'Chưa có';
                if (detailValues[7]) detailValues[7].textContent = supplier.status ? 'Đang hoạt động' : 'Ngừng hoạt động';

                const addressBox = detailRow.querySelector('.detail-address-box p');
                if (addressBox) {
                    addressBox.textContent = supplier.address || 'Chưa có địa chỉ.';
                }

                const noteBox = detailRow.querySelector('.detail-note-box p');
                if (noteBox) {
                    noteBox.textContent = supplier.note || 'Chưa có ghi chú cho nhà cung cấp này.';
                }
            }
        }

        function removeSupplierRowFromTable(supplierId) {
            if (!supplierId) {
                return;
            }

            const row = document.getElementById('supplier-row-' + supplierId);
            const detailRow = document.getElementById('supplier-detail-' + supplierId);

            if (detailRow) {
                detailRow.remove();
            }

            if (row) {
                row.remove();
            }
        }

        function showSupplierToast(message, type = 'success') {
            const toast = document.getElementById('supplierToast');

            if (!toast) return;

            toast.textContent = message;
            toast.className = 'supplier-toast show ' + type;

            setTimeout(function () {
                toast.className = 'supplier-toast';
            }, 2200);
        }

        function escapeSupplierHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSupplierCreateModal();
                closeSupplierEditModal();
                closeSupplierDeleteModal();
            }
        });
    </script>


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

<script>
    function supplierConfirmDialog(message) {
        return new Promise(function (resolve) {
            const box = document.getElementById('supplierConfirmModal');
            const msg = document.getElementById('supplierConfirmMessage');
            const okBtn = document.getElementById('supplierConfirmOk');
            const cancelBtn = document.getElementById('supplierConfirmCancel');
            const closeBtn = document.getElementById('supplierConfirmClose');
            if (!box || !msg || !okBtn) { resolve(window.confirm(message)); return; }
            msg.textContent = message;
            box.style.display = 'flex';
            function done(result) {
                box.style.display = 'none';
                okBtn.onclick = null;
                if (cancelBtn) cancelBtn.onclick = null;
                if (closeBtn) closeBtn.onclick = null;
                box.onclick = null;
                resolve(result);
            }
            okBtn.onclick = function () { done(true); };
            if (cancelBtn) cancelBtn.onclick = function () { done(false); };
            if (closeBtn) closeBtn.onclick = function () { done(false); };
            box.onclick = function (e) { if (e.target === box) done(false); };
        });
    }

    async function toggleSupplierStatus(btn) {
        const id = btn.dataset.id;
        const isActive = btn.dataset.status === '1';
        const ok = await supplierConfirmDialog(isActive
            ? 'Bạn có chắc chắn muốn ngừng hoạt động nhà cung cấp này? Thông tin và công nợ vẫn được giữ lại.'
            : 'Bạn có chắc chắn muốn kích hoạt lại nhà cung cấp này?');
        if (!ok) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content
            || document.querySelector('input[name="_token"]')?.value || '';
        btn.disabled = true;
        try {
            const res = await fetch('/admin/suppliers/' + id + '/toggle-status', {
                method: 'PATCH',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json();
            if (!data.success) { alert(data.message || 'Không cập nhật được.'); return; }
            btn.dataset.status = data.status ? '1' : '0';
            btn.innerHTML = data.status ? '🔒 Ngừng hoạt động' : '✅ Kích hoạt lại';
            const statusText = document.querySelector('.supplier-status-text-' + id);
            if (statusText) statusText.textContent = data.status ? 'Đang hoạt động' : 'Ngừng hoạt động';
        } catch (e) {
            alert('Lỗi kết nối. Vui lòng thử lại.');
        } finally {
            btn.disabled = false;
        }
    }
</script>

<script>
    let currentSupplierStatus = '';
    let supplierSearchTimer = null;

    function onSupplierSearchInput() {
        clearTimeout(supplierSearchTimer);
        supplierSearchTimer = setTimeout(applySupplierFilters, 350);
    }

    function onSupplierStatusPill(btn) {
        currentSupplierStatus = btn.dataset.status || '';
        applySupplierFilters();
    }

    async function applySupplierFilters() {
        const params = new URLSearchParams();
        const search = document.getElementById('supplierSearch')?.value.trim();
        if (search) params.set('search', search);
      if (currentSupplierStatus) params.set('status', currentSupplierStatus);
        const group = document.getElementById('supplierGroupFilter')?.value;
        if (group) params.set('supplier_group', group);

        const tbody = document.getElementById('supplierTableBody');
        if (tbody) tbody.style.opacity = '0.5';

        try {
            const res = await fetch('/admin/suppliers?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newBody = doc.getElementById('supplierTableBody');
            if (newBody && tbody) tbody.innerHTML = newBody.innerHTML;
        } catch (e) {
            console.error(e);
        } finally {
            if (tbody) tbody.style.opacity = '1';
        }
    }
</script>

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

<script>
    function openSupplierGroupModal() {
        const box = document.getElementById('supplierGroupModal');
        const input = document.getElementById('supplierGroupNameInput');
        if (input) input.value = '';
        if (box) box.style.display = 'flex';
        setTimeout(function () { input && input.focus(); }, 50);
    }
    function closeSupplierGroupModal() {
        const box = document.getElementById('supplierGroupModal');
        if (box) box.style.display = 'none';
    }
    function onSupplierGroupChange() {
        applySupplierFilters();
    }
    function saveSupplierGroup() {
        const input = document.getElementById('supplierGroupNameInput');
        const name = (input ? input.value : '').trim();
        if (!name) { input && input.focus(); return; }

        const select = document.getElementById('supplierGroupFilter');
        if (select) {
            const exists = Array.from(select.options).some(o => o.value === name);
            if (!exists) {
                const opt = document.createElement('option');
                opt.value = name;
                opt.textContent = name;
                select.appendChild(opt);
            }
            select.value = name;
        }
        closeSupplierGroupModal();
        applySupplierFilters();
    }
</script>
<script>
        function supplierGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.supplier-row-check'));
        }
        function supplierUpdateBulkBar() {
            const checks = supplierGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('supplierBulkBar');
            const count = document.getElementById('supplierSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = document.getElementById('supplierCheckAll');
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        function supplierToggleAll(cb) {
            supplierGetChecks().forEach(function (c) { c.checked = cb.checked; });
            supplierUpdateBulkBar();
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('supplier-row-check')) {
                supplierUpdateBulkBar();
            }
        });
        async function supplierBulkDelete() {
            const ids = supplierGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' nhà cung cấp đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa nhà cung cấp', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('{{ route("admin.suppliers.bulk-destroy") }}', {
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
                    showSupplierToast(result.message || 'Không thể xóa nhà cung cấp.', 'error');
                    return;
                }
                showSupplierToast(result.message || 'Đã xóa nhà cung cấp.', 'success');
                const all = document.getElementById('supplierCheckAll');
                if (all) all.checked = false;
                if (typeof applySupplierFilters === 'function') { await applySupplierFilters(); }
                supplierUpdateBulkBar();
            } catch (e) {
                showSupplierToast('Có lỗi khi xóa.', 'error');
            }
        }
    </script>
@endsection
