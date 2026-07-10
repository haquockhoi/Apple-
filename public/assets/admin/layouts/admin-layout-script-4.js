/* Tách từ resources/views/layouts/admin.blade.php */

document.addEventListener('click', function (e) {
    const title = e.target.closest('.section-title, .supplier-section-title');
    if (!title) return;

    e.preventDefault();
    e.stopPropagation();

    const card = title.parentElement;
    if (!card) return;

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
