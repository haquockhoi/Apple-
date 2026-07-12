// Tách thủ công từ resources/views/admin/customers/index.blade.php - script 2
const __apple_cfg_admin_customers_index_blade_php_2 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/customers/index.blade.php#2', error);
        return {};
    }
})();

        const VN_CITIES = __apple_cfg_admin_customers_index_blade_php_2.e0;
        const VN_WARDS = __apple_cfg_admin_customers_index_blade_php_2.e1;
        const vnCombos = {};

        function vnInjectCss() {
            if (document.getElementById('vn-combo-css')) return;
            const s = document.createElement('style');
            s.id = 'vn-combo-css';
            s.textContent =
                '.vn-combo{position:relative;}' +
                '.vn-combo-search{width:100%;height:40px;padding:0 12px;border:1px solid var(--app-border,#cbd5e1);border-radius:6px;background:#fff;color:#0f172a;font-size:14px;outline:none;box-sizing:border-box;}' +
                '.vn-combo-search:focus{border-color:var(--app-primary,#2563eb);}' +
                '.vn-combo-list{position:absolute;z-index:60;left:0;right:0;top:100%;margin-top:4px;max-height:240px;overflow-y:auto;background:#fff;border:1px solid var(--app-border,#cbd5e1);border-radius:8px;box-shadow:0 10px 30px rgba(15,23,42,.12);}' +
                '.vn-combo-item{padding:8px 12px;font-size:14px;cursor:pointer;color:#0f172a;}' +
                '.vn-combo-item:hover{background:var(--app-soft,#f1f5f9);}' +
                '.vn-combo-empty{padding:10px 12px;font-size:13px;color:#94a3b8;}';
            document.head.appendChild(s);
        }

        function vnBuildCombo(holderId, options, placeholder, onSelect) {
            const orig = document.getElementById(holderId);
            if (!orig || orig.dataset.vnReady === '1') return;
            const name = orig.getAttribute('name') || '';

            const wrap = document.createElement('div');
            wrap.className = 'vn-combo';
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.id = holderId;
            hidden.name = name;
            hidden.dataset.vnReady = '1';
            const search = document.createElement('input');
            search.type = 'text';
            search.className = 'vn-combo-search';
            search.placeholder = placeholder || '';
            search.autocomplete = 'off';
            const list = document.createElement('div');
            list.className = 'vn-combo-list';
            list.style.display = 'none';

            wrap.appendChild(hidden);
            wrap.appendChild(search);
            wrap.appendChild(list);
            orig.replaceWith(wrap);

            const combo = { hidden: hidden, search: search, list: list, wrap: wrap, options: options || [], onSelect: onSelect };
            vnCombos[holderId] = combo;

            function render(filter) {
                const f = (filter || '').toLowerCase().trim();
                const items = combo.options.filter(function (o) { return o.toLowerCase().indexOf(f) !== -1; });
                list.innerHTML = items.length
                    ? items.map(function (o) { return '<div class="vn-combo-item" data-v="' + o + '">' + o + '</div>'; }).join('')
                    : '<div class="vn-combo-empty">Không có kết quả</div>';
            }

            search.addEventListener('focus', function () { render(''); list.style.display = 'block'; search.select(); });
            search.addEventListener('input', function () { render(search.value); list.style.display = 'block'; });
            search.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const first = list.querySelector('.vn-combo-item');
                    if (first) { vnComboSet(holderId, first.getAttribute('data-v'), true); list.style.display = 'none'; }
                }
            });
            list.addEventListener('mousedown', function (e) {
                const it = e.target.closest('.vn-combo-item');
                if (!it) return;
                e.preventDefault();
                vnComboSet(holderId, it.getAttribute('data-v'), true);
                list.style.display = 'none';
            });
            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) { list.style.display = 'none'; search.value = hidden.value; }
            });
        }

        function vnComboSetOptions(holderId, options) {
            const c = vnCombos[holderId];
            if (c) c.options = options || [];
        }

        function vnComboSet(holderId, value, fireSelect) {
            const c = vnCombos[holderId];
            if (!c) return;
            const v = (!value || c.options.indexOf(value) !== -1) ? (value || '') : '';
            c.hidden.value = v;
            c.search.value = v;
            if (fireSelect && typeof c.onSelect === 'function') c.onSelect(v);
        }

        function vnSetupCascade(provinceId, wardId) {
            vnBuildCombo(provinceId, VN_CITIES.map(function (c) { return c.name; }), 'Chọn Tỉnh/Thành phố', function (val) {
                const city = VN_CITIES.find(function (c) { return c.name === val; });
                const wards = (city && VN_WARDS[city.id]) ? VN_WARDS[city.id] : [];
                vnComboSetOptions(wardId, wards);
                vnComboSet(wardId, '', false);
            });
            vnBuildCombo(wardId, [], 'Chọn Phường/Xã', null);
        }

        document.addEventListener('DOMContentLoaded', function () {
            vnInjectCss();
            vnSetupCascade('create_customer_province', 'create_customer_ward');
            vnSetupCascade('edit_customer_province', 'edit_customer_ward');
        });
