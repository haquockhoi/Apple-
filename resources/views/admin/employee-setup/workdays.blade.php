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
                            <div style="flex:1">
                                <h3 class="dl-title">Ngày làm việc</h3>
                                <p class="wd-desc">Thiết lập ngày làm việc trong tuần của các chi nhánh</p>
                            </div>
                        </div>

                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th style="width:60px;">STT</th>
                                    <th>Chi nhánh làm việc</th>
                                    <th>Ngày làm việc</th>
                                    <th style="width:140px;">Trạng thái</th>
                                    <th style="width:50px;"></th>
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
                                            <button type="button" class="dl-icon" onclick="brOpen(this)" title="Sửa">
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

                    <div class="dl-section" id="wdSectionHoliday" style="margin-top:26px;">
                        <div class="dl-head">
                            <div style="flex:1">
                                <h3 class="dl-title">Ngày lễ, tết</h3>
                                <p class="wd-desc">Thiết lập các ngày lễ, tết và chính sách thưởng nếu có</p>
                            </div>
                            <button type="button" class="dl-add-btn" onclick="hOpen()">+ Thêm kỳ lễ tết</button>
                        </div>

                        <table class="dl-table">
                            <thead>
                                <tr>
                                    <th style="width:60px;">STT</th>
                                    <th>Tên kỳ lễ tết</th>
                                    <th>Từ ngày</th>
                                    <th>Đến hết ngày</th>
                                    <th>Số ngày</th>
                                    <th style="width:90px;"></th>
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
                                            <button type="button" class="dl-icon" onclick="hEdit(this)" title="Sửa">
                                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                                            </button>
                                            <button type="button" class="dl-icon dl-del" onclick="hDelete({{ $h->id }})" title="Xóa">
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
    <div class="emp-modal-backdrop" onclick="brClose()"></div>
    <div class="emp-modal-dialog" style="width:min(560px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3>Ngày làm việc trong tuần</h3>
            <button type="button" class="emp-modal-x" onclick="brClose()">&times;</button>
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
            <button type="button" class="emp-btn-cancel" onclick="brClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="brSaveBtn" onclick="brSave()">Lưu</button>
        </div>
    </div>
</div>

{{-- ===== Modal: Thêm/Sửa kỳ lễ tết ===== --}}
<div id="hModal" class="emp-modal">
    <div class="emp-modal-backdrop" onclick="hClose()"></div>
    <div class="emp-modal-dialog" style="width:min(640px,calc(100vw - 32px));">
        <div class="emp-modal-head">
            <h3 id="hTitle">Thêm kỳ lễ tết</h3>
            <button type="button" class="emp-modal-x" onclick="hClose()">&times;</button>
        </div>
        <div class="emp-modal-body">
            <div class="emp-field"><label>Tên kỳ lễ tết</label><input type="text" id="hName" placeholder="Nhập tên kỳ lễ tết"></div>
            <div class="wd-chips">
                @foreach (['Tết Dương lịch', 'Tết Nguyên Đán', 'Giỗ tổ Hùng Vương', 'Ngày Giải phóng miền Nam', 'Ngày Quốc tế Lao động', 'Ngày Quốc khánh'] as $name)
                    <button type="button" class="wd-chip" onclick="document.getElementById('hName').value='{{ $name }}'">{{ $name }}</button>
                @endforeach
            </div>
            <div class="wd-daterow">
                <div class="emp-field"><label>Từ ngày</label><input type="date" id="hStart" onchange="hCalc()"></div>
                <div class="emp-field"><label>Đến hết ngày</label><input type="date" id="hEnd" onchange="hCalc()"></div>
                <div class="wd-days-count" id="hDays">(1 ngày)</div>
            </div>
            <label class="dl-radio" style="margin-top:8px;"><input type="checkbox" id="hBonus"> Thưởng lễ, tết</label>
            <div class="emp-field" style="max-width:260px;"><input type="text" id="hAmount" inputmode="numeric" value="0" oninput="hFmt(this)"></div>
        </div>
        <div class="emp-modal-foot">
            <button type="button" class="emp-btn-cancel" onclick="hClose()">Bỏ qua</button>
            <button type="button" class="emp-btn-save" id="hSaveBtn" onclick="hSave()">Lưu</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employee-setup/workdays.blade-style-1-dc34ee59.css') }}?v=1">

<script
    src="{{ asset('assets/admin/employee-setup/workdays/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>url('admin/employee-setup/ngay-lam/chi-nhanh'),'e2'=>route('admin.employee-setup.holiday.store'),'e3'=>url('admin/employee-setup/ngay-le')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>
@endsection
