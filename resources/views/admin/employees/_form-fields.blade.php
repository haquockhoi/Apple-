@php
    $isEdit = ($mode ?? 'create') === 'edit';
@endphp

<div class="modal-card">
    <div class="modal-card-title">Thông tin khởi tạo</div>

    <div class="form-grid-main">
        <div>
            <div style="margin-bottom:14px;">
                <label class="kiot-label">
                    Tên nhân viên <span style="color:#ef4444;">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    class="kiot-input"
                    placeholder="Bắt buộc"
                    required
                >
            </div>

            <div style="margin-bottom:14px;">
                <label class="kiot-label">Mã nhân viên</label>
                <input
                    type="text"
                    name="code"
                    class="kiot-input"
                    placeholder="Tự động"
                >
            </div>

            <div>
                <label class="kiot-label">Số điện thoại</label>
                <input
                    type="text"
                    name="phone"
                    class="kiot-input"
                    placeholder="Nhập số điện thoại"
                >
            </div>
        </div>

        <div>
            <label class="employee-avatar-box">
                <input
                    type="file"
                    name="avatar"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="employee-avatar-input"
                    onchange="previewEmployeeAvatar(this)"
                >

                <img
                    class="employee-avatar-preview"
                    src=""
                    alt="Ảnh nhân viên"
                    style="display:none;"
                >

                <div class="employee-avatar-placeholder">
                   <button type="button" onclick="this.closest('label').querySelector('input[type=file]').click()">Thêm ảnh</button>
                    <div style="text-align:center;line-height:1.4;">
                        Mỗi ảnh không vượt quá<br>2Mb
                    </div>
                </div>
            </label>
        </div>
    </div>
</div>

<div class="employee-accordion">
    <button type="button" class="employee-accordion-header" onclick="toggleEmployeeAccordion(this)">
        <span>Thông tin công việc</span>
        <span class="employee-accordion-icon">⌄</span>
    </button>

    <div class="employee-accordion-body">
        <div class="form-grid">
            <div>
                <label class="kiot-label">Phòng ban</label>
               <select name="department" class="kiot-input">
    <option value="">Chọn Phòng ban</option>
    <option value="Bán hàng">Bán hàng</option>
    <option value="Kho">Kho</option>
    <option value="Kế toán">Kế toán</option>
    <option value="CSKH">CSKH</option>
    <option value="Marketing">Marketing</option>
    <option value="IT">IT</option>
    <option value="Vận hành">Vận hành</option>
</select>
            </div>

            <div>
                <label class="kiot-label">Chức danh</label>
             <select name="position" class="kiot-input">
    <option value="">Chọn Chức danh</option>
    <option value="Quản lý">Quản lý</option>
    <option value="Nhân viên bán hàng">Nhân viên bán hàng</option>
    <option value="Nhân viên kho">Nhân viên kho</option>
    <option value="Kế toán">Kế toán</option>
    <option value="CSKH">CSKH</option>
    <option value="Marketing">Marketing</option>
    <option value="Kỹ thuật">Kỹ thuật</option>
</select>
            </div>

            <div>
                <label class="kiot-label">Ngày bắt đầu làm việc</label>
                <input
                    type="date"
                    name="start_date"
                    class="kiot-input"
                >
            </div>

            <div>
                <label class="kiot-label">Tài khoản đăng nhập</label>
                <select name="user_id" class="kiot-input">
                    <option value="">Chọn Tài khoản</option>
                    @isset($users)
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} - {{ $user->email }}
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>

            <div class="form-full">
                <label class="kiot-label">Ghi chú</label>
                <input
                    type="text"
                    name="note"
                    class="kiot-input"
                    placeholder="Nhập ghi chú"
                >
            </div>
        </div>
    </div>
</div>

