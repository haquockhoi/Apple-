@extends('layouts.admin')

@section('title', 'Lịch làm việc')

@section('content')
<div class="lv-page">
    <div class="lv-page-head">
        <div>
            <h1>Lịch làm việc</h1>
            <p>Phân ca và theo dõi lịch làm việc của nhân viên theo tuần</p>
        </div>
    </div>

    <section class="lv-card">
        <div class="lv-toolbar">
            <div class="lv-search" id="lvSearchWrap">
                <span class="lv-search-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.5-3.5"></path>
                    </svg>
                </span>

                <input
                    type="text"
                    id="lvSearch"
                    placeholder="Tìm kiếm nhân viên"
                    autocomplete="off"
                    data-ia-on-input="h_162cca5b8adc"
                    data-ia-on-focus="h_b25457f761e4"
                >

                <span class="lv-search-arrow">⌄</span>

                <div
                    class="lv-search-list"
                    id="lvSearchList"
                ></div>
            </div>

            <div class="lv-week-nav" id="lvWeekNav">
                <button
                    type="button"
                    class="lv-nav-btn"
                    title="Tuần trước"
                    data-ia-on-click="h_c6725cfcc152"
                >
                    ‹
                </button>

                <button
                    type="button"
                    class="lv-week-label"
                    id="lvWeekLabel"
                    data-ia-on-click="h_236b9a8acacd"
                >
                    Đang tải...
                </button>

                <button
                    type="button"
                    class="lv-nav-btn"
                    title="Tuần sau"
                    data-ia-on-click="h_e99df9e5ee33"
                >
                    ›
                </button>

                <button
                    type="button"
                    class="lv-this-week"
                    data-ia-on-click="h_4574620e13a4"
                >
                    Tuần này
                </button>

                <div
                    class="lv-calendar"
                    id="lvCalendar"
                ></div>
            </div>

            <div class="lv-toolbar-space"></div>

            <select
                id="lvViewMode"
                class="lv-view-select"
                data-ia-on-change="h_8f70b5351463"
            >
                <option value="employee">
                    Xem theo nhân viên
                </option>

                <option value="shift">
                    Xem theo ca
                </option>
            </select>

            <button
                type="button"
                class="lv-action-btn"
                data-ia-on-click="h_289fd083bc36"
            >
                <svg width="17" height="17" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M12 3v12"></path>
                    <path d="m7 10 5 5 5-5"></path>
                    <path d="M5 21h14"></path>
                </svg>

                Import
            </button>

            <input
                type="file"
                id="lvImportFile"
                accept=".csv,text/csv"
                hidden
                data-ia-on-change="h_bb39f5f15c46"
            >

            <button
                type="button"
                class="lv-action-btn"
                data-ia-on-click="h_218aa7865887"
            >
                <svg width="17" height="17" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M12 21V9"></path>
                    <path d="m7 14 5-5 5 5"></path>
                    <path d="M5 3h14"></path>
                </svg>

                Xuất file
            </button>
        </div>

        <div class="lv-grid-wrap">
            <table class="lv-grid" id="lvGrid">
                <tbody>
                    <tr>
                        <td class="lv-loading">
                            Đang tải lịch làm việc...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="lvModal" class="emp-modal">
    <div
        class="emp-modal-backdrop"
        data-ia-on-click="h_838cc39b8cf1"
    ></div>

    <div class="emp-modal-dialog">
        <div class="emp-modal-head">
            <div>
                <h3 id="lvModalTitle">Gán nhân viên</h3>

                <div
                    class="lv-modal-subtitle"
                    id="lvModalSubtitle"
                ></div>
            </div>

            <button
                type="button"
                class="emp-modal-x"
                data-ia-on-click="h_838cc39b8cf1"
            >
                &times;
            </button>
        </div>

        <div class="emp-modal-body">
            <div class="emp-field">
                <span class="emp-field-search">⌕</span>

                <input
                    type="text"
                    id="lvModalSearch"
                    placeholder="Tìm theo tên hoặc mã nhân viên..."
                    data-ia-on-input="h_c69d08fe2347"
                >
            </div>

            <div
                class="lv-modal-list"
                id="lvModalList"
            ></div>
        </div>

        <div class="emp-modal-foot">
            <button
                type="button"
                class="emp-btn-cancel"
                data-ia-on-click="h_838cc39b8cf1"
            >
                Bỏ qua
            </button>

            <button
                type="button"
                class="emp-btn-save"
                id="lvModalSaveBtn"
                data-ia-on-click="h_81f4f49973c8"
            >
                Lưu
            </button>
        </div>
    </div>
</div>

<link
    rel="stylesheet"
    href="{{ asset('assets/admin/employee-setup/schedule/index-style-1.css') }}?v=3"
>

<script
    src="{{ asset('assets/admin/employee-setup/schedule/manual-script-1.js') }}?v=3"
    data-config="{{ json_encode([
        'e0' => csrf_token(),
        'e1' => route('admin.employee-setup.schedule.data'),
        'e2' => route('admin.employee-setup.schedule.store'),
        'e3' => url('admin/employee-setup/schedule')
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
