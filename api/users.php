<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$pdo = db();
$action = $_GET['action'] ?? 'list';
$currentAdmin = current_admin();
$adminId = (int) ($currentAdmin['id'] ?? 0);

$allowedRoles = ['customer', 'manager', 'staff'];
$allowedStatuses = ['active', 'inactive'];

if ($action === 'list') {
    $page = max(1, to_int($_GET['page'] ?? 1, 1));
    $limit = max(1, min(100, to_int($_GET['limit'] ?? 10, 10)));
    $search = trim((string) ($_GET['search'] ?? ''));
    $offset = ($page - 1) * $limit;

    $where = '';
    $params = [];
    if ($search !== '') {
        $where = 'WHERE name LIKE :search_name OR email LIKE :search_email';
        $params['search_name'] = '%' . $search . '%';
        $params['search_email'] = '%' . $search . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $where");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();
    $pages = max(1, (int) ceil($total / $limit));

    $stmt = $pdo->prepare("SELECT id, name, email, role, status, DATE_FORMAT(created_at, '%d %b %Y') AS created_at FROM users $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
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
    $stmt = $pdo->prepare('SELECT id, name, email, role, status FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        json_response(['success' => false, 'message' => 'User not found.'], 404);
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
        json_response(['success' => false, 'message' => 'Invalid user id.'], 422);
    }

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);

    log_activity($adminId, 'users', 'delete', 'Deleted user #' . $id);

    json_response(['success' => true, 'message' => 'User deleted.']);
}

$id = max(0, to_int($data['id'] ?? 0, 0));
$name = sanitize_string((string) ($data['name'] ?? ''));
$email = sanitize_email((string) ($data['email'] ?? ''));
$password = (string) ($data['password'] ?? '');
$role = strtolower(sanitize_string((string) ($data['role'] ?? 'customer')));
$status = strtolower(sanitize_string((string) ($data['status'] ?? 'active')));

if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'message' => 'Please provide valid name and email.'], 422);
}

if (!in_array($role, $allowedRoles, true) || !in_array($status, $allowedStatuses, true)) {
    json_response(['success' => false, 'message' => 'Invalid role or status.'], 422);
}

if ($action === 'create' && strlen($password) < 6) {
    json_response(['success' => false, 'message' => 'Password must be at least 6 characters.'], 422);
}

if ($action === 'update' && $id <= 0) {
    json_response(['success' => false, 'message' => 'Invalid user id.'], 422);
}

$existsSql = 'SELECT id FROM users WHERE email = :email';
$params = ['email' => $email];
if ($action === 'update') {
    $existsSql .= ' AND id <> :id';
    $params['id'] = $id;
}
$existsStmt = $pdo->prepare($existsSql);
$existsStmt->execute($params);
if ($existsStmt->fetch()) {
    json_response(['success' => false, 'message' => 'Email already exists.'], 422);
}

if ($action === 'create') {
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, status, created_at, updated_at) VALUES (:name, :email, :password, :role, :status, NOW(), NOW())');
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'status' => $status,
    ]);

    $newId = (int) $pdo->lastInsertId();
    log_activity($adminId, 'users', 'create', 'Created user #' . $newId);

    json_response(['success' => true, 'message' => 'User created.']);
}

$updateSql = 'UPDATE users SET name = :name, email = :email, role = :role, status = :status, updated_at = NOW()';
$updateParams = [
    'name' => $name,
    'email' => $email,
    'role' => $role,
    'status' => $status,
    'id' => $id,
];

if ($password !== '') {
    if (strlen($password) < 6) {
        json_response(['success' => false, 'message' => 'Password must be at least 6 characters.'], 422);
    }
    $updateSql .= ', password = :password';
    $updateParams['password'] = password_hash($password, PASSWORD_DEFAULT);
}

$updateSql .= ' WHERE id = :id';
$stmt = $pdo->prepare($updateSql);
$stmt->execute($updateParams);

log_activity($adminId, 'users', 'update', 'Updated user #' . $id);

json_response(['success' => true, 'message' => 'User updated.']);
