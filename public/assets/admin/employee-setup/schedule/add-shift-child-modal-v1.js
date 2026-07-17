/* APPLE_SCHEDULE_ADD_SHIFT_CHILD_MODAL_V1 */
(function () {
    'use strict';

    var modal;
    var addButton;
    var nameInput;
    var startInput;
    var endInput;
    var checkinStartInput;
    var checkinEndInput;
    var totalElement;
    var errorElement;
    var saveButton;
    var config = {};
    var checkinChangedManually = false;


    /* APPLE_SCHEDULE_SHIFT_SUCCESS_TOAST_V1 */
    function showShiftToast(message) {
        var oldToast = document.getElementById(
            'appleScheduleShiftToast'
        );

        if (oldToast) {
            oldToast.remove();
        }

        var toast = document.createElement('div');

        toast.id = 'appleScheduleShiftToast';
        toast.className = 'apple-schedule-shift-toast';
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');

        toast.innerHTML =
            '<span class="apple-schedule-shift-toast-icon">' +
                '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                    '<circle cx="12" cy="12" r="9"></circle>' +
                    '<path d="m8 12 2.6 2.6L16.5 9"></path>' +
                '</svg>' +
            '</span>' +
            '<span class="apple-schedule-shift-toast-text"></span>' +
            '<button type="button" ' +
                'class="apple-schedule-shift-toast-close" ' +
                'aria-label="Đóng thông báo">&times;</button>';

        toast.querySelector(
            '.apple-schedule-shift-toast-text'
        ).textContent = message;

        toast.querySelector(
            '.apple-schedule-shift-toast-close'
        ).addEventListener('click', function () {
            toast.classList.add('is-hiding');

            window.setTimeout(function () {
                toast.remove();
            }, 220);
        });

        document.body.appendChild(toast);

        window.requestAnimationFrame(function () {
            toast.classList.add('is-visible');
        });

        window.setTimeout(function () {
            if (!toast.isConnected) {
                return;
            }

            toast.classList.add('is-hiding');

            window.setTimeout(function () {
                toast.remove();
            }, 220);
        }, 4000);
    }

    function showStoredShiftToast() {
        var message = '';

        try {
            message = sessionStorage.getItem(
                'appleScheduleShiftToast'
            ) || '';

            sessionStorage.removeItem(
                'appleScheduleShiftToast'
            );
        } catch (error) {
            console.warn('Không đọc được nội dung toast.', error);
        }

        if (message) {
            showShiftToast(message);
        }
    }

    function element(id) {
        return document.getElementById(id);
    }

    function readConfig() {
        var script = Array.from(document.scripts).find(function (item) {
            return item.src &&
                item.src.indexOf(
                    '/assets/admin/employee-setup/schedule/manual-script-1.js'
                ) !== -1;
        });

        if (!script || !script.dataset.config) {
            return {};
        }

        try {
            return JSON.parse(script.dataset.config);
        } catch (error) {
            console.error('Không đọc được cấu hình trang lịch.', error);
            return {};
        }
    }

    function timeToMinutes(value) {
        var parts = String(value || '').split(':');

        if (parts.length < 2) {
            return null;
        }

        var hours = Number(parts[0]);
        var minutes = Number(parts[1]);

        if (!Number.isFinite(hours) || !Number.isFinite(minutes)) {
            return null;
        }

        return hours * 60 + minutes;
    }

    function minutesToTime(value) {
        var minutes = ((value % 1440) + 1440) % 1440;
        var hours = Math.floor(minutes / 60);
        var remain = minutes % 60;

        return String(hours).padStart(2, '0') +
            ':' +
            String(remain).padStart(2, '0');
    }

    function durationMinutes(startValue, endValue) {
        var start = timeToMinutes(startValue);
        var end = timeToMinutes(endValue);

        if (start === null || end === null || start === end) {
            return 0;
        }

        if (end < start) {
            end += 1440;
        }

        return end - start;
    }

    function formatHours(minutes) {
        var hours = minutes / 60;

        if (Number.isInteger(hours)) {
            return hours + 'h';
        }

        return hours.toFixed(2)
            .replace(/0+$/, '')
            .replace(/\.$/, '') + 'h';
    }

    function updateTotal() {
        var minutes = durationMinutes(startInput.value, endInput.value);
        totalElement.textContent = minutes ? formatHours(minutes) : '0h';
    }

    function updateCheckinRange() {
        if (checkinChangedManually) {
            return;
        }

        var start = timeToMinutes(startInput.value);
        var end = timeToMinutes(endInput.value);

        if (start === null || end === null) {
            return;
        }

        checkinStartInput.value = minutesToTime(start - 180);
        checkinEndInput.value = minutesToTime(end + 180);
    }

    function setError(message) {
        if (!message) {
            errorElement.hidden = true;
            errorElement.textContent = '';
            return;
        }

        errorElement.textContent = message;
        errorElement.hidden = false;
    }

    function resetForm() {
        nameInput.value = '';
        startInput.value = '07:00';
        endInput.value = '11:00';
        checkinChangedManually = false;
        checkinStartInput.value = '04:00';
        checkinEndInput.value = '14:00';
        updateTotal();
        setError('');
    }

    function openModal() {
        /* APPLE_SCHEDULE_CHILD_MODAL_ON_TOP_V2 */
        if (modal && modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        modal.style.zIndex = '2147483000';
        resetForm();
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');

        window.setTimeout(function () {
            nameInput.focus();
        }, 30);
    }

    function closeModal() {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        setError('');

        if (addButton) {
            addButton.focus();
        }
    }

    function firstValidationMessage(data) {
        if (data && data.errors) {
            var groups = Object.values(data.errors);

            for (var index = 0; index < groups.length; index += 1) {
                if (Array.isArray(groups[index]) && groups[index][0]) {
                    return groups[index][0];
                }
            }
        }

        return data && data.message
            ? data.message
            : 'Không thể tạo ca làm việc.';
    }

    async function saveShift() {
        var name = nameInput.value.trim();
        var start = startInput.value;
        var end = endInput.value;
        var checkinStart = checkinStartInput.value;
        var checkinEnd = checkinEndInput.value;

        setError('');

        if (!name) {
            setError('Anh nhập tên ca làm việc.');
            nameInput.focus();
            return;
        }

        if (!start || !end || start === end) {
            setError('Giờ bắt đầu và kết thúc chưa hợp lệ.');
            startInput.focus();
            return;
        }

        if (!config.e4) {
            setError('Không tìm thấy đường dẫn tạo ca làm việc.');
            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Đang lưu...';

        try {
            var response = await fetch(config.e4, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': config.e0 || ''
                },
                body: JSON.stringify({
                    name: name,
                    start_time: start,
                    end_time: end,
                    checkin_start: checkinStart || null,
                    checkin_end: checkinEnd || null
                })
            });

            var data = await response.json().catch(function () {
                return {};
            });

            if (!response.ok || data.ok === false) {
                throw new Error(firstValidationMessage(data));
            }

            closeModal();
            try {
                sessionStorage.setItem(
                    'appleScheduleShiftToast',
                    data.message || 'Thêm mới ca làm việc thành công'
                );
            } catch (error) {
                console.warn('Không lưu được nội dung toast.', error);
            }

            /*
             * Tải lại dữ liệu để ca mới xuất hiện đúng theo cơ chế
             * đang có của trang, không tự dựng thêm danh sách ca.
             */
            window.location.reload();
        } catch (error) {
            setError(error.message || 'Không thể tạo ca làm việc.');
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Lưu';
        }
    }

    function initialize() {
        showStoredShiftToast();
        modal = element('lvShiftChildModal');
        addButton = element('lvAddShiftButton');
        nameInput = element('lvChildShiftName');
        startInput = element('lvChildShiftStart');
        endInput = element('lvChildShiftEnd');
        checkinStartInput = element('lvChildCheckinStart');
        checkinEndInput = element('lvChildCheckinEnd');
        totalElement = element('lvChildShiftTotal');
        errorElement = element('lvChildShiftError');
        saveButton = element('lvChildShiftSave');
        config = readConfig();

        if (
            !modal ||
            !addButton ||
            !nameInput ||
            !startInput ||
            !endInput ||
            !checkinStartInput ||
            !checkinEndInput ||
            !totalElement ||
            !errorElement ||
            !saveButton
        ) {
            return;
        }

        /*
         * Chặn bộ xử lý cũ trước khi sự kiện tới nút +.
         * Chức năng chọn ca, lặp tuần và chọn nhân viên khác vẫn giữ nguyên.
         */
        document.addEventListener('click', function (event) {
            if (!(event.target instanceof Element)) {
                return;
            }

            if (event.target.closest('#lvAddShiftButton')) {
                event.preventDefault();
                event.stopImmediatePropagation();
                openModal();
            }
        }, true);

        modal.querySelectorAll('[data-lv-child-close]')
            .forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

        startInput.addEventListener('change', function () {
            updateTotal();
            updateCheckinRange();
        });

        endInput.addEventListener('change', function () {
            updateTotal();
            updateCheckinRange();
        });

        checkinStartInput.addEventListener('change', function () {
            checkinChangedManually = true;
        });

        checkinEndInput.addEventListener('change', function () {
            checkinChangedManually = true;
        });

        saveButton.addEventListener('click', saveShift);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.hidden) {
                event.preventDefault();
                closeModal();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
})();
