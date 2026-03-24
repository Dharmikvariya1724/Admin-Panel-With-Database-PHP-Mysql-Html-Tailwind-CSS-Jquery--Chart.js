<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    log_activity((int) current_admin()['id'], 'auth', 'logout', 'Admin logged out');
}

logout_admin();
flash('success', 'Logged out successfully.');
redirect('admin/login.php');
