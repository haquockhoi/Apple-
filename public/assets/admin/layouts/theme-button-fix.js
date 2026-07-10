(function () {
    const themeIcon = `
        <svg class="kiot-theme-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M12 3a9 9 0 0 0 0 18h1.1c1.15 0 1.8-1.25 1.2-2.2a2.1 2.1 0 0 1 1.8-3.2H18a3 3 0 0 0 3-3C21 7.3 17 3 12 3Z"></path>
            <circle cx="7.5" cy="10" r="1"></circle>
            <circle cx="10.2" cy="7.4" r="1"></circle>
            <circle cx="13.8" cy="7.4" r="1"></circle>
            <circle cx="16.5" cy="10" r="1"></circle>
        </svg>
    `;

    function isThemeButton(element) {
        if (!element) {
            return false;
        }

        const text = (element.textContent || '').trim();

        return (
            (element.title || '').includes('Chủ đề') ||
            text === '🎨' ||
            element.querySelector?.(
                '.kiot-theme-icon, .kiot-theme-palette-icon, .kiot-mono-theme-icon'
            )
        );
    }

    function fixThemeButton() {
        const themeGroup = Array.from(
            document.querySelectorAll('.kiot-theme-group, span, div')
        ).find(function (element) {
            return (
                element.textContent &&
                element.textContent.includes('Chủ đề') &&
                element.querySelector('button')
            );
        });

        if (!themeGroup) {
            return;
        }

        const visibleButton = themeGroup.querySelector('button');

        const realButton = Array.from(
            document.querySelectorAll('button')
        ).find(function (button) {
            return isThemeButton(button) && !themeGroup.contains(button);
        });

        if (realButton && visibleButton && realButton !== visibleButton) {
            realButton.innerHTML = themeIcon;
            realButton.title = 'Chủ đề';
            realButton.type = 'button';

            realButton.classList.add('kiot-top-icon');
            realButton.style.padding = '0';
            realButton.style.width = 'auto';

            visibleButton.replaceWith(realButton);
        } else if (visibleButton) {
            visibleButton.innerHTML = themeIcon;
            visibleButton.title = 'Chủ đề';
            visibleButton.type = 'button';
        }

        document
            .querySelectorAll(
                'body > .kiot-theme-icon, body > .kiot-theme-palette-icon, body > .kiot-mono-theme-icon, body > svg.kiot-theme-icon, body > svg.kiot-theme-palette-icon, body > svg.kiot-mono-theme-icon'
            )
            .forEach(function (element) {
                element.remove();
            });
    }

    document.addEventListener('DOMContentLoaded', function () {
        fixThemeButton();
        setTimeout(fixThemeButton, 100);
        setTimeout(fixThemeButton, 500);
    });
})();