<div class="employee-accordion">
    <button type="button" class="employee-accordion-header" onclick="toggleEmployeeAccordion(this)">
        <span>Thông tin cá nhân</span>
        <span class="employee-accordion-icon">⌄</span>
    </button>

    <div class="employee-accordion-body">
        <div class="form-grid-3">
            <div>
                <label class="kiot-label">Số CMND/CCCD</label>
                <input
                    type="text"
                    name="identity_number"
                    class="kiot-input"
                    placeholder="Nhập số CMND/CCCD"
                >
            </div>

            <div>
                <label class="kiot-label">Ngày sinh</label>
                <input
                    type="date"
                    name="birthday"
                    class="kiot-input"
                >
            </div>

            <div>
                <label class="kiot-label">Giới tính</label>
                <div class="gender-row">
                    <label>
                        <input type="radio" name="gender" value="male">
                        Nam
                    </label>

                    <label>
                        <input type="radio" name="gender" value="female">
                        Nữ
                    </label>
                </div>
            </div>

            <div class="form-full">
                <label class="kiot-label">Họ tên đầy đủ</label>
                <input
                    type="text"
                    name="fullname"
                    class="kiot-input"
                    placeholder="Nhập họ tên đầy đủ"
                >
            </div>

            <div class="form-full">
                <label class="kiot-label">Địa chỉ</label>
                <input
                    type="text"
                    name="address"
                    class="kiot-input"
                    placeholder="Nhập địa chỉ"
                >
            </div>

            <div>
                <label class="kiot-label">Tỉnh/Thành phố</label>
               <select name="province" class="kiot-input">
    <option value="">Chọn Tỉnh/Thành phố</option>
    <option value="Hồ Chí Minh">Hồ Chí Minh</option>
    <option value="Hà Nội">Hà Nội</option>
    <option value="Cần Thơ">Cần Thơ</option>
    <option value="Đà Nẵng">Đà Nẵng</option>
    <option value="Bình Dương">Bình Dương</option>
    <option value="Đồng Nai">Đồng Nai</option>
</select>
            </div>

            <div>
                <label class="kiot-label">Xã/Phường/Đặc khu</label>
              <select name="ward" class="kiot-input">
    <option value="">Chọn Xã/Phường/Đặc khu</option>
    <option value="Phường 1">Phường 1</option>
    <option value="Phường 2">Phường 2</option>
    <option value="Phường An Khánh">Phường An Khánh</option>
    <option value="Phường Bến Nghé">Phường Bến Nghé</option>
    <option value="Xã Bình Minh">Xã Bình Minh</option>
    <option value="Xã Tân Phú">Xã Tân Phú</option>
</select>
            </div>

            <div>
                <label class="kiot-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="kiot-input"
                    placeholder="email@gmail.com"
                >
            </div>

            <div>
                <label class="kiot-label">Facebook</label>
                <input
                    type="text"
                    name="facebook"
                    class="kiot-input"
                    placeholder="facebook.com/username"
                >
            </div>
        </div>
    </div>
</div>

<div class="employee-accordion">
    <button type="button" class="employee-accordion-header" onclick="toggleEmployeeAccordion(this)">
        <span>Thiết lập lương</span>
        <span class="employee-accordion-icon">⌄</span>
    </button>

    <div class="employee-accordion-body">
        <div class="form-grid">
            <div>
                <label class="kiot-label">Lương cơ bản</label>
                <input
                    type="number"
                    name="salary"
                    class="kiot-input"
                    min="0"
                    step="1000"
                    value="0"
                    placeholder="Nhập lương"
                >
            </div>

            <div>
                <label class="kiot-label">Trạng thái</label>
               <label class="emp-status-check">
                    <input type="checkbox" name="status" value="1" checked>
                    Đang làm việc
                </label>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/employees/_form-fields.blade-style-1-445e01fa.css') }}?v=1">

<script>
    function toggleEmployeeAccordion(button) {
        const accordion = button.closest('.employee-accordion');

        if (!accordion) {
            return;
        }

        accordion.classList.toggle('open');
    }

    function previewEmployeeAvatar(input) {
        const file = input.files && input.files[0];

        if (!file) {
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ảnh không được vượt quá 2MB.');
            input.value = '';
            return;
        }

        const wrapper = input.closest('.employee-avatar-box');

        if (!wrapper) {
            return;
        }

        const preview = wrapper.querySelector('.employee-avatar-preview');
        const placeholder = wrapper.querySelector('.employee-avatar-placeholder');

        if (!preview || !placeholder) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            preview.src = event.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };

        reader.readAsDataURL(file);
    }

    function resetEmployeeAvatarPreview(form) {
        const avatarInput = form.querySelector('.employee-avatar-input');
        const preview = form.querySelector('.employee-avatar-preview');
        const placeholder = form.querySelector('.employee-avatar-placeholder');

        if (avatarInput) {
            avatarInput.value = '';
        }

        if (preview) {
            preview.src = '';
            preview.style.display = 'none';
        }

        if (placeholder) {
            placeholder.style.display = 'flex';
        }
    }
</script>