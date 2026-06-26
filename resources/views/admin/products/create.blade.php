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

    <style>
        .product-create-page {
            min-height: calc(100vh - 116px);
            padding: 18px;
            display: flex;
            justify-content: center;
            font-family: Arial, Helvetica, sans-serif;
        }

        .create-modal-card {
            width: min(920px, 100%);
            height: min(86vh, 760px);
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 14px 45px rgba(15, 23, 42, .12);
            overflow: hidden;
        }

        .create-product-form {
            height: 100%;
            display: flex;
            flex-direction: column;
            color: #0f172a;
        }

        .create-modal-header {
            min-height: 54px;
            padding: 10px 18px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .create-modal-header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
        }

        .create-modal-header p {
            margin-top: 3px;
            color: #64748b;
            font-size: 12px;
        }

        .create-close-btn {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 22px;
            line-height: 1;
        }

        .create-close-btn:hover {
            background: #f1f5f9;
        }

        .create-tabs {
            height: 40px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            gap: 26px;
            border-bottom: 1px solid #e5e7eb;
        }

        .create-tabs button {
            height: 40px;
            border-bottom: 2px solid transparent;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .create-tabs button.active {
            color: var(--app-primary);
            border-bottom-color: var(--app-primary);
        }

        .create-error {
            margin: 10px 18px 0;
            padding: 10px 12px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
        }

        .create-error ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .create-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 14px 18px 74px;
            background: #fff;
        }

        .create-tab-panel:not(.active),
        .create-modal-card .hidden {
            display: none !important;
        }

        .create-form-area {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 170px;
            gap: 18px;
        }

        .create-row {
            display: grid;
            gap: 12px;
            margin-bottom: 10px;
        }

        .create-row.two {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .create-row.three {
            grid-template-columns: 1.2fr 1fr auto;
            align-items: end;
        }

        .create-row.four {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .create-field {
            min-width: 0;
            margin-bottom: 10px;
        }

        .create-field label,
        .label-row label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .create-field label span {
            color: #dc2626;
        }

        .label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .label-row a,
        .add-unit-btn {
            color: var(--app-primary);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .create-field input,
        .create-field select,
        .create-field textarea {
            width: 100%;
            min-width: 0;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            color: #0f172a;
            outline: none;
            font-size: 13px;
        }

        .create-field input,
        .create-field select {
            height: 32px;
            padding: 0 9px;
        }

        .create-field textarea {
            padding: 9px;
            resize: vertical;
        }

        .create-field input:focus,
        .create-field select:focus,
        .create-field textarea:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 1px var(--app-primary);
        }

        .create-field input:disabled,
        .create-field select:disabled {
            background: #f8fafc;
            color: #94a3b8;
        }

        .section-card {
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

        .create-checkbox {
            height: 32px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .create-checkbox input {
            accent-color: var(--app-primary);
        }

        .create-image-column {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 34px;
            gap: 8px;
            align-content: start;
        }

        .image-upload-box {
            height: 142px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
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
            object-fit: cover;
        }

        .image-upload-box span {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .image-upload-box small {
            display: block;
            margin-top: 8px;
            color: #94a3b8;
            font-size: 11px;
        }

        .image-mini-list {
            display: grid;
            gap: 6px;
        }

        .image-mini-list div {
            width: 32px;
            height: 32px;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
            font-size: 15px;
        }

        .create-footer {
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

        .btn-cancel,
        .btn-secondary,
        .btn-primary {
            height: 36px;
            padding: 0 16px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
        }

        .btn-cancel,
        .btn-secondary {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
        }

        .btn-primary {
            background: var(--app-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--app-primary-dark);
        }

        .btn-cancel:hover,
        .btn-secondary:hover {
            background: #f8fafc;
        }

        @media (max-width: 900px) {
            .create-modal-card {
                height: auto;
                min-height: calc(100vh - 140px);
            }

            .create-form-area {
                grid-template-columns: 1fr;
            }

            .create-row.two,
            .create-row.three,
            .create-row.four {
                grid-template-columns: 1fr;
            }

            .create-image-column {
                grid-template-columns: 1fr;
            }

            .image-mini-list {
                display: none;
            }

            .create-footer {
                height: auto;
                align-items: stretch;
                flex-direction: column;
            }

            .footer-actions {
                justify-content: flex-end;
                flex-wrap: wrap;
            }
        }
    </style>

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
