<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$pdo = db();
$action = $_GET['action'] ?? 'list';
$currentAdmin = current_admin();
$adminId = (int) ($currentAdmin['id'] ?? 0);

$allowedStatuses = ['active', 'inactive'];

if ($action === 'list') {
    $page = max(1, to_int($_GET['page'] ?? 1, 1));
    $limit = max(1, min(100, to_int($_GET['limit'] ?? 10, 10)));
    $search = trim((string) ($_GET['search'] ?? ''));
    $offset = ($page - 1) * $limit;

    $where = '';
    $params = [];
    if ($search !== '') {
        $where = 'WHERE name LIKE :search_name OR category LIKE :search_category';
        $params['search_name'] = '%' . $search . '%';
        $params['search_category'] = '%' . $search . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products $where");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();
    $pages = max(1, (int) ceil($total / $limit));

    $stmt = $pdo->prepare("SELECT id, name, category, price, stock, status, DATE_FORMAT(created_at, '%d %b %Y') AS created_at FROM products $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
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

if ($action === 'get') {
    $id = max(0, to_int($_GET['id'] ?? 0, 0));
    $stmt = $pdo->prepare('SELECT id, name, category, price, stock, status FROM products WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        json_response(['success' => false, 'message' => 'Product not found.'], 404);
    }

    json_response(['success' => true, 'data' => $row]);
}

if (!in_array($action, ['create', 'update', 'delete'], true)) {
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

require_csrf_token();
$data = request_data();

if ($action === 'delete') {
    $id = max(0, to_int($data['id'] ?? 0, 0));
    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'Invalid product id.'], 422);
    }

    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute(['id' => $id]);

    log_activity($adminId, 'products', 'delete', 'Deleted product #' . $id);

    json_response(['success' => true, 'message' => 'Product deleted.']);
}

$id = max(0, to_int($data['id'] ?? 0, 0));
$name = sanitize_string((string) ($data['name'] ?? ''));
$category = sanitize_string((string) ($data['category'] ?? ''));
$price = to_float($data['price'] ?? 0, 0);
$stock = max(0, to_int($data['stock'] ?? 0, 0));
$status = strtolower(sanitize_string((string) ($data['status'] ?? 'active')));

if (strlen($name) < 3 || $category === '' || $price < 0) {
    json_response(['success' => false, 'message' => 'Please provide valid product details.'], 422);
}

if (!in_array($status, $allowedStatuses, true)) {
    json_response(['success' => false, 'message' => 'Invalid product status.'], 422);
}

if ($action === 'update' && $id <= 0) {
    json_response(['success' => false, 'message' => 'Invalid product id.'], 422);
}

if ($action === 'create') {
    $stmt = $pdo->prepare('INSERT INTO products (name, category, price, stock, status, created_at, updated_at) VALUES (:name, :category, :price, :stock, :status, NOW(), NOW())');
    $stmt->execute([
        'name' => $name,
        'category' => $category,
        'price' => $price,
        'stock' => $stock,
        'status' => $status,
    ]);

    $newId = (int) $pdo->lastInsertId();
    log_activity($adminId, 'products', 'create', 'Created product #' . $newId);

    json_response(['success' => true, 'message' => 'Product created.']);
}

$stmt = $pdo->prepare('UPDATE products SET name = :name, category = :category, price = :price, stock = :stock, status = :status, updated_at = NOW() WHERE id = :id');
$stmt->execute([
    'name' => $name,
    'category' => $category,
    'price' => $price,
    'stock' => $stock,
    'status' => $status,
    'id' => $id,
]);

log_activity($adminId, 'products', 'update', 'Updated product #' . $id);

json_response(['success' => true, 'message' => 'Product updated.']);
