# STUDENT RECORD MANAGEMENT SYSTEM (SRMS)

## Complete PHP + XML University Coursework Project

---

## 1. PROJECT TITLE

**Student Record Management System (SRMS)**
_A PHP & XML-Powered Academic Record Portal_

---

## 2. PROJECT OVERVIEW

The Student Record Management System (SRMS) is a web-based application designed to
digitize and streamline the management of student academic records within a university
or college environment. Built using PHP for server-side logic and XML as a lightweight
data storage mechanism, SRMS demonstrates core software engineering principles including
separation of concerns, CRUD operations, session management, and input validation —
all without the overhead of a relational database.

This project is architecturally significant because it shows how structured data
management can be achieved using standard file-based XML storage, making it ideal
for environments where installing a full database server (like MySQL) is impractical.

---

## 3. SYSTEM OBJECTIVES

### Primary Objectives

1. Provide a secure, role-based interface for administrators to manage student data
2. Implement full CRUD (Create, Read, Update, Delete) operations on student records
3. Use XML as a structured, human-readable data store managed entirely by PHP
4. Demonstrate input validation, session management, and secure form handling
5. Deliver a responsive, professional UI suitable for academic institutional use

### Secondary Objectives

- Introduce students to PHP-XML integration using SimpleXML and DOMDocument
- Demonstrate the MVC-inspired separation between data, logic, and presentation
- Provide a working example of search and filter functionality on file-based data
- Show how admin dashboards with statistics can be built without JavaScript frameworks

---

## 4. FUNCTIONAL REQUIREMENTS

| ID   | Requirement                                 | Priority |
| ---- | ------------------------------------------- | -------- |
| FR1  | Admin can log in with username and password | High     |
| FR2  | Admin can register a new student            | High     |
| FR3  | Admin can view all student records          | High     |
| FR4  | Admin can search students by name or course | High     |
| FR5  | Admin can edit any student's information    | High     |
| FR6  | Admin can delete a student record           | High     |
| FR7  | Dashboard displays live statistics          | Medium   |
| FR8  | System validates all form inputs            | High     |
| FR9  | Admin can log out securely                  | High     |
| FR10 | System prevents duplicate student IDs       | Medium   |

---

## 5. NON-FUNCTIONAL REQUIREMENTS

| ID   | Requirement                                          |
| ---- | ---------------------------------------------------- |
| NFR1 | System must load pages within 2 seconds on localhost |
| NFR2 | UI must be responsive on mobile and desktop          |
| NFR3 | All PHP code must validate and sanitize inputs       |
| NFR4 | XML file must remain well-formed after every write   |
| NFR5 | Sessions must expire after 30 minutes of inactivity  |
| NFR6 | Code must be well-commented for academic review      |

---

## 6. FOLDER STRUCTURE

```
srms/                          ← Root project folder (place inside htdocs)
│
├── index.php                  ← Homepage / Landing page
├── login.php                  ← Admin login page
├── logout.php                 ← Session destroy & redirect
├── dashboard.php              ← Admin dashboard with stats
├── add_student.php            ← Student registration form
├── view_students.php          ← View all students + search
├── edit_student.php           ← Edit student form
├── delete_student.php         ← Delete confirmation & action
│
├── includes/                  ← Reusable PHP components
│   ├── header.php             ← HTML head + nav (included on every page)
│   ├── footer.php             ← Footer HTML (included on every page)
│   ├── auth.php               ← Session check (protects admin pages)
│   └── xml_functions.php      ← All XML read/write/update/delete logic
│
├── data/                      ← XML data storage folder
│   └── students.xml           ← Main XML database file
│
├── css/                       ← Stylesheets
│   └── style.css              ← Main stylesheet
│
├── js/                        ← JavaScript files
│   └── script.js              ← Form validation & UI interactions
│
└── assets/                    ← Images and icons
    └── logo.png               ← System logo (optional)
```

---

## 7. SYSTEM ARCHITECTURE & DATA FLOW

```
[Browser / User]
      │
      ▼
[PHP Page: e.g. add_student.php]
      │
      ├── includes/auth.php       ← Check if admin is logged in
      ├── includes/header.php     ← Render navigation & head
      ├── includes/xml_functions.php ← Core data operations
      │         │
      │         ▼
      │    [data/students.xml]    ← Read / Write / Update / Delete
      │
      └── includes/footer.php    ← Render footer
```

**Data Flow for Adding a Student:**

1. Admin fills registration form → `add_student.php`
2. PHP validates and sanitizes inputs
3. `xml_functions.php::addStudent()` opens `students.xml` via DOMDocument
4. New `<student>` element is appended and file is saved
5. User is redirected to `view_students.php` with a success message

