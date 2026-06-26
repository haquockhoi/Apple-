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
                <a href="{{ route('admin.purchase-orders.export') }}" class="kiot-btn-normal" style="display:inline-flex;align-items:center;text-decoration:none;">📤 Xuất file</a>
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
                    <div id="poDateCustom" style="display:{{ (request('date_from') || request('date_to')) ? 'grid' : 'none' }}; grid-template-columns:1fr; gap:6px; margin-top:6px;">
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
                    <div id="poBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                        <span>Đã chọn <strong id="poSelectedCount">0</strong> phiếu nhập</span>
                        <button type="button" onclick="poBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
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
                                        <tr class="kiot-purchase-row" onclick="togglePurchaseDetail({{ $purchaseOrder->id }})">
                                            <td class="text-center"><input type="checkbox" class="po-row-check" value="{{ $purchaseOrder->id }}" onclick="event.stopPropagation()"></td>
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
                                                        <button class="active" id="pdTabInfo-{{ $purchaseOrder->id }}" onclick="switchPdTab({{ $purchaseOrder->id }}, 'info')">Thông tin</button>
                                                      <button id="pdTabPay-{{ $purchaseOrder->id }}" onclick="switchPdTab({{ $purchaseOrder->id }}, 'pay')">Lịch sử thanh toán</button>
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

                                                    <div class="kiot-detail-body" id="pdPanePay-{{ $purchaseOrder->id }}" style="display:none;">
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
        <div style="padding:28px;text-align:center;color:#94a3b8;font-size:13px;">Chưa có lịch sử thanh toán cho phiếu này.</div>
    @endif
