@extends('layouts.admin')

@section('title', 'Bảng hoa hồng')

@section('content')
<div class="cm-page">
    <div class="cm-title">Bảng hoa hồng</div>

    <div class="cm-layout">
        <aside class="cm-sidebar">
            <div class="cm-section-title">Kiểu hiển thị</div>
            <label class="cm-radio">
                <input type="radio" name="cmView" value="product" {{ $viewMode === 'product' ? 'checked' : '' }} data-ia-on-change="h_18f6f2d09389">
                Hàng hóa
            </label>
            <label class="cm-radio">
                <input type="radio" name="cmView" value="employee" {{ $viewMode === 'employee' ? 'checked' : '' }} data-ia-on-change="h_4c2c95a6f2e0">
                Nhân viên áp dụng
            </label>

            <div class="cm-section-title mt">Bảng hoa hồng</div>
            <div class="cm-search-small">
                <span>⌕</span>
                <input placeholder="Tìm kiếm bảng hoa hồng" data-ia-on-input="h_77a58f308f80">
            </div>

            <div class="cm-rule-list" id="cmRuleList">
                @foreach($rules as $rule)
                    <a class="cm-rule {{ $activeRule && $activeRule->id === $rule->id ? 'active' : '' }}"
                       href="{{ route('admin.commissions.index', ['view' => $viewMode, 'rule_id' => $rule->id]) }}">
                        {{ $rule->name }}
                    </a>
                @endforeach
            </div>

            <div class="cm-line"></div>
            <button type="button" class="cm-add-rule" data-ia-on-click="h_c1334449e728">⊕ Thêm bảng</button>

            @if($viewMode === 'product')
                <div class="cm-section-title mt">Nhóm hàng</div>
                <div class="cm-search-small">
                    <span>⌕</span>
                    <input placeholder="Tìm kiếm nhóm hàng">
                </div>
                <a class="cm-cat {{ empty($categoryId) ? 'active' : '' }}" href="{{ route('admin.commissions.index', ['view' => 'product', 'rule_id' => optional($activeRule)->id]) }}">Tất cả</a>
                @foreach($categories as $cat)
                    <a class="cm-cat {{ (string)$categoryId === (string)$cat->id ? 'active' : '' }}"
                       href="{{ route('admin.commissions.index', ['view' => 'product', 'rule_id' => optional($activeRule)->id, 'category_id' => $cat->id]) }}">
                        › {{ $cat->name }}
                    </a>
                @endforeach
            @else
                <div class="cm-section-title mt">Phòng ban</div>
                <div class="cm-select-disabled">Chọn phòng ban</div>
            @endif
        </aside>

        <main class="cm-main">
            <div class="cm-actions">
                <button class="cm-btn" data-ia-on-click="h_c75dbbb4edea">↪ Import</button>
                <a class="cm-btn" href="{{ route('admin.commissions.export', ['view' => $viewMode, 'rule_id' => optional($activeRule)->id]) }}">↱ Xuất file</a>
                <button class="cm-icon">☷</button>
            </div>

            <div class="cm-table-card">
                <table class="cm-table">
                    @if($viewMode === 'product')
                        <thead>
                            <tr>
                                <th class="ia_s_8d5f089ef981"><input type="checkbox" checked></th>
                                <th class="ia_s_7c07cdf8bde7">Mã hàng</th>
                                <th>Tên hàng</th>
                                <th class="ia_s_830eb98674b0">Đơn vị tính</th>
                                <th class="ia_s_8af2e0d8d54b">Giá bán chung</th>
                                <th class="ia_s_8af2e0d8d54b">Giá vốn</th>
                                <th class="ia_s_4494b9d26ead">Lợi nhuận tạm tính ⓘ</th>
                                <th class="ia_s_54d37423566c">% hoa hồng</th>
                            </tr>
                            <tr class="cm-filter-row">
                                <td></td>
                                <td><input placeholder="Tìm kiếm mã hàng" value="{{ $q }}"></td>
                                <td><input placeholder="Tìm kiếm tên hàng" value="{{ $q }}"></td>
                                <td colspan="5"></td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $p)
                                @php
                                    $item = $commissionMap->get($p->id);
                                    $sell = (float)($p->selling_price ?? 0);
                                    $cost = (float)($p->import_price ?? 0);
                                @endphp
                                <tr class="cm-data-row" data-id="{{ $p->id }}">
                                    <td><input type="checkbox"></td>
                                    <td>{{ $p->code }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->unit }}</td>
                                    <td class="num">{{ number_format($sell, 0, ',', '.') }}</td>
                                    <td class="num">{{ number_format($cost, 0, ',', '.') }}</td>
                                    <td class="num">{{ number_format($sell - $cost, 0, ',', '.') }}</td>
                                    <td><input class="cm-money cm-percent" value="{{ (float)($item->commission_percent ?? 0) }}"></td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="cm-empty">Không tìm thấy kết quả phù hợp</td></tr>
                            @endforelse
                        </tbody>
                    @else
                        <thead>
                            <tr>
                                <th class="ia_s_8d5f089ef981"><input type="checkbox" checked></th>
                                <th class="ia_s_28c0f6ec6e2b">Loại hình</th>
                                <th class="ia_s_d52ddd0894ea">Mã nhân viên</th>
                                <th>Tên nhân viên</th>
                                <th class="ia_s_d52ddd0894ea">Phòng ban</th>
                                <th class="ia_s_0fac9183d5af">Bảng hoa hồng áp dụng</th>
                                <th class="ia_s_54d37423566c">% hoa hồng</th>
                            </tr>
                            <tr class="cm-filter-row">
                                <td></td>
                                <td></td>
                                <td colspan="2"><input placeholder="Tìm kiếm tên nhân viên, mã nhân viên" value="{{ $q }}"></td>
                                <td colspan="4"></td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $e)
                                @php $item = $commissionMap->get($e->id); @endphp
                                <tr class="cm-data-row" data-id="{{ $e->id }}">
                                    <td><input type="checkbox"></td>
                                    <td>Nhân viên áp dụng</td>
                                    <td>{{ $e->code }}</td>
                                    <td>{{ $e->name }}</td>
                                    <td>{{ $e->department }}</td>
                                    <td>{{ $activeRule->name ?? 'Chưa chọn bảng' }}</td>
                                    <td><input class="cm-money cm-percent" value="{{ (float)($item->commission_percent ?? 0) }}"></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="cm-empty">Không tìm thấy kết quả phù hợp</td></tr>
                            @endforelse
                        </tbody>
                    @endif
                </table>
            </div>

            @if($activeRule)
                <div class="cm-save-bar">
                    <span>Đang áp dụng bảng: <b>{{ $activeRule->name }}</b></span>
                    <button data-ia-on-click="h_b89dcde29615">Lưu hoa hồng</button>
                </div>
            @endif
        </main>
    </div>
