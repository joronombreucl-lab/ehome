<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

$pageTitle = isset($pageTitle)
    ? $pageTitle . ' | ' . setting('site_name', 'EHome Improvement Center Inc.')
    : setting('site_name', 'EHome Improvement Center Inc.') . ' — ' . setting('site_tagline');
$metaDescription = $metaDescription ?? setting('hero_subtitle', 'Browse quality home improvement, electrical, plumbing, hardware, home interior, and tile products.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:type" content="website">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<main id="main-content">