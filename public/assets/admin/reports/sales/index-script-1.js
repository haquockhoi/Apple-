/* Tách từ resources/views/admin/reports/sales.blade.php */

document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector(
        '.sr-sidebar, .sales-report-sidebar, .report-sidebar, .sales-sidebar, aside'
    );

    if (!sidebar) {
        console.warn('Không tìm thấy cột bộ lọc Báo cáo bán hàng.');
        return;
    }

    const layout = sidebar.parentElement;

    const main =
        layout.querySelector(
            ':scope > .sr-main, ' +
            ':scope > .sales-report-main, ' +
            ':scope > .report-main, ' +
            ':scope > .sales-main, ' +
            ':scope > main, ' +
            ':scope > section'
        ) ||
        Array.from(layout.children).find(function (element) {
            return element !== sidebar;
        });

    if (!layout || !main) {
        console.warn('Không xác định được khung nội dung Báo cáo bán hàng.');
        return;
    }

    document.body.classList.add('apple-sales-page-lock');
    layout.classList.add('apple-sales-scroll-layout');
    sidebar.classList.add('apple-sales-fixed-sidebar');
    main.classList.add('apple-sales-scroll-main');

    function setSalesReportHeight() {
        const top = Math.max(0, Math.round(layout.getBoundingClientRect().top));
        const bottomGap = 0;

        layout.style.height =
            'calc(100vh - ' + (top + bottomGap) + 'px)';
    }

    setSalesReportHeight();

    window.addEventListener('resize', setSalesReportHeight);
});
