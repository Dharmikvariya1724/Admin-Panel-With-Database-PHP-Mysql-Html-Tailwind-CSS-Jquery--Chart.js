(() => {
    const moduleRoot = document.getElementById('productsModule');
    if (!moduleRoot) return;

    const state = { page: 1, search: '', limit: 10 };
    let requestId = 0;

    const rowsEl = document.getElementById('productsRows');
    const pageInfoEl = document.getElementById('productPageInfo');
    const paginationEl = document.getElementById('productsPagination');
    const searchEl = document.getElementById('productSearch');
    const limitEl = document.getElementById('productLimit');
    const metaEl = document.getElementById('productMeta');

    const modal = document.getElementById('productModal');
    const form = document.getElementById('productForm');
    const titleEl = document.getElementById('productModalTitle');

    const idEl = document.getElementById('productId');
    const nameEl = document.getElementById('productName');
    const categoryEl = document.getElementById('productCategory');
    const priceEl = document.getElementById('productPrice');
    const stockEl = document.getElementById('productStock');
    const statusEl = document.getElementById('productStatus');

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

        return `${APP.baseUrl}/api/products.php?${params.toString()}`;
    };

    const openModal = (edit = false) => {
        titleEl.textContent = edit ? 'Edit Product' : 'Add Product';
        modal.classList.remove('hidden');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        form.reset();
        idEl.value = '';
    };

    const renderPagination = (current, total) => {
        paginationEl.innerHTML = '';
        if (total <= 1) return;

        paginationEl.appendChild(createPageButton('Prev', current - 1, current === 1, false, (page) => {
            state.page = page;
            loadProducts();
        }));

        for (let i = 1; i <= total; i += 1) {
            paginationEl.appendChild(createPageButton(String(i), i, false, i === current, (page) => {
                state.page = page;
                loadProducts();
            }));
        }

        paginationEl.appendChild(createPageButton('Next', current + 1, current === total, false, (page) => {
            state.page = page;
            loadProducts();
        }));
    };

    const loadProducts = async () => {
        const currentRequest = ++requestId;

        try {
            const result = await apiRequest(listUrl());
            if (currentRequest !== requestId) return;

            const {rows, total, page, pages} = result.data;

            rowsEl.innerHTML = rows.length
                ? rows.map((row) => `
                    <tr>
                        <td class="font-semibold text-slate-700">${row.name}</td>
                        <td>${row.category}</td>
                        <td>\u20B9${Number(row.price).toFixed(2)}</td>
                        <td>${row.stock}</td>
                        <td><span class="${badgeClass(row.status)}">${row.status}</span></td>
                        <td>
                            <div class="flex gap-2">
                                <button class="edit-product action-link action-edit" data-id="${row.id}">Edit</button>
                                <button class="delete-product action-link action-delete" data-id="${row.id}">Delete</button>
                            </div>
                        </td>
                    </tr>
                `).join('')
                : '<tr><td colspan="6" class="text-slate-400">No products found.</td></tr>';

            pageInfoEl.textContent = `Page ${page} of ${pages}`;
            metaEl.textContent = `${total} records found`;
            renderPagination(page, pages);
        } catch (error) {
            if (currentRequest !== requestId) return;
            showToast('error', error.message);
        }
    };

    const fillForm = (product) => {
        idEl.value = product.id;
        nameEl.value = product.name;
        categoryEl.value = product.category;
        priceEl.value = product.price;
        stockEl.value = product.stock;
        statusEl.value = product.status;
    };

    document.getElementById('addProductBtn').addEventListener('click', () => openModal(false));
    document.getElementById('closeProductModal').addEventListener('click', closeModal);
    document.getElementById('cancelProductModal').addEventListener('click', closeModal);

    if (limitEl) {
        limitEl.addEventListener('change', () => {
            state.limit = Math.max(1, parseInt(limitEl.value, 10) || 10);
            state.page = 1;
            loadProducts();
        });
    }

    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    let searchTimer;
    searchEl.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.search = searchEl.value.trim();
            state.page = 1;
            loadProducts();
        }, 300);
    });

    rowsEl.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('.edit-product');
        const deleteBtn = event.target.closest('.delete-product');

        if (editBtn) {
            const id = editBtn.dataset.id;
            try {
                const params = new URLSearchParams({ action: 'get', id });
                const result = await apiRequest(`${APP.baseUrl}/api/products.php?${params.toString()}`);
                fillForm(result.data);
                openModal(true);
            } catch (error) {
                showToast('error', error.message);
            }
        }

        if (deleteBtn) {
            const id = deleteBtn.dataset.id;
            const ask = await Swal.fire({
                title: 'Delete this product?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Delete'
            });

            if (ask.isConfirmed) {
                try {
                    await apiRequest(`${APP.baseUrl}/api/products.php?action=delete`, {
                        method: 'POST',
                        body: { id },
                    });
                    showToast('success', 'Product deleted');
                    loadProducts();
                } catch (error) {
                    showToast('error', error.message);
                }
            }
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = {
            id: idEl.value,
            name: nameEl.value.trim(),
            category: categoryEl.value.trim(),
            price: priceEl.value,
            stock: stockEl.value,
            status: statusEl.value,
        };

        const action = payload.id ? 'update' : 'create';
        try {
            await apiRequest(`${APP.baseUrl}/api/products.php?action=${action}`, {
                method: 'POST',
                body: payload,
            });
            showToast('success', payload.id ? 'Product updated' : 'Product created');
            closeModal();
            loadProducts();
        } catch (error) {
            showToast('error', error.message);
        }
    });

    loadProducts();
})();
