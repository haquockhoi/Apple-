@extends('layouts.admin')

@section('title', ($editingOrder ? 'Cập nhật hóa đơn' : 'Bán hàng') . ' | Apple Admin')
@section('page-title', $editingOrder ? 'Cập nhật hóa đơn' : 'Bán hàng')

@section('content')
@php
    $editingOrderData = $editingOrderData ?? null;
    $editingQuantities = $editingQuantities ?? [];

    $posProducts = $products->map(function ($product) use ($editingQuantities) {
        $currentOrderQty = (int) ($editingQuantities[$product->id] ?? 0);

        return [
            'id' => $product->id,
            'code' => $product->code ?? '',
            'name' => $product->name,
            'price' => (float) ($product->selling_price ?? 0),
            'stock' => (int) ($product->stock_quantity ?? 0) + $currentOrderQty,
        ];
    })->values();

    $posCustomers = $customers->map(function ($customer) {
        return [
            'id' => $customer->id,
            'code' => $customer->code ?? $customer->customer_code ?? '',
            'name' => $customer->name,
            'phone' => $customer->phone ?? '',
            'email' => $customer->email ?? '',
            'address' => $customer->address ?? '',
        ];
    })->values();
@endphp

<div class="pos-kiot-page">
    <div class="pos-topbar">
        <div class="pos-search-main">
            <span class="pos-search-icon">🔍</span>
            <input id="productSearchInput" type="text" placeholder="Tìm hàng hóa (F3)" autocomplete="off">
        </div>

        <div class="pos-tabs" id="saleTabsBox"></div>

        <div class="pos-top-actions">
            <a href="{{ route('admin.orders.index') }}" title="Mở danh sách đơn hàng">
                <span>🧾</span><b>Đơn hàng</b>
            </a>
            <button type="button" title="Làm mới trang" onclick="window.location.reload()">
                <span>↻</span><b>Làm mới</b>
            </button>
            <button type="button" title="In hóa đơn hiện tại" onclick="window.print()">
                <span>🖨</span><b>In</b>
            </button>
            <strong>{{ auth()->user()->name ?? 'admin apple' }}</strong>
            <span title="Menu">☰</span>
        </div>
    </div>

    @if ($errors->has('cart_json'))
        <div class="pos-alert pos-alert-error">{{ $errors->first('cart_json') }}</div>
    @endif

    @if (session('success'))
        <div class="pos-alert pos-alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ ($returnMode ?? false) ? route('admin.sales.return') : route('admin.sales.checkout') }}" method="POST" id="checkoutForm" class="pos-workspace">
        @csrf

        <input type="hidden" name="order_id" value="{{ $editingOrder?->id }}">
        <input type="hidden" name="return_order_id" value="{{ $returnOrderId ?? '' }}">
        <input type="hidden" name="cart_json" id="cartJsonInput">

        <main class="pos-cart-area">
            <div class="pos-sale-title-row">
                <div>
                 <h1>{{ ($returnMode ?? false) ? 'Trả hàng' : ($editingOrder ? 'Cập nhật hóa đơn' : 'Bán hàng') }}</h1>
                    <p id="activeInvoiceText">
                        {{ ($returnMode ?? false) ? ('Trả hàng cho đơn ' . ($editingOrderData['code'] ?? '')) : ($editingOrder ? 'Đang sửa hóa đơn ' . ($editingOrderData['code'] ?? '') : 'Mỗi tab giữ riêng khách hàng, người nhận và giỏ hàng.') }}
                    </p>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="pos-mini-link">← Danh sách đơn hàng</a>
            </div>

            <div class="pos-product-suggest" id="productSuggestBox"></div>

            <div class="pos-items-table-card">
                <table class="pos-items-table">
                    <thead>
                        <tr>
                            <th class="pos-col-index">#</th>
                            <th class="pos-col-remove"></th>
                            <th>Mã hàng</th>
                            <th>Tên hàng</th>
                            <th class="text-right">Số lượng</th>
                            <th class="text-right">Đơn giá</th>
                            <th class="text-right">Thành tiền</th>
                            <th class="pos-col-action"></th>
                        </tr>
                    </thead>
                    <tbody id="cartList">
                        <tr>
                            <td colspan="8" class="pos-empty-line">
                                Chưa có sản phẩm. Gõ tên/mã hàng ở ô tìm kiếm rồi chọn sản phẩm.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pos-note-line">
                <span>✎</span>
                <input name="note" id="orderNoteInput" type="text" placeholder="Ghi chú đơn hàng">
            </div>

            <div class="pos-mode-bar">
                <button type="button" class="active" data-sale-mode="quick">⚡ Bán nhanh</button>
                <button type="button" data-sale-mode="normal">🕘 Bán thường</button>
                <button type="button" data-sale-mode="delivery">🚚 Bán giao hàng</button>
            </div>
        </main>

        <aside class="pos-payment-panel">
            <div class="pos-info-row">
                <select class="pos-small-select" disabled>
                    <option>{{ auth()->user()->name ?? 'admin apple' }}</option>
                </select>
                <span>{{ now()->format('d/m/Y') }}</span>
                <span>{{ now()->format('H:i') }}</span>
            </div>

            <div class="pos-customer-select-wrap">
                <label>Khách hàng đặt</label>
                <select name="customer_id" id="customerSelect">
                    <option value="">Khách lẻ</option>
                    @foreach ($customers as $customer)
                        <option
                            value="{{ $customer->id }}"
                            data-name="{{ $customer->name }}"
                            data-phone="{{ $customer->phone ?? '' }}"
                            data-address="{{ $customer->address ?? '' }}"
                        >
                            {{ $customer->name }}{{ $customer->phone ? ' - ' . $customer->phone : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="pos-customer-hint" id="customerHint">Có thể chọn khách hàng hoặc để Khách lẻ.</div>
            </div>

            <div class="pos-receiver-box">
                <div class="pos-receiver-title">
                    <strong>Thông tin người nhận</strong>
                    <button type="button" onclick="fillReceiverFromCustomer()">Lấy từ KH</button>
                </div>

                <label>Người nhận</label>
                <input name="receiver_name" id="receiverNameInput" type="text" placeholder="Tên người nhận">

                <label>Số điện thoại nhận</label>
                <input name="receiver_phone" id="receiverPhoneInput" type="text" placeholder="SĐT người nhận">

                <label>Địa chỉ nhận</label>
                <textarea name="receiver_address" id="receiverAddressInput" rows="3" placeholder="Địa chỉ giao hàng"></textarea>
            </div>

   <div class="pos-summary-box">
                <div>
                    <span>{{ ($returnMode ?? false) ? 'Tổng tiền hàng trả' : 'Tổng tiền hàng' }}</span>
                    <strong id="subtotalText">0</strong>
                </div>

                <div>
                    <span>Giảm giá</span>
                    <input type="text" value="0" readonly>
                </div>

                <div class="need-pay-row">
                    <span>{{ ($returnMode ?? false) ? 'Cần trả khách' : 'Khách cần trả' }}</span>
                    <strong id="grandTotalText">0</strong>
                </div>

                <div @if($returnMode ?? false) style="display:none" @endif>
                    <span>Khách thanh toán</span>
                    <input id="customerPaymentInput" name="customer_payment" type="number" min="0" step="1000" value="0">
                </div>

                @if ($returnMode ?? false)
                <div>
                    <span>Phí trả hàng</span>
                    <input id="returnFeeInput" name="return_fee" type="number" min="0" step="1000" value="0" oninput="updateReturnRefund()">
                </div>
                @endif
            </div>

          <button type="submit" class="pos-checkout-btn">
                {{ ($returnMode ?? false) ? 'TRẢ HÀNG' : ($editingOrder ? 'CẬP NHẬT HÓA ĐƠN' : 'THANH TOÁN') }}
            </button>
        </aside>
    </form>
</div>

<div id="posConfirmOverlay" class="pos-dialog-overlay hidden">
    <div class="pos-confirm-dialog">
        <div class="pos-confirm-title" id="posConfirmTitle">Cập nhật hóa đơn</div>
        <div class="pos-confirm-content" id="posConfirmContent"></div>
        <div class="pos-confirm-actions">
            <button type="button" class="pos-confirm-danger" id="posConfirmOkBtn">Đồng ý</button>
            <button type="button" class="pos-confirm-cancel" id="posConfirmCancelBtn">Bỏ qua</button>
        </div>
    </div>
</div>

<div id="posMessageOverlay" class="pos-dialog-overlay hidden">
    <div class="pos-message-dialog">
        <div class="pos-message-title" id="posMessageTitle">Thông báo</div>
        <div class="pos-message-content" id="posMessageContent"></div>
        <div class="pos-message-actions">
            <button type="button" class="pos-message-ok" id="posMessageOkBtn">OK</button>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/sales/index-style-1.css') }}?v=1">

<script>
    const POS_PRODUCTS = @json($posProducts);
    const POS_CUSTOMERS = @json($posCustomers);
    const EDITING_ORDER = @json($editingOrderData);
    window.RETURN_MODE = {{ ($returnMode ?? false) ? 'true' : 'false' }};
    const SALE_STORAGE_KEY = 'apple_admin_sale_tabs_v5';

    function updateReturnRefund() {
        if (!window.RETURN_MODE) return;
        const subtotal = (typeof cart !== 'undefined' && Array.isArray(cart) ? cart : [])
            .reduce(function (s, i) { return s + Number(i.quantity || 0) * Number(i.price || 0); }, 0);
        const feeEl = document.getElementById('returnFeeInput');
        const fee = feeEl ? Number(feeEl.value || 0) : 0;
        const gt = document.getElementById('grandTotalText');
        if (gt) gt.innerText = formatMoney(Math.max(0, subtotal - fee));
    }

    let saleTabs = [];
    let activeSaleTabId = null;
    let cart = [];

    const productSearchInput = document.getElementById('productSearchInput');
    const productSuggestBox = document.getElementById('productSuggestBox');
    const checkoutForm = document.getElementById('checkoutForm');

    document.addEventListener('DOMContentLoaded', function () {
        loadSaleTabs();
        cart = getActiveSaleTab().cart || [];

        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();

        if (productSearchInput) {
            productSearchInput.addEventListener('input', function () {
                renderProductSuggestions(this.value.trim().toLowerCase());
            });

            productSearchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    const firstButton = productSuggestBox.querySelector('.pos-suggest-item');
                    if (firstButton) firstButton.click();
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'F3') {
                event.preventDefault();
                productSearchInput?.focus();
            }
        });

        [
            'customerSelect',
            'receiverNameInput',
            'receiverPhoneInput',
            'receiverAddressInput',
            'orderNoteInput',
            'customerPaymentInput',
        ].forEach(function (id) {
            const element = document.getElementById(id);

            if (element) {
                element.addEventListener('input', function () {
                    if (id === 'customerPaymentInput') element.dataset.touched = '1';
                    syncCurrentTabFromForm();
                });

                element.addEventListener('change', function () {
                    if (id === 'customerSelect') onCustomerChanged();
                    if (id === 'customerPaymentInput') element.dataset.touched = '1';
                    syncCurrentTabFromForm();
                });
            }
        });

        document.querySelectorAll('.pos-mode-bar button').forEach(function (button) {
            button.addEventListener('click', function () {
                document.querySelectorAll('.pos-mode-bar button').forEach(function (item) {
                    item.classList.remove('active');
                });

                button.classList.add('active');
                syncCurrentTabFromForm();
            });
        });

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', submitCheckout);
        }

        window.addEventListener('beforeunload', syncCurrentTabFromForm);
    });

    function createEmptySaleTab(index = 1) {
        return {
            id: 'tab_' + Date.now() + '_' + Math.floor(Math.random() * 9999),
            name: 'Hóa đơn ' + index,
            customer_id: '',
            receiver_name: '',
            receiver_phone: '',
            receiver_address: '',
            note: '',
            customer_payment: 0,
            payment_touched: false,
            cart: [],
        };
    }

    function loadSaleTabs() {
        if (EDITING_ORDER && Array.isArray(EDITING_ORDER.items)) {
            const editTab = {
                id: 'edit_' + EDITING_ORDER.id,
                name: 'Update_' + (EDITING_ORDER.code || EDITING_ORDER.id),
                customer_id: EDITING_ORDER.customer_id || '',
                receiver_name: EDITING_ORDER.receiver_name || '',
                receiver_phone: EDITING_ORDER.receiver_phone || '',
                receiver_address: EDITING_ORDER.receiver_address || '',
                note: EDITING_ORDER.note || '',
                customer_payment: 0,
                payment_touched: false,
                cart: EDITING_ORDER.items.map(function (item) {
                    return {
                        id: Number(item.id),
                        code: item.code || '',
                        name: item.name || 'Sản phẩm',
                        price: Number(item.price || 0),
                        stock: Number(item.stock || 0),
                        quantity: Number(item.quantity || 1),
                    };
                }),
            };

            saleTabs = [editTab];
            activeSaleTabId = editTab.id;
            return;
        }

        try {
            const raw = localStorage.getItem(SALE_STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : null;

            if (parsed && Array.isArray(parsed.tabs) && parsed.tabs.length > 0) {
                saleTabs = parsed.tabs.map(normalizeTab);
                activeSaleTabId = parsed.activeTabId || saleTabs[0].id;
                return;
            }
        } catch (error) {
            console.warn('Không đọc được sale tabs localStorage', error);
        }

        const firstTab = createEmptySaleTab(1);
        saleTabs = [firstTab];
        activeSaleTabId = firstTab.id;
        saveSaleTabs();
    }

    function normalizeTab(tab, index = 0) {
        return {
            id: tab.id || ('tab_' + Date.now() + '_' + index),
            name: tab.name || ('Hóa đơn ' + (index + 1)),
            customer_id: tab.customer_id || '',
            receiver_name: tab.receiver_name || '',
            receiver_phone: tab.receiver_phone || '',
            receiver_address: tab.receiver_address || '',
            note: tab.note || '',
            customer_payment: tab.customer_payment || 0,
            payment_touched: !!tab.payment_touched,
            cart: Array.isArray(tab.cart) ? tab.cart : [],
        };
    }

    function saveSaleTabs() {
        if (EDITING_ORDER) return;

        localStorage.setItem(SALE_STORAGE_KEY, JSON.stringify({
            activeTabId: activeSaleTabId,
            tabs: saleTabs,
        }));
    }

    function getActiveSaleTab() {
        let tab = saleTabs.find(function (item) {
            return item.id === activeSaleTabId;
        });

        if (!tab) {
            tab = saleTabs[0] || createEmptySaleTab(1);
            activeSaleTabId = tab.id;

            if (saleTabs.length === 0) {
                saleTabs.push(tab);
            }
        }

        return tab;
    }

    function renderSaleTabs() {
        const box = document.getElementById('saleTabsBox');
        if (!box) return;

        box.innerHTML = saleTabs.map(function (tab) {
            const activeClass = tab.id === activeSaleTabId ? 'active' : '';

            return `
                <button type="button" class="pos-tab ${activeClass}" onclick="switchSaleTab('${tab.id}')">
                    ${escapeHtml(tab.name)}
                    ${EDITING_ORDER ? '' : `<span class="close-tab" title="Đóng hóa đơn" onclick="event.stopPropagation(); closeSaleTab('${tab.id}')">×</span>`}
                </button>
            `;
        }).join('') + `
            ${EDITING_ORDER ? '' : `<button type="button" class="pos-add-tab" title="Thêm hóa đơn mới" onclick="addSaleTab()">＋</button>`}
        `;

        updateActiveInvoiceText();
    }

    function updateActiveInvoiceText() {
        const activeText = document.getElementById('activeInvoiceText');
        const tab = getActiveSaleTab();

        if (!activeText) return;

        if (EDITING_ORDER) {
            activeText.textContent = 'Đang sửa hóa đơn ' + (EDITING_ORDER.code || '');
            return;
        }

        activeText.textContent = 'Đang bán tại ' + tab.name + '. Mỗi tab giữ riêng khách hàng, người nhận và giỏ hàng.';
    }

    function addSaleTab() {
        syncCurrentTabFromForm();

        const newTab = createEmptySaleTab(saleTabs.length + 1);
        saleTabs.push(newTab);
        activeSaleTabId = newTab.id;
        cart = newTab.cart;

        saveSaleTabs();
        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();

        productSearchInput?.focus();
    }

    function switchSaleTab(tabId) {
        syncCurrentTabFromForm();

        activeSaleTabId = tabId;
        cart = getActiveSaleTab().cart || [];

        saveSaleTabs();
        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();
    }

    async function closeSaleTab(tabId) {
        const tab = saleTabs.find(item => item.id === tabId);

        if (tab && tab.cart && tab.cart.length > 0) {
            const ok = await showPosConfirm({
                title: 'Đóng hóa đơn',
                html: `<p>${escapeHtml(tab.name)} đang có sản phẩm. Bạn có chắc muốn đóng tab này?</p>`,
                okText: 'Đóng',
                cancelText: 'Bỏ qua',
            });

            if (!ok) return;
        }

        if (saleTabs.length <= 1) {
            const active = getActiveSaleTab();
            active.cart = [];
            active.customer_id = '';
            active.receiver_name = '';
            active.receiver_phone = '';
            active.receiver_address = '';
            active.note = '';
            active.customer_payment = 0;
            active.payment_touched = false;
            cart = active.cart;

            saveSaleTabs();
            applyActiveTabToForm();
            renderSaleTabs();
            renderCart();
            return;
        }

        const index = saleTabs.findIndex(tab => tab.id === tabId);
        saleTabs = saleTabs.filter(tab => tab.id !== tabId);

        if (activeSaleTabId === tabId) {
            const nextTab = saleTabs[index] || saleTabs[index - 1] || saleTabs[0];
            activeSaleTabId = nextTab.id;
        }

        cart = getActiveSaleTab().cart || [];

        saveSaleTabs();
        applyActiveTabToForm();
        renderSaleTabs();
        renderCart();
    }

    function syncCurrentTabFromForm() {
        if (!saleTabs.length) return;

        const tab = getActiveSaleTab();
        const customerSelect = document.getElementById('customerSelect');
        const receiverNameInput = document.getElementById('receiverNameInput');
        const receiverPhoneInput = document.getElementById('receiverPhoneInput');
        const receiverAddressInput = document.getElementById('receiverAddressInput');
        const orderNoteInput = document.getElementById('orderNoteInput');
        const customerPaymentInput = document.getElementById('customerPaymentInput');

        tab.cart = cart;
        tab.customer_id = customerSelect ? customerSelect.value : '';
        tab.receiver_name = receiverNameInput ? receiverNameInput.value : '';
        tab.receiver_phone = receiverPhoneInput ? receiverPhoneInput.value : '';
        tab.receiver_address = receiverAddressInput ? receiverAddressInput.value : '';
        tab.note = orderNoteInput ? orderNoteInput.value : '';
        tab.customer_payment = customerPaymentInput ? customerPaymentInput.value : 0;
        tab.payment_touched = customerPaymentInput ? customerPaymentInput.dataset.touched === '1' : false;

        saveSaleTabs();
    }

    function applyActiveTabToForm() {
        const tab = getActiveSaleTab();

        setValue('customerSelect', tab.customer_id || '');
        setValue('receiverNameInput', tab.receiver_name || '');
        setValue('receiverPhoneInput', tab.receiver_phone || '');
        setValue('receiverAddressInput', tab.receiver_address || '');
        setValue('orderNoteInput', tab.note || '');

        const customerPaymentInput = document.getElementById('customerPaymentInput');
        if (customerPaymentInput) {
            customerPaymentInput.value = tab.customer_payment || 0;
            customerPaymentInput.dataset.touched = tab.payment_touched ? '1' : '';
        }

        updateCustomerHint();
    }

    function setValue(id, value) {
        const element = document.getElementById(id);
        if (element) element.value = value;
    }

    function onCustomerChanged() {
        const tab = getActiveSaleTab();

        if (!tab.receiver_name && !tab.receiver_phone && !tab.receiver_address) {
            fillReceiverFromCustomer(false);
        }

        updateCustomerHint();
    }

    function fillReceiverFromCustomer(shouldSync = true) {
        const customerSelect = document.getElementById('customerSelect');
        if (!customerSelect) return;

        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) return;

        setValue('receiverNameInput', selectedOption.dataset.name || '');
        setValue('receiverPhoneInput', selectedOption.dataset.phone || '');
        setValue('receiverAddressInput', selectedOption.dataset.address || '');

        if (shouldSync) syncCurrentTabFromForm();
    }

    function updateCustomerHint() {
        const customerSelect = document.getElementById('customerSelect');
        const hint = document.getElementById('customerHint');

        if (!customerSelect || !hint) return;

        const selected = customerSelect.options[customerSelect.selectedIndex];

        if (!selected || !selected.value) {
            hint.textContent = 'Có thể chọn khách hàng hoặc để Khách lẻ.';
            return;
        }

        const phone = selected.dataset.phone ? ' • ' + selected.dataset.phone : '';
        const address = selected.dataset.address ? ' • ' + selected.dataset.address : '';
        hint.textContent = (selected.dataset.name || selected.textContent.trim()) + phone + address;
    }

    function clearActiveTabAfterCheckout() {
        if (EDITING_ORDER) return;

        saleTabs = saleTabs.filter(tab => tab.id !== activeSaleTabId);

        if (saleTabs.length === 0) {
            const newTab = createEmptySaleTab(1);
            saleTabs.push(newTab);
            activeSaleTabId = newTab.id;
        } else {
            activeSaleTabId = saleTabs[0].id;
        }

        cart = getActiveSaleTab().cart || [];
        saveSaleTabs();
    }

    function decreaseLocalStockAfterCheckout(submittedCart) {
        if (!Array.isArray(submittedCart)) return;

        submittedCart.forEach(function (item) {
            const product = POS_PRODUCTS.find(function (productItem) {
                return Number(productItem.id) === Number(item.id);
            });

            if (!product) return;

            const currentStock = Number(product.stock || 0);
            const soldQuantity = Number(item.quantity || 0);

            product.stock = Math.max(0, currentStock - soldQuantity);
        });
    }

    function renderProductSuggestions(keyword) {
        if (!productSuggestBox) return;

        if (!keyword) {
            productSuggestBox.classList.remove('show');
            productSuggestBox.innerHTML = '';
            return;
        }

        const foundProducts = POS_PRODUCTS.filter(function (product) {
            return String(product.name + ' ' + product.code).toLowerCase().includes(keyword);
        }).slice(0, 12);

        if (foundProducts.length === 0) {
            productSuggestBox.classList.add('show');
            productSuggestBox.innerHTML = '<div class="pos-suggest-item"><strong>Không tìm thấy hàng hóa</strong></div>';
            return;
        }

        productSuggestBox.classList.add('show');
        productSuggestBox.innerHTML = foundProducts.map(function (product) {
            return `
                <button type="button" class="pos-suggest-item" onclick="addToCart(${Number(product.id)})">
                    <strong>${escapeHtml(product.code || '---')}</strong>
                    <span>${escapeHtml(product.name)}</span>
                    <b>${formatMoney(product.price)}</b>
                    <em>Tồn ${Number(product.stock || 0)}</em>
                </button>
            `;
        }).join('');
    }

    function addToCart(productId) {
        const product = POS_PRODUCTS.find(item => Number(item.id) === Number(productId));

        if (!product) {
            showPosMessage({ title: 'Không tìm thấy sản phẩm', message: 'Sản phẩm này không tồn tại hoặc đã bị xóa.', type: 'error' });
            return;
        }

        if (Number(product.stock || 0) <= 0) {
            showPosMessage({ title: 'Hết tồn kho', message: 'Sản phẩm này đã hết tồn kho.', type: 'error' });
            return;
        }

        const existedItem = cart.find(item => Number(item.id) === Number(product.id));

        if (existedItem) {
            if (Number(existedItem.quantity) + 1 > Number(product.stock)) {
                showPosMessage({ title: 'Không đủ tồn kho', message: 'Không thể thêm quá số lượng tồn kho.', type: 'error' });
                return;
            }

            existedItem.quantity++;
        } else {
            cart.push({
                id: Number(product.id),
                code: product.code || '',
                name: product.name,
                price: Number(product.price || 0),
                stock: Number(product.stock || 0),
                quantity: 1,
            });
        }

        if (productSearchInput) productSearchInput.value = '';
        if (productSuggestBox) {
            productSuggestBox.classList.remove('show');
            productSuggestBox.innerHTML = '';
        }

        renderCart();
        syncCurrentTabFromForm();
    }

    function updateQty(productId, value) {
        const item = cart.find(cartItem => Number(cartItem.id) === Number(productId));
        if (!item) return;

        let quantity = Number(value || 1);

        if (quantity <= 0) quantity = 1;

        if (quantity > Number(item.stock)) {
            showPosMessage({ title: 'Không đủ tồn kho', message: 'Không thể vượt quá tồn kho.', type: 'error' });
            quantity = Number(item.stock);
        }

        item.quantity = quantity;
        renderCart();
        syncCurrentTabFromForm();
    }

    function increaseQty(productId) {
        const item = cart.find(cartItem => Number(cartItem.id) === Number(productId));
        if (!item) return;
        updateQty(productId, Number(item.quantity) + 1);
    }

    function decreaseQty(productId) {
        const item = cart.find(cartItem => Number(cartItem.id) === Number(productId));
        if (!item) return;

        if (Number(item.quantity) <= 1) {
            removeItem(productId);
            return;
        }

        updateQty(productId, Number(item.quantity) - 1);
    }

    function removeItem(productId) {
        cart = cart.filter(cartItem => Number(cartItem.id) !== Number(productId));
        renderCart();
        syncCurrentTabFromForm();
    }

    function renderCart() {
        const cartList = document.getElementById('cartList');
        const cartJsonInput = document.getElementById('cartJsonInput');
        const subtotalText = document.getElementById('subtotalText');
        const grandTotalText = document.getElementById('grandTotalText');
        const customerPaymentInput = document.getElementById('customerPaymentInput');

        const subtotal = cart.reduce((sum, item) => sum + Number(item.quantity || 0) * Number(item.price || 0), 0);

        if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);
        if (subtotalText) subtotalText.innerText = formatMoney(subtotal);
        if (grandTotalText) grandTotalText.innerText = formatMoney(subtotal);

        if (customerPaymentInput && customerPaymentInput.dataset.touched !== '1') {
            customerPaymentInput.value = subtotal;
        }

        if (!cartList) return;

        if (cart.length === 0) {
            cartList.innerHTML = `
                <tr>
                    <td colspan="8" class="pos-empty-line">
                        Chưa có sản phẩm. Gõ tên/mã hàng ở ô tìm kiếm rồi chọn sản phẩm.
                    </td>
                </tr>
            `;
            return;
        }

        cartList.innerHTML = cart.map(function (item, index) {
            const lineTotal = Number(item.quantity || 0) * Number(item.price || 0);

            return `
                <tr>
                    <td>${index + 1}</td>
                    <td>
                        <button type="button" class="pos-remove-btn" title="Xóa sản phẩm khỏi hóa đơn" onclick="removeItem(${Number(item.id)})">🗑</button>
                    </td>
                    <td>${escapeHtml(item.code || '---')}</td>
                    <td>${escapeHtml(item.name)}</td>
                    <td class="text-right">
                        <div class="pos-qty-box">
                            <button type="button" title="Giảm số lượng" onclick="decreaseQty(${Number(item.id)})">−</button>
                            <input type="number" min="1" max="${Number(item.stock)}" value="${Number(item.quantity)}" onchange="updateQty(${Number(item.id)}, this.value)">
                            <button type="button" title="Tăng số lượng" onclick="increaseQty(${Number(item.id)})">＋</button>
                        </div>
                    </td>
                    <td class="text-right">${formatMoney(item.price)}</td>
                    <td class="text-right"><strong>${formatMoney(lineTotal)}</strong></td>
                    <td class="text-right"><button type="button" class="pos-more-btn" title="Tùy chọn khác">⋮</button></td>
                </tr>
            `;
        }).join('');
    }

    async function submitCheckout(event) {
        event.preventDefault();
        syncCurrentTabFromForm();

        if (cart.length === 0) {
            await showPosMessage({ title: 'Thông báo', message: 'Giỏ hàng đang trống, vui lòng chọn sản phẩm.', type: 'error' });
            return;
        }

        if (window.RETURN_MODE) {
            const cartJsonInput = document.getElementById('cartJsonInput');
            if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);
            checkoutForm.submit();
            return;
        }

        const confirmed = await showPosConfirm({
            title: EDITING_ORDER ? 'Cập nhật hóa đơn' : 'Thanh toán hóa đơn',
            html: EDITING_ORDER
                ? `
                    <p>Khi thay đổi thông tin trên hóa đơn, hệ thống sẽ:</p>
                    <ul>
                        <li>Cập nhật lại thông tin hóa đơn.</li>
                        <li>Cập nhật lại danh sách sản phẩm trong hóa đơn.</li>
                        <li>Xử lý lại tồn kho dựa trên số lượng mới.</li>
                    </ul>
                    <p>Bạn có muốn tiếp tục?</p>
                `
                : `
                    <p>Xác nhận thanh toán hóa đơn này?</p>
                    <p>Hệ thống sẽ tạo đơn hàng và trừ tồn kho sản phẩm.</p>
                `,
            okText: EDITING_ORDER ? 'Đồng ý' : 'Thanh toán',
            cancelText: 'Bỏ qua',
        });

        if (!confirmed) return;

        const cartJsonInput = document.getElementById('cartJsonInput');
        if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);

        const submitButton = checkoutForm.querySelector('.pos-checkout-btn');
        const oldButtonText = submitButton.innerText;

        submitButton.disabled = true;
        submitButton.innerText = 'Đang xử lý...';

        try {
            const formData = new FormData(checkoutForm);

            const response = await fetch(checkoutForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Không thể xử lý hóa đơn.');
            }

            const submittedCartSnapshot = cart.map(function (item) {
                return {
                    id: Number(item.id),
                    quantity: Number(item.quantity || 0),
                };
            });

            await showPosMessage({
                title: EDITING_ORDER ? 'Cập nhật hóa đơn' : 'Thanh toán hóa đơn',
                message: result.message || 'Thao tác thành công.',
                type: 'success',
            });

            /**
             * Không redirect ngay sau khi lưu bằng Ajax.
             * Nếu redirect thì trình duyệt sẽ load trang mới, nhìn giống submit thường.
             */
            if (!EDITING_ORDER) {
                decreaseLocalStockAfterCheckout(submittedCartSnapshot);
                clearActiveTabAfterCheckout();
                applyActiveTabToForm();
                renderSaleTabs();
                renderCart();

                submitButton.disabled = false;
                submitButton.innerText = oldButtonText;
                productSearchInput?.focus();
            } else {
                submitButton.disabled = false;
                submitButton.innerText = oldButtonText;

                const activeText = document.getElementById('activeInvoiceText');
                if (activeText) {
                    activeText.textContent = 'Đã cập nhật hóa đơn ' + (EDITING_ORDER.code || '') + ' thành công.';
                }
            }
        } catch (error) {
            await showPosMessage({
                title: 'Không thể xử lý hóa đơn',
                message: error.message || 'Có lỗi xảy ra khi xử lý hóa đơn.',
                type: 'error',
            });

            submitButton.disabled = false;
            submitButton.innerText = oldButtonText;
        }
    }

    function showPosConfirm(options) {
        return new Promise(function (resolve) {
            const overlay = document.getElementById('posConfirmOverlay');
            const title = document.getElementById('posConfirmTitle');
            const content = document.getElementById('posConfirmContent');
            const okBtn = document.getElementById('posConfirmOkBtn');
            const cancelBtn = document.getElementById('posConfirmCancelBtn');

            if (!overlay || !title || !content || !okBtn || !cancelBtn) {
                resolve(window.confirm(options?.fallback || 'Bạn có chắc muốn tiếp tục?'));
                return;
            }

            title.textContent = options.title || 'Xác nhận';
            content.innerHTML = options.html || '<p>Bạn có chắc muốn tiếp tục?</p>';
            okBtn.textContent = options.okText || 'Đồng ý';
            cancelBtn.textContent = options.cancelText || 'Bỏ qua';

            overlay.classList.remove('hidden');

            const cleanup = function () {
                overlay.classList.add('hidden');
                okBtn.removeEventListener('click', onOk);
                cancelBtn.removeEventListener('click', onCancel);
                overlay.removeEventListener('click', onOverlayClick);
                document.removeEventListener('keydown', onKeyDown);
            };

            const onOk = function () {
                cleanup();
                resolve(true);
            };

            const onCancel = function () {
                cleanup();
                resolve(false);
            };

            const onOverlayClick = function (event) {
                if (event.target === overlay) onCancel();
            };

            const onKeyDown = function (event) {
                if (event.key === 'Escape') onCancel();
            };

            okBtn.addEventListener('click', onOk);
            cancelBtn.addEventListener('click', onCancel);
            overlay.addEventListener('click', onOverlayClick);
            document.addEventListener('keydown', onKeyDown);
        });
    }

    function showPosMessage(options) {
        return new Promise(function (resolve) {
            const overlay = document.getElementById('posMessageOverlay');
            const title = document.getElementById('posMessageTitle');
            const content = document.getElementById('posMessageContent');
            const okBtn = document.getElementById('posMessageOkBtn');

            if (!overlay || !title || !content || !okBtn) {
                window.alert(options?.message || 'Thông báo');
                resolve();
                return;
            }

            title.textContent = options.title || 'Thông báo';
            title.classList.remove('success', 'error');
            title.classList.add(options.type === 'success' ? 'success' : 'error');
            content.textContent = options.message || '';

            overlay.classList.remove('hidden');

            const cleanup = function () {
                overlay.classList.add('hidden');
                okBtn.removeEventListener('click', onOk);
                overlay.removeEventListener('click', onOverlayClick);
                document.removeEventListener('keydown', onKeyDown);
            };

            const onOk = function () {
                cleanup();
                resolve();
            };

            const onOverlayClick = function (event) {
                if (event.target === overlay) onOk();
            };

            const onKeyDown = function (event) {
                if (event.key === 'Escape' || event.key === 'Enter') onOk();
            };

            okBtn.addEventListener('click', onOk);
            overlay.addEventListener('click', onOverlayClick);
            document.addEventListener('keydown', onKeyDown);
        });
    }

    function formatMoney(number) {
        return new Intl.NumberFormat('vi-VN').format(Number(number || 0));
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
</script>
@endsection


@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/sales/quantity-fix.css') }}">
@endpush
