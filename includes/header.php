<?php
require_once __DIR__ . '/data.php';
$flashMessage = flash();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> | <?= $pageTitle ?? 'Movie Recommendation Hub' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="site-bg"></div>
<div class="site-glow glow-left"></div>
<div class="site-glow glow-right"></div>
<header class="topbar glass-panel">
    <a class="brand" href="/index.php">
        <span class="brand-mark">🎬</span>
        <span>
            <strong><?= APP_NAME ?></strong>
            <small>3D Movie Discovery</small>
        </span>
    </a>
    <nav>
        <a href="/index.php">Home</a>
        <a href="/movies.php">Movies</a>
        <?php if ($user && $user['role'] === 'user'): ?>
            <a href="/user.php">User Hub</a>
        <?php endif; ?>
        <a href="/admin/login.php">Admin</a>
    </nav>
    <div class="topbar-actions">
        <?php if ($user): ?>
            <span class="welcome-chip">Hi, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?></span>
            <a class="btn btn-secondary" href="/logout.php">Logout</a>
        <?php else: ?>
            <a class="btn btn-ghost" href="/login.php">Login</a>
            <a class="btn btn-primary" href="/register.php">Register</a>
        <?php endif; ?>
    </div>
</header>

<main class="page-shell">
    <?php if ($flashMessage): ?>
        <div class="flash flash-<?= htmlspecialchars($flashMessage['type']) ?> glass-panel">
            <?= htmlspecialchars($flashMessage['message']) ?>
        </div>
    <?php endif; ?>

    <?php if (!db_ready()): ?>
        <div class="flash flash-error glass-panel">
            Database connection is not ready. Import <code>sql/schema.sql</code> and update <code>config.php</code> with your MySQL credentials.
        </div>
    <?php endif; ?>
