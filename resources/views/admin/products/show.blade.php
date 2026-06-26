@extends('layouts.admin')

@section('title', 'Chi tiết laptop | Apple Admin')

@section('page-title', 'Chi tiết laptop')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">{{ $product->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Mã laptop: {{ $product->code ?? 'N/A' }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.products.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ← Quay lại
                    </a>

                    <a href="{{ route('admin.products.edit', $product) }}"
                       class="px-4 py-2 rounded-lg bg-yellow-500 text-white hover:bg-yellow-600 transition">
                        Sửa laptop
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- Image --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-5">Ảnh laptop</h4>

                <div class="w-full aspect-video rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-6xl">💻</span>
                    @endif
                </div>
            </div>

            {{-- Main info --}}
            <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin sản phẩm</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Tên laptop</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $product->name }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Mã laptop</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $product->code ?? 'N/A' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Danh mục</p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $product->category->name ?? 'Chưa phân loại' }}
                        </p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Thương hiệu</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $product->brand ?? 'N/A' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Giá nhập</p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ number_format($product->import_price, 0, ',', '.') }} đ
                        </p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Giá bán</p>
                        <p class="font-semibold text-blue-600 mt-1">
                            {{ number_format($product->selling_price, 0, ',', '.') }} đ
                        </p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Tồn kho</p>
                        <p class="font-semibold text-slate-800 mt-1">
                            {{ $product->stock_quantity }} {{ $product->unit }}
                        </p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Trạng thái</p>

                        @if ($product->status)
                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                Đang bán
                            </span>
                        @else
                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                Ngừng bán
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h4 class="text-lg font-bold text-slate-800 mb-4">Mô tả cấu hình</h4>

            @if ($product->description)
                <p class="text-slate-700 leading-7 whitespace-pre-line">
                    {{ $product->description }}
                </p>
            @else
                <p class="text-slate-500">
                    Chưa có mô tả cho laptop này.
                </p>
            @endif
        </div>

        {{-- Danger zone --}}
        <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h4 class="text-lg font-bold text-red-700">Xóa laptop</h4>
                    <p class="text-sm text-slate-500 mt-1">
                        Thao tác này sẽ xóa sản phẩm khỏi danh sách.
                    </p>
                </div>

                  <form action="{{ route('admin.products.destroy', $product) }}"
                     method="POST"
                     class="delete-form">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                        Xóa laptop
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection


