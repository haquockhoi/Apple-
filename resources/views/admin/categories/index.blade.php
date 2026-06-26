@extends('layouts.admin')

@section('title', 'Danh mục laptop | Apple Admin')

@section('page-title', 'Danh mục laptop')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Danh mục laptop</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Quản lý nhóm sản phẩm như MacBook, Laptop Gaming, Laptop Văn Phòng.
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.products.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ← Quay lại laptop
                    </a>

                    <a href="{{ route('admin.categories.create') }}"
                       class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                        + Thêm danh mục
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h4 class="font-semibold text-slate-800">Tất cả danh mục</h4>
                <span class="text-sm text-slate-500">
                    Tổng: {{ $categories->total() }} danh mục
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr class="text-slate-600">
                            <th class="px-6 py-4 text-left font-semibold">Tên danh mục</th>
                            <th class="px-6 py-4 text-left font-semibold">Slug</th>
                            <th class="px-6 py-4 text-left font-semibold">Mô tả</th>
                            <th class="px-6 py-4 text-center font-semibold">Trạng thái</th>
                            <th class="px-6 py-4 text-right font-semibold">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $category->name }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $category->slug }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    <span class="line-clamp-2">
                                        {{ $category->description ?? 'Chưa có mô tả' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if ($category->status)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                            Đang dùng
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                            Tạm ẩn
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="px-3 py-1.5 rounded-lg bg-yellow-50 text-yellow-700 hover:bg-yellow-100 transition">
                                            Sửa
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              class="delete-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="text-5xl mb-3">📂</div>
                                        <h4 class="font-semibold text-slate-800">Chưa có danh mục nào</h4>
                                        <p class="text-sm text-slate-500 mt-1">
                                            Hãy tạo danh mục đầu tiên cho laptop.
                                        </p>

                                        <a href="{{ route('admin.categories.create') }}"
                                           class="mt-5 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                                            + Thêm danh mục
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection