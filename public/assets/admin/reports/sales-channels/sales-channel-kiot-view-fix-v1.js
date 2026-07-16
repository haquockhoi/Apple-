/* APPLE_SALES_CHANNEL_REPORT_KIOT_VIEW_FIX_V1 */
(() => {
    const findByIdSuffix = (suffix) =>
        document.querySelector(`[id$="${suffix}"]`);

    const commonAncestor = (first, second) => {
        if (!first || !second) return null;

        let node = first;

        while (node) {
            if (node.contains(second)) {
                return node;
            }

            node = node.parentElement;
        }

        return null;
    };

    const forceDisplay = (element, value) => {
        if (!element) return;

        element.style.setProperty(
            'display',
            value,
            'important'
        );
    };

    const parseNumber = (value) => {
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

        const power =
            10 ** Math.floor(Math.log10(raw));

        const normalized = raw / power;

        if (normalized <= 1) return power;
        if (normalized <= 2) return 2 * power;
        if (normalized <= 5) return 5 * power;

        return 10 * power;
    };

    const formatAxisValue = (value) => {
        const number = Number(value || 0);

        if (number >= 1_000_000_000) {
            const amount =
                number / 1_000_000_000;

            return `${Number.isInteger(amount)
                ? amount
                : amount.toFixed(1)} tỷ`;
        }

        if (number >= 1_000_000) {
            const amount =
                number / 1_000_000;

            return `${Number.isInteger(amount)
                ? amount
                : amount.toFixed(1)} tr`;
        }

        if (number >= 1_000) {
            const amount =
                number / 1_000;

            return `${Number.isInteger(amount)
                ? amount
                : amount.toFixed(1)} ng`;
        }

        return number.toLocaleString('vi-VN');
    };

    const ensureAxisLabel = (body, side) => {
        let label = body.querySelector(
            `.salesChannelReportAxisLabel.is-${side}`
        );

        if (!label) {
            label = document.createElement('span');
            label.className =
                `salesChannelReportAxisLabel is-${side}`;

            label.setAttribute(
                'aria-hidden',
                'true'
            );

            body.appendChild(label);
        }

        return label;
    };

    const findViews = () => {
        const chartView =
            findByIdSuffix('ChartView');

        const reportView =
            findByIdSuffix('ReportView');

        const paper =
            findByIdSuffix('Paper');

        let chartBody =
            findByIdSuffix('ChartBody');

        if (!chartBody && chartView) {
            chartBody =
                chartView.querySelector(
                    '[class*="chart-body"], '
                    + '[class*="ChartBody"]'
                );
        }

        if (!chartBody) {
            chartBody = chartView;
        }

        const main =
            commonAncestor(
                chartView,
                reportView
            ) || chartView?.parentElement;

        return {
            main,
            chartView,
            reportView,
            paper,
            chartBody,
        };
    };

    const currentMode = (reportView) => {
        const reportButton =
            document.querySelector(
                '[data-view="report"].active, '
                + '[data-view="report"][aria-pressed="true"]'
            );

        if (reportButton) {
            return 'report';
        }

        if (
            reportView &&
            getComputedStyle(reportView).display !==
                'none'
        ) {
            return 'report';
        }

        return 'chart';
    };

    const syncPaperParents = (
        paper,
        reportView
    ) => {
        if (!paper || !reportView) return;

        let node = paper.parentElement;

        while (
            node &&
            node !== reportView
        ) {
            node.classList.add(
                'salesChannelReportFixPaperWrap'
            );

            forceDisplay(node, 'block');
            node = node.parentElement;
        }
    };

    const syncChartFrame = (chartBody) => {
        if (!chartBody) return;

        chartBody.classList.add(
            'salesChannelReportFixChartBody'
        );

        const values = [
            ...chartBody.querySelectorAll(
                '[class*="bar-value"], '
                + '[data-value]'
            ),
        ]
            .map((element) =>
                parseNumber(
                    element.dataset.value
                    ?? element.textContent
                )
            )
            .filter((value) => value > 0);

        const maximum = niceMaximum(
            values.length
                ? Math.max(...values)
                : 0
        );

        ensureAxisLabel(
            chartBody,
            'left'
        ).textContent = '0';

        ensureAxisLabel(
            chartBody,
            'right'
        ).textContent =
            formatAxisValue(maximum);
    };

    const sync = () => {
        const {
            main,
            chartView,
            reportView,
            paper,
            chartBody,
        } = findViews();

        if (
            !main ||
            !chartView ||
            !reportView
        ) {
            return;
        }

        const mode =
            currentMode(reportView);

        const isReport =
            mode === 'report';

        main.classList.add(
            'salesChannelReportFixMain'
        );

        main.classList.toggle(
            'is-report-mode',
            isReport
        );

        main.classList.toggle(
            'is-chart-mode',
            !isReport
        );

        chartView.classList.add(
            'salesChannelReportFixChartView'
        );

        reportView.classList.add(
            'salesChannelReportFixReportView'
        );

        if (paper) {
            paper.classList.add(
                'salesChannelReportFixPaper'
            );
        }

        forceDisplay(
            chartView,
            isReport ? 'none' : 'block'
        );

        forceDisplay(
            reportView,
            isReport ? 'block' : 'none'
        );

        if (isReport) {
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

            syncPaperParents(
                paper,
                reportView
            );
        }

        syncChartFrame(chartBody);
    };

    let scheduled = false;

    const scheduleSync = () => {
        if (scheduled) return;

        scheduled = true;

        requestAnimationFrame(() => {
            scheduled = false;
            sync();
        });
    };

    const boot = () => {
        document.addEventListener(
            'click',
            (event) => {
                if (
                    event.target.closest(
                        '[data-view="chart"], '
                        + '[data-view="report"]'
                    )
                ) {
                    setTimeout(
                        scheduleSync,
                        0
                    );

                    setTimeout(
                        scheduleSync,
                        100
                    );
                }
            },
            true
        );

        const root =
            document.querySelector('main')
            || document.body;

        new MutationObserver(
            scheduleSync
        ).observe(root, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: [
                'class',
                'style',
                'hidden',
                'aria-pressed',
            ],
        });

        scheduleSync();
        setTimeout(scheduleSync, 100);
        setTimeout(scheduleSync, 500);
    };

    if (
        document.readyState === 'loading'
    ) {
        document.addEventListener(
            'DOMContentLoaded',
            boot,
            { once: true }
        );
    } else {
        boot();
    }
})();
