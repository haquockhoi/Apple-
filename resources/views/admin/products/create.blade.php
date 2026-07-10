@extends('layouts.admin')

@section('title', 'Thêm hàng hóa | Apple Admin')

@section('page-title', 'Thêm hàng hóa')

@section('content')
    <div class="product-create-page">
        <div class="create-modal-card">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="create-product-form">
                @csrf

                <div class="create-modal-header">
                    <div>
                        <h1>Tạo hàng hóa</h1>
                        <p>Form thêm hàng hóa theo giao diện gần KiotViet, vẫn lưu vào hệ thống hiện tại.</p>
                    </div>

                    <a href="{{ route('admin.products.index') }}" class="create-close-btn">×</a>
                </div>

                <div class="create-tabs">
                    <button type="button" class="active" data-create-tab="info">Thông tin</button>
                    <button type="button" data-create-tab="description">Mô tả</button>
                    <button type="button" data-create-tab="warranty">Bảo hành, bảo trì</button>
                </div>

                @if ($errors->any())
                    <div class="create-error">
                        <strong>Có lỗi xảy ra:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="create-content">
                    <div class="create-tab-panel active" id="createTabInfo">
                        <div class="create-form-area">
                            <div class="create-form-main">
                                <div class="create-row two">
                                    <div class="create-field">
                                        <label>Mã hàng</label>
                                        <input type="text" name="code" value="{{ old('code') }}" placeholder="Tự động">
                                    </div>

                                    <div class="create-field">
                                        <label>Mã vạch</label>
                                        <input type="text" placeholder="Nhập mã vạch" disabled>
                                    </div>
                                </div>

                                <div class="create-field">
                                    <label>Tên hàng <span>*</span></label>
                                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Bắt buộc" required>
                                </div>

                                <div class="create-row two">
                                    <div class="create-field">
                                        <div class="label-row">
                                            <label>Nhóm hàng</label>
                                            <a href="{{ route('admin.categories.index') }}">Tạo mới</a>
                                        </div>

                                        <select name="category_id">
                                            <option value="">Chọn nhóm hàng</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="create-field">
                                        <div class="label-row">
                                            <label>Thương hiệu</label>
                                            <a href="javascript:void(0)">Tạo mới</a>
                                        </div>
                                        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Chọn thương hiệu">
                                    </div>
                                </div>

                                <div class="section-card">
                                    <div class="section-title">
                                        <h3>Giá vốn, giá bán</h3>
                                        <span>⌃</span>
                                    </div>

                                    <div class="create-row two">
                                        <div class="create-field">
                                            <label>Giá vốn</label>
                                            <input type="number" name="import_price" value="{{ old('import_price', 0) }}" min="0">
                                        </div>

                                        <div class="create-field">
                                            <div class="label-row">
                                                <label>Giá bán</label>
                                                <a href="javascript:void(0)">🏷 Thiết lập giá</a>
                                            </div>
                                            <input type="number" name="selling_price" value="{{ old('selling_price', 0) }}" min="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="section-card">
                                    <div class="section-title">
                                        <div>
                                            <h3>Tồn kho</h3>
                                            <p>Quản lý số lượng tồn kho và định mức tồn.</p>
                                        </div>
                                        <span>⌃</span>
                                    </div>

                                    <div class="create-row four">
                                        <div class="create-field">
                                            <label>Quản lý theo serial/IMEI</label>
                                            <select disabled>
                                                <option>Không</option>
                                            </select>
                                        </div>

                                        <div class="create-field">
                                            <label>Tồn kho</label>
                                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" min="0">
                                        </div>

                                        <div class="create-field">
                                            <label>Định mức tồn thấp nhất</label>
                                            <input type="number" value="0" disabled>
                                        </div>

                                        <div class="create-field">
                                            <label>Định mức tồn cao nhất</label>
                                            <input type="number" value="999999999" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-card">
                                    <div class="section-title">
                                        <h3>Vị trí, trọng lượng</h3>
                                        <span>⌃</span>
                                    </div>

                                    <div class="create-row two">
                                        <div class="create-field">
                                            <div class="label-row">
                                                <label>Vị trí</label>
                                                <a href="javascript:void(0)">Tạo mới</a>
                                            </div>
                                            <input type="text" placeholder="Chọn vị trí" disabled>
                                        </div>

                                        <div class="create-field">
                                            <label>Trọng lượng</label>
                                            <div class="input-with-unit">
                                                <input type="number" value="0" disabled>
                                                <select disabled>
                                                    <option>g</option>
                                                    <option>kg</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-card">
                                    <div class="section-title">
                                        <h3>Quản lý theo đơn vị tính và thuộc tính</h3>
                                        <span>⌃</span>
                                    </div>

                                    <p class="section-desc">
                                        Thêm đơn vị bán hoặc nhập nhanh như KiotViet.
                                    </p>

                                    <div class="create-row three">
                                        <div class="create-field">
                                            <label>Tên đơn vị cơ bản</label>
                                            <input type="text" name="unit" value="{{ old('unit', 'cái') }}" placeholder="Nhập tên đơn vị cơ bản">
                                        </div>

                                        <div class="create-field">
                                            <label>Giá bán</label>
                                            <input type="number" value="{{ old('selling_price', 0) }}" disabled>
                                        </div>

                                        <label class="create-checkbox">
                                            <input type="checkbox" checked>
                                            Bán trực tiếp
                                        </label>
                                    </div>

                                    <button type="button" class="add-unit-btn">+ Thêm đơn vị</button>
                                </div>
                            </div>

                            <div class="create-image-column">
                                <label class="image-upload-box">
                                    <input id="createImageInput" type="file" name="image" accept="image/*" hidden>
                                    <img id="createImagePreview" class="hidden" alt="Ảnh hàng hóa">
                                    <div id="createImagePlaceholder">
                                        <span>Thêm ảnh</span>
                                        <small>Mỗi ảnh không quá 2 MB</small>
                                    </div>
                                </label>

                                <div class="image-mini-list">
                                    <div>🖼</div>
                                    <div>🖼</div>
                                    <div>🖼</div>
                                    <div>🖼</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="create-tab-panel" id="createTabDescription">
                        <div class="create-field">
                            <label>Mô tả hàng hóa</label>
                            <textarea name="description" rows="9" placeholder="Nhập mô tả cấu hình laptop: CPU, RAM, SSD, màn hình...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="create-tab-panel" id="createTabWarranty">
                        <div class="section-card">
                            <div class="section-title">
                                <h3>Bảo hành, bảo trì</h3>
                                <span>⌃</span>
                            </div>

                            <p class="section-desc">
                                Khu vực này đang dựng giao diện giống Kiot. Khi có bảng bảo hành riêng, mình nối database sau.
                            </p>

                            <div class="create-row two">
                                <div class="create-field">
                                    <label>Thời gian bảo hành</label>
                                    <input type="text" placeholder="VD: 12 tháng" disabled>
                                </div>

                                <div class="create-field">
                                    <label>Ghi chú bảo hành</label>
                                    <input type="text" placeholder="Chưa thiết lập" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="create-footer">
                    <label class="create-checkbox">
                        <input type="checkbox" name="status" value="1" {{ old('status', true) ? 'checked' : '' }}>
                        Bán trực tiếp
                    </label>

                    <div class="footer-actions">
                        <a href="{{ route('admin.products.index') }}" class="btn-cancel">Bỏ qua</a>
                        <button type="submit" name="save_action" value="continue" class="btn-secondary">Lưu & Tạo thêm hàng</button>
                        <button type="submit" name="save_action" value="save" class="btn-primary">Lưu</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('assets/split-css/admin/products/create.blade-style-1-15da803a.css') }}?v=1">

    <script>
        document.querySelectorAll('[data-create-tab]').forEach(function (button) {
            button.addEventListener('click', function () {
                const tab = this.dataset.createTab;

                document.querySelectorAll('[data-create-tab]').forEach(function (btn) {
                    btn.classList.remove('active');
                });

                document.querySelectorAll('.create-tab-panel').forEach(function (panel) {
                    panel.classList.remove('active');
                });

                this.classList.add('active');

                if (tab === 'description') {
                    document.getElementById('createTabDescription')?.classList.add('active');
                } else if (tab === 'warranty') {
                    document.getElementById('createTabWarranty')?.classList.add('active');
                } else {
                    document.getElementById('createTabInfo')?.classList.add('active');
                }
            });
        });

        const createImageInput = document.getElementById('createImageInput');

        if (createImageInput) {
            createImageInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                const preview = document.getElementById('createImagePreview');
                const placeholder = document.getElementById('createImagePlaceholder');

                if (!file || !preview || !placeholder) {
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            });
        }
    </script>
@endsection
