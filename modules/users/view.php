<section class="space-y-6 fade-in" id="usersModule">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold surface-title text-slate-800">Users Management</h1>
            <p class="surface-subtitle text-sm mt-1">Create, edit and manage user accounts smoothly.</p>
        </div>
        <button id="addUserBtn" class="btn-primary">Add User</button>
    </div>

    <div class="card card-elevate p-4 md:p-5">
        <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between mb-4">
            <div class="flex flex-col sm:flex-row gap-2 sm:items-center w-full lg:w-auto">
                <input id="userSearch" type="text" placeholder="Search by name or email..." class="input-shell md:max-w-sm">
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <label for="userLimit" class="whitespace-nowrap">Per Page</label>
                    <select id="userLimit" class="select-shell w-24">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>
            <div class="text-sm text-slate-500" id="userMeta"></div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody id="usersRows"></tbody>
            </table>
        </div>
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p class="text-sm text-slate-500" id="userPageInfo"></p>
            <div class="pagination-shell" id="usersPagination"></div>
        </div>
    </div>
</section>

<div id="userModal" class="hidden fixed inset-0 z-50 modal-overlay p-4 flex items-center justify-center">
    <div class="modal-panel w-full max-w-xl rounded-2xl p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 id="userModalTitle" class="text-xl font-bold surface-title text-slate-800">Add User</h3>
            <button type="button" id="closeUserModal" class="btn-ghost px-3 py-2" aria-label="Close">&times;</button>
        </div>

        <form id="userForm" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="hidden" name="id" id="userId">
            <div class="md:col-span-2">
                <label class="text-sm text-slate-600">Full Name</label>
                <input name="name" id="userName" required minlength="3" class="input-shell mt-1" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm text-slate-600">Email</label>
                <input name="email" id="userEmail" type="email" required class="input-shell mt-1" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm text-slate-600">Password <span class="text-xs text-slate-400">(min 6, optional on edit)</span></label>
                <input name="password" id="userPassword" type="password" minlength="6" class="input-shell mt-1" />
            </div>
            <div>
                <label class="text-sm text-slate-600">Role</label>
                <select name="role" id="userRole" class="select-shell mt-1">
                    <option value="customer">Customer</option>
                    <option value="manager">Manager</option>
                    <option value="staff">Staff</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-slate-600">Status</label>
                <select name="status" id="userStatus" class="select-shell mt-1">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                <button type="button" id="cancelUserModal" class="btn-ghost">Cancel</button>
                <button type="submit" class="btn-primary">Save User</button>
            </div>
        </form>
    </div>
</div>
<script defer src="<?= e(base_url('assets/js/users.js')); ?>"></script>
