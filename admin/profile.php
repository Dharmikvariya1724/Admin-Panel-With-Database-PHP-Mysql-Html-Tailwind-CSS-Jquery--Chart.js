<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$admin = current_admin();
$adminId = (int) ($admin['id'] ?? 0);

if ($adminId <= 0) {
    flash('error', 'Admin session is invalid.');
    redirect('admin/logout.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (!verify_csrf($csrfToken)) {
        flash('error', 'Invalid CSRF token.');
        redirect('admin/profile.php');
    }

    if ($action === 'update_profile') {
        $name = sanitize_string((string) ($_POST['name'] ?? ''));
        $email = sanitize_email((string) ($_POST['email'] ?? ''));

        if (strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please provide valid name and email.');
            redirect('admin/profile.php');
        }

        $existsStmt = db()->prepare('SELECT id FROM admins WHERE email = :email AND id <> :id LIMIT 1');
        $existsStmt->execute([
            'email' => $email,
            'id' => $adminId,
        ]);

        if ($existsStmt->fetch()) {
            flash('error', 'This email is already in use.');
            redirect('admin/profile.php');
        }

        $updateStmt = db()->prepare('UPDATE admins SET name = :name, email = :email, updated_at = NOW() WHERE id = :id');
        $updateStmt->execute([
            'name' => $name,
            'email' => $email,
            'id' => $adminId,
        ]);

        refresh_admin_session($adminId);
        log_activity($adminId, 'profile', 'update_profile', 'Updated admin profile details');
        flash('success', 'Profile updated successfully.');
        redirect('admin/profile.php');
    }

    if ($action === 'update_password') {
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if (strlen($newPassword) < 6) {
            flash('error', 'New password must be at least 6 characters.');
            redirect('admin/profile.php');
        }

        if ($newPassword !== $confirmPassword) {
            flash('error', 'New password and confirm password do not match.');
            redirect('admin/profile.php');
        }

        $stmt = db()->prepare('SELECT password FROM admins WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $adminId]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($currentPassword, (string) $row['password'])) {
            flash('error', 'Current password is incorrect.');
            redirect('admin/profile.php');
        }

        $passwordStmt = db()->prepare('UPDATE admins SET password = :password, updated_at = NOW() WHERE id = :id');
        $passwordStmt->execute([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $adminId,
        ]);

        log_activity($adminId, 'profile', 'update_password', 'Updated admin account password');
        flash('success', 'Password updated successfully.');
        redirect('admin/profile.php');
    }

    flash('error', 'Invalid profile action.');
    redirect('admin/profile.php');
}

$profileStmt = db()->prepare("SELECT id, name, email, role, status, DATE_FORMAT(created_at, '%d %b %Y') AS joined_on FROM admins WHERE id = :id LIMIT 1");
$profileStmt->execute(['id' => $adminId]);
$profile = $profileStmt->fetch();

if (!$profile) {
    flash('error', 'Profile not found.');
    redirect('admin/index.php');
}

$pageTitle = 'Admin Profile';
require __DIR__ . '/../layouts/header.php';
?>
<section class="space-y-6 fade-in" id="profileModule">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold surface-title text-slate-800">Admin Profile</h1>
            <p class="surface-subtitle text-sm mt-1">Manage your account details and security settings.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="card card-elevate p-5 xl:col-span-1">
            <h2 class="text-lg font-bold surface-title text-slate-800 mb-4">Profile Overview</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-slate-500">Name</p>
                    <p class="font-semibold text-slate-700"><?= e((string) $profile['name']); ?></p>
                </div>
                <div>
                    <p class="text-slate-500">Email</p>
                    <p class="font-semibold text-slate-700"><?= e((string) $profile['email']); ?></p>
                </div>
                <div>
                    <p class="text-slate-500">Role</p>
                    <p class="font-semibold text-slate-700"><?= e((string) $profile['role']); ?></p>
                </div>
                <div>
                    <p class="text-slate-500">Status</p>
                    <span class="<?= strtolower((string) $profile['status']) === 'active' ? 'badge-pill badge-active' : 'badge-pill badge-inactive'; ?>"><?= e((string) $profile['status']); ?></span>
                </div>
                <div>
                    <p class="text-slate-500">Joined On</p>
                    <p class="font-semibold text-slate-700"><?= e((string) $profile['joined_on']); ?></p>
                </div>
            </div>
        </div>

        <div class="card card-elevate p-5 xl:col-span-2 space-y-6">
            <div>
                <h2 class="text-lg font-bold surface-title text-slate-800 mb-3">Update Profile</h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="md:col-span-1">
                        <label class="text-sm text-slate-600">Full Name</label>
                        <input name="name" value="<?= e((string) $profile['name']); ?>" required minlength="3" class="input-shell mt-1">
                    </div>
                    <div class="md:col-span-1">
                        <label class="text-sm text-slate-600">Email</label>
                        <input name="email" type="email" value="<?= e((string) $profile['email']); ?>" required class="input-shell mt-1">
                    </div>
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="btn-primary">Save Profile</button>
                    </div>
                </form>
            </div>

            <div class="border-t border-slate-200 pt-6">
                <h2 class="text-lg font-bold surface-title text-slate-800 mb-3">Change Password</h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
                    <input type="hidden" name="action" value="update_password">
                    <div class="md:col-span-2">
                        <label class="text-sm text-slate-600">Current Password</label>
                        <input name="current_password" type="password" required minlength="6" class="input-shell mt-1">
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">New Password</label>
                        <input name="new_password" type="password" required minlength="6" class="input-shell mt-1">
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Confirm Password</label>
                        <input name="confirm_password" type="password" required minlength="6" class="input-shell mt-1">
                    </div>
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="btn-secondary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