</div>

<div class="cm-modal" id="cmCreateModal">
    <div class="cm-backdrop" data-ia-on-click="h_9656b82741cd"></div>
    <div class="cm-create-box">
        <div class="cm-modal-head">
            <h2>Thêm mới điều kiện hoa hồng</h2>
            <button data-ia-on-click="h_9656b82741cd">×</button>
        </div>
        <div class="cm-form">
            <label>Tên</label>
            <input id="cmNewName">

            <label>Phạm vi áp dụng</label>
            <div class="cm-form-radios">
                <label><input type="radio" name="cmScope" value="all" checked> Toàn hệ thống</label>
                <label><input type="radio" name="cmScope" value="branch"> Chi nhánh</label>
            </div>
            <input id="cmBranchName" class="cm-branch" placeholder="Chọn chi nhánh áp dụng" disabled>

            <label>Trạng thái</label>
            <div class="cm-form-radios">
                <label><input type="radio" name="cmStatus" value="active" checked> Áp dụng</label>
                <label><input type="radio" name="cmStatus" value="inactive"> Ngừng áp dụng</label>
            </div>
        </div>
        <div class="cm-modal-foot">
            <button data-ia-on-click="h_9656b82741cd">Bỏ qua</button>
            <button class="primary" data-ia-on-click="h_003583dc87b5">Lưu</button>
        </div>
    </div>
</div>

<div class="cm-modal" id="cmImportModal">
    <div class="cm-backdrop" data-ia-on-click="h_9ce76eb58192"></div>
    <div class="cm-import-box">
        <div class="cm-modal-head">
            <h2>Thêm sản phẩm từ file excel</h2>
            <button data-ia-on-click="h_9ce76eb58192">×</button>
        </div>
        <form id="cmImportForm" enctype="multipart/form-data">
    <div class="cm-import-body">
        Tải về file mẫu: <a href="javascript:void(0)">Excel file</a>

        <input class="ia_s_6b99de8b696f"
            type="file"
            id="cmImportFile"
            name="file"
            accept=".xlsx,.xls,.csv"
           
            data-ia-on-change="h_655738b9b717"
        >

        <div class="ia_s_5373726ea5fe" id="cmImportFileName"></div>
    </div>

    <div class="cm-modal-foot">
        <button type="button" class="primary" data-ia-on-click="h_f57638cb3e99">
            Chọn file dữ liệu
        </button>

        <button type="button" class="primary" data-ia-on-click="h_16216a1fc697">
            Import
        </button>
    </div>
</form>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/commissions/index-style-1.css') }}?v=1">

<script
    src="{{ asset('assets/admin/commissions/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>optional($activeRule)->id,'e2'=>route('admin.commissions.store-rule'),'e3'=>$viewMode,'e4'=>route('admin.commissions.import')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
