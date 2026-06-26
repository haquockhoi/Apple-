    @extends('layouts.admin')

    @section('title', 'Hàng hóa | Apple Admin')

    @section('page-title', 'Hàng hóa')

    @section('content')
        @php
        $modalCategories = \App\Models\Category::where('status', true)->orderBy('name')->get();

        $modalBrands = class_exists(\App\Models\Brand::class)
            ? \App\Models\Brand::orderBy('name')->get()
            : collect();

        $filterSuppliers = class_exists(\App\Models\Supplier::class)
            ? \App\Models\Supplier::orderBy('name')->get()
            : collect();

        $filterLocations = \App\Models\Product::query()
            ->whereNotNull('location')
            ->where('location', '<>', '')
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        $productTypes = [
            'product' => 'Hàng hóa',
            'imei' => 'Hàng hóa - Serial/IMEI',
            'service' => 'Dịch vụ',
            'combo' => 'Combo - đóng gói',
        ];
    @endphp
        <div class="kiot-product-page">
            <form id="productFilterForm" method="GET" action="{{ route('admin.products.index') }}"></form>

            {{-- Header --}}
            <div class="kiot-page-header">
                <div>
                    <h1>Hàng hóa</h1>
                
                </div>

                <div class="kiot-actions">
                <button type="button" class="kiot-btn-primary-outline" onclick="openProductCreateModal()">+ Tạo mới</button>

                    <form id="productImportForm"
                        action="{{ route('admin.products.import') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="inline-flex">
                        @csrf

                        <input id="productImportInput"
                            type="file"
                            name="import_file"
                            accept=".csv,.txt"
                            class="hidden">

                        <button type="button"
                                class="kiot-btn-normal"
                                onclick="document.getElementById('productImportInput').click()">
                            📥 Import file
                        </button>
                    </form>

                    <a href="{{ route('admin.products.export') }}" class="kiot-btn-normal">
                        📤 Xuất file
                    </a>

                </div>
            </div>

            @if (session('success'))
                <div class="kiot-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('import_file'))
                <div class="kiot-error">
                    {{ $errors->first('import_file') }}
                </div>
            @endif

            <div class="kiot-page-layout">

                {{-- Filter trái --}}
            <aside class="kiot-filter-panel">

        {{-- Nhóm hàng --}}
        <div class="filter-group">
            <div class="filter-title-row">
                <h3>Nhóm hàng</h3>
                <a href="javascript:void(0)" onclick="openCategoryQuickModal('productCreateForm')">Tạo mới</a>
            </div>

            <select
                name="category_id"
                form="productFilterForm"
                class="kiot-input js-product-filter-submit"
            >
                <option value="">Chọn nhóm hàng</option>

                @foreach ($modalCategories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tồn kho --}}
        <div class="filter-group">
            <h3>Tồn kho</h3>

            <select
                name="stock_status"
                form="productFilterForm"
                class="kiot-input js-product-filter-submit"
            >
                <option value="" {{ request('stock_status') === null ? 'selected' : '' }}>Tất cả</option>
                <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>Còn hàng</option>
                <option value="out_stock" {{ request('stock_status') === 'out_stock' ? 'selected' : '' }}>Hết hàng</option>
            </select>
        </div>

        {{-- Dự kiến hết hàng --}}
        <div class="filter-group">
            <h3>Dự kiến hết hàng</h3>

            <label class="kiot-radio-line">
                <span>
                    <input
                        type="radio"
                        name="stock_time"
                        value=""
                        form="productFilterForm"
                        class="js-product-filter-submit"
                        {{ request('stock_time') ? '' : 'checked' }}
                    >
                    Toàn thời gian
                </span>
                <b>›</b>
            </label>

            <label class="kiot-radio-line">
                <span>
                    <input
                        type="radio"
                        name="stock_time"
                        value="custom"
                        form="productFilterForm"
                        class="js-product-filter-submit"
                        {{ request('stock_time') === 'custom' ? 'checked' : '' }}
                    >
                    Tùy chỉnh
                </span>
                <b>📅</b>
            </label>

            @if (request('stock_time') === 'custom')
                <div style="display: grid; gap: 6px; margin-top: 6px;">
                    <input
                        type="date"
                        name="stock_from"
                        value="{{ request('stock_from') }}"
                        form="productFilterForm"
                        class="kiot-input js-product-filter-submit"
                    >

                    <input
                        type="date"
                        name="stock_to"
                        value="{{ request('stock_to') }}"
                        form="productFilterForm"
                        class="kiot-input js-product-filter-submit"
                    >
                </div>
            @endif
        </div>

        {{-- Thời gian tạo --}}
        <div class="filter-group">
            <h3>Thời gian tạo</h3>

            <label class="kiot-radio-line">
                <span>
                    <input
                        type="radio"
                        name="created_time"
                        value=""
                        form="productFilterForm"
                        class="js-product-filter-submit"
                        {{ request('created_time') ? '' : 'checked' }}
                    >
                    Toàn thời gian
                </span>
                <b>›</b>
            </label>

            <label class="kiot-radio-line">
                <span>
                    <input
                        type="radio"
                        name="created_time"
                        value="custom"
                        form="productFilterForm"
                        class="js-product-filter-submit"
                        {{ request('created_time') === 'custom' ? 'checked' : '' }}
                    >
                    Tùy chỉnh
                </span>
                <b>📅</b>
            </label>
