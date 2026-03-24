<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_guest();

$pageTitle = 'Admin Login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_email((string) input('email', ''));
    $password = (string) input('password', '');
    $csrfToken = (string) input('csrf_token', '');

    set_old(['email' => $email]);

    if (!verify_csrf($csrfToken)) {
        flash('error', 'Session expired. Please try again.');
        redirect('admin/login.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        flash('error', 'Please enter valid credentials.');
        redirect('admin/login.php');
    }

    if (!attempt_login($email, $password)) {
        flash('error', 'Invalid email or password.');
        redirect('admin/login.php');
    }

    clear_old();
    log_activity((int) current_admin()['id'], 'auth', 'login', 'Admin logged in');
    flash('success', 'Welcome back.');
    redirect('admin/index.php');
}

require __DIR__ . '/../layouts/auth_header.php';
?>
<div class="min-h-screen flex items-center justify-center p-4 md:p-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 w-full max-w-5xl gap-6">
        <div class="hidden lg:flex card card-elevate p-8 flex-col justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.22em] text-brand-600 font-semibold">Admin Experience</p>
                <h1 class="mt-3 text-4xl leading-tight font-extrabold surface-title text-slate-800">A cleaner dashboard to manage users, products and orders.</h1>
                <p class="mt-4 text-slate-500">Light theme, smooth interactions and easy navigation for daily operations.</p>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm mt-10">
                <div class="rounded-xl bg-brand-50 border border-brand-100 p-3">
                    <p class="text-slate-500">Theme</p>
                    <p class="font-semibold text-slate-700">Bright & Professional</p>
                </div>
                <div class="rounded-xl bg-cyan-50 border border-cyan-100 p-3">
                    <p class="text-slate-500">Focus</p>
                    <p class="font-semibold text-slate-700">User-Friendly UI</p>
                </div>
            </div>
        </div>

        <div class="w-full card card-elevate p-7 md:p-8 bg-white/95 fade-in">
            <div class="mb-6">
                <p class="text-xs uppercase tracking-[0.2em] text-brand-500 font-semibold">Secure Access</p>
                <h2 class="text-3xl font-extrabold surface-title text-slate-800 mt-2">Admin Login</h2>
                <p class="text-sm text-slate-500 mt-1">Sign in to continue to your dashboard.</p>
            </div>

            <?php if ($success = get_flash('success')): ?>
                <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><?= e($success); ?></div>
            <?php endif; ?>
            <?php if ($error = get_flash('error')): ?>
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"><?= e($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                    <input id="email" name="email" type="email" value="<?= e(old('email')); ?>" required class="input-shell">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-600 mb-1">Password</label>
                    <input id="password" name="password" type="password" required minlength="6" class="input-shell">
                </div>
                <button type="submit" class="btn-primary w-full">
                    Login to Dashboard
                </button>
            </form>

            <div class="mt-5 text-xs text-slate-500 bg-slate-50 rounded-lg border border-slate-200 p-3">
                Demo login: <strong>admin@example.com</strong> / <strong>admin123</strong>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/auth_footer.php'; ?>
