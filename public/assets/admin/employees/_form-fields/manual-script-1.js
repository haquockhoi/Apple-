// Tách thủ công từ resources/views/admin/employees/_form-fields.blade.php - script 1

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
