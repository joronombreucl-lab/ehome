<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    redirect('dashboard.php');
}

$needsSetup = admin_count() === 0;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif ($needsSetup) {
        $fullName = trim((string)($_POST['full_name'] ?? 'EHome Administrator'));
        $username = trim((string)($_POST['username'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if (strlen($username) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $error = 'Enter a valid username (min 3 chars), email, and strong password (min 8 chars).';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO admins (username, full_name, email, password_hash, role) VALUES (?, ?, ?, ?, "superadmin")');
            $stmt->execute([$username, $fullName, $email, $hash]);
            set_flash('success', 'Administrator account created! Please sign in.');
            redirect('index.php');
        }
    } else {
        $res = attempt_admin_login(
            trim((string)($_POST['username'] ?? '')),
            (string)($_POST['password'] ?? '')
        );
        if ($res['ok']) {
            redirect('dashboard.php');
        }
        $error = $res['error'];
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $needsSetup ? 'Initial Admin Setup' : 'Admin Login' ?> — EHome</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-login-page">
    <div class="login-card">
        <div class="login-brand">
            <span class="logo-mark-box">E</span>
            <h1>EHome <span>Admin</span></h1>
            <p><?= $needsSetup ? 'Create your initial Superadmin account' : 'Sign in to manage products, categories & inquiries' ?></p>
        </div>

        <?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
        <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="post" class="styled-form">
            <?= csrf_field() ?>
            <?php if ($needsSetup): ?>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required value="EHome Administrator">
                </div>
                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <input type="email" id="email" name="email" required placeholder="admin@ehomeimprovement.com.ph">
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="username">Username<?= $needsSetup ? '' : ' or Email' ?></label>
                <input type="text" id="username" name="username" required autocomplete="username">
            </div>
            <div class="form-group">
                <label for="password">Password<?= $needsSetup ? ' (min 8 chars)' : '' ?></label>
                <input type="password" id="password" name="password" required autocomplete="<?= $needsSetup ? 'new-password' : 'current-password' ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-block">
                <?= $needsSetup ? 'Create Admin Account' : 'Sign In' ?>
            </button>
        </form>
        <p class="login-back"><a href="../index.php">&larr; Back to EHome Website</a></p>
    </div>
</body>
</html>