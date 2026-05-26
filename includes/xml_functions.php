<?php
/**
 * =========================================================
 * FILE: includes/xml_functions.php
 * PURPOSE: Core library for all XML data operations.
 *          This is the "model" layer of the system —
 *          it handles all reading, writing, updating,
 *          and deleting of student records in students.xml.
 *
 * FUNCTIONS DEFINED HERE:
 *  - getXMLPath()        : Returns path to students.xml
 *  - loadXML()           : Loads and returns XML as DOMDocument
 *  - saveXML()           : Saves DOMDocument back to file
 *  - getAllStudents()     : Returns all students as array
 *  - getStudentById()    : Returns one student by ID
 *  - addStudent()        : Adds a new student to XML
 *  - updateStudent()     : Updates an existing student
 *  - deleteStudent()     : Removes a student by ID
 *  - searchStudents()    : Search by name or course
 *  - studentIdExists()   : Checks if an ID already exists
 *  - getStats()          : Returns dashboard statistics
 * =========================================================
 */

// ─── PATH HELPER ────────────────────────────────────────────
/**
 * Returns the absolute file path to students.xml.
 * Using dirname(__FILE__) ensures this works regardless
 * of which PHP file includes this library.
 */
function getXMLPath() {
    return dirname(__FILE__) . '/../data/students.xml';
}

// ─── LOAD XML ────────────────────────────────────────────────
/**
 * Loads students.xml into a DOMDocument object.
 * DOMDocument gives us full control over XML nodes —
 * better for writing than SimpleXML.
 *
 * @return DOMDocument|false
 */
function loadXML() {
    $path = getXMLPath();

    // Check the file exists before trying to load it
    if (!file_exists($path)) {
        die("ERROR: students.xml not found at: " . $path);
    }

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;  // Remove unnecessary whitespace
    $dom->formatOutput = true;         // Pretty-print on save

    $dom->load($path);
    return $dom;
}

// ─── SAVE XML ────────────────────────────────────────────────
/**
 * Saves the DOMDocument back to the XML file.
 * Always call this after any write/update/delete operation.
 *
 * @param DOMDocument $dom
 * @return bool
 */
function saveXML($dom) {
    $path = getXMLPath();
    $result = $dom->save($path);

    // $result returns byte count on success, false on failure
    return $result !== false;
}

// ─── GET ALL STUDENTS ─────────────────────────────────────────
/**
 * Reads all student records from XML and returns them
 * as a PHP array of associative arrays.
 * Each key corresponds to an XML child element name.
 *
 * @return array
 */
function getAllStudents() {
    $dom = loadXML();
    $students = [];

    // getElementsByTagName returns all <student> nodes
    $studentNodes = $dom->getElementsByTagName('student');

    foreach ($studentNodes as $node) {
        $students[] = xmlNodeToArray($node);
    }

    return $students;
}

// ─── CONVERT XML NODE TO ARRAY ────────────────────────────────
/**
 * Helper: converts a <student> DOMElement into a PHP array.
 * This keeps the display code clean — we work with arrays,
 * not raw DOM objects.
 *
 * @param DOMElement $node
 * @return array
 */
function xmlNodeToArray($node) {
    $fields = ['id', 'firstname', 'lastname', 'email', 'phone',
               'course', 'year', 'gpa', 'gender', 'dob',
               'address', 'status', 'registered_at'];

    $student = [];
    foreach ($fields as $field) {
        $elements = $node->getElementsByTagName($field);
        // Use nodeValue if element exists, else empty string
        $student[$field] = ($elements->length > 0)
            ? trim($elements->item(0)->nodeValue)
            : '';
    }
    return $student;
}

// ─── GET STUDENT BY ID ────────────────────────────────────────
/**
 * Finds and returns a single student record by their ID.
 * Returns null if no match is found.
 *
 * @param string $id  e.g. "STU001"
 * @return array|null
 */
function getStudentById($id) {
    $dom = loadXML();
    $studentNodes = $dom->getElementsByTagName('student');

    foreach ($studentNodes as $node) {
        $idNode = $node->getElementsByTagName('id')->item(0);
        if ($idNode && trim($idNode->nodeValue) === trim($id)) {
            return xmlNodeToArray($node);
        }
    }

    return null; // No student found
}

// ─── CHECK IF ID EXISTS ───────────────────────────────────────
/**
 * Returns true if a student with the given ID already exists.
 * Used during registration to prevent duplicate IDs.
 *
 * @param string $id
 * @return bool
 */
function studentIdExists($id) {
    return getStudentById($id) !== null;
}

// ─── ADD STUDENT ──────────────────────────────────────────────
/**
 * Appends a new <student> element to the XML file.
 *
 * HOW IT WORKS:
 * 1. Load the XML into DOMDocument
 * 2. Get the root <students> element
 * 3. Create a new <student> element
 * 4. Create child elements for each field
 * 5. Append to root
 * 6. Save file
 *
 * @param array $data  Associative array of student fields
 * @return bool
 */
