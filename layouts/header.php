<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$admin = current_admin();
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?= e(csrf_token()); ?>" />
    <title><?= e($pageTitle); ?> | <?= e(APP_NAME); ?></title>
    <script>
        (function () {
            var key = 'admin_theme';
            var theme = 'light';
            try {
                var saved = localStorage.getItem(key);
                var system = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                theme = saved || system;
            } catch (e) {
                theme = 'light';
            }
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f1f6ff',
                            100: '#e4edff',
                            500: '#2b6ef2',
                            600: '#1e56d8'
                        },
                        sea: {
                            100: '#e7fbf6',
                            600: '#0f9575'
                        }
                    },
                    boxShadow: {
                        soft: '0 10px 30px rgba(15, 23, 42, 0.08)'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/styles.css')); ?>" />
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="<?= e(base_url('assets/js/app.js')); ?>"></script>
</head>
<body class="text-slate-700 min-h-screen">
<div class="min-h-screen flex" id="appLayout">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <div class="flex-1 lg:ml-72">
        <?php require __DIR__ . '/topbar.php'; ?>
        <main class="px-4 md:px-8 py-6 mobile-top-gap">
            <?php if ($success = get_flash('success')): ?>
                <div class="mb-4 rounded-xl border border-sea-100 bg-sea-100/70 px-4 py-3 text-sea-600">
                    <?= e($success); ?>
                </div>
            <?php endif; ?>
            <?php if ($error = get_flash('error')): ?>
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>
