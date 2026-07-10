/* Tách từ resources/views/layouts/admin.blade.php */

(function () {
    const COLORS = [
    { p: '#0074f0', d: '#005ec7' },
        { p: '#1e293b', d: '#0f172a' },
        { p: '#16a34a', d: '#15803d' },
        { p: '#9333ea', d: '#7e22ce' },
        { p: '#dc2626', d: '#b91c1c' },
        { p: '#64748b', d: '#475569' },
        { p: '#0d9488', d: '#0f766e' },
        { p: '#ea580c', d: '#c2410c' },
        { p: '#db2777', d: '#be185d' }
    ];

    function applyTheme(p, d) {
        document.documentElement.style.setProperty('--app-primary', p);
        document.documentElement.style.setProperty('--app-primary-dark', d);
    }

    let current = null;
    try { current = JSON.parse(localStorage.getItem('appTheme')); } catch (e) {}
    if (current && current.p) applyTheme(current.p, current.d);

    document.addEventListener('DOMContentLoaded', function () {
        const header = document.querySelector('.kiot-admin-header');
        if (!header) return;

      let btn = null;
        header.querySelectorAll('button, a, span, div').forEach(function (el) {
            if (!btn && el.children.length === 0 && el.textContent.trim() === '🎨') {
                btn = el;
            }
        });
        if (!btn) {
            btn = document.createElement('button');
            btn.id = 'themeBtn';
            btn.type = 'button';
            btn.title = 'Chủ đề';
            btn.textContent = '🎨';
            header.appendChild(btn);
        }
        btn.style.cursor = 'pointer';

        const panel = document.createElement('div');
        panel.id = 'themePanel';
        COLORS.forEach(function (c) {
            const sw = document.createElement('button');
            sw.type = 'button';
            sw.style.background = c.p;
            if (current && current.p === c.p) sw.classList.add('current');
            sw.addEventListener('click', function () {
                applyTheme(c.p, c.d);
              localStorage.setItem('appTheme', JSON.stringify(c));
                location.reload();
            });
            panel.appendChild(sw);
        });
        document.body.appendChild(panel);

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const r = btn.getBoundingClientRect();
            panel.style.top = (r.bottom + 8) + 'px';
            panel.style.right = (window.innerWidth - r.right) + 'px';
            panel.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!panel.contains(e.target) && e.target !== btn) panel.classList.remove('open');
        });
    });
})();