function addStudent($data) {
    // Prevent duplicate IDs
    if (studentIdExists($data['id'])) {
        return false;
    }

    $dom = loadXML();

    // Get the root <students> element
    $root = $dom->getElementsByTagName('students')->item(0);

    // Create the <student> parent element
    $studentEl = $dom->createElement('student');

    // Define all fields in order
    $fields = [
        'id'            => sanitize($data['id']),
        'firstname'     => sanitize($data['firstname']),
        'lastname'      => sanitize($data['lastname']),
        'email'         => sanitize($data['email']),
        'phone'         => sanitize($data['phone']),
        'course'        => sanitize($data['course']),
        'year'          => sanitize($data['year']),
        'gpa'           => sanitize($data['gpa']),
        'gender'        => sanitize($data['gender']),
        'dob'           => sanitize($data['dob']),
        'address'       => sanitize($data['address']),
        'status'        => sanitize($data['status']),
        'registered_at' => date('Y-m-d H:i:s'), // Auto-timestamp
    ];

    // Create and append each child element
    foreach ($fields as $tag => $value) {
        $el = $dom->createElement($tag, htmlspecialchars($value, ENT_XML1, 'UTF-8'));
        $studentEl->appendChild($el);
    }

    // Append new <student> to <students> root
    $root->appendChild($studentEl);

    return saveXML($dom);
}

// ─── UPDATE STUDENT ───────────────────────────────────────────
/**
 * Updates an existing student's fields in the XML.
 * Finds the student by ID, then updates each child element.
 *
 * @param string $id    The student ID to find
 * @param array $data   New values to replace existing ones
 * @return bool
 */
function updateStudent($id, $data) {
    $dom = loadXML();
    $studentNodes = $dom->getElementsByTagName('student');

    foreach ($studentNodes as $node) {
        $idNode = $node->getElementsByTagName('id')->item(0);

        // Match on ID
        if ($idNode && trim($idNode->nodeValue) === trim($id)) {

            // Fields we allow to be updated (ID and timestamp are not changed)
            $updatableFields = [
                'firstname', 'lastname', 'email', 'phone',
                'course', 'year', 'gpa', 'gender',
                'dob', 'address', 'status'
            ];

            foreach ($updatableFields as $field) {
                if (isset($data[$field])) {
                    $el = $node->getElementsByTagName($field)->item(0);
                    if ($el) {
                        // Update the text content of the element
                        $el->nodeValue = htmlspecialchars(
                            sanitize($data[$field]),
                            ENT_XML1,
                            'UTF-8'
                        );
                    }
                }
            }

            return saveXML($dom);
        }
    }

    return false; // Student not found
}

// ─── DELETE STUDENT ───────────────────────────────────────────
/**
 * Removes a student element from the XML by ID.
 * Uses removeChild() on the parent node (<students>).
 *
 * @param string $id
 * @return bool
 */
function deleteStudent($id) {
    $dom = loadXML();
    $root = $dom->getElementsByTagName('students')->item(0);
    $studentNodes = $dom->getElementsByTagName('student');

    // We must collect the node first, then remove outside the loop
    // (modifying a live NodeList while iterating causes issues)
    $toDelete = null;

    foreach ($studentNodes as $node) {
        $idNode = $node->getElementsByTagName('id')->item(0);
        if ($idNode && trim($idNode->nodeValue) === trim($id)) {
            $toDelete = $node;
            break;
        }
    }

    if ($toDelete !== null) {
        $root->removeChild($toDelete);
        return saveXML($dom);
    }

    return false; // Not found
}

// ─── SEARCH STUDENTS ──────────────────────────────────────────
/**
 * Returns students matching a search term in firstname,
 * lastname, or course (case-insensitive partial match).
 *
 * @param string $term  Search keyword
 * @return array
 */
function searchStudents($term) {
    $all = getAllStudents();
    $term = strtolower(trim($term));
    $results = [];

    foreach ($all as $student) {
        $name    = strtolower($student['firstname'] . ' ' . $student['lastname']);
        $course  = strtolower($student['course']);
        $id      = strtolower($student['id']);

        // Check if term appears in name, course, or ID
        if (strpos($name, $term) !== false ||
            strpos($course, $term) !== false ||
            strpos($id, $term) !== false) {
            $results[] = $student;
        }
    }

    return $results;
}

// ─── GET STATISTICS ───────────────────────────────────────────
/**
 * Returns an array of statistics for the dashboard:
 * - Total students
 * - Active / Inactive / Graduated count
 * - Count per course
 * - Average GPA
 *
 * @return array
 */
