@extends('layouts.admin')

@section('title', 'Đánh giá | Apple Admin')

@section('content')
<div class="kiot-order-page">

    <div class="kiot-page-header">
        <h1>Đánh giá</h1>
    </div>

    @if(session('success'))
        <div class="kiot-success ia_s_d76ce59a73a3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter trạng thái --}}
    <div class="ia_s_cdd5a2781324">
        <a href="{{ route('admin.reviews.index') }}"
           class="ia-review-filter {{ !request('status') ? 'is-active' : '' }}">
            Tất cả
        </a>
        @foreach(['pending' => '⏳ Chờ duyệt', 'approved' => '✅ Đã duyệt', 'rejected' => '❌ Từ chối'] as $val => $label)
            <a href="{{ route('admin.reviews.index', ['status' => $val]) }}"
               class="ia-review-filter {{ request('status') === $val ? 'is-active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Bảng --}}
    <div class="ia_s_a365e5babe90">
        <table class="ia_s_a5bfff65236c">
            <thead>
                <tr class="ia_s_e0b82d31eda4">
                    <th class="ia_s_7ee95224b7d5">#</th>
                    <th class="ia_s_7ee95224b7d5">Khách hàng</th>
                    <th class="ia_s_7ee95224b7d5">Sản phẩm</th>
                    <th class="ia_s_eb15b8707a01">Sao</th>
                    <th class="ia_s_7ee95224b7d5">Nội dung</th>
                    <th class="ia_s_eb15b8707a01">Trạng thái</th>
                    <th class="ia_s_eb15b8707a01">Thời gian</th>
                    <th class="ia_s_eb15b8707a01">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr class="ia_s_d79f50296b36">
                        <td class="ia_s_f3d8d69bea17">{{ $review->id }}</td>
                        <td class="ia_s_ba8463c71321">
                            {{ $review->customer?->name ?? 'Khách ẩn danh' }}
                        </td>
                        <td class="ia_s_76bb143b4824">
                            {{ $review->product?->name ?? '---' }}
                        </td>
                        <td class="ia_s_aca144746d7c">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="ia-review-star {{ $i <= $review->rating ? 'is-filled' : '' }}">★</span>
                            @endfor
                        </td>
                        <td class="ia_s_7ed339772bb6">
                            @if($review->title)
                                <div class="ia_s_6c738dd01da3">{{ $review->title }}</div>
                            @endif
                            <div class="ia_s_9282dfbfefd2">
                                {{ $review->comment ?? '---' }}
                            </div>
                        </td>
                        <td class="ia_s_aca144746d7c">
                            @php
                                $statusMap = [
                                    'pending'  => ['label' => 'Chờ duyệt', 'bg' => '#fef9c3', 'color' => '#854d0e'],
                                    'approved' => ['label' => 'Đã duyệt',  'bg' => '#dcfce7', 'color' => '#166534'],
                                    'rejected' => ['label' => 'Từ chối',   'bg' => '#fee2e2', 'color' => '#991b1b'],
                                ];
                                $s = $statusMap[$review->status] ?? $statusMap['pending'];
                            @endphp
                            <span class="ia-review-status ia-dynamic-colors" data-ia-bg="{{ $s['bg'] }}" data-ia-color="{{ $s['color'] }}">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td class="ia_s_1690c8a9c817">
                            {{ $review->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="ia_s_aca144746d7c">
                            <div class="ia_s_48622a7f8e91">
                                {{-- Duyệt --}}
                                @if($review->status !== 'approved')
                                    <form action="{{ route('admin.reviews.update-status', $review) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="ia_s_142ed1f899ff" type="submit">
                                            Duyệt
                                        </button>
                                    </form>
                                @endif

                                {{-- Từ chối --}}
                                @if($review->status !== 'rejected')
                                    <form action="{{ route('admin.reviews.update-status', $review) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="ia_s_ef3fd9a94b4e" type="submit">
                                            Từ chối
                                        </button>
                                    </form>
                                @endif

                                {{-- Xóa --}}
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                      data-ia-on-submit="h_734d9c9935a2">
                                    @csrf @method('DELETE')
                                    <button class="ia_s_d28b209c2623" type="submit">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="ia_s_d9b8f6f6f290" colspan="8">
                            <div class="ia_s_17407aa71dc2">⭐</div>
                            <div class="ia_s_fd2a6284dbfe">Chưa có đánh giá nào</div>
                            <div class="ia_s_7809a51a9e6a">Đánh giá từ khách hàng sẽ hiển thị ở đây.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($reviews->hasPages())
        <div class="ia_s_363c2c50a05b">
            {{ $reviews->links() }}
        </div>
    @endif

</div>
@endsection
