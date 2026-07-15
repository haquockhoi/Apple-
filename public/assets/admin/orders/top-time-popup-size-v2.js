/* APPLE_ORDERS_TOP_TIME_POPUP_SIZE_V2 */
(() => {
    const titles = [
        'Theo ngày',
        'Theo tuần',
        'Theo tháng',
        'Theo quý',
        'Theo năm',
    ];

    const visible = (element) => {
        if (!(element instanceof HTMLElement)) {
            return false;
        }

        const style = getComputedStyle(element);
        const rect = element.getBoundingClientRect();

        return (
            style.display !== 'none' &&
            style.visibility !== 'hidden' &&
            Number(style.opacity || 1) > 0 &&
            rect.width > 250 &&
            rect.height > 80
        );
    };

    const headingText = (element) =>
        element.textContent?.trim() || '';

    const findHeadings = () =>
        Array.from(
            document.querySelectorAll(
                'h3, h4, strong, b'
            )
        ).filter((element) =>
            titles.includes(headingText(element))
        );

    const nearestVisiblePopup = (heading) => {
        let node = heading.parentElement;

        for (
            let depth = 0;
            node && depth < 7;
            depth += 1
        ) {
            const text = node.innerText || '';

            if (
                visible(node) &&
                titles.every((title) =>
                    text.includes(title)
                ) &&
                !node.closest(
                    '#orderDeliveryQuickTimePopup'
                )
            ) {
                return node;
            }

            node = node.parentElement;
        }

        return null;
    };

    const commonParent = (elements) => {
        if (!elements.length) {
            return null;
        }

        let parent = elements[0].parentElement;

        while (parent) {
            if (
                elements.every((element) =>
                    parent.contains(element)
                )
            ) {
                return parent;
            }

            parent = parent.parentElement;
        }

        return null;
    };

    const cleanOldClasses = () => {
        document
            .querySelectorAll(
                '.orderTopTimePopupWide, '
                + '.orderTopTimePopupWideV2, '
                + '.orderTopTimeQuickGridV2, '
                + '.orderTopTimeQuickColV2'
            )
            .forEach((element) => {
                element.classList.remove(
                    'orderTopTimePopupWide',
                    'orderTopTimePopupWideV2',
                    'orderTopTimeQuickGridV2',
                    'orderTopTimeQuickColV2'
                );
            });
    };

    const keepInsideViewport = (popup) => {
        const style = getComputedStyle(popup);

        if (
            style.position !== 'fixed' &&
            style.position !== 'absolute'
        ) {
            return;
        }

        const rect = popup.getBoundingClientRect();
        let left = rect.left;
        let top = rect.top;

        if (rect.right > window.innerWidth - 12) {
            left = Math.max(
                12,
                window.innerWidth - rect.width - 12
            );
        }

        if (rect.bottom > window.innerHeight - 12) {
            top = Math.max(
                12,
                window.innerHeight - rect.height - 12
            );
        }

        popup.style.left = `${left}px`;
        popup.style.top = `${top}px`;
    };

    const applyLayout = () => {
        const headings = findHeadings();

        for (const heading of headings) {
            const popup = nearestVisiblePopup(heading);

            if (!popup) {
                continue;
            }

            const popupHeadings = headings.filter(
                (candidate) =>
                    popup.contains(candidate) &&
                    !candidate.closest(
                        '#orderDeliveryQuickTimePopup'
                    )
            );

            const unique = new Map();

            popupHeadings.forEach((candidate) => {
                unique.set(
                    headingText(candidate),
                    candidate
                );
            });

            if (
                !titles.every((title) =>
                    unique.has(title)
                )
            ) {
                continue;
            }

            cleanOldClasses();

            const orderedHeadings = titles.map(
                (title) => unique.get(title)
            );

            const columns = orderedHeadings.map(
                (item) => item.parentElement
            );

            const grid = commonParent(columns);

            if (!grid) {
                return;
            }

            popup.classList.add(
                'orderTopTimePopupWideV2'
            );

            grid.classList.add(
                'orderTopTimeQuickGridV2'
            );

            columns.forEach((column) => {
                column.classList.add(
                    'orderTopTimeQuickColV2'
                );
            });

            requestAnimationFrame(() => {
                keepInsideViewport(popup);
            });

            return;
        }
    };

    const schedule = () => {
        [0, 30, 80, 160].forEach((delay) => {
            setTimeout(applyLayout, delay);
        });
    };

    const observer = new MutationObserver(schedule);

    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: [
            'class',
            'style',
            'hidden',
        ],
    });

    document.addEventListener(
        'click',
        schedule,
        true
    );

    window.addEventListener('resize', schedule);

    schedule();
})();
