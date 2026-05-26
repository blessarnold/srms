<?php
require_once 'includes/auth.php';
require_once 'includes/xml_functions.php';

// ─── Handle search query ───────────────────────────────────────
$searchTerm = trim(strip_tags($_GET['search'] ?? ''));
$students   = !empty($searchTerm)
    ? searchStudents($searchTerm)
    : getAllStudents();

// ─── Flash messages from redirects (PRG pattern) ──────────────
$flashMsg = '';
$msgType  = 'success';

if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'added':
            $flashMsg = "✅ Student registered successfully!";
            break;
        case 'updated':
            $flashMsg = "✅ Student record updated successfully!";
            break;
        case 'deleted':
            $flashMsg = "🗑️ Student record deleted successfully.";
            $msgType  = 'info';
            break;
        case 'notfound':
            $flashMsg = "❌ Student not found.";
            $msgType  = 'error';
            break;
    }
}

$pageTitle = "Student Records";
require_once 'includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════
     FLASH MESSAGE
     ═══════════════════════════════════════════════════════ -->
<?php if (!empty($flashMsg)): ?>
    <div class="alert alert-<?= $msgType ?>">
        <?= htmlspecialchars($flashMsg) ?>
    </div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════
     SEARCH BAR + ACTION BUTTONS
     ═══════════════════════════════════════════════════════ -->
<div class="list-toolbar">

    <!-- Search Form: GET method so search term appears in URL -->
    <form method="get" action="" class="search-form" id="search-form">
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input
                type="text"
                name="search"
                id="search-input"
                class="search-input"
                placeholder="Search by name, ID, or course..."
                value="<?= htmlspecialchars($searchTerm) ?>"
                autocomplete="off">
            <?php if (!empty($searchTerm)): ?>
                <a href="/srms/view_students.php" class="search-clear" title="Clear search">✕</a>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <a href="/srms/add_student.php" class="btn btn-primary">+ Register Student</a>
</div>

<!-- ═══════════════════════════════════════════════════════
     RESULTS SUMMARY
     ═══════════════════════════════════════════════════════ -->
<div class="results-summary">
    <?php if (!empty($searchTerm)): ?>
        <p>
            <strong><?= count($students) ?></strong> result(s) for
            "<em><?= htmlspecialchars($searchTerm) ?></em>"
            — <a href="/srms/view_students.php">Clear search</a>
        </p>
    <?php else: ?>
        <p>Showing <strong><?= count($students) ?></strong> student(s) total</p>
    <?php endif; ?>
</div>

<!-- ═══════════════════════════════════════════════════════
     STUDENT TABLE
     ═══════════════════════════════════════════════════════ -->
<?php if (empty($students)): ?>

    <div class="empty-state">
        <div class="empty-icon">📭</div>
        <?php if (!empty($searchTerm)): ?>
            <h3>No students matched "<?= htmlspecialchars($searchTerm) ?>"</h3>
            <p>Try a different name, ID, or course keyword.</p>
            <a href="/srms/view_students.php" class="btn btn-outline">View All Students</a>
        <?php else: ?>
            <h3>No students registered yet</h3>
            <p>Get started by registering the first student.</p>
            <a href="/srms/add_student.php" class="btn btn-primary">+ Register Student</a>
        <?php endif; ?>
    </div>

<?php else: ?>

    <div class="table-wrap">
        <!--
        The table uses class "data-table" for styling.
        JavaScript in script.js enables live client-side filtering
        on this table when the user types in the search box.
    -->
        <table class="data-table" id="students-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Year</th>
                    <th>GPA</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($students as $s): ?>
                    <tr>
                        <!-- Student ID: monospace for alignment -->
                        <td><code><?= htmlspecialchars($s['id']) ?></code></td>

                        <!-- Full name: linked to edit page -->
                        <td>
                            <a href="/srms/edit_student.php?id=<?= urlencode($s['id']) ?>"
                                class="student-name-link">
                                <?= htmlspecialchars($s['firstname'] . ' ' . $s['lastname']) ?>
                            </a>
                        </td>

                        <td class="email-cell">
                            <a href="mailto:<?= htmlspecialchars($s['email']) ?>">
                                <?= htmlspecialchars($s['email']) ?>
                            </a>
                        </td>

                        <td><?= htmlspecialchars($s['course']) ?></td>

                        <td>
                            <span class="year-badge">Y<?= htmlspecialchars($s['year']) ?></span>
                        </td>

                        <!-- GPA: color-coded with CSS class -->
                        <td>
                            <span class="gpa-badge <?= getGPAColorClass((float)$s['gpa']) ?>">
                                <?= htmlspecialchars($s['gpa']) ?>
                            </span>
                        </td>

                        <td><?= htmlspecialchars($s['gender']) ?></td>

                        <!-- Status: pill with color -->
                        <td>
                            <span class="status-pill <?= strtolower(htmlspecialchars($s['status'])) ?>">
                                <?= htmlspecialchars($s['status']) ?>
                            </span>
                        </td>

                        <!-- Registered date: truncate to date only -->
                        <td class="mono small">
                            <?= htmlspecialchars(substr($s['registered_at'], 0, 10)) ?>
                        </td>

                        <!-- Action buttons -->
                        <td>
                            <div class="action-btns">
                                <a href="/srms/edit_student.php?id=<?= urlencode($s['id']) ?>"
                                    class="btn-sm btn-edit"
                                    title="Edit this student">
                                    ✏️ Edit
                                </a>
                                <a href="/srms/delete_student.php?id=<?= urlencode($s['id']) ?>"
                                    class="btn-sm btn-delete"
                                    title="Delete this student"
                                    onclick="return confirmDelete('<?= htmlspecialchars(addslashes($s['firstname'])) ?>')">
                                    🗑️ Del
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <!-- Record count footer -->
    <div class="table-footer">
        <span>Total records: <strong><?= count($students) ?></strong></span>
    </div>

<?php endif; ?>

<?php
/**
 * Returns a CSS class name based on GPA value.
 * Used for color-coded GPA badges in the table.
 */
function getGPAColorClass($gpa)
{
    if ($gpa >= 3.5) return 'gpa-high';    // Green — Distinction
    if ($gpa >= 2.5) return 'gpa-mid';     // Amber — Pass
    return 'gpa-low';                       // Red — Below pass
}

require_once 'includes/footer.php';
?>