@extends('layouts.admin')

@section('title', 'Thêm danh mục | Apple Admin')

@section('page-title', 'Thêm danh mục')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Thêm danh mục laptop</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Tạo nhóm sản phẩm để phân loại laptop trong hệ thống.
                    </p>
                </div>

                <a href="{{ route('admin.categories.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                    ← Quay lại danh sách
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl">
                <p class="font-semibold mb-2">Có lỗi xảy ra:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin danh mục</h4>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tên danh mục <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   placeholder="VD: MacBook, Laptop Gaming, Laptop Văn Phòng"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Mô tả
                            </label>
                            <textarea name="description"
                                      rows="5"
                                      placeholder="Nhập mô tả ngắn cho danh mục..."
                                      class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                        <label class="flex items-center gap-3">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                   {{ old('status', true) ? 'checked' : '' }}>
                            <span class="text-sm text-slate-700">Đang dùng</span>
                        </label>

                        <p class="text-xs text-slate-400 mt-3">
                            Nếu bỏ chọn, danh mục sẽ tạm ẩn.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <div class="flex flex-col gap-3">
                            <button type="submit"
                                    class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                Lưu danh mục
                            </button>

                            <a href="{{ route('admin.categories.index') }}"
                               class="w-full text-center px-4 py-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                                Hủy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection