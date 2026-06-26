@extends('layouts.admin')

@section('title', 'Đánh giá | Apple Admin')

@section('content')
<div class="kiot-order-page">

    <div class="kiot-page-header">
        <h1>Đánh giá</h1>
    </div>

    @if(session('success'))
        <div class="kiot-success" style="margin-bottom:12px; padding:10px 14px; border:1px solid #bbf7d0; border-radius:8px; background:#f0fdf4; color:#15803d; font-size:14px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter trạng thái --}}
    <div style="display:flex; gap:8px; margin-bottom:12px; flex-wrap:wrap;">
        <a href="{{ route('admin.reviews.index') }}"
           style="height:32px; padding:0 14px; border-radius:6px; border:1px solid #cbd5e1; background:{{ !request('status') ? 'var(--app-primary)' : '#fff' }}; color:{{ !request('status') ? '#fff' : '#334155' }}; display:inline-flex; align-items:center; font-size:13px; font-weight:700; text-decoration:none;">
            Tất cả
        </a>
        @foreach(['pending' => '⏳ Chờ duyệt', 'approved' => '✅ Đã duyệt', 'rejected' => '❌ Từ chối'] as $val => $label)
            <a href="{{ route('admin.reviews.index', ['status' => $val]) }}"
               style="height:32px; padding:0 14px; border-radius:6px; border:1px solid #cbd5e1; background:{{ request('status') === $val ? 'var(--app-primary)' : '#fff' }}; color:{{ request('status') === $val ? '#fff' : '#334155' }}; display:inline-flex; align-items:center; font-size:13px; font-weight:700; text-decoration:none;">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Bảng --}}
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead>
                <tr style="background:var(--app-primary-soft); border-bottom:1px solid var(--app-primary-border);">
                    <th style="padding:10px 12px; text-align:left; font-weight:800;">#</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:800;">Khách hàng</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:800;">Sản phẩm</th>
                    <th style="padding:10px 12px; text-align:center; font-weight:800;">Sao</th>
                    <th style="padding:10px 12px; text-align:left; font-weight:800;">Nội dung</th>
                    <th style="padding:10px 12px; text-align:center; font-weight:800;">Trạng thái</th>
                    <th style="padding:10px 12px; text-align:center; font-weight:800;">Thời gian</th>
                    <th style="padding:10px 12px; text-align:center; font-weight:800;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:10px 12px; color:#64748b;">{{ $review->id }}</td>
                        <td style="padding:10px 12px; font-weight:700;">
                            {{ $review->customer?->name ?? 'Khách ẩn danh' }}
                        </td>
                        <td style="padding:10px 12px;">
                            {{ $review->product?->name ?? '---' }}
                        </td>
                        <td style="padding:10px 12px; text-align:center;">
                            @for($i = 1; $i <= 5; $i++)
                                <span style="color:{{ $i <= $review->rating ? '#f59e0b' : '#cbd5e1' }};">★</span>
                            @endfor
                        </td>
                        <td style="padding:10px 12px; max-width:220px;">
                            @if($review->title)
                                <div style="font-weight:700; margin-bottom:2px;">{{ $review->title }}</div>
                            @endif
                            <div style="color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:200px;">
                                {{ $review->comment ?? '---' }}
                            </div>
                        </td>
                        <td style="padding:10px 12px; text-align:center;">
                            @php
                                $statusMap = [
                                    'pending'  => ['label' => 'Chờ duyệt', 'bg' => '#fef9c3', 'color' => '#854d0e'],
                                    'approved' => ['label' => 'Đã duyệt',  'bg' => '#dcfce7', 'color' => '#166534'],
                                    'rejected' => ['label' => 'Từ chối',   'bg' => '#fee2e2', 'color' => '#991b1b'],
                                ];
                                $s = $statusMap[$review->status] ?? $statusMap['pending'];
                            @endphp
                            <span style="padding:3px 10px; border-radius:999px; background:{{ $s['bg'] }}; color:{{ $s['color'] }}; font-size:12px; font-weight:700;">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td style="padding:10px 12px; text-align:center; color:#64748b; font-size:12px;">
                            {{ $review->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td style="padding:10px 12px; text-align:center;">
                            <div style="display:flex; gap:6px; justify-content:center; align-items:center;">
                                {{-- Duyệt --}}
                                @if($review->status !== 'approved')
                                    <form action="{{ route('admin.reviews.update-status', $review) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" style="height:28px; padding:0 10px; border-radius:6px; background:#16a34a; color:#fff; font-size:12px; font-weight:700; border:none; cursor:pointer;">
                                            Duyệt
                                        </button>
                                    </form>
                                @endif

                                {{-- Từ chối --}}
                                @if($review->status !== 'rejected')
                                    <form action="{{ route('admin.reviews.update-status', $review) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" style="height:28px; padding:0 10px; border-radius:6px; background:#dc2626; color:#fff; font-size:12px; font-weight:700; border:none; cursor:pointer;">
                                            Từ chối
                                        </button>
                                    </form>
                                @endif

                                {{-- Xóa --}}
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                      onsubmit="return confirm('Xóa đánh giá này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="height:28px; padding:0 10px; border-radius:6px; background:#fff; color:#dc2626; font-size:12px; font-weight:700; border:1px solid #fecaca; cursor:pointer;">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding:48px; text-align:center; color:#64748b;">
                            <div style="font-size:48px; margin-bottom:10px;">⭐</div>
                            <div style="font-size:16px; font-weight:700; color:#0f172a;">Chưa có đánh giá nào</div>
                            <div style="margin-top:6px; font-size:13px;">Đánh giá từ khách hàng sẽ hiển thị ở đây.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($reviews->hasPages())
        <div style="margin-top:12px; display:flex; justify-content:flex-end;">
            {{ $reviews->links() }}
        </div>
    @endif

</div>
@endsection
