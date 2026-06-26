@extends('layouts.admin')

@section('title', 'Chi tiết nhà cung cấp | Apple Admin')

@section('page-title', 'Chi tiết nhà cung cấp')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">{{ $supplier->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Mã nhà cung cấp: {{ $supplier->code ?? 'N/A' }}
                    </p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.suppliers.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ← Quay lại
                    </a>

                    <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                       class="px-4 py-2 rounded-lg bg-yellow-500 text-white hover:bg-yellow-600 transition">
                        Sửa nhà cung cấp
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin liên hệ</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Tên nhà cung cấp</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $supplier->name }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Mã nhà cung cấp</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $supplier->code ?? 'N/A' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Điện thoại</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $supplier->phone ?? 'Chưa có' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Email</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $supplier->email ?? 'Chưa có' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Khu vực</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $supplier->province ?? 'Chưa có' }}</p>
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Phường / Xã</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $supplier->ward ?? 'Chưa có' }}</p>
                    </div>

                    <div class="md:col-span-2 border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Địa chỉ</p>
                        <p class="font-semibold text-slate-800 mt-1 whitespace-pre-line">
                            {{ $supplier->address ?? 'Chưa có địa chỉ' }}
                        </p>
                    </div>

                    <div class="md:col-span-2 border border-slate-200 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Ghi chú</p>
                        <p class="font-semibold text-slate-800 mt-1 whitespace-pre-line">
                            {{ $supplier->note ?? 'Không có ghi chú' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                    @if ($supplier->status)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                            Hoạt động
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                            Tạm ẩn
                        </span>
                    @endif
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h4 class="text-lg font-bold text-slate-800 mb-4">Thông tin hệ thống</h4>

                    <div class="space-y-3 text-sm text-slate-600">
                        <p><strong>Ngày tạo:</strong> {{ $supplier->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Cập nhật:</strong> {{ $supplier->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection