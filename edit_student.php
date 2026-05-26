<?php
/**
 * =========================================================
 * FILE: edit_student.php
 * PURPOSE: Load existing student data and allow editing.
 *
 * PAGE LIFECYCLE:
 * 1. GET ?id=STU001 → load student data → pre-fill form
 * 2. POST           → validate → updateStudent() → redirect
 *
 * KEY DIFFERENCE FROM add_student.php:
 * - The student ID field is READ-ONLY (cannot be changed)
 * - Validation uses $isEdit=true to skip uniqueness check
 * =========================================================
 */

require_once 'includes/auth.php';
require_once 'includes/xml_functions.php';

// ─── Get student ID from URL ───────────────────────────────────
$studentId = sanitize($_GET['id'] ?? $_POST['original_id'] ?? '');

if (empty($studentId)) {
    header("Location: /srms/view_students.php?msg=notfound");
    exit();
}

// ─── Load existing student data ────────────────────────────────
$student = getStudentById($studentId);

if ($student === null) {
    header("Location: /srms/view_students.php?msg=notfound");
    exit();
}

$errors = [];
$data   = $student; // Start with existing data

// ─── Handle form submission ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect updated fields (ID is read-only — use original)
    $data = [
        'id'        => $studentId, // Protected — not editable
        'firstname' => sanitize($_POST['firstname'] ?? ''),
        'lastname'  => sanitize($_POST['lastname']  ?? ''),
        'email'     => sanitize($_POST['email']     ?? ''),
        'phone'     => sanitize($_POST['phone']     ?? ''),
        'course'    => sanitize($_POST['course']    ?? ''),
        'year'      => sanitize($_POST['year']      ?? ''),
        'gpa'       => sanitize($_POST['gpa']       ?? ''),
        'gender'    => sanitize($_POST['gender']    ?? ''),
        'dob'       => sanitize($_POST['dob']       ?? ''),
        'address'   => sanitize($_POST['address']   ?? ''),
        'status'    => sanitize($_POST['status']    ?? ''),
    ];

    // Validate with $isEdit=true to skip ID uniqueness check
    $errors = validateStudentData($data, true);

    if (empty($errors)) {
        $result = updateStudent($studentId, $data);

        if ($result) {
            header("Location: /srms/view_students.php?msg=updated");
            exit();
        } else {
            $errors[] = "Failed to update record. Please check file permissions.";
        }
    }
}

// ─── Available options (same as add_student.php) ──────────────
$courses = [
    "Computer Science", "Software Engineering",
    "Information Technology", "Data Science",
    "Cybersecurity", "Computer Engineering",
    "Artificial Intelligence", "Business Information Systems",
];

$pageTitle = "Edit Student: " . htmlspecialchars($student['firstname'] . ' ' . $student['lastname']);
require_once 'includes/header.php';
?>

<!-- Back link -->
<div class="back-link">
    <a href="/srms/view_students.php">← Back to Student List</a>
</div>

<!-- ═══════════════════════════════════════════════════════
     STUDENT IDENTITY CARD (read-only summary at top)
     ═══════════════════════════════════════════════════════ -->
<div class="student-id-card">
    <div class="id-card-icon">👤</div>
    <div class="id-card-info">
        <strong><?= htmlspecialchars($student['firstname'] . ' ' . $student['lastname']) ?></strong>
        <span>ID: <code><?= htmlspecialchars($studentId) ?></code></span>
        <span>Registered: <?= htmlspecialchars(substr($student['registered_at'], 0, 10)) ?></span>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     VALIDATION ERRORS
     ═══════════════════════════════════════════════════════ -->
<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <strong>⚠️ Please fix these errors:</strong>
    <ul>
        <?php foreach ($errors as $err): ?>
        <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════
     EDIT FORM
     ═══════════════════════════════════════════════════════ -->
