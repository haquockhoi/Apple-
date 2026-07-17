@extends('layouts.admin')

@section('title', 'Bảng hoa hồng')

@section('content')
@php
    $categoryTree = $categories->groupBy(
        fn ($category) => (int) (
            $category->parent_id ?? 0
        )
    );
@endphp

<div
    class="cm-page"
    data-view="{{ $viewMode }}"
    data-rule-id="{{ optional($activeRule)->id }}"
>

    <div class="cm-kiot-toolbar">
        <div class="cm-title">Bảng hoa hồng</div>

        <div class="cm-kiot-actions">
            <button
                type="button"
                class="cm-btn"
                data-cm-kiot-import
            >
                <svg
                    class="cm-action-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <path d="m10 17 5-5-5-5"/>
                    <path d="M15 12H3"/>
                </svg>
                <span>Import</span>
            </button>

            <a
                class="cm-btn"
                href="{{ route('admin.commissions.export', [
                    'view' => $viewMode,
                    'rule_id' => optional($activeRule)->id,
                ]) }}"
            >
                <svg
                    class="cm-action-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="m14 17 5-5-5-5"/>
                    <path d="M19 12H9"/>
                </svg>
                <span>Xuất file</span>
            </a>

            <button
                type="button"
                class="cm-icon"
                aria-label="Tùy chọn hiển thị"
            >
                ☷
            </button>
        </div>

        <div
            class="cm-auto-save-state"
            id="cmAutoSaveState"
            aria-live="polite"
        ></div>
    </div>


    <div class="cm-layout">
        <aside class="cm-sidebar">
            <div class="cm-section-title">
                Kiểu hiển thị
            </div>

            <label class="cm-radio">
                <input
                    type="radio"
                    name="cmView"
                    value="product"
                    class="cm-view-radio"
                    @checked($viewMode === 'product')
                >
                Hàng hóa
            </label>

            <label class="cm-radio">
                <input
                    type="radio"
                    name="cmView"
                    value="employee"
                    class="cm-view-radio"
                    @checked($viewMode === 'employee')
                >
                Nhân viên áp dụng
            </label>

            <div class="cm-section-title mt">
                Bảng hoa hồng
            </div>

            <div class="cm-search-small">
                <span>⌕</span>

                <input
                    id="cmRuleSearch"
                    placeholder="Tìm kiếm bảng hoa hồng"
                    autocomplete="off"
                >
            </div>

            <div class="cm-rule-list" id="cmRuleList">
                @foreach($rules as $rule)
                    <a
                        class="cm-rule {{
                            $activeRule &&
                            $activeRule->id === $rule->id
                                ? 'active'
                                : ''
                        }}"
                        href="{{ route(
                            'admin.commissions.index',
                            [
                                'view' => $viewMode,
                                'rule_id' => $rule->id,
                                'category_id' => $categoryId,
                                'department' => $department,
                                'q' => $q,
                            ]
                        ) }}"
                    >
                        {{ $rule->name }}
                    </a>
                @endforeach
            </div>

            <div class="cm-line"></div>

            <button
                type="button"
                class="cm-add-rule"
                id="cmOpenCreate"
            >
                ⊕ Thêm bảng
            </button>

            @if($viewMode === 'product')
                <div class="cm-section-title mt">
                    Nhóm hàng
                </div>

                <div class="cm-search-small">
                    <span>⌕</span>

                    <input
                        id="cmCategorySearch"
                        placeholder="Tìm kiếm nhóm hàng"
                        autocomplete="off"
                    >
                </div>

                <div class="cm-category-tree" id="cmCategoryTree">
                    <div class="cm-cat-row cm-cat-all-row">
                        <span class="cm-cat-spacer"></span>

                        <a
                            class="cm-cat-link {{
                                empty($categoryId)
                                    ? 'active'
                                    : ''
                            }}"
                            href="{{ route(
                                'admin.commissions.index',
                                [
                                    'view' => 'product',
                                    'rule_id' =>
                                        optional($activeRule)->id,
                                    'q' => $q,
                                ]
                            ) }}"
                        >
                            Tất cả
                        </a>
                    </div>

                    @include(
                        'admin.commissions.partials.category-nodes',
                        [
                            'categoryTree' => $categoryTree,
                            'categoryProducts' => $categoryProducts,
                            'parentId' => 0,
                            'level' => 0,
                            'categoryId' => $categoryId,
                            'activeRule' => $activeRule,
                        ]
                    )
                </div>
            @else
                <div class="cm-section-title mt">
                    Phòng ban
                </div>

                <select
                    id="cmDepartmentFilter"
                    class="cm-department-select"
                >
                    <option value="">
                        Chọn phòng ban
                    </option>

                    @foreach($departments as $departmentName)
                        <option
                            value="{{ $departmentName }}"
                            @selected(
                                $department === $departmentName
                            )
                        >
                            {{ $departmentName }}
                        </option>
                    @endforeach
                </select>
            @endif
        </aside>

        <main class="cm-main">
            <div class="cm-actions">
                <button
                    type="button"
                    class="cm-btn"
                    id="cmOpenImport"
                >
                    <svg
                    class="cm-action-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <path d="m10 17 5-5-5-5"/>
                    <path d="M15 12H3"/>
                </svg>
                <span>Import</span>
                </button>

                <a
                    class="cm-btn"
                    href="{{ route(
                        'admin.commissions.export',
                        [
                            'view' => $viewMode,
                            'rule_id' =>
                                optional($activeRule)->id,
                        ]
                    ) }}"
                >
                    <svg
                    class="cm-action-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="m14 17 5-5-5-5"/>
                    <path d="M19 12H9"/>
                </svg>
                <span>Xuất file</span>
                </a>

                <button
                    type="button"
                    class="cm-icon"
                >
                    ☷
                </button>
            </div>

            <div class="cm-table-card">
                <table class="cm-table">
                    @if($viewMode === 'product')
                        <thead>
                            <tr>
                                <th class="cm-check-col">
                                    <input
                                        type="checkbox"
                                        id="cmCheckAll"
                                        checked
                                    >
                                </th>

                                <th class="cm-code-col">
                                    Mã hàng
                                </th>

                                <th>Tên hàng</th>

                                <th class="cm-unit-col">
                                    Đơn vị tính
                                </th>

                                <th class="cm-money-col">
                                    Giá bán chung
                                </th>

                                <th class="cm-money-col">
                                    Giá vốn
                                </th>

                                <th class="cm-profit-col">
                                    Lợi nhuận tạm tính ⓘ
                                </th>

                                <th class="cm-percent-col">
                                    % hoa hồng
                                </th>
                            </tr>

                            <tr class="cm-filter-row">
                                <td></td>

                                <td>
                                    <input
                                        class="cm-data-search"
                                        data-search-key="code_q"
                                        placeholder="Tìm kiếm mã hàng"
                                        value="{{ $codeQ }}"
                                    >
                                </td>

                                <td>
                                    <input
                                        class="cm-data-search"
                                        data-search-key="name_q"
                                        placeholder="Tìm kiếm tên hàng"
                                        value="{{ $nameQ }}"
                                    >
                                </td>

                                <td colspan="5"></td>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($rows as $product)
                                @php
                                    $item = $commissionMap->get(
                                        $product->id
                                    );

                                    $sell = (float) (
                                        $product->selling_price ?? 0
                                    );

                                    $cost = (float) (
                                        $product->import_price ?? 0
                                    );
                                @endphp

                                <tr
                                    class="cm-data-row"
                                    data-id="{{ $product->id }}"
                                >
                                    <td>
                                        <input
                                            type="checkbox"
                                            class="cm-row-check"
                                        >
                                    </td>

                                    <td>{{ $product->code }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->unit }}</td>

                                    <td class="num">
                                        {{ number_format(
                                            $sell,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td class="num">
                                        {{ number_format(
                                            $cost,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td class="num">
                                        {{ number_format(
                                            $sell - $cost,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td>
                                        <input
                                            class="cm-money cm-percent"
                                            value="{{ (float) (
                                                $item
                                                    ->commission_percent
                                                ?? 0
                                            ) }}"
                                        >
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="8"
                                        class="cm-empty"
                                    >
                                        Không tìm thấy kết quả phù hợp
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    @else
                        <thead>
                            <tr>
                                <th class="cm-check-col">
                                    <input
                                        type="checkbox"
                                        id="cmCheckAll"
                                        checked
                                    >
                                </th>

                                <th class="cm-type-col">
                                    Loại hình
                                </th>

                                <th class="cm-employee-code-col">
                                    Mã nhân viên
                                </th>

                                <th>Tên nhân viên</th>

                                <th class="cm-department-col">
                                    Phòng ban
                                </th>

                                <th class="cm-rule-col">
                                    Bảng hoa hồng áp dụng
                                </th>

                                <th class="cm-percent-col">
                                    % hoa hồng
                                </th>
                            </tr>

                            <tr class="cm-filter-row">
                                <td></td>
                                <td></td>

                                <td colspan="2">
                                    <input
                                        class="cm-data-search"
                                        placeholder="Tìm kiếm tên nhân viên, mã nhân viên"
                                        value="{{ $q }}"
                                    >
                                </td>

                                <td colspan="3"></td>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($rows as $employee)
                                @php
                                    $item = $commissionMap->get(
                                        $employee->id
                                    );
                                @endphp

                                <tr
                                    class="cm-data-row"
                                    data-id="{{ $employee->id }}"
                                >
                                    <td>
                                        <input
                                            type="checkbox"
                                            class="cm-row-check"
                                        >
                                    </td>

                                    <td>Nhân viên áp dụng</td>
                                    <td>{{ $employee->code }}</td>
                                    <td>{{ $employee->name }}</td>
                                    <td>{{ $employee->department }}</td>

                                    <td>
                                        {{ $activeRule->name
                                            ?? 'Chưa chọn bảng' }}
                                    </td>

                                    <td>
                                        <input
                                            class="cm-money cm-percent"
                                            value="{{ (float) (
                                                $item
                                                    ->commission_percent
                                                ?? 0
                                            ) }}"
                                        >
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="7"
                                        class="cm-empty"
                                    >
                                        Không tìm thấy kết quả phù hợp
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    @endif
                </table>
            </div>

            <div class="cm-table-footer">
                <div class="cm-result-count">
                    Tổng cộng:
                    <b>{{ $rows->total() }}</b>
                    kết quả
                </div>

                <div class="cm-pagination">
                    {{ $rows->onEachSide(1)->links() }}
                </div>
            </div>

            @if($activeRule)
                <div class="cm-save-bar">
                    <span>
                        Đang áp dụng bảng:
                        <b>{{ $activeRule->name }}</b>
                    </span>

                    <button
                        type="button"
                        id="cmSaveItems"
                    >
                        Lưu hoa hồng
                    </button>
                </div>
            @endif
        </main>
    </div>
</div>

<div class="cm-modal" id="cmCreateModal">
    <div class="cm-backdrop"></div>

    <div class="cm-create-box">
        <div class="cm-modal-head">
            <h2>Thêm mới điều kiện hoa hồng</h2>

            <button
                type="button"
                class="cm-modal-close"
            >
                ×
            </button>
        </div>

        <div class="cm-form">
            <label for="cmNewName">Tên</label>
            <input id="cmNewName">

            <label>Phạm vi áp dụng</label>

            <div class="cm-form-radios">
                <label>
                    <input
                        type="radio"
                        name="cmScope"
                        value="all"
                        checked
                    >
                    Toàn hệ thống
                </label>

                <label>
                    <input
                        type="radio"
                        name="cmScope"
                        value="branch"
                    >
                    Chi nhánh
                </label>
            </div>

            <input
                id="cmBranchName"
                class="cm-branch"
                placeholder="Chọn chi nhánh áp dụng"
                disabled
            >

            <label>Trạng thái</label>

            <div class="cm-form-radios">
                <label>
                    <input
                        type="radio"
                        name="cmStatus"
                        value="active"
                        checked
                    >
                    Áp dụng
                </label>

                <label>
                    <input
                        type="radio"
                        name="cmStatus"
                        value="inactive"
                    >
                    Ngừng áp dụng
                </label>
            </div>
        </div>

        <div class="cm-modal-foot">
            <button
                type="button"
                class="cm-modal-close"
            >
                Bỏ qua
            </button>

            <button
                type="button"
                class="primary"
                id="cmStoreRule"
            >
                Lưu
            </button>
        </div>
    </div>
</div>

<div class="cm-modal" id="cmImportModal">
    <div class="cm-backdrop"></div>

    <div class="cm-import-box">
        <div class="cm-modal-head">
            <h2>Thêm sản phẩm từ file Excel</h2>

            <button
                type="button"
                class="cm-modal-close"
            >
                ×
            </button>
        </div>

        <form
            id="cmImportForm"
            enctype="multipart/form-data"
        >
            <div class="cm-import-body">
                Tải về file mẫu:
                <a href="javascript:void(0)">
                    Excel file
                </a>

                <input
                    type="file"
                    id="cmImportFile"
                    name="file"
                    accept=".xlsx,.xls,.csv"
                    hidden
                >

                <div id="cmImportFileName"></div>
            </div>

            <div class="cm-modal-foot">
                <button
                    type="button"
                    class="primary"
                    id="cmChooseImportFile"
                >
                    Chọn file dữ liệu
                </button>

                <button
                    type="button"
                    class="primary"
                    id="cmSubmitImport"
                >
                    Import
                </button>
            </div>
        </form>
    </div>
</div>

<link
    rel="stylesheet"
    href="{{ asset(
        'assets/admin/commissions/index-style-1.css'
    ) }}?v=2"
>

<script
    src="{{ asset(
        'assets/admin/commissions/manual-script-1.js'
    ) }}?v=2"
    data-config="{{ json_encode([
        'csrf' => csrf_token(),
        'indexUrl' => route('admin.commissions.index'),
        'storeRuleUrl' =>
            route('admin.commissions.store-rule'),
        'saveBaseUrl' => url('admin/commissions'),
        'importUrl' => route('admin.commissions.import'),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

<script src="{{ asset('assets/admin/commissions/kiot-layout-v4.js') }}?v=4"></script>
<script src="/assets/admin/commissions/sidebar-rule-search-v10.js?v=20260717_11"></script>
@endsection
