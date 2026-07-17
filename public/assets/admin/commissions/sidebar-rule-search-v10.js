/* APPLE_COMMISSION_SIDEBAR_SCROLL_ONLY_V11 */
(() => {
    'use strict';

    const getSidebar = () =>
        document.querySelector('.cm-sidebar');

    let heightFrame = 0;

    function syncSidebarHeight() {
        const sidebar = getSidebar();

        if (!sidebar) return;

        window.cancelAnimationFrame(heightFrame);

        heightFrame = window.requestAnimationFrame(() => {
            const rect = sidebar.getBoundingClientRect();
            const computed = window.getComputedStyle(sidebar);
            const stickyTop =
                Number.parseFloat(computed.top) || 116;

            const visibleTop = Math.max(
                8,
                stickyTop,
                rect.top
            );

            const availableHeight = Math.max(
                260,
                window.innerHeight - visibleTop - 14
            );

            sidebar.style.setProperty(
                '--cm-sidebar-live-height',
                `${availableHeight}px`
            );
        });
    }

    function bindSidebarWheel() {
        const sidebar = getSidebar();

        if (
            !sidebar ||
            sidebar.dataset.scrollOnlyV11 === '1'
        ) {
            return;
        }

        sidebar.dataset.scrollOnlyV11 = '1';

        sidebar.addEventListener(
            'wheel',
            (event) => {
                if (
                    Math.abs(event.deltaY) <=
                    Math.abs(event.deltaX)
                ) {
                    return;
                }

                if (
                    sidebar.scrollHeight <=
                    sidebar.clientHeight + 1
                ) {
                    return;
                }

                event.preventDefault();
                event.stopPropagation();

                sidebar.scrollTop += event.deltaY;
            },
            {
                passive: false,
            }
        );
    }

    function init() {
        bindSidebarWheel();
        syncSidebarHeight();
    }

    document.addEventListener(
        'DOMContentLoaded',
        init,
        { once: true }
    );

    window.addEventListener(
        'resize',
        syncSidebarHeight
    );

    window.addEventListener(
        'scroll',
        syncSidebarHeight,
        { passive: true }
    );

    if (document.readyState !== 'loading') {
        init();
    }
})();
