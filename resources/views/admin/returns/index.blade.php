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

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/returns/index.blade-style-1-c35ef31f.css') }}?v=1">
@endsection
