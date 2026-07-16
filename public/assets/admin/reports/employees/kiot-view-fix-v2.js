/* APPLE_EMPLOYEE_REPORT_KIOT_VIEW_FIX_V2 */
(() => {
    const prefix = 'er';

    const $ = (selector, root = document) =>
        root.querySelector(selector);

    let scheduled = false;

    const parseDisplayedNumber = (value) => {
        const digits = String(value ?? '')
            .replace(/[^\d-]/g, '');

        const number = Number(digits || 0);

        return Number.isFinite(number)
            ? Math.max(0, number)
            : 0;
    };

    const niceMaximum = (value) => {
        const raw = Number(value || 0);

        if (raw <= 0) {
            return 1_000_000;
        }

        const power = 10 ** Math.floor(
            Math.log10(raw)
        );

        const normalized = raw / power;

        let step = 1;

        if (normalized > 1 && normalized <= 2) {
            step = 2;
        } else if (
            normalized > 2 &&
            normalized <= 5
        ) {
            step = 5;
        } else if (normalized > 5) {
            step = 10;
        }

        return step * power;
    };

    const formatAxisValue = (value) => {
        const number = Number(value || 0);

        if (number >= 1_000_000_000) {
            const amount = number / 1_000_000_000;

            return `${
                Number.isInteger(amount)
                    ? amount
                    : amount.toFixed(1)
            } tỷ`;
        }

        if (number >= 1_000_000) {
            const amount = number / 1_000_000;

            return `${
                Number.isInteger(amount)
                    ? amount
                    : amount.toFixed(1)
            } tr`;
        }

        if (number >= 1_000) {
            const amount = number / 1_000;

            return `${
                Number.isInteger(amount)
                    ? amount
                    : amount.toFixed(1)
            } ng`;
        }

        return number.toLocaleString('vi-VN');
    };

    const currentMode = () => {
        const reportButton =
            document.querySelector(
                '.er-pill[data-view="report"], '
                + '.ur-pill[data-view="report"]'
            );

        if (
            reportButton?.classList.contains('active')
        ) {
            return 'report';
        }

        const reportView = document.getElementById(
            `${prefix}ReportView`
        );

        if (
            reportView &&
            getComputedStyle(reportView).display !==
                'none'
        ) {
            return 'report';
        }

        return 'chart';
    };

    const ensureAxisLabel = (body, side) => {
        let label = body.querySelector(
            `.er-kv-axis-label.is-${side}`
        );

        if (!label) {
            label = document.createElement('span');
            label.className =
                `er-kv-axis-label is-${side}`;

            label.setAttribute(
                'aria-hidden',
                'true'
            );

            body.appendChild(label);
        }

        return label;
    };

    const syncChartFrame = () => {
        const body = document.getElementById(
            `${prefix}ChartBody`
        );

        if (!body) return;

        body.classList.add('er-kv-chart-frame');

        const valueSelectors = [
            `.${prefix}-bar-value`,
            '.er-bar-value',
            '.ur-bar-value',
        ].join(',');

        const values = [
            ...body.querySelectorAll(valueSelectors),
        ]
            .map((element) =>
                parseDisplayedNumber(
                    element.textContent
                )
            )
            .filter((value) => value > 0);

        const maximum = niceMaximum(
            values.length
                ? Math.max(...values)
                : 0
        );

        const left = ensureAxisLabel(
            body,
            'left'
        );

        const right = ensureAxisLabel(
            body,
            'right'
        );

        left.textContent = '0';
        right.textContent =
            formatAxisValue(maximum);
    };

    const forceDisplay = (
        element,
        value
    ) => {
        if (!element) return;

        const current =
            element.style.getPropertyValue(
                'display'
            );

        const priority =
            element.style.getPropertyPriority(
                'display'
            );

        if (
            current !== value ||
            priority !== 'important'
        ) {
            element.style.setProperty(
                'display',
                value,
                'important'
            );
        }
    };

    const syncMode = () => {
        const mode = currentMode();

        const main =
            document.querySelector(
                '.er-main, .ur-main'
            );

        const chartView =
            document.getElementById(
                `${prefix}ChartView`
            );

        const reportView =
            document.getElementById(
                `${prefix}ReportView`
            );

        const paper =
            document.getElementById(
                `${prefix}Paper`
            );

        const paperWrap = reportView
            ? reportView.querySelector(
                `.${prefix}-paper-wrap, `
                + '.er-paper-wrap, '
                + '.ur-paper-wrap'
            )
            : null;

        if (
            !main ||
            !chartView ||
            !reportView
        ) {
            return;
        }

        const isReport = mode === 'report';

        main.classList.toggle(
            'er-kv-report-mode',
            isReport
        );

        main.classList.toggle(
            'er-kv-chart-mode',
            !isReport
        );

        forceDisplay(
            chartView,
            isReport ? 'none' : 'block'
        );

        forceDisplay(
            reportView,
            isReport ? 'block' : 'none'
        );

        if (isReport) {
            forceDisplay(paperWrap, 'block');
            forceDisplay(paper, 'block');

            if (paper) {
                paper.style.setProperty(
                    'visibility',
                    'visible',
                    'important'
                );

                paper.style.setProperty(
                    'opacity',
                    '1',
                    'important'
                );
            }
        }

        syncChartFrame();
    };

    const scheduleSync = () => {
        if (scheduled) return;

        scheduled = true;

        requestAnimationFrame(() => {
            scheduled = false;
            syncMode();
        });
    };

    const boot = () => {
        const chartBody =
            document.getElementById(
                `${prefix}ChartBody`
            );

        document.addEventListener(
            'click',
            (event) => {
                if (
                    event.target.closest(
                        '.er-pill[data-view], '
                        + '.ur-pill[data-view]'
                    )
                ) {
                    setTimeout(scheduleSync, 0);
                    setTimeout(scheduleSync, 80);
                }
            },
            true
        );

        document
            .querySelectorAll(
                '.er-pill[data-view], '
                + '.ur-pill[data-view]'
            )
            .forEach((button) => {
                new MutationObserver(
                    scheduleSync
                ).observe(button, {
                    attributes: true,
                    attributeFilter: ['class'],
                });
            });

        if (chartBody) {
            new MutationObserver(
                scheduleSync
            ).observe(chartBody, {
                childList: true,
                subtree: true,
                characterData: true,
            });
        }

        scheduleSync();
        setTimeout(scheduleSync, 100);
        setTimeout(scheduleSync, 500);
    };

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            boot,
            { once: true }
        );
    } else {
        boot();
    }
})();
