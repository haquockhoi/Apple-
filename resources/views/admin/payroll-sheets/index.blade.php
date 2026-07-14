@extends('layouts.admin')

@section('title', 'Bảng lương')

@section('content')
<div class="ps-page">
    <div class="ps-title">Bảng lương</div>

    <div class="ps-layout">
        <aside class="ps-filter">
            <div class="ps-filter-title">Kỳ hạn trả lương</div>
            <div class="ps-select" data-ia-on-click="h_4ca80e8fda6a">
                <span id="psCycleText">Chọn kỳ hạn trả lương</span>
                <span>⌄</span>
            </div>
            <div class="ps-menu" id="psCycleMenu">
                <button data-ia-on-click="h_7a4eb86479f2">Chọn kỳ hạn trả lương ✓</button>
                <button data-ia-on-click="h_06502d180823">Hàng tháng</button>
                <button data-ia-on-click="h_c9d981d6bb03">Tùy chọn</button>
            </div>

            <div class="ps-filter-title mt">Trạng thái</div>
            <label><input type="checkbox" class="ps-status" value="creating" checked> Đang tạo</label>
            <label><input type="checkbox" class="ps-status" value="draft" checked> Tạm tính</label>
            <label><input type="checkbox" class="ps-status" value="locked" checked> Đã chốt lương</label>
            <label><input type="checkbox" class="ps-status" value="cancelled"> Đã hủy</label>
        </aside>

        <main class="ps-main">
            <div class="ps-toolbar">
                <div class="ps-search">
                    <span>⌕</span>
                    <input id="psSearch" value="{{ request('q') }}" placeholder="Theo mã, tên bảng lương">
                    <button data-ia-on-click="h_3e240d6b2e60">≛</button>
                    <div class="ps-advanced" id="psAdvanced">
                        <input id="psAdvSheet" placeholder="Theo mã, tên bảng lương">
                        <input id="psAdvEmp" placeholder="Theo mã, tên nhân viên">
                        <div class="ps-adv-actions"><button data-ia-on-click="h_a16f82165279">⌕ Lọc</button></div>
                    </div>
                </div>

                <div class="ps-spacer"></div>
                <button class="ps-btn primary-soft" data-ia-on-click="h_c204b35acd26">＋ Bảng tính lương</button>
               <a class="ps-btn" href="{{ route('admin.payroll-sheets.export-all') }}">⇱ Xuất file</a>
                <button class="ps-icon">☷</button>
            </div>

            <div class="ps-table-wrap">
                <table class="ps-table">
                    <thead>
                        <tr>
                            <th class="ia_s_048f8c7ca1cc"><input type="checkbox"></th>
                            <th class="ia_s_c6fffdfe9612">Mã</th>
                            <th>Tên</th>
                            <th class="ia_s_c6fffdfe9612">Kỳ hạn trả</th>
                            <th class="ia_s_fc2c71fca879">Kỳ làm việc</th>
                            <th class="ia_s_54d37423566c">Tổng lương</th>
                            <th class="ia_s_54d37423566c">Đã trả nhân viên</th>
                            <th class="ia_s_54d37423566c">Còn cần trả</th>
                            <th class="ia_s_465bfea3edc5">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="ps-summary">
                            <td></td><td></td><td></td><td></td><td></td>
                            <td class="num">{{ number_format($sheets->sum('total_salary'), 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($sheets->sum('paid_amount'), 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($sheets->sum('total_salary') - $sheets->sum('paid_amount'), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>

                        @forelse($sheets as $sheet)
                            <tr class="ps-row" data-ia-on-click="dyn_payroll_toggle" data-ia-id="{{ $sheet->id }}">
                                <td><input type="checkbox" data-ia-on-click="h_2ce8cf9589ca"></td>
                                <td>{{ $sheet->code }}</td>
                                <td>{{ $sheet->name }}</td>
                                <td>{{ $sheet->pay_cycle === 'monthly' ? 'Hàng tháng' : 'Tùy chọn' }}</td>
                                <td>{{ $sheet->work_from->format('d/m/Y') }} - {{ $sheet->work_to->format('d/m/Y') }}</td>
                                <td class="num">{{ number_format($sheet->total_salary, 0, ',', '.') }}</td>
                                <td class="num">{{ number_format($sheet->paid_amount, 0, ',', '.') }}</td>
                                <td class="num">{{ number_format($sheet->total_salary - $sheet->paid_amount, 0, ',', '.') }}</td>
                                <td>{{ ['creating'=>'Đang tạo','draft'=>'Tạm tính','locked'=>'Đã chốt lương','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'][$sheet->status] ?? $sheet->status }}</td>
                            </tr>
                            <tr class="ps-detail-row ia_s_6b99de8b696f" id="psDetail{{ $sheet->id }}">
                                <td colspan="9">
                                    <div class="ps-detail">
                                        <div class="ps-tabs">
                                            <button class="active">Thông tin</button>
                                            <button>Phiếu lương</button>
                                            <button>Lịch sử thanh toán</button>
                                        </div>
                                        <div class="ps-info-grid">
                                            <div><label>Mã:</label><b>{{ $sheet->code }}</b></div>
                                            <div><label>Tên:</label><b>{{ $sheet->name }}</b></div>
                                            <div><label>Kỳ hạn trả:</label><b>{{ $sheet->pay_cycle === 'monthly' ? 'Hàng tháng' : 'Tùy chọn' }}</b></div>
                                            <div><label>Kỳ làm việc:</label><b>{{ $sheet->work_from->format('d/m/Y') }} - {{ $sheet->work_to->format('d/m/Y') }}</b></div>
                                            <div><label>Ngày tạo:</label><b>{{ $sheet->created_at?->format('d/m/Y H:i:s') }}</b></div>
                                            <div><label>Người tạo:</label><b>{{ auth()->user()->name ?? 'admin' }}</b></div>
                                            <div><label>Người lập bảng:</label><b>{{ auth()->user()->name ?? 'admin' }}</b></div>
                                            <div><label>Trạng thái:</label><b>{{ ['creating'=>'Đang tạo','draft'=>'Tạm tính','locked'=>'Đã chốt lương','paid'=>'Đã thanh toán','cancelled'=>'Đã hủy'][$sheet->status] ?? $sheet->status }}</b></div>
                                            <div><label>Tổng số nhân viên:</label><b>{{ $sheet->items_count ?? $sheet->items()->count() }}</b></div>
                                            <div><label>Tổng lương:</label><b>{{ number_format($sheet->total_salary, 0, ',', '.') }}</b></div>
                                            <div><label>Đã trả nhân viên:</label><b>{{ number_format($sheet->paid_amount, 0, ',', '.') }}</b></div>
                                            <div><label>Còn cần trả:</label><b>{{ number_format($sheet->total_salary - $sheet->paid_amount, 0, ',', '.') }}</b></div>
                                            <div><label>Phạm vi áp dụng:</label><b>{{ $sheet->scope === 'all' ? 'Tất cả nhân viên' : 'Tùy chọn' }}</b></div>
                                            <div><label>Người chốt lương:</label><b>{{ $sheet->locked_by ? 'admin' : '' }}</b></div>
                                            <div class="note"><i>Ghi chú...</i></div>
                                        </div>
                                        <div class="ps-detail-actions">
                                            @if($sheet->status !== 'cancelled')
                                                <button data-ia-on-click="dyn_payroll_cancel" data-ia-id="{{ $sheet->id }}" data-ia-code="{{ $sheet->code }}">🗑 Hủy bỏ</button>
                                            @endif
                                            <span>Dữ liệu được cập nhật vào: <b>{{ now()->format('d/m/Y H:i:s') }}</b></span>
                                            <button data-ia-on-click="dyn_payroll_edit" data-ia-url="{{ route('admin.payroll-sheets.edit', $sheet) }}">☑ Xem bảng lương</button>
                                            <a data-ia-on-click="h_2ce8cf9589ca" href="{{ route('admin.payroll-sheets.export', $sheet) }}">⇱ Xuất file</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="empty">Chưa có bảng lương</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="ps-paging">
                <span>Hiển thị</span>
              <select id="psPerPage" data-ia-on-change="h_06b405fa63f3">
    @foreach([10,15,20,30,50,100] as $n)
        <option value="{{ $n }}" {{ request('per_page', 15) == $n ? 'selected' : '' }}>
            {{ $n }} bản ghi
        </option>
    @endforeach
</select>
                <div>{{ $sheets->links() }}</div>
            </div>
        </main>
    </div>
</div>

<div class="ps-modal" id="psCreateModal">
    <div class="ps-backdrop" data-ia-on-click="h_a7072eec4819"></div>
    <div class="ps-create-box">
        <div class="ps-modal-head"><h2>Thêm bảng tính lương</h2><button data-ia-on-click="h_a7072eec4819">×</button></div>
        <div class="ps-form">
            <label>Kỳ hạn trả lương</label>
            <select id="newPayCycle">
                <option value="monthly">Hàng tháng</option>
                <option value="custom">Tùy chọn</option>
            </select>

            <label>Kỳ làm việc</label>
            <select id="newWorkPeriod"></select>

            <label>Phạm vi áp dụng</label>
            <div class="ps-radio-row">
                <label><input type="radio" name="newScope" value="all" checked> Tất cả nhân viên</label>
                <label><input type="radio" name="newScope" value="custom"> Tùy chọn</label>
            </div>
        </div>
        <div class="ps-modal-foot">
            <button data-ia-on-click="h_a7072eec4819">Bỏ qua</button>
            <button class="primary" data-ia-on-click="h_eac010c79755">Lưu</button>
        </div>
    </div>
</div>

<div class="ps-modal" id="psCancelModal">
    <div class="ps-backdrop" data-ia-on-click="h_f32255ee874c"></div>
    <div class="ps-cancel-box">
        <div class="ps-modal-head"><h2>Hủy bỏ bảng lương</h2><button data-ia-on-click="h_f32255ee874c">×</button></div>
        <div class="ps-cancel-text">Bạn có chắc chắn muốn hủy bảng lương <b id="psCancelCode"></b> này không?</div>
        <div class="ps-modal-foot">
            <button data-ia-on-click="h_f32255ee874c">Bỏ qua</button>
            <button class="primary" data-ia-on-click="h_ec184be1e9e2">Đồng ý</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/payroll-sheets/index-style-1.css') }}?v=1">

<script
    src="{{ asset('assets/admin/payroll-sheets/manual-script-1.js') }}?v=1"
    data-config="{{ json_encode(['e0'=>csrf_token(),'e1'=>route('admin.payroll-sheets.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

<link rel="stylesheet" href="{{ asset('assets/admin/payroll-sheets/index-style-2.css') }}?v=2">


<script
    src="{{ asset('assets/admin/payroll-sheets/ajax-filter.js') }}?v=1"
    data-config="{{ json_encode([
        'indexUrl' => route('admin.payroll-sheets.index'),
        'exportUrl' => route('admin.payroll-sheets.export-all'),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
></script>

@endsection
