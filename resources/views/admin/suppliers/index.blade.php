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

<script>
(() => {
    const state = {
        visibleMonth: null,
        draftFrom: null,
        draftTo: null,
        originalFrom: null,
        originalTo: null,
        preset: 'all',
        previousTimeMode: null,
        previousDateFrom: '',
        previousDateTo: ''
    };

    const monthNames = [
        'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4',
        'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8',
        'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
    ];

    const weekNames = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

    function cloneDate(date) {
        return date
            ? new Date(date.getFullYear(), date.getMonth(), date.getDate())
            : null;
    }

    function normalizeDate(date) {
        return new Date(
            date.getFullYear(),
            date.getMonth(),
            date.getDate()
        );
    }

    function parseIso(value) {
        if (!value) return null;

        const parts = value.split('-').map(Number);

        if (parts.length !== 3 || parts.some(Number.isNaN)) {
            return null;
        }

        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function toIso(date) {
        if (!date) return '';

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function toDisplay(date) {
        if (!date) return '--/--/----';

        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');

        return `${day}/${month}/${date.getFullYear()}`;
    }

    function sameDate(first, second) {
        return first &&
            second &&
            first.getFullYear() === second.getFullYear() &&
            first.getMonth() === second.getMonth() &&
            first.getDate() === second.getDate();
    }

    function isBetween(date, from, to) {
        if (!date || !from || !to) return false;

        const value = normalizeDate(date).getTime();

        return value > normalizeDate(from).getTime() &&
            value < normalizeDate(to).getTime();
    }

    function addDays(date, amount) {
        const result = cloneDate(date);
        result.setDate(result.getDate() + amount);
        return result;
    }

    function startOfWeek(date) {
        const result = cloneDate(date);
        const mondayOffset = (result.getDay() + 6) % 7;

        result.setDate(result.getDate() - mondayOffset);

        return result;
    }

    function endOfWeek(date) {
        return addDays(startOfWeek(date), 6);
    }

    function startOfMonth(date) {
        return new Date(date.getFullYear(), date.getMonth(), 1);
    }

    function endOfMonth(date) {
        return new Date(date.getFullYear(), date.getMonth() + 1, 0);
    }

    function startOfQuarter(date) {
        const quarterMonth = Math.floor(date.getMonth() / 3) * 3;

        return new Date(date.getFullYear(), quarterMonth, 1);
    }

    function endOfQuarter(date) {
        const start = startOfQuarter(date);

        return new Date(start.getFullYear(), start.getMonth() + 3, 0);
    }

    function positionPopup(popup, trigger, preferredWidth) {
        popup.style.visibility = 'hidden';
        popup.classList.add('open');

        const rect = trigger.getBoundingClientRect();
        const width = Math.min(
            preferredWidth,
            window.innerWidth - 24
        );

        let left = rect.right + 10;
        let top = rect.top - 6;

        if (left + width > window.innerWidth - 12) {
            left = Math.max(12, rect.left);
        }

        const popupHeight = popup.offsetHeight;

        if (top + popupHeight > window.innerHeight - 12) {
            top = Math.max(
                12,
                window.innerHeight - popupHeight - 12
            );
        }

        popup.style.width = `${width}px`;
        popup.style.left = `${left}px`;
        popup.style.top = `${top}px`;
        popup.style.visibility = 'visible';
    }

    function setVisualMode(mode) {
        const quickDot =
            document.getElementById('supplierQuickTimeDot');

        const customDot =
            document.getElementById('supplierCustomTimeDot');

        quickDot?.classList.toggle('active', mode === 'quick');
        customDot?.classList.toggle('active', mode === 'custom');
    }

    function updateSelectedPreset() {
        document
            .querySelectorAll('#supplierQuickTimePopup [data-preset]')
            .forEach(button => {
                button.classList.toggle(
                    'selected',
                    button.dataset.preset === state.preset
                );
            });
    }

    function hidePopup(id) {
        document.getElementById(id)?.classList.remove('open');
    }

    window.supplierCloseTimePopups = function () {
        const customPopup =
            document.getElementById('supplierCustomCalendarPopup');

        const customWasOpen =
            customPopup?.classList.contains('open');

        hidePopup('supplierQuickTimePopup');
        hidePopup('supplierCustomCalendarPopup');

        const allRadio =
            document.getElementById('supplierTimeAll');

        const customRadio =
            document.getElementById('supplierTimeCustom');

        const fromInput =
            document.getElementById('supplierDateFrom');

        const toInput =
            document.getElementById('supplierDateTo');

        /*
         * Popup lịch đang mở nhưng chưa nhấn Áp dụng:
         * khôi phục lựa chọn thật trước khi mở.
         */
        if (customWasOpen && state.previousTimeMode !== null) {
            const restoreCustom =
                state.previousTimeMode === 'custom';

            if (allRadio) {
                allRadio.checked = !restoreCustom;
            }

            if (customRadio) {
                customRadio.checked = restoreCustom;
            }

            if (fromInput) {
                fromInput.value = state.previousDateFrom || '';
            }

            if (toInput) {
                toInput.value = state.previousDateTo || '';
            }
        }

        state.previousTimeMode = null;
        state.previousDateFrom = '';
        state.previousDateTo = '';

        const isCustom = customRadio?.checked === true;

        setVisualMode(isCustom ? 'custom' : 'quick');
    };

    window.supplierOpenQuickTime = function (event) {
        event?.preventDefault();
        event?.stopPropagation();

        const popup =
            document.getElementById('supplierQuickTimePopup');

        const trigger =
            document.getElementById('supplierQuickTimeButton');

        const wasOpen = popup.classList.contains('open');

        supplierCloseTimePopups();

        if (wasOpen) return;

        setVisualMode('quick');
        updateSelectedPreset();
        positionPopup(popup, trigger, 710);
    };

    window.supplierOpenCustomCalendar = function (event) {
        event?.preventDefault();
        event?.stopPropagation();

        const popup =
            document.getElementById('supplierCustomCalendarPopup');

        const trigger =
            document.getElementById('supplierCustomTimeButton');

        const allRadio =
            document.getElementById('supplierTimeAll');

        const customRadio =
            document.getElementById('supplierTimeCustom');

        const fromInput =
            document.getElementById('supplierDateFrom');

        const toInput =
            document.getElementById('supplierDateTo');

        const wasOpen =
            popup?.classList.contains('open');

        /*
         * Nhấn lần hai:
         * đóng popup và khôi phục dấu tick trước khi mở.
         */
        if (wasOpen) {
            supplierCloseTimePopups();
            return;
        }

        /*
         * Đóng popup khác trước, sau đó mới ghi nhớ trạng thái.
         */
        supplierCloseTimePopups();

        state.previousTimeMode =
            customRadio?.checked ? 'custom' : 'quick';

        state.previousDateFrom =
            fromInput?.value || '';

        state.previousDateTo =
            toInput?.value || '';

        /*
         * Chuyển trạng thái radio thật sang Tùy chỉnh khi mở.
         */
        if (allRadio) {
            allRadio.checked = false;
        }

        if (customRadio) {
            customRadio.checked = true;
        }

        state.originalFrom =
            parseIso(state.previousDateFrom);

        state.originalTo =
            parseIso(state.previousDateTo);

        state.draftFrom =
            cloneDate(state.originalFrom);

        state.draftTo =
            cloneDate(state.originalTo);

        const baseDate =
            state.draftFrom || new Date();

        state.visibleMonth = new Date(
            baseDate.getFullYear(),
            baseDate.getMonth(),
            1
        );

        setVisualMode('custom');
        supplierRenderCalendars();
        positionPopup(popup, trigger, 610);
    };

    function presetRange(preset) {
        const today = normalizeDate(new Date());

        switch (preset) {
            case 'today':
                return [today, today];

            case 'yesterday': {
                const yesterday = addDays(today, -1);
                return [yesterday, yesterday];
            }

            case 'this_week':
                return [startOfWeek(today), endOfWeek(today)];

            case 'last_week': {
                const lastWeek = addDays(startOfWeek(today), -7);
                return [lastWeek, addDays(lastWeek, 6)];
            }

            case 'last_7_days':
                return [addDays(today, -6), today];

            case 'this_month':
                return [startOfMonth(today), endOfMonth(today)];

            case 'last_month': {
                const lastMonth = new Date(
                    today.getFullYear(),
                    today.getMonth() - 1,
                    1
                );

                return [
                    startOfMonth(lastMonth),
                    endOfMonth(lastMonth)
                ];
            }

            case 'last_30_days':
                return [addDays(today, -29), today];

            case 'this_quarter':
                return [startOfQuarter(today), endOfQuarter(today)];

            case 'last_quarter': {
                const previousQuarter = new Date(
                    today.getFullYear(),
                    today.getMonth() - 3,
                    1
                );

                return [
                    startOfQuarter(previousQuarter),
                    endOfQuarter(previousQuarter)
                ];
            }

            case 'this_year':
                return [
                    new Date(today.getFullYear(), 0, 1),
                    new Date(today.getFullYear(), 11, 31)
                ];

            case 'last_year':
                return [
                    new Date(today.getFullYear() - 1, 0, 1),
                    new Date(today.getFullYear() - 1, 11, 31)
                ];

            default:
                return [null, null];
        }
    }

    window.supplierChoosePreset = function (preset, label) {
        const allRadio =
            document.getElementById('supplierTimeAll');

        const customRadio =
            document.getElementById('supplierTimeCustom');

        const fromInput =
            document.getElementById('supplierDateFrom');

        const toInput =
            document.getElementById('supplierDateTo');

        const labelElement =
            document.getElementById('supplierQuickTimeLabel');

        state.preset = preset;

        if (labelElement) {
            labelElement.textContent = label;
        }

        if (preset === 'all') {
            allRadio.checked = true;
            customRadio.checked = false;
            fromInput.value = '';
            toInput.value = '';
        } else {
            const [from, to] = presetRange(preset);

            allRadio.checked = false;
            customRadio.checked = true;
            fromInput.value = toIso(from);
            toInput.value = toIso(to);
        }

        setVisualMode('quick');
        updateSelectedPreset();
        supplierCloseTimePopups();

        if (typeof window.applySupplierFilters === 'function') {
            window.applySupplierFilters();
        }
    };

    function monthHtml(monthDate, side) {
        const year = monthDate.getFullYear();
        const month = monthDate.getMonth();
        const firstDay = new Date(year, month, 1);
        const mondayIndex = (firstDay.getDay() + 6) % 7;
        const gridStart = addDays(firstDay, -mondayIndex);

        let days = '';

        for (let index = 0; index < 42; index++) {
            const date = addDays(gridStart, index);
            const iso = toIso(date);

            const classes = ['supplier-calendar-day'];

            if (date.getMonth() !== month) {
                classes.push('other-month');
            }

            if (isBetween(date, state.draftFrom, state.draftTo)) {
                classes.push('in-range');
            }

            if (sameDate(date, state.draftFrom)) {
                classes.push('range-start');
            }

            if (sameDate(date, state.draftTo)) {
                classes.push('range-end');
            }

            days += `
                <button
                    type="button"
                    class="${classes.join(' ')}"
                    data-date="${iso}"
                    onclick="supplierCalendarPickDate('${iso}')"
                >
                    ${date.getDate()}
                </button>
            `;
        }

        const previousButton = side === 'left'
            ? `
                <button
                    type="button"
                    class="supplier-calendar-nav"
                    onclick="supplierCalendarMoveMonth(-1)"
                    aria-label="Tháng trước"
                >
                    ‹
                </button>
            `
            : '<span></span>';

        const nextButton = side === 'right'
            ? `
                <button
                    type="button"
                    class="supplier-calendar-nav"
                    onclick="supplierCalendarMoveMonth(1)"
                    aria-label="Tháng sau"
                >
                    ›
                </button>
            `
            : '<span></span>';

        return `
            <div class="supplier-calendar-header">
                ${previousButton}

                <strong>
                    ${monthNames[month]} ${year}
                </strong>

                ${nextButton}
            </div>

            <div class="supplier-calendar-weekdays">
                ${weekNames.map(name => `<span>${name}</span>`).join('')}
            </div>

            <div class="supplier-calendar-days">
                ${days}
            </div>
        `;
    }

    window.supplierRenderCalendars = function () {
        if (!state.visibleMonth) {
            const today = new Date();

            state.visibleMonth = new Date(
                today.getFullYear(),
                today.getMonth(),
                1
            );
        }

        const leftMonth = state.visibleMonth;
        const rightMonth = new Date(
            leftMonth.getFullYear(),
            leftMonth.getMonth() + 1,
            1
        );

        const left =
            document.getElementById('supplierCalendarMonthLeft');

        const right =
            document.getElementById('supplierCalendarMonthRight');

        if (left) left.innerHTML = monthHtml(leftMonth, 'left');
        if (right) right.innerHTML = monthHtml(rightMonth, 'right');

        const fromText =
            document.getElementById('supplierCalendarFromText');

        const toText =
            document.getElementById('supplierCalendarToText');

        const applyButton =
            document.getElementById('supplierCalendarApplyButton');

        if (fromText) {
            fromText.textContent = toDisplay(state.draftFrom);
        }

        if (toText) {
            toText.textContent = toDisplay(state.draftTo);
        }

        if (applyButton) {
            applyButton.disabled = !state.draftFrom || !state.draftTo;
        }
    };

    window.supplierCalendarMoveMonth = function (amount) {
        state.visibleMonth = new Date(
            state.visibleMonth.getFullYear(),
            state.visibleMonth.getMonth() + amount,
            1
        );

        supplierRenderCalendars();
    };

    window.supplierCalendarPickDate = function (iso) {
        const selected = parseIso(iso);

        if (
            !state.draftFrom ||
            (state.draftFrom && state.draftTo)
        ) {
            state.draftFrom = selected;
            state.draftTo = null;
        } else if (
            selected.getTime() < state.draftFrom.getTime()
        ) {
            state.draftTo = state.draftFrom;
            state.draftFrom = selected;
        } else {
            state.draftTo = selected;
        }

        supplierRenderCalendars();
    };

    window.supplierCalendarChooseToday = function () {
        const today = normalizeDate(new Date());

        state.draftFrom = today;
        state.draftTo = today;
        state.visibleMonth = new Date(
            today.getFullYear(),
            today.getMonth(),
            1
        );

        supplierRenderCalendars();
    };

    window.supplierApplyCustomCalendar = function () {
        if (!state.draftFrom || !state.draftTo) {
            return;
        }

        const allRadio =
            document.getElementById('supplierTimeAll');

        const customRadio =
            document.getElementById('supplierTimeCustom');

        const fromInput =
            document.getElementById('supplierDateFrom');

        const toInput =
            document.getElementById('supplierDateTo');

        allRadio.checked = false;
        customRadio.checked = true;
        fromInput.value = toIso(state.draftFrom);
        toInput.value = toIso(state.draftTo);

        state.preset = 'custom';


        /*
         * Người dùng đã nhấn Áp dụng:
         * xác nhận trạng thái Tùy chỉnh, không hoàn tác khi đóng.
         */
        state.previousTimeMode = null;
        state.previousDateFrom = '';
        state.previousDateTo = '';

        setVisualMode('custom');
        supplierCloseTimePopups();

        if (typeof window.applySupplierFilters === 'function') {
            window.applySupplierFilters();
        }
    };

    document.addEventListener('click', event => {
        const quickPopup =
            document.getElementById('supplierQuickTimePopup');

        const calendarPopup =
            document.getElementById('supplierCustomCalendarPopup');

        const quickButton =
            document.getElementById('supplierQuickTimeButton');

        const customButton =
            document.getElementById('supplierCustomTimeButton');

        if (
            !quickPopup?.contains(event.target) &&
            !calendarPopup?.contains(event.target) &&
            !quickButton?.contains(event.target) &&
            !customButton?.contains(event.target)
        ) {
            supplierCloseTimePopups();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            supplierCloseTimePopups();
        }
    });

    window.addEventListener('resize', supplierCloseTimePopups);
    window.addEventListener('scroll', supplierCloseTimePopups, true);

    document.addEventListener('DOMContentLoaded', () => {
        const isCustom =
            document.getElementById('supplierTimeCustom')?.checked;

        state.preset = isCustom ? 'custom' : 'all';
        setVisualMode(isCustom ? 'custom' : 'quick');
        updateSelectedPreset();
    });
})();
</script>
<!-- APPLE_SUPPLIER_KIOT_TIME_END -->


@endsection
