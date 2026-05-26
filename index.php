<?php
/**
 * =========================================================
 * FILE: index.php
 * PURPOSE: Public-facing homepage / landing page.
 *          No authentication required to view this page.
 *          Shows system introduction and a login CTA.
 * =========================================================
 */

// Start session (needed to check login state for nav)
if (session_status() === PHP_SESSION_NONE) session_start();

// ─── Check if already logged in → redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: /srms/dashboard.php");
    exit();
}

// Page title used in header.php
$pageTitle = "Home";

// Include the reusable header (HTML <head> + navigation)
require_once 'includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════
     HERO SECTION
     The main landing section with headline and CTA.
     ═══════════════════════════════════════════════════════ -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">Academic Management System</div>
        <h1 class="hero-title">
            Student Record<br>
            <em>Management System</em>
        </h1>
        <p class="hero-subtitle">
            A secure, efficient platform for managing academic records.
            Built on PHP and XML — demonstrating modern web application
            principles without a relational database.
        </p>
        <div class="hero-actions">
            <a href="/srms/login.php" class="btn btn-primary btn-lg">
                🔐 Admin Login
            </a>
            <a href="#features" class="btn btn-outline btn-lg">
                Learn More ↓
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <!-- Decorative stat cards (static, illustrative) -->
        <div class="stat-float stat-1">
            <span class="stat-num">∞</span>
            <span class="stat-lbl">Records</span>
        </div>
        <div class="stat-float stat-2">
            <span class="stat-num">XML</span>
            <span class="stat-lbl">Data Store</span>
        </div>
        <div class="stat-float stat-3">
            <span class="stat-num">PHP</span>
            <span class="stat-lbl">Backend</span>
        </div>
        <div class="hero-badge-large">
            <span>🎓</span>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     FEATURES SECTION
     ═══════════════════════════════════════════════════════ -->
<section class="features" id="features">
    <div class="section-header">
        <p class="section-label">System Capabilities</p>
        <h2 class="section-title">Everything You Need</h2>
        <p class="section-sub">
            A complete record management solution powered by pure PHP and XML
            — no database server required.
        </p>
    </div>

    <div class="features-grid">

        <div class="feature-card">
            <div class="feature-icon">👤</div>
            <h3>Student Registration</h3>
            <p>Register new students with full validation — name, course, year,
               GPA, contact details, and more stored securely in structured XML.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📋</div>
            <h3>Record Management</h3>
            <p>View, edit, and delete student records with a clean tabular
               interface. Full CRUD operations on XML data via PHP's DOMDocument.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3>Smart Search</h3>
            <p>Search students by name, student ID, or enrolled course.
               Real-time filtering highlights matching records instantly.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Admin Dashboard</h3>
            <p>Live statistics: total enrollment, active/inactive breakdown,
               course distribution, average GPA, and year-of-study spread.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔐</div>
            <h3>Secure Login</h3>
            <p>Session-based authentication with SHA256 password hashing,
               30-minute timeout, and route protection on all admin pages.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📱</div>
            <h3>Responsive Design</h3>
            <p>Fully responsive layout that adapts to desktop, tablet, and
               mobile screens — no JavaScript framework required.</p>
        </div>

    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     TECHNOLOGY STACK SECTION
     ═══════════════════════════════════════════════════════ -->
<section class="tech-stack">
    <div class="section-header">
        <p class="section-label">Built With</p>
        <h2 class="section-title">Technology Stack</h2>
    </div>

    <div class="tech-grid">
        <div class="tech-item">
            <div class="tech-logo php">PHP</div>
            <h4>PHP 8.x</h4>
            <p>Server-side logic, form processing, session management, XML manipulation</p>
        </div>
        <div class="tech-item">
            <div class="tech-logo xml">XML</div>
            <h4>XML (Data Store)</h4>
            <p>Structured data storage using DOMDocument — no MySQL required</p>
        </div>
        <div class="tech-item">
            <div class="tech-logo html">HTML5</div>
            <h4>HTML5 / CSS3</h4>
            <p>Semantic markup, responsive layout, custom properties, Flexbox & Grid</p>
        </div>
        <div class="tech-item">
            <div class="tech-logo js">JS</div>
            <h4>JavaScript</h4>
            <p>Client-side form validation, search filtering, UI interactions</p>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     CTA SECTION
     ═══════════════════════════════════════════════════════ -->
<section class="cta-section">
    <div class="cta-inner">
        <h2>Ready to manage student records?</h2>
        <p>Log in as administrator to access the full system.</p>
        <div class="cta-credentials">
            <span class="cred-item">👤 Username: <code>admin</code></span>
            <span class="cred-item">🔑 Password: <code>admin123</code></span>
        </div>
        <a href="/srms/login.php" class="btn btn-primary btn-lg">
            Enter System →
        </a>
    </div>
</section>

<?php
// Close page with reusable footer (also loads script.js)
require_once 'includes/footer.php';
?>
