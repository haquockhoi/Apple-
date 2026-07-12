/* Tách từ resources/views/layouts/admin.blade.php */

(function () {
    const root = document.getElementById('appleCuteNotice');
    if (!root) return;

    const titleNode = document.getElementById('appleCuteTitle');
    const messageNode = document.getElementById('appleCuteMessage');

    let lastMessage = '';
    let lastShownAt = 0;

    function normalize(value) {
        return String(value || '')
            .replace(/\s+/g, ' ')
            .replace(/^[✓✔☑✅•\-\s]+/, '')
            .trim();
    }

    function openCuteNotice(message, title) {
        const cleanMessage = normalize(message);
        const now = Date.now();

        if (!cleanMessage) return;
        if (cleanMessage === lastMessage && now - lastShownAt < 1200) return;

        lastMessage = cleanMessage;
        lastShownAt = now;

        titleNode.textContent = title || 'Gửi góp ý thành công';
        messageNode.textContent = cleanMessage;

        root.hidden = false;
        root.setAttribute('aria-hidden', 'false');
        document.body.classList.add('apple-cute-open');

        requestAnimationFrame(function () {
            root.classList.add('is-open');
        });
    }

    function closeCuteNotice() {
        root.classList.remove('is-open');
        root.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('apple-cute-open');

        setTimeout(function () {
            root.hidden = true;
        }, 230);
    }

    window.showCuteNotice = function (message, options) {
        options = options || {};
        openCuteNotice(message, options.title || '');
    };

    root.querySelectorAll('[data-apple-cute-close]').forEach(function (node) {
        node.addEventListener('click', closeCuteNotice);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !root.hidden) {
            closeCuteNotice();
        }
    });

    function isVisible(element) {
        if (!(element instanceof HTMLElement)) return false;

        const style = window.getComputedStyle(element);

        return style.display !== 'none'
            && style.visibility !== 'hidden'
            && style.opacity !== '0'
            && element.getClientRects().length > 0;
    }

    function isFeedbackSuccess(text) {
        const value = normalize(text).toLowerCase();

        return value.includes('đã gửi góp ý')
            || value.includes('gửi góp ý thành công')
            || value.includes('cảm ơn bạn');
    }

    function convertElement(element) {
        if (!(element instanceof HTMLElement)) return;
        if (element.closest('#appleCuteNotice')) return;
        if (!isVisible(element)) return;

        const text = normalize(element.textContent);

        if (!text || text.length > 180 || !isFeedbackSuccess(text)) return;

        element.style.setProperty('display', 'none', 'important');
        element.style.setProperty('visibility', 'hidden', 'important');
        element.setAttribute('aria-hidden', 'true');

        openCuteNotice(text, 'Gửi góp ý thành công');
    }

    function scan(rootNode) {
        if (!(rootNode instanceof HTMLElement)) return;

        convertElement(rootNode);

        rootNode.querySelectorAll(
            '.toast,.toast-message,.notification,.alert,.snackbar,' +
            '[role="alert"],[role="status"],[class*="toast"],' +
            '[class*="notification"],[class*="message"]'
        ).forEach(convertElement);
    }

    function scanPage() {
        document.querySelectorAll(
            '.toast,.toast-message,.notification,.alert,.snackbar,' +
            '[role="alert"],[role="status"],[class*="toast"],' +
            '[class*="notification"],[class*="message"],' +
            'body > div,body > aside,body > section'
        ).forEach(convertElement);
    }

    const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            mutation.addedNodes.forEach(function (node) {
                if (node instanceof HTMLElement) scan(node);
                if (node instanceof Text && node.parentElement) {
                    convertElement(node.parentElement);
                }
            });

            if (mutation.target instanceof HTMLElement) {
                convertElement(mutation.target);
            }
        });
    });

    function start() {
        observer.observe(document.body, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true,
            attributeFilter: ['class','style','hidden','aria-hidden']
        });

        scanPage();
        window.setInterval(scanPage, 650);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
