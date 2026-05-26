<?php
/**
 * =========================================================
 * FILE: dashboard.php
 * PURPOSE: Admin dashboard showing system statistics.
 *          Protected — requires active admin session.
 *
 * DATA SHOWN:
 * - Total students
 * - Active, Inactive, Graduated counts
 * - Students per course (top 5)
 * - Average GPA
 * - Year-of-study distribution
 * - Recent registrations (last 5)
 * =========================================================
 */

// ─── Authentication check (must be first) ─────────────────────
require_once 'includes/auth.php';

// ─── Load XML data functions ───────────────────────────────────
require_once 'includes/xml_functions.php';

// ─── Fetch statistics and recent students ─────────────────────
$stats   = getStats();
$all     = getAllStudents();

// Get the 5 most recently registered students
// (last 5 in XML = most recent if appended in order)
$recent  = array_slice(array_reverse($all), 0, 5);

// Page title
$pageTitle = "Dashboard";
require_once 'includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════
     DASHBOARD GREETING
     ═══════════════════════════════════════════════════════ -->
<div class="dashboard-greeting">
    <div>
        <h2>Good <?= getGreeting() ?>, <?= htmlspecialchars($_SESSION['admin_name']) ?> 👋</h2>
        <p>Here's an overview of the student registry — <?= date('l, d F Y') ?></p>
    </div>
    <a href="/srms/add_student.php" class="btn btn-primary">+ Register Student</a>
</div>

<!-- ═══════════════════════════════════════════════════════
     TOP STAT CARDS
     ═══════════════════════════════════════════════════════ -->
<div class="stat-cards">

    <div class="stat-card stat-total">
        <div class="stat-icon">📚</div>
        <div class="stat-body">
            <span class="stat-value"><?= $stats['total'] ?></span>
            <span class="stat-label">Total Students</span>
        </div>
    </div>

    <div class="stat-card stat-active">
        <div class="stat-icon">✅</div>
        <div class="stat-body">
            <span class="stat-value"><?= $stats['active'] ?></span>
            <span class="stat-label">Active</span>
        </div>
    </div>

    <div class="stat-card stat-inactive">
        <div class="stat-icon">⏸️</div>
        <div class="stat-body">
            <span class="stat-value"><?= $stats['inactive'] ?></span>
            <span class="stat-label">Inactive</span>
        </div>
    </div>

    <div class="stat-card stat-gpa">
        <div class="stat-icon">🏆</div>
        <div class="stat-body">
            <span class="stat-value"><?= $stats['avg_gpa'] ?></span>
            <span class="stat-label">Average GPA</span>
        </div>
    </div>

</div>

<!-- ═══════════════════════════════════════════════════════
     SECOND ROW: Course distribution + Year distribution
     ═══════════════════════════════════════════════════════ -->
<div class="dashboard-grid">

    <!-- COURSE DISTRIBUTION -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>📖 Enrollment by Course</h3>
            <a href="/srms/view_students.php" class="card-link">View all →</a>
        </div>
        <div class="card-body">
            <?php if (empty($stats['courses'])): ?>
                <p class="no-data">No course data available.</p>
            <?php else: ?>
                <?php foreach ($stats['courses'] as $course => $count): ?>
                <?php $pct = $stats['total'] > 0 ? round(($count / $stats['total']) * 100) : 0; ?>
                <div class="bar-row">
                    <span class="bar-label"><?= htmlspecialchars($course) ?></span>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: <?= $pct ?>%"></div>
                    </div>
                    <span class="bar-count"><?= $count ?></span>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- YEAR DISTRIBUTION -->
    <div class="dashboard-card">
        <div class="card-header">
            <h3>📅 Students by Year of Study</h3>
        </div>
        <div class="card-body">
            <?php for ($y = 1; $y <= 4; $y++): ?>
            <?php $cnt = $stats['by_year'][$y]; ?>
            <?php $pct = $stats['total'] > 0 ? round(($cnt / $stats['total']) * 100) : 0; ?>
            <div class="bar-row">
                <span class="bar-label">Year <?= $y ?></span>
                <div class="bar-track">
                    <div class="bar-fill bar-year" style="width: <?= $pct ?>%"></div>
                </div>
                <span class="bar-count"><?= $cnt ?></span>
            </div>
            <?php endfor; ?>

            <!-- Status summary -->
            <div class="status-summary">
                <span class="status-pill active">Active: <?= $stats['active'] ?></span>
                <span class="status-pill inactive">Inactive: <?= $stats['inactive'] ?></span>
                <span class="status-pill graduated">Graduated: <?= $stats['graduated'] ?></span>
            </div>
        </div>
    </div>

</div>

<!-- ═══════════════════════════════════════════════════════
     RECENT REGISTRATIONS TABLE
     ═══════════════════════════════════════════════════════ -->
<div class="dashboard-card full-width">
    <div class="card-header">
        <h3>🕐 Recent Registrations</h3>
        <a href="/srms/view_students.php" class="card-link">View all students →</a>
    </div>
    <div class="card-body">
        <?php if (empty($recent)): ?>
            <div class="empty-state">
                <p>No students registered yet.</p>
                <a href="/srms/add_student.php" class="btn btn-primary">Register First Student</a>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>GPA</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $s): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($s['id']) ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($s['firstname'] . ' ' . $s['lastname']) ?></strong>
                        </td>
                        <td><?= htmlspecialchars($s['course']) ?></td>
                        <td>Year <?= htmlspecialchars($s['year']) ?></td>
                        <td>
                            <span class="gpa-badge <?= getGPAClass($s['gpa']) ?>">
                                <?= htmlspecialchars($s['gpa']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-pill <?= strtolower($s['status']) ?>">
                                <?= htmlspecialchars($s['status']) ?>
                            </span>
                        </td>
                        <td class="mono"><?= htmlspecialchars(substr($s['registered_at'], 0, 10)) ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="/srms/edit_student.php?id=<?= urlencode($s['id']) ?>"
                                   class="btn-sm btn-edit">Edit</a>
                                <a href="/srms/delete_student.php?id=<?= urlencode($s['id']) ?>"
                                   class="btn-sm btn-delete"
                                   onclick="return confirmDelete('<?= htmlspecialchars($s['firstname']) ?>')">
                                   Del
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     QUICK ACTIONS BAR
     ═══════════════════════════════════════════════════════ -->
<div class="quick-actions">
    <h3>Quick Actions</h3>
    <div class="quick-btns">
        <a href="/srms/add_student.php"     class="btn btn-primary">➕ Add Student</a>
        <a href="/srms/view_students.php"   class="btn btn-outline">📋 View All</a>
        <a href="/srms/view_students.php?search=" class="btn btn-outline">🔍 Search</a>
        <a href="/srms/logout.php"          class="btn btn-ghost">🚪 Logout</a>
    </div>
</div>

<?php
// ─── Helper functions (specific to dashboard display) ─────────

/**
 * Returns a time-appropriate greeting based on server hour.
 */
function getGreeting() {
    $hour = (int)date('H');
    if ($hour < 12) return "Morning";
    if ($hour < 17) return "Afternoon";
    return "Evening";
}

/**
 * Returns a CSS class based on GPA value for color coding.
 */
function getGPAClass($gpa) {
    $gpa = (float)$gpa;
    if ($gpa >= 3.5) return 'gpa-high';
    if ($gpa >= 2.5) return 'gpa-mid';
    return 'gpa-low';
}

require_once 'includes/footer.php';
?>
