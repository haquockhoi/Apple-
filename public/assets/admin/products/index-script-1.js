/* Tách từ resources/views/admin/products/index.blade.php */

document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('productFilterForm');
        const tableBody = document.getElementById('productTableBody');
        const totalCount = document.getElementById('productTotalCount');
        const keywordInput = document.getElementById('productKeywordInput');
        const paginationLinks = document.getElementById('productPaginationLinks');

        if (!filterForm || !tableBody) {
            return;
        }

        function buildProductFilterUrl(keepPage = false) {
            const params = new URLSearchParams();

            // Lấy các input/select/textarea thuộc form filter.
            // KHÔNG lấy button submit, vì nhóm pill Có/Không/Tất cả có 3 button cùng name,
            // nếu lấy hết sẽ luôn bị dính value cuối cùng như has_warranty=0.
            document.querySelectorAll('[form="productFilterForm"]').forEach(function (element) {
                if (!element.name) return;
                if (element.tagName === 'BUTTON') return;
                if (element.type === 'submit' || element.type === 'button') return;

                if (element.type === 'radio' && !element.checked) return;
                if (element.type === 'checkbox' && !element.checked) return;
                if (element.type === 'hidden' && element.value === '') return;

                if (element.value !== '') {
                    params.set(element.name, element.value);
                }
            });

            // Lấy đúng button đang active của các bộ lọc dạng pill.
            ['has_warranty', 'is_direct_sale', 'is_channel_linked'].forEach(function (key) {
                const activeButton = document.querySelector('.kiot-pill-group button[name="' + key + '"].active');

                if (!activeButton || activeButton.value === '') {
                    params.delete(key);
                    return;
                }

                params.set(key, activeButton.value);
            });
// Ngày tạo chỉ áp dụng khi chọn "Tùy chỉnh"
            const createdCustom = document.querySelector('input[name="created_time"][value="custom"]');
            if (!createdCustom || !createdCustom.checked) {
                params.delete('created_from');
                params.delete('created_to');
                params.delete('created_time');
            }

            // Khi đổi bộ lọc/tìm kiếm thì luôn quay về trang 1.
            if (!keepPage) {
                params.delete('page');
            }

            return filterForm.action + (params.toString() ? '?' + params.toString() : '');
        }

        async function loadProductsByAjax(url = null, keepPage = false) {
        const requestUrl = url || buildProductFilterUrl(keepPage);
        const currentScrollY = window.scrollY;

        tableBody.style.opacity = '0.55';

        try {
            const response = await fetch(requestUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error('Không tải được dữ liệu hàng hóa.');
            }

            renderProductFilterResult(result);

            renderProductPagination(result.pagination || null);

            window.history.replaceState({}, '', requestUrl);

            requestAnimationFrame(function () {
                window.scrollTo({
                    top: currentScrollY,
                    left: 0,
                    behavior: 'instant'
                });
            });
        } catch (error) {
            console.error(error);
            alert('Không lọc được dữ liệu. Kiểm tra lại Controller hoặc Console.');
        } finally {
            tableBody.style.opacity = '1';
        }
    }

        function renderProductFilterResult(result) {
            const products = result.products || [];

            if (totalCount) {
                totalCount.innerText = result.total || 0;
            }

            if (!products.length) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <div>💻</div>
                                <h3>Không tìm thấy hàng hóa</h3>
                                <p>Thử đổi bộ lọc hoặc từ khóa tìm kiếm.</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            let html = '';

            if (typeof buildProductSummaryRow === 'function') {
                html += buildProductSummaryRow(result.stock_total || 0);
            }

            products.forEach(function (product) {
                if (typeof buildProductRows === 'function') {
                    html += buildProductRows(product);
                }
            });

            tableBody.innerHTML = html;
        }


        function renderProductPagination(pagination) {
            if (!paginationLinks) return;

            if (!pagination || Number(pagination.last_page || 1) <= 1) {
                paginationLinks.innerHTML = '';
                return;
            }

            const currentPage = Number(pagination.current_page || 1);
            const lastPage = Number(pagination.last_page || 1);

            const pageUrl = function (page) {
                const url = new URL(buildProductFilterUrl(true), window.location.origin);
                url.searchParams.set('page', page);
                return url.pathname + url.search;
            };

            const pages = [];
            const addPage = function (page) {
                if (page >= 1 && page <= lastPage && !pages.includes(page)) {
                    pages.push(page);
                }
            };

            addPage(1);
            addPage(currentPage - 1);
            addPage(currentPage);
            addPage(currentPage + 1);
            addPage(lastPage);
            pages.sort(function (a, b) { return a - b; });

            let html = '<nav class="kiot-ajax-pagination"><ul class="pagination">';

            html += `<li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
                <a class="page-link js-product-page-link" href="${currentPage <= 1 ? '#' : pageUrl(currentPage - 1)}">‹</a>
            </li>`;

            let previousPage = 0;
            pages.forEach(function (page) {
                if (previousPage && page - previousPage > 1) {
                    html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
                }

                html += `<li class="page-item ${page === currentPage ? 'active' : ''}">
                    <a class="page-link js-product-page-link" href="${pageUrl(page)}">${page}</a>
                </li>`;

                previousPage = page;
            });

            html += `<li class="page-item ${currentPage >= lastPage ? 'disabled' : ''}">
                <a class="page-link js-product-page-link" href="${currentPage >= lastPage ? '#' : pageUrl(currentPage + 1)}">›</a>
            </li>`;

            html += '</ul></nav>';
            paginationLinks.innerHTML = html;
        }

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            loadProductsByAjax();
        });

       document.querySelectorAll('.js-product-filter-submit').forEach(function (element) {
            element.addEventListener('change', function () {
                loadProductsByAjax();
            });
        });

        // Hiện/ẩn ô ngày "Thời gian tạo"
        document.querySelectorAll('input[name="created_time"]').forEach(function (r) {
            r.addEventListener('change', function () {
                const box = document.getElementById('createdTimeCustom');
                if (box) box.style.display = this.value === 'custom' ? 'grid' : 'none';
            });
        });

        document.querySelectorAll('.kiot-pill-group button[form="productFilterForm"]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                const name = this.name;
                const value = this.value;

                document.querySelectorAll('.kiot-pill-group button[name="' + name + '"]').forEach(function (btn) {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                // Không tạo hidden input cho pill nữa.
                // buildProductFilterUrl() sẽ tự lấy đúng button đang active.
                loadProductsByAjax();
            });
        });

        if (keywordInput) {
            let typingTimer = null;

            keywordInput.addEventListener('input', function () {
                clearTimeout(typingTimer);

                typingTimer = setTimeout(function () {
                    loadProductsByAjax();
                }, 400);
            });

            keywordInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    loadProductsByAjax();
                }
            });
        }

        document.addEventListener('click', function (event) {
            const link = event.target.closest('.js-product-page-link, #productPaginationLinks a');

            if (!link || link.getAttribute('href') === '#') {
                return;
            }

            event.preventDefault();
            loadProductsByAjax(link.href, true);
        });

    });

            function switchProductDetailTab(productId, tabName) {
                const key = String(productId) + ':' + String(tabName);
                const detailRow = document.getElementById('product-detail-' + productId);

                if (!detailRow) {
                    return;
                }

                detailRow.querySelectorAll('[data-detail-tab]').forEach(function (button) {
                    button.classList.toggle('active', button.getAttribute('data-detail-tab') === key);
                });

                detailRow.querySelectorAll('[data-detail-panel]').forEach(function (panel) {
                    const isActive = panel.getAttribute('data-detail-panel') === key;
                    panel.classList.toggle('hidden', !isActive);
                    panel.classList.toggle('active', isActive);
                });
            }
