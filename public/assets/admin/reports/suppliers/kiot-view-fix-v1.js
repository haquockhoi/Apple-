/* APPLE_SUPPLIER_REPORT_KIOT_VIEW_FIX_V1 */
(() => {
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

        const power = 10 ** Math.floor(Math.log10(raw));
        const normalized = raw / power;

        let step = 1;

        if (normalized > 1 && normalized <= 2) {
            step = 2;
        } else if (normalized > 2 && normalized <= 5) {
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

            return `${Number.isInteger(amount)
                ? amount
                : amount.toFixed(1)} tỷ`;
        }

        if (number >= 1_000_000) {
            const amount = number / 1_000_000;

            return `${Number.isInteger(amount)
                ? amount
                : amount.toFixed(1)} tr`;
        }

        if (number >= 1_000) {
            const amount = number / 1_000;

            return `${Number.isInteger(amount)
                ? amount
                : amount.toFixed(1)} ng`;
        }

        return number.toLocaleString('vi-VN');
    };

    const currentMode = () => {
        const reportButton = $(
            '.sr-pill[data-view="report"]'
        );

        if (reportButton?.classList.contains('active')) {
            return 'report';
        }

        return 'chart';
    };

    const ensureAxisLabel = (body, side) => {
        let label = body.querySelector(
            `.sr-kv-axis-label.is-${side}`
        );

        if (!label) {
            label = document.createElement('span');
            label.className =
                `sr-kv-axis-label is-${side}`;
            label.setAttribute('aria-hidden', 'true');
            body.appendChild(label);
        }

        return label;
    };

    const syncChartFrame = () => {
        const body = $('#srChartBody');

        if (!body) return;

        body.classList.add('sr-kv-chart-frame');

        const values = [
            ...body.querySelectorAll('.sr-bar-value'),
        ]
            .map((element) =>
                parseDisplayedNumber(element.textContent)
            )
            .filter((value) => value > 0);

        const maximum = niceMaximum(
            values.length ? Math.max(...values) : 0
        );

        const left = ensureAxisLabel(body, 'left');
        const right = ensureAxisLabel(body, 'right');

        if (left.textContent !== '0') {
            left.textContent = '0';
        }

        const rightText = formatAxisValue(maximum);

        if (right.textContent !== rightText) {
            right.textContent = rightText;
        }
    };

    const forceDisplay = (element, value) => {
        if (!element) return;

        const current = element.style.getPropertyValue(
            'display'
        );

        const priority = element.style.getPropertyPriority(
            'display'
        );

        if (current !== value || priority !== 'important') {
            element.style.setProperty(
                'display',
                value,
                'important'
            );
        }
    };

    const syncMode = () => {
        const mode = currentMode();
        const main = $('.sr-main');
        const chartView = $('#srChartView');
        const reportView = $('#srReportView');
        const paperWrap = reportView
            ? $('.sr-paper-wrap', reportView)
            : null;
        const paper = $('#srPaper');

        if (!main || !chartView || !reportView) return;

        const isReport = mode === 'report';

        main.classList.toggle(
            'sr-kv-report-mode',
            isReport
        );

        main.classList.toggle(
            'sr-kv-chart-mode',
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
        const chartBody = $('#srChartBody');

        document.addEventListener(
            'click',
            (event) => {
                if (
                    event.target.closest(
                        '.sr-pill[data-view]'
                    )
                ) {
                    setTimeout(scheduleSync, 0);
                    setTimeout(scheduleSync, 80);
                }
            },
            true
        );

        document
            .querySelectorAll('.sr-pill[data-view]')
            .forEach((button) => {
                new MutationObserver(scheduleSync).observe(
                    button,
                    {
                        attributes: true,
                        attributeFilter: ['class'],
                    }
                );
            });

        if (chartBody) {
            new MutationObserver(scheduleSync).observe(
                chartBody,
                {
                    childList: true,
                    subtree: true,
                    characterData: true,
                }
            );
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
