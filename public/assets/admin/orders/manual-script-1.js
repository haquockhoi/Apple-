// Tách thủ công từ resources/views/admin/orders/index.blade.php - script 1
const __apple_cfg_admin_orders_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/orders/index.blade.php#1', error);
        return {};
    }
})();

        let allApiOrders = [];

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.kiot-pill-group').forEach(function (group) {
                const buttons = group.querySelectorAll('button');

                buttons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        buttons.forEach(function (btn) {
                            btn.classList.remove('active');
                        });

                        this.classList.add('active');
                    });
                });
            });

         const searchInput = document.getElementById('orderSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', applyOrderFilters);
            }
          // Checkbox Loại đơn + Trạng thái đơn
            document.querySelectorAll('input[name="order_type[]"], input[name="order_status[]"]').forEach(function (cb) {
                cb.addEventListener('change', applyOrderFilters);
            });

          // Người tạo + Người bán
            ['orderCreatorFilter', 'orderSellerFilter'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.addEventListener('change', applyOrderFilters);
            });
            // Khu vực + Phương thức thanh toán + Kênh bán
            ['orderCityFilter', 'orderPaymentFilter', 'orderChannelFilter'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) el.addEventListener('change', applyOrderFilters);
            });

            loadOrdersFromApi();
        });

        function getCheckedOrderValues(name) {
            return Array.from(document.querySelectorAll('input[name="' + name + '"]:checked'))
                .map(function (cb) { return cb.value; });
        }
        // APPLE_ORDER_DELIVERY_FILTER_HELPER_BEGIN
        function parseOrderDeliveryFilterDate(value) {
            if (!value) {
                return null;
            }

            if (value instanceof Date) {
                return isNaN(value.getTime())
                    ? null
                    : new Date(value.getTime());
            }

            if (typeof value === 'number') {
                const numericDate = new Date(value);

                return isNaN(numericDate.getTime())
                    ? null
                    : numericDate;
            }

            const text = String(value).trim();

            if (!text) {
                return null;
            }

            // Dạng YYYY-MM-DD hoặc YYYY-MM-DD HH:mm:ss.
            let match = text.match(
                /^(\d{4})-(\d{1,2})-(\d{1,2})/
            );

            if (match) {
                return new Date(
                    Number(match[1]),
                    Number(match[2]) - 1,
                    Number(match[3])
                );
            }

            // Dạng DD/MM/YYYY hoặc DD-MM-YYYY.
            match = text.match(
                /^(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})/
            );

            if (match) {
                return new Date(
                    Number(match[3]),
                    Number(match[2]) - 1,
                    Number(match[1])
                );
            }

            const fallback = new Date(text);

            return isNaN(fallback.getTime())
                ? null
                : fallback;
        }
        // APPLE_ORDER_DELIVERY_FILTER_HELPER_END

        function applyOrderFilters() {
            const keyword = (document.getElementById('orderSearchInput')?.value || '').trim().toLowerCase();
            const types = getCheckedOrderValues('order_type[]');
            const statuses = getCheckedOrderValues('order_status[]');
            const cityVal = document.getElementById('orderCityFilter')?.value || '';
            const paymentVal = document.getElementById('orderPaymentFilter')?.value || '';
            const creatorVal = document.getElementById('orderCreatorFilter')?.value || '';
            const sellerVal = document.getElementById('orderSellerFilter')?.value || '';
            const channelVal = document.getElementById('orderChannelFilter')?.value || '';

              // APPLE_ORDER_TIME_FILTER_VARS_BEGIN
              const orderTimeMode =
                  document.querySelector(
                      'input[name="order_time"]:checked'
                  )?.value || 'this_month';

              const orderDateFromObject =
                  parseOrderDeliveryFilterDate(
                      document.getElementById(
                          'orderTimeDateFrom'
                      )?.value || ''
                  );

              const orderDateToObject =
                  parseOrderDeliveryFilterDate(
                      document.getElementById(
                          'orderTimeDateTo'
                      )?.value || ''
                  );

              if (orderDateFromObject) {
                  orderDateFromObject.setHours(
                      0, 0, 0, 0
                  );
              }

              if (orderDateToObject) {
                  orderDateToObject.setHours(
                      23, 59, 59, 999
                  );
              }
              // APPLE_ORDER_TIME_FILTER_VARS_END
            // APPLE_ORDER_DELIVERY_FILTER_VARS_BEGIN
            const deliveryDateFromValue =
                document.getElementById(
                    'orderDeliveryDateFrom'
                )?.value || '';

            const deliveryDateToValue =
                document.getElementById(
                    'orderDeliveryDateTo'
                )?.value || '';

            const deliveryDateFromObject =
                parseOrderDeliveryFilterDate(
                    deliveryDateFromValue
                );

            const deliveryDateToObject =
                parseOrderDeliveryFilterDate(
                    deliveryDateToValue
                );

            if (deliveryDateFromObject) {
                deliveryDateFromObject.setHours(
                    0, 0, 0, 0
                );
            }

            if (deliveryDateToObject) {
                deliveryDateToObject.setHours(
                    23, 59, 59, 999
                );
            }
            // APPLE_ORDER_DELIVERY_FILTER_VARS_END


            if (typeof showAppLoading === 'function') showAppLoading();

            const filtered = allApiOrders.filter(function (order) {
                if (keyword) {
                    const hay = String(order.code ?? '').toLowerCase()
                        + ' ' + String(order.customer_name ?? '').toLowerCase()
                        + ' ' + String(order.customer_phone ?? '').toLowerCase();
                    if (!hay.includes(keyword)) return false;
                }
                if (types.length) {
                    const isDelivery = String(order.sale_type ?? '').toLowerCase().includes('giao hàng');
                    const ok = (types.includes('delivery') && isDelivery)
                        || (types.includes('no_delivery') && !isDelivery);
                    if (!ok) return false;
                }
                if (statuses.length && !statuses.includes(order.status)) return false;
                if (cityVal && String(order.city_id ?? '') !== cityVal) return false;
                if (paymentVal && String(order.payment_method ?? '') !== paymentVal) return false;
                if (creatorVal && String(order.user_id ?? '') !== creatorVal) return false;
                if (sellerVal && String(order.user_id ?? '') !== sellerVal) return false;
                if (channelVal && String(order.sale_type ?? '') !== channelVal) return false;
                  // APPLE_ORDER_TIME_FILTER_CONDITION_BEGIN
                  if (
                      orderTimeMode === 'this_month' ||
                      orderTimeMode === 'custom'
                  ) {
                      const orderDate =
                          parseOrderDeliveryFilterDate(
                              order.order_date
                              ?? order.sale_date
                              ?? order.created_at
                              ?? order.date
                          );

                      if (!orderDate) {
                          return false;
                      }

                      if (
                          orderDateFromObject &&
                          orderDate <
                              orderDateFromObject
                      ) {
                          return false;
                      }

                      if (
                          orderDateToObject &&
                          orderDate >
                              orderDateToObject
                      ) {
                          return false;
                      }
                  }
                  // APPLE_ORDER_TIME_FILTER_CONDITION_END
                // APPLE_ORDER_DELIVERY_FILTER_CONDITION_BEGIN
                if (
                    deliveryDateFromObject ||
                    deliveryDateToObject
                ) {
                    /*
                     * Ưu tiên thời gian giao hàng.
                     * Nếu dữ liệu chưa có thì dùng ngày bán.
                     */
                    const rawDeliveryDate =
                        order.delivery_date
                        ?? order.delivery_at
                        ?? order.delivered_at
                        ?? order.shipped_at
                        ?? order.order_date
                        ?? order.sale_date
                        ?? order.created_at
                        ?? order.date;

                    const orderDeliveryDate =
                        parseOrderDeliveryFilterDate(
                            rawDeliveryDate
                        );

                    if (!orderDeliveryDate) {
                        return false;
                    }

                    if (
                        deliveryDateFromObject &&
                        orderDeliveryDate <
                            deliveryDateFromObject
                    ) {
                        return false;
                    }

                    if (
                        deliveryDateToObject &&
                        orderDeliveryDate >
                            deliveryDateToObject
                    ) {
                        return false;
                    }
                }
                // APPLE_ORDER_DELIVERY_FILTER_CONDITION_END

                return true;
            });

            window.__ordersFiltered = filtered;
            renderOrdersTable(filtered);

            if (typeof hideAppLoading === 'function') {
                setTimeout(hideAppLoading, 200);
            }
        }

        // ===== ĐỔ DROPDOWN BỘ LỌC =====
        function populateOrderPeopleFilters() {
            // Người tạo + Người bán (cùng tập user_id vì schema chỉ có user_id)
            const userMap = new Map();
            allApiOrders.forEach(function (o) {
                if (o.user_id != null && o.user_name) userMap.set(String(o.user_id), o.user_name);
            });
            fillSelect('orderCreatorFilter', userMap);
            fillSelect('orderSellerFilter', userMap);

            // Khu vực giao hàng (Tỉnh/TP)
            const cityMap = new Map();
            allApiOrders.forEach(function (o) {
                if (o.city_id != null && o.city_name) cityMap.set(String(o.city_id), o.city_name);
            });
            fillSelect('orderCityFilter', cityMap);

            // Kênh bán: ưu tiên danh sách từ API, fallback sale_type trong đơn
            let names = (window.__salesChannels || []).map(function (c) { return c.name; });
            if (!names.length) {
                names = Array.from(new Set(allApiOrders.map(function (o) { return o.sale_type; }).filter(Boolean)));
            }
            rebuildChannelSelect(names);
        }

        function fillSelect(id, map) {
            const sel = document.getElementById(id);
            if (!sel) return;
            const current = sel.value;
            let html = '<option value="">Tất cả</option>';
            map.forEach(function (label, value) {
                html += '<option value="' + escapeHtml(value) + '">' + escapeHtml(label) + '</option>';
            });
            sel.innerHTML = html;
            sel.value = current;
        }

        function rebuildChannelSelect(names) {
            const sel = document.getElementById('orderChannelFilter');
            if (!sel) return;
            const current = sel.value;
            let html = '<option value="">Tất cả</option>';
            names.forEach(function (n) {
                html += '<option value="' + escapeHtml(n) + '">' + escapeHtml(n) + '</option>';
            });
            sel.innerHTML = html;
            sel.value = current;
        }

        // ===== MODAL THÊM KÊNH BÁN =====
        let __channelIcon = '🛒';

        function openChannelModal(e) {
            if (e) e.preventDefault();
            const modal = document.getElementById('channelModal');
            if (!modal) return;
            document.getElementById('channelName').value = '';
            document.getElementById('channelDesc').value = '';
            const act = document.querySelector('input[name="channel_status"][value="1"]');
            if (act) act.checked = true;
            selectChannelIcon('🛒');
            modal.classList.add('show');
        }

        function closeChannelModal() {
            const modal = document.getElementById('channelModal');
            if (modal) modal.classList.remove('show');
        }

        function selectChannelIcon(icon) {
            __channelIcon = icon;
            document.querySelectorAll('.channel-icon-opt').forEach(function (b) {
                b.classList.toggle('active', b.dataset.icon === icon);
            });
            const preview = document.getElementById('channelIconPreview');
            if (preview) preview.textContent = icon;
        }

        function submitChannel() {
            const name = (document.getElementById('channelName').value || '').trim();
            if (!name) { showOrderToast('Vui lòng nhập tên kênh bán.', 'error'); return; }
            const desc = document.getElementById('channelDesc').value || '';
            const isActive = document.querySelector('input[name="channel_status"]:checked')?.value === '1';

            if (typeof showAppLoading === 'function') showAppLoading();
            fetch("" + __apple_cfg_admin_orders_index_blade_php_1.e0 + "", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '' + __apple_cfg_admin_orders_index_blade_php_1.e1 + '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name: name, description: desc, icon: __channelIcon, is_active: isActive ? 1 : 0 })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.success) {
                    window.__salesChannels = window.__salesChannels || [];
                    window.__salesChannels.push({ id: data.channel.id, name: data.channel.name });
                    const sel = document.getElementById('orderChannelFilter');
                    if (sel) {
                        const opt = document.createElement('option');
                        opt.value = data.channel.name;
                        opt.textContent = data.channel.name;
                        sel.appendChild(opt);
                        sel.value = data.channel.name;
                        applyOrderFilters();
                    }
                    showOrderToast(data.message || 'Đã thêm kênh bán.', 'success');
                    closeChannelModal();
                } else {
                    showOrderToast((data && data.message) ? data.message : 'Thêm kênh bán thất bại.', 'error');
                }
            })
            .catch(function () { showOrderToast('Thêm kênh bán thất bại, vui lòng thử lại.', 'error'); })
            .finally(function () { if (typeof hideAppLoading === 'function') hideAppLoading(); });
        }
        // ===== HỦY ĐƠN =====
        async function cancelOrder(orderId, code) {
            const ok = await orderConfirmDialog('Bạn có chắc chắn muốn hủy đơn ' + code + ' này không?');
            if (!ok) return;
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); });
            const url = (order && order.status_url) ? order.status_url : ('/admin/orders/' + orderId + '/status');

            if (typeof showAppLoading === 'function') showAppLoading();
            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '' + __apple_cfg_admin_orders_index_blade_php_1.e1 + '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: 'cancelled' })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.success) {
                    if (order) { order.status = 'cancelled'; order.status_text = 'Đã hủy'; }
                    showOrderToast('Đã hủy đơn ' + code + '.', 'success');
                    applyOrderFilters();
                } else {
                    showOrderToast('Hủy đơn thất bại.', 'error');
                }
            })
            .catch(function () { showOrderToast('Hủy đơn thất bại, vui lòng thử lại.', 'error'); })
            .finally(function () { if (typeof hideAppLoading === 'function') hideAppLoading(); });
        }

        // ===== LƯU GHI CHÚ =====
        function saveOrder(detailId, orderId, code) {
            const detail = document.getElementById(detailId);
            const textarea = detail ? detail.querySelector('textarea') : null;
            const note = textarea ? textarea.value : '';
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); });

            if (typeof showAppLoading === 'function') showAppLoading();
            fetch('/admin/orders/' + orderId + '/note', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '' + __apple_cfg_admin_orders_index_blade_php_1.e1 + '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ note: note })
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (order) order.note = note;
                showOrderToast((data && data.message) ? data.message : ('Hóa đơn ' + code + ' được cập nhật thành công'), 'success');
            })
            .catch(function () { showOrderToast('Lưu thất bại, vui lòng thử lại.', 'error'); })
            .finally(function () { if (typeof hideAppLoading === 'function') hideAppLoading(); });
        }

        // ===== IN HÓA ĐƠN =====
        function printOrder(orderId, detailId) {
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); }) || {};
            const detail = document.getElementById(detailId);
            let rows = '';
            if (detail) {
                detail.querySelectorAll('table tbody tr').forEach(function (tr) {
                    const c = tr.querySelectorAll('td');
                    if (c.length < 7) return;
                    rows += '<tr><td>' + escapeHtml(c[1].textContent.trim())
                        + '</td><td style="text-align:center">' + escapeHtml(c[2].textContent.trim())
                        + '</td><td style="text-align:right">' + escapeHtml(c[5].textContent.trim())
                        + '</td><td style="text-align:right">' + escapeHtml(c[6].textContent.trim()) + '</td></tr>';
                });
            }
            const win = window.open('', '_blank', 'width=420,height=640');
            if (!win) { showOrderToast('Trình duyệt chặn cửa sổ in. Cho phép pop-up nhé.', 'error'); return; }
            win.document.write(`
                <html><head><title>Hóa đơn ${escapeHtml(order.code ?? '')}</title>
                <link rel="stylesheet" href="${__apple_cfg_admin_orders_index_blade_php_1.e2}?v=2"></head><body>
                <h2>APPLE STORE</h2>
                <div class="shop">HÓA ĐƠN BÁN HÀNG<br>Số HĐ: ${escapeHtml(order.code ?? '')}<br>Ngày: ${escapeHtml(order.order_date ?? '')}</div>
                <div class="meta">
                    Khách hàng: ${escapeHtml(order.customer_name ?? 'Khách lẻ')}<br>
                    SĐT: ${escapeHtml(order.customer_phone ?? '-')}<br>
                    Người bán: ${escapeHtml(order.seller_name ?? order.user_name ?? '-')}
                </div>
                <table>
                    <thead><tr><th>Tên hàng</th><th style="text-align:center">SL</th><th style="text-align:right">Đơn giá</th><th style="text-align:right">T.Tiền</th></tr></thead>
                    <tbody>${rows || '<tr><td colspan="4" style="text-align:center">Không có sản phẩm</td></tr>'}</tbody>
                </table>
                <div class="totals">
                    <div><span>Tổng tiền hàng</span><span>${escapeHtml(order.total_amount ?? '0')}</span></div>
                    <div><span>Giảm giá</span><span>${escapeHtml(order.discount_amount ?? '0')}</span></div>
                    <div class="grand"><span>Khách cần trả</span><span>${escapeHtml(order.total_amount ?? '0')}</span></div>
                </div>
                <div class="thanks">Cảm ơn và hẹn gặp lại!</div>
                </body></html>
            `);
            win.document.close();
            win.focus();
            setTimeout(function () { win.print(); }, 250);
        }

        // ===== MODAL XÁC NHẬN + TOAST =====
        function orderConfirmDialog(message) {
            return new Promise(function (resolve) {
                const modal = document.getElementById('orderConfirmModal');
                if (!modal) { resolve(window.confirm(message)); return; }
                const msgEl = document.getElementById('orderConfirmMessage');
                if (msgEl) msgEl.textContent = message;
                modal.classList.add('show');
                const okBtn = document.getElementById('orderConfirmOk');
                const cancelBtn = document.getElementById('orderConfirmCancel');
                const closeBtn = document.getElementById('orderConfirmClose');
                function cleanup(result) {
                    modal.classList.remove('show');
                    okBtn.removeEventListener('click', onOk);
                    cancelBtn.removeEventListener('click', onCancel);
                    closeBtn.removeEventListener('click', onCancel);
                    resolve(result);
                }
                function onOk() { cleanup(true); }
                function onCancel() { cleanup(false); }
                okBtn.addEventListener('click', onOk);
                cancelBtn.addEventListener('click', onCancel);
                closeBtn.addEventListener('click', onCancel);
            });
        }

        function showOrderToast(message, type) {
            let container = document.getElementById('orderToastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'orderToastContainer';
                document.body.appendChild(container);
            }
            const toast = document.createElement('div');
            toast.className = 'order-toast ' + (type === 'error' ? 'order-toast-error' : 'order-toast-success');
            toast.innerHTML = '<span class="order-toast-icon">' + (type === 'error' ? '!' : '✓') + '</span><span>' + escapeHtml(message) + '</span>';
            container.appendChild(toast);
            setTimeout(function () { toast.classList.add('show'); }, 10);
            setTimeout(function () {
                toast.classList.remove('show');
                setTimeout(function () { toast.remove(); }, 300);
            }, 3000);
        }

        // ===== XUẤT FILE CHI TIẾT ĐƠN =====
        function exportOrderDetail(orderId, detailId) {
            const order = allApiOrders.find(function (o) { return String(o.id) === String(orderId); }) || {};
            const detail = document.getElementById(detailId);
            const rows = [];

            rows.push(['CHI TIẾT HÓA ĐƠN']);
            rows.push(['Mã hóa đơn', order.code ?? '']);
            rows.push(['Khách hàng', order.customer_name ?? '']);
            rows.push(['Số điện thoại', order.customer_phone ?? '']);
            rows.push(['Ngày bán', order.order_date ?? '']);
            rows.push(['Người bán', order.seller_name ?? order.user_name ?? '']);
            rows.push(['Trạng thái', order.status_text ?? '']);
            rows.push([]);
            rows.push(['Mã hàng', 'Tên hàng', 'Số lượng', 'Đơn giá', 'Giảm giá', 'Giá bán', 'Thành tiền']);

            if (detail) {
                detail.querySelectorAll('table tbody tr').forEach(function (tr) {
                    const c = tr.querySelectorAll('td');
                    if (c.length < 7) return;
                    rows.push([
                        c[0].textContent.trim(),
                        c[1].textContent.trim(),
                        c[2].textContent.trim(),
                        c[3].textContent.trim(),
                        c[4].textContent.trim(),
                        c[5].textContent.trim(),
                        c[6].textContent.trim()
                    ]);
                });
            }

            rows.push([]);
            rows.push(['Tổng tiền hàng', order.total_amount ?? '0']);
            rows.push(['Giảm giá hóa đơn', order.discount_amount ?? '0']);
            rows.push(['Khách cần trả', order.total_amount ?? '0']);

            downloadCsv(rows, 'ChiTietDonHang_' + (order.code ?? 'don') + '.csv');
            showOrderToast('Đã xuất file đơn ' + (order.code ?? '') + '.', 'success');
        }

        function downloadCsv(rows, filename) {
            const csv = rows.map(function (r) {
                return r.map(function (cell) {
                    const s = String(cell ?? '');
                    if (/[",\n]/.test(s)) {
                        return '"' + s.replace(/"/g, '""') + '"';
                    }
                    return s;
                }).join(',');
            }).join('\r\n');

            const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        // ===== XUẤT FILE DANH SÁCH ĐƠN (theo bộ lọc) =====
        function exportOrdersList() {
            const list = (window.__ordersFiltered && window.__ordersFiltered.length !== undefined)
                ? window.__ordersFiltered
                : allApiOrders;

            if (!list || !list.length) {
                showOrderToast('Không có đơn nào để xuất.', 'error');
                return;
            }

            const rows = [];
            rows.push(['Mã đơn', 'Khách hàng', 'Số điện thoại', 'Ngày bán', 'Người tạo', 'Người bán', 'Tổng tiền', 'Khách đã trả', 'Trạng thái']);
            list.forEach(function (o) {
                rows.push([
                    o.code ?? '',
                    o.customer_name ?? '',
                    o.customer_phone ?? '',
                    o.order_date ?? '',
                    o.user_name ?? '',
                    o.seller_name ?? '',
                    o.total_amount ?? '0',
                    o.paid_amount ?? o.total_amount ?? '0',
                    o.status_text ?? ''
                ]);
            });

            const d = new Date();
            const stamp = d.getFullYear() + ('0' + (d.getMonth() + 1)).slice(-2) + ('0' + d.getDate()).slice(-2);
            downloadCsv(rows, 'DanhSachDonHang_' + stamp + '.csv');
            showOrderToast('Đã xuất ' + list.length + ' đơn hàng.', 'success');
        }

        async function loadOrdersFromApi() {
            const tbody = document.getElementById('ordersTableBody');

            if (!tbody) {
                return;
            }

            try {
                const response = await fetch(__apple_cfg_admin_orders_index_blade_php_1.e3, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Không gọi được API đơn hàng.');
                }

                const result = await response.json();

                if (!result.success) {
                    throw new Error('API không trả về dữ liệu hợp lệ.');
                }
         allApiOrders = result.orders || [];
                window.__salesChannels = result.channels || [];
                populateOrderPeopleFilters();
                renderOrdersTable(allApiOrders);
            } catch (error) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9">
                            <div class="api-empty-state">
                                <div>⚠️</div>
                                <h3>Không tải được dữ liệu</h3>
                                <p>${escapeHtml(error.message)}</p>
                            </div>
                        </td>
                    </tr>
                `;

                updateOrdersTotal(0);
            }
        }

        function renderOrdersTable(orders) {
            const tbody = document.getElementById('ordersTableBody');

            if (!tbody) {
                return;
            }

            updateOrdersTotal(orders.length);

            if (!orders || orders.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9">
                            <div class="api-empty-state">
                                <div>🧾</div>
                                <h3>Chưa có đơn hàng nào</h3>
                                <p>Hãy tạo đơn hàng đầu tiên để bán laptop và trừ tồn kho.</p>
                            </div>
                        </td>
                    </tr>
                `;

                return;
            }

            let totalAmount = 0;
            let paidAmount = 0;

            orders.forEach(function (order) {
                totalAmount += moneyToNumber(order.total_amount);
                paidAmount += moneyToNumber(order.paid_amount ?? order.total_amount);
            });

            let html = `
                <tr class="kiot-summary-row">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="font-bold">Tổng</td>
                    <td class="text-right font-bold">${formatMoney(totalAmount)}</td>
                    <td class="text-right font-bold">${formatMoney(paidAmount)}</td>
                    <td></td>
                </tr>
            `;

            orders.forEach(function (order, index) {
                const statusClass = getStatusClass(order.status);
                const customerAvatar = String(order.customer_name ?? 'K').charAt(0).toUpperCase();
                const safeDetailId = 'order-detail-' + makeSafeId(order.id ?? order.code ?? index);
                const safeRowId = 'order-row-' + makeSafeId(order.id ?? order.code ?? index);
                const orderItems = normalizeOrderItems(order);

                html += `
                    <tr id="${safeRowId}" class="kiot-order-row" onclick="toggleOrderDetail('${safeDetailId}', '${safeRowId}')">
                        <td class="text-center">
                          <input type="checkbox" class="order-row-check" value="${order.id ?? ''}" onclick="event.stopPropagation()">
                        </td>

                        <td class="text-center star">☆</td>

                        <td class="code-col">
                            ${escapeHtml(order.code ?? '')}
                        </td>

                        <td>
                            <div class="customer-name-cell">
                                <div class="customer-avatar">
                                    ${escapeHtml(customerAvatar)}
                                </div>

                                <div style="min-width: 0;">
                                    <div class="customer-title">
                                        ${escapeHtml(order.customer_name ?? 'Khách lẻ')}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>${escapeHtml(order.order_date ?? '')}</td>

                        <td>${escapeHtml(order.user_name ?? '')}</td>

                        <td class="text-right font-semibold">
                            ${escapeHtml(order.total_amount ?? '0')}
                        </td>

                        <td class="text-right">
                            ${escapeHtml(order.paid_amount ?? order.total_amount ?? '0')}
                        </td>

                        <td class="text-center">
                            <span class="status-badge ${statusClass}">
                                ${escapeHtml(order.status_text ?? 'Đang xử lý')}
                            </span>
                        </td>
                    </tr>

                    <tr id="${safeDetailId}" class="kiot-order-detail-row hidden">
                        <td colspan="9">
                            <div class="order-detail-box">
                                <div class="order-detail-tabs">
                                    <button type="button" class="active" onclick="event.stopPropagation(); switchOrderDetailTab(this, 'info')">Thông tin</button>
                                    <button type="button" onclick="event.stopPropagation(); switchOrderDetailTab(this, 'payment')">Lịch sử thanh toán</button>
                                </div>

                               <div class="order-detail-body order-pane" data-pane="info">
                                    <div class="order-detail-heading">
                                        <div class="order-title-line">
                                            <h2>${escapeHtml(order.customer_name ?? 'Khách lẻ')}</h2>
                                            <span class="open-icon">↗</span>
                                            <span class="order-code-text">${escapeHtml(order.code ?? '')}</span>
                                            <span class="status-badge ${statusClass}">
                                                ${escapeHtml(order.status_text ?? 'Đang xử lý')}
                                            </span>
                                        </div>

                                        <div class="branch-text">
                                            Chi nhánh trung tâm
                                        </div>
                                    </div>

                                    <div class="order-meta-grid">
                                        <div class="order-meta-item">
                                            <label>Người tạo:</label>
                                            <span>${escapeHtml(order.user_name ?? 'admin apple')}</span>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Người bán:</label>
                                            <select onclick="event.stopPropagation()">
                                                <option>${escapeHtml(order.seller_name ?? order.user_name ?? 'admin apple')}</option>
                                            </select>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Ngày bán:</label>
                                            <div class="order-date-box">
                                                ${escapeHtml(order.order_date ?? '')}
                                                <span>📅</span>
                                                <span>🕘</span>
                                            </div>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Kênh bán:</label>
                                            <select onclick="event.stopPropagation()">
                                                <option>${escapeHtml(order.sale_type ?? 'Bán trực tiếp')}</option>
                                            </select>
                                        </div>

                                        <div class="order-meta-item">
                                            <label>Bảng giá:</label>
                                            <span>Bảng giá chung</span>
                                        </div>
                                    </div>

                                    <div class="order-items-table-wrap">
                                        <table class="order-items-table">
                                            <colgroup>
                                                <col style="width: 140px;">
                                                <col style="width: 285px;">
                                                <col style="width: 115px;">
                                                <col style="width: 155px;">
                                                <col style="width: 135px;">
                                                <col style="width: 155px;">
                                                <col style="width: 175px;">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th>Mã hàng</th>
                                                    <th>Tên hàng</th>
                                                    <th class="text-right">Số lượng</th>
                                                    <th class="text-right">Đơn giá</th>
                                                    <th class="text-right">Giảm giá</th>
                                                    <th class="text-right">Giá bán</th>
                                                    <th class="text-right">Thành tiền</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                ${renderOrderItems(orderItems)}
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="order-bottom-grid">
                                        <textarea onclick="event.stopPropagation()" placeholder="Ghi chú...">${escapeHtml(order.note ?? '')}</textarea>

                                        <div class="order-total-box">
                                            <div>
                                                <span>Tổng tiền hàng</span>
                                                <strong>${escapeHtml(order.total_amount ?? '0')}</strong>
                                            </div>

                                            <div>
                                                <span>Giảm giá hóa đơn</span>
                                                <strong>${escapeHtml(order.discount_amount ?? '0')}</strong>
                                            </div>

                                            <div>
                                                <span>Khách cần trả</span>
                                                <strong>${escapeHtml(order.total_amount ?? '0')}</strong>
                                            </div>

                                            <div class="paid">
                                                <span>Khách đã trả</span>
                                                <strong>${escapeHtml(order.paid_amount ?? order.total_amount ?? '0')}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                             <div class="order-detail-body order-pane" data-pane="payment" style="display:none;">
                                      ${renderOrderPayments(order)}
                                  </div>

                                  <div class="order-detail-footer">
                                    <div class="order-footer-left">
                                        <button type="button" onclick="event.stopPropagation(); cancelOrder('${order.id}', '${order.code ?? ''}')">🗑 Hủy</button>
                                      <button type="button" onclick="event.stopPropagation(); window.open('/admin/sales?copy_id=' + encodeURIComponent('${order.id}'), '_blank')">📋 Sao chép</button>
                                        <button type="button" onclick="event.stopPropagation(); exportOrderDetail('${order.id}', '${safeDetailId}')">📄 Xuất file</button>
                                    </div>
                                    <div class="order-footer-right">
                                        <a href="/admin/sales?order_id=${encodeURIComponent(order.id)}"
                                           class="primary order-edit-link"
                                           onclick="event.stopPropagation()">
                                            ✎ Chỉnh sửa
                                        </a>
                                        <button type="button" onclick="event.stopPropagation(); saveOrder('${safeDetailId}', '${order.id}', '${order.code ?? ''}')">💾 Lưu</button>
                                     <button type="button" onclick="event.stopPropagation(); window.open('/admin/sales?return_id=' + encodeURIComponent('${order.id}'), '_blank')">↩ Trả hàng</button>
                                        <button type="button" onclick="event.stopPropagation(); printOrder('${order.id}', '${safeDetailId}')">🖨 In</button>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

      function switchOrderDetailTab(btn, tab) {
            const box = btn.closest('.order-detail-box');
            if (!box) return;
            box.querySelectorAll('.order-detail-tabs button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            box.querySelectorAll('.order-pane').forEach(function (p) {
                p.style.display = (p.getAttribute('data-pane') === tab) ? '' : 'none';
            });
        }

        function renderOrderPayments(order) {
            function toNum(v) { return Number(String(v == null ? '' : v).replace(/[^\d]/g, '')) || 0; }
            const paid = toNum(order.paid_amount ?? order.customer_need_pay ?? order.total_amount);
            if (!paid) {
                return '<div style="text-align:center;color:#94a3b8;padding:32px;font-size:14px;line-height:1.8;">📭<br>Không tìm thấy lịch sử thanh toán nào phù hợp</div>';
            }
            const method = order.payment_method ? escapeHtml(order.payment_method) : 'Tiền mặt';
            const statusTxt = (order.status === 'completed') ? 'Đã thanh toán' : escapeHtml(order.status_text || '');
            const code = 'TT' + (order.code ? String(order.code).replace(/[^0-9A-Za-z]/g, '') : '');
            const value = escapeHtml(order.paid_amount ?? order.total_amount ?? '0');
            return '<div class="order-items-table-wrap"><table class="order-items-table"><thead><tr>'
                + '<th>Mã phiếu</th><th>Thời gian</th><th>Người tạo</th><th class="text-right">Giá trị phiếu</th><th>Phương thức</th><th>Trạng thái</th><th class="text-right">Tiền thu/chi</th>'
                + '</tr></thead><tbody><tr>'
                + '<td>' + escapeHtml(code) + '</td>'
                + '<td>' + escapeHtml(order.order_date ?? '') + '</td>'
                + '<td>' + escapeHtml(order.user_name ?? '') + '</td>'
                + '<td class="text-right">' + value + '</td>'
                + '<td>' + method + '</td>'
                + '<td>' + statusTxt + '</td>'
                + '<td class="text-right">' + value + '</td>'
                + '</tr></tbody></table></div>';
        }

        function toggleOrderDetail(detailId, rowId) {
            const detailRow = document.getElementById(detailId);
            const clickedRow = document.getElementById(rowId);

            if (!detailRow || !clickedRow) {
                return;
            }

            const isOpening = detailRow.classList.contains('hidden');

            document.querySelectorAll('.kiot-order-detail-row').forEach(function (row) {
                row.classList.add('hidden');
            });

            document.querySelectorAll('.kiot-order-row').forEach(function (row) {
                row.classList.remove('active');
            });

            if (isOpening) {
                detailRow.classList.remove('hidden');
                clickedRow.classList.add('active');
            }
        }

        function normalizeOrderItems(order) {
            if (Array.isArray(order.items)) {
                return order.items;
            }

            if (Array.isArray(order.order_items)) {
                return order.order_items;
            }

            if (Array.isArray(order.products)) {
                return order.products;
            }

            return [];
        }

        function renderOrderItems(items) {
            if (!items || items.length === 0) {
                return `
                    <tr>
                        <td colspan="7" class="order-item-empty">
                            Chưa có dữ liệu chi tiết sản phẩm từ API.
                        </td>
                    </tr>
                `;
            }

            return items.map(function (item) {
                const productCode = item.product_code ?? item.code ?? item.sku ?? '---';
                const productName = item.product_name ?? item.name ?? item.product?.name ?? 'Sản phẩm';
                const quantity = item.quantity ?? item.qty ?? 1;
                const unitPrice = item.selling_price ?? item.unit_price ?? item.price ?? 0;
                const discount = item.discount ?? item.discount_amount ?? 0;
                const salePrice = item.sale_price ?? item.selling_price ?? item.unit_price ?? item.price ?? 0;
                const total = item.total_price ?? item.total ?? moneyToNumber(salePrice) * Number(quantity || 0);

                return `
                    <tr>
                        <td>${escapeHtml(productCode)}</td>
                        <td>${escapeHtml(productName)}</td>
                        <td class="text-right">${escapeHtml(quantity)}</td>
                        <td class="text-right">${escapeHtml(formatValueAsMoney(unitPrice))}</td>
                        <td class="text-right">${escapeHtml(formatValueAsMoney(discount))}</td>
                        <td class="text-right">${escapeHtml(formatValueAsMoney(salePrice))}</td>
                        <td class="text-right font-bold">${escapeHtml(formatValueAsMoney(total))}</td>
                    </tr>
                `;
            }).join('');
        }

        function makeSafeId(value) {
            return String(value ?? '')
                .replaceAll(' ', '-')
                .replace(/[^a-zA-Z0-9_-]/g, '');
        }

        function formatValueAsMoney(value) {
            if (typeof value === 'number') {
                return formatMoney(value);
            }

            const valueString = String(value ?? '0');

            if (valueString.includes('.') || valueString.includes(',')) {
                return valueString;
            }

            return formatMoney(Number(valueString) || 0);
        }

        function updateOrdersTotal(total) {
            const totalElement = document.getElementById('ordersTotalText');

            if (totalElement) {
                totalElement.innerText = total;
            }
        }

        function getStatusClass(status) {
            if (status === 'completed') {
                return 'green';
            }

            if (status === 'cancelled') {
                return 'red';
            }

            return 'yellow';
        }

        function moneyToNumber(value) {
            return Number(String(value ?? '0').replaceAll('.', '').replaceAll(',', '')) || 0;
        }

        function formatMoney(number) {
            return new Intl.NumberFormat('vi-VN').format(number);
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }
