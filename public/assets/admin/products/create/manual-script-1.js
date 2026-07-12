// Tách thủ công từ resources/views/admin/products/create.blade.php - script 1

        document.querySelectorAll('[data-create-tab]').forEach(function (button) {
            button.addEventListener('click', function () {
                const tab = this.dataset.createTab;

                document.querySelectorAll('[data-create-tab]').forEach(function (btn) {
                    btn.classList.remove('active');
                });

                document.querySelectorAll('.create-tab-panel').forEach(function (panel) {
                    panel.classList.remove('active');
                });

                this.classList.add('active');

                if (tab === 'description') {
                    document.getElementById('createTabDescription')?.classList.add('active');
                } else if (tab === 'warranty') {
                    document.getElementById('createTabWarranty')?.classList.add('active');
                } else {
                    document.getElementById('createTabInfo')?.classList.add('active');
                }
            });
        });

        const createImageInput = document.getElementById('createImageInput');

        if (createImageInput) {
            createImageInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                const preview = document.getElementById('createImagePreview');
                const placeholder = document.getElementById('createImagePlaceholder');

                if (!file || !preview || !placeholder) {
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            });
        }
