<?php
/**
 * =========================================================
 * FILE: logout.php
 * PURPOSE: Destroys the admin session and redirects to login.
 *
 * This is a "processing" page — it never displays content.
 * It immediately:
 *   1. Starts session (to access session data)
 *   2. Unsets all session variables
 *   3. Destroys the session cookie
 *   4. Redirects to login page
 * =========================================================
 */

// Must start session before unsetting it
if (session_status() === PHP_SESSION_NONE) session_start();

// Unset all session variables
session_unset();

// Destroy the session on the server
session_destroy();

// Also clear the session cookie from the browser
// (prevents browser caching of session data)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,           // Expire in the past = delete
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Redirect to login page with a logout confirmation message
header("Location: /srms/login.php?msg=loggedout");
exit();
