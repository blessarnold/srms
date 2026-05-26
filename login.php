<?php

// Start session before any output
if (session_status() === PHP_SESSION_NONE) session_start();

// ─── Redirect if already logged in ────────────────────────────
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: /srms/dashboard.php");
    exit();
}

// ─── Admin Credentials (hardcoded for academic use) ───────────
// To change password: use sha256() of your desired password
$ADMIN_USERNAME = "admin";
$ADMIN_PASSWORD_HASH = hash('sha256', 'admin123'); // = 240be518...

// ─── Login Form Processing ────────────────────────────────────
$error   = "";    // Error message to display on the form
$timeout = isset($_GET['reason']) && $_GET['reason'] === 'timeout';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs — never trust raw POST data
    $username = trim(strip_tags($_POST['username'] ?? ''));
    $password = trim(strip_tags($_POST['password'] ?? ''));

    // Basic presence check
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } elseif ($username !== $ADMIN_USERNAME) {
        // Username mismatch — give a vague error (security best practice:
        // don't tell attacker whether username OR password is wrong)
        $error = "Invalid credentials. Please try again.";
    } elseif (hash('sha256', $password) !== $ADMIN_PASSWORD_HASH) {
        // Password hash mismatch
        $error = "Invalid credentials. Please try again.";
    } else {
        // ✅ Authentication successful
        // Regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);

        // Set session variables
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name']      = ucfirst($username);
        $_SESSION['last_activity']   = time();
        $_SESSION['login_time']      = date('Y-m-d H:i:s');

        // Redirect to dashboard
        header("Location: /srms/dashboard.php");
        exit();
    }
}

// Page variables for header.php
$pageTitle = "Admin Login";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SRMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=IBM+Plex+Sans:wght@300;400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/srms/css/style.css">
</head>

<body class="login-body">

    <!-- ═══════════════════════════════════════════════════════
     LOGIN PAGE — Standalone layout (no nav header)
     ═══════════════════════════════════════════════════════ -->

    <div class="login-page">

        <!-- Left decorative panel -->
        <div class="login-panel-left">
            <div class="login-brand">
                <span class="login-brand-icon">🎓</span>
                <h1>SRMS</h1>
                <p>Student Record Management System</p>
            </div>
            <div class="login-decorative">
                <div class="deco-card">
                    <span class="deco-num">∞</span>
                    <span>Student Records</span>
                </div>
                <div class="deco-card">
                    <span class="deco-num">XML</span>
                    <span>Structured Data</span>
                </div>
                <div class="deco-card">
                    <span class="deco-num">PHP</span>
                    <span>Powered Backend</span>
                </div>
            </div>
            <p class="login-tagline">
                "Organized records, empowered academics."
            </p>
        </div>

        <!-- Right: Login form -->
        <div class="login-panel-right">
            <div class="login-form-wrap">

                <div class="login-form-header">
                    <h2>Welcome Back</h2>
                    <p>Sign in to access the admin portal</p>
                </div>

                <!-- Session timeout notice -->
                <?php if ($timeout): ?>
                    <div class="alert alert-warning">
                        ⚠️ Your session expired after 30 minutes of inactivity.
                        Please log in again.
                    </div>
                <?php endif; ?>

                <!-- Login error message -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        ❌ <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- LOGIN FORM
                 method="post"  → sends data in request body (not URL)
                 action=""      → submits to this same page
            -->
                <form method="post" action="" id="login-form" novalidate>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-input"
                            placeholder="Enter your username"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            autocomplete="username"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-with-icon">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required>
                            <!-- Toggle password visibility button -->
                            <button type="button" class="toggle-password"
                                onclick="togglePassword('password', this)"
                                aria-label="Toggle password visibility">
                                👁
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        Sign In →
                    </button>

                </form>

                <!-- Default credentials hint (remove in production!) -->
                <div class="login-hint">
                    <p>🛠️ <strong>Demo credentials:</strong>
                        Username: <code>admin</code> |
                        Password: <code>admin123</code>
                    </p>
                </div>

                <div class="login-back">
                    <a href="/srms/index.php">← Back to Homepage</a>
                </div>

            </div>
        </div>

    </div>

    <script src="/srms/js/script.js"></script>
</body>

</html>