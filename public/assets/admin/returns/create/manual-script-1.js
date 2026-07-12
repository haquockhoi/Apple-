// Tách thủ công từ resources/views/admin/returns/create.blade.php - script 1

    (function () {
        function formatMoney(n) { return Math.round(n).toLocaleString('vi-VN'); }
        function recompute() {
            let total = 0;
            document.querySelectorAll('.ret-qty').forEach(function (inp) {
                let qty = Number(inp.value || 0);
                const max = Number(inp.max || 0);
                if (qty < 0) qty = 0;
                if (max && qty > max) { qty = max; inp.value = max; }
                const price = Number(inp.dataset.price || 0);
                const line = qty * price;
                const cell = inp.closest('.pri-card').querySelector('.ret-line');
                if (cell) cell.textContent = formatMoney(line);
                total += line;
            });
            const fee = Number(document.getElementById('returnFee').value || 0);
            document.getElementById('retGross').textContent = formatMoney(total);
            document.getElementById('retTotal').textContent = formatMoney(total);
            document.getElementById('retRefund').textContent = formatMoney(Math.max(0, total - fee));
        }
        document.querySelectorAll('.prt-stepper').forEach(function (st) {
            const input = st.querySelector('.ret-qty');
            st.querySelector('.prt-minus').addEventListener('click', function () { input.value = Math.max(0, Number(input.value || 0) - 1); recompute(); });
            st.querySelector('.prt-plus').addEventListener('click', function () { const max = Number(input.max || 0); let v = Number(input.value || 0) + 1; if (max && v > max) v = max; input.value = v; recompute(); });
        });
        document.querySelectorAll('.pri-remove').forEach(function (btn) {
            btn.addEventListener('click', function () { const card = btn.closest('.pri-card'); if (card) card.remove(); recompute(); });
        });
        document.querySelectorAll('.ret-qty').forEach(function (inp) { inp.addEventListener('input', recompute); });
        const feeEl = document.getElementById('returnFee');
        if (feeEl) feeEl.addEventListener('input', recompute);
        recompute();
    })();
