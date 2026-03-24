<section class="space-y-6 fade-in" id="ordersModule">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold surface-title text-slate-800">Orders Management</h1>
            <p class="surface-subtitle text-sm mt-1">Track order flow and update statuses quickly.</p>
        </div>
        <div class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-2 rounded-full border border-slate-200 bg-slate-50 text-slate-500">Status updates are real-time</div>
    </div>

    <div class="card card-elevate p-4 md:p-5">
        <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between mb-4">
            <div class="flex flex-col sm:flex-row gap-2 sm:items-center w-full lg:w-auto">
                <input id="orderSearch" type="text" placeholder="Search by order # or customer..." class="input-shell md:max-w-sm">
                <div class="flex items-center gap-2 text-sm text-slate-500">
                    <label for="orderLimit" class="whitespace-nowrap">Per Page</label>
                    <select id="orderLimit" class="select-shell w-24">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>
            <div class="text-sm text-slate-500" id="orderMeta"></div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody id="ordersRows"></tbody>
            </table>
        </div>
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p class="text-sm text-slate-500" id="orderPageInfo"></p>
            <div class="pagination-shell" id="ordersPagination"></div>
        </div>
    </div>
</section>
<script defer src="<?= e(base_url('assets/js/orders.js')); ?>"></script>
