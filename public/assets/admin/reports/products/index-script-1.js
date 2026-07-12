/* Tách từ resources/views/admin/reports/products.blade.php */

document.addEventListener('DOMContentLoaded', function () {
    let currentProductReportMode = null;

    const normalizeText = function (value) {
        return String(value || '')
            .replace(/\s+/g, ' ')
            .trim()
            .toLowerCase();
    };

    const isVisible = function (element) {
        if (!element) return false;

        const style = window.getComputedStyle(element);

        return (
            style.display !== 'none' &&
            style.visibility !== 'hidden' &&
            element.getClientRects().length > 0
        );
    };

    const isBlueButton = function (element) {
        if (!element) return false;

        const color = window.getComputedStyle(element).backgroundColor;
        const rgb = color.match(/\d+/g);

        if (!rgb || rgb.length < 3) return false;

        const red = Number(rgb[0]);
        const green = Number(rgb[1]);
        const blue = Number(rgb[2]);

        return blue > 170 && blue > red + 60 && blue > green + 50;
    };

    const findModeButton = function (text) {
        const controls = document.querySelectorAll(
            'button, a, [role="button"], ' +
            '.pr-pill, .view-pill, .report-pill, .product-view-btn'
        );

        return [...controls].find(function (element) {
            return normalizeText(element.textContent) === normalizeText(text);
        }) || null;
    };

    const findGroupCheckboxRow = function () {
        const candidates = document.querySelectorAll(
            'label, .form-check, .checkbox-row, .filter-check, ' +
            '.pr-check, .product-check, div'
        );

        const textElement = [...candidates].find(function (element) {
            return normalizeText(element.textContent) ===
                'gộp theo nhóm hàng';
        });

        if (!textElement) return null;

        return textElement.closest(
            '.form-check, .checkbox-row, .filter-check, ' +
            '.pr-check, .product-check, label'
        ) || textElement;
    };

    const detectCurrentMode = function () {
        const chartButton = findModeButton('Biểu đồ');
        const reportButton = findModeButton('Báo cáo');

        if (
            reportButton &&
            (
                reportButton.classList.contains('active') ||
                reportButton.classList.contains('selected') ||
                reportButton.getAttribute('aria-pressed') === 'true' ||
                isBlueButton(reportButton)
            )
        ) {
            return 'report';
        }

        if (
            chartButton &&
            (
                chartButton.classList.contains('active') ||
                chartButton.classList.contains('selected') ||
                chartButton.getAttribute('aria-pressed') === 'true' ||
                isBlueButton(chartButton)
            )
        ) {
            return 'chart';
        }

        /*
         * Khi đang ở chế độ Báo cáo, tiêu đề trên tờ báo cáo
         * sẽ được hiển thị. Dùng nó làm phương án nhận biết dự phòng.
         */
        const reportTitle = [
            ...document.querySelectorAll(
                'h1, h2, h3, .report-title, .pr-title, div'
            )
        ].find(function (element) {
            const text = normalizeText(element.textContent);

            return (
                isVisible(element) &&
                (
                    text === 'báo cáo bán hàng theo hàng hóa' ||
                    text.startsWith('báo cáo bán hàng theo hàng hóa')
                )
            );
        });

        return reportTitle ? 'report' : 'chart';
    };

    const applyProductReportMode = function (mode) {
        currentProductReportMode = mode;

        const groupRow = findGroupCheckboxRow();

        if (!groupRow) return;

        if (mode === 'report') {
            /*
             * Báo cáo: hiện lại ô Gộp theo nhóm hàng.
             * Xóa display:none do đoạn JavaScript cũ để lại.
             */
            groupRow.style.removeProperty('display');
            groupRow.removeAttribute('hidden');
        } else {
            /*
             * Biểu đồ: chỉ còn Gộp hàng hóa cùng loại.
             */
            groupRow.style.setProperty(
                'display',
                'none',
                'important'
            );

            const checkbox = groupRow.querySelector(
                'input[type="checkbox"]'
            );

            if (checkbox && checkbox.checked) {
                checkbox.checked = false;

                checkbox.dispatchEvent(
                    new Event('change', { bubbles: true })
                );
            }
        }
    };

    /*
     * Dùng sự kiện ủy quyền vì giao diện có thể render lại bằng AJAX.
     */
    document.addEventListener('click', function (event) {
        const control = event.target.closest(
            'button, a, [role="button"], ' +
            '.pr-pill, .view-pill, .report-pill, .product-view-btn'
        );

        if (!control) return;

        const text = normalizeText(control.textContent);

        if (text === 'biểu đồ') {
            setTimeout(function () {
                applyProductReportMode('chart');
            }, 20);
        }

        if (text === 'báo cáo') {
            setTimeout(function () {
                applyProductReportMode('report');
            }, 20);
        }
    }, true);

    /*
     * Nếu AJAX dựng lại phần bộ lọc thì vẫn áp dụng đúng trạng thái.
     */
    const observer = new MutationObserver(function () {
        if (currentProductReportMode) {
            applyProductReportMode(currentProductReportMode);
        }
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });

    setTimeout(function () {
        applyProductReportMode(detectCurrentMode());
    }, 150);
});
