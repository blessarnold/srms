<?php
/**
 * =========================================================
 * FILE: includes/header.php
 * PURPOSE: Reusable HTML header and navigation bar.
 *          Included at the top of every page AFTER auth.php.
 *
 * VARIABLES EXPECTED (set before including this file):
 *   $pageTitle  — The <title> and <h1> shown on the page
 *
 * EXAMPLE USAGE:
 *   $pageTitle = "View Students";
 *   require_once 'includes/header.php';
 * =========================================================
 */

// Detect active page for nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Determine if admin is logged in (for conditional nav items)
if (session_status() === PHP_SESSION_NONE) session_start();
$isLoggedIn  = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$adminName   = $_SESSION['admin_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Dynamic page title -->
    <title><?= htmlspecialchars($pageTitle ?? 'SRMS') ?> — Student Record Management System</title>

    <!-- Google Fonts: Professional academic look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=IBM+Plex+Sans:wght@300;400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/srms/css/style.css">

    <!-- Inline critical CSS for nav (avoids FOUC) -->
    <style>
        /* Hamburger menu toggle (mobile) */
        #nav-toggle { display: none; }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════════════════════════
     SITE HEADER & NAVIGATION
     The nav is responsive — on mobile, links collapse
     behind a hamburger menu toggled by JavaScript.
     ═══════════════════════════════════════════════════════ -->

<header class="site-header">
    <div class="container header-inner">

        <!-- Logo / Branding -->
        <div class="brand">
            <span class="brand-icon">🎓</span>
            <div class="brand-text">
                <span class="brand-name">SRMS</span>
                <span class="brand-tagline">Student Record Management</span>
            </div>
        </div>

        <!-- Hamburger button (mobile only) -->
        <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>

        <!-- Main Navigation -->
        <nav class="main-nav" id="main-nav">
            <ul class="nav-list">

                <!-- Home is visible to all -->
                <li>
                    <a href="/srms/index.php"
                       class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                        Home
                    </a>
                </li>

                <!-- Admin-only nav items -->
                <?php if ($isLoggedIn): ?>

                <li>
                    <a href="/srms/dashboard.php"
                       class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="/srms/view_students.php"
                       class="<?= $currentPage === 'view_students.php' ? 'active' : '' ?>">
                        Students
                    </a>
                </li>

                <li>
                    <a href="/srms/add_student.php"
                       class="<?= $currentPage === 'add_student.php' ? 'active' : '' ?>">
                        + Register
                    </a>
                </li>

                <!-- Admin info + logout -->
                <li class="nav-admin-info">
                    <span class="admin-badge">👤 <?= htmlspecialchars($adminName) ?></span>
                </li>
                <li>
                    <a href="/srms/logout.php" class="btn-logout">Logout</a>
                </li>

                <?php else: ?>

                <!-- Show login if not authenticated -->
                <li>
                    <a href="/srms/login.php"
                       class="btn-login <?= $currentPage === 'login.php' ? 'active' : '' ?>">
                        Admin Login
                    </a>
                </li>

                <?php endif; ?>
            </ul>
        </nav>

    </div>
</header>

<!-- ═══════════════════════════════════════════════════════
     PAGE CONTENT WRAPPER
     All page-specific content goes inside this div.
     footer.php closes it with </div>.
     ═══════════════════════════════════════════════════════ -->
<main class="page-main">
    <div class="container">

        <?php if (!empty($pageTitle) && $currentPage !== 'index.php'): ?>
        <!-- Page heading (shown on all inner pages except homepage) -->
        <div class="page-header">
            <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
        </div>
        <?php endif; ?>