<div class="form-page">
    <form method="post" action="" id="student-form" novalidate class="student-form">

        <!-- Hidden field carries the original ID through POST -->
        <input type="hidden" name="original_id" value="<?= htmlspecialchars($studentId) ?>">

        <!-- ─── ROW 1: ID (read-only) + Status ─────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label class="form-label">Student ID (Read-only)</label>
                <input type="text"
                       class="form-input readonly"
                       value="<?= htmlspecialchars($studentId) ?>"
                       readonly
                       title="Student ID cannot be changed after registration">
                <span class="form-hint">⚠️ ID cannot be edited once registered</span>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">
                    Status <span class="required-mark">*</span>
                </label>
                <select id="status" name="status" class="form-input" required>
                    <?php foreach (['Active', 'Inactive', 'Graduated'] as $opt): ?>
                    <option value="<?= $opt ?>"
                        <?= ($data['status'] === $opt) ? 'selected' : '' ?>>
                        <?= $opt ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <!-- ─── ROW 2: Names ─────────────────────────────────── -->
        <div class="form-row">
            <div class="form-group">
                <label for="firstname" class="form-label">First Name <span class="required-mark">*</span></label>
                <input type="text" id="firstname" name="firstname" class="form-input"
                       value="<?= htmlspecialchars($data['firstname']) ?>" required>
            </div>
            <div class="form-group">
                <label for="lastname" class="form-label">Last Name <span class="required-mark">*</span></label>
                <input type="text" id="lastname" name="lastname" class="form-input"
                       value="<?= htmlspecialchars($data['lastname']) ?>" required>
            </div>
        </div>

        <!-- ─── ROW 3: Contact ───────────────────────────────── -->
        <div class="form-row">
            <div class="form-group">
                <label for="email" class="form-label">Email <span class="required-mark">*</span></label>
                <input type="email" id="email" name="email" class="form-input"
                       value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone" class="form-label">Phone <span class="required-mark">*</span></label>
                <input type="tel" id="phone" name="phone" class="form-input"
                       value="<?= htmlspecialchars($data['phone']) ?>" required>
            </div>
        </div>

        <!-- ─── ROW 4: Academic ──────────────────────────────── -->
        <div class="form-row">
            <div class="form-group">
                <label for="course" class="form-label">Course <span class="required-mark">*</span></label>
                <select id="course" name="course" class="form-input" required>
                    <?php foreach ($courses as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>"
                        <?= ($data['course'] === $c) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="year" class="form-label">Year <span class="required-mark">*</span></label>
                <select id="year" name="year" class="form-input" required>
                    <?php for ($y = 1; $y <= 4; $y++): ?>
                    <option value="<?= $y ?>" <?= ($data['year'] == $y) ? 'selected' : '' ?>>
                        Year <?= $y ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <!-- ─── ROW 5: GPA + Gender ─────────────────────────── -->
        <div class="form-row">
            <div class="form-group">
                <label for="gpa" class="form-label">GPA <span class="required-mark">*</span></label>
                <input type="number" id="gpa" name="gpa" class="form-input"
                       value="<?= htmlspecialchars($data['gpa']) ?>"
                       min="0" max="4" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="gender" class="form-label">Gender <span class="required-mark">*</span></label>
                <select id="gender" name="gender" class="form-input" required>
                    <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                    <option value="<?= $g ?>" <?= ($data['gender'] === $g) ? 'selected' : '' ?>>
                        <?= $g ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- ─── ROW 6: DOB + Address ─────────────────────────── -->
        <div class="form-row">
            <div class="form-group">
                <label for="dob" class="form-label">Date of Birth <span class="required-mark">*</span></label>
                <input type="date" id="dob" name="dob" class="form-input"
                       value="<?= htmlspecialchars($data['dob']) ?>"
                       max="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label for="address" class="form-label">Address</label>
                <input type="text" id="address" name="address" class="form-input"
                       value="<?= htmlspecialchars($data['address']) ?>">
            </div>
        </div>

        <!-- ─── ACTIONS ──────────────────────────────────────── -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                💾 Save Changes
            </button>
            <a href="/srms/view_students.php" class="btn btn-outline btn-lg">
                Cancel
            </a>
            <a href="/srms/delete_student.php?id=<?= urlencode($studentId) ?>"
               class="btn btn-danger"
               onclick="return confirmDelete('<?= htmlspecialchars(addslashes($student['firstname'])) ?>')">
                🗑️ Delete This Student
            </a>
        </div>

    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
