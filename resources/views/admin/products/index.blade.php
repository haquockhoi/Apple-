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

        <link rel="stylesheet" href="{{ asset('assets/admin/products/index-style-1.css') }}?v=1">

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
                        <link rel="stylesheet" href="{{ asset('assets/admin/products/index-style-2.css') }}?v=2">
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
                        <link rel="stylesheet" href="{{ asset('assets/admin/products/index-style-3.css') }}?v=3">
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
    <script src="{{ asset('assets/admin/products/index-script-1.js') }}?v=1"></script>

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


