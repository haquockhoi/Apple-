@extends('layouts.admin')

@section('title', 'Nhập hàng | Apple Admin')
@section('page-title', 'Nhập hàng')

@section('content')
    <div class="kiot-purchase-page">

        <div class="kiot-page-header">
            <div>
                <h1>Nhập hàng</h1>
                <p>Quản lý phiếu nhập hàng từ nhà cung cấp và tự động cộng tồn kho laptop.</p>
            </div>
            <div class="kiot-actions">
                <a href="{{ route('admin.purchase-orders.create') }}" class="kiot-btn-primary-outline">+ Nhập hàng</a>
                <a href="{{ route('admin.purchase-orders.export') }}" class="kiot-btn-normal ia_s_766c5a818a68">📤 Xuất file</a>
                <button type="button" class="kiot-icon-btn">☰</button>
                <button type="button" class="kiot-icon-btn">⚙</button>
                <button type="button" class="kiot-icon-btn">?</button>
            </div>
        </div>

        @if (session('success'))
            <div class="kiot-success">{{ session('success') }}</div>
        @endif

        <div class="kiot-page-layout">

            @php $sel = request('status', ['draft', 'completed', 'cancelled']); @endphp
            <aside class="kiot-filter-panel">
                <div class="filter-group">
                    <h3>Trạng thái</h3>
                    <label class="kiot-check-line"><input type="checkbox" class="po-status-check" value="draft" {{ in_array('draft', $sel) ? 'checked' : '' }}> Phiếu tạm</label>
                    <label class="kiot-check-line"><input type="checkbox" class="po-status-check" value="completed" {{ in_array('completed', $sel) ? 'checked' : '' }}> Đã nhập hàng</label>
                    <label class="kiot-check-line"><input type="checkbox" class="po-status-check" value="cancelled" {{ in_array('cancelled', $sel) ? 'checked' : '' }}> Đã hủy</label>
                </div>

                <div class="filter-group">
                    <h3>Thời gian</h3>
                    <label class="kiot-radio-line">
                        <span><input type="radio" name="purchase_time" value="" {{ (request('date_from') || request('date_to')) ? '' : 'checked' }}> Toàn thời gian</span>
                        <b>›</b>
                    </label>
                    <label class="kiot-radio-line">
                        <span><input type="radio" name="purchase_time" value="custom" {{ (request('date_from') || request('date_to')) ? 'checked' : '' }}> Tùy chỉnh</span>
                        <b>📅</b>
                    </label>
                    <div id="poDateCustom" class="ia-date-custom {{ (request('date_from') || request('date_to')) ? 'is-visible' : '' }}">
                        <input type="date" id="poDateFrom" class="kiot-input" value="{{ request('date_from') }}">
                        <input type="date" id="poDateTo" class="kiot-input" value="{{ request('date_to') }}">
                    </div>
                </div>

                <div class="filter-group">
                    <h3>Người tạo</h3>
                    <select id="poCreator" class="kiot-input">
                        <option value="">Chọn người tạo</option>
                        @foreach ($creators as $creator)
                            <option value="{{ $creator->id }}" {{ request('user_id') == $creator->id ? 'selected' : '' }}>{{ $creator->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <h3>Số hóa đơn đầu vào</h3>
                    <input type="text" class="kiot-input" placeholder="Theo số hóa đơn đầu vào">
                </div>

               <div class="filter-group">
                    <h3>Người nhập</h3>
                    <select id="poReceiver" class="kiot-input">
                        <option value="">Chọn người nhập</option>
                        @foreach ($creators as $creator)
                            <option value="{{ $creator->id }}" {{ request('received_by') == $creator->id ? 'selected' : '' }}>{{ $creator->name }}</option>
                        @endforeach
                    </select>
                </div>
            </aside>

            <section class="kiot-main-section">

                <div class="kiot-search-row">
                    <div class="kiot-search-box">
                        <span>🔍</span>
                        <input type="text" id="poSearch" value="{{ request('keyword') }}" placeholder="Theo mã phiếu nhập, nhà cung cấp">
                        <button type="button">⚙</button>
                    </div>
                    <div class="kiot-total-text">
                        Tổng: <strong id="poTotalCount">{{ $purchaseOrders->total() }}</strong> phiếu
                    </div>
                </div>

                <div id="poResults">
                    <div class="ia_s_77037b4291f5" id="poBulkBar">
                        <span>Đã chọn <strong id="poSelectedCount">0</strong> phiếu nhập</span>
                        <button class="ia_s_597a68f9c598" type="button" data-ia-on-click="h_a9b2822ba0fd">🗑 Xóa</button>
                    </div>
                    <div class="kiot-table-card">
                        <div class="kiot-table-wrap">
                            <table class="kiot-table">
                                <thead>
                                    <tr>
                                        <th class="check-col"><input type="checkbox"></th>
                                        <th>Mã nhập hàng</th>
                                        <th>Thời gian</th>
                                        <th>Mã NCC</th>
                                        <th>Nhà cung cấp</th>
                                        <th class="text-right">Cần trả NCC</th>
                                        <th class="text-center">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($purchaseOrders->count() > 0)
                                        <tr class="kiot-summary-row">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="font-bold">Tổng</td>
                                            <td class="text-right font-bold">{{ number_format($purchaseOrders->sum('total_amount'), 0, ',', '.') }}</td>
                                            <td></td>
                                        </tr>
                                    @endif

                                    @forelse ($purchaseOrders as $purchaseOrder)
                                        <tr class="kiot-purchase-row" data-ia-on-click="dyn_purchase_toggle" data-ia-id="{{ $purchaseOrder->id }}">
                                            <td class="text-center"><input type="checkbox" class="po-row-check" value="{{ $purchaseOrder->id }}" data-ia-on-click="h_2ce8cf9589ca"></td>
                                            <td class="code-col">{{ $purchaseOrder->code }}</td>
                                            <td>{{ $purchaseOrder->created_at ? $purchaseOrder->created_at->format('d/m/Y H:i') : '' }}</td>
                                            <td>{{ $purchaseOrder->supplier->code ?? '' }}</td>
                                            <td>
                                                <div class="supplier-name-cell">
                                                    <div class="supplier-avatar">{{ mb_substr($purchaseOrder->supplier->name ?? 'N', 0, 1) }}</div>
                                                    <div>
                                                        <div class="supplier-title">{{ $purchaseOrder->supplier->name ?? 'Không có NCC' }}</div>
                                                        <div class="supplier-sub">{{ $purchaseOrder->supplier->phone ?? 'Chưa có SĐT' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right">{{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                @if ($purchaseOrder->status === 'completed')
                                                    <span class="status-badge green">Đã nhập hàng</span>
                                                @elseif ($purchaseOrder->status === 'cancelled')
                                                    <span class="status-badge red">Đã hủy</span>
                                                @else
                                                    <span class="status-badge yellow">Phiếu tạm</span>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr id="purchase-detail-{{ $purchaseOrder->id }}" class="kiot-purchase-detail-row hidden">
                                            <td colspan="7">
                                                <div class="kiot-detail-box">
                                                    <div class="kiot-detail-tabs">
                                                        <button class="active" id="pdTabInfo-{{ $purchaseOrder->id }}" data-ia-on-click="dyn_purchase_tab_info" data-ia-id="{{ $purchaseOrder->id }}">Thông tin</button>
                                                      <button id="pdTabPay-{{ $purchaseOrder->id }}" data-ia-on-click="dyn_purchase_tab_pay" data-ia-id="{{ $purchaseOrder->id }}">Lịch sử thanh toán</button>
                                                    </div>

                                                   <div class="kiot-detail-body" id="pdPaneInfo-{{ $purchaseOrder->id }}">
                                                        <div class="pd-head">
                                                            <div class="pd-head-left">
                                                                <span class="pd-code">{{ $purchaseOrder->code }}</span>
                                                                @if ($purchaseOrder->status === 'completed')
                                                                    <span class="status-badge green">Đã nhập hàng</span>
                                                                @elseif ($purchaseOrder->status === 'cancelled')
                                                                    <span class="status-badge red">Đã hủy</span>
                                                                @else
                                                                    <span class="status-badge yellow">Phiếu tạm</span>
                                                                @endif
                                                            </div>
                                                            <div class="pd-branch">Chi nhánh trung tâm</div>
                                                        </div>

                                                        <div class="pd-info-row">
                                                            <div class="pd-info-item"><label>Người tạo:</label> <strong>{{ $purchaseOrder->user->name ?? 'Không rõ' }}</strong></div>
                                                            <div class="pd-info-item"><label>Người nhập:</label> <strong>{{ $purchaseOrder->receivedBy->name ?? ($purchaseOrder->user->name ?? 'Không rõ') }}</strong></div>
                                                            <div class="pd-info-item"><label>Ngày nhập:</label> <strong>{{ $purchaseOrder->purchase_date ? \Carbon\Carbon::parse($purchaseOrder->purchase_date)->format('d/m/Y') : 'Chưa có' }}</strong></div>
                                                        </div>
                                                        <div class="pd-info-row">
                                                            <div class="pd-info-item"><label>Tên NCC:</label> <strong>{{ $purchaseOrder->supplier->name ?? 'Không có NCC' }}</strong></div>
                                                        </div>

                                                        <div class="pd-products">
                                                            <table class="detail-products-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Mã hàng</th>
                                                                        <th>Tên hàng</th>
                                                                        <th class="text-center">Số lượng</th>
                                                                        <th class="text-right">Đơn giá</th>
                                                                        <th class="text-right">Giảm giá</th>
                                                                        <th class="text-right">Giá nhập</th>
                                                                        <th class="text-right">Thành tiền</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse ($purchaseOrder->items ?? [] as $item)
                                                                        <tr>
                                                                            <td>{{ $item->product->code ?? '' }}</td>
                                                                            <td>{{ $item->product->name ?? 'Không rõ sản phẩm' }}</td>
                                                                            <td class="text-center">{{ $item->quantity ?? 0 }}</td>
                                                                            <td class="text-right">{{ number_format($item->import_price ?? 0, 0, ',', '.') }}</td>
                                                                            <td class="text-right">0</td>
                                                                            <td class="text-right">{{ number_format($item->import_price ?? 0, 0, ',', '.') }}</td>
                                                                            <td class="text-right">{{ number_format($item->total_price ?? (($item->quantity ?? 0) * ($item->import_price ?? 0)), 0, ',', '.') }}</td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr><td colspan="7" class="text-center text-slate-500">Chưa có dữ liệu chi tiết hàng nhập.</td></tr>
                                                                    @endforelse
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div class="pd-bottom">
                                                            <div class="pd-note">
                                                                <label>Ghi chú</label>
                                                               <textarea id="pdNote-{{ $purchaseOrder->id }}" class="pd-note-input" placeholder="Nhập ghi chú...">{{ $purchaseOrder->note }}</textarea>
                                                            </div>
                                                            <div class="pd-totals">
                                                                <div class="pd-total-line"><span>Số lượng mặt hàng</span><b>{{ $purchaseOrder->items->count() }}</b></div>
                                                                <div class="pd-total-line"><span>Tổng tiền hàng ({{ $purchaseOrder->items->sum('quantity') }})</span><b>{{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</b></div>
                                                                <div class="pd-total-line"><span>Giảm giá</span><b>0</b></div>
                                                                <div class="pd-total-line pd-grand"><span>Tổng cộng</span><b>{{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</b></div>
                                                                <div class="pd-total-line"><span>Tiền đã trả NCC</span><b>0</b></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="kiot-detail-body ia_s_c8be1ccba60b" id="pdPanePay-{{ $purchaseOrder->id }}">
    @if ($purchaseOrder->status === 'completed')
        <table class="detail-products-table">
            <thead>
                <tr>
                    <th>Mã phiếu</th>
                    <th>Thời gian</th>
                    <th>Người tạo</th>
                    <th>Phương thức</th>
                    <th class="text-center">Trạng thái</th>
                    <th class="text-right">Tiền chi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="code-col">TT{{ $purchaseOrder->code }}</td>
                    <td>{{ $purchaseOrder->created_at ? $purchaseOrder->created_at->format('d/m/Y H:i') : '' }}</td>
                    <td>{{ $purchaseOrder->user->name ?? 'Không rõ' }}</td>
                    <td>Tiền mặt</td>
                    <td class="text-center"><span class="status-badge green">Đã thanh toán</span></td>
                    <td class="text-right">{{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    @else
        <div class="ia_s_60355c281aee">Chưa có lịch sử thanh toán cho phiếu này.</div>
    @endif
</div>
<div class="kiot-detail-footer">
                                                        <div class="footer-left">
                                                            <form id="delete-purchase-detail-{{ $purchaseOrder->id }}" action="{{ route('admin.purchase-orders.destroy', $purchaseOrder) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" data-ia-on-click="dyn_purchase_delete" data-ia-form-id="delete-purchase-detail-{{ $purchaseOrder->id }}" data-ia-label="Phiếu nhập: {{ $purchaseOrder->code }}" class="footer-delete">🗑 Hủy</button>
                                                            </form>
                                                           <a href="{{ route('admin.purchase-orders.create', ['clone' => $purchaseOrder->id]) }}" class="footer-copy ia_s_4edeb9e71d86">📋 Sao chép</a>
                                                            <a href="{{ route('admin.purchase-orders.export-detail', $purchaseOrder) }}" class="footer-copy ia_s_4edeb9e71d86">📤 Xuất file</a>
                                                        </div>
                                                        <div class="footer-right">
                                                            <a href="{{ route('admin.purchase-orders.edit', $purchaseOrder) }}" class="detail-print-btn">Mở phiếu</a>
                                                           <button type="button" data-ia-on-click="dyn_purchase_save" data-ia-id="{{ $purchaseOrder->id }}" class="detail-print-btn ia_s_a8b617cd879e">💾 Lưu</button>
                                                            <a href="{{ route('admin.purchase-returns.create', ['purchase_order' => $purchaseOrder->id]) }}" class="detail-print-btn ia_s_c799d6183e13">↩ Trả hàng nhập</a>
                                                            @php $poLabels = $purchaseOrder->items->map(function ($it) { return ['code' => $it->product->code ?? '', 'name' => $it->product->name ?? '', 'price' => (float) ($it->import_price ?? 0), 'qty' => (int) ($it->quantity ?? 0)]; })->values(); @endphp
                                                        <button type="button" data-labels="{{ json_encode($poLabels, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" data-code="{{ $purchaseOrder->code }}" data-ia-on-click="h_6ad84cbe5ec4" class="detail-print-btn">🏷 In tem mã</button>
                                                            <button type="button" class="detail-more-btn">⋯</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7">
                                                <div class="empty-state">
                                                    <div>📦</div>
                                                    <h3>Chưa có phiếu nhập nào</h3>
                                                    <p>Hãy tạo phiếu nhập đầu tiên để cộng tồn kho sản phẩm.</p>
                                                    <a href="{{ route('admin.purchase-orders.create') }}">+ Nhập hàng</a>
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
                        @if ($purchaseOrders->hasPages())
                            <div>{{ $purchaseOrders->links() }}</div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/admin/purchase-orders/index-style-1.css') }}?v=1">

    <script
    src="{{ asset('assets/admin/purchase-orders/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route('admin.purchase-orders.index')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

<link rel="stylesheet" href="{{ asset('assets/admin/purchase-orders/index-style-2.css') }}?v=2">

<div id="poLabelModal" class="po-modal-overlay ia_s_c8be1ccba60b">
    <div class="po-modal">
        <div class="po-modal-head">
            <h3>In tem mã</h3>
            <button type="button" data-ia-on-click="h_7311e0dda1de" class="po-modal-x">&times;</button>
        </div>
        <div class="po-modal-body">
            <table class="po-modal-table">
                <thead><tr><th>Mã hàng</th><th>Tên hàng</th><th class="text-center ia_s_465bfea3edc5">Số lượng tem</th></tr></thead>
                <tbody id="poLabelRows"></tbody>
            </table>
        </div>
        <div class="po-modal-foot">
            <button type="button" data-ia-on-click="h_7311e0dda1de" class="po-modal-btn ghost">Bỏ qua</button>
            <button type="button" data-ia-on-click="h_b859ef164c13" class="po-modal-btn primary">🖨 In tem mã</button>
        </div>
    </div>
</div>
<div id="poToast" class="po-toast"></div>

<script
    src="{{ asset('assets/admin/purchase-orders/manual-script-2.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>asset('assets/admin/purchase-orders/index-style-3.css')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<link rel="stylesheet" href="{{ asset('assets/admin/purchase-orders/index-style-4.css') }}?v=4">

<div id="poPreviewModal" class="po-modal-overlay ia_s_c8be1ccba60b">
    <div class="po-modal">
        <div class="po-modal-head">
            <h3>Xem trước tem mã</h3>
            <button type="button" data-ia-on-click="h_0e056a9273cd" class="po-modal-x">&times;</button>
        </div>
        <div class="po-modal-body">
            <div id="poPrintArea"></div>
        </div>
        <div class="po-modal-foot">
            <button type="button" data-ia-on-click="h_0e056a9273cd" class="po-modal-btn ghost">Quay lại</button>
            <button type="button" data-ia-on-click="h_b7805e08b2a6" class="po-modal-btn primary">🖨 In</button>
        </div>
    </div>
</div>

<script src="{{ asset('assets/admin/purchase-orders/index-script-1.js') }}?v=1"></script>

<script
    src="{{ asset('assets/admin/purchase-orders/manual-script-3.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>route("admin.purchase-orders.bulk-destroy"),'e1'=>csrf_token()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
