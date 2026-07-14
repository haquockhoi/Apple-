const __psAjaxCfg = (() => {
    try {
        return JSON.parse(
            document.currentScript?.dataset.config || '{}'
        );
    } catch (error) {
        console.error('Không đọc được cấu hình AJAX bảng lương', error);
        return {};
    }
})();

(() => {
    const indexUrl = __psAjaxCfg.indexUrl || '';
    const exportUrl = __psAjaxCfg.exportUrl || '';

    const main = document.querySelector('.ps-main');
    const searchInput = document.getElementById('psSearch');
    const cycleSelect = document.querySelector('.ps-select');
    const cycleMenu = document.getElementById('psCycleMenu');
    const cycleText = document.getElementById('psCycleText');

    let timer = null;
    let payCycle =
        new URL(window.location.href).searchParams.get('pay_cycle')
        || 'all';

    function getStatuses() {
        const values = Array.from(
            document.querySelectorAll('.ps-status:checked')
        ).map((input) => input.value);

        return values.length ? values : ['__none__'];
    }

    function buildParams() {
        const params = new URLSearchParams();

        const query = searchInput?.value.trim() || '';
        const perPage =
            document.getElementById('psPerPage')?.value || '15';

        if (query) {
            params.set('q', query);
        }

        if (payCycle !== 'all') {
            params.set('pay_cycle', payCycle);
        }

        getStatuses().forEach((status) => {
            params.append('status[]', status);
        });

        params.set('per_page', perPage);

        return params;
    }

    function setLoading(active) {
        if (!main) {
            return;
        }

        main.style.opacity = active ? '0.55' : '';
        main.style.pointerEvents = active ? 'none' : '';
        main.style.transition = 'opacity 0.15s ease';
    }

    function updateCycleText() {
        if (!cycleText) {
            return;
        }

        const labels = {
            all: 'Chọn kỳ hạn trả lương',
            monthly: 'Hàng tháng',
            custom: 'Tùy chọn',
        };

        cycleText.textContent =
            labels[payCycle] || labels.all;
    }

    function updateExportLink(params) {
        const link = document.querySelector(
            'a[href*="payroll-sheets/export/all"]'
        );

        if (link && exportUrl) {
            link.href = exportUrl + '?' + params.toString();
        }
    }

    async function loadPayroll(url = null) {
        const params = buildParams();
        let requestUrl;

        if (url) {
            requestUrl = new URL(url, window.location.origin);
        } else {
            requestUrl = new URL(indexUrl, window.location.origin);

            params.forEach((value, key) => {
                requestUrl.searchParams.append(key, value);
            });
        }

        setLoading(true);

        try {
            const response = await fetch(requestUrl.toString(), {
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Không tải được bảng lương');
            }

            const html = await response.text();

            const documentNew = new DOMParser()
                .parseFromString(html, 'text/html');

            const tableNew =
                documentNew.querySelector('.ps-table-wrap');

            const pagingNew =
                documentNew.querySelector('.ps-paging');

            const tableCurrent =
                document.querySelector('.ps-table-wrap');

            const pagingCurrent =
                document.querySelector('.ps-paging');

            if (
                !tableNew ||
                !pagingNew ||
                !tableCurrent ||
                !pagingCurrent
            ) {
                throw new Error(
                    'Không tìm thấy dữ liệu bảng lương'
                );
            }

            tableCurrent.replaceWith(tableNew);
            pagingCurrent.replaceWith(pagingNew);

            const cleanParams = buildParams();

            const cleanUrl =
                indexUrl + '?' + cleanParams.toString();

            window.history.replaceState(
                {},
                '',
                cleanUrl
            );

            updateExportLink(cleanParams);
        } catch (error) {
            console.error(error);

            if (typeof window.appToast === 'function') {
                window.appToast(
                    error.message || 'Không tải được bảng lương',
                    false
                );
            } else {
                alert(error.message || 'Không tải được bảng lương');
            }
        } finally {
            setLoading(false);
        }
    }

    function toggleDetail(row) {
        const id = row.dataset.iaId;

        if (!id) {
            return;
        }

        const detail =
            document.getElementById('psDetail' + id);

        if (!detail) {
            return;
        }

        const isOpen =
            window.getComputedStyle(detail).display !== 'none';

        document.querySelectorAll('.ps-detail-row')
            .forEach((item) => {
                item.style.display = 'none';
            });

        document.querySelectorAll('.ps-row')
            .forEach((item) => {
                item.classList.remove('open');
            });

        if (!isOpen) {
            detail.style.display = 'table-row';
            row.classList.add('open');
        }
    }

    searchInput?.addEventListener(
        'input',
        (event) => {
            event.stopImmediatePropagation();

            clearTimeout(timer);

            timer = setTimeout(() => {
                loadPayroll();
            }, 350);
        },
        true
    );

    document.addEventListener(
        'change',
        (event) => {
            if (event.target.matches('.ps-status')) {
                event.stopImmediatePropagation();
                loadPayroll();
                return;
            }

            if (event.target.id === 'psPerPage') {
                event.stopImmediatePropagation();
                loadPayroll();
            }
        },
        true
    );

    document.addEventListener(
        'click',
        (event) => {
            const paginationLink =
                event.target.closest('.ps-paging a');

            if (paginationLink) {
                event.preventDefault();
                event.stopImmediatePropagation();
                loadPayroll(paginationLink.href);
                return;
            }

            const row = event.target.closest(
                '.ps-row[data-ia-id]'
            );

            if (
                row &&
                !event.target.closest(
                    'a, button, input, select, label'
                )
            ) {
                event.preventDefault();
                event.stopImmediatePropagation();
                toggleDetail(row);
            }
        },
        true
    );

    if (cycleSelect && cycleMenu) {
        cycleSelect.addEventListener(
            'click',
            (event) => {
                event.preventDefault();
                event.stopImmediatePropagation();

                cycleMenu.style.display =
                    cycleMenu.style.display === 'block'
                        ? 'none'
                        : 'block';
            },
            true
        );

        const values = [
            'all',
            'monthly',
            'custom',
        ];

        cycleMenu.querySelectorAll('button')
            .forEach((button, index) => {
                button.addEventListener(
                    'click',
                    (event) => {
                        event.preventDefault();
                        event.stopImmediatePropagation();

                        payCycle =
                            values[index] || 'all';

                        updateCycleText();
                        cycleMenu.style.display = 'none';
                        loadPayroll();
                    },
                    true
                );
            });

        document.addEventListener('click', (event) => {
            if (
                !cycleSelect.contains(event.target) &&
                !cycleMenu.contains(event.target)
            ) {
                cycleMenu.style.display = 'none';
            }
        });
    }

    updateCycleText();
    updateExportLink(buildParams());
})();