---

## 8. XML vs MySQL — ADVANTAGES AND LIMITATIONS

### Advantages of XML

- ✅ No database server required (zero installation overhead)
- ✅ Human-readable and easily inspectable in any text editor
- ✅ Portable — the entire database is one file you can copy/move
- ✅ Teaches tree-structured data thinking (parent/child nodes)
- ✅ Supported natively by PHP via SimpleXML and DOMDocument

### Limitations of XML

- ❌ Poor performance with large datasets (entire file loaded into memory)
- ❌ No concurrent write support (file-locking issues with multiple users)
- ❌ No native query language (no SQL-equivalent for complex joins)
- ❌ No built-in data type enforcement (everything is a string)
- ❌ Not suitable for production systems with thousands of records

### When to Use XML over MySQL

- Prototyping and academic projects
- Small-scale, single-user admin systems
- Configuration storage and data exchange formats
- When database setup is not available or desired

---

## 9. USE CASE SUMMARY

**Actor:** System Administrator

**Use Cases:**

1. **Login** → Admin enters credentials → System validates → Dashboard opens
2. **Add Student** → Fill form → Validate → Write to XML → Confirm
3. **View Students** → Load XML → Display table → Optional search filter
4. **Edit Student** → Select student → Load form with existing data → Update XML
5. **Delete Student** → Select student → Confirm deletion → Remove from XML
6. **Logout** → Session destroyed → Redirect to login

---

## 10. ADVANTAGES AND LIMITATIONS OF THIS PROJECT

### Advantages

- Fully functional with zero external dependencies beyond PHP
- Clean, readable codebase suitable for academic submission
- Demonstrates real software engineering: MVC separation, validation, sessions
- Works on any OS with XAMPP (Windows, Linux, macOS)

### Limitations

- XML is not suitable beyond ~500 student records for performance
- No multi-user concurrent access (no file locking implemented)
- Passwords stored as SHA256 hash (bcrypt recommended for production)
- No email notifications or file upload support

---

## 11. TESTING STRATEGY

### Manual Testing Checklist

| Test Case                      | Expected Outcome                  |
| ------------------------------ | --------------------------------- |
| Login with correct credentials | Redirect to dashboard             |
| Login with wrong credentials   | Error message shown               |
| Add student with empty fields  | Validation errors shown           |
| Add student with duplicate ID  | Error: ID already exists          |
| Add valid student              | Success, appears in student list  |
| Search by name (partial match) | Matching students shown           |
| Search by course               | Matching students shown           |
| Edit student and save          | Updated data appears in list      |
| Delete student                 | Student removed from XML and list |
| Access dashboard without login | Redirect to login page            |
| Logout                         | Session cleared, login page shown |

---

## 12. FUTURE IMPROVEMENTS

1. **Migrate to MySQL/PDO** for production-scale data management
2. **Role-based access control** (admin vs. viewer vs. student self-service)
3. **Export to PDF/CSV** for report generation
4. **Student photo upload** with file validation
5. **Email notifications** on registration using PHPMailer
6. **Pagination** for the student list view
7. **Audit log** tracking who changed what and when
8. **REST API layer** for mobile app integration
9. **Password reset** functionality via email
10. **Bcrypt password hashing** for production security

---

## 13. DEPLOYMENT INSTRUCTIONS (XAMPP)

### Step 1: Install XAMPP

- Download from https://www.apachefriends.org
- Install and launch XAMPP Control Panel
- Start **Apache** module

### Step 2: Deploy the Project

- Copy the entire `srms/` folder into: `C:\xampp\htdocs\` (Windows)
  or `/opt/lampp/htdocs/` (Linux)

### Step 3: Set File Permissions (Linux only)

```bash
chmod 755 /opt/lampp/htdocs/srms/data/
chmod 644 /opt/lampp/htdocs/srms/data/students.xml
```

### Step 4: Access the System

- Open browser → `http://localhost/srms/`
- Default admin login:
  - **Username:** `admin`
  - **Password:** `admin123`

### Step 5: Verify XML Writing Works

- Try registering a student
- Open `data/students.xml` in a text editor to confirm the write

### Common Errors & Fixes

| Error                      | Fix                                                                  |
| -------------------------- | -------------------------------------------------------------------- |
| "Permission denied" on XML | Set data/ folder permissions to 755                                  |
| Blank page                 | Enable error display in php.ini or add error_reporting(E_ALL) at top |
| Session not working        | Ensure session.save_path is writable in php.ini                      |
| Page not found             | Confirm Apache is running and folder is in htdocs                    |
