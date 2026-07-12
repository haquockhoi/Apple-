// Tách thủ công từ resources/views/admin/invoices/create.blade.php - script 1

        function formatMoney(value) {
            value = Number(value || 0);
            return value.toLocaleString('vi-VN') + ' đ';
        }

        function fillOrderInfo(select) {
            const option = select.options[select.selectedIndex];

            if (!select.value) {
                document.getElementById('order-code').innerText = 'Chưa chọn';
                document.getElementById('order-customer').innerText = 'Chưa chọn';
                document.getElementById('order-total').innerText = '0 đ';
                return;
            }

            document.getElementById('order-code').innerText = option.getAttribute('data-code') || 'Chưa có';
            document.getElementById('order-customer').innerText = option.getAttribute('data-customer') || 'Khách lẻ';
            document.getElementById('order-total').innerText = formatMoney(option.getAttribute('data-total') || 0);
        }