function getStats() {
    $all = getAllStudents();
    $stats = [
        'total'      => count($all),
        'active'     => 0,
        'inactive'   => 0,
        'graduated'  => 0,
        'courses'    => [],
        'avg_gpa'    => 0,
        'by_year'    => [1 => 0, 2 => 0, 3 => 0, 4 => 0],
    ];

    $totalGPA = 0;

    foreach ($all as $s) {
        // Status counts
        $status = strtolower($s['status']);
        if ($status === 'active')     $stats['active']++;
        if ($status === 'inactive')   $stats['inactive']++;
        if ($status === 'graduated')  $stats['graduated']++;

        // Course frequency
        $course = $s['course'];
        if (!isset($stats['courses'][$course])) {
            $stats['courses'][$course] = 0;
        }
        $stats['courses'][$course]++;

        // GPA sum for average
        $totalGPA += (float)$s['gpa'];

        // Year distribution
        $year = (int)$s['year'];
        if ($year >= 1 && $year <= 4) {
            $stats['by_year'][$year]++;
        }
    }

    // Calculate average GPA
    if ($stats['total'] > 0) {
        $stats['avg_gpa'] = round($totalGPA / $stats['total'], 2);
    }

    // Sort courses by count descending
    arsort($stats['courses']);

    return $stats;
}

// ─── SANITIZE INPUT ───────────────────────────────────────────
/**
 * Sanitizes a string input: strips tags, trims whitespace.
 * IMPORTANT: This does NOT escape for HTML output —
 * use htmlspecialchars() in your display code.
 *
 * @param string $input
 * @return string
 */
function sanitize($input) {
    return strip_tags(trim($input));
}

// ─── VALIDATE STUDENT DATA ────────────────────────────────────
/**
 * Validates all student form fields.
 * Returns an array of error messages (empty = no errors).
 *
 * @param array $data
 * @param bool $isEdit  Skip ID uniqueness check on edit
 * @return array  List of error strings
 */
function validateStudentData($data, $isEdit = false) {
    $errors = [];

    // Student ID: required, alphanumeric, reasonable length
    if (empty($data['id'])) {
        $errors[] = "Student ID is required.";
    } elseif (!preg_match('/^[A-Za-z0-9]{3,15}$/', $data['id'])) {
        $errors[] = "Student ID must be 3-15 alphanumeric characters (e.g., STU006).";
    } elseif (!$isEdit && studentIdExists($data['id'])) {
        $errors[] = "Student ID '{$data['id']}' already exists.";
    }

    // First name: letters, spaces, hyphens only
    if (empty($data['firstname'])) {
        $errors[] = "First name is required.";
    } elseif (!preg_match('/^[A-Za-z\s\-]{2,50}$/', $data['firstname'])) {
        $errors[] = "First name must be 2-50 letters only.";
    }

    // Last name
    if (empty($data['lastname'])) {
        $errors[] = "Last name is required.";
    } elseif (!preg_match('/^[A-Za-z\s\-]{2,50}$/', $data['lastname'])) {
        $errors[] = "Last name must be 2-50 letters only.";
    }

    // Email
    if (empty($data['email'])) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Phone: digits, +, spaces, dashes
    if (empty($data['phone'])) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^[\+0-9\s\-]{7,20}$/', $data['phone'])) {
        $errors[] = "Please enter a valid phone number.";
    }

    // Course: required
    if (empty($data['course'])) {
        $errors[] = "Course/program is required.";
    }

    // Year of study: 1-4
    if (!isset($data['year']) || $data['year'] === '') {
        $errors[] = "Year of study is required.";
    } elseif (!in_array((int)$data['year'], [1, 2, 3, 4])) {
        $errors[] = "Year of study must be between 1 and 4.";
    }

    // GPA: 0.0 to 4.0
    if (!isset($data['gpa']) || $data['gpa'] === '') {
        $errors[] = "GPA is required.";
    } elseif (!is_numeric($data['gpa']) || $data['gpa'] < 0 || $data['gpa'] > 4) {
        $errors[] = "GPA must be a number between 0.0 and 4.0.";
    }

    // Gender
    if (empty($data['gender']) || !in_array($data['gender'], ['Male', 'Female', 'Other'])) {
        $errors[] = "Please select a valid gender.";
    }

    // Date of birth
    if (empty($data['dob'])) {
        $errors[] = "Date of birth is required.";
    } else {
        $dob = DateTime::createFromFormat('Y-m-d', $data['dob']);
        if (!$dob) {
            $errors[] = "Date of birth must be in YYYY-MM-DD format.";
        }
    }

    // Status
    if (empty($data['status']) || !in_array($data['status'], ['Active', 'Inactive', 'Graduated'])) {
        $errors[] = "Please select a valid status.";
    }

    return $errors;
}
