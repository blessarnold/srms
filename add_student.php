<?php
require_once 'includes/auth.php';
require_once 'includes/xml_functions.php';

$errors  = [];
$success = "";
$data    = []; // Holds submitted values for form repopulation

// ─── Form Submission Handler ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and sanitize all POST fields
    $data = [
        'id'        => sanitize($_POST['id']        ?? ''),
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

    // Validate using the library function
    $errors = validateStudentData($data);

    // ─── If no errors, write to XML ───────────────────────────
    if (empty($errors)) {
        $result = addStudent($data);

        if ($result) {
            // ✅ Success — redirect to student list with message
            // PRG Pattern (Post-Redirect-Get) prevents form resubmission
            header("Location: /srms/view_students.php?msg=added");
            exit();
        } else {
            $errors[] = "Failed to write to XML. Check file permissions on /data/students.xml.";
        }
    }
}

// ─── Available course options ──────────────────────────────────
$courses = [
    "Computer Science",
    "Software Engineering",
    "Information Technology",
    "Data Science",
    "Cybersecurity",
    "Computer Engineering",
    "Artificial Intelligence",
    "Business Information Systems",
];

$pageTitle = "Register Student";
require_once 'includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════
     ERROR MESSAGES
     ═══════════════════════════════════════════════════════ -->
<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <strong>⚠️ Please fix the following errors:</strong>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════
     REGISTRATION FORM
     ═══════════════════════════════════════════════════════ -->
<div class="form-page">

    <div class="form-intro">
        <p>Fill in the form below to register a new student.
            Fields marked with <span class="required-mark">*</span> are required.</p>
    </div>


    <form method="post" action="" id="student-form" novalidate class="student-form">

        <!-- ─── ROW 1: Student ID + Status ──────────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label for="id" class="form-label">
                    Student ID <span class="required-mark">*</span>
                </label>
                <input type="text" id="id" name="id"
                    class="form-input"
                    placeholder="e.g. STU006"
                    value="<?= htmlspecialchars($data['id'] ?? '') ?>"
                    maxlength="15"
                    required>
                <span class="form-hint">3-15 alphanumeric characters, no spaces</span>
            </div>

            <div class="form-group">
                <label for="status" class="form-label">
                    Status <span class="required-mark">*</span>
                </label>
                <select id="status" name="status" class="form-input" required>
                    <option value="">— Select Status —</option>
                    <?php foreach (['Active', 'Inactive', 'Graduated'] as $opt): ?>
                        <option value="<?= $opt ?>"
                            <?= (($data['status'] ?? '') === $opt) ? 'selected' : '' ?>>
                            <?= $opt ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <!-- ─── ROW 2: First + Last Name ────────────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label for="firstname" class="form-label">
                    First Name <span class="required-mark">*</span>
                </label>
                <input type="text" id="firstname" name="firstname"
                    class="form-input"
                    placeholder="e.g. Amara"
                    value="<?= htmlspecialchars($data['firstname'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="lastname" class="form-label">
                    Last Name <span class="required-mark">*</span>
                </label>
                <input type="text" id="lastname" name="lastname"
                    class="form-input"
                    placeholder="e.g. Nakato"
                    value="<?= htmlspecialchars($data['lastname'] ?? '') ?>"
                    required>
            </div>

        </div>

        <!-- ─── ROW 3: Email + Phone ─────────────────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label for="email" class="form-label">
                    Email Address <span class="required-mark">*</span>
                </label>
                <input type="email" id="email" name="email"
                    class="form-input"
                    placeholder="student@university.ac.ug"
                    value="<?= htmlspecialchars($data['email'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">
                    Phone Number <span class="required-mark">*</span>
                </label>
                <input type="tel" id="phone" name="phone"
                    class="form-input"
                    placeholder="+256700000000"
                    value="<?= htmlspecialchars($data['phone'] ?? '') ?>"
                    required>
            </div>

        </div>

        <!-- ─── ROW 4: Course + Year ──────────────────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label for="course" class="form-label">
                    Course / Program <span class="required-mark">*</span>
                </label>
                <select id="course" name="course" class="form-input" required>
                    <option value="">— Select Course —</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>"
                            <?= (($data['course'] ?? '') === $c) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="year" class="form-label">
                    Year of Study <span class="required-mark">*</span>
                </label>
                <select id="year" name="year" class="form-input" required>
                    <option value="">— Select Year —</option>
                    <?php for ($y = 1; $y <= 4; $y++): ?>
                        <option value="<?= $y ?>"
                            <?= (($data['year'] ?? '') == $y) ? 'selected' : '' ?>>
                            Year <?= $y ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

        </div>

        <!-- ─── ROW 5: GPA + Gender ───────────────────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label for="gpa" class="form-label">
                    GPA <span class="required-mark">*</span>
                </label>
                <input type="number" id="gpa" name="gpa"
                    class="form-input"
                    placeholder="e.g. 3.75"
                    value="<?= htmlspecialchars($data['gpa'] ?? '') ?>"
                    min="0" max="4" step="0.01"
                    required>
                <span class="form-hint">Between 0.00 and 4.00</span>
            </div>

            <div class="form-group">
                <label for="gender" class="form-label">
                    Gender <span class="required-mark">*</span>
                </label>
                <select id="gender" name="gender" class="form-input" required>
                    <option value="">— Select Gender —</option>
                    <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                        <option value="<?= $g ?>"
                            <?= (($data['gender'] ?? '') === $g) ? 'selected' : '' ?>>
                            <?= $g ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <!-- ─── ROW 6: DOB + Address ──────────────────────────── -->
        <div class="form-row">

            <div class="form-group">
                <label for="dob" class="form-label">
                    Date of Birth <span class="required-mark">*</span>
                </label>
                <input type="date" id="dob" name="dob"
                    class="form-input"
                    value="<?= htmlspecialchars($data['dob'] ?? '') ?>"
                    max="<?= date('Y-m-d') ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Address</label>
                <input type="text" id="address" name="address"
                    class="form-input"
                    placeholder="e.g. Kampala, Uganda"
                    value="<?= htmlspecialchars($data['address'] ?? '') ?>">
            </div>

        </div>

        <!-- ─── FORM ACTIONS ──────────────────────────────────── -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                ✅ Register Student
            </button>
            <a href="/srms/view_students.php" class="btn btn-outline btn-lg">
                Cancel
            </a>
            <button type="reset" class="btn btn-ghost">
                🔄 Clear Form
            </button>
        </div>

    </form>
</div>

<?php require_once 'includes/footer.php'; ?>