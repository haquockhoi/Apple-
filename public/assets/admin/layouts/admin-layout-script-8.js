/* Tách từ resources/views/layouts/admin.blade.php */

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.supplier-modal').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            const title = e.target.closest('.supplier-section-title');
            if (!title) return;
            const collapsed = title.classList.toggle('is-collapsed');
            let sib = title.nextElementSibling;
            while (sib && !sib.matches('.section-title, .supplier-section-title')) {
                sib.style.display = collapsed ? 'none' : '';
                sib = sib.nextElementSibling;
            }
            title.querySelectorAll('button, span').forEach(function (el) {
                const t = el.textContent.trim();
                if (t === '⌃' || t === '⌄' || t === '^') {
                    el.textContent = collapsed ? '⌄' : '⌃';
                }
            });
        });
    });
});
