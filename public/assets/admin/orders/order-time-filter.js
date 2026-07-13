/* Tách từ resources/views/admin/orders/index.blade.php */

(() => {
    const state = {
        visibleMonth: null,
        draftFrom: null,
        draftTo: null,
        originalFrom: null,
        originalTo: null,
        preset: 'all',
        previousTimeMode: null,
        previousDateFrom: '',
        previousDateTo: ''
    };

    const monthNames = [
        'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4',
        'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8',
        'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
    ];

    const weekNames = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

    function cloneDate(date) {
        return date
            ? new Date(date.getFullYear(), date.getMonth(), date.getDate())
            : null;
    }

    function normalizeDate(date) {
        return new Date(
            date.getFullYear(),
            date.getMonth(),
            date.getDate()
        );
    }

    function parseIso(value) {
        if (!value) return null;

        const parts = value.split('-').map(Number);

        if (parts.length !== 3 || parts.some(Number.isNaN)) {
            return null;
        }

        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function toIso(date) {
        if (!date) return '';

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function toDisplay(date) {
        if (!date) return '--/--/----';

        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');

        return `${day}/${month}/${date.getFullYear()}`;
    }

    function sameDate(first, second) {
        return first &&
            second &&
            first.getFullYear() === second.getFullYear() &&
            first.getMonth() === second.getMonth() &&
            first.getDate() === second.getDate();
    }

    function isBetween(date, from, to) {
        if (!date || !from || !to) return false;

        const value = normalizeDate(date).getTime();

        return value > normalizeDate(from).getTime() &&
            value < normalizeDate(to).getTime();
    }

    function addDays(date, amount) {
        const result = cloneDate(date);
        result.setDate(result.getDate() + amount);
        return result;
    }

    function startOfWeek(date) {
        const result = cloneDate(date);
        const mondayOffset = (result.getDay() + 6) % 7;

        result.setDate(result.getDate() - mondayOffset);

        return result;
    }

    function endOfWeek(date) {
        return addDays(startOfWeek(date), 6);
    }

    function startOfMonth(date) {
        return new Date(date.getFullYear(), date.getMonth(), 1);
    }

    function endOfMonth(date) {
        return new Date(date.getFullYear(), date.getMonth() + 1, 0);
    }

    function startOfQuarter(date) {
        const quarterMonth = Math.floor(date.getMonth() / 3) * 3;

        return new Date(date.getFullYear(), quarterMonth, 1);
    }

    function endOfQuarter(date) {
        const start = startOfQuarter(date);

        return new Date(start.getFullYear(), start.getMonth() + 3, 0);
    }

    function positionPopup(popup, trigger, preferredWidth) {
        popup.style.visibility = 'hidden';
        popup.classList.add('open');

        const rect = trigger.getBoundingClientRect();
        const width = Math.min(
            preferredWidth,
            window.innerWidth - 24
        );

        let left = rect.right + 10;
        let top = rect.top - 6;

        if (left + width > window.innerWidth - 12) {
            left = Math.max(12, rect.left);
        }

        const popupHeight = popup.offsetHeight;

        if (top + popupHeight > window.innerHeight - 12) {
            top = Math.max(
                12,
                window.innerHeight - popupHeight - 12
            );
        }

        popup.style.width = `${width}px`;
        popup.style.left = `${left}px`;
        popup.style.top = `${top}px`;
        popup.style.visibility = 'visible';
    }

    function setVisualMode(mode) {
        const quickDot =
            document.getElementById('orderTimeQuickTimeDot');

        const customDot =
            document.getElementById('orderTimeCustomTimeDot');

        quickDot?.classList.toggle('active', mode === 'quick');
        customDot?.classList.toggle('active', mode === 'custom');
    }

    function updateSelectedPreset() {
        document
            .querySelectorAll('#orderTimeQuickTimePopup [data-preset]')
            .forEach(button => {
                button.classList.toggle(
                    'selected',
                    button.dataset.preset === state.preset
                );
            });
    }

    function hidePopup(id) {
        document.getElementById(id)?.classList.remove('open');
    }

    window.orderTimeCloseTimePopups = function () {
        const customPopup =
            document.getElementById('orderTimeCustomCalendarPopup');

        const customWasOpen =
            customPopup?.classList.contains('open');

        hidePopup('orderTimeQuickTimePopup');
        hidePopup('orderTimeCustomCalendarPopup');

        const allRadio =
            document.getElementById('orderTimeTimeAll');

        const customRadio =
            document.getElementById('orderTimeTimeCustom');

        const fromInput =
            document.getElementById('orderTimeDateFrom');

        const toInput =
            document.getElementById('orderTimeDateTo');

        /*
         * Popup lịch đang mở nhưng chưa nhấn Áp dụng:
         * khôi phục lựa chọn thật trước khi mở.
         */
        if (customWasOpen && state.previousTimeMode !== null) {
            const restoreCustom =
                state.previousTimeMode === 'custom';

            if (allRadio) {
                allRadio.checked = !restoreCustom;
            }

            if (customRadio) {
                customRadio.checked = restoreCustom;
            }

            if (fromInput) {
                fromInput.value = state.previousDateFrom || '';
            }

            if (toInput) {
                toInput.value = state.previousDateTo || '';
            }
        }

        state.previousTimeMode = null;
        state.previousDateFrom = '';
        state.previousDateTo = '';

        const isCustom = customRadio?.checked === true;

        setVisualMode(isCustom ? 'custom' : 'quick');
    };

    window.orderTimeOpenQuickTime = function (event) {
        event?.preventDefault();
        event?.stopPropagation();

        const popup =
            document.getElementById('orderTimeQuickTimePopup');

        const trigger =
            document.getElementById('orderTimeQuickTimeButton');

        const wasOpen = popup.classList.contains('open');

        orderTimeCloseTimePopups();

        if (wasOpen) return;

        setVisualMode('quick');
        updateSelectedPreset();
        positionPopup(popup, trigger, 710);
    };

    window.orderTimeOpenCustomCalendar = function (event) {
        event?.preventDefault();
        event?.stopPropagation();

        const popup =
            document.getElementById('orderTimeCustomCalendarPopup');

        const trigger =
            document.getElementById('orderTimeCustomTimeButton');

        const allRadio =
            document.getElementById('orderTimeTimeAll');

        const customRadio =
            document.getElementById('orderTimeTimeCustom');

        const fromInput =
            document.getElementById('orderTimeDateFrom');

        const toInput =
            document.getElementById('orderTimeDateTo');

        const wasOpen =
            popup?.classList.contains('open');

        /*
         * Nhấn lần hai:
         * đóng popup và khôi phục dấu tick trước khi mở.
         */
        if (wasOpen) {
            orderTimeCloseTimePopups();
            return;
        }

        /*
         * Đóng popup khác trước, sau đó mới ghi nhớ trạng thái.
         */
        orderTimeCloseTimePopups();

        state.previousTimeMode =
            customRadio?.checked ? 'custom' : 'quick';

        state.previousDateFrom =
            fromInput?.value || '';

        state.previousDateTo =
            toInput?.value || '';

        /*
         * Chuyển trạng thái radio thật sang Tùy chỉnh khi mở.
         */
        if (allRadio) {
            allRadio.checked = false;
        }

        if (customRadio) {
            customRadio.checked = true;
        }

        state.originalFrom =
            parseIso(state.previousDateFrom);

        state.originalTo =
            parseIso(state.previousDateTo);

        state.draftFrom =
            cloneDate(state.originalFrom);

        state.draftTo =
            cloneDate(state.originalTo);

        const baseDate =
            state.draftFrom || new Date();

        state.visibleMonth = new Date(
            baseDate.getFullYear(),
            baseDate.getMonth(),
            1
        );

        setVisualMode('custom');
        orderTimeRenderCalendars();
        positionPopup(popup, trigger, 610);
    };

    function presetRange(preset) {
        const today = normalizeDate(new Date());

        switch (preset) {
            case 'today':
                return [today, today];

            case 'yesterday': {
                const yesterday = addDays(today, -1);
                return [yesterday, yesterday];
            }

            case 'this_week':
                return [startOfWeek(today), endOfWeek(today)];

            case 'last_week': {
                const lastWeek = addDays(startOfWeek(today), -7);
                return [lastWeek, addDays(lastWeek, 6)];
            }

            case 'last_7_days':
                return [addDays(today, -6), today];

            case 'this_month':
                return [startOfMonth(today), endOfMonth(today)];

            case 'last_month': {
                const lastMonth = new Date(
                    today.getFullYear(),
                    today.getMonth() - 1,
                    1
                );

                return [
                    startOfMonth(lastMonth),
                    endOfMonth(lastMonth)
                ];
            }

            case 'last_30_days':
                return [addDays(today, -29), today];

            case 'this_quarter':
                return [startOfQuarter(today), endOfQuarter(today)];

            case 'last_quarter': {
                const previousQuarter = new Date(
                    today.getFullYear(),
                    today.getMonth() - 3,
                    1
                );

                return [
                    startOfQuarter(previousQuarter),
                    endOfQuarter(previousQuarter)
                ];
            }

            case 'this_year':
                return [
                    new Date(today.getFullYear(), 0, 1),
                    new Date(today.getFullYear(), 11, 31)
                ];

            case 'last_year':
                return [
                    new Date(today.getFullYear() - 1, 0, 1),
                    new Date(today.getFullYear() - 1, 11, 31)
                ];

            default:
                return [null, null];
        }
    }

    window.orderTimeChoosePreset = function (preset, label) {
        const allRadio =
            document.getElementById('orderTimeTimeAll');

        const customRadio =
            document.getElementById('orderTimeTimeCustom');

        const fromInput =
            document.getElementById('orderTimeDateFrom');

        const toInput =
            document.getElementById('orderTimeDateTo');

        const labelElement =
            document.getElementById('orderTimeQuickTimeLabel');

        state.preset = preset;

        if (labelElement) {
            labelElement.textContent = label;
        }

        if (preset === 'all') {
            allRadio.checked = true;
            customRadio.checked = false;
            fromInput.value = '';
            toInput.value = '';
        } else {
            const [from, to] = presetRange(preset);

            allRadio.checked = false;
            customRadio.checked = true;
            fromInput.value = toIso(from);
            toInput.value = toIso(to);
        }

        setVisualMode('quick');
        updateSelectedPreset();
        orderTimeCloseTimePopups();

        if (typeof window.applyOrderFilters === 'function') {
            window.applyOrderFilters();
        }
    };

    function monthHtml(monthDate, side) {
        const year = monthDate.getFullYear();
        const month = monthDate.getMonth();
        const firstDay = new Date(year, month, 1);
        const mondayIndex = (firstDay.getDay() + 6) % 7;
        const gridStart = addDays(firstDay, -mondayIndex);

        let days = '';

        for (let index = 0; index < 42; index++) {
            const date = addDays(gridStart, index);
            const iso = toIso(date);

            const classes = ['orderDelivery-calendar-day'];

            if (date.getMonth() !== month) {
                classes.push('other-month');
            }

            if (isBetween(date, state.draftFrom, state.draftTo)) {
                classes.push('in-range');
            }

            if (sameDate(date, state.draftFrom)) {
                classes.push('range-start');
            }

            if (sameDate(date, state.draftTo)) {
                classes.push('range-end');
            }

            days += `
                <button
                    type="button"
                    class="${classes.join(' ')}"
                    data-date="${iso}"
                    onclick="orderTimeCalendarPickDate('${iso}')"
                >
                    ${date.getDate()}
                </button>
            `;
        }

        const previousButton = side === 'left'
            ? `
                <button
                    type="button"
                    class="orderDelivery-calendar-nav"
                    onclick="orderTimeCalendarMoveMonth(-1)"
                    aria-label="Tháng trước"
                >
                    ‹
                </button>
            `
            : '<span></span>';

        const nextButton = side === 'right'
            ? `
                <button
                    type="button"
                    class="orderDelivery-calendar-nav"
                    onclick="orderTimeCalendarMoveMonth(1)"
                    aria-label="Tháng sau"
                >
                    ›
                </button>
            `
            : '<span></span>';

        return `
            <div class="orderDelivery-calendar-header">
                ${previousButton}

                <strong>
                    ${monthNames[month]} ${year}
                </strong>

                ${nextButton}
            </div>

            <div class="orderDelivery-calendar-weekdays">
                ${weekNames.map(name => `<span>${name}</span>`).join('')}
            </div>

            <div class="orderDelivery-calendar-days">
                ${days}
            </div>
        `;
    }

    window.orderTimeRenderCalendars = function () {
        if (!state.visibleMonth) {
            const today = new Date();

            state.visibleMonth = new Date(
                today.getFullYear(),
                today.getMonth(),
                1
            );
        }

        const leftMonth = state.visibleMonth;
        const rightMonth = new Date(
            leftMonth.getFullYear(),
            leftMonth.getMonth() + 1,
            1
        );

        const left =
            document.getElementById('orderTimeCalendarMonthLeft');

        const right =
            document.getElementById('orderTimeCalendarMonthRight');

        if (left) left.innerHTML = monthHtml(leftMonth, 'left');
        if (right) right.innerHTML = monthHtml(rightMonth, 'right');

        const fromText =
            document.getElementById('orderTimeCalendarFromText');

        const toText =
            document.getElementById('orderTimeCalendarToText');

        const applyButton =
            document.getElementById('orderTimeCalendarApplyButton');

        if (fromText) {
            fromText.textContent = toDisplay(state.draftFrom);
        }

        if (toText) {
            toText.textContent = toDisplay(state.draftTo);
        }

        if (applyButton) {
            applyButton.disabled = !state.draftFrom || !state.draftTo;
        }
    };

    window.orderTimeCalendarMoveMonth = function (amount) {
        state.visibleMonth = new Date(
            state.visibleMonth.getFullYear(),
            state.visibleMonth.getMonth() + amount,
            1
        );

        orderTimeRenderCalendars();
    };

    window.orderTimeCalendarPickDate = function (iso) {
        const selected = parseIso(iso);

        if (
            !state.draftFrom ||
            (state.draftFrom && state.draftTo)
        ) {
            state.draftFrom = selected;
            state.draftTo = null;
        } else if (
            selected.getTime() < state.draftFrom.getTime()
        ) {
            state.draftTo = state.draftFrom;
            state.draftFrom = selected;
        } else {
            state.draftTo = selected;
        }

        orderTimeRenderCalendars();
    };

    window.orderTimeCalendarChooseToday = function () {
        const today = normalizeDate(new Date());

        state.draftFrom = today;
        state.draftTo = today;
        state.visibleMonth = new Date(
            today.getFullYear(),
            today.getMonth(),
            1
        );

        orderTimeRenderCalendars();
    };

    window.orderTimeApplyCustomCalendar = function () {
        if (!state.draftFrom || !state.draftTo) {
            return;
        }

        const allRadio =
            document.getElementById('orderTimeTimeAll');

        const customRadio =
            document.getElementById('orderTimeTimeCustom');

        const fromInput =
            document.getElementById('orderTimeDateFrom');

        const toInput =
            document.getElementById('orderTimeDateTo');

        allRadio.checked = false;
        customRadio.checked = true;
        fromInput.value = toIso(state.draftFrom);
        toInput.value = toIso(state.draftTo);

        state.preset = 'custom';


        /*
         * Người dùng đã nhấn Áp dụng:
         * xác nhận trạng thái Tùy chỉnh, không hoàn tác khi đóng.
         */
        state.previousTimeMode = null;
        state.previousDateFrom = '';
        state.previousDateTo = '';

        setVisualMode('custom');
        orderTimeCloseTimePopups();

        if (typeof window.applyOrderFilters === 'function') {
            window.applyOrderFilters();
        }
    };

    document.addEventListener('click', event => {
        const quickPopup =
            document.getElementById('orderTimeQuickTimePopup');

        const calendarPopup =
            document.getElementById('orderTimeCustomCalendarPopup');

        const quickButton =
            document.getElementById('orderTimeQuickTimeButton');

        const customButton =
            document.getElementById('orderTimeCustomTimeButton');

        if (
            !quickPopup?.contains(event.target) &&
            !calendarPopup?.contains(event.target) &&
            !quickButton?.contains(event.target) &&
            !customButton?.contains(event.target)
        ) {
            orderTimeCloseTimePopups();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            orderTimeCloseTimePopups();
        }
    });

    window.addEventListener('resize', orderTimeCloseTimePopups);
    window.addEventListener('scroll', orderTimeCloseTimePopups, true);

    document.addEventListener('DOMContentLoaded', () => {
        const isCustom =
            document.getElementById('orderTimeTimeCustom')?.checked;

        state.preset = isCustom ? 'custom' : 'all';
        setVisualMode(isCustom ? 'custom' : 'quick');
        updateSelectedPreset();
    });
})();


/* APPLE_ORDER_TIME_POPUP_BINDING_BEGIN */
document.addEventListener('DOMContentLoaded', function () {
    const quickButton =
        document.getElementById('orderTimeQuickTimeButton');

    const customButton =
        document.getElementById('orderTimeCustomTimeButton');

    const quickPopup =
        document.getElementById('orderTimeQuickTimePopup');

    const customPopup =
        document.getElementById(
            'orderTimeCustomCalendarPopup'
        );

    quickButton?.addEventListener(
        'click',
        function (event) {
            window.orderTimeOpenQuickTime(event);
        }
    );

    customButton?.addEventListener(
        'click',
        function (event) {
            window.orderTimeOpenCustomCalendar(event);
        }
    );

    quickPopup?.addEventListener(
        'click',
        function (event) {
            event.stopPropagation();

            const presetButton =
                event.target.closest(
                    'button[data-preset]'
                );

            if (!presetButton) {
                return;
            }

            window.orderTimeChoosePreset(
                presetButton.dataset.preset,
                presetButton.textContent.trim()
            );
        }
    );

    customPopup?.addEventListener(
        'click',
        function (event) {
            event.stopPropagation();
        }
    );

    customPopup
        ?.querySelector(
            '.orderDelivery-calendar-today'
        )
        ?.addEventListener(
            'click',
            function () {
                window.orderTimeCalendarChooseToday();
            }
        );

    customPopup
        ?.querySelector(
            '.orderDelivery-calendar-cancel'
        )
        ?.addEventListener(
            'click',
            function () {
                window.orderTimeCloseTimePopups();
            }
        );

    document
        .getElementById(
            'orderTimeCalendarApplyButton'
        )
        ?.addEventListener(
            'click',
            function () {
                window.orderTimeApplyCustomCalendar();
            }
        );

    /*
     * Mặc định lọc theo tháng hiện tại.
     */
    window.orderTimeChoosePreset(
        'this_month',
        'Tháng này'
    );
});
/* APPLE_ORDER_TIME_POPUP_BINDING_END */
