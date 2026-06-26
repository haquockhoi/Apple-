@extends('layouts.admin')

@section('title', 'Tổng quan | Apple Admin')

@section('page-title', 'Tổng quan')

@section('content')
    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Doanh thu hôm nay</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">0 đ</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                    💰
                </div>
            </div>
            <p class="text-xs text-green-600 mt-4">+0% so với hôm qua</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Đơn hàng</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">0</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-2xl">
                    🧾
                </div>
            </div>
            <p class="text-xs text-blue-600 mt-4">Đơn mới hôm nay</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Laptop tồn kho</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">0</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center text-2xl">
                    💻
                </div>
            </div>
            <p class="text-xs text-purple-600 mt-4">Sản phẩm đang bán</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Khách hàng</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">0</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center text-2xl">
                    👥
                </div>
            </div>
            <p class="text-xs text-orange-600 mt-4">Tổng khách hàng</p>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Tổng quan bán hàng</h3>
                    <p class="text-sm text-slate-500">Biểu đồ doanh thu sẽ được thêm sau</p>
                </div>
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                    Tháng này
                </button>
            </div>

           <div class="h-56 bg-slate-50 rounded-xl flex items-center justify-center border border-dashed border-slate-300">
                <div class="text-center">
                    <div class="text-5xl mb-3">📊</div>
                    <p class="text-slate-500">Khu vực biểu đồ doanh thu</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Thao tác nhanh</h3>

            <div class="space-y-3">
                <a href="#" class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200">
                    <p class="font-semibold text-slate-800">+ Thêm laptop</p>
                    <p class="text-sm text-slate-500">Tạo sản phẩm laptop mới</p>
                </a>

                <a href="#" class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200">
                    <p class="font-semibold text-slate-800">+ Tạo đơn hàng</p>
                    <p class="text-sm text-slate-500">Tạo đơn bán laptop</p>
                </a>

                <a href="#" class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200">
                    <p class="font-semibold text-slate-800">+ Nhập hàng</p>
                    <p class="text-sm text-slate-500">Tạo phiếu nhập từ nhà cung cấp</p>
                </a>

                <a href="#" class="block p-4 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200">
                    <p class="font-semibold text-slate-800">+ Thêm khách hàng</p>
                    <p class="text-sm text-slate-500">Lưu thông tin khách hàng mới</p>
                </a>
            </div>
        </div>
    </div>

    
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500">
                        <th class="text-left py-3">Thời gian</th>
                        <th class="text-left py-3">Hoạt động</th>
                        <th class="text-left py-3">Người thực hiện</th>
                        <th class="text-left py-3">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 text-slate-600">Hôm nay</td>
                        <td class="py-3">Khởi tạo hệ thống Apple Admin</td>
                        <td class="py-3">{{ auth()->user()->name }}</td>
                        <td class="py-3">
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                Hoàn thành
                            </span>
                        </td>
                    </tr>
                </tbody>
@endsection