// Tách thủ công từ resources/views/admin/purchase-orders/index.blade.php - script 1
const __apple_cfg_admin_purchase_orders_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/purchase-orders/index.blade.php#1', error);
        return {};
    }
})();

        function togglePurchaseDetail(purchaseId) {
            const detailRow = document.getElementById('purchase-detail-' + purchaseId);
            const clickedRow = detailRow ? detailRow.previousElementSibling : null;
            if (!detailRow || !clickedRow) return;
            const isOpening = detailRow.classList.contains('hidden');
            document.querySelectorAll('.kiot-purchase-detail-row').forEach(r => r.classList.add('hidden'));
            document.querySelectorAll('.kiot-purchase-row').forEach(r => r.classList.remove('active'));
            if (isOpening) {
                detailRow.classList.remove('hidden');
                clickedRow.classList.add('active');
                detailRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function switchPdTab(id, which) {
            const info = document.getElementById('pdPaneInfo-' + id);
            const pay = document.getElementById('pdPanePay-' + id);
            const tabInfo = document.getElementById('pdTabInfo-' + id);
            const tabPay = document.getElementById('pdTabPay-' + id);
            if (!info || !pay) return;
            if (which === 'pay') {
                info.style.display = 'none'; pay.style.display = 'block';
                if (tabPay) tabPay.classList.add('active');
                if (tabInfo) tabInfo.classList.remove('active');
            } else {
                info.style.display = 'block'; pay.style.display = 'none';
                if (tabInfo) tabInfo.classList.add('active');
                if (tabPay) tabPay.classList.remove('active');
            }
        }

        let poFilterTimer = null;
        function applyPoFilters() {
            const params = new URLSearchParams();
            const kw = document.getElementById('poSearch').value.trim();
            if (kw) params.set('keyword', kw);
            document.querySelectorAll('.po-status-check:checked').forEach(c => params.append('status[]', c.value));
            const timeMode = document.querySelector('input[name="purchase_time"]:checked');
            if (timeMode && timeMode.value === 'custom') {
                const f = document.getElementById('poDateFrom').value;
                const t = document.getElementById('poDateTo').value;
                if (f) params.set('date_from', f);
                if (t) params.set('date_to', t);
            }
            const creator = document.getElementById('poCreator').value;
            if (creator) params.set('user_id', creator);
            const receiver = document.getElementById('poReceiver').value;
            if (receiver) params.set('received_by', receiver);

            const base = '' + __apple_cfg_admin_purchase_orders_index_blade_php_1.e0 + '';
            const url = base + (params.toString() ? ('?' + params.toString()) : '');

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nr = doc.getElementById('poResults');
                    if (nr) document.getElementById('poResults').innerHTML = nr.innerHTML;
                    const nt = doc.getElementById('poTotalCount');
                    if (nt) document.getElementById('poTotalCount').textContent = nt.textContent;
                    window.history.replaceState(null, '', url);
                })
                .catch(() => {});
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.po-status-check').forEach(c => c.addEventListener('change', applyPoFilters));
            document.querySelectorAll('input[name="purchase_time"]').forEach(r => r.addEventListener('change', function () {
                const box = document.getElementById('poDateCustom');
                if (box) box.style.display = this.value === 'custom' ? 'grid' : 'none';
                if (this.value !== 'custom') {
                    document.getElementById('poDateFrom').value = '';
                    document.getElementById('poDateTo').value = '';
                    applyPoFilters();
                }
            }));
            document.getElementById('poDateFrom')?.addEventListener('change', applyPoFilters);
            document.getElementById('poDateTo')?.addEventListener('change', applyPoFilters);
           document.getElementById('poCreator')?.addEventListener('change', applyPoFilters);
            document.getElementById('poReceiver')?.addEventListener('change', applyPoFilters);
            document.getElementById('poSearch')?.addEventListener('input', function () {
                clearTimeout(poFilterTimer);
                poFilterTimer = setTimeout(applyPoFilters, 400);
            });
        });
