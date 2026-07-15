/* APPLE_PRODUCT_REPORT_KIOT_UI_V2 */
(() => {
    const getMode = () => {
        const main = document.querySelector('.pr-main');

        if (main?.classList.contains('report-mode')) {
            return 'report';
        }

        const reportButton = document.querySelector(
            '.pr-pill[data-view="report"]'
        );

        if (reportButton?.classList.contains('active')) {
            return 'report';
        }

        return 'chart';
    };

    const syncUi = () => {
        const mode = getMode();
        const page = document.querySelector('.pr-page');
        const main = document.querySelector('.pr-main');
        const exportButton = document.querySelector('.pr-export');

        page?.classList.toggle(
            'pr-ui-report-mode',
            mode === 'report'
        );

        page?.classList.toggle(
            'pr-ui-chart-mode',
            mode === 'chart'
        );

        if (exportButton) {
            exportButton.hidden = mode !== 'report';
            exportButton.style.display =
                mode === 'report' ? 'flex' : 'none';
        }

        if (main) {
            main.style.overflow =
                mode === 'report' ? 'auto' : 'visible';
        }
    };

    const boot = () => {
        const main = document.querySelector('.pr-main');

        document
            .querySelectorAll('.pr-pill[data-view]')
            .forEach((button) => {
                button.addEventListener('click', () => {
                    window.requestAnimationFrame(syncUi);
                    window.setTimeout(syncUi, 50);
                });
            });

        if (main) {
            const observer = new MutationObserver(syncUi);

            observer.observe(main, {
                attributes: true,
                attributeFilter: ['class', 'style'],
            });
        }

        syncUi();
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
