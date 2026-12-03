<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function is_admin_logged_in(): bool
{
    start_secure_session();
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('error', 'Please sign in to access the EHome Admin Dashboard.');
        redirect('index.php');
    }
}

function current_admin(): ?array
{
    if (!is_admin_logged_in()) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, username, full_name, email, role, last_login FROM admins WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch() ?: null;
}

function admin_count(): int
{
    return (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
}

function attempt_admin_login(string $username, string $password): array
{
    start_secure_session();
    $attempts = $_SESSION['login_attempts'] ?? 0;
    $lockUntil = $_SESSION['login_lock_until'] ?? 0;

    if ($lockUntil > time()) {
        $wait = $lockUntil - time();
        return ['ok' => false, 'error' => "Too many failed attempts. Please wait {$wait} seconds."];
    }

    $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1');
    $stmt->execute([$username, $username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        $_SESSION['login_attempts'] = $attempts + 1;
        if ($_SESSION['login_attempts'] >= 5) {
            $_SESSION['login_lock_until'] = time() + 180;
            $_SESSION['login_attempts'] = 0;
        }
        return ['ok' => false, 'error' => 'Invalid username or password.'];
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_name'] = $admin['full_name'];
    unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);

    db()->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$admin['id']]);
    return ['ok' => true];
}

function logout_admin(): void
{
    start_secure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}