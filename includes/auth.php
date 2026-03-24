<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return isset($_SESSION['admin']) && is_array($_SESSION['admin']);
}

function current_admin(): ?array
{
    return is_logged_in() ? $_SESSION['admin'] : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please login to continue.');
        redirect('admin/login.php');
    }
}

function require_guest(): void
{
    if (is_logged_in()) {
        redirect('admin/index.php');
    }
}

function attempt_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, name, email, password, role, status FROM admins WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if (!$admin || $admin['status'] !== 'active') {
        return false;
    }

    if (!password_verify($password, $admin['password'])) {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['admin'] = [
        'id' => (int) $admin['id'],
        'name' => $admin['name'],
        'email' => $admin['email'],
        'role' => $admin['role'],
    ];

    return true;
}

function refresh_admin_session(int $adminId): void
{
    $stmt = db()->prepare('SELECT id, name, email, role FROM admins WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $adminId]);
    $admin = $stmt->fetch();

    if (!$admin) {
        return;
    }

    $_SESSION['admin'] = [
        'id' => (int) $admin['id'],
        'name' => $admin['name'],
        'email' => $admin['email'],
        'role' => $admin['role'],
    ];
}

function logout_admin(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}
