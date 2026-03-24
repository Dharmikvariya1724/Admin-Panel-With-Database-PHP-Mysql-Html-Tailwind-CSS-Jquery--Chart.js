(() => {
    const salesCtx = document.getElementById('salesChart');
    if (!salesCtx) return;

    const statEls = {
        users: document.querySelector('[data-stat="users"]'),
        products: document.querySelector('[data-stat="products"]'),
        orders: document.querySelector('[data-stat="orders"]'),
        revenue: document.querySelector('[data-stat="revenue"]'),
    };

    const activityRows = document.getElementById('activityRows');

    const gaugeCenterText = {
        id: 'gaugeCenterText',
        beforeDraw(chart) {
            if (chart.config.type !== 'doughnut') return;
            const {ctx, chartArea: {width, height}} = chart;
            const value = chart.config.data?.datasets?.[0]?.centerText || '';
            ctx.save();
            ctx.font = '800 24px Manrope';
            ctx.fillStyle = '#142742';
            ctx.textAlign = 'center';
            ctx.fillText(value, width / 2, height / 2 + 10);
            ctx.restore();
        }
    };

    const formatMoney = (value) => new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(value || 0);

    const loadDashboard = async () => {
        try {
            const result = await apiRequest(`${APP.baseUrl}/api/dashboard.php?action=summary`);
            const {metrics, sales, target, categories, activities} = result.data;

            statEls.users.textContent = metrics.users;
            statEls.products.textContent = metrics.products;
            statEls.orders.textContent = metrics.orders;
            statEls.revenue.textContent = formatMoney(metrics.revenue);

            new Chart(document.getElementById('salesChart'), {
                type: 'bar',
                data: {
                    labels: sales.labels,
                    datasets: [{
                        label: 'Sales',
                        data: sales.values,
                        backgroundColor: '#2b6ef2',
                        hoverBackgroundColor: '#1e56d8',
                        borderRadius: 9,
                        maxBarThickness: 28,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#0f172a' }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#637999' } },
                        y: { beginAtZero: true, ticks: { color: '#637999' } }
                    }
                }
            });

            const percent = target.target > 0 ? Math.round((target.achieved / target.target) * 100) : 0;
            new Chart(document.getElementById('targetChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Achieved', 'Remaining'],
                    datasets: [{
                        data: [target.achieved, Math.max(target.target - target.achieved, 0)],
                        backgroundColor: ['#139e7f', '#d7deeb'],
                        borderWidth: 0,
                        centerText: `${percent}%`,
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '78%',
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { backgroundColor: '#0f172a' }
                    }
                },
                plugins: [gaugeCenterText]
            });

            new Chart(document.getElementById('categoryChart'), {
                type: 'pie',
                data: {
                    labels: categories.labels,
                    datasets: [{
                        data: categories.values,
                        backgroundColor: ['#2b6ef2', '#0f9575', '#f59e0b', '#0ea5e9', '#ef4444', '#8b5cf6'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { backgroundColor: '#0f172a' }
                    }
                }
            });

            activityRows.innerHTML = activities.length
                ? activities.map((item) => `
                    <tr>
                        <td>${item.admin_name}</td>
                        <td>${item.module_name}</td>
                        <td>${item.action_name}</td>
                        <td>${item.details || '-'}</td>
                        <td>${item.created_at}</td>
                    </tr>
                `).join('')
                : '<tr><td class="text-slate-400" colspan="5">No activities found.</td></tr>';
        } catch (error) {
            showToast('error', error.message);
        }
    };

    loadDashboard();
})();
