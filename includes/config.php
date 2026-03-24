<?php
declare(strict_types=1);

// Basic app configuration
const APP_NAME = 'Admin Dashboard';
const APP_TIMEZONE = 'Asia/Kolkata';
const APP_PATH = '/Admin-Dashbord';

const DB_HOST = '127.0.0.1';
const DB_PORT = '3306';
const DB_NAME = 'admin_dashboard';
const DB_USER = 'root';
const DB_PASS = '';

date_default_timezone_set(APP_TIMEZONE);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
