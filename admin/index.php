<?php
declare(strict_types=1);

$pageTitle = 'Dashboard';
require __DIR__ . '/../layouts/header.php';
?>
<section class="space-y-6 fade-in">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold surface-title text-slate-800">Overview Dashboard</h1>
            <p class="surface-subtitle text-sm mt-1">Track your business growth with live stats and chart insights.</p>
        </div>
        <div class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-2 rounded-full border border-brand-100 bg-brand-50 text-brand-600">
            <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
            Real-time visual summary
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" id="statsCards">
        <div class="card card-elevate kpi-card p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Users</p>
                <span class="kpi-icon bg-blue-50 text-blue-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M16 14a4 4 0 10-8 0m8 0a4 4 0 018 0m-8 0v6m0-6H8m8 0h8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
            </div>
            <h3 class="kpi-value text-3xl font-extrabold text-slate-800 mt-2" data-stat="users">0</h3>
        </div>
        <div class="card card-elevate kpi-card p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Products</p>
                <span class="kpi-icon bg-cyan-50 text-cyan-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M20 13V7a2 2 0 00-2-2h-3V4a2 2 0 10-4 0v1H8a2 2 0 00-2 2v6m14 0v5a2 2 0 01-2 2H8a2 2 0 01-2-2v-5m14 0H6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
            </div>
            <h3 class="kpi-value text-3xl font-extrabold text-slate-800 mt-2" data-stat="products">0</h3>
        </div>
        <div class="card card-elevate kpi-card p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Orders</p>
                <span class="kpi-icon bg-amber-50 text-amber-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
            </div>
            <h3 class="kpi-value text-3xl font-extrabold text-slate-800 mt-2" data-stat="orders">0</h3>
        </div>
        <div class="card card-elevate kpi-card p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Revenue</p>
                <span class="kpi-icon bg-emerald-50 text-emerald-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 8c-1.9 0-3.5.95-3.5 2.1 0 1.16 1.6 2.1 3.5 2.1s3.5.94 3.5 2.1c0 1.16-1.6 2.1-3.5 2.1m0-8.4V6m0 10.6V18" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
            </div>
            <h3 class="kpi-value text-3xl font-extrabold text-slate-800 mt-2" data-stat="revenue">&#8377;0</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="card card-elevate p-5">
            <h2 class="text-lg font-bold surface-title text-slate-800">Monthly Sales</h2>
            <p class="text-sm surface-subtitle mb-4">Column chart for current year sales volume.</p>
            <canvas id="salesChart" height="130"></canvas>
        </div>
        <div class="card card-elevate p-5">
            <h2 class="text-lg font-bold surface-title text-slate-800">Revenue Target</h2>
            <p class="text-sm surface-subtitle mb-4">Target vs achieved performance gauge.</p>
            <canvas id="targetChart" height="130"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="card card-elevate p-5 xl:col-span-1">
            <h2 class="text-lg font-bold surface-title text-slate-800">Product Categories</h2>
            <p class="text-sm surface-subtitle mb-4">Category share distribution.</p>
            <canvas id="categoryChart" height="180"></canvas>
        </div>
        <div class="card card-elevate p-5 xl:col-span-2">
            <h2 class="text-lg font-bold surface-title text-slate-800 mb-4">Recent Activity</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Admin</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody id="activityRows"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<script defer src="<?= e(base_url('assets/js/dashboard.js')); ?>"></script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
