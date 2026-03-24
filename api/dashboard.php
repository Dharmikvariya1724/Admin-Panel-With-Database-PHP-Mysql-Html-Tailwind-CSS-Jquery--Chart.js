<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$action = $_GET['action'] ?? '';

if ($action !== 'summary') {
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

$pdo = db();

$metrics = [
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'products' => (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'revenue' => (float) $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status <> 'cancelled'")->fetchColumn(),
];

$year = date('Y');
$salesStmt = $pdo->prepare("SELECT MONTH(order_date) AS month_num, COALESCE(SUM(total_amount), 0) AS amount FROM orders WHERE YEAR(order_date) = :year AND status <> 'cancelled' GROUP BY MONTH(order_date)");
$salesStmt->execute(['year' => $year]);
$monthlyMap = array_fill(1, 12, 0.0);
foreach ($salesStmt->fetchAll() as $row) {
    $monthlyMap[(int) $row['month_num']] = (float) $row['amount'];
}

$salesLabels = [];
$salesValues = [];
for ($i = 1; $i <= 12; $i++) {
    $salesLabels[] = date('M', mktime(0, 0, 0, $i, 1));
    $salesValues[] = round($monthlyMap[$i], 2);
}

$targetAmount = 500000.00;
$achievedAmount = array_sum($salesValues);

$categoryStmt = $pdo->query('SELECT category, COUNT(*) AS total FROM products GROUP BY category ORDER BY total DESC');
$categoryRows = $categoryStmt->fetchAll();
$categoryLabels = [];
$categoryValues = [];
foreach ($categoryRows as $row) {
    $categoryLabels[] = $row['category'];
    $categoryValues[] = (int) $row['total'];
}

$activityStmt = $pdo->query('SELECT a.module_name, a.action_name, a.details, DATE_FORMAT(a.created_at, "%d %b %Y %h:%i %p") AS created_at, ad.name AS admin_name FROM activities a LEFT JOIN admins ad ON ad.id = a.admin_id ORDER BY a.created_at DESC LIMIT 8');
$activities = $activityStmt->fetchAll();

json_response([
    'success' => true,
    'data' => [
        'metrics' => $metrics,
        'sales' => [
            'labels' => $salesLabels,
            'values' => $salesValues,
        ],
        'target' => [
            'target' => $targetAmount,
            'achieved' => $achievedAmount,
        ],
        'categories' => [
            'labels' => $categoryLabels,
            'values' => $categoryValues,
        ],
        'activities' => $activities,
    ],
]);
