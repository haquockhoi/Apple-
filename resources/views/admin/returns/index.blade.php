@extends('layouts.admin')

@section('title', 'Phiếu trả hàng | Apple Admin')
@section('page-title', 'Phiếu trả hàng')

@section('content')
<div class="returns-list">
    <div class="rl-head">
        <h1>Phiếu trả hàng</h1>
        <span>Tổng: {{ $returns->total() }} phiếu</span>
    </div>

    @if (session('success'))
        <div class="rl-success">{{ session('success') }}</div>
    @endif

    <table class="rl-table">
        <thead>
            <tr>
                <th>Mã phiếu</th>
                <th>Đơn gốc</th>
                <th>Khách hàng</th>
                <th>Ngày trả</th>
                <th class="tr-right">Tiền hàng trả</th>
                <th class="tr-right">Phí trả</th>
                <th class="tr-right">Cần trả khách</th>
                <th>Người tạo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($returns as $r)
                <tr>
                    <td><strong>{{ $r->code }}</strong></td>
                    <td>{{ $r->order?->code ?? '---' }}</td>
                    <td>{{ $r->customer?->name ?? $r->customer_name ?? 'Khách lẻ' }}</td>
                    <td>{{ $r->return_date ? \Carbon\Carbon::parse($r->return_date)->format('d/m/Y') : '' }}</td>
                    <td class="tr-right">{{ number_format($r->total_amount, 0, ',', '.') }}</td>
                    <td class="tr-right">{{ number_format($r->return_fee, 0, ',', '.') }}</td>
                    <td class="tr-right">{{ number_format($r->refund_amount, 0, ',', '.') }}</td>
                    <td>{{ $r->user?->name ?? '---' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="tr-center">Chưa có phiếu trả hàng nào.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="rl-pagination">{{ $returns->links() }}</div>
</div>

<style>
    .returns-list { padding: 20px; }
    .rl-head { display:flex; align-items:baseline; gap:14px; margin-bottom:16px; }
    .rl-head h1 { margin:0; font-size:22px; color:#1e293b; }
    .rl-head span { color:#64748b; font-size:14px; }
    .rl-success { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; padding:10px 14px; border-radius:8px; margin-bottom:14px; }
    .rl-table { width:100%; border-collapse:collapse; background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; }
    .rl-table th, .rl-table td { padding:11px 14px; border-bottom:1px solid #eef2f7; font-size:14px; }
    .rl-table th { text-align:left; color:#64748b; font-weight:600; background:#f8fafc; }
    .tr-right { text-align:right; }
    .tr-center { text-align:center; color:#94a3b8; }
    .rl-pagination { margin-top:16px; }
</style>
@endsection
