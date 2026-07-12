/* Tách từ resources/views/admin/dashboard.blade.php */

/* DASHBOARD_ACTIVITY_HEIGHT_FIX */
(() => {
    const resizeActivityPanel = () => {
        const panel = document.querySelector('.kvdb-side');

        if (!panel) {
            return;
        }

        if (window.innerWidth <= 1250) {
            panel.style.removeProperty('--kvdb-activity-height');
            return;
        }

        const panelTop = panel.getBoundingClientRect().top;
        const availableHeight = Math.max(
            440,
            window.innerHeight - panelTop - 18
        );

        panel.style.setProperty(
            '--kvdb-activity-height',
            `${availableHeight}px`
        );
    };

    window.addEventListener('load', resizeActivityPanel);
    window.addEventListener('resize', resizeActivityPanel);

    requestAnimationFrame(resizeActivityPanel);
})();
