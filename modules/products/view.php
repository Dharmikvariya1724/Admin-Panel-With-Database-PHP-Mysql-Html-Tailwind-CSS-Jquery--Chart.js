<section class="space-y-6 fade-in" id="productsModule">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold surface-title text-slate-800">Products Management</h1>
            <p class="surface-subtitle text-sm mt-1">Maintain catalog, pricing and stock in one place.</p>
        </div>
        <button id="addProductBtn" class="btn-primary">Add Product</button>
    </div>

    <div class="card card-elevate p-4 md:p-5">
        <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between mb-4">
            <div class="flex flex-col sm:flex-row gap-2 sm:items-center w-full lg:w-auto">
                <input id="productSearch" type="text" placeholder="Search by product or category..." class="input-shell md:max-w-sm">
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <label for="productLimit" class="whitespace-nowrap">Per Page</label>
                    <select id="productLimit" class="select-shell w-24">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>
            <div class="text-sm text-slate-500" id="productMeta"></div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody id="productsRows"></tbody>
            </table>
        </div>
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p class="text-sm text-slate-500" id="productPageInfo"></p>
            <div class="pagination-shell" id="productsPagination"></div>
        </div>
    </div>
</section>

<div id="productModal" class="hidden fixed inset-0 z-50 modal-overlay p-4 flex items-center justify-center">
    <div class="modal-panel w-full max-w-xl rounded-2xl p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 id="productModalTitle" class="text-xl font-bold surface-title text-slate-800">Add Product</h3>
            <button type="button" id="closeProductModal" class="btn-ghost px-3 py-2" aria-label="Close">&times;</button>
        </div>

        <form id="productForm" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="hidden" name="id" id="productId">
            <div class="md:col-span-2">
                <label class="text-sm text-slate-600">Product Name</label>
                <input name="name" id="productName" required minlength="3" class="input-shell mt-1" />
            </div>
            <div>
                <label class="text-sm text-slate-600">Category</label>
                <input name="category" id="productCategory" required class="input-shell mt-1" />
            </div>
            <div>
                <label class="text-sm text-slate-600">Price</label>
                <input name="price" id="productPrice" type="number" min="0" step="0.01" required class="input-shell mt-1" />
            </div>
            <div>
                <label class="text-sm text-slate-600">Stock</label>
                <input name="stock" id="productStock" type="number" min="0" required class="input-shell mt-1" />
            </div>
            <div>
                <label class="text-sm text-slate-600">Status</label>
                <select name="status" id="productStatus" class="select-shell mt-1">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                <button type="button" id="cancelProductModal" class="btn-ghost">Cancel</button>
                <button type="submit" class="btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>
<script defer src="<?= e(base_url('assets/js/products.js')); ?>"></script>
