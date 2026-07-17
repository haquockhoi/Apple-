/* APPLE_SCHEDULE_TIME_PICKER_24H_V1 */
(function () {
    'use strict';

    var fields = [
        'lvChildShiftStart',
        'lvChildShiftEnd',
        'lvChildCheckinStart',
        'lvChildCheckinEnd'
    ];

    var menu = null;
    var activeInput = null;

    function pad(number) {
        return String(number).padStart(2, '0');
    }

    function createTimes() {
        var result = [];

        for (var hour = 0; hour < 24; hour += 1) {
            for (var minute = 0; minute < 60; minute += 15) {
                result.push(
                    pad(hour) + ':' + pad(minute)
                );
            }
        }

        return result;
    }

    function normalizeTime(value) {
        value = String(value || '')
            .trim()
            .replace(/[^\d:]/g, '');

        var hour;
        var minute;

        if (!value) {
            return '';
        }

        if (value.includes(':')) {
            var parts = value.split(':');

            hour = Number(parts[0]);
            minute = Number(parts[1] || 0);
        } else if (value.length <= 2) {
            hour = Number(value);
            minute = 0;
        } else if (value.length === 3) {
            hour = Number(value.slice(0, 1));
            minute = Number(value.slice(1));
        } else {
            hour = Number(value.slice(0, 2));
            minute = Number(value.slice(2, 4));
        }

        if (
            !Number.isFinite(hour) ||
            !Number.isFinite(minute) ||
            hour < 0 ||
            hour > 23 ||
            minute < 0 ||
            minute > 59
        ) {
            return '';
        }

        minute = Math.round(minute / 15) * 15;

        if (minute === 60) {
            minute = 0;
            hour = (hour + 1) % 24;
        }

        return pad(hour) + ':' + pad(minute);
    }

    function createMenu() {
        if (menu) {
            return;
        }

        menu = document.createElement('div');
        menu.className = 'lv-time-picker-menu';
        menu.hidden = true;

        createTimes().forEach(function (time) {
            var option = document.createElement('button');

            option.type = 'button';
            option.className = 'lv-time-picker-option';
            option.textContent = time;
            option.dataset.time = time;

            option.addEventListener(
                'pointerdown',
                function (event) {
                    event.preventDefault();
                }
            );

            option.addEventListener(
                'click',
                function () {
                    selectTime(time);
                }
            );

            menu.appendChild(option);
        });

        document.body.appendChild(menu);
    }

    function positionMenu() {
        if (!menu || !activeInput || menu.hidden) {
            return;
        }

        var rect = activeInput.getBoundingClientRect();
        var width = Math.max(rect.width, 110);
        var height = 250;

        var top = rect.bottom + 5;

        if (top + height > window.innerHeight - 8) {
            top = Math.max(
                8,
                rect.top - height - 5
            );
        }

        var left = Math.min(
            rect.left,
            window.innerWidth - width - 8
        );

        menu.style.width = width + 'px';
        menu.style.left = Math.max(8, left) + 'px';
        menu.style.top = top + 'px';
    }

    function markSelected() {
        var current = activeInput
            ? normalizeTime(activeInput.value)
            : '';

        menu
            .querySelectorAll('.lv-time-picker-option')
            .forEach(function (option) {
                option.classList.toggle(
                    'is-selected',
                    option.dataset.time === current
                );
            });
    }

    function openMenu(input) {
        createMenu();

        activeInput = input;
        markSelected();

        menu.hidden = false;
        positionMenu();

        requestAnimationFrame(function () {
            var selected = menu.querySelector(
                '.lv-time-picker-option.is-selected'
            );

            if (selected) {
                selected.scrollIntoView({
                    block: 'center'
                });
            }
        });
    }

    function closeMenu() {
        if (menu) {
            menu.hidden = true;
        }

        activeInput = null;
    }

    function selectTime(time) {
        if (!activeInput) {
            return;
        }

        activeInput.value = time;

        activeInput.dispatchEvent(
            new Event('input', {
                bubbles: true
            })
        );

        activeInput.dispatchEvent(
            new Event('change', {
                bubbles: true
            })
        );

        closeMenu();
    }

    function setupInput(input) {
        input.type = 'text';
        input.inputMode = 'numeric';
        input.autocomplete = 'off';
        input.placeholder = 'HH:mm';

        input.addEventListener(
            'focus',
            function () {
                openMenu(input);
            }
        );

        input.addEventListener(
            'click',
            function () {
                openMenu(input);
            }
        );

        input.addEventListener(
            'blur',
            function () {
                setTimeout(function () {
                    var normalized = normalizeTime(
                        input.value
                    );

                    if (normalized) {
                        input.value = normalized;

                        input.dispatchEvent(
                            new Event('change', {
                                bubbles: true
                            })
                        );
                    }

                    closeMenu();
                }, 80);
            }
        );

        input.addEventListener(
            'keydown',
            function (event) {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    closeMenu();
                    input.blur();
                }

                if (event.key === 'Enter') {
                    event.preventDefault();

                    var normalized = normalizeTime(
                        input.value
                    );

                    if (normalized) {
                        selectTime(normalized);
                    }
                }
            }
        );
    }

    function initialize() {
        var inputs = fields
            .map(function (id) {
                return document.getElementById(id);
            })
            .filter(Boolean);

        if (inputs.length !== fields.length) {
            return;
        }

        inputs.forEach(setupInput);
        createMenu();

        document.addEventListener(
            'pointerdown',
            function (event) {
                if (
                    menu &&
                    !menu.hidden &&
                    activeInput &&
                    !menu.contains(event.target) &&
                    event.target !== activeInput
                ) {
                    closeMenu();
                }
            }
        );

        window.addEventListener(
            'resize',
            positionMenu
        );

        window.addEventListener(
            'scroll',
            positionMenu,
            true
        );
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialize
        );
    } else {
        initialize();
    }
})();
