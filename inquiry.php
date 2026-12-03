<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid request token.');
    redirect('../admin/inquiries.php');
}

$action = (string)($_POST['action'] ?? '');
$id     = (int)($_POST['id'] ?? 0);

if ($action === 'status') {
    $status = (string)($_POST['status'] ?? '');
    if (in_array($status, ['new', 'read', 'replied', 'archived'], true)) {
        db()->prepare('UPDATE inquiries SET status = ? WHERE id = ?')->execute([$status, $id]);
        set_flash('success', 'Inquiry status updated.');
    }
} elseif ($action === 'delete') {
    db()->prepare('DELETE FROM inquiries WHERE id = ?')->execute([$id]);
    set_flash('success', 'Inquiry deleted.');
}

redirect('../admin/inquiries.php');