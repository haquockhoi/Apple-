// APPLE_SCHEDULE_MULTI_SHIFT_NO_OVERLAP_V1
const __apple_cfg_admin_employee_setup_index_blade_php_4 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/employee-setup/index.blade.php#4', error);
        return {};
    }
})();

(function () {
    'use strict';

    const CSRF = String(__apple_cfg_admin_employee_setup_index_blade_php_4.e0 || '');
    const DATA_URL = String(__apple_cfg_admin_employee_setup_index_blade_php_4.e1 || '');
    const STORE_URL = String(__apple_cfg_admin_employee_setup_index_blade_php_4.e2 || '');
    const DESTROY_URL = String(__apple_cfg_admin_employee_setup_index_blade_php_4.e3 || '');

    const modal = document.getElementById('empSchedModal');
    const addModal = document.getElementById('empSchedAddModal');
    let weekStart = null;
    let lastData = null;
    let curShift = null;
    let curDate = null;

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[character];
        });
    }

    function shiftWeek(value, days) {
        const date = new Date(value + 'T00:00:00');
        date.setDate(date.getDate() + days);
        return [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0')
        ].join('-');
    }

    function dateLabel(value) {
        const date = new Date(value + 'T00:00:00');
        const dayNumber = date.getDay() === 0 ? 7 : date.getDay();
        const weekday = dayNumber === 7 ? 'Chủ nhật' : 'Thứ ' + (dayNumber + 1);

        return weekday + ', '
            + String(date.getDate()).padStart(2, '0') + '/'
            + String(date.getMonth() + 1).padStart(2, '0') + '/'
            + date.getFullYear();
    }

    function timeToMinutes(value) {
        const parts = String(value || '').slice(0, 5).split(':');
        return (Number(parts[0]) * 60) + Number(parts[1]);
    }

    function normalizedInterval(shift) {
        const start = timeToMinutes(shift.start);
        let end = timeToMinutes(shift.end);

        if (end <= start) {
            end += 24 * 60;
        }

        return { start: start, end: end };
    }

    function intervalsOverlap(leftShift, rightShift) {
        const left = normalizedInterval(leftShift);
        const right = normalizedInterval(rightShift);
        const day = 24 * 60;

        const leftVariants = [
            left,
            { start: left.start - day, end: left.end - day },
            { start: left.start + day, end: left.end + day }
        ];
        const rightVariants = [
            right,
            { start: right.start - day, end: right.end - day },
            { start: right.start + day, end: right.end + day }
        ];

        return leftVariants.some(function (leftInterval) {
            return rightVariants.some(function (rightInterval) {
                return leftInterval.start < rightInterval.end
                    && leftInterval.end > rightInterval.start;
            });
        });
    }

    function selectedShifts() {
        if (!lastData || !Array.isArray(lastData.shifts)) {
            return [];
        }

        const selectedIds = Array.from(
            document.querySelectorAll('#empSchedShiftList .emp-sched-shift-cb:checked')
        ).map(function (checkbox) {
            return Number(checkbox.value);
        });

        return lastData.shifts.filter(function (shift) {
            return selectedIds.includes(Number(shift.id));
        });
    }

    function selectedEmployeeIds() {
        return Array.from(
            document.querySelectorAll('#empSchedEmpList .emp-sched-emp-cb:checked')
        ).map(function (checkbox) {
            return Number(checkbox.value);
        });
    }

    function selectedEmployeeName(employeeId) {
        const checkbox = document.querySelector(
            '#empSchedEmpList .emp-sched-emp-cb[value="' + employeeId + '"]'
        );
        const row = checkbox ? checkbox.closest('.emp-sched-emp') : null;
        const name = row ? row.querySelector('.emp-sched-emp-name') : null;

        return name ? name.textContent.trim() : 'Nhân viên #' + employeeId;
    }

    function validateSelectedShiftOverlap(shifts) {
        for (let firstIndex = 0; firstIndex < shifts.length; firstIndex += 1) {
            for (let secondIndex = firstIndex + 1; secondIndex < shifts.length; secondIndex += 1) {
                if (intervalsOverlap(shifts[firstIndex], shifts[secondIndex])) {
                    return 'Ca "' + shifts[firstIndex].name + '" bị trùng giờ với ca "'
                        + shifts[secondIndex].name + '".';
                }
            }
        }

        return '';
    }

    function validateExistingSchedules(shifts, employeeIds) {
        if (!lastData || !lastData.cells || !curDate) {
            return '';
        }

        for (const employeeId of employeeIds) {
            for (const newShift of shifts) {
                for (const oldShift of lastData.shifts || []) {
                    if (Number(oldShift.id) === Number(newShift.id)) {
                        continue;
                    }

                    const assignments = lastData.cells[oldShift.id + '_' + curDate] || [];
                    const employeeAlreadyAssigned = assignments.some(function (assignment) {
                        return Number(assignment.employee_id) === Number(employeeId);
                    });

                    if (employeeAlreadyAssigned && intervalsOverlap(newShift, oldShift)) {
                        return selectedEmployeeName(employeeId)
                            + ' đã có ca "' + oldShift.name + '" trùng giờ với ca "'
                            + newShift.name + '" trong ngày ' + dateLabel(curDate) + '.';
                    }
                }
            }
        }

        return '';
    }

    function updateShiftSelectionState() {
        const shifts = selectedShifts();
        const status = document.getElementById('empSchedShiftStatus');

        if (!status) {
            return;
        }

        if (!shifts.length) {
            status.textContent = 'Chưa chọn ca nào';
            status.classList.add('is-error');
            return;
        }

        const overlapMessage = validateSelectedShiftOverlap(shifts);
        if (overlapMessage) {
            status.textContent = overlapMessage;
            status.classList.add('is-error');
            return;
        }

        status.textContent = 'Đã chọn ' + shifts.length + ' ca, không trùng giờ';
        status.classList.remove('is-error');
    }

    function fetchWeek(value) {
        fetch(DATA_URL + (value ? ('?week_start=' + encodeURIComponent(value)) : ''), {
            headers: { Accept: 'application/json' }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                return response.json();
            })
            .then(function (data) {
                lastData = data;
                weekStart = data.week_start;
                renderGrid(data);
            })
            .catch(function () {
                appToast('Không tải được lịch', false);
            });
    }

    function renderGrid(data) {
        const weekLabel = document.getElementById('empSchedWeekLabel');
        if (weekLabel) {
            weekLabel.textContent = data.week_label;
        }

        let html = '<table class="emp-sched-table"><thead><tr>'
            + '<th class="emp-sched-corner">Ca làm việc</th>';

        (data.days || []).forEach(function (day) {
            html += '<th><span class="emp-sched-dayname">' + escapeHtml(day.label)
                + '</span> <span class="emp-sched-daynum'
                + (day.today ? ' today' : '') + '">' + escapeHtml(day.day)
                + '</span></th>';
        });

        html += '</tr></thead><tbody>';

        if (!Array.isArray(data.shifts) || !data.shifts.length) {
            html += '<tr><td colspan="8" class="emp-sched-empty">'
                + 'Chưa có ca làm việc — hãy tạo ca trước nhé.</td></tr>';
        } else {
            data.shifts.forEach(function (shift) {
                html += '<tr><td class="emp-sched-shift">'
                    + '<div class="emp-sched-shift-name">' + escapeHtml(shift.name) + '</div>'
                    + '<div class="emp-sched-shift-time">' + escapeHtml(shift.start)
                    + ' - ' + escapeHtml(shift.end) + '</div></td>';

                (data.days || []).forEach(function (day) {
                    const assignments = (data.cells && data.cells[shift.id + '_' + day.date]) || [];
                    let cell = '<td class="emp-sched-cell" onclick="empSchedOpenAdd('
                        + Number(shift.id) + ',\'' + day.date + '\')">';

                    assignments.forEach(function (assignment) {
                        cell += '<span class="emp-sched-chip">'
                            + escapeHtml(assignment.name)
                            + '<button type="button" class="emp-sched-chip-x" '
                            + 'onclick="event.stopPropagation(); empSchedRemove('
                            + Number(assignment.id) + ')">×</button></span>';
                    });

                    cell += '<span class="emp-sched-add-hint">+ Thêm lịch</span></td>';
                    html += cell;
                });

                html += '</tr>';
            });
        }

        html += '</tbody></table>';

        const grid = document.getElementById('empSchedGrid');
        if (grid) {
            grid.innerHTML = html;
        }
    }

    window.empSchedOpen = function () {
        if (!modal) {
            return;
        }

        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        fetchWeek(null);
    };

    window.empSchedClose = function () {
        if (!modal) {
            return;
        }

        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    window.empSchedPrev = function () {
        if (weekStart) {
            fetchWeek(shiftWeek(weekStart, -7));
        }
    };

    window.empSchedNext = function () {
        if (weekStart) {
            fetchWeek(shiftWeek(weekStart, 7));
        }
    };

    window.empSchedJumpOpen = function () {
        const jump = document.getElementById('empSchedJump');
        if (!jump) {
            return;
        }

        if (typeof jump.showPicker === 'function') {
            jump.showPicker();
        } else {
            jump.focus();
        }
    };

    window.empSchedJumpTo = function (value) {
        if (value) {
            fetchWeek(value);
        }
    };

    window.empSchedOpenAdd = function (shiftId, date) {
        curShift = Number(shiftId);
        curDate = date;

        const clickedShift = (lastData?.shifts || []).find(function (shift) {
            return Number(shift.id) === curShift;
        });

        const subtitle = document.getElementById('empSchedAddSub');
        if (subtitle) {
            subtitle.textContent = dateLabel(date)
                + (clickedShift
                    ? ' • Mặc định: ' + clickedShift.name + ' (' + clickedShift.start + ' - ' + clickedShift.end + ')'
                    : '');
        }

        document.querySelectorAll('#empSchedShiftList .emp-sched-shift-cb').forEach(function (checkbox) {
            checkbox.checked = Number(checkbox.value) === curShift;
        });

        const assigned = (
            (lastData?.cells && lastData.cells[curShift + '_' + date]) || []
        ).map(function (assignment) {
            return String(assignment.employee_id);
        });

        document.querySelectorAll('#empSchedEmpList .emp-sched-emp-cb').forEach(function (checkbox) {
            checkbox.checked = assigned.includes(checkbox.value);
        });

        document.querySelectorAll('#empSchedEmpList .emp-sched-emp').forEach(function (label) {
            label.style.display = '';
        });

        const search = addModal?.querySelector('.emp-sched-search input');
        if (search) {
            search.value = '';
        }

        const repeat = document.getElementById('empSchedRepeat');
        const repeatOptions = document.getElementById('empSchedRepeatOpts');
        const end = document.getElementById('empSchedEnd');
        const holiday = document.getElementById('empSchedHoliday');

        if (repeat) {
            repeat.checked = false;
        }
        if (repeatOptions) {
            repeatOptions.style.display = 'none';
        }
        if (end) {
            end.value = '';
        }
        if (holiday) {
            holiday.checked = false;
        }

        const dateObject = new Date(date + 'T00:00:00');
        const weekday = dateObject.getDay() === 0 ? 7 : dateObject.getDay();

        document.querySelectorAll('.emp-sched-days button').forEach(function (button) {
            button.classList.toggle('on', Number(button.getAttribute('data-d')) === weekday);
        });

        updateShiftSelectionState();

        if (addModal) {
            addModal.classList.add('open');
        }
    };

    window.empSchedAddClose = function () {
        if (addModal) {
            addModal.classList.remove('open');
        }
    };

    window.empSchedToggleRepeat = function () {
        const repeat = document.getElementById('empSchedRepeat');
        const options = document.getElementById('empSchedRepeatOpts');

        if (repeat && options) {
            options.style.display = repeat.checked ? 'block' : 'none';
        }
    };

    window.empSchedToggleDay = function (button) {
        button.classList.toggle('on');
    };

    window.empSchedSelectAllDays = function () {
        document.querySelectorAll('.emp-sched-days button').forEach(function (button) {
            button.classList.add('on');
        });
    };

    window.empSchedEmpFilter = function (input) {
        const keyword = input.value.trim().toLowerCase();

        document.querySelectorAll('#empSchedEmpList .emp-sched-emp').forEach(function (label) {
            label.style.display = (label.getAttribute('data-search') || '').includes(keyword)
                ? ''
                : 'none';
        });
    };

    window.empSchedAddSave = function () {
        const shifts = selectedShifts();
        const employeeIds = selectedEmployeeIds();

        if (!shifts.length) {
            appToast('Hãy chọn ít nhất một ca làm việc', false);
            return;
        }

        if (!employeeIds.length) {
            appToast('Hãy chọn ít nhất một nhân viên', false);
            return;
        }

        const overlapMessage = validateSelectedShiftOverlap(shifts);
        if (overlapMessage) {
            appToast(overlapMessage, false);
            return;
        }

        const existingConflict = validateExistingSchedules(shifts, employeeIds);
        if (existingConflict) {
            appToast(existingConflict, false);
            return;
        }

        const repeat = Boolean(document.getElementById('empSchedRepeat')?.checked);
        const weekdays = repeat
            ? Array.from(document.querySelectorAll('.emp-sched-days button.on')).map(function (button) {
                return Number(button.getAttribute('data-d'));
            })
            : [];
        const endDate = document.getElementById('empSchedEnd')?.value || null;

        if (repeat && !weekdays.length) {
            appToast('Hãy chọn ít nhất một ngày lặp lại', false);
            return;
        }

        if (repeat && !endDate) {
            appToast('Hãy chọn ngày kết thúc lịch lặp lại', false);
            return;
        }

        const button = document.getElementById('empSchedAddSaveBtn');
        if (button) {
            button.disabled = true;
        }

        const requests = shifts.map(function (shift) {
            return fetch(STORE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({
                    shift_id: Number(shift.id),
                    date: curDate,
                    employee_ids: employeeIds,
                    repeat: repeat,
                    weekdays: weekdays,
                    end_date: endDate,
                    prevent_overlap: true
                })
            }).then(function (response) {
                return response.json().catch(function () {
                    return {};
                }).then(function (data) {
                    if (!response.ok || !data.ok) {
                        throw new Error(data.message || ('Không lưu được ca ' + shift.name));
                    }

                    return data;
                });
            });
        });

        Promise.all(requests)
            .then(function () {
                appToast('Đã lưu ' + shifts.length + ' ca làm việc', true);
                window.empSchedAddClose();
                fetchWeek(weekStart);
            })
            .catch(function (error) {
                appToast(error.message || 'Có lỗi xảy ra', false);
                fetchWeek(weekStart);
            })
            .finally(function () {
                if (button) {
                    button.disabled = false;
                }
            });
    };

    window.empSchedRemove = function (id) {
        fetch(DESTROY_URL + '/' + Number(id), {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': CSRF
            }
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                if (data.ok) {
                    fetchWeek(weekStart);
                } else {
                    appToast(data.message || 'Không xóa được', false);
                }
            })
            .catch(function () {
                appToast('Không xóa được', false);
            });
    };

    document.addEventListener('change', function (event) {
        if (event.target.matches('#empSchedShiftList .emp-sched-shift-cb')) {
            updateShiftSelectionState();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }

        if (addModal?.classList.contains('open')) {
            window.empSchedAddClose();
        } else if (modal?.classList.contains('open')) {
            window.empSchedClose();
        }
    });
})();