<div id="createdTimeCustom" style="display: {{ request('created_time') === 'custom' ? 'grid' : 'none' }}; gap: 6px; margin-top: 6px;">
                <input
                    type="date"
                    name="created_from"
                    value="{{ request('created_from') }}"
                    form="productFilterForm"
                    class="kiot-input js-product-filter-submit"
                >

                <input
                    type="date"
                    name="created_to"
                    value="{{ request('created_to') }}"
                    form="productFilterForm"
                    class="kiot-input js-product-filter-submit"
                >
            </div>
        </div>

        {{-- Nhà cung cấp --}}
        <div class="filter-group">
            <h3>Nhà cung cấp</h3>

            <select
                name="supplier_id"
                form="productFilterForm"
                class="kiot-input js-product-filter-submit"
            >
                <option value="">Chọn nhà cung cấp</option>

                @foreach ($filterSuppliers as $supplier)
                    <option
                        value="{{ $supplier->id }}"
                        {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}
                    >
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Vị trí --}}
        <div class="filter-group">
            <h3>Vị trí</h3>

            <select
                name="location"
                form="productFilterForm"
                class="kiot-input js-product-filter-submit"
            >
                <option value="">Chọn vị trí</option>

                @forelse ($filterLocations as $location)
                    <option
                        value="{{ $location }}"
                        {{ request('location') === $location ? 'selected' : '' }}
                    >
                        {{ $location }}
                    </option>
                @empty
                    <option value="" disabled>Không có vị trí</option>
                @endforelse
            </select>
        </div>

        {{-- Loại hàng --}}
        <div class="filter-group">
            <h3>Loại hàng</h3>

            <select
                name="product_type"
                form="productFilterForm"
                class="kiot-input js-product-filter-submit"
            >
                <option value="">Chọn loại hàng</option>

                @foreach ($productTypes as $typeValue => $typeLabel)
                    <option
                        value="{{ $typeValue }}"
                        {{ request('product_type') === $typeValue ? 'selected' : '' }}
                    >
                        {{ $typeLabel }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Bảo hành, bảo trì --}}
        <div class="filter-group">
            <h3>Bảo hành, bảo trì</h3>

            <div class="kiot-pill-group">
                <button
                    type="submit"
                    form="productFilterForm"
                    name="has_warranty"
                    value=""
                    class="{{ request('has_warranty') === null ? 'active' : '' }}"
                >
                    Tất cả
                </button>

                <button
                    type="submit"
                    form="productFilterForm"
                    name="has_warranty"
                    value="1"
                    class="{{ request('has_warranty') === '1' ? 'active' : '' }}"
                >
                    Có
                </button>

                <button
                    type="submit"
                    form="productFilterForm"
                    name="has_warranty"
                    value="0"
                    class="{{ request('has_warranty') === '0' ? 'active' : '' }}"
                >
                    Không
                </button>
            </div>
        </div>

        {{-- Bán trực tiếp --}}
        <div class="filter-group">
            <h3>Bán trực tiếp</h3>

            <div class="kiot-pill-group">
                <button
                    type="submit"
                    form="productFilterForm"
                    name="is_direct_sale"
                    value=""
                    class="{{ request('is_direct_sale') === null ? 'active' : '' }}"
                >
                    Tất cả
                </button>

                <button
                    type="submit"
                    form="productFilterForm"
                    name="is_direct_sale"
                    value="1"
                    class="{{ request('is_direct_sale') === '1' ? 'active' : '' }}"
                >
                    Có
                </button>

                <button
                    type="submit"
                    form="productFilterForm"
                    name="is_direct_sale"
                    value="0"
                    class="{{ request('is_direct_sale') === '0' ? 'active' : '' }}"
                >
                    Không
                </button>
            </div>
        </div>

        {{-- Liên kết kênh bán --}}
        <div class="filter-group">
            <h3>Liên kết kênh bán</h3>

            <div class="kiot-pill-group">
                <button
                    type="submit"
                    form="productFilterForm"
                    name="is_channel_linked"
                    value=""
                    class="{{ request('is_channel_linked') === null ? 'active' : '' }}"
                >
                    Tất cả
                </button>

                <button
                    type="submit"
                    form="productFilterForm"
                    name="is_channel_linked"
                    value="1"
                    class="{{ request('is_channel_linked') === '1' ? 'active' : '' }}"
                >
                    Có
                </button>

                <button
                    type="submit"
                    form="productFilterForm"
                    name="is_channel_linked"
                    value="0"
                    class="{{ request('is_channel_linked') === '0' ? 'active' : '' }}"
                >
                    Không
                </button>
            </div>
        </div>

        {{-- Trạng thái hàng hóa --}}
        <div class="filter-group">
            <h3>Trạng thái hàng hóa</h3>

            <select
                name="status"
                form="productFilterForm"
                class="kiot-input js-product-filter-submit"
            >
                <option value="" {{ request('status') === null ? 'selected' : '' }}>Tất cả</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hàng đang kinh doanh</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Hàng ngừng kinh doanh</option>
            </select>
        </div>

        @if (request()->query())
            <div class="filter-group">
                <a
                    href="{{ route('admin.products.index') }}"
                    class="kiot-btn-normal"
                    style="width: 100%; height: 34px;"
                >
                    Xóa bộ lọc
                </a>
            </div>
        @endif
    </aside>

                {{-- Main --}}
                <section class="kiot-main-section">

                    {{-- Search --}}
                    <div class="kiot-search-row">
                        <div class="kiot-search-box">
                            <span>🔍</span>
                            <input
                    id="productKeywordInput"
                        type="text"
                            name="keyword"
        value="{{ request('keyword') }}"
        placeholder="Theo mã, tên hàng"
        form="productFilterForm"
    >
                            <button type="submit" form="productFilterForm">⚙</button>
                        </div>

                        <div class="kiot-total-text">
                            Tổng: <strong id="productTotalCount">{{ $products->total() }}</strong> sản phẩm
                        </div>
                    </div>

                    {{-- Table --}}
                  <div id="productBulkBar" style="display:none;align-items:center;gap:12px;margin-bottom:10px;padding:8px 14px;background:var(--app-soft,#f1f5f9);border:1px solid var(--app-border,#cbd5e1);border-radius:8px;">
                        <span>Đã chọn <strong id="productSelectedCount">0</strong> hàng hóa</span>
                        <button type="button" onclick="productBulkDelete()" style="margin-left:auto;height:34px;padding:0 14px;border:1px solid #ef4444;background:#ef4444;color:#fff;border-radius:7px;font-weight:700;cursor:pointer;">🗑 Xóa</button>
                    </div>
                    <div class="kiot-table-card">
                        <div class="kiot-table-wrap">
                            <table class="kiot-table">
                                <colgroup>
                                    <col class="col-check">
                                    <col class="col-star">
                                    <col class="col-code">
                                    <col class="col-name">
                                    <col class="col-price">
                                    <col class="col-cost">
                                    <col class="col-stock">
                                    <col class="col-order">
                                    <col class="col-created">
                                    <col class="col-estimate">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th class="check-col">
        <input type="checkbox" id="selectAllProducts" onclick="productToggleAll(this)" style="cursor: pointer;">
    </th>
                                        <th class="star-col">☆</th>
                                        <th>Mã hàng</th>
                                        <th>Tên hàng</th>
                                        <th class="text-right">Giá bán</th>
                                        <th class="text-right">Giá vốn</th>
                                        <th class="text-center">Tồn kho</th>
                                        <th class="text-center">Khách đặt</th>
                                        <th class="text-center">Thời gian tạo</th>
                                        <th class="text-center">Dự kiến hết hàng</th>
                                    </tr>
                                </thead>

                                <tbody id="productTableBody">
                                    @if ($products->count() > 0)
                                        <tr class="kiot-summary-row">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-center font-bold">
                                                {{ $products->sum('stock_quantity') }}
                                            </td>
                                            <td class="text-center font-bold">0</td>
                                            <td class="text-center">---</td>
                                            <td class="text-center">---</td>
                                        </tr>
                                    @endif

                                    @forelse ($products as $product)
                                        <tr class="kiot-product-row" onclick="toggleProductDetail({{ $product->id }})">
                                            <td class="text-center">
        <input type="checkbox" class="product-checkbox" value="{{ $product->id }}" onclick="event.stopPropagation()" style="cursor: pointer;">
    </td>

                                            <td class="text-center star">☆</td>

                                            <td class="code-col">
                                                {{ $product->code ?? '---' }}
                                            </td>

                                            <td>
                                                <div class="product-name-cell">
                                                    <div class="product-thumb">
                                                        @php
                                                            $productImages = $product->product_images ?? [];
                                                            $productMainImage = $product->image ?: (is_array($productImages) && !empty($productImages[0]) ? $productImages[0] : null);
                                                        @endphp

                                                        @if ($productMainImage)
                                                         <img src="{{ asset('storage/' . $productMainImage) }}" alt="{{ $product->name }}">
                                                        @else
                                                            <div class="kiot-default-image kiot-default-image-green"><span class="kiot-default-mountain"></span></div>
                                                        @endif
                                                    </div>

                                                    <div>
                                                        <div class="product-title">{{ $product->name }}</div>
                                                        <div class="product-sub">
                                                            {{ $product->category->name ?? 'Chưa phân nhóm' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                {{ number_format($product->selling_price, 0, ',', '.') }}
                                            </td>

                                            <td class="text-right">
                                                {{ number_format($product->import_price, 0, ',', '.') }}
                                            </td>

                                            <td class="text-center">
                                                {{ $product->stock_quantity ?? 0 }}
                                            </td>

                                            <td class="text-center">0</td>

                                            <td class="text-center">
                                                {{ $product->created_at ? $product->created_at->format('d/m/Y H:i') : '---' }}
                                            </td>

                                            <td class="text-center">---</td>
                                        </tr>

                                        {{-- Chi tiết sản phẩm --}}
                                        <tr id="product-detail-{{ $product->id }}" class="kiot-product-detail-row hidden">
                                            <td colspan="10">
                                                <div class="kiot-detail-box">

                                                    <div class="kiot-detail-tabs">
                                                        <button class="active" type="button" data-detail-tab="{{ $product->id }}:info" onclick="event.stopPropagation(); switchProductDetailTab('{{ $product->id }}', 'info')">Thông tin</button>
                                                        <button type="button" data-detail-tab="{{ $product->id }}:description" onclick="event.stopPropagation(); switchProductDetailTab('{{ $product->id }}', 'description')">Mô tả, ghi chú</button>
                                                        <button type="button" data-detail-tab="{{ $product->id }}:card" onclick="event.stopPropagation(); switchProductDetailTab('{{ $product->id }}', 'card')">Thẻ kho</button>
                                                        <button type="button" data-detail-tab="{{ $product->id }}:stock" onclick="event.stopPropagation(); switchProductDetailTab('{{ $product->id }}', 'stock')">Tồn kho</button>
                                                    </div>

                                                    <div class="kiot-detail-body kiot-detail-panel active" data-detail-panel="{{ $product->id }}:info">
                                                        <div class="kiot-detail-head">
                                                            <div class="kiot-detail-image">
                                                                @php
                                                                    $productImages = $product->product_images ?? [];
                                                                    $productMainImage = $product->image ?: (is_array($productImages) && !empty($productImages[0]) ? $productImages[0] : null);
                                                                @endphp

                                                                @if ($productMainImage)
                                                                  <img src="{{ asset('storage/' . $productMainImage) }}" alt="{{ $product->name }}">
                                                                    <div class="kiot-default-image kiot-default-image-green"><span class="kiot-default-mountain"></span></div>
                                                                @endif
                                                            </div>

                                                            <div>
                                                                <h2>{{ $product->name }}</h2>

                                                                <p>
                                                                    Nhóm hàng:
                                                                    <strong>{{ $product->category->name ?? 'Chưa phân nhóm' }}</strong>
                                                                </p>

                                                                <div class="detail-tags">
                                                                    <span>{{ $product->product_type === 'service' ? 'Dịch vụ' : ($product->product_type === 'combo' ? 'Combo - đóng gói' : ($product->product_type === 'imei' ? 'Hàng hóa - Serial/IMEI' : 'Hàng hóa thường')) }}</span>
                                                                    <span>{{ ($product->is_direct_sale ?? true) ? 'Bán trực tiếp' : 'Không bán trực tiếp' }}</span>
                                                                    <span class="orange">{{ ($product->has_warranty ?? false) ? 'Có bảo hành' : 'Không bảo hành' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="kiot-detail-grid">
                                                            <div class="detail-item">
                                                                <label>Mã hàng</label>
                                                                <strong>{{ $product->code ?? '---' }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Mã vạch</label>
                                                                <strong>---</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Tồn kho</label>
                                                                <strong>{{ $product->stock_quantity ?? 0 }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Định mức tồn</label>
                                                                <strong>0 - 10</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Giá vốn</label>
                                                                <strong>{{ number_format($product->import_price, 0, ',', '.') }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Giá bán</label>
                                                                <strong>{{ number_format($product->selling_price, 0, ',', '.') }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Thương hiệu</label>
                                                                <strong>{{ $product->brand?->name ?? 'Chưa có' }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Vị trí</label>
                                                                <strong>{{ $product->location ?: 'Chưa có' }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Trọng lượng</label>
                                                                <strong>{{ $product->weight ? $product->weight . ' kg' : 'Chưa có' }}</strong>
                                                            </div>

                                                            <div class="detail-item">
                                                                <label>Đơn vị tính</label>
                                                                <strong>{{ $product->unit ?? 'cái' }}</strong>
                                                            </div>
                                                        </div>

                                                        <div class="detail-supplier-box">
                                                            <label>Nhà cung cấp</label>
                                                            <p>{{ $product->supplier?->name ?? 'Chưa có dữ liệu nhà cung cấp cho sản phẩm này.' }}</p>
                                                        </div>

                                                        <div class="detail-note-box">
                                                            <label>Mô tả / ghi chú</label>
                                                            <p>
                                                                {!! $product->description ?: 'Chưa có mô tả sản phẩm.' !!}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    
                                                    <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="{{ $product->id }}:description">
                                                        <div class="kiot-description-grid">
                                                            <div class="kiot-description-box">
                                                                <strong>Mô tả</strong>
                                                                <p>{!! $product->description ?: 'Chưa có mô tả' !!}</p>
                                                            </div>
                                                            <div class="kiot-description-box">
                                                                <strong>Ghi chú đặt hàng</strong>
                                                                <p>Chưa có ghi chú</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="{{ $product->id }}:card">
                                                        <div class="kiot-card-table">
                                                            <div class="kiot-card-head">
                                                                <span>Chứng từ</span>
                                                                <span>Thời gian</span>
                                                                <span>Loại giao dịch</span>
                                                                <span>Đối tác</span>
                                                                <span>Giá GD</span>
                                                                <span>Giá vốn</span>
                                                                <span>Số lượng</span>
                                                                <span>Tồn cuối</span>
                                                            </div>
                                                            <div class="kiot-card-empty">
                                                                <div class="kiot-empty-icon"><span></span></div>
                                                                <strong>Không có kết quả phù hợp</strong>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="{{ $product->id }}:stock">
                                                        <div class="kiot-stock-table">
                                                            <div class="kiot-stock-head">
                                                                <span>Chi nhánh</span>
                                                                <span>Tồn kho</span>
                                                                <span>KH đặt</span>
                                                                <span>Dự kiến hết hàng</span>
                                                                <span>Trạng thái</span>
                                                            </div>
                                                            <div class="kiot-stock-row">
                                                                <span>Chi nhánh trung tâm</span>
                                                                <span>{{ $product->stock_quantity ?? 0 }}</span>
                                                                <span>0</span>
                                                                <span>---</span>
                                                                <span><b>Đang kinh doanh</b></span>
                                                            </div>
                                                        </div>
                                                    </div>

    <div class="kiot-detail-footer">
                                                        <div class="footer-left">
                                                            <form id="delete-product-detail-{{ $product->id }}"
                                                                action="{{ route('admin.products.destroy', $product) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="button"
                                                                        onclick="openDeleteModal('delete-product-detail-{{ $product->id }}', 'Sản phẩm: {{ $product->name }}')"
                                                                        class="footer-delete">
                                                                    🗑 Xóa
                                                                </button>
                                                            </form>

                                                            <button type="button"
                                                                    class="footer-copy"
                                                                    data-product='{!! json_encode([
                                                                        "id" => $product->id,
                                                                        "update_url" => route("admin.products.update", $product),
                                                                        "delete_url" => route("admin.products.destroy", $product),
                                                                        "code" => $product->code,
                                                                        "name" => $product->name,
                                                                        "category_id" => $product->category_id,
                                                                        "category_name" => $product->category->name ?? "Chưa phân nhóm",
                                                                        "brand_id" => $product->brand_id,
                                                                        "brand_name" => $product->brand?->name,
                                                                        "supplier_id" => $product->supplier_id,
                                                                        "supplier_name" => $product->supplier?->name,
                                                                        "location" => $product->location,
                                                                        "product_type" => $product->product_type ?? "product",
                                                                        "has_warranty" => (bool) ($product->has_warranty ?? false),
                                                                        "is_direct_sale" => (bool) ($product->is_direct_sale ?? true),
                                                                        "is_channel_linked" => (bool) ($product->is_channel_linked ?? false),
                                                                        "import_price" => $product->import_price,
                                                                        "selling_price" => $product->selling_price,
                                                                        "stock_quantity" => $product->stock_quantity,
                                                                        "unit" => $product->unit,
                                                                        "description" => $product->description,
                                                                        "status" => (bool) $product->status,
                                                                        "image" => $productMainImage,
                                                                        "image_paths" => array_values(array_filter($productImages ?? [])),
                                                                        "image_url" => $productMainImage ? asset("storage/" . $productMainImage) : null,
                                                                    "image_urls" => collect($productImages ?? [])->filter()->map(fn ($path) => asset("storage/" . $path))->values(),
                                                                        "product_attributes" => $product->product_attributes ?? [],
                                                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}'
                                                                    onclick="event.stopPropagation(); openProductCopyModalFromButton(this)">
                                                                📋 Sao chép
                                                            </button>
                                                        </div>

                                                        <div class="footer-right">
                                                            <button type="button"
                                                                    class="detail-edit-btn"
                                                                    onclick='event.stopPropagation(); openProductEditModal({!! json_encode([
                                                                        "id" => $product->id,
                                                                        "update_url" => route("admin.products.update", $product),
                                                                        "code" => $product->code,
                                                                        "name" => $product->name,
                                                                        "category_id" => $product->category_id,
                                                                        "brand_id" => $product->brand_id,
                                                                        "brand_name" => $product->brand?->name,
                                                                        "supplier_id" => $product->supplier_id,
                                                                        "supplier_name" => $product->supplier?->name,
                                                                        "location" => $product->location,
                                                                        "product_type" => $product->product_type ?? "product",
                                                                        "has_warranty" => (bool) ($product->has_warranty ?? false),
                                                                        "is_direct_sale" => (bool) ($product->is_direct_sale ?? true),
                                                                        "is_channel_linked" => (bool) ($product->is_channel_linked ?? false),
                                                                        "import_price" => $product->import_price,
                                                                        "selling_price" => $product->selling_price,
                                                                        "stock_quantity" => $product->stock_quantity,
                                                                        "unit" => $product->unit,
                                                                        "description" => $product->description,
                                                                        "status" => (bool) $product->status,
                                                                        "image_url" => $productMainImage ? asset("storage/" . $productMainImage) : null,
                                                                        "image_urls" => collect($productImages)->map(fn ($path) => asset("storage/" . $path))->values(),
                                                                        "product_attributes" => $product->product_attributes ?? [],
                                                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!})'>
                                                                ✎ Chỉnh sửa
                                                            </button>

                                                            <button type="button"
                                                                    class="detail-print-btn"
                                                                    data-product='{!! json_encode([
                                                                        "code" => $product->code,
                                                                        "name" => $product->name,
                                                                        "selling_price" => $product->selling_price,
                                                                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}'
                                                                    onclick="event.stopPropagation(); printProductLabelFromButton(this)">
                                                                🖨 In tem mã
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
                                            <td colspan="10">
                                                <div class="empty-state">
                                                    <div>💻</div>
                                                    <h3>Chưa có hàng hóa nào</h3>
                                                    <p>Hãy thêm sản phẩm đầu tiên vào hệ thống.</p>
                                                    <button type="button" onclick="openProductCreateModal()">+ Tạo mới</button>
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

                        <div id="productPaginationLinks">
                            @if ($products->hasPages())
                                {{ $products->links() }}
                            @endif
                        </div>
                    </div>
                </section>
            </div>
        </div>


        {{-- Modal tạo hàng hóa giống Kiot, vẫn submit về backend cũ --}}
        <div id="productCreateModal" class="product-modal-overlay hidden" onclick="closeProductCreateModal()">
            <div class="product-modal" onclick="event.stopPropagation()">
                <form id="productCreateForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="product-modal-form">
                    @csrf

                    <div class="product-modal-header">
                        <h2>Tạo hàng hóa</h2>
                        <button type="button" class="product-modal-close" onclick="closeProductCreateModal()">×</button>
                    </div>

                    <div class="product-modal-tabs">
                        <button type="button" class="active" data-product-tab="info">Thông tin</button>
                        <button type="button" data-product-tab="description">Mô tả</button>
                        <button type="button" data-product-tab="warranty">Bảo hành, bảo trì</button>
                    </div>

                    <div id="productAjaxSuccess" class="product-modal-success hidden"></div>
                    <div id="productAjaxError" class="product-modal-error hidden"></div>

                    @if ($errors->any() && !$errors->has('import_file'))
                        <div class="product-modal-error">
                            <strong>Có lỗi xảy ra:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    @if ($error !== $errors->first('import_file'))
                                        <li>{{ $error }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="product-modal-content">
                        <div class="product-tab-panel active" id="productTabInfo">
                            <div class="product-form-area">
                                <div class="product-form-main">
                                    <div class="product-form-row two">
                                        <div class="product-field">
                                            <label>Mã hàng</label>
                                            <input type="text" name="code" value="{{ old('code') }}" placeholder="Tự động">
                                        </div>

                                        <div class="product-field">
                                            <label>Mã vạch</label>
                                            <input type="text" placeholder="Nhập mã vạch" disabled>
                                        </div>
                                    </div>

                                    <div class="product-field">
                                        <label>Tên hàng <span>*</span></label>
                                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Bắt buộc" required>
                                    </div>

                                    <div class="product-form-row two">
                                        <div class="product-field">
                                            <div class="label-row">
                                                <label>Nhóm hàng / Danh mục</label>
                                                <button type="button" class="inline-create-link" onclick="openCategoryQuickModal('productCreateForm')">
                                                    + Tạo nhóm hàng
                                                </button>
                                            </div>

                                            <select name="category_id">
                                                <option value="">Chọn nhóm hàng</option>
                                                @foreach ($modalCategories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <p class="field-helper">
                                                Danh mục được quản lý tại mục <strong>Hàng hóa → Danh mục</strong>.
                                            </p>
                                        </div>

                                        <div class="product-field">
                                            <div class="label-row">
                                                <label>Thương hiệu</label>
                                                <button type="button" class="inline-create-link" onclick="openBrandQuickModal()">
                                                    + Tạo thương hiệu
                                                </button>
                                            </div>

                                            <select id="productBrandInput" name="brand_id">
                                                <option value="">Chọn thương hiệu</option>
                                                @foreach ($modalBrands as $brand)
                                                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                        {{ $brand->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input id="productBrandTextInput" type="hidden" name="brand" value="{{ old('brand') }}">

                                            <p class="field-helper">
                                                Chọn thương hiệu có sẵn hoặc bấm <strong>Tạo thương hiệu</strong> để thêm nhanh vào danh sách chọn.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="product-form-row two">
                                        <div class="product-field">
                                            <label>Nhà cung cấp</label>
                                            <select name="supplier_id">
                                                <option value="">Chọn nhà cung cấp</option>
                                                @foreach ($filterSuppliers as $supplier)
                                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                                        {{ $supplier->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="product-field">
                                            <label>Loại hàng</label>
                                            <select name="product_type">
                                                @foreach ($productTypes as $typeValue => $typeLabel)
                                                    <option value="{{ $typeValue }}" {{ old('product_type', 'product') === $typeValue ? 'selected' : '' }}>
                                                        {{ $typeLabel }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <h3>Giá vốn, giá bán</h3>
                                            <button type="button">⌃</button>
                                        </div>

                                        <div class="product-form-row two">
                                            <div class="product-field">
                                                <label>Giá vốn</label>
                                                <input type="number" name="import_price" value="{{ old('import_price', 0) }}" min="0">
                                            </div>

                                            <div class="product-field">
                                                <div class="label-row">
                                                    <label>Giá bán</label>
                                                    <a href="javascript:void(0)">🏷 Thiết lập giá</a>
                                                </div>
                                                <input type="number" name="selling_price" value="{{ old('selling_price', 0) }}" min="0">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <div>
                                                <h3>Tồn kho</h3>
                                                <p>Quản lý số lượng tồn kho và định mức tồn. Khi tồn kho chạm định mức, bạn sẽ nhận cảnh báo.</p>
                                            </div>
                                            <button type="button">⌃</button>
                                        </div>

                                        <div class="product-form-row four">
                                            <div class="product-field">
                                                <label>Quản lý theo serial/IMEI</label>
                                                <select>
                                                    <option>Không</option>
                                                    <option>Có</option>
                                                </select>
                                            </div>

                                            <div class="product-field">
                                                <label>Tồn kho</label>
                                                <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" min="0">
                                            </div>

                                            <div class="product-field">
                                                <label>Định mức tồn thấp nhất</label>
                                                <input type="number" value="0" disabled>
                                            </div>

                                            <div class="product-field">
                                                <label>Định mức tồn cao nhất</label>
                                                <input type="number" value="999999999" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <h3>Vị trí, trọng lượng</h3>
                                            <button type="button">⌃</button>
                                        </div>

                                        <div class="product-form-row two">
                                            <div class="product-field">
                                                <label>Vị trí</label>
                                                <input id="editProductLocationInput" type="text" name="location" list="editLocationOptions" placeholder="Chọn hoặc gõ vị trí mới" autocomplete="off">
                                                <datalist id="editLocationOptions">
                                                    @foreach ($filterLocations as $loc)
                                                        <option value="{{ $loc }}"></option>
                                                    @endforeach
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <h3>Quản lý theo đơn vị tính và thuộc tính</h3>
                                            <button type="button">⌃</button>
                                        </div>

                                        <p class="section-desc">
                                            Thêm đơn vị bán hoặc nhập như chai, lốc, thùng. Đặt công thức quy đổi để tính nhanh giá và tồn kho.
                                        </p>

                                        <div class="product-form-row three">
                                            <div class="product-field">
                                                <label>Tên đơn vị cơ bản</label>
                                                <input type="text" name="unit" value="{{ old('unit', 'cái') }}" placeholder="Nhập tên đơn vị cơ bản">
                                            </div>

                                            <div class="product-field">
                                                <label>Giá bán</label>
                                                <input type="number" value="{{ old('selling_price', 0) }}" disabled>
                                            </div>

                                            <label class="product-checkbox">
                                                <input type="checkbox" name="is_direct_sale" value="1" {{ old('is_direct_sale', true) ? 'checked' : '' }}>
                                                Bán trực tiếp
                                            </label>
                                        </div>

                                        <button type="button" class="product-add-unit">+ Thêm đơn vị</button>

                                        <div class="product-attribute-box">
                                            <div class="attribute-title-row">
                                                <strong>Thuộc tính</strong>
                                                <button type="button" onclick="addProductAttributeRow('createProductAttributes')">+ Thêm thuộc tính</button>
                                            </div>

                                            <input type="hidden" name="attributes_json" id="createProductAttributesJson">

                                            <div id="createProductAttributes" class="attribute-list">
                                                <div class="attribute-row">
                                                    <select class="attribute-name">
                                                        <option value="">Chọn thuộc tính</option>
                                                        <option value="Màu sắc">Màu sắc</option>
                                                        <option value="RAM">RAM</option>
                                                        <option value="SSD">SSD</option>
                                                        <option value="CPU">CPU</option>
                                                        <option value="Màn hình">Màn hình</option>
                                                    </select>

                                                    <input type="text" class="attribute-value" placeholder="Nhập giá trị, VD: Đen, 16GB, 512GB">

                                                    <button type="button" onclick="removeProductAttributeRow(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-image-column">
                                    <label class="image-upload-box" title="Chọn ảnh chính">
                                        <input id="productModalMainImageInput" type="file" name="image" accept="image/*" hidden>
                                        <img id="productModalMainImagePreview" class="hidden" alt="Ảnh chính hàng hóa">
                                        <div id="productModalMainImagePlaceholder" class="kiot-upload-placeholder">
                                            <button type="button" onclick="this.closest('.image-upload-box').querySelector('input[type=file]').click()">+ Thêm ảnh</button>
                                            <small>Mỗi ảnh không quá 2 MB</small>
                                        </div>
                                    </label>

                                    <input id="productModalGalleryImageInput" type="file" name="images[]" accept="image/*" multiple hidden>

                                    <div id="productModalGalleryImageMiniList" class="image-mini-list">
                                        <button type="button" class="image-mini-add" title="Thêm ảnh phụ" onclick="document.getElementById('productModalGalleryImageInput')?.click()">+</button>
                                        <div class="image-mini-placeholder"><div class="kiot-mini-image-icon"><span></span></div></div>
                                        <div class="image-mini-placeholder"><div class="kiot-mini-image-icon"><span></span></div></div>
                                        <div class="image-mini-placeholder"><div class="kiot-mini-image-icon"><span></span></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="product-tab-panel" id="productTabDescription">
                            <div class="product-field">
                                <label>Mô tả hàng hóa</label>

                                <div class="kiot-editor-toolbar">
                                    <button type="button" onclick="formatProductEditor('createProductDescriptionEditor', 'bold')"><b>B</b></button>
                                    <button type="button" onclick="formatProductEditor('createProductDescriptionEditor', 'italic')"><i>I</i></button>
                                    <button type="button" onclick="formatProductEditor('createProductDescriptionEditor', 'insertUnorderedList')">• List</button>
                                </div>

                                <div id="createProductDescriptionEditor"
                                    class="kiot-rich-editor"
                                    contenteditable="true"
                                    data-placeholder="Nhập mô tả cấu hình laptop: CPU, RAM, SSD, màn hình...">{!! old('description') !!}</div>

                                <input id="createProductDescriptionInput" type="hidden" name="description" value="{{ old('description') }}">
                            </div>
                        </div>

                        <div class="product-tab-panel" id="productTabWarranty">
                            <div class="product-section-card">
                                <div class="section-title">
                                    <h3>Bảo hành, bảo trì</h3>
                                    <button type="button">⌃</button>
                                </div>

                                <p class="section-desc">
                                    Bật/tắt trạng thái bảo hành để bộ lọc Bảo hành, bảo trì có thể lọc đúng sản phẩm.
                                </p>

                                <label class="product-checkbox" style="margin-bottom: 12px;">
                                    <input type="checkbox" name="has_warranty" value="1" {{ old('has_warranty') ? 'checked' : '' }}>
                                    Có bảo hành, bảo trì
                                </label>

                                <div class="product-form-row two">
                                    <div class="product-field">
                                        <label>Thời gian bảo hành</label>
                                        <input type="text" placeholder="VD: 12 tháng" disabled>
                                    </div>

                                    <div class="product-field">
                                        <label>Ghi chú bảo hành</label>
                                        <input type="text" placeholder="Chưa thiết lập" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-modal-footer">
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; min-width: 0; overflow: hidden;">
     <label class="product-checkbox" style="white-space: nowrap;">
            <input id="createProductStatusInput" type="checkbox" name="status" value="1">
            Đang kinh doanh
        </label>

        <label class="product-checkbox" style="white-space: nowrap;">
            <input id="createProductChannelLinkedInput" type="checkbox" name="is_channel_linked" value="1">
            Kênh bán
        </label>
    </div>

                        <div class="footer-actions">
                            <button type="button" class="modal-btn-cancel" onclick="closeProductCreateModal()">Bỏ qua</button>
                            <button type="submit" name="save_action" value="continue" class="modal-btn-secondary">Lưu & Tạo thêm hàng</button>
                            <button type="submit" name="save_action" value="save" class="modal-btn-primary">Lưu</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        {{-- Modal sửa hàng hóa giống Kiot: không nhảy qua trang /edit nữa --}}
        <div id="productEditModal" class="product-modal-overlay hidden" onclick="closeProductEditModal()">
            <div class="product-modal" onclick="event.stopPropagation()">
                <form id="productEditForm" action="" method="POST" enctype="multipart/form-data" class="product-modal-form">
                    @csrf
                    @method('PUT')

                    <div class="product-modal-header">
                        <h2>Sửa hàng hóa</h2>
                        <button type="button" class="product-modal-close" onclick="closeProductEditModal()">×</button>
                    </div>

                    <div class="product-modal-tabs">
                        <button type="button" class="active" data-edit-product-tab="info">Thông tin</button>
                        <button type="button" data-edit-product-tab="description">Mô tả</button>
                        <button type="button" data-edit-product-tab="warranty">Bảo hành, bảo trì</button>
                    </div>

                    <div id="editProductAjaxSuccess" class="product-modal-success hidden"></div>
                    <div id="editProductAjaxError" class="product-modal-error hidden"></div>

                    <div class="product-modal-content">
                        <div class="edit-product-tab-panel active" id="editProductTabInfo">
                            <div class="product-form-area">
                                <div class="product-form-main">
                                    <div class="product-form-row two">
                                        <div class="product-field">
                                            <label>Mã hàng</label>
                                            <input id="editProductCodeInput" type="text" name="code" placeholder="Tự động">
                                        </div>

                                        <div class="product-field">
                                            <label>Mã vạch</label>
                                            <input type="text" placeholder="Nhập mã vạch" disabled>
                                        </div>
                                    </div>

                                    <div class="product-field">
                                        <label>Tên hàng <span>*</span></label>
                                        <input id="editProductNameInput" type="text" name="name" placeholder="Bắt buộc" required>
                                    </div>

                                    <div class="product-form-row two">
                                        <div class="product-field">
                                            <div class="label-row">
                                                <label>Nhóm hàng / Danh mục</label>
                                                <button type="button" class="inline-create-link" onclick="openCategoryQuickModal('productEditForm')">
                                                    + Tạo nhóm hàng
                                                </button>
                                            </div>

                                            <select id="editProductCategoryInput" name="category_id">
                                                <option value="">Chọn nhóm hàng</option>
                                                @foreach ($modalCategories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>

                                            <p class="field-helper">
                                                Danh mục được quản lý tại mục <strong>Hàng hóa → Danh mục</strong>.
                                            </p>
                                        </div>

                                        <div class="product-field">
                                            <div class="label-row">
                                                <label>Thương hiệu</label>
                                                <button type="button" class="inline-create-link" onclick="openBrandQuickModal('editProductBrandInput')">
                                                    + Tạo thương hiệu
                                                </button>
                                            </div>

                                            <select id="editProductBrandInput" name="brand_id">
                                                <option value="">Chọn thương hiệu</option>
                                                @foreach ($modalBrands as $brand)
                                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                                @endforeach
                                            </select>

                                            <input id="editProductBrandTextInput" type="hidden" name="brand">

                                            <p class="field-helper">
                                                Chọn thương hiệu có sẵn hoặc bấm <strong>Tạo thương hiệu</strong> để thêm nhanh vào danh sách chọn.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="product-form-row two">
                                        <div class="product-field">
                                            <label>Nhà cung cấp</label>
                                            <select id="editProductSupplierInput" name="supplier_id">
                                                <option value="">Chọn nhà cung cấp</option>
                                                @foreach ($filterSuppliers as $supplier)
                                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="product-field">
                                            <label>Loại hàng</label>
                                            <select id="editProductTypeInput" name="product_type">
                                                @foreach ($productTypes as $typeValue => $typeLabel)
                                                    <option value="{{ $typeValue }}">{{ $typeLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <h3>Giá vốn, giá bán</h3>
                                            <button type="button">⌃</button>
                                        </div>

                                        <div class="product-form-row two">
                                            <div class="product-field">
                                                <label>Giá vốn</label>
                                                <input id="editProductImportPriceInput" type="number" name="import_price" min="0">
                                            </div>

                                            <div class="product-field">
                                                <div class="label-row">
                                                    <label>Giá bán</label>
                                                    <a href="javascript:void(0)">🏷 Thiết lập giá</a>
                                                </div>
                                                <input id="editProductSellingPriceInput" type="number" name="selling_price" min="0">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <div>
                                                <h3>Tồn kho</h3>
                                                <p>Quản lý số lượng tồn kho và định mức tồn. Khi tồn kho chạm định mức, bạn sẽ nhận cảnh báo.</p>
                                            </div>
                                            <button type="button">⌃</button>
                                        </div>

                                        <div class="product-form-row four">
                                            <div class="product-field">
                                                <label>Quản lý theo serial/IMEI</label>
                                                <select disabled>
                                                    <option>Không</option>
                                                    <option>Có</option>
                                                </select>
                                            </div>

                                            <div class="product-field">
                                                <label>Tồn kho</label>
                                                <input id="editProductStockInput" type="number" name="stock_quantity" min="0">
                                            </div>

                                            <div class="product-field">
                                                <label>Định mức tồn thấp nhất</label>
                                                <input type="number" value="0" disabled>
                                            </div>

                                            <div class="product-field">
                                                <label>Định mức tồn cao nhất</label>
                                                <input type="number" value="999999999" disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <h3>Vị trí, trọng lượng</h3>
                                            <button type="button">⌃</button>
                                        </div>

                                        <div class="product-form-row two">
                                            <div class="product-field">
                                                <label>Vị trí</label>
                                                <input id="editProductLocationInput" type="text" name="location" list="editLocationOptions" placeholder="Chọn hoặc gõ vị trí mới" autocomplete="off">
                                                <datalist id="editLocationOptions">
                                                    @foreach ($filterLocations as $loc)
                                                        <option value="{{ $loc }}"></option>
                                                    @endforeach
                                                </datalist>
                                            </div>

                                            <div class="product-field weight-field">
                                                <label>Trọng lượng</label>
                                                <div class="input-with-unit">
                                                    <input type="number" placeholder="0" disabled>
                                                    <select disabled>
                                                        <option>g</option>
                                                        <option>kg</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-section-card">
                                        <div class="section-title">
                                            <h3>Quản lý theo đơn vị tính và thuộc tính</h3>
                                            <button type="button">⌃</button>
                                        </div>

                                        <p class="section-desc">
                                            Thêm đơn vị bán hoặc nhập như chai, lốc, thùng. Đặt công thức quy đổi để tính nhanh giá và tồn kho.
                                        </p>

                                        <div class="product-form-row three">
                                            <div class="product-field">
                                                <label>Tên đơn vị cơ bản</label>
                                                <input id="editProductUnitInput" type="text" name="unit" placeholder="Nhập tên đơn vị cơ bản">
                                            </div>

                                            <div class="product-field">
                                                <label>Giá bán</label>
                                                <input id="editProductSellingPriceReadonly" type="number" disabled>
                                            </div>
                                        </div>

                                        <button type="button" class="product-add-unit">+ Thêm đơn vị</button>

                                        <div class="product-attribute-box">
                                            <div class="attribute-title-row">
                                                <strong>Thuộc tính</strong>
                                                <button type="button" onclick="addProductAttributeRow('editProductAttributes')">+ Thêm thuộc tính</button>
                                            </div>

                                            <input type="hidden" name="attributes_json" id="editProductAttributesJson">

                                            <div id="editProductAttributes" class="attribute-list">
                                                <div class="attribute-row">
                                                    <select class="attribute-name">
                                                        <option value="">Chọn thuộc tính</option>
                                                        <option value="Màu sắc">Màu sắc</option>
                                                        <option value="RAM">RAM</option>
                                                        <option value="SSD">SSD</option>
                                                        <option value="CPU">CPU</option>
                                                        <option value="Màn hình">Màn hình</option>
                                                    </select>

                                                    <input type="text" class="attribute-value" placeholder="Nhập giá trị, VD: Đen, 16GB, 512GB">

                                                    <button type="button" onclick="removeProductAttributeRow(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="product-image-column">
                                    <label class="image-upload-box" title="Chọn ảnh chính">
                                        <input id="editProductMainImageInput" type="file" name="image" accept="image/*" hidden>
                                        <img id="editProductMainImagePreview" class="hidden" alt="Ảnh chính hàng hóa">
                                        <div id="editProductMainImagePlaceholder" class="kiot-upload-placeholder">
                                            <button type="button">+ Thêm ảnh</button>
                                            <small>Mỗi ảnh không quá 2 MB</small>
                                        </div>
                                    </label>

                                    <input id="editProductGalleryImageInput" type="file" name="images[]" accept="image/*" multiple hidden>

                                    <div id="editProductGalleryImageMiniList" class="image-mini-list">
                                        <button type="button" class="image-mini-add" title="Thêm ảnh phụ" onclick="document.getElementById('editProductGalleryImageInput')?.click()">+</button>
                                        <div class="image-mini-placeholder"><div class="kiot-mini-image-icon"><span></span></div></div>
                                        <div class="image-mini-placeholder"><div class="kiot-mini-image-icon"><span></span></div></div>
                                        <div class="image-mini-placeholder"><div class="kiot-mini-image-icon"><span></span></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="edit-product-tab-panel" id="editProductTabDescription">
                            <div class="product-field">
                                <label>Mô tả hàng hóa</label>

                                <div class="kiot-editor-toolbar">
                                    <button type="button" onclick="formatProductEditor('editProductDescriptionEditor', 'bold')"><b>B</b></button>
                                    <button type="button" onclick="formatProductEditor('editProductDescriptionEditor', 'italic')"><i>I</i></button>
                                    <button type="button" onclick="formatProductEditor('editProductDescriptionEditor', 'insertUnorderedList')">• List</button>
                                </div>

                                <div id="editProductDescriptionEditor"
                                    class="kiot-rich-editor"
                                    contenteditable="true"
                                    data-placeholder="Nhập mô tả cấu hình laptop: CPU, RAM, SSD, màn hình..."></div>

                                <input id="editProductDescriptionInput" type="hidden" name="description">
                            </div>
                        </div>

                        <div class="edit-product-tab-panel" id="editProductTabWarranty">
                            <div class="product-section-card">
                                <div class="section-title">
                                    <h3>Bảo hành, bảo trì</h3>
                                    <button type="button">⌃</button>
                                </div>

                                <p class="section-desc">
                                    Bật/tắt trạng thái bảo hành để bộ lọc Bảo hành, bảo trì có thể lọc đúng sản phẩm.
                                </p>

                                <label class="product-checkbox" style="margin-bottom: 12px;">
                                    <input id="editProductWarrantyInput" type="checkbox" name="has_warranty" value="1">
                                    Có bảo hành, bảo trì
                                </label>

                                <div class="product-form-row two">
                                    <div class="product-field">
                                        <label>Thời gian bảo hành</label>
                                        <input type="text" placeholder="VD: 12 tháng" disabled>
                                    </div>

                                    <div class="product-field">
                                        <label>Ghi chú bảo hành</label>
                                        <input type="text" placeholder="Chưa thiết lập" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

<div class="product-modal-footer">
                    <div style="display: flex; align-items: center; gap: 12px;">
        <label class="product-checkbox">
            <input id="editProductDirectSaleInput" type="checkbox" name="is_direct_sale" value="1" checked>
            Bán trực tiếp
        </label>

        <label class="product-checkbox">
            <input id="editProductStatusInput" type="checkbox" name="status" value="1">
            Hàng đang kinh doanh
        </label>
    </div>

                        <div class="footer-actions">
                            <button type="button" class="modal-btn-cancel" onclick="closeProductEditModal()">Bỏ qua</button>
                            <button type="submit" class="modal-btn-primary">Lưu</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        {{-- Modal tạo nhanh nhóm hàng giống Kiot: mở trong modal, không chuyển trang --}}
        <div id="categoryQuickModal" class="brand-mini-overlay hidden" onclick="closeCategoryQuickModal()">
            <div class="brand-mini-modal" onclick="event.stopPropagation()">
                <div class="brand-mini-header">
                    <h3>Tạo nhóm hàng nhanh</h3>
                    <button type="button" onclick="closeCategoryQuickModal()">×</button>
                </div>

                <div class="brand-mini-body">
                    <label>Tên nhóm hàng</label>
                    <input id="categoryQuickInput"
                        type="text"
                        placeholder="VD: Laptop cao cấp, Phụ kiện, Balo laptop">

                    <p>
                        Nhóm hàng được tạo nhanh ngay trong modal, không mở sang trang Danh mục.
                    </p>
                </div>

                <div class="brand-mini-footer">
                    <button type="button" class="brand-mini-cancel" onclick="closeCategoryQuickModal()">Bỏ qua</button>
                    <button type="button" class="brand-mini-save" onclick="applyQuickCategory()">Áp dụng</button>
                </div>
            </div>
        </div>

        {{-- Modal tạo nhanh thương hiệu: dùng được với backend hiện tại vì brand đang là text --}}
        <div id="brandQuickModal" class="brand-mini-overlay hidden" onclick="closeBrandQuickModal()">
            <div class="brand-mini-modal" onclick="event.stopPropagation()">
                <div class="brand-mini-header">
                    <h3>Tạo thương hiệu nhanh</h3>
                    <button type="button" onclick="closeBrandQuickModal()">×</button>
                </div>

                <div class="brand-mini-body">
                    <label>Tên thương hiệu</label>
                    <input id="brandQuickInput"
                        type="text"
                        placeholder="VD: Apple, Dell, Asus, HP">

                    <p>
                        Thương hiệu sẽ được điền vào ô Thương hiệu của hàng hóa. Dữ liệu vẫn lưu đúng vào cột
                        <strong>brand</strong> hiện tại.
                    </p>
                </div>

                <div class="brand-mini-footer">
                    <button type="button" class="brand-mini-cancel" onclick="closeBrandQuickModal()">Bỏ qua</button>
                    <button type="button" class="brand-mini-save" onclick="applyQuickBrand()">Áp dụng</button>
                </div>
            </div>
        </div>

        


        {{-- Modal chọn mẫu in tem mã giống Kiot --}}
        <div id="productPrintLabelModal" class="product-print-overlay hidden" onclick="closeProductPrintLabelModal()">
            <div class="product-print-modal" onclick="event.stopPropagation()">
                <div class="product-print-header">
                    <h2>Chọn loại giấy in tem mã</h2>
                    <button type="button" onclick="closeProductPrintLabelModal()">×</button>
                </div>

                <div class="product-print-body">
                    <div class="product-print-options">
                        <label>Số lượng in</label>
                        <input id="productPrintQuantity" type="number" min="1" value="1">

                        <select id="productPrintContentType">
                            <option value="code">Mã hàng</option>
                            <option value="name_code">Tên hàng + mã hàng</option>
                        </select>

                        <select id="productPrintPriceType">
                            <option value="price">Bảng giá chung</option>
                            <option value="no_price">Không in giá</option>
                        </select>

                        <select id="productPrintCurrencyType">
                            <option value="vnd">Giá kèm VNĐ</option>
                            <option value="plain">Giá không kèm đơn vị tính</option>
                        </select>

                        <select id="productPrintShopNameType">
                            <option value="hide">Không in tên cửa hàng</option>
                            <option value="show">In tên cửa hàng</option>
                        </select>

                        <button type="button" class="product-print-export-btn" onclick="exportProductPrintSample()">
                            📄 Xuất file Excel
                        </button>

                        <div class="product-print-note">
                            <strong>Lưu ý:</strong><br>
                            - Nếu mã vạch được in không đầy đủ, hãy sử dụng mẫu giấy lớn hơn hoặc rút ngắn mã hàng.<br>
                            - Chức năng này mô phỏng giao diện chọn mẫu giấy in tem của Kiot.
                        </div>
                    </div>

                    <div class="product-print-template-grid">
                        <div class="product-print-template-card">
                            <div class="product-print-template-img label-roll-3"></div>
                            <div>
                                <p>Mẫu giấy cuộn 3 nhãn (Khổ giấy in nhãn 104×22mm)</p>
                                <button type="button" onclick="printProductLabelSheet('roll_3')">▥ Xem bản in</button>
                            </div>
                        </div>

                        <div class="product-print-template-card">
                            <div class="product-print-template-img label-a4-12"></div>
                            <div>
                                <p>Mẫu giấy 12 nhãn (Khổ giấy in nhãn Tomy 103 202×162mm)</p>
                                <button type="button" onclick="printProductLabelSheet('a4_12')">▥ Xem bản in</button>
                            </div>
                        </div>

                        <div class="product-print-template-card">
                            <div class="product-print-template-img label-roll-2"></div>
                            <div>
                                <p>Mẫu giấy cuộn 2 nhãn (Khổ giấy in nhãn 72×22mm)</p>
                                <button type="button" onclick="printProductLabelSheet('roll_2')">▥ Xem bản in</button>
                            </div>
                        </div>

                        <div class="product-print-template-card">
                            <div class="product-print-template-img label-a4-65"></div>
                            <div>
                                <p>Mẫu giấy 65 nhãn (Khổ giấy in nhãn A4 - Tomy 145)</p>
                                <button type="button" onclick="printProductLabelSheet('a4_65')">▥ Xem bản in</button>
                            </div>
                        </div>

                        <div class="product-print-template-card">
                            <div class="product-print-template-img label-roll-1"></div>
                            <div>
                                <p>Mẫu giấy cuộn 1 nhãn (Khổ giấy in tem nhãn 50×30mm)</p>
                                <button type="button" onclick="printProductLabelSheet('roll_1')">▥ Xem bản in</button>
                            </div>
                        </div>

                        <div class="product-print-template-card">
                            <div class="product-print-template-img label-jewelry"></div>
                            <div>
                                <p>Mẫu tem hàng trang sức (Khổ nhãn 75mm × 10mm)</p>
                                <button type="button" onclick="printProductLabelSheet('jewelry')">▥ Xem bản in</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            html {
                scroll-behavior: smooth;
            }

            body {
                overflow-y: auto;
            }

            .kiot-product-page {
                width: 100%;
                min-height: calc(100vh - 96px);
                padding-bottom: 40px;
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
                height: 34px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                background: #fff;
                color: #334155;
                font-size: 13px;
                font-weight: 700;
                transition: .15s;
            }

            .kiot-btn-primary-outline,
            .kiot-btn-normal {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
            }

            .kiot-btn-primary-outline {
                padding: 0 16px;
                border-color: var(--app-primary);
                color: var(--app-primary);
            }

            .kiot-btn-normal {
                padding: 0 14px;
            }

            .kiot-icon-btn {
                width: 34px;
            }

            .kiot-btn-primary-outline:hover,
            .kiot-btn-normal:hover,
            .kiot-icon-btn:hover {
                background: #f8fafc;
            }

            .kiot-success {
                margin-bottom: 10px;
                padding: 10px 14px;
                border: 1px solid #bbf7d0;
                border-radius: 8px;
                background: #f0fdf4;
                color: #15803d;
                font-size: 14px;
                font-weight: 600;
            }

            .kiot-error {
                margin-bottom: 10px;
                padding: 10px 14px;
                border: 1px solid #fecaca;
                border-radius: 8px;
                background: #fef2f2;
                color: #b91c1c;
                font-size: 14px;
                font-weight: 600;
            }

            .kiot-page-layout {
                width: 100%;
                display: grid;
                grid-template-columns: 230px minmax(0, 1fr);
                gap: 12px;
                align-items: start;
            }

            .kiot-filter-panel {
                width: 230px;
                min-width: 230px;
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 10px;
                position: sticky;
                top: 88px;
                max-height: calc(100vh - 110px);
                overflow-y: auto;
            }

            .filter-group {
                margin-bottom: 14px;
            }

            .filter-group h3,
            .filter-title-row h3 {
                margin-bottom: 7px;
                font-size: 13px;
                font-weight: 800;
                color: #0f172a;
            }

            .filter-title-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .filter-title-row a {
                font-size: 13px;
                color: var(--app-primary);
                font-weight: 600;
            }

            .kiot-input {
                width: 100%;
                height: 32px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                padding: 0 10px;
                font-size: 13px;
                outline: none;
                color: #334155;
                background: #fff;
            }

            .kiot-input:focus {
                border-color: var(--app-primary);
                box-shadow: 0 0 0 1px var(--app-primary);
            }

            .kiot-radio-line {
                min-height: 32px;
                margin-bottom: 7px;
                padding: 6px 8px;
                border: 1px solid #e2e8f0;
                border-radius: 7px;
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
                gap: 8px;
            }

            .kiot-radio-line input {
                accent-color: var(--app-primary);
            }

            .kiot-radio-line:hover {
                background: #f8fafc;
            }

            .kiot-pill-group {
                display: flex;
                gap: 6px;
                flex-wrap: wrap;
            }

            .kiot-pill-group button {
                height: 28px;
                padding: 0 10px;
                border: 1px solid #cbd5e1;
                border-radius: 999px;
                background: #fff;
                color: #334155;
                font-size: 13px;
                font-weight: 600;
            }

            .kiot-pill-group button.active {
                background: var(--app-primary);
                border-color: var(--app-primary);
                color: #fff;
            }

            .kiot-main-section {
                width: 100%;
                min-width: 0;
            }

            .kiot-search-row {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 8px;
            }

            .kiot-search-box {
                flex: 1;
                min-width: 0;
                position: relative;
            }

            .kiot-search-box span {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 13px;
                color: #94a3b8;
            }

            .kiot-search-box input {
                width: 100%;
                height: 32px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                padding: 0 42px 0 36px;
                font-size: 14px;
                outline: none;
            }

            .kiot-search-box input:focus {
                border-color: var(--app-primary);
                box-shadow: 0 0 0 1px var(--app-primary);
            }

            .kiot-search-box button {
                position: absolute;
                right: 8px;
                top: 50%;
                transform: translateY(-50%);
                width: 28px;
                height: 28px;
                border-radius: 6px;
            }

            .kiot-search-box button:hover {
                background: #f1f5f9;
            }

            .kiot-total-text {
                white-space: nowrap;
                font-size: 14px;
                color: #64748b;
            }

            .kiot-total-text strong {
                color: #0f172a;
                font-weight: 800;
            }

            .kiot-table-card {
                width: 100%;
                overflow: hidden;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                background: #fff;
            }

        .kiot-table-wrap{
        width:100%;
        overflow:hidden;
    }

            .kiot-table {
                width: 100%;
                min-width: 1120px;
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
                padding: 7px 8px;
                color: #0f172a;
                font-weight: 800;
                white-space: nowrap;
            }

            .kiot-table td {
                height: 42px;
                padding: 7px 8px;
                border-bottom: 1px solid #edf2f7;
                vertical-align: middle;
            }

            .kiot-summary-row {
                background: #ffffff;
                font-weight: 700;
            }

            .kiot-summary-row td {
                height: 38px;
                border-bottom: 1px solid #e2e8f0;
            }

            .kiot-table tbody tr.kiot-product-row {
                cursor: pointer;
            }

            .kiot-table tbody tr.kiot-product-row:hover {
                background: #f8fafc;
            }

            .kiot-table tbody tr.kiot-product-row.active {
                background: var(--app-primary-soft);
                outline: 1px solid var(--app-primary);
                outline-offset: -1px;
            }

            .check-col {
                width: 36px;
            }

            .star-col {
                width: 36px;
            }

            .star {
                color: #94a3b8;
                font-size: 17px;
            }

            .code-col {
                font-weight: 700;
                color: #334155;
                white-space: nowrap;
            }

            .product-name-cell {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .product-thumb {
                width: 34px;
                height: 34px;
                flex-shrink: 0;
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                background: #f8fafc;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .product-thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .product-title {
                font-weight: 700;
                color: #0f172a;
                line-height: 1.3;
            }

            .product-sub {
                margin-top: 2px;
                font-size: 12px;
                color: #64748b;
            }

            .kiot-product-detail-row.hidden {
                display: none;
            }

            .kiot-product-detail-row td {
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

            .kiot-detail-body {
                padding: 16px 18px;
            }

            .kiot-detail-head {
                display: flex;
                align-items: flex-start;
                gap: 16px;
                margin-bottom: 18px;
            }

            .kiot-detail-image {
                width: 96px;
                height: 96px;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                overflow: hidden;
                background: #f8fafc;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 42px;
                flex-shrink: 0;
            }

            .kiot-detail-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .kiot-detail-head h2 {
                font-size: 17px;
                font-weight: 800;
                color: #0f172a;
            }

            .kiot-detail-head p {
                margin-top: 8px;
                font-size: 13px;
                color: #64748b;
            }

            .kiot-detail-head p strong {
                color: #334155;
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

            .detail-tags span.orange {
                background: #fff7ed;
                color: #ea580c;
            }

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
            .detail-supplier-box label,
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

            .detail-supplier-box,
            .detail-note-box {
                margin-top: 16px;
                padding: 10px 12px;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                background: #f8fafc;
            }

            .detail-supplier-box p,
            .detail-note-box p {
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
            }

            .footer-delete {
                color: #b91c1c;
            }

            .detail-edit-btn,
            .detail-print-btn,
            .detail-more-btn {
                height: 34px;
                border-radius: 7px;
                font-size: 13px;
                font-weight: 800;
            }

            .detail-edit-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0 14px;
                border: none;
                background: var(--app-primary);
                color: #fff;
                cursor: pointer;
                text-decoration: none;
            }

            .detail-print-btn {
                padding: 0 14px;
                border: 1px solid #cbd5e1;
                background: #fff;
                color: #334155;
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

            .empty-state a,
            .empty-state button {
                display: inline-flex;
                align-items: center;
                margin-top: 14px;
                height: 36px;
                padding: 0 14px;
                border-radius: 8px;
                background: var(--app-primary);
                color: #fff;
                font-size: 14px;
                font-weight: 800;
            }

            .kiot-pagination-row {
                margin-top: 8px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                color: #64748b;
                font-size: 13px;
            }

            .kiot-pagination-row select {
                margin-left: 5px;
                height: 34px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                padding: 0 8px;
                background: #fff;
            }



            /* ===== Fix chiều rộng bảng hàng hóa giống Kiot / mục Đơn hàng ===== */
            .kiot-product-page,
            .kiot-page-header,
            .kiot-page-layout,
            .kiot-main-section,
            .kiot-table-card,
            .kiot-table-wrap {
                max-width: none !important;
            }

            .kiot-table th:nth-child(1),
            .kiot-table td:nth-child(1) {
                width: 38px;
            }

            .kiot-table th:nth-child(2),
            .kiot-table td:nth-child(2) {
                width: 38px;
            }

            .kiot-table th:nth-child(3),
            .kiot-table td:nth-child(3) {
                width: 105px;
            }

            .kiot-table th:nth-child(4),
            .kiot-table td:nth-child(4) {
                width: 270px;
            }

            .kiot-table th:nth-child(5),
            .kiot-table td:nth-child(5),
            .kiot-table th:nth-child(6),
            .kiot-table td:nth-child(6) {
                width: 110px;
            }

            .kiot-table th:nth-child(7),
            .kiot-table td:nth-child(7),
            .kiot-table th:nth-child(8),
            .kiot-table td:nth-child(8) {
                width: 90px;
            }

            .kiot-table th:nth-child(9),
            .kiot-table td:nth-child(9),
            .kiot-table th:nth-child(10),
            .kiot-table td:nth-child(10) {
                width: 130px;
            }

            /* ===== Làm rõ Danh mục / Thương hiệu trong modal hàng hóa ===== */
            .field-helper {
                margin-top: 5px;
                color: #64748b;
                font-size: 11.5px;
                line-height: 1.45;
            }

            .field-helper strong {
                color: #334155;
                font-weight: 800;
            }

            .inline-create-link {
                border: none;
                background: transparent;
                color: var(--app-primary);
                font-size: 12px;
                font-weight: 800;
                text-decoration: none;
                cursor: pointer;
                white-space: nowrap;
            }

            .inline-create-link:hover {
                color: var(--app-primary-dark);
                text-decoration: underline;
            }

            .brand-mini-overlay {
                position: fixed;
                inset: 0;
                z-index: 10050;
                background: rgba(15, 23, 42, .48);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 16px;
            }

            .brand-mini-overlay.hidden {
                display: none !important;
            }

            .brand-mini-modal {
                width: 390px;
                max-width: calc(100vw - 32px);
                border-radius: 10px;
                background: #fff;
                overflow: hidden;
                box-shadow: 0 18px 50px rgba(15, 23, 42, .30);
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            }

            .brand-mini-header {
                height: 48px;
                padding: 0 16px;
                border-bottom: 1px solid #e5e7eb;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .brand-mini-header h3 {
                margin: 0;
                color: #0f172a;
                font-size: 16px;
                font-weight: 800;
            }

            .brand-mini-header button {
                width: 28px;
                height: 28px;
                border-radius: 6px;
                color: #334155;
                font-size: 22px;
                line-height: 1;
            }

            .brand-mini-header button:hover {
                background: #f1f5f9;
            }

            .brand-mini-body {
                padding: 16px;
            }

            .brand-mini-body label {
                display: block;
                margin-bottom: 6px;
                color: #334155;
                font-size: 13px;
                font-weight: 800;
            }

            .brand-mini-body input {
                width: 100%;
                height: 34px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                padding: 0 10px;
                outline: none;
                color: #0f172a;
                font-size: 13px;
            }

            .brand-mini-body input:focus {
                border-color: var(--app-primary);
                box-shadow: 0 0 0 1px var(--app-primary);
            }

            .brand-mini-body p {
                margin-top: 8px;
                color: #64748b;
                font-size: 12px;
                line-height: 1.5;
            }

            .brand-mini-footer {
                height: 54px;
                padding: 10px 16px;
                border-top: 1px solid #e5e7eb;
                background: #f8fafc;
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 8px;
            }

            .brand-mini-cancel,
            .brand-mini-save {
                height: 34px;
                padding: 0 14px;
                border-radius: 7px;
                font-size: 13px;
                font-weight: 800;
            }

            .brand-mini-cancel {
                border: 1px solid #cbd5e1;
                background: #fff;
                color: #334155;
            }

            .brand-mini-save {
                background: var(--app-primary);
                color: #fff;
            }

            .brand-mini-save:hover {
                background: var(--app-primary-dark);
            }


            /* ===== Modal tạo hàng hóa kiểu Kiot ===== */
            .product-modal-overlay {
                position: fixed;
                inset: 0;
                z-index: 9999;
                background: rgba(15, 23, 42, .58);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 18px;
            }

            .product-modal-overlay.hidden,
            .product-tab-panel:not(.active),
            .edit-product-tab-panel:not(.active),
            .product-modal .hidden {
                display: none !important;
            }

            .product-modal {
               width: min(1200px, calc(100vw - 36px));
                height: min(86vh, 760px);
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 18px 60px rgba(15, 23, 42, .35);
                overflow: hidden;
            }

            .product-modal-form {
                height: 100%;
                display: flex;
                flex-direction: column;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                color: #0f172a;
            }

            .product-modal-header {
                height: 48px;
                padding: 0 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px solid #e5e7eb;
            }

            .product-modal-header h2 {
                margin: 0;
                font-size: 18px;
                font-weight: 800;
            }

            .product-modal-close {
                width: 28px;
                height: 28px;
                border-radius: 6px;
                color: #334155;
                font-size: 22px;
                line-height: 1;
            }

            .product-modal-close:hover {
                background: #f1f5f9;
            }

            .product-modal-tabs {
                height: 40px;
                padding: 0 18px;
                display: flex;
                align-items: center;
                gap: 26px;
                border-bottom: 1px solid #e5e7eb;
            }

            .product-modal-tabs button {
                height: 40px;
                border-bottom: 2px solid transparent;
                color: #334155;
                font-size: 13px;
                font-weight: 700;
            }

            .product-modal-tabs button.active {
                color: var(--app-primary);
                border-bottom-color: var(--app-primary);
            }

            .product-modal-error {
                margin: 10px 18px 0;
                padding: 10px 12px;
                border: 1px solid #fecaca;
                border-radius: 8px;
                background: #fef2f2;
                color: #b91c1c;
                font-size: 13px;
            }

            .product-modal-success {
                margin: 10px 18px 0;
                padding: 10px 12px;
                border: 1px solid #bbf7d0;
                border-radius: 8px;
                background: #f0fdf4;
                color: #15803d;
                font-size: 13px;
                font-weight: 700;
            }

            .product-modal-error ul {
                margin: 6px 0 0;
                padding-left: 18px;
            }

            .product-modal-content {
                flex: 1;
                min-height: 0;
                overflow-y: auto;
                padding: 14px 18px 74px;
                background: #fff;
            }

            .product-form-area {
                display: grid;
              grid-template-columns: minmax(0, 1fr) 250px;
                gap: 18px;
            }

            .product-form-row {
                display: grid;
                gap: 12px;
                margin-bottom: 10px;
            }

            .product-form-row.two {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-form-row.three {
                grid-template-columns: 1.2fr 1fr auto;
                align-items: end;
            }

            .product-form-row.four {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .product-field {
                min-width: 0;
                margin-bottom: 10px;
            }

            .product-field label,
            .label-row label {
                display: block;
                margin-bottom: 5px;
                color: #334155;
                font-size: 12px;
                font-weight: 700;
            }

            .product-field label span {
                color: #dc2626;
            }

            .label-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
            }

            .label-row a {
                color: var(--app-primary);
                font-size: 12px;
                font-weight: 700;
                text-decoration: none;
            }

            .product-field input,
            .product-field select,
            .product-field textarea {
                width: 100%;
                min-width: 0;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                background: #fff;
                color: #0f172a;
                outline: none;
                font-size: 13px;
            }

            .product-field input,
            .product-field select {
                height: 32px;
                padding: 0 9px;
            }

            .product-field textarea {
                padding: 9px;
                resize: vertical;
            }

            .product-field input:focus,
            .product-field select:focus,
            .product-field textarea:focus {
                border-color: var(--app-primary);
                box-shadow: 0 0 0 1px var(--app-primary);
            }

            .product-field input:disabled,
            .product-field select:disabled {
                background: #f8fafc;
                color: #94a3b8;
            }

            .product-section-card {
                margin-top: 10px;
                padding: 12px;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                background: #fff;
            }

            .section-title {
                margin-bottom: 10px;
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 10px;
            }

            .section-title h3 {
                margin: 0;
                color: #0f172a;
                font-size: 13px;
                font-weight: 800;
            }

            .section-title p,
            .section-desc {
                margin-top: 4px;
                color: #64748b;
                font-size: 12px;
                line-height: 1.45;
            }

            .section-title button {
                color: #334155;
                font-weight: 800;
            }

            .input-with-unit {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 70px;
            }

            .input-with-unit input {
                border-radius: 6px 0 0 6px;
            }

            .input-with-unit select {
                border-left: none;
                border-radius: 0 6px 6px 0;
            }

            .product-checkbox {
                height: 32px;
                display: inline-flex;
                align-items: center;
                gap: 7px;
                color: #334155;
                font-size: 13px;
                font-weight: 600;
                white-space: nowrap;
            }

            .product-checkbox input {
                accent-color: var(--app-primary);
            }

            .product-add-unit {
                margin-top: 4px;
                color: var(--app-primary);
                font-size: 13px;
                font-weight: 700;
            }

            .product-image-column {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 48px;
                gap: 10px;
                align-content: start;
            }

            .image-upload-box {
                height: 188px;
                border: 1px dashed #cbd5e1;
                border-radius: 10px;
                background: #f8fafc;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                text-align: center;
            }

            .image-upload-box img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                background: #fff;
            }

            .image-upload-box span {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 36px;
                padding: 0 18px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                background: #fff;
                color: #334155;
                font-size: 14px;
                font-weight: 800;
            }

            .image-upload-box small {
                display: block;
                margin-top: 10px;
                color: #64748b;
                font-size: 12px;
                font-weight: 500;
            }

            .image-mini-list {
                display: grid;
                grid-template-columns: 1fr;
                gap: 8px;
                align-content: start;
            }

            .image-mini-list button,
            .image-mini-list div {
                width: 48px;
                height: 48px;
                border: 1px dashed #cbd5e1;
                border-radius: 8px;
                background: #f8fafc;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #94a3b8;
                font-size: 22px;
                overflow: hidden;
            }

            .image-mini-list button {
                border-style: solid;
                background: #fff;
                color: #0f172a;
                cursor: pointer;
                font-size: 28px;
                line-height: 1;
            }

            .image-mini-list img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .image-mini-placeholder {
                color: var(--app-primary-light) !important;
                font-size: 24px !important;
                background: #f8fafc !important;
            }

            .product-modal-footer {
                position: sticky;
                bottom: 0;
                height: 58px;
                padding: 10px 18px;
                border-top: 1px solid #e5e7eb;
                background: #fff;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 14px;
            }

            .footer-actions {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .modal-btn-cancel,
            .modal-btn-secondary,
            .modal-btn-primary {
                height: 36px;
                padding: 0 16px;
                border-radius: 7px;
                font-size: 13px;
                font-weight: 800;
            }

            .modal-btn-cancel,
            .modal-btn-secondary {
                border: 1px solid #cbd5e1;
                background: #fff;
                color: #334155;
            }

            .modal-btn-primary {
                background: var(--app-primary);
                color: #fff;
            }

            .modal-btn-primary:hover {
                background: var(--app-primary-dark);
            }

            .modal-btn-cancel:hover,
            .modal-btn-secondary:hover {
                background: #f8fafc;
            }

            .product-modal-content {
                scrollbar-width: thin;
                scrollbar-color: #cbd5e1 transparent;
            }

            .product-modal-content::-webkit-scrollbar {
                width: 6px;
            }

            .product-modal-content::-webkit-scrollbar-track {
                background: transparent;
            }

            .product-modal-content::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 999px;
            }

            @media (max-width: 900px) {
                .product-modal {
                    height: calc(100vh - 24px);
                    width: calc(100vw - 24px);
                }

                .product-form-area {
                    grid-template-columns: 1fr;
                }

                .product-form-row.two,
                .product-form-row.three,
                .product-form-row.four {
                    grid-template-columns: 1fr;
                }

                .product-image-column {
                    grid-template-columns: 1fr;
                }

                .image-mini-list {
                    display: none;
                }

                .product-modal-footer {
                    height: auto;
                    align-items: stretch;
                    flex-direction: column;
                }

                .footer-actions {
                    justify-content: flex-end;
                    flex-wrap: wrap;
                }
            }



            /* ===== Kéo nền trắng bảng hàng hóa xuống kín như Kiot ===== */
            .kiot-product-page {
                min-height: calc(100vh - 96px);
            }

            .kiot-page-layout {
                align-items: stretch;
            }

            .kiot-main-section {
                min-height: calc(100vh - 220px);
                display: flex;
                flex-direction: column;
            }

            .kiot-table-card {
                flex: 1;
                min-height: calc(100vh - 310px);
                background: #fff;
                display: flex;
                flex-direction: column;
            }

            .kiot-table-wrap {
                flex: 1;
                min-height: 100%;
                background: #fff;
                overflow-x: auto;
                overflow-y: hidden;
            }

            .kiot-table {
                background: #fff;
            }

            .kiot-table tbody {
                background: #fff;
            }

            .kiot-pagination-row {
                flex-shrink: 0;
            }

            /* Giữ filter trái đủ cao và đủ mục dưới cùng */
            .kiot-filter-panel {
                height: calc(100vh - 110px);
                max-height: calc(100vh - 110px);
            }

            /* Scrollbar trái giống Kiot: bình thường ẩn, hover mới hiện nhẹ */
            .kiot-filter-panel,
            .kiot-table-wrap {
                scrollbar-width: none;
            }

            .kiot-filter-panel:hover,
            .kiot-table-wrap:hover {
                scrollbar-width: thin;
                scrollbar-color: #94a3b8 transparent;
            }

            .kiot-filter-panel::-webkit-scrollbar,
            .kiot-table-wrap::-webkit-scrollbar {
                width: 0;
                height: 0;
            }

            .kiot-filter-panel:hover::-webkit-scrollbar {
                width: 5px;
            }

            .kiot-table-wrap:hover::-webkit-scrollbar {
                height: 5px;
            }

            .kiot-filter-panel::-webkit-scrollbar-thumb,
            .kiot-table-wrap::-webkit-scrollbar-thumb {
                background: #94a3b8;
                border-radius: 999px;
            }


            @media (max-width: 1200px) {
                .kiot-page-layout {
                    grid-template-columns: 220px minmax(0, 1fr);
                }

                .kiot-filter-panel {
                    width: 220px;
                    min-width: 220px;
                }

            .kiot-table{
        width:100%;
        min-width:0;
        table-layout:fixed;
    }
            }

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
                    max-height: none;
                }

                .kiot-search-row {
                    flex-direction: column;
                    align-items: stretch;
                }

                .kiot-total-text {
                    text-align: left;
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
            
        
            .kiot-editor-toolbar {
                display: flex;
                gap: 6px;
                margin-bottom: 6px;
            }

            .kiot-editor-toolbar button {
                min-width: 32px;
                height: 28px;
                padding: 0 9px;
                border: 1px solid #cbd5e1;
                border-radius: 5px;
                background: #fff;
                color: #334155;
                font-size: 12px;
                font-weight: 700;
            }

            .kiot-rich-editor {
                min-height: 180px;
                padding: 10px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                background: #fff;
                color: #0f172a;
                outline: none;
                font-size: 13px;
                line-height: 1.55;
            }

            .kiot-rich-editor:focus {
                border-color: var(--app-primary);
                box-shadow: 0 0 0 1px var(--app-primary);
            }

            .kiot-rich-editor:empty::before {
                content: attr(data-placeholder);
                color: #94a3b8;
            }

            .product-attribute-box {
                margin-top: 12px;
                padding: 10px;
                border: 1px dashed #cbd5e1;
                border-radius: 8px;
                background: #f8fafc;
            }

            .attribute-title-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 8px;
                margin-bottom: 8px;
                font-size: 13px;
            }

            .attribute-title-row button {
                border: none;
                background: transparent;
                color: var(--app-primary);
                font-size: 12px;
                font-weight: 700;
            }

            .attribute-list {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .attribute-row {
                display: grid;
                grid-template-columns: 170px minmax(0, 1fr) 32px;
                gap: 8px;
                align-items: center;
            }

            .attribute-row select,
            .attribute-row input {
                height: 32px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                padding: 0 9px;
                background: #fff;
                font-size: 13px;
            }

            .attribute-row button {
                height: 32px;
                border: 1px solid #fecaca;
                border-radius: 6px;
                background: #fff;
                color: #dc2626;
                font-weight: 800;
            }

            .image-mini-list img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 4px;
            }

            /* ===== Checkbox đồng đều tất cả các dòng ===== */
 #selectAllProducts,
    input.product-checkbox {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px !important;
        min-height: 16px !important;
        cursor: pointer !important;
        accent-color: var(--app-primary) !important;
        border-radius: 3px !important;
    }

        

            /* ===== FIX HÀNG HÓA: font tiếng Việt + chữ rõ hơn + cột không bị ép ===== */
            .kiot-product-page,
            .kiot-product-page input,
            .kiot-product-page select,
            .kiot-product-page textarea,
            .kiot-product-page button,
            .kiot-product-page table,
            .kiot-product-page a {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            }

            .kiot-product-page {
                font-size: 14px !important;
            }

            .kiot-product-page .kiot-page-header h1 {
                font-size: 24px !important;
                line-height: 1.25 !important;
            }

            .kiot-product-page .kiot-page-header p {
                font-size: 14px !important;
                line-height: 1.45 !important;
            }

            .kiot-product-page .filter-group h3,
            .kiot-product-page .filter-title-row h3 {
                font-size: 14px !important;
                line-height: 1.35 !important;
            }

            .kiot-product-page .kiot-input,
            .kiot-product-page .kiot-search-box input,
            .kiot-product-page .kiot-btn-primary-outline,
            .kiot-product-page .kiot-btn-normal,
            .kiot-product-page .kiot-icon-btn,
            .kiot-product-page .kiot-pill-group button,
            .kiot-product-page .kiot-radio-line,
            .kiot-product-page .kiot-total-text {
                font-size: 14px !important;
            }

            .kiot-product-page .kiot-input,
            .kiot-product-page .kiot-search-box input,
            .kiot-product-page .kiot-btn-primary-outline,
            .kiot-product-page .kiot-btn-normal {
                height: 36px !important;
            }

            .kiot-product-page .kiot-icon-btn {
                width: 36px !important;
                height: 36px !important;
            }

            .kiot-product-page .kiot-table {
                min-width: 1320px !important;
                table-layout: fixed !important;
                font-size: 14px !important;
            }

            .kiot-product-page .kiot-table th {
                height: 42px !important;
                padding: 8px 12px !important;
                font-size: 14px !important;
                line-height: 1.25 !important;
                white-space: nowrap !important;
            }

            .kiot-product-page .kiot-table td {
                height: 50px !important;
                padding: 8px 12px !important;
                font-size: 14px !important;
                line-height: 1.3 !important;
                white-space: nowrap !important;
            }

            .kiot-product-page .kiot-table th:nth-child(1),
            .kiot-product-page .kiot-table td:nth-child(1) {
                width: 44px !important;
            }

            .kiot-product-page .kiot-table th:nth-child(2),
            .kiot-product-page .kiot-table td:nth-child(2) {
                width: 44px !important;
            }

            .kiot-product-page .kiot-table th:nth-child(3),
            .kiot-product-page .kiot-table td:nth-child(3) {
                width: 125px !important;
            }

            .kiot-product-page .kiot-table th:nth-child(4),
            .kiot-product-page .kiot-table td:nth-child(4) {
                width: 300px !important;
            }

            .kiot-product-page .kiot-table th:nth-child(5),
            .kiot-product-page .kiot-table td:nth-child(5),
            .kiot-product-page .kiot-table th:nth-child(6),
            .kiot-product-page .kiot-table td:nth-child(6) {
                width: 135px !important;
                text-align: right !important;
            }

            .kiot-product-page .kiot-table th:nth-child(7),
            .kiot-product-page .kiot-table td:nth-child(7),
            .kiot-product-page .kiot-table th:nth-child(8),
            .kiot-product-page .kiot-table td:nth-child(8) {
                width: 105px !important;
                text-align: center !important;
            }

            .kiot-product-page .kiot-table th:nth-child(9),
            .kiot-product-page .kiot-table td:nth-child(9) {
                width: 165px !important;
                text-align: center !important;
            }

            .kiot-product-page .kiot-table th:nth-child(10),
            .kiot-product-page .kiot-table td:nth-child(10) {
                width: 165px !important;
                text-align: center !important;
            }

            .kiot-product-page .product-title {
                font-size: 16px !important;
                line-height: 1.25 !important;
                font-weight: 800 !important;
            }

            .kiot-product-page .product-sub {
                font-size: 13px !important;
                line-height: 1.25 !important;
            }

            .kiot-product-page .product-thumb {
                width: 42px !important;
                height: 42px !important;
            }

            .kiot-product-page .code-col {
                font-size: 14px !important;
                font-weight: 800 !important;
            }

            .kiot-product-page .kiot-summary-row td {
                height: 42px !important;
                font-size: 14px !important;
            }

            .kiot-product-page .kiot-detail-tabs button,
            .kiot-product-page .detail-item label,
            .kiot-product-page .detail-item strong,
            .kiot-product-page .detail-supplier-box,
            .kiot-product-page .detail-note-box {
                font-size: 14px !important;
            }

            .kiot-product-page .kiot-table-wrap {
                overflow-x: auto !important;
            }

            .kiot-product-page .kiot-table-card {
                overflow: hidden !important;
            }


            /* ===== Pagination + in tem mã giống Kiot hơn ===== */
            .kiot-page-layout {
                grid-template-columns: 230px minmax(0, 1fr) !important;
            }

            .kiot-main-section {
                min-width: 0 !important;
                overflow: visible !important;
            }

            .kiot-table-card {
                overflow: hidden !important;
            }

            .kiot-table-wrap {
                overflow-x: auto !important;
                overflow-y: hidden !important;
            }

            .kiot-table {
                min-width: 1060px !important;
                width: 100% !important;
            }

            .kiot-pagination-row {
                position: relative !important;
                z-index: 20 !important;
                width: 100% !important;
                min-width: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 12px !important;
                margin-top: 10px !important;
                padding: 10px 0 16px !important;
                background: transparent !important;
            }

            #productPaginationLinks {
                margin-left: auto !important;
                flex-shrink: 0 !important;
            }

            #productPaginationLinks nav,
            #productPaginationLinks .kiot-ajax-pagination {
                display: flex !important;
                justify-content: flex-end !important;
            }

            #productPaginationLinks ul,
            #productPaginationLinks .pagination {
                list-style: none !important;
                display: inline-flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: flex-end !important;
                gap: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 1px solid #dbe4f0 !important;
                border-radius: 8px !important;
                overflow: hidden !important;
                background: #fff !important;
                box-shadow: 0 1px 2px rgba(15, 23, 42, .04) !important;
            }

            #productPaginationLinks li,
            #productPaginationLinks .page-item {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            #productPaginationLinks a,
            #productPaginationLinks span,
            #productPaginationLinks .page-link {
                min-width: 36px !important;
                height: 34px !important;
                padding: 0 11px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                border: 0 !important;
                border-right: 1px solid #e2e8f0 !important;
                border-radius: 0 !important;
                background: #fff !important;
                color: #334155 !important;
                font-size: 14px !important;
                font-weight: 600 !important;
                line-height: 1 !important;
                text-decoration: none !important;
            }

            #productPaginationLinks li:last-child a,
            #productPaginationLinks li:last-child span {
                border-right: 0 !important;
            }

            #productPaginationLinks .active a,
            #productPaginationLinks .active span,
            #productPaginationLinks .page-item.active .page-link {
                background: var(--app-primary-soft) !important;
                color: var(--app-primary) !important;
                font-weight: 800 !important;
            }

            #productPaginationLinks .disabled a,
            #productPaginationLinks .disabled span,
            #productPaginationLinks .page-item.disabled .page-link {
                color: #94a3b8 !important;
                pointer-events: none !important;
                background: #f8fafc !important;
            }

            .product-print-overlay {
                position: fixed;
                inset: 0;
                z-index: 9999;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(15, 23, 42, .48);
            }

            .product-print-overlay.hidden {
                display: none;
            }

            .product-print-modal {
                width: min(1060px, calc(100vw - 80px));
                max-height: calc(100vh - 80px);
                overflow: hidden;
                border-radius: 12px;
                background: #fff;
                box-shadow: 0 20px 60px rgba(15, 23, 42, .25);
            }

            .product-print-header {
                height: 58px;
                padding: 0 22px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 1px solid #e2e8f0;
            }

            .product-print-header h2 {
                font-size: 18px;
                font-weight: 800;
                color: #0f172a;
            }

            .product-print-header button {
                width: 34px;
                height: 34px;
                border-radius: 8px;
                color: #475569;
                font-size: 24px;
            }

            .product-print-header button:hover {
                background: #f1f5f9;
            }

            .product-print-body {
                display: grid;
                grid-template-columns: 270px 1fr;
                gap: 26px;
                padding: 22px;
                overflow: auto;
                max-height: calc(100vh - 138px);
            }

            .product-print-options label {
                display: block;
                margin-bottom: 8px;
                color: #334155;
                font-size: 13px;
                font-weight: 800;
            }

            .product-print-options input,
            .product-print-options select,
            .product-print-export-btn {
                width: 100%;
                height: 34px;
                margin-bottom: 8px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                background: #fff;
                padding: 0 10px;
                font-size: 13px;
                color: #334155;
            }

            .product-print-options input {
                text-align: right;
                font-weight: 700;
            }

            .product-print-export-btn {
                margin-top: 10px;
                text-align: left;
                font-weight: 700;
            }

            .product-print-note {
                margin-top: 12px;
                color: #334155;
                font-size: 13px;
                font-style: italic;
                line-height: 1.45;
            }

            .product-print-template-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px 24px;
            }

            .product-print-template-card {
                display: grid;
                grid-template-columns: 112px 1fr;
                gap: 14px;
                align-items: center;
            }

            .product-print-template-img {
                height: 88px;
                border: 1px solid #cbd5e1;
                border-radius: 3px;
                background-color: #f8fafc;
                background-size: cover;
                background-position: center;
            }

            .product-print-template-img.label-roll-3 {
                background-image: linear-gradient(135deg, rgba(15,23,42,.09) 25%, transparent 25%), linear-gradient(45deg, rgba(15,23,42,.09) 25%, transparent 25%);
                background-size: 18px 18px;
            }

            .product-print-template-img.label-a4-12 {
                background-image: repeating-linear-gradient(0deg, #fff 0 14px, #e2e8f0 15px 16px), repeating-linear-gradient(90deg, transparent 0 30px, #e2e8f0 31px 32px);
            }

            .product-print-template-img.label-roll-2,
            .product-print-template-img.label-roll-1,
            .product-print-template-img.label-jewelry {
                background-image: linear-gradient(90deg, #f8fafc, #fff 45%, #e2e8f0 46%, #fff 50%, #f8fafc);
                border-radius: 999px 8px 8px 999px;
            }

            .product-print-template-img.label-a4-65 {
                background-image: repeating-linear-gradient(0deg, #fff 0 8px, #e2e8f0 9px 10px), repeating-linear-gradient(90deg, transparent 0 16px, #e2e8f0 17px 18px);
            }

            .product-print-template-card p {
                margin-bottom: 10px;
                color: #64748b;
                font-size: 13px;
                line-height: 1.45;
            }

            .product-print-template-card button {
                height: 30px;
                padding: 0 12px;
                border-radius: 7px;
                background: #0f9f8f;
                color: #fff;
                font-size: 13px;
                font-weight: 800;
            }

            .product-print-template-card button:hover {
                background: #0b8276;
            }

            @media (max-width: 1100px) {
                .product-print-body {
                    grid-template-columns: 1fr;
                }

                .product-print-template-grid {
                    grid-template-columns: 1fr;
                }
            }



            /* ===== Final fix giao diện hàng hóa + in tem mã giống Kiot hơn ===== */
            .kiot-product-page {
                max-width: 100%;
                padding: 16px 18px 28px;
                overflow-x: hidden;
            }

            .kiot-page-layout {
                grid-template-columns: 230px minmax(0, 1fr);
                gap: 12px;
            }

            .kiot-main-section,
            .kiot-table-card,
            .kiot-detail-box {
                min-width: 0 !important;
                max-width: 100% !important;
                overflow: hidden !important;
            }

            .kiot-table-wrap {
                width: 100% !important;
                overflow-x: hidden !important;
            }

            .kiot-table {
                width: 100% !important;
                min-width: 0 !important;
                table-layout: fixed !important;
                font-size: 12.5px !important;
            }

            .kiot-table th,
            .kiot-table td {
                padding: 7px 6px !important;
                white-space: normal !important;
                word-break: break-word;
            }

            .kiot-table th:nth-child(1),
            .kiot-table td:nth-child(1) { width: 34px !important; }
            .kiot-table th:nth-child(2),
            .kiot-table td:nth-child(2) { width: 34px !important; }
            .kiot-table th:nth-child(3),
            .kiot-table td:nth-child(3) { width: 92px !important; }
            .kiot-table th:nth-child(4),
            .kiot-table td:nth-child(4) { width: 270px !important; }
            .kiot-table th:nth-child(5),
            .kiot-table td:nth-child(5) { width: 105px !important; }
            .kiot-table th:nth-child(6),
            .kiot-table td:nth-child(6) { width: 105px !important; }
            .kiot-table th:nth-child(7),
            .kiot-table td:nth-child(7) { width: 92px !important; }
            .kiot-table th:nth-child(8),
            .kiot-table td:nth-child(8) { width: 92px !important; }
            .kiot-table th:nth-child(9),
            .kiot-table td:nth-child(9) { width: 118px !important; }
            .kiot-table th:nth-child(10),
            .kiot-table td:nth-child(10) { width: 115px !important; }

            .product-name-cell {
                min-width: 0 !important;
            }

            .product-title,
            .product-sub {
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .kiot-detail-body {
                max-width: 100%;
                overflow: hidden;
            }

            .kiot-detail-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 12px 22px !important;
            }

            .kiot-detail-footer {
                position: sticky;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 2;
            }

            .kiot-pagination-row {
                position: relative !important;
                z-index: 4;
                width: 100% !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 12px 0 4px !important;
                overflow: visible !important;
            }

            #productPaginationLinks {
                margin-left: auto !important;
                display: flex !important;
                justify-content: flex-end !important;
                max-width: 100% !important;
            }

            #productPaginationLinks nav,
            #productPaginationLinks .kiot-ajax-pagination {
                display: flex !important;
                justify-content: flex-end !important;
            }

            #productPaginationLinks ul,
            #productPaginationLinks .pagination {
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                overflow: hidden !important;
            }

            .product-print-modal {
                width: min(1120px, calc(100vw - 170px)) !important;
                max-height: calc(100vh - 120px) !important;
                border-radius: 10px !important;
            }

            .product-print-header {
                height: 56px !important;
            }

            .product-print-body {
                grid-template-columns: 300px 1fr !important;
                gap: 28px !important;
                padding: 20px 22px 24px !important;
                max-height: calc(100vh - 176px) !important;
            }

            .product-print-options input,
            .product-print-options select,
            .product-print-export-btn {
                height: 36px !important;
                border-radius: 6px !important;
                font-size: 13px !important;
            }

            .product-print-export-btn {
                display: flex !important;
                align-items: center !important;
                gap: 8px !important;
                background: #fff !important;
                color: #334155 !important;
            }

            .product-print-template-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 18px 34px !important;
            }

            .product-print-template-card {
                grid-template-columns: 124px minmax(0, 1fr) !important;
                gap: 14px !important;
                align-items: center !important;
            }

            .product-print-template-img {
                height: 90px !important;
                background-color: #fff !important;
                box-shadow: inset 0 0 0 1px #e2e8f0;
            }

            .product-print-template-card p {
                margin: 0 0 9px !important;
                font-size: 13px !important;
                color: #64748b !important;
            }

            .product-print-template-card button {
                height: 30px !important;
                background: #009688 !important;
                border-radius: 7px !important;
            }

            @media (max-width: 1280px) {
                .kiot-page-layout { grid-template-columns: 220px minmax(0, 1fr); }
                .kiot-filter-panel { width: 220px; min-width: 220px; }
                .kiot-table th:nth-child(4),
                .kiot-table td:nth-child(4) { width: 235px !important; }
                .product-print-modal { width: min(1040px, calc(100vw - 80px)) !important; }
            }

            @media (max-width: 1100px) {
                .product-print-body { grid-template-columns: 1fr !important; }
                .product-print-template-grid { grid-template-columns: 1fr !important; }
            }

            /* FIX giao diện Hàng hóa không bị che */
    .kiot-product-page {
        max-width: 1280px;
        margin: 0 auto;
        padding: 14px 16px 32px;
    }

    .kiot-page-layout {
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 12px;
    }

    .kiot-filter-panel {
        width: 220px;
        min-width: 220px;
    }

    .kiot-main-section,
    .kiot-table-card,
    .kiot-table-wrap {
        min-width: 0;
        max-width: 100%;
    }

    .kiot-table-wrap {
        overflow-x: hidden;
    }

    .kiot-table {
        width: 100%;
        min-width: 0 !important;
        table-layout: fixed;
        font-size: 12.5px;
    }

    .kiot-table th,
    .kiot-table td {
        padding: 7px 6px;
        white-space: normal;
        word-break: break-word;
    }

    .kiot-table th:nth-child(1),
    .kiot-table td:nth-child(1) {
        width: 34px;
    }

    .kiot-table th:nth-child(2),
    .kiot-table td:nth-child(2) {
        width: 34px;
    }

    .kiot-table th:nth-child(3),
    .kiot-table td:nth-child(3) {
        width: 90px;
    }

    .kiot-table th:nth-child(4),
    .kiot-table td:nth-child(4) {
        width: 240px;
    }

    .kiot-table th:nth-child(5),
    .kiot-table td:nth-child(5),
    .kiot-table th:nth-child(6),
    .kiot-table td:nth-child(6) {
        width: 105px;
    }

    .kiot-table th:nth-child(7),
    .kiot-table td:nth-child(7),
    .kiot-table th:nth-child(8),
    .kiot-table td:nth-child(8) {
        width: 85px;
    }

    .kiot-table th:nth-child(9),
    .kiot-table td:nth-child(9),
    .kiot-table th:nth-child(10),
    .kiot-table td:nth-child(10) {
        width: 110px;
    }

    .product-name-cell {
        min-width: 0;
    }

    .product-title,
    .product-sub {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .kiot-detail-box {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    .kiot-detail-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .kiot-detail-footer {
        position: sticky;
        left: 0;
        right: 0;
    }

    /* FIX cuối cùng: ép bảng vừa khung, không bị che */
    .kiot-product-page {
        width: min(1280px, calc(100vw - 32px)) !important;
        max-width: 1280px !important;
        margin: 0 auto !important;
        padding-left: 16px !important;
        padding-right: 16px !important;
        overflow-x: hidden !important;
    }

    .kiot-page-layout {
        display: grid !important;
        grid-template-columns: 220px minmax(0, 1fr) !important;
        gap: 12px !important;
    }

    .kiot-main-section {
        min-width: 0 !important;
        max-width: 100% !important;
        overflow: hidden !important;
    }

    .kiot-table-card {
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
    }

    .kiot-table-wrap {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
    }

    .kiot-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: fixed !important;
    }

    .kiot-table th,
    .kiot-table td {
        font-size: 12px !important;
        padding: 7px 5px !important;
        white-space: normal !important;
        word-break: break-word !important;
    }

    .kiot-table th:nth-child(1),
    .kiot-table td:nth-child(1) {
        width: 30px !important;
    }

    .kiot-table th:nth-child(2),
    .kiot-table td:nth-child(2) {
        width: 30px !important;
    }

    .kiot-table th:nth-child(3),
    .kiot-table td:nth-child(3) {
        width: 82px !important;
    }

    .kiot-table th:nth-child(4),
    .kiot-table td:nth-child(4) {
        width: 220px !important;
    }

    .kiot-table th:nth-child(5),
    .kiot-table td:nth-child(5),
    .kiot-table th:nth-child(6),
    .kiot-table td:nth-child(6) {
        width: 95px !important;
    }

    .kiot-table th:nth-child(7),
    .kiot-table td:nth-child(7),
    .kiot-table th:nth-child(8),
    .kiot-table td:nth-child(8) {
        width: 75px !important;
    }

    .kiot-table th:nth-child(9),
    .kiot-table td:nth-child(9),
    .kiot-table th:nth-child(10),
    .kiot-table td:nth-child(10) {
        width: 105px !important;
    }

    /* Căn đầu bộ lọc và danh sách sản phẩm bằng nhau */
    .kiot-page-header {
        margin-bottom: 8px !important;
    }

    .kiot-page-header p {
        display: none !important;
    }

    .kiot-page-layout {
        align-items: flex-start !important;
    }

    .kiot-search-row {
        margin-top: 0 !important;
        margin-bottom: 8px !important;
    }

    .kiot-filter-panel {
        margin-top: 0 !important;
    }


    /* ===== Kiot image placeholders + quick category modal polish ===== */
    .kiot-default-image {
        width: 100%;
        height: 100%;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--app-primary-soft);
        overflow: hidden;
    }

    .kiot-default-mountain {
        width: 58%;
        height: 44%;
        background: var(--app-primary);
        clip-path: polygon(0 100%, 35% 36%, 55% 68%, 72% 48%, 100% 100%);
        position: relative;
        display: block;
    }

    .kiot-default-mountain::before {
        content: "";
        width: 9px;
        height: 9px;
        background: var(--app-primary-light);
        border-radius: 50%;
        position: absolute;
        top: -14px;
        left: 6px;
    }

    .kiot-detail-image .kiot-default-mountain::before {
        width: 18px;
        height: 18px;
        top: -25px;
        left: 12px;
    }

    .image-upload-box {
        background: #f8fafc !important;
        border: 1px dashed #cbd5e1 !important;
    }

    .kiot-upload-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #64748b;
        text-align: center;
    }

    .kiot-upload-placeholder button {
        height: 34px;
        padding: 0 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #0f172a;
        font-weight: 800;
        cursor: pointer;
    }

    .kiot-upload-placeholder small {
        max-width: 95px;
        line-height: 1.35;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .image-mini-placeholder,
    .image-mini-list > div {
        border: 1px dashed #cbd5e1 !important;
        border-radius: 8px !important;
        background: #f8fafc !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .kiot-mini-image-icon {
        width: 26px;
        height: 22px;
        border-radius: 4px;
        position: relative;
        overflow: hidden;
    }

    .kiot-mini-image-icon::before {
        content: "";
        position: absolute;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--app-primary-light);
        left: 4px;
        top: 2px;
    }

    .kiot-mini-image-icon span {
        position: absolute;
        left: 1px;
        right: 1px;
        bottom: 1px;
        height: 15px;
        background: var(--app-primary);
        clip-path: polygon(0 100%, 35% 45%, 53% 70%, 70% 40%, 100% 100%);
    }

    .image-mini-add {
        font-size: 26px !important;
        color: #0f172a !important;
        background: #fff !important;
    }

    .inline-create-link {
        border: 0;
        background: transparent;
        padding: 0;
        color: var(--app-primary);
        font-weight: 700;
        cursor: pointer;
    }


    /* === FINAL Kiot polish: màu icon + tab chi tiết + khung thêm ảnh === */
    .kiot-default-image,
    .kiot-default-image-green {
        background: #e8faf5 !important;
    }

    .kiot-default-image .kiot-default-mountain,
    .kiot-default-image-green .kiot-default-mountain {
        background: #18a889 !important;
    }

    .kiot-default-image .kiot-default-mountain::before,
    .kiot-default-image-green .kiot-default-mountain::before {
        background: #7ad7c5 !important;
    }

    .product-thumb .kiot-default-image {
        border-radius: 6px !important;
    }

    .image-mini-placeholder,
    .image-mini-add {
        width: 44px !important;
        height: 44px !important;
        border: 1px dashed var(--app-primary-border) !important;
        background: var(--app-primary-soft) !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: var(--app-primary) !important;
    }

    .kiot-mini-image-icon::before {
        background: var(--app-primary-light) !important;
    }

    .kiot-mini-image-icon span {
        background: var(--app-primary) !important;
    }

    .image-mini-add {
        font-size: 24px !important;
        font-weight: 700 !important;
    }

    .image-upload-box {
        background: #f8fafc !important;
        border: 1px dashed #cbd5e1 !important;
        min-height: 188px !important;
    }

    .kiot-upload-placeholder button {
        color: #0f172a !important;
        font-weight: 800 !important;
    }

    .product-image-column {
        grid-template-columns: minmax(0, 1fr) 50px !important;
        align-items: start !important;
    }

    .image-mini-list {
        gap: 10px !important;
    }

    .kiot-detail-panel.hidden {
        display: none !important;
    }

    .kiot-description-grid {
        display: grid;
        gap: 10px;
    }

    .kiot-description-box {
        min-height: 72px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        background: #fff;
    }

    .kiot-description-box strong {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        color: #0f172a;
    }

    .kiot-description-box p {
        margin: 0;
        color: #64748b;
        text-align: center;
    }

    .kiot-card-head,
    .kiot-stock-head {
        min-height: 38px;
        display: grid;
        align-items: center;
        gap: 8px;
        padding: 0 10px;
        background: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
    }

    .kiot-card-head {
        grid-template-columns: 1fr 1fr 1.2fr 1fr .8fr .8fr .7fr .7fr;
    }

    .kiot-stock-head,
    .kiot-stock-row {
        grid-template-columns: 2fr .8fr .8fr 1.2fr 1fr;
    }

    .kiot-card-empty {
        min-height: 155px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #0f172a;
    }

    .kiot-empty-icon {
        width: 94px;
        height: 94px;
        border-radius: 999px;
        background: #e8faf5;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kiot-empty-icon span {
        width: 44px;
        height: 34px;
        border: 3px solid #18a889;
        border-radius: 6px;
        position: relative;
    }

    .kiot-empty-icon span::before {
        content: "";
        position: absolute;
        left: 9px;
        right: 9px;
        top: 9px;
        height: 3px;
        background: #18a889;
        box-shadow: 0 9px 0 #18a889;
    }

    .kiot-stock-row {
        min-height: 58px;
        display: grid;
        align-items: center;
        gap: 8px;
        padding: 0 10px;
        border-bottom: 1px solid #edf2f7;
    }

    .kiot-stock-row b {
        padding: 4px 8px;
        border-radius: 6px;
        background: #f1f5f9;
        font-size: 12px;
    }

    </style>

        <script>

            function openProductCreateModal() {
                const modal = document.getElementById('productCreateModal');

                if (!modal) {
                    return;
                }

                clearProductAjaxMessages();

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeProductCreateModal() {
                const modal = document.getElementById('productCreateModal');

                if (!modal) {
                    return;
                }

                clearProductAjaxMessages();

                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function openProductEditModal(product) {
                const modal = document.getElementById('productEditModal');
                const form = document.getElementById('productEditForm');

                if (!modal || !form || !product) {
                    return;
                }

                clearProductAjaxMessages();

                form.action = product.update_url || product.edit_url?.replace('/edit', '') || '';

                setInputValue('editProductCodeInput', product.code || '');
                setInputValue('editProductNameInput', product.name || '');
                setInputValue('editProductCategoryInput', product.category_id || '');
                setInputValue('editProductBrandInput', product.brand_id || '');
                setInputValue('editProductBrandTextInput', product.brand_name || '');
                setInputValue('editProductSupplierInput', product.supplier_id || '');
                setInputValue('editProductTypeInput', product.product_type || 'product');
                setInputValue('editProductLocationInput', product.location || '');
                setInputValue('editProductImportPriceInput', product.import_price ?? 0);
                setInputValue('editProductSellingPriceInput', product.selling_price ?? 0);
                setInputValue('editProductSellingPriceReadonly', product.selling_price ?? 0);
                setInputValue('editProductStockInput', product.stock_quantity ?? 0);
                setInputValue('editProductUnitInput', product.unit || 'cái');
                setProductEditorValue('editProductDescriptionEditor', 'editProductDescriptionInput', product.description || '');
                setProductAttributes('editProductAttributes', product.product_attributes || []);

                const statusInput = document.getElementById('editProductStatusInput');
                const directSaleInput = document.getElementById('editProductDirectSaleInput');
                const warrantyInput = document.getElementById('editProductWarrantyInput');
                const channelLinkedInput = document.getElementById('editProductChannelLinkedInput');

                if (statusInput) {
                    statusInput.checked = product.status !== false && product.status !== 0 && product.status !== '0';
                }

                if (directSaleInput) {
                    directSaleInput.checked = product.is_direct_sale !== false && product.is_direct_sale !== 0 && product.is_direct_sale !== '0';
                }

                if (warrantyInput) {
                    warrantyInput.checked = product.has_warranty === true || product.has_warranty === 1 || product.has_warranty === '1';
                }

                if (channelLinkedInput) {
                    channelLinkedInput.checked = product.is_channel_linked === true || product.is_channel_linked === 1 || product.is_channel_linked === '1';
                }

                setEditProductImage(product.image_url || '', product.image_urls || []);

                document.querySelector('[data-edit-product-tab="info"]')?.click();

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function openProductEditModalFromButton(button) {
                if (!button || !button.dataset.product) {
                    return;
                }

                try {
                    openProductEditModal(JSON.parse(button.dataset.product));
                } catch (error) {
                    console.error('Không đọc được dữ liệu sản phẩm để sửa.', error);
                }
            }


            function openProductCopyModalFromButton(button) {
                if (!button || !button.dataset.product) {
                    return;
                }

                try {
                    openProductCopyModal(JSON.parse(button.dataset.product));
                } catch (error) {
                    console.error('Không đọc được dữ liệu sản phẩm để sao chép.', error);
                }
            }

            function openProductCopyModal(product) {
                const modal = document.getElementById('productCreateModal');
                const form = document.getElementById('productCreateForm');

                if (!modal || !form || !product) {
                    return;
                }

                resetProductCreateForm(form);
                clearProductAjaxMessages();

                const title = modal.querySelector('.product-modal-header h2');
                if (title) {
                    title.innerText = 'Tạo hàng hóa';
                }

                // Kiot sao chép: mở form tạo mới, copy dữ liệu cũ nhưng để mã hàng tự sinh.
                setFormFieldValue(form, 'code', '');
                setFormFieldValue(form, 'name', product.name || '');
                setFormFieldValue(form, 'category_id', product.category_id || '');
                setFormFieldValue(form, 'brand_id', product.brand_id || '');
                setFormFieldValue(form, 'brand', product.brand_name || '');
                setFormFieldValue(form, 'supplier_id', product.supplier_id || '');
                setFormFieldValue(form, 'product_type', product.product_type || 'product');
                setFormFieldValue(form, 'location', product.location || '');
                setFormFieldValue(form, 'import_price', product.import_price ?? 0);
                setFormFieldValue(form, 'selling_price', product.selling_price ?? 0);
                setFormFieldValue(form, 'stock_quantity', product.stock_quantity ?? 0);
                setFormFieldValue(form, 'unit', product.unit || 'cái');

                setCheckboxValue(form, 'status', product.status !== false && product.status !== 0 && product.status !== '0');
                setCheckboxValue(form, 'has_warranty', product.has_warranty === true || product.has_warranty === 1 || product.has_warranty === '1');
                setCheckboxValue(form, 'is_direct_sale', product.is_direct_sale !== false && product.is_direct_sale !== 0 && product.is_direct_sale !== '0');
                setCheckboxValue(form, 'is_channel_linked', product.is_channel_linked === true || product.is_channel_linked === 1 || product.is_channel_linked === '1');

                setProductEditorValue('createProductDescriptionEditor', 'createProductDescriptionInput', product.description || '');
                setProductAttributes('createProductAttributes', product.product_attributes || []);

                setCopiedProductImages(form, product);
                setCreateProductImagePreview(product.image_url || '', product.image_urls || []);

                document.querySelector('[data-product-tab="info"]')?.click();
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function setFormFieldValue(form, name, value) {
                const field = form.querySelector('[name="' + name + '"]');
                if (field) {
                    field.value = value ?? '';
                }
            }

            function setCheckboxValue(form, name, checked) {
                const field = form.querySelector('[name="' + name + '"]');
                if (field) {
                    field.checked = !!checked;
                }
            }

            function setCopiedProductImages(form, product) {
                form.querySelectorAll('.js-copied-product-image').forEach(function (input) {
                    input.remove();
                });

                if (product.image) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'copied_image';
                    input.value = product.image;
                    input.className = 'js-copied-product-image';
                    form.appendChild(input);
                }

                const copiedImages = Array.isArray(product.image_paths) && product.image_paths.length
                    ? product.image_paths
                    : [];

                if (copiedImages.length) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'copied_images';
                    input.value = JSON.stringify(copiedImages);
                    input.className = 'js-copied-product-image';
                    form.appendChild(input);
                }
            }

            function setCreateProductImagePreview(mainImageUrl, imageUrls) {
                const preview = document.getElementById('productModalMainImagePreview');
                const placeholder = document.getElementById('productModalMainImagePlaceholder');

                if (preview && placeholder) {
                    if (mainImageUrl) {
                        preview.src = mainImageUrl;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    } else {
                        preview.src = '';
                        preview.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                    }
                }

                renderProductImageSlots(
                    document.getElementById('productModalGalleryImageMiniList'),
                    Array.isArray(imageUrls) ? imageUrls : [],
                    'productModalGalleryImageInput'
                );
            }

            function printProductLabelFromButton(button) {
                if (!button || !button.dataset.product) {
                    return;
                }

                try {
                    printProductLabel(JSON.parse(button.dataset.product));
                } catch (error) {
                    console.error('Không đọc được dữ liệu sản phẩm để in.', error);
                }
            }

            function printProductLabel(product) {
                window.currentProductPrintData = product || {};
                const modal = document.getElementById('productPrintLabelModal');

                if (!modal) {
                    printProductLabelSheet('roll_1');
                    return;
                }

                const quantityInput = document.getElementById('productPrintQuantity');
                if (quantityInput) {
                    quantityInput.value = 1;
                }

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeProductPrintLabelModal() {
                const modal = document.getElementById('productPrintLabelModal');

                if (!modal) {
                    return;
                }

                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function exportProductPrintSample() {
                const product = window.currentProductPrintData || {};
                const code = product.code || '---';
                const name = product.name || 'Hàng hóa';
                const rawPrice = Number(product.selling_price || 0);
                const priceType = document.getElementById('productPrintPriceType')?.value || 'price';
                const currencyType = document.getElementById('productPrintCurrencyType')?.value || 'vnd';
                const contentType = document.getElementById('productPrintContentType')?.value || 'code';
                const quantity = Math.max(1, Number(document.getElementById('productPrintQuantity')?.value || 1));
                const priceText = priceType === 'no_price' ? '' : (formatProductMoney(rawPrice) + (currencyType === 'vnd' ? ' VNĐ' : ''));

                const rows = [];
                for (let index = 1; index <= quantity; index++) {
                    rows.push({
                        stt: index,
                        code: code,
                        name: contentType === 'name_code' ? name : '',
                        price: priceText,
                        barcode: code
                    });
                }

                const htmlRows = rows.map(function (row) {
                    return `
                        <tr>
                            <td>${row.stt}</td>
                            <td>${escapeHtml(row.code)}</td>
                            <td>${escapeHtml(row.name)}</td>
                            <td>${escapeHtml(row.price)}</td>
                            <td>${escapeHtml(row.barcode)}</td>
                        </tr>
                    `;
                }).join('');

                const excelHtml = `
                    <html xmlns:o="urn:schemas-microsoft-com:office:office"
                        xmlns:x="urn:schemas-microsoft-com:office:excel"
                        xmlns="http://www.w3.org/TR/REC-html40">
                    <head>
                        <meta charset="utf-8">
                        <style>
                            table { border-collapse: collapse; font-family: Arial, sans-serif; }
                            th, td { border: 1px solid #999; padding: 6px 10px; mso-number-format:'\@'; }
                            th { background: #dff3ee; font-weight: bold; }
                        

    /* ===== Kiot image placeholders + quick category modal polish ===== */
    .kiot-default-image {
        width: 100%;
        height: 100%;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--app-primary-soft);
        overflow: hidden;
    }

    .kiot-default-mountain {
        width: 58%;
        height: 44%;
        background: var(--app-primary);
        clip-path: polygon(0 100%, 35% 36%, 55% 68%, 72% 48%, 100% 100%);
        position: relative;
        display: block;
    }

    .kiot-default-mountain::before {
        content: "";
        width: 9px;
        height: 9px;
        background: var(--app-primary-light);
        border-radius: 50%;
        position: absolute;
        top: -14px;
        left: 6px;
    }

    .kiot-detail-image .kiot-default-mountain::before {
        width: 18px;
        height: 18px;
        top: -25px;
        left: 12px;
    }

    .image-upload-box {
        background: #f8fafc !important;
        border: 1px dashed #cbd5e1 !important;
    }

    .kiot-upload-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #64748b;
        text-align: center;
    }

    .kiot-upload-placeholder button {
        height: 34px;
        padding: 0 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #0f172a;
        font-weight: 800;
        cursor: pointer;
    }

    .kiot-upload-placeholder small {
        max-width: 95px;
        line-height: 1.35;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .image-mini-placeholder,
    .image-mini-list > div {
        border: 1px dashed #cbd5e1 !important;
        border-radius: 8px !important;
        background: #f8fafc !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .kiot-mini-image-icon {
        width: 26px;
        height: 22px;
        border-radius: 4px;
        position: relative;
        overflow: hidden;
    }

    .kiot-mini-image-icon::before {
        content: "";
        position: absolute;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--app-primary-light);
        left: 4px;
        top: 2px;
    }

    .kiot-mini-image-icon span {
        position: absolute;
        left: 1px;
        right: 1px;
        bottom: 1px;
        height: 15px;
        background: var(--app-primary);
        clip-path: polygon(0 100%, 35% 45%, 53% 70%, 70% 40%, 100% 100%);
    }

    .image-mini-add {
        font-size: 26px !important;
        color: #0f172a !important;
        background: #fff !important;
    }

    .inline-create-link {
        border: 0;
        background: transparent;
        padding: 0;
        color: var(--app-primary);
        font-weight: 700;
        cursor: pointer;
    }

    </style>
                    </head>
                    <body>
                        <table>
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã hàng</th>
                                    <th>Tên hàng</th>
                                    <th>Giá bán</th>
                                    <th>Mã vạch</th>
                                </tr>
                            </thead>
                            <tbody>${htmlRows}</tbody>
                        </table>
                    </body>
                    </html>
                `;

                const blob = new Blob(['\ufeff' + excelHtml], {
                    type: 'application/vnd.ms-excel;charset=utf-8;'
                });

                const downloadUrl = URL.createObjectURL(blob);
                const link = document.createElement('a');
                const fileCode = String(code || 'tem-ma').replace(/[^a-zA-Z0-9_-]/g, '-');
                link.href = downloadUrl;
                link.download = 'TemMa_' + fileCode + '_' + new Date().toISOString().slice(0, 10) + '.xls';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(downloadUrl);

                if (typeof showProductToast === 'function') {
                    showProductToast('Đã xuất file Excel tem mã');
                }
            }

            function printProductLabelSheet(templateKey = 'roll_1') {
                const product = window.currentProductPrintData || {};
                const code = escapeHtml(product.code || '---');
                const name = escapeHtml(product.name || 'Hàng hóa');
                const rawPrice = Number(product.selling_price || 0);
                const price = formatProductMoney(rawPrice);
                const quantity = Math.max(1, Number(document.getElementById('productPrintQuantity')?.value || 1));
                const contentType = document.getElementById('productPrintContentType')?.value || 'code';
                const priceType = document.getElementById('productPrintPriceType')?.value || 'price';
                const currencyType = document.getElementById('productPrintCurrencyType')?.value || 'vnd';
                const shopNameType = document.getElementById('productPrintShopNameType')?.value || 'hide';

                const templateMap = {
                    roll_3: { labelClass: 'label-small', columns: 3, title: 'Mẫu giấy cuộn 3 nhãn' },
                    roll_2: { labelClass: 'label-medium', columns: 2, title: 'Mẫu giấy cuộn 2 nhãn' },
                    roll_1: { labelClass: 'label-large', columns: 1, title: 'Mẫu giấy cuộn 1 nhãn' },
                    a4_12: { labelClass: 'label-a4-12', columns: 3, title: 'Mẫu giấy 12 nhãn' },
                    a4_65: { labelClass: 'label-a4-65', columns: 5, title: 'Mẫu giấy 65 nhãn' },
                    jewelry: { labelClass: 'label-jewelry', columns: 1, title: 'Mẫu tem hàng trang sức' },
                };

                const template = templateMap[templateKey] || templateMap.roll_1;
                const printWindow = window.open('', '_blank', 'width=980,height=720');

                if (!printWindow) {
                    alert('Trình duyệt đang chặn popup in. Vui lòng cho phép popup.');
                    return;
                }

                const priceHtml = priceType === 'no_price'
                    ? ''
                    : `<div class="price">${price}${currencyType === 'vnd' ? ' VNĐ' : ''}</div>`;

                const shopHtml = shopNameType === 'show'
                    ? '<div class="shop-name">Apple Admin</div>'
                    : '';

                const nameHtml = contentType === 'name_code'
                    ? `<div class="name">${name}</div>`
                    : '';

                const labels = Array.from({ length: quantity }).map(function () {
                    return `
                        <div class="label ${template.labelClass}">
                            ${shopHtml}
                            ${nameHtml}
                            <div class="code">${code}</div>
                            <div class="barcode">||||||||||||||||</div>
                            ${priceHtml}
                        </div>
                    `;
                }).join('');

                printWindow.document.write(`
                    <!doctype html>
                    <html>
                    <head>
                        <meta charset="utf-8">
                        <title>In tem mã - ${template.title}</title>
                        <style>
                            * { box-sizing: border-box; }
                            body {
                                margin: 0;
                                padding: 18px;
                                background: #f8fafc;
                                font-family: Arial, sans-serif;
                                color: #111827;
                            }
                            .print-toolbar {
                                margin-bottom: 14px;
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                                gap: 12px;
                            }
                            .print-toolbar h1 {
                                margin: 0;
                                font-size: 18px;
                            }
                            .print-toolbar button {
                                height: 34px;
                                padding: 0 14px;
                                border: 0;
                                border-radius: 7px;
                                background: #0f9f8f;
                                color: #fff;
                                font-weight: 800;
                                cursor: pointer;
                            }
                            .sheet {
                                background: #fff;
                                padding: 14px;
                                display: grid;
                                grid-template-columns: repeat(${template.columns}, minmax(0, 1fr));
                                gap: 10px;
                                border: 1px solid #e5e7eb;
                            }
                            .label {
                                min-height: 72px;
                                border: 1px dashed #94a3b8;
                                border-radius: 5px;
                                padding: 8px 10px;
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                justify-content: center;
                                text-align: center;
                                overflow: hidden;
                            }
                            .label-small { min-height: 58px; }
                            .label-medium { min-height: 64px; }
                            .label-large { min-height: 88px; max-width: 340px; }
                            .label-a4-12 { min-height: 82px; }
                            .label-a4-65 { min-height: 48px; padding: 4px; }
                            .label-jewelry { min-height: 42px; max-width: 420px; flex-direction: row; gap: 8px; justify-content: space-between; }
                            .shop-name { font-size: 10px; font-weight: 700; margin-bottom: 2px; }
                            .name { max-width: 100%; font-size: 11px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                            .code { font-size: 13px; font-weight: 900; letter-spacing: .2px; }
                            .barcode { margin-top: 3px; font-size: 18px; line-height: 1; letter-spacing: 1px; }
                            .price { margin-top: 4px; font-size: 12px; font-weight: 900; }
                            .label-a4-65 .name,
                            .label-a4-65 .price,
                            .label-a4-65 .shop-name { font-size: 9px; }
                            .label-a4-65 .barcode { font-size: 13px; }
                            .label-a4-65 .code { font-size: 10px; }
                            @media print {
                                body { padding: 0; background: #fff; }
                                .print-toolbar { display: none; }
                                .sheet { border: 0; padding: 0; }
                                .label { break-inside: avoid; }
                            }
                        

            /* =========================================================
            FINAL UI FIX - Hàng hóa giống Kiot, không thanh kéo ngang
            ========================================================= */
            .kiot-product-page {
                width: min(1240px, calc(100vw - 40px)) !important;
                max-width: 1240px !important;
                margin: 0 auto !important;
                padding: 16px 0 34px !important;
                overflow-x: hidden !important;
            }

            .kiot-page-header {
                align-items: flex-end !important;
                margin-bottom: 12px !important;
            }

            .kiot-page-header h1 {
                font-size: 22px !important;
                line-height: 1.15 !important;
                margin: 0 !important;
            }

            .kiot-page-header p {
                font-size: 13px !important;
                margin: 4px 0 0 !important;
            }

            .kiot-actions {
                gap: 7px !important;
                flex-wrap: nowrap !important;
            }

            .kiot-btn-primary-outline,
            .kiot-btn-normal {
                height: 32px !important;
                padding: 0 13px !important;
                border-radius: 7px !important;
                font-size: 13px !important;
            }

            .kiot-icon-btn {
                display: none !important;
            }

            .kiot-page-layout {
                display: grid !important;
                grid-template-columns: 230px minmax(0, 1fr) !important;
                gap: 12px !important;
                align-items: start !important;
                width: 100% !important;
                max-width: 100% !important;
                overflow: visible !important;
            }

            .kiot-filter-panel {
                width: 230px !important;
                min-width: 230px !important;
                max-width: 230px !important;
                padding: 10px !important;
                border-radius: 8px !important;
            }

            .kiot-main-section {
                min-width: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                overflow: hidden !important;
            }

            .kiot-search-row {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) auto !important;
                gap: 10px !important;
                align-items: center !important;
                margin-bottom: 8px !important;
            }

            .kiot-search-box input {
                height: 31px !important;
                font-size: 13px !important;
            }

            .kiot-total-text {
                font-size: 13px !important;
            }

            .kiot-table-card {
                width: 100% !important;
                max-width: 100% !important;
                overflow: hidden !important;
                border-radius: 7px !important;
            }

            .kiot-table-wrap {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
                overflow-y: visible !important;
            }

            .kiot-table {
                width: 100% !important;
                min-width: 0 !important;
                max-width: 100% !important;
                table-layout: fixed !important;
                border-collapse: collapse !important;
                font-size: 12.5px !important;
            }

            .kiot-table col.col-check { width: 3.2%; }
            .kiot-table col.col-star { width: 3.2%; }
            .kiot-table col.col-code { width: 9%; }
            .kiot-table col.col-name { width: 27%; }
            .kiot-table col.col-price { width: 10%; }
            .kiot-table col.col-cost { width: 10%; }
            .kiot-table col.col-stock { width: 8%; }
            .kiot-table col.col-order { width: 8%; }
            .kiot-table col.col-created { width: 13%; }
            .kiot-table col.col-estimate { width: 8.6%; }

            .kiot-table th,
            .kiot-table td {
                padding: 6px 7px !important;
                height: 39px !important;
                font-size: 12.5px !important;
                line-height: 1.25 !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                vertical-align: middle !important;
            }

            .kiot-table th {
                white-space: nowrap !important;
                font-weight: 800 !important;
            }

            .kiot-table td {
                white-space: nowrap !important;
            }

            .kiot-table th:nth-child(4),
            .kiot-table td:nth-child(4) {
                white-space: normal !important;
            }

            .kiot-table th:nth-child(9),
            .kiot-table td:nth-child(9),
            .kiot-table th:nth-child(10),
            .kiot-table td:nth-child(10) {
                font-size: 12px !important;
            }

            .product-name-cell {
                min-width: 0 !important;
                gap: 8px !important;
                width: 100% !important;
            }

            .product-thumb {
                width: 32px !important;
                height: 32px !important;
                min-width: 32px !important;
                flex: 0 0 32px !important;
            }

            .product-name-cell > div:last-child {
                min-width: 0 !important;
                max-width: 100% !important;
                overflow: hidden !important;
            }

            .product-title {
                max-width: 100% !important;
                font-size: 13.5px !important;
                line-height: 1.22 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .product-sub {
                max-width: 100% !important;
                font-size: 12px !important;
                line-height: 1.2 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .code-col {
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                font-size: 12.5px !important;
            }

            .kiot-detail-box {
                width: 100% !important;
                max-width: 100% !important;
                overflow: hidden !important;
            }

            .kiot-detail-body {
                max-width: 100% !important;
                overflow: hidden !important;
            }

            .kiot-detail-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
                gap: 12px 18px !important;
            }

            .detail-item,
            .detail-supplier-box,
            .detail-note-box {
                min-width: 0 !important;
                overflow: hidden !important;
            }

            .kiot-detail-footer {
                width: 100% !important;
                max-width: 100% !important;
                left: 0 !important;
                right: 0 !important;
            }

            .kiot-pagination-row {
                width: 100% !important;
                max-width: 100% !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 12px !important;
                padding: 12px 0 !important;
                overflow: visible !important;
            }

            #productPaginationLinks,
            #productPaginationLinks nav,
            #productPaginationLinks .pagination {
                max-width: 100% !important;
            }

            #productPaginationLinks .pagination {
                display: flex !important;
                flex-wrap: nowrap !important;
                gap: 3px !important;
                margin: 0 !important;
            }

            #productPaginationLinks a,
            #productPaginationLinks span {
                min-width: 30px !important;
                height: 30px !important;
                padding: 0 8px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                font-size: 12px !important;
                border-radius: 6px !important;
            }

            @media (max-width: 1180px) {
                .kiot-product-page {
                    width: calc(100vw - 28px) !important;
                }

                .kiot-page-layout {
                    grid-template-columns: 215px minmax(0, 1fr) !important;
                }

                .kiot-filter-panel {
                    width: 215px !important;
                    min-width: 215px !important;
                    max-width: 215px !important;
                }

                .kiot-table col.col-name { width: 25%; }
                .kiot-table col.col-created { width: 12%; }
                .kiot-table col.col-estimate { width: 7.6%; }
                .kiot-table th,
                .kiot-table td { font-size: 12px !important; padding: 6px 5px !important; }
                .product-title { font-size: 13px !important; }
            }


    /* ===== Kiot image placeholders + quick category modal polish ===== */
    .kiot-default-image {
        width: 100%;
        height: 100%;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--app-primary-soft);
        overflow: hidden;
    }

    .kiot-default-mountain {
        width: 58%;
        height: 44%;
        background: var(--app-primary);
        clip-path: polygon(0 100%, 35% 36%, 55% 68%, 72% 48%, 100% 100%);
        position: relative;
        display: block;
    }

    .kiot-default-mountain::before {
        content: "";
        width: 9px;
        height: 9px;
        background: var(--app-primary-light);
        border-radius: 50%;
        position: absolute;
        top: -14px;
        left: 6px;
    }

    .kiot-detail-image .kiot-default-mountain::before {
        width: 18px;
        height: 18px;
        top: -25px;
        left: 12px;
    }

    .image-upload-box {
        background: #f8fafc !important;
        border: 1px dashed #cbd5e1 !important;
    }

    .kiot-upload-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #64748b;
        text-align: center;
    }

    .kiot-upload-placeholder button {
        height: 34px;
        padding: 0 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #0f172a;
        font-weight: 800;
        cursor: pointer;
    }

    .kiot-upload-placeholder small {
        max-width: 95px;
        line-height: 1.35;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .image-mini-placeholder,
    .image-mini-list > div {
        border: 1px dashed #cbd5e1 !important;
        border-radius: 8px !important;
        background: #f8fafc !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .kiot-mini-image-icon {
        width: 26px;
        height: 22px;
        border-radius: 4px;
        position: relative;
        overflow: hidden;
    }

    .kiot-mini-image-icon::before {
        content: "";
        position: absolute;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--app-primary-light);
        left: 4px;
        top: 2px;
    }

    .kiot-mini-image-icon span {
        position: absolute;
        left: 1px;
        right: 1px;
        bottom: 1px;
        height: 15px;
        background: var(--app-primary);
        clip-path: polygon(0 100%, 35% 45%, 53% 70%, 70% 40%, 100% 100%);
    }

    .image-mini-add {
        font-size: 26px !important;
        color: #0f172a !important;
        background: #fff !important;
    }

    .inline-create-link {
        border: 0;
        background: transparent;
        padding: 0;
        color: var(--app-primary);
        font-weight: 700;
        cursor: pointer;
    }

    </style>
                    </head>
                    <body>
                        <div class="print-toolbar">
                            <h1>${template.title}</h1>
                            <button onclick="window.print()">In</button>
                        </div>
                        <div class="sheet">${labels}</div>
                    </body>
                    </html>
                `);
                printWindow.document.close();
            }

            function closeProductEditModal() {
                const modal = document.getElementById('productEditModal');

                if (!modal) {
                    return;
                }

                clearProductAjaxMessages();

                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function setInputValue(id, value) {
                const element = document.getElementById(id);

                if (element) {
                    element.value = value ?? '';
                }
            }

            function setEditProductImage(imageUrl, imageUrls = []) {
                const preview = document.getElementById('editProductMainImagePreview');
                const placeholder = document.getElementById('editProductMainImagePlaceholder');
                const mainInput = document.getElementById('editProductMainImageInput');
                const galleryInput = document.getElementById('editProductGalleryImageInput');
                const miniList = document.getElementById('editProductGalleryImageMiniList');

                if (mainInput) {
                    mainInput.value = '';
                }

                if (galleryInput) {
                    galleryInput.value = '';
                }

                if (preview && placeholder) {
                    if (imageUrl) {
                        preview.src = imageUrl;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    } else {
                        preview.src = '';
                        preview.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                    }
                }

                productGalleryFileStore.edit = [];
                const galleryUrls = Array.isArray(imageUrls) ? imageUrls : [];
                renderProductImageSlots(miniList, galleryUrls, 'editProductGalleryImageInput');
            }


            document.querySelectorAll('[data-product-tab]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const tab = this.dataset.productTab;

                    document.querySelectorAll('[data-product-tab]').forEach(function (btn) {
                        btn.classList.remove('active');
                    });

                    document.querySelectorAll('.product-tab-panel').forEach(function (panel) {
                        panel.classList.remove('active');
                    });

                    this.classList.add('active');

                    if (tab === 'description') {
                        document.getElementById('productTabDescription')?.classList.add('active');
                    } else if (tab === 'warranty') {
                        document.getElementById('productTabWarranty')?.classList.add('active');
                    } else {
                        document.getElementById('productTabInfo')?.classList.add('active');
                    }
                });
            });

            document.querySelectorAll('[data-edit-product-tab]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const tab = this.dataset.editProductTab;

                    document.querySelectorAll('[data-edit-product-tab]').forEach(function (btn) {
                        btn.classList.remove('active');
                    });

                    document.querySelectorAll('.edit-product-tab-panel').forEach(function (panel) {
                        panel.classList.remove('active');
                    });

                    this.classList.add('active');

                    if (tab === 'description') {
                        document.getElementById('editProductTabDescription')?.classList.add('active');
                    } else if (tab === 'warranty') {
                        document.getElementById('editProductTabWarranty')?.classList.add('active');
                    } else {
                        document.getElementById('editProductTabInfo')?.classList.add('active');
                    }
                });
            });


            let productBrandTargetInputId = 'productBrandInput';

            

            let productCategoryQuickTargetFormId = 'productCreateForm';

            function openCategoryQuickModal(targetFormId = 'productCreateForm') {
                productCategoryQuickTargetFormId = targetFormId || 'productCreateForm';
                const modal = document.getElementById('categoryQuickModal');
                const input = document.getElementById('categoryQuickInput');

                if (!modal) {
                    return;
                }

                if (input) {
                    input.value = '';
                }

                modal.classList.remove('hidden');
                setTimeout(function () {
                    input?.focus();
                }, 50);
            }

            function closeCategoryQuickModal() {
                document.getElementById('categoryQuickModal')?.classList.add('hidden');
            }

            async function applyQuickCategory() {
        const input = document.getElementById('categoryQuickInput');
        const name = (input?.value || '').trim();

        if (!name) {
            input?.focus();
            return;
        }

        // Kiểm tra trùng trong tất cả select category_id trên trang
        const allSelects = document.querySelectorAll('select[name="category_id"]');
        let existingId = null;

        allSelects.forEach(function (select) {
            const found = Array.from(select.options).find(function (option) {
                return option.textContent.trim().toLowerCase() === name.toLowerCase() && option.value;
            });
            if (found) existingId = found.value;
        });

        if (existingId) {
            allSelects.forEach(function (select) { select.value = existingId; });
            closeCategoryQuickModal();
            showProductToast('Nhóm hàng đã tồn tại, đã chọn.');
            return;
        }

        // Disable nút Áp dụng, hiện loading
        const saveBtn = document.querySelector('#categoryQuickModal .brand-mini-save');
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerText = 'Đang lưu...';
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value
                || '';

            const response = await fetch("{{ route('admin.categories.quick-store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ name: name }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                alert(result.message || result.errors?.name?.[0] || 'Không tạo được nhóm hàng.');
                return;
            }

            // Append option thật (có ID thật) vào tất cả select trên trang
            const newId   = result.category.id;
            const newName = result.category.name;

            document.querySelectorAll('select[name="category_id"]').forEach(function (select) {
                const already = Array.from(select.options).find(o => o.value == newId);
                if (!already) {
                    const option = document.createElement('option');
                    option.value = newId;
                    option.textContent = newName;
                    select.appendChild(option);
                }
                select.value = newId;
            });

            closeCategoryQuickModal();
            showProductToast('✅ Đã tạo nhóm hàng: ' + newName);

        } catch (error) {
            console.error(error);
            alert('Lỗi kết nối. Vui lòng thử lại.');
        } finally {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Áp dụng';
            }
        }
    }

            function openBrandQuickModal(targetInputId = 'productBrandInput') {
                const modal = document.getElementById('brandQuickModal');
                const input = document.getElementById('brandQuickInput');
                const brandInput = document.getElementById(targetInputId);

                productBrandTargetInputId = targetInputId;

                if (!modal) {
                    return;
                }

                modal.classList.remove('hidden');

                if (input) {
                    input.value = brandInput ? brandInput.value : '';
                    setTimeout(function () {
                        input.focus();
                    }, 50);
                }
            }

            function closeBrandQuickModal() {
                const modal = document.getElementById('brandQuickModal');

                if (modal) {
                    modal.classList.add('hidden');
                }
            }

            function applyQuickBrand() {
                const input = document.getElementById('brandQuickInput');
                const brandInput = document.getElementById(productBrandTargetInputId || 'productBrandInput');

                if (!input || !brandInput) {
                    return;
                }

                const value = input.value.trim();

                if (!value) {
                    input.focus();
                    return;
                }

                if (brandInput.tagName === 'SELECT') {
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = value;
                    option.selected = true;
                    brandInput.appendChild(option);

                    const hiddenBrand = brandInput.id === 'editProductBrandInput'
                        ? document.getElementById('editProductBrandTextInput')
                        : document.getElementById('productBrandTextInput');

                    if (hiddenBrand) {
                        hiddenBrand.value = value;
                    }
                } else {
                    brandInput.value = value;
                }
                closeBrandQuickModal();
                brandInput.focus();
            }

            const productModalMainImageInput = document.getElementById('productModalMainImageInput');

            if (productModalMainImageInput) {
                productModalMainImageInput.addEventListener('change', function () {
                    renderProductSingleImagePreview(this, 'productModalMainImagePreview', 'productModalMainImagePlaceholder');
                });
            }

            const productModalGalleryImageInput = document.getElementById('productModalGalleryImageInput');

            const productGalleryFileStore = {
                create: [],
                edit: [],
            };

            if (productModalGalleryImageInput) {
                productModalGalleryImageInput.addEventListener('change', function () {
                    renderProductGalleryImagePreview(this, 'productModalGalleryImageMiniList', 'create');
                });
            }

            const editProductMainImageInput = document.getElementById('editProductMainImageInput');

            if (editProductMainImageInput) {
                editProductMainImageInput.addEventListener('change', function () {
                    renderProductSingleImagePreview(this, 'editProductMainImagePreview', 'editProductMainImagePlaceholder');
                });
            }

            const editProductGalleryImageInput = document.getElementById('editProductGalleryImageInput');

            if (editProductGalleryImageInput) {
                editProductGalleryImageInput.addEventListener('change', function () {
                    renderProductGalleryImagePreview(this, 'editProductGalleryImageMiniList', 'edit');
                });
            }


            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeBrandQuickModal();
                    closeProductCreateModal();
                    closeProductEditModal();
                }
            });

            @if ($errors->any() && !$errors->has('import_file'))
                window.addEventListener('load', function () {
                    openProductCreateModal();
                });
            @endif


            function toggleProductDetail(productId) {
                const detailRow = document.getElementById('product-detail-' + productId);
                const clickedRow = detailRow ? detailRow.previousElementSibling : null;

                if (!detailRow || !clickedRow) {
                    return;
                }

                const isOpening = detailRow.classList.contains('hidden');

                document.querySelectorAll('.kiot-product-detail-row').forEach(function (row) {
                    row.classList.add('hidden');
                });

                document.querySelectorAll('.kiot-product-row').forEach(function (row) {
                    row.classList.remove('active');
                });

               if (isOpening) {
                    detailRow.classList.remove('hidden');
                    clickedRow.classList.add('active');
                }
            }



            function formatProductEditor(editorId, command) {
                const editor = document.getElementById(editorId);

                if (!editor) {
                    return;
                }

                editor.focus();
                document.execCommand(command, false, null);
            }

            function setProductEditorValue(editorId, inputId, value) {
                const editor = document.getElementById(editorId);
                const input = document.getElementById(inputId);

                if (editor) {
                    editor.innerHTML = value || '';
                }

                if (input) {
                    input.value = value || '';
                }
            }

            function syncProductFormExtraData(form) {
                if (!form) {
                    return;
                }

                const createEditor = document.getElementById('createProductDescriptionEditor');
                const createInput = document.getElementById('createProductDescriptionInput');

                if (form.id === 'productCreateForm' && createEditor && createInput) {
                    createInput.value = createEditor.innerHTML.trim();
                }

                const editEditor = document.getElementById('editProductDescriptionEditor');
                const editInput = document.getElementById('editProductDescriptionInput');

                if (form.id === 'productEditForm' && editEditor && editInput) {
                    editInput.value = editEditor.innerHTML.trim();
                }

                syncProductAttributes('createProductAttributes', 'createProductAttributesJson');
                syncProductAttributes('editProductAttributes', 'editProductAttributesJson');
            }

            function addProductAttributeRow(listId, name = '', value = '') {
                const list = document.getElementById(listId);

                if (!list) {
                    return;
                }

                const row = document.createElement('div');
                row.className = 'attribute-row';

                row.innerHTML = `
                    <select class="attribute-name">
                        <option value="">Chọn thuộc tính</option>
                        <option value="Màu sắc">Màu sắc</option>
                        <option value="RAM">RAM</option>
                        <option value="SSD">SSD</option>
                        <option value="CPU">CPU</option>
                        <option value="Màn hình">Màn hình</option>
                    </select>
                    <input type="text" class="attribute-value" placeholder="Nhập giá trị">
                    <button type="button" onclick="removeProductAttributeRow(this)">×</button>
                `;

                list.appendChild(row);

                row.querySelector('.attribute-name').value = name || '';
                row.querySelector('.attribute-value').value = value || '';
            }

            function removeProductAttributeRow(button) {
                const row = button.closest('.attribute-row');

                if (!row) {
                    return;
                }

                const list = row.parentElement;

                if (list && list.querySelectorAll('.attribute-row').length > 1) {
                    row.remove();
                } else {
                    row.querySelector('.attribute-name').value = '';
                    row.querySelector('.attribute-value').value = '';
                }
            }

            function syncProductAttributes(listId, inputId) {
                const list = document.getElementById(listId);
                const input = document.getElementById(inputId);

                if (!list || !input) {
                    return;
                }

                const attributes = Array.from(list.querySelectorAll('.attribute-row')).map(function (row) {
                    return {
                        name: row.querySelector('.attribute-name')?.value || '',
                        value: row.querySelector('.attribute-value')?.value || ''
                    };
                }).filter(function (item) {
                    return item.name || item.value;
                });

                input.value = JSON.stringify(attributes);
            }

            function setProductAttributes(listId, attributes) {
                const list = document.getElementById(listId);

                if (!list) {
                    return;
                }

                list.innerHTML = '';

                if (!Array.isArray(attributes) || attributes.length === 0) {
                    addProductAttributeRow(listId);
                    return;
                }

                attributes.forEach(function (item) {
                    addProductAttributeRow(listId, item.name || '', item.value || '');
                });
            }

            function renderProductImageSlots(miniList, sources = [], inputId = '') {
                if (!miniList) {
                    return;
                }

                miniList.innerHTML = '';

                const addButton = document.createElement('button');
                addButton.type = 'button';
                addButton.className = 'image-mini-add';
                addButton.textContent = '+';
                addButton.addEventListener('click', function () {
                    if (inputId) {
                        document.getElementById(inputId)?.click();
                    }
                });
                miniList.appendChild(addButton);

                sources.slice(0, 3).forEach(function (source) {
                    const item = document.createElement('div');
                    const img = document.createElement('img');

                    img.src = source;
                    img.alt = 'Ảnh phụ sản phẩm';

                    item.appendChild(img);
                    miniList.appendChild(item);
                });

                const emptyCount = Math.max(0, 3 - Math.min(sources.length, 3));

                for (let i = 0; i < emptyCount; i++) {
                    const placeholder = document.createElement('div');
                    placeholder.className = 'image-mini-placeholder';
                    placeholder.innerHTML = '<div class="kiot-mini-image-icon"><span></span></div>';
                    miniList.appendChild(placeholder);
                }
            }

            function renderProductSingleImagePreview(input, previewId, placeholderId) {
                const file = input.files && input.files[0] ? input.files[0] : null;
                const preview = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);

                if (!file || !preview || !placeholder) {
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }

            function syncProductGalleryInput(input, files) {
                if (!input || typeof DataTransfer === 'undefined') {
                    return;
                }

                const dataTransfer = new DataTransfer();

                files.slice(0, 3).forEach(function (file) {
                    dataTransfer.items.add(file);
                });

                input.files = dataTransfer.files;
            }

            function renderProductGalleryImagePreview(input, miniListId, mode = 'create') {
                const selectedFiles = Array.from(input.files || []);
                const miniList = document.getElementById(miniListId);

                if (!miniList) {
                    return;
                }

                const storeKey = mode === 'edit' ? 'edit' : 'create';
                const currentFiles = productGalleryFileStore[storeKey] || [];
                const remainSlot = Math.max(0, 3 - currentFiles.length);
                const nextFiles = currentFiles.concat(selectedFiles.slice(0, remainSlot)).slice(0, 3);

                productGalleryFileStore[storeKey] = nextFiles;
                syncProductGalleryInput(input, nextFiles);

                const sources = nextFiles.map(function (file) {
                    return URL.createObjectURL(file);
                });

                renderProductImageSlots(miniList, sources, input.id || '');
            }

            const productCreateForm = document.getElementById('productCreateForm');

            if (productCreateForm) {
                productCreateForm.addEventListener('submit', async function (event) {
                    event.preventDefault();

                    const form = this;
                    const submitter = event.submitter;
                    const saveAction = submitter ? submitter.value : 'save';
                    syncProductFormExtraData(form);
                    const formData = new FormData(form);

                    if (submitter && submitter.name) {
                        formData.set(submitter.name, submitter.value);
                    }

                    clearProductAjaxMessages();

                    const submitButtons = form.querySelectorAll('button[type="submit"]');

                    submitButtons.forEach(function (button) {
                        button.disabled = true;
                        button.dataset.originalText = button.innerText;
                        button.innerText = 'Đang lưu...';
                    });

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            showProductAjaxError(result);
                            return;
                        }

                        appendAjaxProductToTable(result.product);
                        increaseProductTotalCount();
                        showProductAjaxSuccess(result.message || 'Tạo hàng hóa thành công.');
                        showProductToast(result.message || 'Hàng hóa đã được tạo thành công');

                        if (saveAction === 'continue') {
                            resetProductCreateForm(form);
                        } else {
                            setTimeout(function () {
                                closeProductCreateModal();
                                resetProductCreateForm(form);
                            }, 450);
                        }
                    } catch (error) {
                        showProductAjaxError({
                            message: 'Không gửi được dữ liệu. Vui lòng thử lại.'
                        });
                    } finally {
                        submitButtons.forEach(function (button) {
                            button.disabled = false;
                            button.innerText = button.dataset.originalText || 'Lưu';
                        });
                    }
                });
            }

            const productEditForm = document.getElementById('productEditForm');

            if (productEditForm) {
                productEditForm.addEventListener('submit', async function (event) {
                    event.preventDefault();

                    const form = this;
                    syncProductFormExtraData(form);
                    const formData = new FormData(form);

                    clearProductAjaxMessages();

                    const submitButtons = form.querySelectorAll('button[type="submit"]');

                    submitButtons.forEach(function (button) {
                        button.disabled = true;
                        button.dataset.originalText = button.innerText;
                        button.innerText = 'Đang lưu...';
                    });

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            showProductAjaxError(result);
                            return;
                        }

                        updateAjaxProductInTable(result.product);
                        showProductAjaxSuccess(result.message || 'Cập nhật hàng hóa thành công.');

                        setTimeout(function () {
                            closeProductEditModal();
                        }, 450);
                    } catch (error) {
                        showProductAjaxError({
                            message: 'Không gửi được dữ liệu. Vui lòng thử lại.'
                        });
                    } finally {
                        submitButtons.forEach(function (button) {
                            button.disabled = false;
                            button.innerText = button.dataset.originalText || 'Lưu';
                        });
                    }
                });
            }

            function clearProductAjaxMessages() {
                const boxes = [
                    document.getElementById('productAjaxSuccess'),
                    document.getElementById('productAjaxError'),
                    document.getElementById('editProductAjaxSuccess'),
                    document.getElementById('editProductAjaxError')
                ];

                boxes.forEach(function (box) {
                    if (box) {
                        box.classList.add('hidden');
                        box.innerHTML = '';
                    }
                });
            }

            function showProductToast(message) {
                let toast = document.getElementById('productToastMessage');

                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'productToastMessage';
                    toast.style.position = 'fixed';
                    toast.style.right = '18px';
                    toast.style.bottom = '18px';
                    toast.style.zIndex = '99999';
                    toast.style.background = '#ecfdf5';
                    toast.style.color = '#047857';
                    toast.style.border = '1px solid #86efac';
                    toast.style.borderRadius = '8px';
                    toast.style.padding = '12px 16px';
                    toast.style.boxShadow = '0 12px 30px rgba(15, 23, 42, .18)';
                    toast.style.fontWeight = '700';
                    document.body.appendChild(toast);
                }

                toast.innerHTML = '✅ ' + escapeHtml(message || 'Thao tác thành công');
                toast.style.display = 'block';

                clearTimeout(window.productToastTimer);
                window.productToastTimer = setTimeout(function () {
                    toast.style.display = 'none';
                }, 2600);
            }

            function showProductAjaxSuccess(message) {
                const editModal = document.getElementById('productEditModal');
                const isEditOpen = editModal && !editModal.classList.contains('hidden');
                const successBox = document.getElementById(isEditOpen ? 'editProductAjaxSuccess' : 'productAjaxSuccess');

                if (!successBox) {
                    return;
                }

                successBox.innerText = message;
                successBox.classList.remove('hidden');
            }

            function showProductAjaxError(result) {
                const editModal = document.getElementById('productEditModal');
                const isEditOpen = editModal && !editModal.classList.contains('hidden');
                const errorBox = document.getElementById(isEditOpen ? 'editProductAjaxError' : 'productAjaxError');

                if (!errorBox) {
                    return;
                }

                let html = '<strong>Có lỗi xảy ra:</strong>';

                if (result && result.errors) {
                    html += '<ul>';

                    Object.keys(result.errors).forEach(function (field) {
                        result.errors[field].forEach(function (message) {
                            html += '<li>' + escapeHtml(message) + '</li>';
                        });
                    });

                    html += '</ul>';
                } else {
                    html += '<div style="margin-top: 6px;">' + escapeHtml(result?.message || 'Không thể lưu hàng hóa.') + '</div>';
                }

                errorBox.innerHTML = html;
                errorBox.classList.remove('hidden');
            }

            function appendAjaxProductToTable(product) {
                const tbody = document.getElementById('productTableBody');

                if (!tbody || !product) {
                    return;
                }

                const emptyRow = tbody.querySelector('.empty-state')?.closest('tr');

                if (emptyRow) {
                    emptyRow.remove();
                }

                const summaryRow = tbody.querySelector('.kiot-summary-row');

                if (!summaryRow) {
                    tbody.insertAdjacentHTML('afterbegin', buildProductSummaryRow(product.stock_quantity || 0));
                } else {
                    const stockCell = summaryRow.querySelector('td:nth-child(7)');

                    if (stockCell) {
                        const currentStock = Number(String(stockCell.innerText || '0').replaceAll('.', '').replaceAll(',', '')) || 0;
                        stockCell.innerText = currentStock + Number(product.stock_quantity || 0);
                    }
                }

                const insertTarget = tbody.querySelector('.kiot-summary-row');

                if (insertTarget) {
                    insertTarget.insertAdjacentHTML('afterend', buildProductRows(product));
                } else {
                    tbody.insertAdjacentHTML('afterbegin', buildProductRows(product));
                }
            }

            function updateAjaxProductInTable(product) {
                const tbody = document.getElementById('productTableBody');

                if (!tbody || !product || !product.id) {
                    return;
                }

                const detailRow = document.getElementById('product-detail-' + product.id);
                const mainRow = detailRow ? detailRow.previousElementSibling : null;
                const html = buildProductRows(product);

                if (mainRow && detailRow) {
                    mainRow.insertAdjacentHTML('beforebegin', html);
                    mainRow.remove();
                    detailRow.remove();
                    return;
                }

                const oldButton = document.querySelector('[data-product*="\\\"id\\\":' + product.id + '"]');

                if (oldButton) {
                    const oldDetailRow = oldButton.closest('tr');
                    const oldMainRow = oldDetailRow ? oldDetailRow.previousElementSibling : null;

                    if (oldMainRow && oldDetailRow) {
                        oldMainRow.insertAdjacentHTML('beforebegin', html);
                        oldMainRow.remove();
                        oldDetailRow.remove();
                        return;
                    }
                }

                appendAjaxProductToTable(product);
            }

            function buildProductSummaryRow(stockQuantity) {
                return `
                    <tr class="kiot-summary-row">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-center font-bold">${escapeHtml(stockQuantity ?? 0)}</td>
                        <td class="text-center font-bold">0</td>
                        <td class="text-center">---</td>
                        <td class="text-center">---</td>
                    </tr>
                `;
            }

            function productPayloadForEdit(product) {
                const updateUrl = product.update_url
                    || (product.edit_url ? String(product.edit_url).replace(/\/edit$/, '') : '')
                    || (product.id ? `/admin/products/${product.id}` : '');

                return {
                    id: product.id,
                    update_url: updateUrl,
                    edit_url: product.edit_url || '',
                    delete_url: product.delete_url || '',
                    code: product.code || '',
                    name: product.name || '',
                    category_id: product.category_id || '',
                    category_name: product.category_name || 'Chưa phân nhóm',
                    brand_id: product.brand_id || '',
                    brand_name: product.brand_name || product.brand || 'Chưa có',
                    supplier_id: product.supplier_id || '',
                    supplier_name: product.supplier_name || '',
                    location: product.location || '',
                    product_type: product.product_type || 'product',
                    has_warranty: product.has_warranty === true || product.has_warranty === 1 || product.has_warranty === '1',
                    is_direct_sale: product.is_direct_sale !== false && product.is_direct_sale !== 0 && product.is_direct_sale !== '0',
                    is_channel_linked: product.is_channel_linked === true || product.is_channel_linked === 1 || product.is_channel_linked === '1',
                    import_price: product.import_price ?? 0,
                    selling_price: product.selling_price ?? 0,
                    stock_quantity: product.stock_quantity ?? 0,
                    unit: product.unit || 'cái',
                    description: product.description || '',
                    product_attributes: product.product_attributes || [],
                    status: product.status ?? true,
                    image: product.image || '',
                    image_paths: product.image_paths || [],
                    image_url: product.image_url || '',
                    image_urls: product.image_urls || []
                };
            }

            function buildProductRows(product) {
                const imageHtml = product.image_url
                    ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}">`
                    : '<div class="kiot-default-image kiot-default-image-green"><span class="kiot-default-mountain"></span></div>';

                const description = product.description
                    ? String(product.description).replaceAll('\\n', '<br>')
                    : 'Chưa có mô tả sản phẩm.';

                return `
                    <tr class="kiot-product-row" onclick="toggleProductDetail(${escapeHtml(product.id)})">
                        <td class="text-center">
                           <input type="checkbox" class="product-checkbox" value="${escapeHtml(product.id)}" onclick="event.stopPropagation()">
                        </td>

                        <td class="text-center star">☆</td>

                        <td class="code-col">
                            ${escapeHtml(product.code || '---')}
                        </td>

                        <td>
                            <div class="product-name-cell">
                                <div class="product-thumb">
                                    ${imageHtml}
                                </div>

                                <div>
                                    <div class="product-title">${escapeHtml(product.name || '')}</div>
                                    <div class="product-sub">${escapeHtml(product.category_name || 'Chưa phân nhóm')}</div>
                                </div>
                            </div>
                        </td>

                        <td class="text-right">${formatProductMoney(product.selling_price)}</td>
                        <td class="text-right">${formatProductMoney(product.import_price)}</td>
                        <td class="text-center">${escapeHtml(product.stock_quantity ?? 0)}</td>
                        <td class="text-center">0</td>
                        <td class="text-center">${escapeHtml(product.created_at || '---')}</td>
                        <td class="text-center">---</td>
                    </tr>

                    <tr id="product-detail-${escapeHtml(product.id)}" class="kiot-product-detail-row hidden">
                        <td colspan="10">
                            <div class="kiot-detail-box">
                                <div class="kiot-detail-tabs">
                                    <button class="active" type="button" data-detail-tab="${escapeHtml(product.id)}:info" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'info')">Thông tin</button>
                                    <button type="button" data-detail-tab="${escapeHtml(product.id)}:description" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'description')">Mô tả, ghi chú</button>
                                    <button type="button" data-detail-tab="${escapeHtml(product.id)}:card" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'card')">Thẻ kho</button>
                                    <button type="button" data-detail-tab="${escapeHtml(product.id)}:stock" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'stock')">Tồn kho</button>
                                </div>

                                <div class="kiot-detail-body kiot-detail-panel active" data-detail-panel="${escapeHtml(product.id)}:info">
                                    <div class="kiot-detail-head">
                                        <div class="kiot-detail-image">
                                            ${imageHtml}
                                        </div>

                                        <div>
                                            <h2>${escapeHtml(product.name || '')}</h2>

                                            <p>
                                                Nhóm hàng:
                                                <strong>${escapeHtml(product.category_name || 'Chưa phân nhóm')}</strong>
                                            </p>

                                            <div class="detail-tags">
                                                <span>Hàng hóa thường</span>
                                                <span>Bán trực tiếp</span>
                                                <span class="orange">Không tích điểm</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="kiot-detail-grid">
                                        <div class="detail-item">
                                            <label>Mã hàng</label>
                                            <strong>${escapeHtml(product.code || '---')}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Mã vạch</label>
                                            <strong>---</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Tồn kho</label>
                                            <strong>${escapeHtml(product.stock_quantity ?? 0)}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Định mức tồn</label>
                                            <strong>0 - 10</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Giá vốn</label>
                                            <strong>${formatProductMoney(product.import_price)}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Giá bán</label>
                                            <strong>${formatProductMoney(product.selling_price)}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Thương hiệu</label>
                                            <strong>${escapeHtml(product.brand_name || product.brand || 'Chưa có')}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Vị trí</label>
                                            <strong>Chưa có</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Trọng lượng</label>
                                            <strong>Chưa có</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Đơn vị tính</label>
                                            <strong>${escapeHtml(product.unit || 'cái')}</strong>
                                        </div>
                                    </div>

                                    <div class="detail-supplier-box">
                                        <label>Nhà cung cấp</label>
                                        <p>Chưa có dữ liệu nhà cung cấp cho sản phẩm này.</p>
                                    </div>

                                    <div class="detail-note-box">
                                        <label>Mô tả / ghi chú</label>
                                        <p>${description}</p>
                                    </div>
                                </div>

                                
                                <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="${escapeHtml(product.id)}:description">
                                    <div class="kiot-description-grid">
                                        <div class="kiot-description-box">
                                            <strong>Mô tả</strong>
                                            <p>${description || 'Chưa có mô tả'}</p>
                                        </div>
                                        <div class="kiot-description-box">
                                            <strong>Ghi chú đặt hàng</strong>
                                            <p>Chưa có ghi chú</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="${escapeHtml(product.id)}:card">
                                    <div class="kiot-card-table">
                                        <div class="kiot-card-head">
                                            <span>Chứng từ</span>
                                            <span>Thời gian</span>
                                            <span>Loại giao dịch</span>
                                            <span>Đối tác</span>
                                            <span>Giá GD</span>
                                            <span>Giá vốn</span>
                                            <span>Số lượng</span>
                                            <span>Tồn cuối</span>
                                        </div>
                                        <div class="kiot-card-empty">
                                            <div class="kiot-empty-icon"><span></span></div>
                                            <strong>Không có kết quả phù hợp</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="${escapeHtml(product.id)}:stock">
                                    <div class="kiot-stock-table">
                                        <div class="kiot-stock-head">
                                            <span>Chi nhánh</span>
                                            <span>Tồn kho</span>
                                            <span>KH đặt</span>
                                            <span>Dự kiến hết hàng</span>
                                            <span>Trạng thái</span>
                                        </div>
                                        <div class="kiot-stock-row">
                                            <span>Chi nhánh trung tâm</span>
                                            <span>${escapeHtml(product.stock_quantity ?? 0)}</span>
                                            <span>0</span>
                                            <span>---</span>
                                            <span><b>Đang kinh doanh</b></span>
                                        </div>
                                    </div>
                                </div>

    <div class="kiot-detail-footer">
                                    <div class="footer-left">
                                        <form id="delete-product-detail-${escapeHtml(product.id)}"
                                            action="${escapeHtml(product.delete_url || '#')}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                    onclick="openDeleteModal('delete-product-detail-${escapeHtml(product.id)}', 'Sản phẩm: ${escapeHtml(product.name || '')}')"
                                                    class="footer-delete">
                                                🗑 Xóa
                                            </button>
                                        </form>

                                        <button type="button"
                                                class="footer-copy"
                                                data-product="${escapeHtml(JSON.stringify(productPayloadForEdit(product)))}"
                                                onclick="event.stopPropagation(); openProductCopyModalFromButton(this)">
                                            📋 Sao chép
                                        </button>
                                    </div>

                                    <div class="footer-right">
                                        <button type="button"
                                                class="detail-edit-btn"
                                                data-product="${escapeHtml(JSON.stringify(productPayloadForEdit(product)))}"
                                                onclick="event.stopPropagation(); openProductEditModalFromButton(this)">
                                            ✎ Chỉnh sửa
                                        </button>

                                        <button type="button"
                                                class="detail-print-btn"
                                                data-product="${escapeHtml(JSON.stringify(productPayloadForEdit(product)))}"
                                                onclick="event.stopPropagation(); printProductLabelFromButton(this)">
                                            🖨 In tem mã
                                        </button>

                                        <button type="button" class="detail-more-btn">
                                            ⋯
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            }

            function resetProductCreateForm(form) {
                form.reset();
                form.querySelectorAll('.js-copied-product-image').forEach(function (input) {
                    input.remove();
                });
                setProductEditorValue('createProductDescriptionEditor', 'createProductDescriptionInput', '');
                setProductAttributes('createProductAttributes', []);
                const preview = document.getElementById('productModalMainImagePreview');
                const placeholder = document.getElementById('productModalMainImagePlaceholder');

                if (preview) {
                    preview.src = '';
                    preview.classList.add('hidden');
                }

                if (placeholder) {
                    placeholder.classList.remove('hidden');
                }

                productGalleryFileStore.create = [];

                const galleryInput = document.getElementById('productModalGalleryImageInput');
                if (galleryInput) {
                    galleryInput.value = '';
                }

                renderProductImageSlots(
                    document.getElementById('productModalGalleryImageMiniList'),
                    [],
                    'productModalGalleryImageInput'
                );

                const infoTab = document.querySelector('[data-product-tab="info"]');

                if (infoTab) {
                    infoTab.click();
                }

                clearProductAjaxMessages();
            }

            function increaseProductTotalCount() {
                const totalElement = document.getElementById('productTotalCount');

                if (!totalElement) {
                    return;
                }

                const current = Number(totalElement.innerText) || 0;
                totalElement.innerText = current + 1;
            }

            function formatProductMoney(value) {
                const numberValue = Number(value || 0);

                return new Intl.NumberFormat('vi-VN').format(numberValue);
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }


            const productImportInput = document.getElementById('productImportInput');

            if (productImportInput) {
                productImportInput.addEventListener('change', function () {
                    if (this.files.length > 0) {
                        document.getElementById('productImportForm').submit();
                    }
                });
            }
        </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('productFilterForm');
        const tableBody = document.getElementById('productTableBody');
        const totalCount = document.getElementById('productTotalCount');
        const keywordInput = document.getElementById('productKeywordInput');
        const paginationLinks = document.getElementById('productPaginationLinks');

        if (!filterForm || !tableBody) {
            return;
        }

        function buildProductFilterUrl(keepPage = false) {
            const params = new URLSearchParams();

            // Lấy các input/select/textarea thuộc form filter.
            // KHÔNG lấy button submit, vì nhóm pill Có/Không/Tất cả có 3 button cùng name,
            // nếu lấy hết sẽ luôn bị dính value cuối cùng như has_warranty=0.
            document.querySelectorAll('[form="productFilterForm"]').forEach(function (element) {
                if (!element.name) return;
                if (element.tagName === 'BUTTON') return;
                if (element.type === 'submit' || element.type === 'button') return;

                if (element.type === 'radio' && !element.checked) return;
                if (element.type === 'checkbox' && !element.checked) return;
                if (element.type === 'hidden' && element.value === '') return;

                if (element.value !== '') {
                    params.set(element.name, element.value);
                }
            });

            // Lấy đúng button đang active của các bộ lọc dạng pill.
            ['has_warranty', 'is_direct_sale', 'is_channel_linked'].forEach(function (key) {
                const activeButton = document.querySelector('.kiot-pill-group button[name="' + key + '"].active');

                if (!activeButton || activeButton.value === '') {
                    params.delete(key);
                    return;
                }

                params.set(key, activeButton.value);
            });
// Ngày tạo chỉ áp dụng khi chọn "Tùy chỉnh"
            const createdCustom = document.querySelector('input[name="created_time"][value="custom"]');
            if (!createdCustom || !createdCustom.checked) {
                params.delete('created_from');
                params.delete('created_to');
                params.delete('created_time');
            }

            // Khi đổi bộ lọc/tìm kiếm thì luôn quay về trang 1.
            if (!keepPage) {
                params.delete('page');
            }

            return filterForm.action + (params.toString() ? '?' + params.toString() : '');
        }

        async function loadProductsByAjax(url = null, keepPage = false) {
        const requestUrl = url || buildProductFilterUrl(keepPage);
        const currentScrollY = window.scrollY;

        tableBody.style.opacity = '0.55';

        try {
            const response = await fetch(requestUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error('Không tải được dữ liệu hàng hóa.');
            }

            renderProductFilterResult(result);

            renderProductPagination(result.pagination || null);

            window.history.replaceState({}, '', requestUrl);

            requestAnimationFrame(function () {
                window.scrollTo({
                    top: currentScrollY,
                    left: 0,
                    behavior: 'instant'
                });
            });
        } catch (error) {
            console.error(error);
            alert('Không lọc được dữ liệu. Kiểm tra lại Controller hoặc Console.');
        } finally {
            tableBody.style.opacity = '1';
        }
    }

        function renderProductFilterResult(result) {
            const products = result.products || [];

            if (totalCount) {
                totalCount.innerText = result.total || 0;
            }

            if (!products.length) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <div>💻</div>
                                <h3>Không tìm thấy hàng hóa</h3>
                                <p>Thử đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            let html = '';

            if (typeof buildProductSummaryRow === 'function') {
                html += buildProductSummaryRow(result.stock_total || 0);
            }

            products.forEach(function (product) {
                if (typeof buildProductRows === 'function') {
                    html += buildProductRows(product);
                }
            });

            tableBody.innerHTML = html;
        }


        function renderProductPagination(pagination) {
            if (!paginationLinks) return;

            if (!pagination || Number(pagination.last_page || 1) <= 1) {
                paginationLinks.innerHTML = '';
                return;
            }

            const currentPage = Number(pagination.current_page || 1);
            const lastPage = Number(pagination.last_page || 1);

            const pageUrl = function (page) {
                const url = new URL(buildProductFilterUrl(true), window.location.origin);
                url.searchParams.set('page', page);
                return url.pathname + url.search;
            };

            const pages = [];
            const addPage = function (page) {
                if (page >= 1 && page <= lastPage && !pages.includes(page)) {
                    pages.push(page);
                }
            };

            addPage(1);
            addPage(currentPage - 1);
            addPage(currentPage);
            addPage(currentPage + 1);
            addPage(lastPage);
            pages.sort(function (a, b) { return a - b; });

            let html = '<nav class="kiot-ajax-pagination"><ul class="pagination">';

            html += `<li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
                <a class="page-link js-product-page-link" href="${currentPage <= 1 ? '#' : pageUrl(currentPage - 1)}">‹</a>
            </li>`;

            let previousPage = 0;
            pages.forEach(function (page) {
                if (previousPage && page - previousPage > 1) {
                    html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
                }

                html += `<li class="page-item ${page === currentPage ? 'active' : ''}">
                    <a class="page-link js-product-page-link" href="${pageUrl(page)}">${page}</a>
                </li>`;

                previousPage = page;
            });

            html += `<li class="page-item ${currentPage >= lastPage ? 'disabled' : ''}">
                <a class="page-link js-product-page-link" href="${currentPage >= lastPage ? '#' : pageUrl(currentPage + 1)}">›</a>
            </li>`;

            html += '</ul></nav>';
            paginationLinks.innerHTML = html;
        }

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            loadProductsByAjax();
        });

       document.querySelectorAll('.js-product-filter-submit').forEach(function (element) {
            element.addEventListener('change', function () {
                loadProductsByAjax();
            });
        });

        // Hiện/ẩn ô ngày "Thời gian tạo"
        document.querySelectorAll('input[name="created_time"]').forEach(function (r) {
            r.addEventListener('change', function () {
                const box = document.getElementById('createdTimeCustom');
                if (box) box.style.display = this.value === 'custom' ? 'grid' : 'none';
            });
        });

        document.querySelectorAll('.kiot-pill-group button[form="productFilterForm"]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                const name = this.name;
                const value = this.value;

                document.querySelectorAll('.kiot-pill-group button[name="' + name + '"]').forEach(function (btn) {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                // Không tạo hidden input cho pill nữa.
                // buildProductFilterUrl() sẽ tự lấy đúng button đang active.
                loadProductsByAjax();
            });
        });

        if (keywordInput) {
            let typingTimer = null;

            keywordInput.addEventListener('input', function () {
                clearTimeout(typingTimer);

                typingTimer = setTimeout(function () {
                    loadProductsByAjax();
                }, 400);
            });

            keywordInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    loadProductsByAjax();
                }
            });
        }

        document.addEventListener('click', function (event) {
            const link = event.target.closest('.js-product-page-link, #productPaginationLinks a');

            if (!link || link.getAttribute('href') === '#') {
                return;
            }

            event.preventDefault();
            loadProductsByAjax(link.href, true);
        });

    });

            function switchProductDetailTab(productId, tabName) {
                const key = String(productId) + ':' + String(tabName);
                const detailRow = document.getElementById('product-detail-' + productId);

                if (!detailRow) {
                    return;
                }

                detailRow.querySelectorAll('[data-detail-tab]').forEach(function (button) {
                    button.classList.toggle('active', button.getAttribute('data-detail-tab') === key);
                });

                detailRow.querySelectorAll('[data-detail-panel]').forEach(function (panel) {
                    const isActive = panel.getAttribute('data-detail-panel') === key;
                    panel.classList.toggle('hidden', !isActive);
                    panel.classList.toggle('active', isActive);
                });
            }

    </script>

<script>
        function productGetChecks() {
            return Array.prototype.slice.call(document.querySelectorAll('input.product-checkbox'));
        }
        function productUpdateBulkBar() {
            const checks = productGetChecks();
            const selected = checks.filter(function (c) { return c.checked; });
            const bar = document.getElementById('productBulkBar');
            const count = document.getElementById('productSelectedCount');
            if (count) count.textContent = selected.length;
            if (bar) bar.style.display = selected.length ? 'flex' : 'none';
            const all = document.getElementById('selectAllProducts');
            if (all) all.checked = checks.length > 0 && selected.length === checks.length;
        }
        function productToggleAll(cb) {
            productGetChecks().forEach(function (c) { c.checked = cb.checked; });
            productUpdateBulkBar();
        }
        document.addEventListener('change', function (e) {
            if (e.target && e.target.matches && e.target.matches('input.product-checkbox')) {
                productUpdateBulkBar();
            }
        });
        async function productBulkDelete() {
            const ids = productGetChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            const ok = await appConfirm('Xóa ' + ids.length + ' hàng hóa đã chọn? Hành động này không thể hoàn tác.', { title: 'Xóa hàng hóa', okText: 'Xóa', cancelText: 'Bỏ qua' });
            if (!ok) return;
            try {
                const res = await fetch('{{ route("admin.products.bulk-destroy") }}', {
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
                    if (typeof showProductToast === 'function') showProductToast(result.message || 'Không thể xóa hàng hóa.');
                    return;
                }
                if (typeof showProductToast === 'function') showProductToast(result.message || 'Đã xóa hàng hóa.');
                const all = document.getElementById('selectAllProducts');
                if (all) all.checked = false;
                if (typeof loadProductsByAjax === 'function') { await loadProductsByAjax(); }
                productUpdateBulkBar();
            } catch (e) {
                if (typeof showProductToast === 'function') showProductToast('Có lỗi khi xóa.');
            }
        }
    </script>
@endsection


