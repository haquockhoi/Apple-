@extends('layouts.admin')

@section('title', 'Chi tiết khách hàng | Apple Admin')

@section('page-title', 'Chi tiết khách hàng')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center text-xl font-bold">
                        {{ mb_substr($customer->name, 0, 1) }}
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-slate-800">
                            {{ $customer->name }}
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Mã khách hàng: {{ $customer->code ?? 'N/A' }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.customers.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ← Quay lại
                    </a>

                    <a href="{{ route('admin.customers.edit', $customer) }}"
                       class="px-4 py-2 rounded-lg bg-yellow-500 text-white hover:bg-yellow-600 transition">
                        Sửa khách hàng
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin liên hệ</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Tên khách hàng</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $customer->name }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Mã khách hàng</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $customer->code ?? 'N/A' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Số điện thoại</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $customer->phone }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Email</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $customer->email ?? 'Chưa có' }}</p>
                    </div>

                    <div class="md:col-span-2 border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Địa chỉ</p>
                        <p class="font-semibold text-slate-800 mt-1 whitespace-pre-line">
                            {{ $customer->address ?? 'Chưa có địa chỉ' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                    @if ($customer->status)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                            Hoạt động
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                            Tạm khóa
                        </span>
                    @endif
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-4">Thông tin hệ thống</h4>

                    <div class="space-y-3 text-sm text-slate-600">
                        <p>
                            <strong>Ngày tạo:</strong>
                            {{ $customer->created_at->format('d/m/Y H:i') }}
                        </p>

                        <p>
                            <strong>Cập nhật:</strong>
                            {{ $customer->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h4 class="text-lg font-bold text-red-700">Xóa khách hàng</h4>
                    <p class="text-sm text-slate-500 mt-1">
                        Thao tác này sẽ xóa khách hàng khỏi danh sách.
                    </p>
                </div>

                <form action="{{ route('admin.customers.destroy', $customer) }}"
                      method="POST"
                      class="delete-form">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                        Xóa khách hàng
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection