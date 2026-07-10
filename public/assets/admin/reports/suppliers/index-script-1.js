/* Tách từ resources/views/admin/reports/suppliers.blade.php */

document.addEventListener('DOMContentLoaded', function () {
    function findExportContainer() {
        const exportButton =
            document.getElementById('srExportBtn') ||
            [...document.querySelectorAll('button')].find(btn =>
                btn.textContent.trim().includes('Xuất tất cả')
            );

        if (!exportButton) return null;

        return exportButton.closest('.sr-group') || exportButton.parentElement;
    }

    function findOrientationContainer() {
        return document.getElementById('srOrientationGroup') ||
            document.getElementById('srOrientation')?.closest('.sr-group') ||
            document.getElementById('srOrientation')?.parentElement;
    }

    function applySupplierView(view) {
        const exportContainer = findExportContainer();
        const orientationContainer = findOrientationContainer();

        const isReport = view === 'report';

        if (exportContainer) {
            exportContainer.style.setProperty(
                'display',
                isReport ? 'block' : 'none',
                'important'
            );
        }

        if (orientationContainer) {
            orientationContainer.style.setProperty(
                'display',
                isReport ? 'block' : 'none',
                'important'
            );
        }
    }

    function currentView() {
        const activeButton = [...document.querySelectorAll('[data-view]')]
            .find(btn => btn.classList.contains('active'));

        if (activeButton?.dataset.view) {
            return activeButton.dataset.view;
        }

        const reportButton = [...document.querySelectorAll('button')]
            .find(btn => btn.textContent.trim() === 'Báo cáo');

        return reportButton?.classList.contains('active')
            ? 'report'
            : 'chart';
    }

    // Áp dụng ngay khi mở trang
    applySupplierView(currentView());

    // Bắt đúng hai nút Biểu đồ và Báo cáo
    document.addEventListener('click', function (event) {
        const button = event.target.closest('button');
        if (!button) return;

        const label = button.textContent.trim();
        const dataView = button.dataset.view;

        if (dataView === 'chart' || label === 'Biểu đồ') {
            setTimeout(() => applySupplierView('chart'), 0);
        }

        if (dataView === 'report' || label === 'Báo cáo') {
            setTimeout(() => applySupplierView('report'), 0);
        }
    }, true);

    // Chống script cũ bật lại nút Xuất tất cả
    const observer = new MutationObserver(function () {
        applySupplierView(currentView());
    });

    document.querySelectorAll('[data-view]').forEach(button => {
        observer.observe(button, {
            attributes: true,
            attributeFilter: ['class']
        });
    });

    setTimeout(() => applySupplierView(currentView()), 200);
    setTimeout(() => applySupplierView(currentView()), 800);
});
