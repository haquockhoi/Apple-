(() => {
    function normalize(value) {
        return String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function getRuleSearchInput() {
        return document.querySelector(
            '.cm-sidebar .cm-search-small input'
        );
    }

    function filterRules(input) {
        const keyword = normalize(input.value);
        const list = document.getElementById('cmRuleList');

        if (!list) return;

        let visibleCount = 0;

        list.querySelectorAll('.cm-rule').forEach((rule) => {
            const matched = !keyword ||
                normalize(rule.textContent).includes(keyword);

            rule.hidden = !matched;

            if (matched) {
                visibleCount++;
            }
        });

        let empty = document.getElementById('cmRuleSearchEmpty');

        if (!visibleCount) {
            if (!empty) {
                empty = document.createElement('div');
                empty.id = 'cmRuleSearchEmpty';
                empty.style.padding = '9px';
                empty.style.color = '#64748b';
                empty.style.fontSize = '13px';
                empty.textContent = 'Không tìm thấy bảng hoa hồng';
                list.appendChild(empty);
            }

            empty.hidden = false;
        } else if (empty) {
            empty.hidden = true;
        }
    }

    document.addEventListener('input', (event) => {
        const input = getRuleSearchInput();

        if (input && event.target === input) {
            filterRules(input);
        }
    }, true);

    document.addEventListener('keydown', (event) => {
        const input = getRuleSearchInput();

        if (
            !input ||
            event.target !== input ||
            event.key !== 'Enter'
        ) {
            return;
        }

        event.preventDefault();

        const firstResult = Array.from(
            document.querySelectorAll('#cmRuleList .cm-rule')
        ).find((rule) => !rule.hidden);

        if (firstResult) {
            firstResult.click();
        }
    }, true);
})();
