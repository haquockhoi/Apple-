@extends('layouts.admin')

@section('title', 'Thêm nhà cung cấp | Apple Admin')

@section('page-title', 'Thêm nhà cung cấp')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Thêm nhà cung cấp mới</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Lưu thông tin nhà cung cấp để dùng cho chức năng nhập hàng.
                    </p>
                </div>

                <a href="{{ route('admin.suppliers.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                    ← Quay lại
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

        <form action="{{ route('admin.suppliers.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin nhà cung cấp</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Mã nhà cung cấp</label>
                            <input type="text" name="code" value="{{ old('code') }}"
                                   placeholder="VD: NCC001"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-xs text-slate-400 mt-1">Có thể bỏ trống, hệ thống sẽ tự tạo mã.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tên nhà cung cấp <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="VD: Công ty Apple Việt Nam"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                   placeholder="VD: 0909123456"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="VD: supplier@gmail.com"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Khu vực / Tỉnh thành</label>
                            <input type="text" name="province" value="{{ old('province') }}"
                                   placeholder="VD: TP.HCM"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Phường / Xã</label>
                            <input type="text" name="ward" value="{{ old('ward') }}"
                                   placeholder="VD: Phường Bến Nghé"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nhóm nhà cung cấp</label>
                            <input type="text" name="supplier_group" value="{{ old('supplier_group') }}"
                                   placeholder="VD: Laptop chính hãng"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Địa chỉ</label>
                            <textarea name="address" rows="3"
                                      placeholder="Nhập địa chỉ nhà cung cấp..."
                                      class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('address') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Ghi chú</label>
                            <textarea name="note" rows="4"
                                      placeholder="Ghi chú thêm nếu có..."
                                      class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="status" value="1"
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                   {{ old('status', true) ? 'checked' : '' }}>
                            <span class="text-sm text-slate-700">Hoạt động</span>
                        </label>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <button type="submit"
                                class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                            Lưu nhà cung cấp
                        </button>

                        <a href="{{ route('admin.suppliers.index') }}"
                           class="block w-full text-center mt-3 px-4 py-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                            Hủy
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
@endsection