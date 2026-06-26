@extends('layouts.admin')

@section('title', 'Sửa laptop | Apple Admin')

@section('page-title', 'Sửa laptop')

@section('content')
    <div class="space-y-6">

        {{-- Header --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Sửa thông tin laptop</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Cập nhật thông tin sản phẩm, giá bán, tồn kho và ảnh laptop.
                    </p>
                </div>

                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                    ← Quay lại danh sách
                </a>
            </div>
        </div>

        {{-- Errors --}}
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

        {{-- Form --}}
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                {{-- Main info --}}
                <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin laptop</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Mã laptop
                            </label>
                            <input type="text"
                                   name="code"
                                   value="{{ old('code', $product->code) }}"
                                   placeholder="VD: LT001"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tên laptop <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $product->name) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Danh mục
                            </label>
                            <select name="category_id"
                                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Chọn danh mục --</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Thương hiệu
                            </label>
                            <input type="text"
                                   name="brand"
                                   value="{{ old('brand', $product->brand) }}"
                                   placeholder="VD: Apple, Dell, Asus, HP"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Giá nhập
                            </label>
                            <input type="number"
                                   name="import_price"
                                   value="{{ old('import_price', $product->import_price) }}"
                                   min="0"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Giá bán
                            </label>
                            <input type="number"
                                   name="selling_price"
                                   value="{{ old('selling_price', $product->selling_price) }}"
                                   min="0"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tồn kho
                            </label>
                            <input type="number"
                                   name="stock_quantity"
                                   value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                   min="0"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Đơn vị
                            </label>
                            <input type="text"
                                   name="unit"
                                   value="{{ old('unit', $product->unit) }}"
                                   placeholder="VD: cái"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Ảnh laptop mới
                            </label>
                            <input type="file"
                                   name="image"
                                   accept="image/*"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-blue-500">

                            <p class="text-xs text-slate-400 mt-1">
                                Bỏ trống nếu không muốn đổi ảnh. Hỗ trợ JPG, PNG, WEBP. Tối đa 2MB.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Mô tả
                            </label>
                            <textarea name="description"
                                      rows="5"
                                      placeholder="Nhập mô tả cấu hình laptop..."
                                      class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Side --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Ảnh hiện tại</h4>

                        <div class="w-full aspect-video rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl">💻</span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                        <label class="flex items-center gap-3">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                   {{ old('status', $product->status) ? 'checked' : '' }}>
                            <span class="text-sm text-slate-700">Đang bán</span>
                        </label>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <div class="flex flex-col gap-3">
                            <button type="submit"
                                    class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                Cập nhật laptop
                            </button>

                            <a href="{{ route('admin.products.index') }}"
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