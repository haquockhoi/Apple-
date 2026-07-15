/* APPLE_SALES_CHANNEL_TEST_V1 */
(() => {
    const labels = {
        quick: 'Bán nhanh',
        normal: 'Bán thường',
        delivery: 'Bán giao hàng',
    };

    const normalizeMode = (value) => {
        const text = String(value || '')
            .trim()
            .toLowerCase();

        if (text === 'delivery' || text.includes('giao hàng')) {
            return 'delivery';
        }

        if (text === 'normal' || text.includes('bán thường')) {
            return 'normal';
        }

        return 'quick';
    };

    const readEditingMode = () => {
        const mainScript = document.querySelector(
            'script[src*="/assets/admin/sales/manual-script-1.js"]'
        );

        if (!mainScript) return '';

        try {
            const config = JSON.parse(
                mainScript.dataset.config || '{}'
            );

            return config?.e2?.sale_type || '';
        } catch (error) {
            console.warn(
                'Không đọc được kênh bán của đơn đang sửa.',
                error
            );

            return '';
        }
    };

    const boot = () => {
        const input = document.getElementById('saleTypeInput');
        const form = input?.closest('form');
        const buttons = Array.from(
            document.querySelectorAll('[data-sale-mode]')
        );

        if (!input || !form || buttons.length === 0) return;

        let currentMode = normalizeMode(
            readEditingMode() || input.value || 'quick'
        );

        const applyMode = (mode) => {
            currentMode = normalizeMode(mode);
            input.value = currentMode;

            buttons.forEach((button) => {
                const active =
                    button.dataset.saleMode === currentMode;

                button.classList.toggle('active', active);
                button.setAttribute(
                    'aria-pressed',
                    active ? 'true' : 'false'
                );
            });

            form.dataset.saleChannelLabel =
                labels[currentMode] || labels.quick;
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                applyMode(button.dataset.saleMode);
            });
        });

        form.addEventListener('formdata', (event) => {
            event.formData.set('sale_type', currentMode);
        });

        form.addEventListener('submit', () => {
            input.value = currentMode;
        }, true);

        applyMode(currentMode);
    };

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            boot,
            { once: true }
        );
    } else {
        boot();
    }
})();
