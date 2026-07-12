/* Tách từ resources/views/layouts/admin.blade.php */

let deleteFormId = null;

        function openDeleteModal(formId, itemName) {
            deleteFormId = formId;

            const itemNameElement = document.getElementById('deleteItemName');
            const modalElement = document.getElementById('deleteModal');

            if (itemNameElement) {
                itemNameElement.innerText = itemName || 'Không rõ dữ liệu';
            }

            if (modalElement) {
                modalElement.classList.remove('hidden');
                modalElement.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDeleteModal() {
            deleteFormId = null;

            const modalElement = document.getElementById('deleteModal');

            if (modalElement) {
                modalElement.classList.add('hidden');
                modalElement.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }

        function submitDeleteForm() {
            if (!deleteFormId) {
                return;
            }

            const formElement = document.getElementById(deleteFormId);

            if (formElement) {
                formElement.submit();
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });

        document.addEventListener('click', function (event) {
            const modalElement = document.getElementById('deleteModal');

            if (!modalElement || modalElement.classList.contains('hidden')) {
                return;
            }

            if (event.target === modalElement) {
                closeDeleteModal();
            }
        });
