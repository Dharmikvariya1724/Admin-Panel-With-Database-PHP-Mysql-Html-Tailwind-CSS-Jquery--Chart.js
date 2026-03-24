<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$pdo = db();
$action = $_GET['action'] ?? 'list';
$currentAdmin = current_admin();
$adminId = (int) ($currentAdmin['id'] ?? 0);

$allowedStatuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

if ($action === 'list') {
    $page = max(1, to_int($_GET['page'] ?? 1, 1));
    $limit = max(1, min(100, to_int($_GET['limit'] ?? 10, 10)));
    $search = trim((string) ($_GET['search'] ?? ''));
    $offset = ($page - 1) * $limit;

    $where = '';
    $params = [];
    if ($search !== '') {
        $where = 'WHERE o.order_no LIKE :search_order OR u.name LIKE :search_customer';
        $params['search_order'] = '%' . $search . '%';
        $params['search_customer'] = '%' . $search . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o LEFT JOIN users u ON u.id = o.user_id $where");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();
    $pages = max(1, (int) ceil($total / $limit));

    $sql = "SELECT o.id, o.order_no, COALESCE(u.name, 'N/A') AS customer_name, COALESCE(p.name, 'N/A') AS product_name, o.quantity, o.total_amount, o.status, DATE_FORMAT(o.order_date, '%d %b %Y') AS order_date
            FROM orders o
            LEFT JOIN users u ON u.id = o.user_id
            LEFT JOIN products p ON p.id = o.product_id
            $where
            ORDER BY o.id DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    json_response([
        'success' => true,
        'data' => [
            'rows' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'limit' => $limit,
        ],
    ]);
}

if ($action !== 'update_status') {
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

require_csrf_token();
$data = request_data();
$id = max(0, to_int($data['id'] ?? 0, 0));
$status = strtolower(sanitize_string((string) ($data['status'] ?? '')));

if ($id <= 0 || !in_array($status, $allowedStatuses, true)) {
    json_response(['success' => false, 'message' => 'Invalid order data.'], 422);
}

$stmt = $pdo->prepare('UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id');
$stmt->execute([
    'status' => $status,
    'id' => $id,
]);

log_activity($adminId, 'orders', 'update_status', 'Updated order #' . $id . ' to ' . $status);

json_response(['success' => true, 'message' => 'Order status updated.']);
