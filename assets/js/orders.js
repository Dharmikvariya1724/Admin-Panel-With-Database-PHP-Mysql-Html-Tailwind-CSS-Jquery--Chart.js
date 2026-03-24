(() => {
    const moduleRoot = document.getElementById('ordersModule');
    if (!moduleRoot) return;

    const state = { page: 1, search: '', limit: 10 };
    let requestId = 0;

    const rowsEl = document.getElementById('ordersRows');
    const pageInfoEl = document.getElementById('orderPageInfo');
    const paginationEl = document.getElementById('ordersPagination');
    const searchEl = document.getElementById('orderSearch');
    const limitEl = document.getElementById('orderLimit');
    const metaEl = document.getElementById('orderMeta');

    const statusOptions = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

    if (limitEl) {
        limitEl.value = String(state.limit);
    }

    const listUrl = () => {
        const params = new URLSearchParams({
            action: 'list',
            page: String(state.page),
            limit: String(state.limit),
        });

        if (state.search !== '') {
            params.set('search', state.search);
        }

        return `${APP.baseUrl}/api/orders.php?${params.toString()}`;
    };

    const renderPagination = (current, total) => {
        paginationEl.innerHTML = '';
        if (total <= 1) return;

        paginationEl.appendChild(createPageButton('Prev', current - 1, current === 1, false, (page) => {
            state.page = page;
            loadOrders();
        }));

        for (let i = 1; i <= total; i += 1) {
            paginationEl.appendChild(createPageButton(String(i), i, false, i === current, (page) => {
                state.page = page;
                loadOrders();
            }));
        }

        paginationEl.appendChild(createPageButton('Next', current + 1, current === total, false, (page) => {
            state.page = page;
            loadOrders();
        }));
    };

    const loadOrders = async () => {
        const currentRequest = ++requestId;

        try {
            const result = await apiRequest(listUrl());
            if (currentRequest !== requestId) return;

            const {rows, total, page, pages} = result.data;

            rowsEl.innerHTML = rows.length
                ? rows.map((row) => {
                    const options = statusOptions.map((status) => `<option value="${status}" ${status === row.status ? 'selected' : ''}>${status}</option>`).join('');
                    return `
                        <tr>
                            <td class="font-semibold text-slate-700">${row.order_no}</td>
                            <td>${row.customer_name}</td>
                            <td>${row.product_name}</td>
                            <td>${row.quantity}</td>
                            <td>\u20B9${Number(row.total_amount).toFixed(2)}</td>
                            <td>${row.order_date}</td>
                            <td>
                                <span class="${badgeClass(row.status)} mr-2">${row.status}</span>
                                <select class="order-status select-shell w-36" data-id="${row.id}">${options}</select>
                            </td>
                        </tr>
                    `;
                }).join('')
                : '<tr><td colspan="7" class="text-slate-400">No orders found.</td></tr>';

            pageInfoEl.textContent = `Page ${page} of ${pages}`;
            metaEl.textContent = `${total} records found`;
            renderPagination(page, pages);
        } catch (error) {
            if (currentRequest !== requestId) return;
            showToast('error', error.message);
        }
    };

    if (limitEl) {
        limitEl.addEventListener('change', () => {
            state.limit = Math.max(1, parseInt(limitEl.value, 10) || 10);
            state.page = 1;
            loadOrders();
        });
    }

    let searchTimer;
    searchEl.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.search = searchEl.value.trim();
            state.page = 1;
            loadOrders();
        }, 300);
    });

    rowsEl.addEventListener('change', async (event) => {
        const statusSelect = event.target.closest('.order-status');
        if (!statusSelect) return;

        try {
            await apiRequest(`${APP.baseUrl}/api/orders.php?action=update_status`, {
                method: 'POST',
                body: {
                    id: statusSelect.dataset.id,
                    status: statusSelect.value,
                },
            });
            showToast('success', 'Order status updated');
            loadOrders();
        } catch (error) {
            showToast('error', error.message);
            loadOrders();
        }
    });

    loadOrders();
})();
