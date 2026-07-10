(function () {
    const icon = `
        <svg class="kiot-theme-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M12 3a9 9 0 0 0 0 18h1.1c1.15 0 1.8-1.25 1.2-2.2a2.1 2.1 0 0 1 1.8-3.2H18a3 3 0 0 0 3-3C21 7.3 17 3 12 3Z"></path>
            <circle cx="7.5" cy="10" r="1"></circle>
            <circle cx="10.2" cy="7.4" r="1"></circle>
            <circle cx="13.8" cy="7.4" r="1"></circle>
            <circle cx="16.5" cy="10" r="1"></circle>
        </svg>
    `;

    const themes = {
        blue: '#0070f4',
        green: '#16a34a',
        red: '#dc2626',
        dark: '#111827',
    };

    function applyTheme(name) {
        const color = themes[name] || themes.blue;

        document.documentElement.style.setProperty('--kiot-primary', color);

        document.querySelectorAll(
            '.admin-nav, .kiot-nav, .top-nav, .main-nav, .bg-blue-600, .bg-blue-700'
        ).forEach(function (el) {
            el.style.backgroundColor = color;
        });

        document.querySelectorAll(
            '.btn-primary, .active, .menu-active'
        ).forEach(function (el) {
            if (el.classList.contains('active') || el.classList.contains('menu-active')) {
                el.style.backgroundColor = color;
            }
        });

        localStorage.setItem('apple_admin_theme', name);
    }

    function getThemeGroup() {
        return Array.from(document.querySelectorAll('span, div, button, a')).find(function (el) {
            return (el.textContent || '').trim().includes('Chủ đề');
        });
    }

    function ensureThemeGroup() {
        const group = getThemeGroup();

        if (!group) {
            return null;
        }

        group.classList.add('kiot-theme-group');
        group.innerHTML = `
            <button type="button" class="kiot-theme-button" title="Chủ đề" aria-label="Chủ đề">
                ${icon}
            </button>
            <span class="kiot-theme-label">Chủ đề</span>
        `;

        return group;
    }

    function createPopover() {
        let popover = document.getElementById('kiotThemePopover');

        if (popover) {
            return popover;
        }

        popover = document.createElement('div');
        popover.id = 'kiotThemePopover';
        popover.className = 'kiot-theme-popover';
        popover.innerHTML = `
            <div class="kiot-theme-title">Chọn màu chủ đề</div>
            <div class="kiot-theme-options">
                <button type="button" class="kiot-theme-option" data-theme="blue">
                    <span class="kiot-theme-dot blue"></span> Xanh Kiot
                </button>
                <button type="button" class="kiot-theme-option" data-theme="green">
                    <span class="kiot-theme-dot green"></span> Xanh lá
                </button>
                <button type="button" class="kiot-theme-option" data-theme="red">
                    <span class="kiot-theme-dot red"></span> Đỏ
                </button>
                <button type="button" class="kiot-theme-option" data-theme="dark">
                    <span class="kiot-theme-dot dark"></span> Đen
                </button>
            </div>
        `;

        document.body.appendChild(popover);

        popover.querySelectorAll('[data-theme]').forEach(function (button) {
            button.addEventListener('click', function () {
                applyTheme(button.dataset.theme);
                popover.classList.remove('is-open');
            });
        });

        return popover;
    }

    function openPopover(group, popover) {
        const rect = group.getBoundingClientRect();

        popover.style.top = `${rect.bottom + 10}px`;
        popover.style.left = `${Math.max(12, rect.left - 20)}px`;
        popover.classList.toggle('is-open');
    }

    function initTheme() {
        const group = ensureThemeGroup();

        if (!group) {
            return;
        }

        const popover = createPopover();

        group.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            openPopover(group, popover);
        });

        document.addEventListener('click', function () {
            popover.classList.remove('is-open');
        });

        popover.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        applyTheme(localStorage.getItem('apple_admin_theme') || 'blue');
    }

    document.addEventListener('DOMContentLoaded', initTheme);
})();
