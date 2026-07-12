@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/split-css/admin/purchase-returns/index.blade-style-1-13de2dc6.css') }}?v=1">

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
                        <td><span class="prl-badge ia-dynamic-colors" data-ia-color="{{ $bColor }}" data-ia-bg="{{ $bBg }}">{{ $bText }}</span></td>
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
