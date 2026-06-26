@extends('layouts.admin')

@section('title', 'Sửa khách hàng | Apple Admin')

@section('page-title', 'Sửa khách hàng')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Sửa thông tin khách hàng</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Cập nhật thông tin liên hệ và trạng thái khách hàng.
                    </p>
                </div>

                <a href="{{ route('admin.customers.index') }}"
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
        
        <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin khách hàng</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Mã khách hàng
                            </label>
                            <input type="text"
                                   name="code"
                                   value="{{ old('code', $customer->code) }}"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Tên khách hàng <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $customer->name) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Số điện thoại <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone', $customer->phone) }}"
                                   required
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Email
                            </label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $customer->email) }}"
                                   class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Địa chỉ
                            </label>
                            <textarea name="address"
                                      rows="5"
                                      class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('address', $customer->address) }}</textarea>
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
                                   {{ old('status', $customer->status) ? 'checked' : '' }}>
                            <span class="text-sm text-slate-700">Hoạt động</span>
                        </label>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <div class="flex flex-col gap-3">
                            <button type="submit"
                                    class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                Cập nhật khách hàng
                            </button>

                            <a href="{{ route('admin.customers.index') }}"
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