<?php

/**
 * MoodMate - Main Layout
 * Wraps all page content with header, navigation, and footer.
 * Variables expected: $pageTitle (string), $content (callable/file path)
 */
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MoodMate - Your interactive mood journal and mental health tracker">
    <title><?= e($pageTitle ?? 'MoodMate') ?> — MoodMate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
</head>

<body>
    <?php if (isLoggedIn()): ?>
        <!-- Navigation -->
        <nav class="navbar" id="navbar">
            <div class="nav-container">
                <a href="index.php?page=dashboard" class="nav-brand">
                    <img src="assets/images/moodmatelogo.png" alt="MoodMate" class="brand-logo">
                    <span class="brand-text">MoodMate</span>
                </a>
                <div class="nav-links" id="navLinks">
                    <?php if (isAdmin()): ?>
                        <a href="index.php?page=admin" class="nav-link">📊 Dashboard</a>
                        <a href="index.php?page=admin/users" class="nav-link">👥 Users</a>
                        <a href="index.php?page=admin/quotes" class="nav-link">💬 Quotes</a>
                    <?php else: ?>
                        <a href="index.php?page=dashboard" class="nav-link">🏠 Dashboard</a>
                        <a href="index.php?page=mood/history" class="nav-link">📋 History</a>
                    <?php endif; ?>
                </div>
                <div class="nav-right">
                    <button class="theme-toggle" id="themeToggle" title="Toggle theme">
                        <span class="theme-icon">🌙</span>
                    </button>
                    <div class="nav-user">
                        <span class="nav-username"><?= e(currentUsername() ?? '') ?></span>
                        <a href="index.php?page=logout" class="nav-link logout-link">Logout</a>
                    </div>
                    <button class="nav-hamburger" id="navHamburger" aria-label="Menu">
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <!-- Flash Messages -->
    <?php if ($flash): ?>
        <div class="flash-message flash-<?= e($flash['type']) ?>" id="flashMessage">
            <span><?= e($flash['message']) ?></span>
            <button class="flash-close" onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main-content <?= isLoggedIn() ? 'has-nav' : '' ?>">