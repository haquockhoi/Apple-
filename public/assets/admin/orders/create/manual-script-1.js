// Tách thủ công từ resources/views/admin/orders/create.blade.php - script 1

        function formatMoney(value) {
            value = Number(value || 0);
            return value.toLocaleString('vi-VN') + ' đ';
        }

        function calculateRow(element) {
            const row = element.closest('.item-row');
            const quantity = Number(row.querySelector('.quantity-input').value || 0);
            const price = Number(row.querySelector('.price-input').value || 0);
            const total = quantity * price;

            row.querySelector('.row-total').innerText = formatMoney(total);

            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let grandTotal = 0;
            let totalQuantity = 0;

            const rows = document.querySelectorAll('.item-row');

            rows.forEach(function (row) {
                const quantity = Number(row.querySelector('.quantity-input').value || 0);
                const price = Number(row.querySelector('.price-input').value || 0);

                totalQuantity += quantity;
                grandTotal += quantity * price;
            });

            document.getElementById('grand-total').innerText = formatMoney(grandTotal);
            document.getElementById('total-row').innerText = rows.length;
            document.getElementById('total-quantity').innerText = totalQuantity;
        }

        function fillProductInfo(select) {
            const option = select.options[select.selectedIndex];
            const price = option.getAttribute('data-price') || 0;
            const stock = option.getAttribute('data-stock') || 0;
            const row = select.closest('.item-row');

            row.querySelector('.price-input').value = price;
            row.querySelector('.stock-text').innerText = stock;

            calculateRow(select);
        }

        function addRow() {
            const tbody = document.getElementById('items-body');
            const firstRow = tbody.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelector('.product-select').value = '';
            newRow.querySelector('.quantity-input').value = 1;
            newRow.querySelector('.price-input').value = 0;
            newRow.querySelector('.stock-text').innerText = 0;
            newRow.querySelector('.row-total').innerText = '0 đ';

            tbody.appendChild(newRow);
            calculateGrandTotal();
        }

        function removeRow(button) {
            const rows = document.querySelectorAll('.item-row');

            if (rows.length <= 1) {
                alert('Đơn hàng phải có ít nhất 1 sản phẩm.');
                return;
            }

            button.closest('.item-row').remove();
            calculateGrandTotal();
        }

        document.addEventListener('DOMContentLoaded', function () {
            calculateGrandTotal();
        });
