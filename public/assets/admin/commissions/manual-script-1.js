const COMMISSION_CONFIG = (() => {
    try {
        return JSON.parse(
            document.currentScript?.dataset.config || '{}'
        );
    } catch (error) {
        console.error(
            'Không đọc được cấu hình bảng hoa hồng',
            error
        );

        return {};
    }
})();

(() => {
    const csrf = COMMISSION_CONFIG.csrf || '';
    const indexUrl = COMMISSION_CONFIG.indexUrl || '';
    const storeRuleUrl =
        COMMISSION_CONFIG.storeRuleUrl || '';
    const saveBaseUrl =
        COMMISSION_CONFIG.saveBaseUrl || '';
    const importUrl = COMMISSION_CONFIG.importUrl || '';

    let searchTimer = null;
    let loadingRequest = 0;

    function toast(message, success = true) {
        if (typeof window.appToast === 'function') {
            window.appToast(message, success);
            return;
        }

        alert(message);
    }

    function currentPage() {
        return document.querySelector('.cm-page');
    }

    function currentView() {
        return currentPage()?.dataset.view || 'product';
    }

    function currentRuleId() {
        return currentPage()?.dataset.ruleId || '';
    }

    function setLoading(active) {
        document.querySelector('.cm-main')
            ?.classList.toggle('loading', active);
    }

    function cleanUrl(url) {
        const parsed = new URL(url, window.location.origin);
        parsed.searchParams.delete('page');

        return parsed;
    }

    async function loadPage(
        url,
        {
            push = true,
            focusSelector = '',
        } = {}
    ) {
        const requestId = ++loadingRequest;
        const targetUrl = new URL(
            url || window.location.href,
            window.location.origin
        );

        setLoading(true);

        try {
            const response = await fetch(targetUrl.toString(), {
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error(
                    'Không tải được dữ liệu bảng hoa hồng'
                );
            }

            const html = await response.text();

            const nextDocument = new DOMParser()
                .parseFromString(html, 'text/html');

            const nextPage =
                nextDocument.querySelector('.cm-page');

            const oldPage = currentPage();

            if (!nextPage || !oldPage) {
                throw new Error(
                    'Không tìm thấy nội dung bảng hoa hồng'
                );
            }

            if (requestId !== loadingRequest) {
                return;
            }

            oldPage.replaceWith(nextPage);

            initCategoryTree();

            if (push) {
                window.history.pushState(
                    {},
                    '',
                    targetUrl.toString()
                );
            }

            if (focusSelector) {
                const input =
                    document.querySelector(focusSelector);

                if (input) {
                    input.focus();

                    const length = input.value.length;
                    input.setSelectionRange(length, length);
                }
            }
        } catch (error) {
            console.error(error);

            toast(
                error.message ||
                    'Không tải được bảng hoa hồng',
                false
            );
        } finally {
            if (requestId === loadingRequest) {
                setLoading(false);
            }
        }
    }

    function urlFromCurrent() {
        return new URL(
            window.location.href,
            window.location.origin
        );
    }

    function loadWithParams(
        changes,
        options = {}
    ) {
        const url = cleanUrl(urlFromCurrent());

        Object.entries(changes).forEach(
            ([key, value]) => {
                if (
                    value === null ||
                    value === undefined ||
                    value === ''
                ) {
                    url.searchParams.delete(key);
                } else {
                    url.searchParams.set(key, value);
                }
            }
        );

        loadPage(url.toString(), options);
    }

    function initCategoryTree() {
        const active =
            document.querySelector('.cm-cat-link.active');

        if (!active) {
            return;
        }

        let children = active.closest('.cm-cat-children');

        while (children) {
            children.hidden = false;

            const node = children.closest('.cm-cat-node');

            const toggle = node?.querySelector(
                ':scope > .cm-cat-row .cm-cat-toggle'
            );

            if (toggle) {
                toggle.classList.add('open');
                toggle.setAttribute(
                    'aria-expanded',
                    'true'
                );
            }

            children = node?.parentElement?.closest(
                '.cm-cat-children'
            );
        }
    }

    function filterRules(value) {
        const normalize = (text) =>
            String(text || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim()
                .toLowerCase();

        const keyword = normalize(value);
        const list = document.getElementById('cmRuleList');

        if (!list) return;

        const rules = Array.from(
            list.querySelectorAll('.cm-rule')
        );

        let visibleCount = 0;

        rules.forEach((rule) => {
            const matched =
                !keyword ||
                normalize(rule.textContent).includes(keyword);

            rule.hidden = !matched;

            if (matched) {
                visibleCount += 1;
            }
        });

        let empty = document.getElementById(
            'cmRuleSearchEmpty'
        );

        if (keyword && visibleCount === 0) {
            if (!empty) {
                empty = document.createElement('div');
                empty.id = 'cmRuleSearchEmpty';
                empty.className = 'cm-rule-search-empty-v11';
                empty.textContent =
                    'Không tìm thấy bảng hoa hồng';

                list.appendChild(empty);
            }

            empty.hidden = false;
        } else if (empty) {
            empty.hidden = true;
        }
    }

    function filterCategories(value) {
        const keyword = String(value || '')
            .trim()
            .toLowerCase();

        const nodes = Array.from(
            document.querySelectorAll('.cm-cat-node')
        );

        if (!keyword) {
            nodes.forEach((node) => {
                node.hidden = false;
            });

            document.querySelectorAll(
                '.cm-cat-children'
            ).forEach((children) => {
                children.hidden = true;
            });

            document.querySelectorAll(
                '.cm-cat-toggle.open'
            ).forEach((toggle) => {
                toggle.classList.remove('open');
                toggle.setAttribute(
                    'aria-expanded',
                    'false'
                );
            });

            initCategoryTree();
            return;
        }

        nodes.forEach((node) => {
            node.hidden = true;
        });

        nodes.forEach((node) => {
            const name = node.dataset.categoryName || '';

            if (!name.includes(keyword)) {
                return;
            }

            node.hidden = false;

            let parentChildren =
                node.closest('.cm-cat-children');

            while (parentChildren) {
                parentChildren.hidden = false;

                const parentNode =
                    parentChildren.closest('.cm-cat-node');

                if (parentNode) {
                    parentNode.hidden = false;

                    const toggle =
                        parentNode.querySelector(
                            ':scope > .cm-cat-row .cm-cat-toggle'
                        );

                    if (toggle) {
                        toggle.classList.add('open');
                        toggle.setAttribute(
                            'aria-expanded',
                            'true'
                        );
                    }
                }

                parentChildren =
                    parentNode?.parentElement?.closest(
                        '.cm-cat-children'
                    );
            }
        });
    }

    function openModal(modal) {
        modal?.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
        modal?.classList.remove('open');

        if (!document.querySelector('.cm-modal.open')) {
            document.body.style.overflow = '';
        }
    }

    async function storeRule() {
        const name = document
            .getElementById('cmNewName')
            ?.value
            .trim();

        if (!name) {
            toast(
                'Vui lòng nhập tên điều kiện hoa hồng',
                false
            );
            return;
        }

        const button =
            document.getElementById('cmStoreRule');

        button.disabled = true;

        try {
            const response = await fetch(storeRuleUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    name,
                    scope: document.querySelector(
                        'input[name="cmScope"]:checked'
                    )?.value || 'all',
                    branch_name: document.getElementById(
                        'cmBranchName'
                    )?.value || '',
                    status: document.querySelector(
                        'input[name="cmStatus"]:checked'
                    )?.value || 'active',
                }),
            });

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(
                    data.message ||
                        'Không tạo được bảng hoa hồng'
                );
            }

            closeModal(
                document.getElementById('cmCreateModal')
            );

            toast(data.message, true);

            loadWithParams({
                rule_id: data.rule_id,
            });
        } catch (error) {
            toast(
                error.message ||
                    'Không tạo được bảng hoa hồng',
                false
            );
        } finally {
            button.disabled = false;
        }
    }

    async function saveItems() {
        const ruleId = currentRuleId();

        if (!ruleId) {
            toast(
                'Vui lòng tạo hoặc chọn bảng hoa hồng trước',
                false
            );
            return;
        }

        const items = Array.from(
            document.querySelectorAll('.cm-data-row')
        ).map((row) => ({
            id: Number(row.dataset.id),
            commission_percent: Number(
                row.querySelector('.cm-percent')
                    ?.value || 0
            ),
            commission_amount: 0,
        }));

        const button =
            document.getElementById('cmSaveItems');

        button.disabled = true;

        try {
            const response = await fetch(
                `${saveBaseUrl}/${ruleId}/items`,
                {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        view: currentView(),
                        items,
                    }),
                }
            );

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(
                    data.message ||
                        'Không lưu được bảng hoa hồng'
                );
            }

            toast(data.message || 'Đã lưu', true);
        } catch (error) {
            toast(
                error.message ||
                    'Không lưu được bảng hoa hồng',
                false
            );
        } finally {
            button.disabled = false;
        }
    }

    async function submitImport() {
        const input =
            document.getElementById('cmImportFile');

        if (!input?.files?.[0]) {
            toast('Vui lòng chọn file dữ liệu', false);
            return;
        }

        const button =
            document.getElementById('cmSubmitImport');

        button.disabled = true;

        try {
            const formData = new FormData();

            formData.append('file', input.files[0]);
            formData.append('view', currentView());
            formData.append(
                'rule_id',
                currentRuleId()
            );

            const response = await fetch(importUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: formData,
            });

            const data = await response.json();

            if (!response.ok || !data.ok) {
                throw new Error(
                    data.message || 'Không import được file'
                );
            }

            toast(data.message || 'Đã import file', true);

            closeModal(
                document.getElementById('cmImportModal')
            );

            loadPage(
                window.location.href,
                { push: false }
            );
        } catch (error) {
            toast(
                error.message || 'Không import được file',
                false
            );
        } finally {
            button.disabled = false;
        }
    }

    document.addEventListener('change', (event) => {
        if (event.target.matches('.cm-view-radio')) {
            loadWithParams({
                view: event.target.value,
                category_id: null,
                department: null,
                q: null,
            });
            return;
        }

        if (event.target.id === 'cmDepartmentFilter') {
            loadWithParams({
                department: event.target.value,
            });
            return;
        }

        if (event.target.id === 'cmCheckAll') {
            document.querySelectorAll('.cm-row-check')
                .forEach((checkbox) => {
                    checkbox.checked =
                        event.target.checked;
                });
            return;
        }

        if (
            event.target.matches(
                'input[name="cmScope"]'
            )
        ) {
            const branch =
                document.getElementById('cmBranchName');

            const enabled =
                event.target.value === 'branch';

            branch.disabled = !enabled;
            branch.style.background =
                enabled ? '#fff' : '#f1f5f9';
            return;
        }

        if (event.target.id === 'cmImportFile') {
            const file = event.target.files?.[0];

            document.getElementById(
                'cmImportFileName'
            ).textContent = file ? file.name : '';
        }
    });

    document.addEventListener('input', (event) => {
        if (event.target.id === 'cmRuleSearch') {
            filterRules(event.target.value);
            return;
        }

        if (event.target.id === 'cmCategorySearch') {
            filterCategories(event.target.value);
            return;
        }

        if (event.target.matches('.cm-data-search')) {
            clearTimeout(searchTimer);

            const input = event.target;
            const value = input.value.trim();
            const view = currentView();

            let params;
            let selector;

            if (view === 'product') {
                const searchKey = input.dataset.searchKey;

                if (!['code_q', 'name_q'].includes(searchKey)) {
                    return;
                }

                params = {
                    q: '',
                    [searchKey]: value,
                };

                selector =
                    `.cm-data-search[data-search-key="${searchKey}"]`;
            } else {
                params = {
                    q: value,
                    code_q: '',
                    name_q: '',
                };

                selector = '.cm-data-search';
            }

            searchTimer = setTimeout(() => {
                loadWithParams(
                    params,
                    { focusSelector: selector }
                );
            }, 350);
        }
    });

    document.addEventListener('click', (event) => {
        const ruleLink = event.target.closest('.cm-rule');

        if (ruleLink) {
            event.preventDefault();
            loadPage(ruleLink.href);
            return;
        }

        const categoryLink =
            event.target.closest('.cm-cat-link');

        if (categoryLink) {
            event.preventDefault();
            loadPage(categoryLink.href);
            return;
        }

        const paginationLink =
            event.target.closest('.cm-pagination a');

        if (paginationLink) {
            event.preventDefault();
            loadPage(paginationLink.href);
            return;
        }

        const toggle =
            event.target.closest('.cm-cat-toggle');

        if (toggle) {
            const node = toggle.closest('.cm-cat-node');

            const children = node?.querySelector(
                ':scope > .cm-cat-children'
            );

            if (!children) {
                return;
            }

            const opening = children.hidden;

            children.hidden = !opening;
            toggle.classList.toggle('open', opening);
            toggle.setAttribute(
                'aria-expanded',
                opening ? 'true' : 'false'
            );
            return;
        }

        if (event.target.closest('#cmOpenCreate')) {
            document.getElementById(
                'cmNewName'
            ).value = '';

            document.getElementById(
                'cmBranchName'
            ).value = '';

            openModal(
                document.getElementById('cmCreateModal')
            );
            return;
        }

        if (event.target.closest('#cmOpenImport')) {
            const input =
                document.getElementById('cmImportFile');

            input.value = '';

            document.getElementById(
                'cmImportFileName'
            ).textContent = '';

            openModal(
                document.getElementById('cmImportModal')
            );
            return;
        }

        if (event.target.closest('#cmChooseImportFile')) {
            document.getElementById(
                'cmImportFile'
            ).click();
            return;
        }

        if (event.target.closest('#cmStoreRule')) {
            storeRule();
            return;
        }

        if (event.target.closest('#cmSaveItems')) {
            saveItems();
            return;
        }

        if (event.target.closest('#cmSubmitImport')) {
            submitImport();
            return;
        }

        if (
            event.target.closest('.cm-modal-close') ||
            event.target.classList.contains('cm-backdrop')
        ) {
            closeModal(
                event.target.closest('.cm-modal')
            );
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('.cm-modal.open')
            .forEach(closeModal);
    });

    window.addEventListener('popstate', () => {
        loadPage(
            window.location.href,
            { push: false }
        );
    });

    initCategoryTree();
})();
