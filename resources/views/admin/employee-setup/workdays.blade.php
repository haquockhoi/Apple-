@extends('layouts.admin')

@section('title', 'Ngày làm & Nghỉ')

@section('content')
<div class="emp-setup-page">
    <div class="emp-setup-head"><h1>Thiết lập nhân viên</h1></div>

    <div class="emp-setup-layout">
        @include('admin.employee-setup._shell', ['active' => 'calendar'])

        <section class="emp-setup-main">
            <div class="dl-page-flex">
                <div class="dl-main-col">
                    <div class="dl-section" id="wdSectionBranch">
                        <div class="dl-head">
                            <div class="ia_s_97445a8d9342">
                                <h3 class="dl-title">Ngày làm việc</h3>
                                <p class="wd-desc">Thiết lập ngày làm việc trong tuần của các chi nhánh</p>
                            </div>
                        </div>

                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th class="ia_s_2b12d8628e6d">STT</th>
                                    <th>Chi nhánh làm việc</th>
                                    <th>Ngày làm việc</th>
                                    <th class="ia_s_7a1ab98a4edd">Trạng thái</th>
                                    <th class="ia_s_bd5d2bd0e3d9"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($branches as $i => $b)
                                    <tr data-id="{{ $b->id }}" data-name="{{ $b->name }}" data-days="{{ json_encode($b->working_days ?? []) }}">
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $b->name }}</td>
                                        <td>{{ collect($b->working_days ?? [])->map(fn($d) => ['', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'][$d] ?? '')->implode(', ') }}</td>
                                        <td>{{ $b->is_active ? 'Đang hoạt động' : 'Ngừng hoạt động' }}</td>
                                        <td class="dl-actions">
                                            <button type="button" class="dl-icon" data-ia-on-click="h_b97fec93537b" title="Sửa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="dl-empty">Chưa có chi nhánh nào.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="dl-section ia_s_59c63e3e8c76" id="wdSectionHoliday">
                        <div class="dl-head">
                            <div class="ia_s_97445a8d9342">
                                <h3 class="dl-title">Ngày lễ, tết</h3>
                                <p class="wd-desc">Thiết lập các ngày lễ, tết và chính sách thưởng nếu có</p>
                            </div>
                            <button type="button" class="dl-add-btn" data-ia-on-click="h_23799720ec87">+ Thêm kỳ lễ tết</button>
                        </div>

                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th class="ia_s_2b12d8628e6d">STT</th>
                                    <th>Tên kỳ lễ tết</th>
                                    <th>Từ ngày</th>
                                    <th>Đến hết ngày</th>
                                    <th>Số ngày</th>
                                    <th class="ia_s_9bec53c94186"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($holidays as $i => $h)
                                    <tr data-id="{{ $h->id }}"
                                        data-name="{{ $h->name }}"
                                        data-start="{{ $h->start_date->format('Y-m-d') }}"
                                        data-end="{{ $h->end_date->format('Y-m-d') }}"
                                        data-bonus="{{ $h->bonus_enabled ? 1 : 0 }}"
                                        data-amount="{{ (int) $h->bonus_amount }}">
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $h->name }}</td>
                                        <td>{{ $h->start_date->format('d/m/Y') }}</td>
                                        <td>{{ $h->end_date->format('d/m/Y') }}</td>
                                        <td>{{ $h->start_date->diffInDays($h->end_date) + 1 }} ngày</td>
                                        <td class="dl-actions">
                                            <button type="button" class="dl-icon" data-ia-on-click="h_5e928cc92a8e" title="Sửa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                            </button>
                                            <button type="button" class="dl-icon dl-del" data-ia-on-click="dyn_h_delete" data-ia-id="{{ $h->id }}" title="Xóa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="dl-empty">Không có kết quả phù hợp</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <aside class="dl-rail">
                    <a href="#wdSectionBranch" class="dl-rail-item active">Ngày làm việc</a>
                    <a href="#wdSectionHoliday" class="dl-rail-item">Ngày lễ, tết</a>
                </aside>
            </div>
        </section>
    </div>
</div>

{{-- ===== Modal: Sửa ngày làm việc theo chi nhánh ===== --}}
<div id="brModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_2a687decea90"></div>
    <div class="emp-modal-dialog ia_s_ca15f589d2c1">
        <div class="emp-modal-head">
            <h3>Ngày làm việc trong tuần</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_2a687decea90">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Chi nhánh</label><input type="text" id="brBranchName" disabled></div>
            <div class="emp-field">
                <label>Chọn ngày làm việc</label>
                <div class="wd-days-pick" id="brDaysPick">
                    @foreach (['T2' => 1, 'T3' => 2, 'T4' => 3, 'T5' => 4, 'T6' => 5, 'T7' => 6, 'CN' => 7] as $label => $val)
                        <label class="wd-day-chk"><input type="checkbox" value="{{ $val }}"> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_2a687decea90">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="brSaveBtn" data-ia-on-click="h_8e73b539efe5">Lưu</button>
        </div>
    </div>
</div>

{{-- ===== Modal: Thêm/Sửa kỳ lễ tết ===== --}}
<div id="hModal" class="emp-modal">
    <div class="emp-modal-backdrop" data-ia-on-click="h_0a8e0fa191e0"></div>
    <div class="emp-modal-dialog ia_s_9a8f92c4107d">
        <div class="emp-modal-head">
            <h3 id="hTitle">Thêm kỳ lễ tết</h3>
            <button type="button" class="emp-modal-x" data-ia-on-click="h_0a8e0fa191e0">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên kỳ lễ tết</label><input type="text" id="hName" placeholder="Nhập tên kỳ lễ tết"></div>
            <div class="wd-chips">
                @foreach (['Tết Dương lịch', 'Tết Nguyên Đán', 'Giỗ tổ Hùng Vương', 'Ngày Giải phóng miền Nam', 'Ngày Quốc tế Lao động', 'Ngày Quốc khánh'] as $name)
                    <button type="button" class="wd-chip" data-ia-on-click="dyn_h_set_name" data-ia-value="{{ $name }}">{{ $name }}</button>
                @endforeach
            </div>
            <div class="wd-daterow">
                <div class="emp-field"><label>Từ ngày</label><input type="date" id="hStart" data-ia-on-change="h_1fb7d472691a"></div>
                <div class="emp-field"><label>Đến hết ngày</label><input type="date" id="hEnd" data-ia-on-change="h_1fb7d472691a"></div>
                <div class="wd-days-count" id="hDays">(1 ngày)</div>
            </div>
            <label class="dl-radio ia_s_b1ecc496e0c7"><input type="checkbox" id="hBonus"> Thưởng lễ, tết</label>
            <div class="emp-field ia_s_71b5af5d3075"><input type="text" id="hAmount" inputmode="numeric" value="0" data-ia-on-input="h_5ee12bf3c039"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" data-ia-on-click="h_0a8e0fa191e0">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="hSaveBtn" data-ia-on-click="h_385ceca149ca">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/workdays.blade-style-1-dc34ee59.css') }}?v=1">

<script
    src="{{ asset('assets/admin/employee-setup/workdays/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>url('admin/employee-setup/ngay-lam/chi-nhanh'),'e2'=>route('admin.employee-setup.holiday.store'),'e3'=>url('admin/employee-setup/ngay-le')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