</div>
<div class="kiot-detail-footer">
                                                        <div class="footer-left">
                                                            <form id="delete-purchase-detail-{{ $purchaseOrder->id }}" action="{{ route('admin.purchase-orders.destroy', $purchaseOrder) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" onclick="openDeleteModal('delete-purchase-detail-{{ $purchaseOrder->id }}', 'Phiếu nhập: {{ $purchaseOrder->code }}')" class="footer-delete">🗑 Hủy</button>
                                                            </form>
                                                           <a href="{{ route('admin.purchase-orders.create', ['clone' => $purchaseOrder->id]) }}" class="footer-copy" style="text-decoration:none;">📋 Sao chép</a>
                                                            <a href="{{ route('admin.purchase-orders.export-detail', $purchaseOrder) }}" class="footer-copy" style="text-decoration:none;">📤 Xuất file</a>
                                                        </div>
                                                        <div class="footer-right">
                                                            <a href="{{ route('admin.purchase-orders.edit', $purchaseOrder) }}" class="detail-print-btn">Mở phiếu</a>
                                                           <button type="button" onclick="savePurchaseDetail({{ $purchaseOrder->id }})" class="detail-print-btn" style="background:var(--app-primary);border-color:var(--app-primary);color:#fff;">💾 Lưu</button>
                                                            <a href="{{ route('admin.purchase-returns.create', ['purchase_order' => $purchaseOrder->id]) }}" class="detail-print-btn" style="text-decoration:none;display:inline-flex;align-items:center;">↩ Trả hàng nhập</a>
                                                            @php $poLabels = $purchaseOrder->items->map(function ($it) { return ['code' => $it->product->code ?? '', 'name' => $it->product->name ?? '', 'price' => (float) ($it->import_price ?? 0), 'qty' => (int) ($it->quantity ?? 0)]; })->values(); @endphp
                                                        <button type="button" data-labels="{{ json_encode($poLabels, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" data-code="{{ $purchaseOrder->code }}" onclick="openLabelModal(this)" class="detail-print-btn">🏷 In tem mã</button>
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

    <style>
        html { scroll-behavior: smooth; }
        body { overflow-y: auto; }
        .kiot-purchase-page { min-height: calc(100vh - 96px); padding-bottom: 40px; }
        .kiot-page-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 10px; }
        .kiot-page-header h1 { font-size: 24px; font-weight: 800; color: #0f172a; }
        .kiot-page-header p { margin-top: 4px; font-size: 14px; color: #64748b; }
        .kiot-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .kiot-btn-primary-outline, .kiot-btn-normal, .kiot-icon-btn { height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; font-size: 14px; font-weight: 700; transition: .15s; }
        .kiot-btn-primary-outline { display: inline-flex; align-items: center; padding: 0 16px; border-color: var(--app-primary); color: var(--app-primary); }
        .kiot-btn-normal { padding: 0 14px; }
        .kiot-icon-btn { width: 38px; }
        .kiot-btn-primary-outline:hover, .kiot-btn-normal:hover, .kiot-icon-btn:hover { background: #f8fafc; }
        .kiot-success { margin-bottom: 10px; padding: 10px 14px; border: 1px solid #bbf7d0; border-radius: 8px; background: #f0fdf4; color: #15803d; font-size: 14px; font-weight: 600; }
        .kiot-page-layout { display: grid; grid-template-columns: 250px minmax(0, 1fr); gap: 16px; align-items: start; }
        .kiot-filter-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; position: sticky; top: 88px; max-height: calc(100vh - 110px); overflow-y: auto; }
        .filter-group { margin-bottom: 16px; }
        .filter-group h3 { margin-bottom: 8px; font-size: 14px; font-weight: 800; color: #0f172a; }
        .kiot-input { width: 100%; height: 36px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 10px; font-size: 13px; outline: none; color: #334155; background: #fff; }
        .kiot-input:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
        .kiot-check-line { display: flex; align-items: center; gap: 8px; min-height: 34px; padding: 5px 8px; border-radius: 7px; font-size: 13px; color: #334155; cursor: pointer; }
        .kiot-check-line:hover { background: #f8fafc; }
        .kiot-check-line input { width: 16px; height: 16px; accent-color: var(--app-primary); }
        .kiot-radio-line { min-height: 36px; margin-bottom: 8px; padding: 7px 10px; border: 1px solid #e2e8f0; border-radius: 7px; display: flex; align-items: center; justify-content: space-between; font-size: 13px; color: #334155; cursor: pointer; }
        .kiot-radio-line span { display: flex; align-items: center; gap: 8px; }
        .kiot-radio-line input { accent-color: var(--app-primary); }
        .kiot-radio-line:hover { background: #f8fafc; }
        .kiot-main-section { min-width: 0; }
        .kiot-search-row { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
        .kiot-search-box { flex: 1; min-width: 0; position: relative; }
        .kiot-search-box span { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #94a3b8; }
        .kiot-search-box input { width: 100%; height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 0 42px 0 36px; font-size: 14px; outline: none; }
        .kiot-search-box input:focus { border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
        .kiot-search-box button { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 28px; height: 28px; border-radius: 6px; }
        .kiot-search-box button:hover { background: #f1f5f9; }
        .kiot-total-text { white-space: nowrap; font-size: 14px; color: #64748b; }
        .kiot-total-text strong { color: #0f172a; font-weight: 800; }
        .kiot-table-card { overflow: hidden; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; }
        .kiot-table-wrap { width: 100%; overflow-x: auto; }
        .kiot-table { width: 100%; min-width: 900px; border-collapse: collapse; font-size: 13px; }
        .kiot-table thead tr { background: var(--app-primary-soft); border-bottom: 1px solid var(--app-primary-border); }
        .kiot-table th { height: 42px; padding: 8px 10px; color: #0f172a; font-weight: 800; white-space: nowrap; text-align: left; }
        .kiot-table th.text-right { text-align: right; }
        .kiot-table th.text-center { text-align: center; }
        .kiot-table td { padding: 8px 10px; border-bottom: 1px solid #edf2f7; vertical-align: middle; }
        .kiot-table td.text-right { text-align: right; }
        .kiot-table td.text-center { text-align: center; }
        .font-bold { font-weight: 800; }
        .kiot-summary-row { background: #ffffff; font-weight: 700; }
        .kiot-summary-row td { height: 38px; border-bottom: 1px solid #e2e8f0; }
        .kiot-table tbody tr.kiot-purchase-row { cursor: pointer; }
        .kiot-table tbody tr.kiot-purchase-row:hover { background: #f8fafc; }
        .kiot-table tbody tr.kiot-purchase-row.active { background: var(--app-primary-soft); outline: 1px solid var(--app-primary); outline-offset: -1px; }
        .check-col { width: 36px; }
        .code-col { font-weight: 700; color: var(--app-primary); white-space: nowrap; }
        .supplier-name-cell { display: flex; align-items: center; gap: 10px; }
        .supplier-avatar { width: 34px; height: 34px; flex-shrink: 0; border-radius: 50%; background: var(--app-primary-soft); color: var(--app-primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .supplier-title { font-weight: 700; color: #0f172a; line-height: 1.3; }
        .supplier-sub { margin-top: 2px; font-size: 12px; color: #64748b; }
        .status-badge { display: inline-flex; align-items: center; height: 24px; padding: 0 9px; border-radius: 999px; font-size: 12px; font-weight: 800; }
        .status-badge.green { background: #f0fdf4; color: #15803d; }
        .status-badge.yellow { background: #fefce8; color: #a16207; }
        .status-badge.red { background: #fef2f2; color: #b91c1c; }
        .kiot-purchase-detail-row.hidden { display: none; }
        .kiot-purchase-detail-row td { padding: 0; border-bottom: 1px solid var(--app-primary); }
        .kiot-detail-box { border: 2px solid var(--app-primary); border-top: none; background: #fff; }
        .kiot-detail-tabs { height: 40px; display: flex; align-items: center; gap: 24px; padding: 0 18px; border-bottom: 1px solid #e2e8f0; }
        .kiot-detail-tabs button { height: 40px; font-size: 13px; font-weight: 700; color: #334155; border-bottom: 2px solid transparent; }
        .kiot-detail-tabs button.active { color: var(--app-primary); border-bottom-color: var(--app-primary); }
        .kiot-detail-body { padding: 16px 18px; }
        .pd-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .pd-head-left { display: flex; align-items: center; gap: 12px; }
        .pd-code { font-size: 20px; font-weight: 800; color: #0f172a; }
        .pd-branch { font-size: 13px; color: #64748b; }
        .pd-info-row { display: flex; flex-wrap: wrap; gap: 8px 40px; margin-bottom: 10px; }
        .pd-info-item { font-size: 13px; color: #334155; }
        .pd-info-item label { color: #64748b; font-weight: 600; }
        .pd-info-item strong { color: #0f172a; font-weight: 700; }
        .pd-products { margin-top: 12px; }
        .pd-bottom { display: flex; gap: 16px; margin-top: 16px; align-items: flex-start; }
        .pd-note { flex: 1; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; min-height: 90px; }
        .pd-note label { display: block; margin-bottom: 5px; font-size: 12px; color: #64748b; font-weight: 700; }
        .pd-note p { font-size: 13px; color: #334155; line-height: 1.6; }
        .pd-note-input { width: 100%; min-height: 56px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; font-size: 13px; color: #334155; resize: vertical; font-family: inherit; }
        .pd-note-input:focus { outline: none; border-color: var(--app-primary); box-shadow: 0 0 0 1px var(--app-primary); }
        .pd-totals { width: 320px; flex-shrink: 0; }
        .pd-total-line { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 13px; color: #475569; border-bottom: 1px dashed #eef2f7; }
        .pd-total-line b { color: #0f172a; font-weight: 700; }
        .pd-total-line.pd-grand { font-size: 15px; font-weight: 800; color: #0f172a; border-bottom: none; }
        .pd-total-line.pd-grand b { color: var(--app-primary); font-size: 16px; }
        .detail-products-table { width: 100%; min-width: 640px; border-collapse: collapse; background: #fff; font-size: 13px; }
        .detail-products-table th { background: var(--app-primary-soft); padding: 8px; font-weight: 800; color: #0f172a; border-bottom: 1px solid var(--app-primary-soft); text-align: left; }
        .detail-products-table th.text-right { text-align: right; }
        .detail-products-table th.text-center { text-align: center; }
        .detail-products-table td { padding: 8px; border-bottom: 1px solid #edf2f7; }
        .detail-products-table td.text-right { text-align: right; }
        .detail-products-table td.text-center { text-align: center; }
        .kiot-detail-footer { min-height: 52px; padding: 10px 18px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; justify-content: space-between; align-items: center; }
        .footer-left, .footer-right { display: flex; align-items: center; gap: 10px; }
        .footer-delete, .footer-copy { font-size: 13px; font-weight: 700; color: #334155; }
        .footer-delete { color: #b91c1c; }
        .detail-print-btn, .detail-more-btn { height: 34px; border-radius: 7px; font-size: 13px; font-weight: 800; }
        .detail-print-btn { display: inline-flex; align-items: center; padding: 0 14px; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
        .detail-more-btn { width: 34px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-size: 18px; }
        .empty-state { padding: 48px 16px; text-align: center; }
        .empty-state div { font-size: 48px; margin-bottom: 10px; }
        .empty-state h3 { font-size: 16px; font-weight: 800; color: #0f172a; }
        .empty-state p { margin-top: 5px; color: #64748b; font-size: 14px; }
        .empty-state a { display: inline-flex; align-items: center; margin-top: 14px; height: 36px; padding: 0 14px; border-radius: 8px; background: var(--app-primary); color: #fff; font-size: 14px; font-weight: 800; }
        .kiot-pagination-row { margin-top: 8px; display: flex; justify-content: space-between; align-items: center; color: #64748b; font-size: 13px; }
        .kiot-pagination-row select { margin-left: 5px; height: 34px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 0 8px; background: #fff; }
        @media (max-width: 1200px) { .kiot-page-layout { grid-template-columns: 230px minmax(0, 1fr); } }
        @media (max-width: 1024px) {
            .kiot-page-header { align-items: flex-start; flex-direction: column; }
            .kiot-page-layout { grid-template-columns: 1fr; }
            .kiot-filter-panel { position: static; max-height: none; }
            .kiot-search-row { flex-direction: column; align-items: stretch; }
            .pd-bottom { flex-direction: column; }
            .pd-totals { width: 100%; }
            .kiot-detail-footer { align-items: flex-start; flex-direction: column; gap: 10px; }
        }
    </style>

    <script>
        function togglePurchaseDetail(purchaseId) {
            const detailRow = document.getElementById('purchase-detail-' + purchaseId);
            const clickedRow = detailRow ? detailRow.previousElementSibling : null;
            if (!detailRow || !clickedRow) return;
            const isOpening = detailRow.classList.contains('hidden');
            document.querySelectorAll('.kiot-purchase-detail-row').forEach(r => r.classList.add('hidden'));
            document.querySelectorAll('.kiot-purchase-row').forEach(r => r.classList.remove('active'));
            if (isOpening) {
                detailRow.classList.remove('hidden');
                clickedRow.classList.add('active');
                detailRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function switchPdTab(id, which) {
            const info = document.getElementById('pdPaneInfo-' + id);
            const pay = document.getElementById('pdPanePay-' + id);
            const tabInfo = document.getElementById('pdTabInfo-' + id);
            const tabPay = document.getElementById('pdTabPay-' + id);
            if (!info || !pay) return;
            if (which === 'pay') {
                info.style.display = 'none'; pay.style.display = 'block';
                if (tabPay) tabPay.classList.add('active');
                if (tabInfo) tabInfo.classList.remove('active');
            } else {
                info.style.display = 'block'; pay.style.display = 'none';
                if (tabInfo) tabInfo.classList.add('active');
                if (tabPay) tabPay.classList.remove('active');
            }
        }

        let poFilterTimer = null;
        function applyPoFilters() {
            const params = new URLSearchParams();
            const kw = document.getElementById('poSearch').value.trim();
            if (kw) params.set('keyword', kw);
            document.querySelectorAll('.po-status-check:checked').forEach(c => params.append('status[]', c.value));
            const timeMode = document.querySelector('input[name="purchase_time"]:checked');
            if (timeMode && timeMode.value === 'custom') {
                const f = document.getElementById('poDateFrom').value;
                const t = document.getElementById('poDateTo').value;
                if (f) params.set('date_from', f);
                if (t) params.set('date_to', t);
            }
            const creator = document.getElementById('poCreator').value;
            if (creator) params.set('user_id', creator);
            const receiver = document.getElementById('poReceiver').value;
            if (receiver) params.set('received_by', receiver);

            const base = '{{ route('admin.purchase-orders.index') }}';
            const url = base + (params.toString() ? ('?' + params.toString()) : '');

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nr = doc.getElementById('poResults');
                    if (nr) document.getElementById('poResults').innerHTML = nr.innerHTML;
                    const nt = doc.getElementById('poTotalCount');
                    if (nt) document.getElementById('poTotalCount').textContent = nt.textContent;
                    window.history.replaceState(null, '', url);
                })
                .catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.po-status-check').forEach(c => c.addEventListener('change', applyPoFilters));
            document.querySelectorAll('input[name="purchase_time"]').forEach(r => r.addEventListener('change', function () {
                const box = document.getElementById('poDateCustom');
                if (box) box.style.display = this.value === 'custom' ? 'grid' : 'none';
                if (this.value !== 'custom') {
                    document.getElementById('poDateFrom').value = '';
                    document.getElementById('poDateTo').value = '';
                    applyPoFilters();
                }
            }));
            document.getElementById('poDateFrom')?.addEventListener('change', applyPoFilters);
            document.getElementById('poDateTo')?.addEventListener('change', applyPoFilters);
           document.getElementById('poCreator')?.addEventListener('change', applyPoFilters);
            document.getElementById('poReceiver')?.addEventListener('change', applyPoFilters);
            document.getElementById('poSearch')?.addEventListener('input', function () {
                clearTimeout(poFilterTimer);
                poFilterTimer = setTimeout(applyPoFilters, 400);
            });
        });
    </script>

<style>
.po-modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:1000;align-items:center;justify-content:center}
.po-modal{background:#fff;border-radius:12px;width:560px;max-width:92vw;max-height:86vh;display:flex;flex-direction:column;box-shadow:0 20px 50px rgba(0,0,0,.25)}
.po-modal-head{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid #e2e8f0}
.po-modal-head h3{font-size:16px;font-weight:800;color:#0f172a}
.po-modal-x{font-size:22px;color:#64748b;line-height:1;background:none;border:none;cursor:pointer}
.po-modal-body{padding:14px 18px;overflow:auto}
.po-modal-table{width:100%;border-collapse:collapse;font-size:13px}
.po-modal-table th{text-align:left;padding:8px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:700}
.po-modal-table td{padding:8px;border-bottom:1px solid #f1f5f9}
.po-modal-table .text-center{text-align:center}
.po-modal-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 18px;border-top:1px solid #e2e8f0}
.po-modal-btn{height:38px;padding:0 18px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;border:1px solid #cbd5e1}
.po-modal-btn.ghost{background:#fff;color:#334155}
.po-modal-btn.primary{background:var(--app-primary);border-color:var(--app-primary);color:#fff}
.po-toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:#16a34a;color:#fff;padding:11px 20px;border-radius:8px;font-size:14px;font-weight:600;opacity:0;pointer-events:none;transition:.25s;z-index:1100}
.po-toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
</style>

<div id="poLabelModal" class="po-modal-overlay" style="display:none;">
    <div class="po-modal">
        <div class="po-modal-head">
            <h3>In tem mã</h3>
            <button type="button" onclick="closeLabelModal()" class="po-modal-x">&times;</button>
        </div>
        <div class="po-modal-body">
            <table class="po-modal-table">
                <thead><tr><th>Mã hàng</th><th>Tên hàng</th><th style="width:120px" class="text-center">Số lượng tem</th></tr></thead>
                <tbody id="poLabelRows"></tbody>
            </table>
        </div>
        <div class="po-modal-foot">
            <button type="button" onclick="closeLabelModal()" class="po-modal-btn ghost">Bỏ qua</button>
            <button type="button" onclick="printLabels()" class="po-modal-btn primary">🖨 In tem mã</button>
        </div>
    </div>
</div>
<div id="poToast" class="po-toast"></div>

<script>
function poToast(msg, ok){
    const t = document.getElementById('poToast');
    if(!t) return;
    t.textContent = msg;
    t.style.background = ok === false ? '#dc2626' : '#16a34a';
    t.classList.add('show');
    clearTimeout(window._poToastTimer);
    window._poToastTimer = setTimeout(function(){ t.classList.remove('show'); }, 2600);
}

function savePurchaseDetail(id){
    const ta = document.getElementById('pdNote-' + id);
    const note = ta ? ta.value : '';
    const meta = document.querySelector('meta[name="csrf-token"]');
    const token = meta ? meta.content : (document.querySelector('input[name="_token"]') ? document.querySelector('input[name="_token"]').value : '');
    fetch('/admin/purchase-orders/' + id + '/quick-update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ note: note })
    })
    .then(function(r){ return r.json(); })
    .then(function(d){ poToast(d.message || 'Đã lưu phiếu nhập.', true); })
    .catch(function(){ poToast('Lưu thất bại, thử lại nhé.', false); });
}

let poLabelData = [];
function openLabelModal(btn){
    try { poLabelData = JSON.parse(btn.dataset.labels || '[]'); } catch(e){ poLabelData = []; }
    const tb = document.getElementById('poLabelRows');
    tb.innerHTML = poLabelData.map(function(it, i){
        return '<tr><td>' + (it.code || '') + '</td><td>' + (it.name || '') + '</td><td class="text-center"><input type="number" min="0" class="po-label-qty" data-i="' + i + '" value="' + (it.qty || 1) + '" style="width:90px;padding:5px 7px;border:1px solid #cbd5e1;border-radius:5px;text-align:right;"></td></tr>';
    }).join('');
    document.getElementById('poLabelModal').style.display = 'flex';
}
function closeLabelModal(){ document.getElementById('poLabelModal').style.display = 'none'; }

function printLabels(){
    document.querySelectorAll('.po-label-qty').forEach(function(inp){
        const i = parseInt(inp.dataset.i);
        if(poLabelData[i]) poLabelData[i].qty = Math.max(0, parseInt(inp.value) || 0);
    });
    let cells = '';
    poLabelData.forEach(function(it){
        for(let k = 0; k < (it.qty || 0); k++){
            const price = (it.price || 0).toLocaleString('vi-VN');
            cells += '<div class="lbl"><div class="lbl-name">' + (it.name || '') + '</div>' +
                     '<svg class="bc" data-code="' + (it.code || '') + '"></svg>' +
                     '<div class="lbl-code">' + (it.code || '') + '</div>' +
                     '<div class="lbl-price">Giá: ' + price + ' đ</div></div>';
        }
    });
    if(!cells){ poToast('Chưa có tem nào để in.', false); return; }
    const w = window.open('', '_blank');
    w.document.write('<!doctype html><html><head><meta charset="utf-8"><title>In tem mã</title>' +
        '<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>' +
        '<style>*{box-sizing:border-box}body{margin:0;padding:14px;font-family:Arial,sans-serif;background:#fff}' +
        '.sheet{display:flex;flex-wrap:wrap;gap:8px}' +
        '.lbl{width:200px;border:1px solid #e2e8f0;border-radius:6px;padding:8px;text-align:center}' +
        '.lbl-name{font-size:12px;font-weight:700;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}' +
        '.bc{width:100%;height:48px}.lbl-code{font-size:12px;letter-spacing:1px}.lbl-price{font-size:12px;font-weight:700;margin-top:2px}' +
        '.bar{margin-bottom:12px;text-align:center}.bar button{padding:8px 16px;font-size:14px;cursor:pointer}' +
        '@media print{.bar{display:none}}</style></head><body>' +
        '<div class="bar"><button onclick="window.print()">🖨 In</button></div>' +
        '<div class="sheet">' + cells + '</div>' +
        '<script>window.onload=function(){try{document.querySelectorAll(".bc").forEach(function(s){JsBarcode(s,s.getAttribute("data-code")||"0",{format:"CODE128",displayValue:false,height:40,margin:0});});}catch(e){}};<\/script>' +
        '</body></html>');
    w.document.close();
    closeLabelModal();
    poToast('Đã mở bản in tem.', true);
}
</script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<style>
#poPreviewModal .po-modal{width:760px}
#poPrintArea{display:flex;flex-wrap:wrap;gap:8px}
.lbl{width:180px;border:1px solid #e2e8f0;border-radius:6px;padding:8px;text-align:center}
.lbl-name{font-size:12px;font-weight:700;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lbl .bc{width:100%;height:46px}
.lbl-code{font-size:12px;letter-spacing:1px}
.lbl-price{font-size:12px;font-weight:700;margin-top:2px}
@media print{
  body * { visibility: hidden !important; }
  #poPrintArea, #poPrintArea * { visibility: visible !important; }
  #poPrintArea { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>

<div id="poPreviewModal" class="po-modal-overlay" style="display:none;">
    <div class="po-modal">
        <div class="po-modal-head">
            <h3>Xem trước tem mã</h3>
            <button type="button" onclick="closePreview()" class="po-modal-x">&times;</button>
        </div>
        <div class="po-modal-body">
            <div id="poPrintArea"></div>
        </div>
        <div class="po-modal-foot">
            <button type="button" onclick="closePreview()" class="po-modal-btn ghost">Quay lại</button>
            <button type="button" onclick="window.print()" class="po-modal-btn primary">🖨 In</button>
        </div>
    </div>
</div>

<script>
function closePreview(){ document.getElementById('poPreviewModal').style.display = 'none'; }

function printLabels(){
    document.querySelectorAll('.po-label-qty').forEach(function(inp){
        const i = parseInt(inp.dataset.i);
        if(poLabelData[i]) poLabelData[i].qty = Math.max(0, parseInt(inp.value) || 0);
    });
    let cells = '';
    poLabelData.forEach(function(it){
        for(let k = 0; k < (it.qty || 0); k++){
            const price = (it.price || 0).toLocaleString('vi-VN');
            cells += '<div class="lbl"><div class="lbl-name">' + (it.name || '') + '</div>' +
                     '<svg class="bc" data-code="' + (it.code || '') + '"></svg>' +
                     '<div class="lbl-code">' + (it.code || '') + '</div>' +
                     '<div class="lbl-price">Giá: ' + price + ' đ</div></div>';
        }
    });
    if(!cells){ poToast('Chưa có tem nào để in.', false); return; }
    document.getElementById('poPrintArea').innerHTML = cells;
    document.getElementById('poLabelModal').style.display = 'none';
    document.getElementById('poPreviewModal').style.display = 'flex';
    if(window.JsBarcode){
        document.querySelectorAll('#poPrintArea .bc').forEach(function(s){
            try{ JsBarcode(s, s.getAttribute('data-code') || '0', {format:'CODE128', displayValue:false, height:40, margin:0}); }catch(e){}
        });
    }
}
</script>

<script>
        function poBulkToast(msg, isError) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.2);font-size:14px;background:' + (isError ? '#dc2626' : '#16a34a') + ';';
            document.body.appendChild(t);
            setTimeout(function () { t.remove(); }, 2500);
        }
        function poHeaderCheck() {
            return document.querySelector('.kiot-table thead input[type="checkbox"]');
        }
        function poGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('.po-row-check'));
        }
        function poUpdateBulkBar() {
            const checks = poGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('poBulkBar');
            const count = document.getElementById('poSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = poHeaderCheck();
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList && e.target.classList.contains('po-row-check')) {
                poUpdateBulkBar();
            }
        });
        document.addEventListener('DOMContentLoaded', function () {
            const all = poHeaderCheck();
            if (all) {
                all.style.cursor = 'pointer';
                all.addEventListener('change', function () {
                    poGetChecks().forEach(function (c) { c.checked = all.checked; });
                    poUpdateBulkBar();
                });
            }
        });
        async function poBulkDelete() {
            const ids = poGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' phiếu nhập đã chọn? Tồn kho sẽ được trừ lại. Hành động này không thể hoàn tác.', { title: 'Xóa phiếu nhập', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('{{ route("admin.purchase-orders.bulk-destroy") }}', {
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
                    poBulkToast(result.message || 'Không thể xóa phiếu nhập.', true);
                    return;
                }
                poBulkToast(result.message || 'Đã xóa phiếu nhập.');
                setTimeout(function () { location.reload(); }, 800);
            } catch (e) {
                poBulkToast('Có lỗi khi xóa.', true);
            }
        }
    </script>
@endsection
