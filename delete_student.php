<?php
require_once 'includes/auth.php';
require_once 'includes/xml_functions.php';

// Get student ID from GET or POST
$studentId = sanitize($_GET['id'] ?? $_POST['id'] ?? '');

if (empty($studentId)) {
    header("Location: /srms/view_students.php?msg=notfound");
    exit();
}

// Load student to confirm existence and show their name
$student = getStudentById($studentId);

if ($student === null) {
    header("Location: /srms/view_students.php?msg=notfound");
    exit();
}

// ─── Handle confirmed deletion (POST only) ─────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $result = deleteStudent($studentId);

    if ($result) {
        header("Location: /srms/view_students.php?msg=deleted");
    } else {
        header("Location: /srms/view_students.php?msg=notfound");
    }
    exit();
}

// ─── Show confirmation page (GET) ─────────────────────────────
$pageTitle = "Delete Student";
require_once 'includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════
     DELETE CONFIRMATION PAGE
     ═══════════════════════════════════════════════════════ -->
<div class="delete-confirm-wrap">

    <div class="delete-confirm-box">

        <!-- Warning icon and heading -->
        <div class="delete-warning-icon">⚠️</div>
        <h2 class="delete-title">Confirm Deletion</h2>
        <p class="delete-subtitle">
            This action is <strong>permanent</strong> and cannot be undone.
            The following student record will be permanently removed from the system.
        </p>

        <!-- Student summary card -->
        <div class="delete-student-card">
            <table class="delete-info-table">
                <tr>
                    <th>Student ID</th>
                    <td><code><?= htmlspecialchars($student['id']) ?></code></td>
                </tr>
                <tr>
                    <th>Full Name</th>
                    <td><?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($student['email']) ?></td>
                </tr>
                <tr>
                    <th>Course</th>
                    <td><?= htmlspecialchars($student['course']) ?></td>
                </tr>
                <tr>
                    <th>Year</th>
                    <td>Year <?= htmlspecialchars($student['year']) ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="status-pill <?= strtolower($student['status']) ?>">
                            <?= htmlspecialchars($student['status']) ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Registered</th>
                    <td><?= htmlspecialchars($student['registered_at']) ?></td>
                </tr>
            </table>
        </div>

        <!-- Confirmation and cancel buttons -->
        <div class="delete-actions">

            <!--
                POST form with hidden id field.
                The 'confirm_delete' field tells PHP this is a confirmed deletion.
                We use POST (not GET) for destructive actions — security best practice.
            -->
            <form method="post" action="">
                <input type="hidden" name="id" value="<?= htmlspecialchars($studentId) ?>">
                <input type="hidden" name="confirm_delete" value="1">
                <button type="submit" class="btn btn-danger btn-lg">
                    🗑️ Yes, Delete Permanently
                </button>
            </form>

            <a href="/srms/view_students.php" class="btn btn-outline btn-lg">
                ✕ Cancel — Keep Record
            </a>

            <a href="/srms/edit_student.php?id=<?= urlencode($studentId) ?>"
                class="btn btn-ghost">
                ✏️ Edit Instead
            </a>

        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>