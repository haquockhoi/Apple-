/* APPLE_COMMISSION_KIOT_LAYOUT_V4 */
(() => {
    const mainScript = document.querySelector(
        'script[src*="/assets/admin/commissions/manual-script-1.js"]'
    );

    let config = {};

    try {
        config = JSON.parse(mainScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình bảng hoa hồng.', error);
    }

    const activeRuleId = String(config.e1 || '').trim();
    const viewMode = String(config.e3 || 'product');
    const csrf = String(config.e0 || '');

    const topSearch = document.getElementById('cmKiotTopSearch');
    const saveState = document.getElementById('cmAutoSaveState');

    const setState = (message, state = '') => {
        if (!saveState) return;

        saveState.textContent = message;
        saveState.dataset.state = state;
    };

    const getNativeSearchInput = () => {
        if (viewMode === 'employee') {
            return document.querySelector(
                '.cm-filter-row input[placeholder*="nhân viên"]'
            );
        }

        return (
            document.querySelector(
                '.cm-filter-row input[placeholder*="mã hàng"]'
            ) ||
            document.querySelector(
                '.cm-filter-row input[placeholder*="tên hàng"]'
            )
        );
    };

    let searchTimer = 0;

    topSearch?.addEventListener('input', () => {
        window.clearTimeout(searchTimer);

        searchTimer = window.setTimeout(() => {
            const target = getNativeSearchInput();

            if (target) {
                target.value = topSearch.value;
                target.dispatchEvent(
                    new Event('input', {
                        bubbles: true,
                    })
                );
                return;
            }

            const url = new URL(window.location.href);

            if (topSearch.value.trim()) {
                url.searchParams.set('q', topSearch.value.trim());
            } else {
                url.searchParams.delete('q');
            }

            window.location.href = url.toString();
        }, 320);
    });

    topSearch?.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;

        event.preventDefault();

        const target = getNativeSearchInput();

        if (target) {
            target.value = topSearch.value;
            target.dispatchEvent(
                new Event('input', {
                    bubbles: true,
                })
            );
        }
    });

    document
        .querySelector('[data-cm-kiot-import]')
        ?.addEventListener('click', () => {
            if (typeof window.cmOpenImport === 'function') {
                window.cmOpenImport();
            }
        });

    const saveRow = async (row, input) => {
        if (!activeRuleId) {
            setState('Chưa chọn bảng hoa hồng', 'error');
            return;
        }

        const value = Number(input.value || 0);

        if (!Number.isFinite(value) || value < 0) {
            setState('Giá trị hoa hồng chưa hợp lệ', 'error');
            return;
        }

        setState('Đang lưu...', 'saving');

        try {
            const response = await fetch(
                `/admin/commissions/${activeRuleId}/items`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        view: viewMode,
                        items: [
                            {
                                id: row.dataset.id,
                                commission_percent: value,
                                commission_amount: 0,
                            },
                        ],
                    }),
                }
            );

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(
                    data.message || 'Không lưu được hoa hồng'
                );
            }

            input.dataset.savedValue = String(value);
            setState('Đã lưu tự động', 'saved');

            window.setTimeout(() => {
                if (saveState?.dataset.state === 'saved') {
                    setState('');
                }
            }, 1800);
        } catch (error) {
            console.error(error);
            setState('Không lưu được hoa hồng', 'error');
        }
    };

    let saveTimer = 0;

    document.addEventListener('input', (event) => {
        const input = event.target.closest('.cm-percent');

        if (!input) return;

        const row = input.closest('.cm-data-row');

        if (!row) return;

        window.clearTimeout(saveTimer);

        saveTimer = window.setTimeout(() => {
            saveRow(row, input);
        }, 650);
    });

    document.addEventListener(
        'blur',
        (event) => {
            const input = event.target.closest?.('.cm-percent');

            if (!input) return;

            const row = input.closest('.cm-data-row');

            if (!row) return;

            window.clearTimeout(saveTimer);

            const current = String(Number(input.value || 0));

            if (input.dataset.savedValue === current) {
                return;
            }

            saveRow(row, input);
        },
        true
    );

    document.querySelectorAll('.cm-percent').forEach((input) => {
        input.dataset.savedValue = String(
            Number(input.value || 0)
        );
    });
})();
