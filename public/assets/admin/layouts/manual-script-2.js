// Tách thủ công từ resources/views/layouts/admin.blade.php - script 2
const __apple_cfg_layouts_admin_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: layouts/admin.blade.php#2', error);
        return {};
    }
})();

document.addEventListener('DOMContentLoaded', function () {
    const accountUrl = __apple_cfg_layouts_admin_blade_php_2.e0;
    const accountEmail = __apple_cfg_layouts_admin_blade_php_2.e1;
    const accountName = __apple_cfg_layouts_admin_blade_php_2.e2;

    function cleanText(value) {
        return String(value || '').replace(/\s+/g, ' ').trim();
    }

    function isVisible(element) {
        if (!element) return false;

        const style = window.getComputedStyle(element);
        const rect = element.getBoundingClientRect();

        return style.display !== 'none'
            && style.visibility !== 'hidden'
            && rect.width > 0
            && rect.height > 0;
    }

    function findAccountHeader() {
        if (!accountEmail) return null;

        const emailElements = Array.from(
            document.querySelectorAll('body *')
        ).filter(function (element) {
            return element.children.length === 0
                && cleanText(element.textContent) === cleanText(accountEmail)
                && isVisible(element);
        });

        for (const emailElement of emailElements) {
            let element = emailElement;

            /*
             * Đi ngược lên các thẻ cha để tìm khối có:
             * - email;
             * - tên người dùng;
             * - chiều cao giống hàng đầu menu avatar.
             */
            for (let level = 0; level < 7 && element; level++) {
                const rect = element.getBoundingClientRect();
                const text = cleanText(element.textContent);

                const containsEmail = text.includes(cleanText(accountEmail));
                const containsName =
                    !accountName || text.includes(cleanText(accountName));

                const validSize =
                    rect.width >= 190 &&
                    rect.width <= 500 &&
                    rect.height >= 48 &&
                    rect.height <= 125;

                if (
                    containsEmail &&
                    containsName &&
                    validSize &&
                    isVisible(element)
                ) {
                    return element;
                }

                element = element.parentElement;
            }
        }

        return null;
    }

    function enhanceAccountHeader() {
        const header = findAccountHeader();

        if (!header || header.dataset.appleAccountHeaderReady === '1') {
            return;
        }

        header.dataset.appleAccountHeaderReady = '1';
        header.classList.add('apple-account-header-link');
        header.setAttribute('role', 'link');
        header.setAttribute('tabindex', '0');
        header.setAttribute(
            'aria-label',
            'Mở trang quản lý tài khoản'
        );

        header.addEventListener('click', function (event) {
            /*
             * Không chặn nếu người dùng bấm vào liên kết hoặc nút con
             * đã có chức năng riêng.
             */
            const interactive = event.target.closest(
                'a, button, input, select, textarea'
            );

            if (interactive && interactive !== header) {
                return;
            }

            window.location.href = accountUrl;
        });

        header.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                window.location.href = accountUrl;
            }
        });
    }

    enhanceAccountHeader();

    /*
     * Menu avatar thường chỉ xuất hiện sau khi bấm.
     * Theo dõi giao diện để sửa ngay khi menu được mở.
     */
    const observer = new MutationObserver(function () {
        enhanceAccountHeader();
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ['class', 'style']
    });

    document.addEventListener('click', function () {
        window.setTimeout(enhanceAccountHeader, 20);
        window.setTimeout(enhanceAccountHeader, 150);
    });
});
