@extends('layouts.admin')

@section('title', 'Thêm nhân viên | Apple Admin')

@section('page-title', 'Thêm nhân viên')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Thêm nhân viên</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Nhập thông tin nhân viên, chức vụ, phòng ban và tài khoản liên kết nếu có.
                    </p>
                </div>

                <a href="{{ route('admin.employees.index') }}"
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

        <form action="{{ route('admin.employees.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <div class="xl:col-span-2 space-y-6">

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Thông tin cơ bản</h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Mã nhân viên
                                </label>
                                <input type="text"
                                       name="code"
                                       value="{{ old('code') }}"
                                       placeholder="Bỏ trống hệ thống tự tạo"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Tên nhân viên *
                                </label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="VD: Nguyễn Văn A"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                       required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Họ tên đầy đủ
                                </label>
                                <input type="text"
                                       name="fullname"
                                       value="{{ old('fullname') }}"
                                       placeholder="VD: Nguyễn Văn A"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Tài khoản liên kết
                                </label>
                                <select name="user_id"
                                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Không liên kết tài khoản --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} - {{ $user->email }} - {{ $user->role ?? 'user' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Số điện thoại
                                </label>
                                <input type="text"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="VD: 0899019123"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Email
                                </label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="VD: nv@gmail.com"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Giới tính
                                </label>
                                <select name="gender"
                                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- Chọn giới tính --</option>
                                    <option value="Nam" {{ old('gender') === 'Nam' ? 'selected' : '' }}>Nam</option>
                                    <option value="Nữ" {{ old('gender') === 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                    <option value="Khác" {{ old('gender') === 'Khác' ? 'selected' : '' }}>Khác</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Ngày sinh
                                </label>
                                <input type="date"
                                       name="birthday"
                                       value="{{ old('birthday') }}"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Công việc</h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Chức vụ
                                </label>
                                <input type="text"
                                       name="position"
                                       value="{{ old('position') }}"
                                       placeholder="VD: Nhân viên bán hàng"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Phòng ban
                                </label>
                                <input type="text"
                                       name="department"
                                       value="{{ old('department') }}"
                                       placeholder="VD: Bán hàng / Kho / CSKH"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Lương
                                </label>
                                <input type="number"
                                       name="salary"
                                       value="{{ old('salary', 0) }}"
                                       min="0"
                                       class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Địa chỉ
                                </label>
                                <textarea name="address"
                                          rows="3"
                                          placeholder="Nhập địa chỉ nhân viên"
                                          class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-5">Trạng thái</h4>

                        <label class="inline-flex items-center gap-3">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                   {{ old('status', true) ? 'checked' : '' }}>
                            <span class="text-slate-700 font-medium">Đang làm việc</span>
                        </label>

                        <p class="text-sm text-slate-500 mt-3">
                            Nếu bỏ chọn, nhân viên sẽ ở trạng thái đã nghỉ.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-4">Gợi ý</h4>

                        <ul class="text-sm text-slate-500 space-y-2">
                            <li>• Có thể liên kết nhân viên với tài khoản đăng nhập.</li>
                            <li>• Nhân viên bán hàng nên có role staff.</li>
                            <li>• Admin có thể quản lý toàn bộ dữ liệu.</li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                        <button type="submit"
                                class="w-full px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                            Lưu nhân viên
                        </button>

                        <a href="{{ route('admin.employees.index') }}"
                           class="block w-full text-center mt-3 px-4 py-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                            Hủy
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection