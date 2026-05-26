<?php
/**
 * =========================================================
 * FILE: includes/auth.php
 * PURPOSE: Session-based authentication guard.
 *          Include this at the TOP of every page that
 *          should only be accessible by a logged-in admin.
 *
 * HOW TO USE:
 *   require_once 'includes/auth.php';   ← Put this at line 1
 *   (before any HTML output)
 *
 * HOW IT WORKS:
 *   1. Starts the session if not already started
 *   2. Checks if 'admin_logged_in' session variable is set
 *   3. If not logged in → redirect to login.php
 *   4. If session has expired (>30 min) → logout and redirect
 * =========================================================
 */

// Start session (safe to call even if already started)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ─── SESSION TIMEOUT: 30 MINUTES ──────────────────────────────
// If user is logged in, check if session has been idle >30 min
$SESSION_TIMEOUT = 1800; // 30 minutes in seconds

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (isset($_SESSION['last_activity'])) {
        $elapsed = time() - $_SESSION['last_activity'];
        if ($elapsed > $SESSION_TIMEOUT) {
            // Session expired — destroy and redirect
            session_unset();
            session_destroy();
            header("Location: /srms/login.php?reason=timeout");
            exit();
        }
    }
    // Refresh last activity timestamp
    $_SESSION['last_activity'] = time();
} else {
    // Not logged in — redirect to login page
    // $_SERVER['PHP_SELF'] captures the current page so we can
    // redirect back after successful login (optional enhancement)
    header("Location: /srms/login.php");
    exit();
}
