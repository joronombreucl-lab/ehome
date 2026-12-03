<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
$respond = static function (bool $ok, string $message) use ($isAjax): never {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($ok ? 200 : 422);
        echo json_encode(['ok' => $ok, 'message' => $message]);
        exit;
    }
    set_flash($ok ? 'success' : 'error', $message);
    redirect('../contact.php');
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    $respond(false, 'Security check failed. Please reload the page and try again.');
}
if (!empty($_POST['website_url'])) {
    $respond(true, 'Thank you! Your inquiry has been received.');
}

$fullName = trim((string)($_POST['full_name'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$phone    = trim((string)($_POST['phone'] ?? ''));
$subject  = trim((string)($_POST['subject'] ?? ''));
$prodRef  = trim((string)($_POST['product_reference'] ?? ''));
$message  = trim((string)($_POST['message'] ?? ''));

if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || mb_strlen($message) < 5) {
    $respond(false, 'Please complete all required fields with a valid email address and message.');
}

$stmt = db()->prepare(
    'INSERT INTO inquiries (full_name, email, phone, subject, product_reference, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$fullName, $email, $phone, $subject, $prodRef, $message, $_SERVER['REMOTE_ADDR'] ?? null]);

$respond(true, 'Thank you for contacting EHome Improvement Center! Our store team has received your inquiry.');