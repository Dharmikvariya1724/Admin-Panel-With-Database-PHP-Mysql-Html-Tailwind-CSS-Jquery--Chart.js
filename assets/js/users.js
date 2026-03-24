(() => {
    const moduleRoot = document.getElementById('usersModule');
    if (!moduleRoot) return;

    const state = { page: 1, search: '', limit: 10 };
    let requestId = 0;

    const rowsEl = document.getElementById('usersRows');
    const pageInfoEl = document.getElementById('userPageInfo');
    const paginationEl = document.getElementById('usersPagination');
    const searchEl = document.getElementById('userSearch');
    const limitEl = document.getElementById('userLimit');
    const metaEl = document.getElementById('userMeta');

    const modal = document.getElementById('userModal');
    const form = document.getElementById('userForm');
    const titleEl = document.getElementById('userModalTitle');

    const idEl = document.getElementById('userId');
    const nameEl = document.getElementById('userName');
    const emailEl = document.getElementById('userEmail');
    const passwordEl = document.getElementById('userPassword');
    const roleEl = document.getElementById('userRole');
    const statusEl = document.getElementById('userStatus');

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

        return `${APP.baseUrl}/api/users.php?${params.toString()}`;
    };

    const openModal = (edit = false) => {
        titleEl.textContent = edit ? 'Edit User' : 'Add User';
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
            loadUsers();
        }));

        for (let i = 1; i <= total; i += 1) {
            paginationEl.appendChild(createPageButton(String(i), i, false, i === current, (page) => {
                state.page = page;
                loadUsers();
            }));
        }

        paginationEl.appendChild(createPageButton('Next', current + 1, current === total, false, (page) => {
            state.page = page;
            loadUsers();
        }));
    };

    const loadUsers = async () => {
        const currentRequest = ++requestId;

        try {
            const result = await apiRequest(listUrl());
            if (currentRequest !== requestId) return;

            const {rows, total, page, pages} = result.data;

            rowsEl.innerHTML = rows.length
                ? rows.map((row) => `
                    <tr>
                        <td class="font-semibold text-slate-700">${row.name}</td>
                        <td>${row.email}</td>
                        <td class="capitalize">${row.role}</td>
                        <td><span class="${badgeClass(row.status)}">${row.status}</span></td>
                        <td>${row.created_at}</td>
                        <td>
                            <div class="flex gap-2">
                                <button class="edit-user action-link action-edit" data-id="${row.id}">Edit</button>
                                <button class="delete-user action-link action-delete" data-id="${row.id}">Delete</button>
                            </div>
                        </td>
                    </tr>
                `).join('')
                : '<tr><td colspan="6" class="text-slate-400">No users found.</td></tr>';

            pageInfoEl.textContent = `Page ${page} of ${pages}`;
            metaEl.textContent = `${total} records found`;
            renderPagination(page, pages);
        } catch (error) {
            if (currentRequest !== requestId) return;
            showToast('error', error.message);
        }
    };

    const fillForm = (user) => {
        idEl.value = user.id;
        nameEl.value = user.name;
        emailEl.value = user.email;
        roleEl.value = user.role;
        statusEl.value = user.status;
        passwordEl.value = '';
    };

    document.getElementById('addUserBtn').addEventListener('click', () => openModal(false));
    document.getElementById('closeUserModal').addEventListener('click', closeModal);
    document.getElementById('cancelUserModal').addEventListener('click', closeModal);

    if (limitEl) {
        limitEl.addEventListener('change', () => {
            state.limit = Math.max(1, parseInt(limitEl.value, 10) || 10);
            state.page = 1;
            loadUsers();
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
            loadUsers();
        }, 300);
    });

    rowsEl.addEventListener('click', async (event) => {
        const editBtn = event.target.closest('.edit-user');
        const deleteBtn = event.target.closest('.delete-user');

        if (editBtn) {
            const id = editBtn.dataset.id;
            try {
                const params = new URLSearchParams({ action: 'get', id });
                const result = await apiRequest(`${APP.baseUrl}/api/users.php?${params.toString()}`);
                fillForm(result.data);
                openModal(true);
            } catch (error) {
                showToast('error', error.message);
            }
        }

        if (deleteBtn) {
            const id = deleteBtn.dataset.id;
            const ask = await Swal.fire({
                title: 'Delete this user?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Delete'
            });

            if (ask.isConfirmed) {
                try {
                    await apiRequest(`${APP.baseUrl}/api/users.php?action=delete`, {
                        method: 'POST',
                        body: { id },
                    });
                    showToast('success', 'User deleted');
                    loadUsers();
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
            email: emailEl.value.trim(),
            password: passwordEl.value,
            role: roleEl.value,
            status: statusEl.value,
        };

        const action = payload.id ? 'update' : 'create';
        try {
            await apiRequest(`${APP.baseUrl}/api/users.php?action=${action}`, {
                method: 'POST',
                body: payload,
            });
            showToast('success', payload.id ? 'User updated' : 'User created');
            closeModal();
            loadUsers();
        } catch (error) {
            showToast('error', error.message);
        }
    });

    loadUsers();
})();
