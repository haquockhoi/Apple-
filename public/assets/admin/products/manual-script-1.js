// Tách thủ công từ resources/views/admin/products/index.blade.php - script 1
const __apple_cfg_admin_products_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/products/index.blade.php#1', error);
        return {};
    }
})();

            function openProductCreateModal() {
                const modal = document.getElementById('productCreateModal');

                if (!modal) {
                    return;
                }

                clearProductAjaxMessages();

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeProductCreateModal() {
                const modal = document.getElementById('productCreateModal');

                if (!modal) {
                    return;
                }

                clearProductAjaxMessages();

                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function openProductEditModal(product) {
                const modal = document.getElementById('productEditModal');
                const form = document.getElementById('productEditForm');

                if (!modal || !form || !product) {
                    return;
                }

                clearProductAjaxMessages();

                form.action = product.update_url || product.edit_url?.replace('/edit', '') || '';

                setInputValue('editProductCodeInput', product.code || '');
                setInputValue('editProductNameInput', product.name || '');
                setInputValue('editProductCategoryInput', product.category_id || '');
                setInputValue('editProductBrandInput', product.brand_id || '');
                setInputValue('editProductBrandTextInput', product.brand_name || '');
                setInputValue('editProductSupplierInput', product.supplier_id || '');
                setInputValue('editProductTypeInput', product.product_type || 'product');
                setInputValue('editProductLocationInput', product.location || '');
                setInputValue('editProductImportPriceInput', product.import_price ?? 0);
                setInputValue('editProductSellingPriceInput', product.selling_price ?? 0);
                setInputValue('editProductSellingPriceReadonly', product.selling_price ?? 0);
                setInputValue('editProductStockInput', product.stock_quantity ?? 0);
                setInputValue('editProductUnitInput', product.unit || 'cái');
                setProductEditorValue('editProductDescriptionEditor', 'editProductDescriptionInput', product.description || '');
                setProductAttributes('editProductAttributes', product.product_attributes || []);

                const statusInput = document.getElementById('editProductStatusInput');
                const directSaleInput = document.getElementById('editProductDirectSaleInput');
                const warrantyInput = document.getElementById('editProductWarrantyInput');
                const channelLinkedInput = document.getElementById('editProductChannelLinkedInput');

                if (statusInput) {
                    statusInput.checked = product.status !== false && product.status !== 0 && product.status !== '0';
                }

                if (directSaleInput) {
                    directSaleInput.checked = product.is_direct_sale !== false && product.is_direct_sale !== 0 && product.is_direct_sale !== '0';
                }

                if (warrantyInput) {
                    warrantyInput.checked = product.has_warranty === true || product.has_warranty === 1 || product.has_warranty === '1';
                }

                if (channelLinkedInput) {
                    channelLinkedInput.checked = product.is_channel_linked === true || product.is_channel_linked === 1 || product.is_channel_linked === '1';
                }

                setEditProductImage(product.image_url || '', product.image_urls || []);

                document.querySelector('[data-edit-product-tab="info"]')?.click();

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function openProductEditModalFromButton(button) {
                if (!button || !button.dataset.product) {
                    return;
                }

                try {
                    openProductEditModal(JSON.parse(button.dataset.product));
                } catch (error) {
                    console.error('Không đọc được dữ liệu sản phẩm để sửa.', error);
                }
            }


            function openProductCopyModalFromButton(button) {
                if (!button || !button.dataset.product) {
                    return;
                }

                try {
                    openProductCopyModal(JSON.parse(button.dataset.product));
                } catch (error) {
                    console.error('Không đọc được dữ liệu sản phẩm để sao chép.', error);
                }
            }

            function openProductCopyModal(product) {
                const modal = document.getElementById('productCreateModal');
                const form = document.getElementById('productCreateForm');

                if (!modal || !form || !product) {
                    return;
                }

                resetProductCreateForm(form);
                clearProductAjaxMessages();

                const title = modal.querySelector('.product-modal-header h2');
                if (title) {
                    title.innerText = 'Tạo hàng hóa';
                }

                // Kiot sao chép: mở form tạo mới, copy dữ liệu cũ nhưng để mã hàng tự sinh.
                setFormFieldValue(form, 'code', '');
                setFormFieldValue(form, 'name', product.name || '');
                setFormFieldValue(form, 'category_id', product.category_id || '');
                setFormFieldValue(form, 'brand_id', product.brand_id || '');
                setFormFieldValue(form, 'brand', product.brand_name || '');
                setFormFieldValue(form, 'supplier_id', product.supplier_id || '');
                setFormFieldValue(form, 'product_type', product.product_type || 'product');
                setFormFieldValue(form, 'location', product.location || '');
                setFormFieldValue(form, 'import_price', product.import_price ?? 0);
                setFormFieldValue(form, 'selling_price', product.selling_price ?? 0);
                setFormFieldValue(form, 'stock_quantity', product.stock_quantity ?? 0);
                setFormFieldValue(form, 'unit', product.unit || 'cái');

                setCheckboxValue(form, 'status', product.status !== false && product.status !== 0 && product.status !== '0');
                setCheckboxValue(form, 'has_warranty', product.has_warranty === true || product.has_warranty === 1 || product.has_warranty === '1');
                setCheckboxValue(form, 'is_direct_sale', product.is_direct_sale !== false && product.is_direct_sale !== 0 && product.is_direct_sale !== '0');
                setCheckboxValue(form, 'is_channel_linked', product.is_channel_linked === true || product.is_channel_linked === 1 || product.is_channel_linked === '1');

                setProductEditorValue('createProductDescriptionEditor', 'createProductDescriptionInput', product.description || '');
                setProductAttributes('createProductAttributes', product.product_attributes || []);

                setCopiedProductImages(form, product);
                setCreateProductImagePreview(product.image_url || '', product.image_urls || []);

                document.querySelector('[data-product-tab="info"]')?.click();
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function setFormFieldValue(form, name, value) {
                const field = form.querySelector('[name="' + name + '"]');
                if (field) {
                    field.value = value ?? '';
                }
            }

            function setCheckboxValue(form, name, checked) {
                const field = form.querySelector('[name="' + name + '"]');
                if (field) {
                    field.checked = !!checked;
                }
            }

            function setCopiedProductImages(form, product) {
                form.querySelectorAll('.js-copied-product-image').forEach(function (input) {
                    input.remove();
                });

                if (product.image) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'copied_image';
                    input.value = product.image;
                    input.className = 'js-copied-product-image';
                    form.appendChild(input);
                }

                const copiedImages = Array.isArray(product.image_paths) && product.image_paths.length
                    ? product.image_paths
                    : [];

                if (copiedImages.length) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'copied_images';
                    input.value = JSON.stringify(copiedImages);
                    input.className = 'js-copied-product-image';
                    form.appendChild(input);
                }
            }

            function setCreateProductImagePreview(mainImageUrl, imageUrls) {
                const preview = document.getElementById('productModalMainImagePreview');
                const placeholder = document.getElementById('productModalMainImagePlaceholder');

                if (preview && placeholder) {
                    if (mainImageUrl) {
                        preview.src = mainImageUrl;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    } else {
                        preview.src = '';
                        preview.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                    }
                }

                renderProductImageSlots(
                    document.getElementById('productModalGalleryImageMiniList'),
                    Array.isArray(imageUrls) ? imageUrls : [],
                    'productModalGalleryImageInput'
                );
            }

            function printProductLabelFromButton(button) {
                if (!button || !button.dataset.product) {
                    return;
                }

                try {
                    printProductLabel(JSON.parse(button.dataset.product));
                } catch (error) {
                    console.error('Không đọc được dữ liệu sản phẩm để in.', error);
                }
            }

            function printProductLabel(product) {
                window.currentProductPrintData = product || {};
                const modal = document.getElementById('productPrintLabelModal');

                if (!modal) {
                    printProductLabelSheet('roll_1');
                    return;
                }

                const quantityInput = document.getElementById('productPrintQuantity');
                if (quantityInput) {
                    quantityInput.value = 1;
                }

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeProductPrintLabelModal() {
                const modal = document.getElementById('productPrintLabelModal');

                if (!modal) {
                    return;
                }

                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function exportProductPrintSample() {
                const product = window.currentProductPrintData || {};
                const code = product.code || '---';
                const name = product.name || 'Hàng hóa';
                const rawPrice = Number(product.selling_price || 0);
                const priceType = document.getElementById('productPrintPriceType')?.value || 'price';
                const currencyType = document.getElementById('productPrintCurrencyType')?.value || 'vnd';
                const contentType = document.getElementById('productPrintContentType')?.value || 'code';
                const quantity = Math.max(1, Number(document.getElementById('productPrintQuantity')?.value || 1));
                const priceText = priceType === 'no_price' ? '' : (formatProductMoney(rawPrice) + (currencyType === 'vnd' ? ' VNĐ' : ''));

                const rows = [];
                for (let index = 1; index <= quantity; index++) {
                    rows.push({
                        stt: index,
                        code: code,
                        name: contentType === 'name_code' ? name : '',
                        price: priceText,
                        barcode: code
                    });
                }

                const htmlRows = rows.map(function (row) {
                    return `
                        <tr>
                            <td>${row.stt}</td>
                            <td>${escapeHtml(row.code)}</td>
                            <td>${escapeHtml(row.name)}</td>
                            <td>${escapeHtml(row.price)}</td>
                            <td>${escapeHtml(row.barcode)}</td>
                        </tr>
                    `;
                }).join('');

                const excelHtml = `
                    <html xmlns:o="urn:schemas-microsoft-com:office:office"
                        xmlns:x="urn:schemas-microsoft-com:office:excel"
                        xmlns="http://www.w3.org/TR/REC-html40">
                    <head>
                        <meta charset="utf-8">
                        <link rel="stylesheet" href="${__apple_cfg_admin_products_index_blade_php_1.e0}?v=2">
                    </head>
                    <body>
                        <table>
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã hàng</th>
                                    <th>Tên hàng</th>
                                    <th>Giá bán</th>
                                    <th>Mã vạch</th>
                                </tr>
                            </thead>
                            <tbody>${htmlRows}</tbody>
                        </table>
                    </body>
                    </html>
                `;

                const blob = new Blob(['\ufeff' + excelHtml], {
                    type: 'application/vnd.ms-excel;charset=utf-8;'
                });

                const downloadUrl = URL.createObjectURL(blob);
                const link = document.createElement('a');
                const fileCode = String(code || 'tem-ma').replace(/[^a-zA-Z0-9_-]/g, '-');
                link.href = downloadUrl;
                link.download = 'TemMa_' + fileCode + '_' + new Date().toISOString().slice(0, 10) + '.xls';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(downloadUrl);

                if (typeof showProductToast === 'function') {
                    showProductToast('Đã xuất file Excel tem mã');
                }
            }

            function printProductLabelSheet(templateKey = 'roll_1') {
                const product = window.currentProductPrintData || {};
                const code = escapeHtml(product.code || '---');
                const name = escapeHtml(product.name || 'Hàng hóa');
                const rawPrice = Number(product.selling_price || 0);
                const price = formatProductMoney(rawPrice);
                const quantity = Math.max(1, Number(document.getElementById('productPrintQuantity')?.value || 1));
                const contentType = document.getElementById('productPrintContentType')?.value || 'code';
                const priceType = document.getElementById('productPrintPriceType')?.value || 'price';
                const currencyType = document.getElementById('productPrintCurrencyType')?.value || 'vnd';
                const shopNameType = document.getElementById('productPrintShopNameType')?.value || 'hide';

                const templateMap = {
                    roll_3: { labelClass: 'label-small', columns: 3, title: 'Mẫu giấy cuộn 3 nhãn' },
                    roll_2: { labelClass: 'label-medium', columns: 2, title: 'Mẫu giấy cuộn 2 nhãn' },
                    roll_1: { labelClass: 'label-large', columns: 1, title: 'Mẫu giấy cuộn 1 nhãn' },
                    a4_12: { labelClass: 'label-a4-12', columns: 3, title: 'Mẫu giấy 12 nhãn' },
                    a4_65: { labelClass: 'label-a4-65', columns: 5, title: 'Mẫu giấy 65 nhãn' },
                    jewelry: { labelClass: 'label-jewelry', columns: 1, title: 'Mẫu tem hàng trang sức' },
                };

                const template = templateMap[templateKey] || templateMap.roll_1;
                const printWindow = window.open('', '_blank', 'width=980,height=720');

                if (!printWindow) {
                    alert('Trình duyệt đang chặn popup in. Vui lòng cho phép popup.');
                    return;
                }

                const priceHtml = priceType === 'no_price'
                    ? ''
                    : `<div class="price">${price}${currencyType === 'vnd' ? ' VNĐ' : ''}</div>`;

                const shopHtml = shopNameType === 'show'
                    ? '<div class="shop-name">Apple Admin</div>'
                    : '';

                const nameHtml = contentType === 'name_code'
                    ? `<div class="name">${name}</div>`
                    : '';

                const labels = Array.from({ length: quantity }).map(function () {
                    return `
                        <div class="label ${template.labelClass}">
                            ${shopHtml}
                            ${nameHtml}
                            <div class="code">${code}</div>
                            <div class="barcode">||||||||||||||||</div>
                            ${priceHtml}
                        </div>
                    `;
                }).join('');

                printWindow.document.write(`
                    <!doctype html>
                    <html>
                    <head>
                        <meta charset="utf-8">
                        <title>In tem mã - ${template.title}</title>
                        <link rel="stylesheet" href="${__apple_cfg_admin_products_index_blade_php_1.e1}?v=3">
                    </head>
                    <body>
                        <div class="print-toolbar">
                            <h1>${template.title}</h1>
                            <button onclick="window.print()">In</button>
                        </div>
                        <div class="sheet">${labels}</div>
                    </body>
                    </html>
                `);
                printWindow.document.close();
            }

            function closeProductEditModal() {
                const modal = document.getElementById('productEditModal');

                if (!modal) {
                    return;
                }

                clearProductAjaxMessages();

                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            function setInputValue(id, value) {
                const element = document.getElementById(id);

                if (element) {
                    element.value = value ?? '';
                }
            }

            function setEditProductImage(imageUrl, imageUrls = []) {
                const preview = document.getElementById('editProductMainImagePreview');
                const placeholder = document.getElementById('editProductMainImagePlaceholder');
                const mainInput = document.getElementById('editProductMainImageInput');
                const galleryInput = document.getElementById('editProductGalleryImageInput');
                const miniList = document.getElementById('editProductGalleryImageMiniList');

                if (mainInput) {
                    mainInput.value = '';
                }

                if (galleryInput) {
                    galleryInput.value = '';
                }

                if (preview && placeholder) {
                    if (imageUrl) {
                        preview.src = imageUrl;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    } else {
                        preview.src = '';
                        preview.classList.add('hidden');
                        placeholder.classList.remove('hidden');
                    }
                }

                productGalleryFileStore.edit = [];
                const galleryUrls = Array.isArray(imageUrls) ? imageUrls : [];
                renderProductImageSlots(miniList, galleryUrls, 'editProductGalleryImageInput');
            }


            document.querySelectorAll('[data-product-tab]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const tab = this.dataset.productTab;

                    document.querySelectorAll('[data-product-tab]').forEach(function (btn) {
                        btn.classList.remove('active');
                    });

                    document.querySelectorAll('.product-tab-panel').forEach(function (panel) {
                        panel.classList.remove('active');
                    });

                    this.classList.add('active');

                    if (tab === 'description') {
                        document.getElementById('productTabDescription')?.classList.add('active');
                    } else if (tab === 'warranty') {
                        document.getElementById('productTabWarranty')?.classList.add('active');
                    } else {
                        document.getElementById('productTabInfo')?.classList.add('active');
                    }
                });
            });

            document.querySelectorAll('[data-edit-product-tab]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const tab = this.dataset.editProductTab;

                    document.querySelectorAll('[data-edit-product-tab]').forEach(function (btn) {
                        btn.classList.remove('active');
                    });

                    document.querySelectorAll('.edit-product-tab-panel').forEach(function (panel) {
                        panel.classList.remove('active');
                    });

                    this.classList.add('active');

                    if (tab === 'description') {
                        document.getElementById('editProductTabDescription')?.classList.add('active');
                    } else if (tab === 'warranty') {
                        document.getElementById('editProductTabWarranty')?.classList.add('active');
                    } else {
                        document.getElementById('editProductTabInfo')?.classList.add('active');
                    }
                });
            });


            let productBrandTargetInputId = 'productBrandInput';

            

            let productCategoryQuickTargetFormId = 'productCreateForm';

            function openCategoryQuickModal(targetFormId = 'productCreateForm') {
                productCategoryQuickTargetFormId = targetFormId || 'productCreateForm';
                const modal = document.getElementById('categoryQuickModal');
                const input = document.getElementById('categoryQuickInput');

                if (!modal) {
                    return;
                }

                if (input) {
                    input.value = '';
                }

                modal.classList.remove('hidden');
                setTimeout(function () {
                    input?.focus();
                }, 50);
            }

            function closeCategoryQuickModal() {
                document.getElementById('categoryQuickModal')?.classList.add('hidden');
            }

            async function applyQuickCategory() {
        const input = document.getElementById('categoryQuickInput');
        const name = (input?.value || '').trim();

        if (!name) {
            input?.focus();
            return;
        }

        // Kiểm tra trùng trong tất cả select category_id trên trang
        const allSelects = document.querySelectorAll('select[name="category_id"]');
        let existingId = null;

        allSelects.forEach(function (select) {
            const found = Array.from(select.options).find(function (option) {
                return option.textContent.trim().toLowerCase() === name.toLowerCase() && option.value;
            });
            if (found) existingId = found.value;
        });

        if (existingId) {
            allSelects.forEach(function (select) { select.value = existingId; });
            closeCategoryQuickModal();
            showProductToast('Nhóm hàng đã tồn tại, đã chọn.');
            return;
        }

        // Disable nút Áp dụng, hiện loading
        const saveBtn = document.querySelector('#categoryQuickModal .brand-mini-save');
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerText = 'Đang lưu...';
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                || document.querySelector('input[name="_token"]')?.value
                || '';

            const response = await fetch("" + __apple_cfg_admin_products_index_blade_php_1.e2 + "", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ name: name }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                alert(result.message || result.errors?.name?.[0] || 'Không tạo được nhóm hàng.');
                return;
            }

            // Append option thật (có ID thật) vào tất cả select trên trang
            const newId   = result.category.id;
            const newName = result.category.name;

            document.querySelectorAll('select[name="category_id"]').forEach(function (select) {
                const already = Array.from(select.options).find(o => o.value == newId);
                if (!already) {
                    const option = document.createElement('option');
                    option.value = newId;
                    option.textContent = newName;
                    select.appendChild(option);
                }
                select.value = newId;
            });

            closeCategoryQuickModal();
            showProductToast('✅ Đã tạo nhóm hàng: ' + newName);

        } catch (error) {
            console.error(error);
            alert('Lỗi kết nối. Vui lòng thử lại.');
        } finally {
            if (saveBtn) {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Áp dụng';
            }
        }
    }

            function openBrandQuickModal(targetInputId = 'productBrandInput') {
                const modal = document.getElementById('brandQuickModal');
                const input = document.getElementById('brandQuickInput');
                const brandInput = document.getElementById(targetInputId);

                productBrandTargetInputId = targetInputId;

                if (!modal) {
                    return;
                }

                modal.classList.remove('hidden');

                if (input) {
                    input.value = brandInput ? brandInput.value : '';
                    setTimeout(function () {
                        input.focus();
                    }, 50);
                }
            }

            function closeBrandQuickModal() {
                const modal = document.getElementById('brandQuickModal');

                if (modal) {
                    modal.classList.add('hidden');
                }
            }

            function applyQuickBrand() {
                const input = document.getElementById('brandQuickInput');
                const brandInput = document.getElementById(productBrandTargetInputId || 'productBrandInput');

                if (!input || !brandInput) {
                    return;
                }

                const value = input.value.trim();

                if (!value) {
                    input.focus();
                    return;
                }

                if (brandInput.tagName === 'SELECT') {
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = value;
                    option.selected = true;
                    brandInput.appendChild(option);

                    const hiddenBrand = brandInput.id === 'editProductBrandInput'
                        ? document.getElementById('editProductBrandTextInput')
                        : document.getElementById('productBrandTextInput');

                    if (hiddenBrand) {
                        hiddenBrand.value = value;
                    }
                } else {
                    brandInput.value = value;
                }
                closeBrandQuickModal();
                brandInput.focus();
            }

            const productModalMainImageInput = document.getElementById('productModalMainImageInput');

            if (productModalMainImageInput) {
                productModalMainImageInput.addEventListener('change', function () {
                    renderProductSingleImagePreview(this, 'productModalMainImagePreview', 'productModalMainImagePlaceholder');
                });
            }

            const productModalGalleryImageInput = document.getElementById('productModalGalleryImageInput');

            const productGalleryFileStore = {
                create: [],
                edit: [],
            };

            if (productModalGalleryImageInput) {
                productModalGalleryImageInput.addEventListener('change', function () {
                    renderProductGalleryImagePreview(this, 'productModalGalleryImageMiniList', 'create');
                });
            }

            const editProductMainImageInput = document.getElementById('editProductMainImageInput');

            if (editProductMainImageInput) {
                editProductMainImageInput.addEventListener('change', function () {
                    renderProductSingleImagePreview(this, 'editProductMainImagePreview', 'editProductMainImagePlaceholder');
                });
            }

            const editProductGalleryImageInput = document.getElementById('editProductGalleryImageInput');

            if (editProductGalleryImageInput) {
                editProductGalleryImageInput.addEventListener('change', function () {
                    renderProductGalleryImagePreview(this, 'editProductGalleryImageMiniList', 'edit');
                });
            }


            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeBrandQuickModal();
                    closeProductCreateModal();
                    closeProductEditModal();
                }
            });

            if (__apple_cfg_admin_products_index_blade_php_1.if0) {
                window.addEventListener('load', function () {
                    openProductCreateModal();
                });
            }


            function toggleProductDetail(productId) {
                const detailRow = document.getElementById('product-detail-' + productId);
                const clickedRow = detailRow ? detailRow.previousElementSibling : null;

                if (!detailRow || !clickedRow) {
                    return;
                }

                const isOpening = detailRow.classList.contains('hidden');

                document.querySelectorAll('.kiot-product-detail-row').forEach(function (row) {
                    row.classList.add('hidden');
                });

                document.querySelectorAll('.kiot-product-row').forEach(function (row) {
                    row.classList.remove('active');
                });

               if (isOpening) {
                    detailRow.classList.remove('hidden');
                    clickedRow.classList.add('active');
                }
            }



            function formatProductEditor(editorId, command) {
                const editor = document.getElementById(editorId);

                if (!editor) {
                    return;
                }

                editor.focus();
                document.execCommand(command, false, null);
            }

            function setProductEditorValue(editorId, inputId, value) {
                const editor = document.getElementById(editorId);
                const input = document.getElementById(inputId);

                if (editor) {
                    editor.innerHTML = value || '';
                }

                if (input) {
                    input.value = value || '';
                }
            }

            function syncProductFormExtraData(form) {
                if (!form) {
                    return;
                }

                const createEditor = document.getElementById('createProductDescriptionEditor');
                const createInput = document.getElementById('createProductDescriptionInput');

                if (form.id === 'productCreateForm' && createEditor && createInput) {
                    createInput.value = createEditor.innerHTML.trim();
                }

                const editEditor = document.getElementById('editProductDescriptionEditor');
                const editInput = document.getElementById('editProductDescriptionInput');

                if (form.id === 'productEditForm' && editEditor && editInput) {
                    editInput.value = editEditor.innerHTML.trim();
                }

                syncProductAttributes('createProductAttributes', 'createProductAttributesJson');
                syncProductAttributes('editProductAttributes', 'editProductAttributesJson');
            }

            function addProductAttributeRow(listId, name = '', value = '') {
                const list = document.getElementById(listId);

                if (!list) {
                    return;
                }

                const row = document.createElement('div');
                row.className = 'attribute-row';

                row.innerHTML = `
                    <select class="attribute-name">
                        <option value="">Chọn thuộc tính</option>
                        <option value="Màu sắc">Màu sắc</option>
                        <option value="RAM">RAM</option>
                        <option value="SSD">SSD</option>
                        <option value="CPU">CPU</option>
                        <option value="Màn hình">Màn hình</option>
                    </select>
                    <input type="text" class="attribute-value" placeholder="Nhập giá trị">
                    <button type="button" onclick="removeProductAttributeRow(this)">×</button>
                `;

                list.appendChild(row);

                row.querySelector('.attribute-name').value = name || '';
                row.querySelector('.attribute-value').value = value || '';
            }

            function removeProductAttributeRow(button) {
                const row = button.closest('.attribute-row');

                if (!row) {
                    return;
                }

                const list = row.parentElement;

                if (list && list.querySelectorAll('.attribute-row').length > 1) {
                    row.remove();
                } else {
                    row.querySelector('.attribute-name').value = '';
                    row.querySelector('.attribute-value').value = '';
                }
            }

            function syncProductAttributes(listId, inputId) {
                const list = document.getElementById(listId);
                const input = document.getElementById(inputId);

                if (!list || !input) {
                    return;
                }

                const attributes = Array.from(list.querySelectorAll('.attribute-row')).map(function (row) {
                    return {
                        name: row.querySelector('.attribute-name')?.value || '',
                        value: row.querySelector('.attribute-value')?.value || ''
                    };
                }).filter(function (item) {
                    return item.name || item.value;
                });

                input.value = JSON.stringify(attributes);
            }

            function setProductAttributes(listId, attributes) {
                const list = document.getElementById(listId);

                if (!list) {
                    return;
                }

                list.innerHTML = '';

                if (!Array.isArray(attributes) || attributes.length === 0) {
                    addProductAttributeRow(listId);
                    return;
                }

                attributes.forEach(function (item) {
                    addProductAttributeRow(listId, item.name || '', item.value || '');
                });
            }

            function renderProductImageSlots(miniList, sources = [], inputId = '') {
                if (!miniList) {
                    return;
                }

                miniList.innerHTML = '';

                const addButton = document.createElement('button');
                addButton.type = 'button';
                addButton.className = 'image-mini-add';
                addButton.textContent = '+';
                addButton.addEventListener('click', function () {
                    if (inputId) {
                        document.getElementById(inputId)?.click();
                    }
                });
                miniList.appendChild(addButton);

                sources.slice(0, 3).forEach(function (source) {
                    const item = document.createElement('div');
                    const img = document.createElement('img');

                    img.src = source;
                    img.alt = 'Ảnh phụ sản phẩm';

                    item.appendChild(img);
                    miniList.appendChild(item);
                });

                const emptyCount = Math.max(0, 3 - Math.min(sources.length, 3));

                for (let i = 0; i < emptyCount; i++) {
                    const placeholder = document.createElement('div');
                    placeholder.className = 'image-mini-placeholder';
                    placeholder.innerHTML = '<div class="kiot-mini-image-icon"><span></span></div>';
                    miniList.appendChild(placeholder);
                }
            }

            function renderProductSingleImagePreview(input, previewId, placeholderId) {
                const file = input.files && input.files[0] ? input.files[0] : null;
                const preview = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);

                if (!file || !preview || !placeholder) {
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }

            function syncProductGalleryInput(input, files) {
                if (!input || typeof DataTransfer === 'undefined') {
                    return;
                }

                const dataTransfer = new DataTransfer();

                files.slice(0, 3).forEach(function (file) {
                    dataTransfer.items.add(file);
                });

                input.files = dataTransfer.files;
            }

            function renderProductGalleryImagePreview(input, miniListId, mode = 'create') {
                const selectedFiles = Array.from(input.files || []);
                const miniList = document.getElementById(miniListId);

                if (!miniList) {
                    return;
                }

                const storeKey = mode === 'edit' ? 'edit' : 'create';
                const currentFiles = productGalleryFileStore[storeKey] || [];
                const remainSlot = Math.max(0, 3 - currentFiles.length);
                const nextFiles = currentFiles.concat(selectedFiles.slice(0, remainSlot)).slice(0, 3);

                productGalleryFileStore[storeKey] = nextFiles;
                syncProductGalleryInput(input, nextFiles);

                const sources = nextFiles.map(function (file) {
                    return URL.createObjectURL(file);
                });

                renderProductImageSlots(miniList, sources, input.id || '');
            }

            const productCreateForm = document.getElementById('productCreateForm');

            if (productCreateForm) {
                productCreateForm.addEventListener('submit', async function (event) {
                    event.preventDefault();

                    const form = this;
                    const submitter = event.submitter;
                    const saveAction = submitter ? submitter.value : 'save';
                    syncProductFormExtraData(form);
                    const formData = new FormData(form);

                    if (submitter && submitter.name) {
                        formData.set(submitter.name, submitter.value);
                    }

                    clearProductAjaxMessages();

                    const submitButtons = form.querySelectorAll('button[type="submit"]');

                    submitButtons.forEach(function (button) {
                        button.disabled = true;
                        button.dataset.originalText = button.innerText;
                        button.innerText = 'Đang lưu...';
                    });

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            showProductAjaxError(result);
                            return;
                        }

                        appendAjaxProductToTable(result.product);
                        increaseProductTotalCount();
                        showProductAjaxSuccess(result.message || 'Tạo hàng hóa thành công.');
                        showProductToast(result.message || 'Hàng hóa đã được tạo thành công');

                        if (saveAction === 'continue') {
                            resetProductCreateForm(form);
                        } else {
                            setTimeout(function () {
                                closeProductCreateModal();
                                resetProductCreateForm(form);
                            }, 450);
                        }
                    } catch (error) {
                        showProductAjaxError({
                            message: 'Không gửi được dữ liệu. Vui lòng thử lại.'
                        });
                    } finally {
                        submitButtons.forEach(function (button) {
                            button.disabled = false;
                            button.innerText = button.dataset.originalText || 'Lưu';
                        });
                    }
                });
            }

            const productEditForm = document.getElementById('productEditForm');

            if (productEditForm) {
                productEditForm.addEventListener('submit', async function (event) {
                    event.preventDefault();

                    const form = this;
                    syncProductFormExtraData(form);
                    const formData = new FormData(form);

                    clearProductAjaxMessages();

                    const submitButtons = form.querySelectorAll('button[type="submit"]');

                    submitButtons.forEach(function (button) {
                        button.disabled = true;
                        button.dataset.originalText = button.innerText;
                        button.innerText = 'Đang lưu...';
                    });

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            showProductAjaxError(result);
                            return;
                        }

                        updateAjaxProductInTable(result.product);
                        showProductAjaxSuccess(result.message || 'Cập nhật hàng hóa thành công.');

                        setTimeout(function () {
                            closeProductEditModal();
                        }, 450);
                    } catch (error) {
                        showProductAjaxError({
                            message: 'Không gửi được dữ liệu. Vui lòng thử lại.'
                        });
                    } finally {
                        submitButtons.forEach(function (button) {
                            button.disabled = false;
                            button.innerText = button.dataset.originalText || 'Lưu';
                        });
                    }
                });
            }

            function clearProductAjaxMessages() {
                const boxes = [
                    document.getElementById('productAjaxSuccess'),
                    document.getElementById('productAjaxError'),
                    document.getElementById('editProductAjaxSuccess'),
                    document.getElementById('editProductAjaxError')
                ];

                boxes.forEach(function (box) {
                    if (box) {
                        box.classList.add('hidden');
                        box.innerHTML = '';
                    }
                });
            }

            function showProductToast(message) {
                let toast = document.getElementById('productToastMessage');

                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'productToastMessage';
                    toast.style.position = 'fixed';
                    toast.style.right = '18px';
                    toast.style.bottom = '18px';
                    toast.style.zIndex = '99999';
                    toast.style.background = '#ecfdf5';
                    toast.style.color = '#047857';
                    toast.style.border = '1px solid #86efac';
                    toast.style.borderRadius = '8px';
                    toast.style.padding = '12px 16px';
                    toast.style.boxShadow = '0 12px 30px rgba(15, 23, 42, .18)';
                    toast.style.fontWeight = '700';
                    document.body.appendChild(toast);
                }

                toast.innerHTML = '✅ ' + escapeHtml(message || 'Thao tác thành công');
                toast.style.display = 'block';

                clearTimeout(window.productToastTimer);
                window.productToastTimer = setTimeout(function () {
                    toast.style.display = 'none';
                }, 2600);
            }

            function showProductAjaxSuccess(message) {
                const editModal = document.getElementById('productEditModal');
                const isEditOpen = editModal && !editModal.classList.contains('hidden');
                const successBox = document.getElementById(isEditOpen ? 'editProductAjaxSuccess' : 'productAjaxSuccess');

                if (!successBox) {
                    return;
                }

                successBox.innerText = message;
                successBox.classList.remove('hidden');
            }

            function showProductAjaxError(result) {
                const editModal = document.getElementById('productEditModal');
                const isEditOpen = editModal && !editModal.classList.contains('hidden');
                const errorBox = document.getElementById(isEditOpen ? 'editProductAjaxError' : 'productAjaxError');

                if (!errorBox) {
                    return;
                }

                let html = '<strong>Có lỗi xảy ra:</strong>';

                if (result && result.errors) {
                    html += '<ul>';

                    Object.keys(result.errors).forEach(function (field) {
                        result.errors[field].forEach(function (message) {
                            html += '<li>' + escapeHtml(message) + '</li>';
                        });
                    });

                    html += '</ul>';
                } else {
                    html += '<div style="margin-top: 6px;">' + escapeHtml(result?.message || 'Không thể lưu hàng hóa.') + '</div>';
                }

                errorBox.innerHTML = html;
                errorBox.classList.remove('hidden');
            }

            function appendAjaxProductToTable(product) {
                const tbody = document.getElementById('productTableBody');

                if (!tbody || !product) {
                    return;
                }

                const emptyRow = tbody.querySelector('.empty-state')?.closest('tr');

                if (emptyRow) {
                    emptyRow.remove();
                }

                const summaryRow = tbody.querySelector('.kiot-summary-row');

                if (!summaryRow) {
                    tbody.insertAdjacentHTML('afterbegin', buildProductSummaryRow(product.stock_quantity || 0));
                } else {
                    const stockCell = summaryRow.querySelector('td:nth-child(7)');

                    if (stockCell) {
                        const currentStock = Number(String(stockCell.innerText || '0').replaceAll('.', '').replaceAll(',', '')) || 0;
                        stockCell.innerText = currentStock + Number(product.stock_quantity || 0);
                    }
                }

                const insertTarget = tbody.querySelector('.kiot-summary-row');

                if (insertTarget) {
                    insertTarget.insertAdjacentHTML('afterend', buildProductRows(product));
                } else {
                    tbody.insertAdjacentHTML('afterbegin', buildProductRows(product));
                }
            }

            function updateAjaxProductInTable(product) {
                const tbody = document.getElementById('productTableBody');

                if (!tbody || !product || !product.id) {
                    return;
                }

                const detailRow = document.getElementById('product-detail-' + product.id);
                const mainRow = detailRow ? detailRow.previousElementSibling : null;
                const html = buildProductRows(product);

                if (mainRow && detailRow) {
                    mainRow.insertAdjacentHTML('beforebegin', html);
                    mainRow.remove();
                    detailRow.remove();
                    return;
                }

                const oldButton = document.querySelector('[data-product*="\\\"id\\\":' + product.id + '"]');

                if (oldButton) {
                    const oldDetailRow = oldButton.closest('tr');
                    const oldMainRow = oldDetailRow ? oldDetailRow.previousElementSibling : null;

                    if (oldMainRow && oldDetailRow) {
                        oldMainRow.insertAdjacentHTML('beforebegin', html);
                        oldMainRow.remove();
                        oldDetailRow.remove();
                        return;
                    }
                }

                appendAjaxProductToTable(product);
            }

            function buildProductSummaryRow(stockQuantity) {
                return `
                    <tr class="kiot-summary-row">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-center font-bold">${escapeHtml(stockQuantity ?? 0)}</td>
                        <td class="text-center font-bold">0</td>
                        <td class="text-center">---</td>
                        <td class="text-center">---</td>
                    </tr>
                `;
            }

            function productPayloadForEdit(product) {
                const updateUrl = product.update_url
                    || (product.edit_url ? String(product.edit_url).replace(/\/edit$/, '') : '')
                    || (product.id ? `/admin/products/${product.id}` : '');

                return {
                    id: product.id,
                    update_url: updateUrl,
                    edit_url: product.edit_url || '',
                    delete_url: product.delete_url || '',
                    code: product.code || '',
                    name: product.name || '',
                    category_id: product.category_id || '',
                    category_name: product.category_name || 'Chưa phân nhóm',
                    brand_id: product.brand_id || '',
                    brand_name: product.brand_name || product.brand || 'Chưa có',
                    supplier_id: product.supplier_id || '',
                    supplier_name: product.supplier_name || '',
                    location: product.location || '',
                    product_type: product.product_type || 'product',
                    has_warranty: product.has_warranty === true || product.has_warranty === 1 || product.has_warranty === '1',
                    is_direct_sale: product.is_direct_sale !== false && product.is_direct_sale !== 0 && product.is_direct_sale !== '0',
                    is_channel_linked: product.is_channel_linked === true || product.is_channel_linked === 1 || product.is_channel_linked === '1',
                    import_price: product.import_price ?? 0,
                    selling_price: product.selling_price ?? 0,
                    stock_quantity: product.stock_quantity ?? 0,
                    unit: product.unit || 'cái',
                    description: product.description || '',
                    product_attributes: product.product_attributes || [],
                    status: product.status ?? true,
                    image: product.image || '',
                    image_paths: product.image_paths || [],
                    image_url: product.image_url || '',
                    image_urls: product.image_urls || []
                };
            }

            function buildProductRows(product) {
                const imageHtml = product.image_url
                    ? `<img src="${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}">`
                    : '<div class="kiot-default-image kiot-default-image-green"><span class="kiot-default-mountain"></span></div>';

                const description = product.description
                    ? String(product.description).replaceAll('\\n', '<br>')
                    : 'Chưa có mô tả sản phẩm.';

                return `
                    <tr class="kiot-product-row" onclick="toggleProductDetail(${escapeHtml(product.id)})">
                        <td class="text-center">
                           <input type="checkbox" class="product-checkbox" value="${escapeHtml(product.id)}" onclick="event.stopPropagation()">
                        </td>

                        <td class="text-center star">☆</td>

                        <td class="code-col">
                            ${escapeHtml(product.code || '---')}
                        </td>

                        <td>
                            <div class="product-name-cell">
                                <div class="product-thumb">
                                    ${imageHtml}
                                </div>

                                <div>
                                    <div class="product-title">${escapeHtml(product.name || '')}</div>
                                    <div class="product-sub">${escapeHtml(product.category_name || 'Chưa phân nhóm')}</div>
                                </div>
                            </div>
                        </td>

                        <td class="text-right">${formatProductMoney(product.selling_price)}</td>
                        <td class="text-right">${formatProductMoney(product.import_price)}</td>
                        <td class="text-center">${escapeHtml(product.stock_quantity ?? 0)}</td>
                        <td class="text-center">0</td>
                        <td class="text-center">${escapeHtml(product.created_at || '---')}</td>
                        <td class="text-center">---</td>
                    </tr>

                    <tr id="product-detail-${escapeHtml(product.id)}" class="kiot-product-detail-row hidden">
                        <td colspan="10">
                            <div class="kiot-detail-box">
                                <div class="kiot-detail-tabs">
                                    <button class="active" type="button" data-detail-tab="${escapeHtml(product.id)}:info" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'info')">Thông tin</button>
                                    <button type="button" data-detail-tab="${escapeHtml(product.id)}:description" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'description')">Mô tả, ghi chú</button>
                                    <button type="button" data-detail-tab="${escapeHtml(product.id)}:card" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'card')">Thẻ kho</button>
                                    <button type="button" data-detail-tab="${escapeHtml(product.id)}:stock" onclick="event.stopPropagation(); switchProductDetailTab('${escapeHtml(product.id)}', 'stock')">Tồn kho</button>
                                </div>

                                <div class="kiot-detail-body kiot-detail-panel active" data-detail-panel="${escapeHtml(product.id)}:info">
                                    <div class="kiot-detail-head">
                                        <div class="kiot-detail-image">
                                            ${imageHtml}
                                        </div>

                                        <div>
                                            <h2>${escapeHtml(product.name || '')}</h2>

                                            <p>
                                                Nhóm hàng:
                                                <strong>${escapeHtml(product.category_name || 'Chưa phân nhóm')}</strong>
                                            </p>

                                            <div class="detail-tags">
                                                <span>Hàng hóa thường</span>
                                                <span>Bán trực tiếp</span>
                                                <span class="orange">Không tích điểm</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="kiot-detail-grid">
                                        <div class="detail-item">
                                            <label>Mã hàng</label>
                                            <strong>${escapeHtml(product.code || '---')}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Mã vạch</label>
                                            <strong>---</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Tồn kho</label>
                                            <strong>${escapeHtml(product.stock_quantity ?? 0)}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Định mức tồn</label>
                                            <strong>0 - 10</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Giá vốn</label>
                                            <strong>${formatProductMoney(product.import_price)}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Giá bán</label>
                                            <strong>${formatProductMoney(product.selling_price)}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Thương hiệu</label>
                                            <strong>${escapeHtml(product.brand_name || product.brand || 'Chưa có')}</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Vị trí</label>
                                            <strong>Chưa có</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Trọng lượng</label>
                                            <strong>Chưa có</strong>
                                        </div>

                                        <div class="detail-item">
                                            <label>Đơn vị tính</label>
                                            <strong>${escapeHtml(product.unit || 'cái')}</strong>
                                        </div>
                                    </div>

                                    <div class="detail-supplier-box">
                                        <label>Nhà cung cấp</label>
                                        <p>Chưa có dữ liệu nhà cung cấp cho sản phẩm này.</p>
                                    </div>

                                    <div class="detail-note-box">
                                        <label>Mô tả / ghi chú</label>
                                        <p>${description}</p>
                                    </div>
                                </div>

                                
                                <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="${escapeHtml(product.id)}:description">
                                    <div class="kiot-description-grid">
                                        <div class="kiot-description-box">
                                            <strong>Mô tả</strong>
                                            <p>${description || 'Chưa có mô tả'}</p>
                                        </div>
                                        <div class="kiot-description-box">
                                            <strong>Ghi chú đặt hàng</strong>
                                            <p>Chưa có ghi chú</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="${escapeHtml(product.id)}:card">
                                    <div class="kiot-card-table">
                                        <div class="kiot-card-head">
                                            <span>Chứng từ</span>
                                            <span>Thời gian</span>
                                            <span>Loại giao dịch</span>
                                            <span>Đối tác</span>
                                            <span>Giá GD</span>
                                            <span>Giá vốn</span>
                                            <span>Số lượng</span>
                                            <span>Tồn cuối</span>
                                        </div>
                                        <div class="kiot-card-empty">
                                            <div class="kiot-empty-icon"><span></span></div>
                                            <strong>Không có kết quả phù hợp</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="kiot-detail-body kiot-detail-panel hidden" data-detail-panel="${escapeHtml(product.id)}:stock">
                                    <div class="kiot-stock-table">
                                        <div class="kiot-stock-head">
                                            <span>Chi nhánh</span>
                                            <span>Tồn kho</span>
                                            <span>KH đặt</span>
                                            <span>Dự kiến hết hàng</span>
                                            <span>Trạng thái</span>
                                        </div>
                                        <div class="kiot-stock-row">
                                            <span>Chi nhánh trung tâm</span>
                                            <span>${escapeHtml(product.stock_quantity ?? 0)}</span>
                                            <span>0</span>
                                            <span>---</span>
                                            <span><b>Đang kinh doanh</b></span>
                                        </div>
                                    </div>
                                </div>

    <div class="kiot-detail-footer">
                                    <div class="footer-left">
                                        <form id="delete-product-detail-${escapeHtml(product.id)}"
                                            action="${escapeHtml(product.delete_url || '#')}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                    onclick="openDeleteModal('delete-product-detail-${escapeHtml(product.id)}', 'Sản phẩm: ${escapeHtml(product.name || '')}')"
                                                    class="footer-delete">
                                                🗑 Xóa
                                            </button>
                                        </form>

                                        <button type="button"
                                                class="footer-copy"
                                                data-product="${escapeHtml(JSON.stringify(productPayloadForEdit(product)))}"
                                                onclick="event.stopPropagation(); openProductCopyModalFromButton(this)">
                                            📋 Sao chép
                                        </button>
                                    </div>

                                    <div class="footer-right">
                                        <button type="button"
                                                class="detail-edit-btn"
                                                data-product="${escapeHtml(JSON.stringify(productPayloadForEdit(product)))}"
                                                onclick="event.stopPropagation(); openProductEditModalFromButton(this)">
                                            ✎ Chỉnh sửa
                                        </button>

                                        <button type="button"
                                                class="detail-print-btn"
                                                data-product="${escapeHtml(JSON.stringify(productPayloadForEdit(product)))}"
                                                onclick="event.stopPropagation(); printProductLabelFromButton(this)">
                                            🖨 In tem mã
                                        </button>

                                        <button type="button" class="detail-more-btn">
                                            ⋯
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            }

            function resetProductCreateForm(form) {
                form.reset();
                form.querySelectorAll('.js-copied-product-image').forEach(function (input) {
                    input.remove();
                });
                setProductEditorValue('createProductDescriptionEditor', 'createProductDescriptionInput', '');
                setProductAttributes('createProductAttributes', []);
                const preview = document.getElementById('productModalMainImagePreview');
                const placeholder = document.getElementById('productModalMainImagePlaceholder');

                if (preview) {
                    preview.src = '';
                    preview.classList.add('hidden');
                }

                if (placeholder) {
                    placeholder.classList.remove('hidden');
                }

                productGalleryFileStore.create = [];

                const galleryInput = document.getElementById('productModalGalleryImageInput');
                if (galleryInput) {
                    galleryInput.value = '';
                }

                renderProductImageSlots(
                    document.getElementById('productModalGalleryImageMiniList'),
                    [],
                    'productModalGalleryImageInput'
                );

                const infoTab = document.querySelector('[data-product-tab="info"]');

                if (infoTab) {
                    infoTab.click();
                }

                clearProductAjaxMessages();
            }

            function increaseProductTotalCount() {
                const totalElement = document.getElementById('productTotalCount');

                if (!totalElement) {
                    return;
                }

                const current = Number(totalElement.innerText) || 0;
                totalElement.innerText = current + 1;
            }

            function formatProductMoney(value) {
                const numberValue = Number(value || 0);

                return new Intl.NumberFormat('vi-VN').format(numberValue);
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }


            const productImportInput = document.getElementById('productImportInput');

            if (productImportInput) {
                productImportInput.addEventListener('change', function () {
                    if (this.files.length > 0) {
                        document.getElementById('productImportForm').submit();
                    }
                });
            }
