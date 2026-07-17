/* APPLE_TIMESHEET_RESPONSIVE_V1 */
(function () {
    function applyLayout() {
        if (!document.querySelector('.ts-page')) return;

        document.body.classList.add('ts-responsive-ready');

        const main = document.querySelector('main.kiot-admin-main');
        if (main) main.classList.add('ts-responsive-main');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', applyLayout, { once: true });
    } else {
        applyLayout();
    }
})();
