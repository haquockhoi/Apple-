@extends('layouts.admin')

@section('content')
<style>
.prl-wrap{max-width:1100px;margin:0 auto}
.prl-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.prl-header h1{font-size:20px;font-weight:600;color:#333;margin:0}
.prl-add{background:var(--app-primary);color:#fff;text-decoration:none;padding:9px 16px;border-radius:8px;font-size:14px;font-weight:600}
.prl-flash{background:#dcfce7;color:#15803d;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:14px}
.prl-card{background:#fff;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,.08);overflow:hidden}
.prl-table{width:100%;border-collapse:collapse;font-size:14px}
.prl-table th{text-align:left;padding:12px 14px;background:#fafafa;color:#666;font-weight:600;border-bottom:1px solid #eee}
.prl-table td{padding:12px 14px;border-bottom:1px solid #f3f3f3}
.prl-table tr:hover td{background:#fafbff}
.prl-code{font-weight:600;color:var(--app-primary)}
.prl-num{text-align:right}
.prl-empty{text-align:center;color:#999;padding:40px}
.prl-badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600}
.prl-foot{padding:14px}
</style>

<div class="prl-wrap">
    <div class="prl-header">
        <h1>Trả hàng nhập</h1>
        <a href="{{ route('admin.purchase-returns.create') }}" class="prl-add">+ Trả hàng nhập</a>
    </div>

    @if(session('success'))
        <div class="prl-flash">{{ session('success') }}</div>
    @endif

    <div class="prl-card">
        <table class="prl-table">
            <thead>
                <tr>
                    <th>Mã trả hàng</th>
                    <th>Thời gian</th>
                    <th>Nhà cung cấp</th>
                    <th>Người tạo</th>
                    <th class="prl-num">NCC cần trả</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseReturns as $pr)
                    @php
                        $st = $pr->status;
                        if($st === 'draft'){ $bText='Phiếu tạm'; $bColor='#b45309'; $bBg='#fef3c7'; }
                        elseif($st === 'cancelled'){ $bText='Đã hủy'; $bColor='#b91c1c'; $bBg='#fee2e2'; }
                        else { $bText='Đã trả hàng'; $bColor='#15803d'; $bBg='#dcfce7'; }
                    @endphp
                    <tr>
                        <td class="prl-code">{{ $pr->code }}</td>
                        <td>{{ $pr->created_at ? $pr->created_at->format('d/m/Y H:i') : '' }}</td>
                        <td>{{ $pr->supplier->name ?? '---' }}</td>
                        <td>{{ $pr->user->name ?? '---' }}</td>
                        <td class="prl-num">{{ number_format($pr->total_amount, 0, ',', '.') }}</td>
                        <td><span class="prl-badge" style="color:{{ $bColor }};background:{{ $bBg }}">{{ $bText }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="prl-empty">Chưa có phiếu trả hàng nhập nào.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="prl-foot">
            {{ $purchaseReturns->links() }}
        </div>
    </div>
</div>
@endsection
