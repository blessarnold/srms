/**
 * =========================================================
 * FILE: js/script.js
 * PURPOSE: Client-side form validation, mobile nav toggle,
 *          password visibility toggle, and delete confirm.
 * =========================================================
 */

// ─── Mobile Navigation Toggle ─────────────────────────────────
const navToggle = document.getElementById('nav-toggle');
const mainNav   = document.getElementById('main-nav');

if (navToggle && mainNav) {
    navToggle.addEventListener('click', function () {
        mainNav.classList.toggle('nav-open');
    });
}

// ─── Password Visibility Toggle ───────────────────────────────
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}

// ─── Delete Confirmation Dialog ───────────────────────────────
function confirmDelete(name) {
    return confirm('Are you sure you want to permanently delete the record for ' + name + '?\n\nThis action cannot be undone.');
}

// ─── Student Form Client-Side Validation ──────────────────────
const studentForm = document.getElementById('student-form');

if (studentForm) {
    studentForm.addEventListener('submit', function (e) {
        let hasError = false;

        // Clear previous error states
        studentForm.querySelectorAll('.form-input').forEach(function (input) {
            input.classList.remove('is-invalid');
        });
        studentForm.querySelectorAll('.form-error-msg').forEach(function (msg) {
            msg.remove();
        });

        // Helper: mark a field as invalid
        function markInvalid(input, message) {
            input.classList.add('is-invalid');
            const msg = document.createElement('span');
            msg.className = 'form-error-msg';
            msg.textContent = message;
            input.parentNode.appendChild(msg);
            hasError = true;
        }

        // Validate each field
        const id        = document.getElementById('id');
        const firstname = document.getElementById('firstname');
        const lastname  = document.getElementById('lastname');
        const email     = document.getElementById('email');
        const phone     = document.getElementById('phone');
        const course    = document.getElementById('course');
        const year      = document.getElementById('year');
        const gpa       = document.getElementById('gpa');
        const gender    = document.getElementById('gender');
        const dob       = document.getElementById('dob');

        if (id && id.value.trim() === '') markInvalid(id, 'Student ID is required.');
        else if (id && !/^[A-Za-z0-9]{3,15}$/.test(id.value.trim()))
            markInvalid(id, 'ID must be 3-15 alphanumeric characters.');

        if (firstname && firstname.value.trim() === '') markInvalid(firstname, 'First name is required.');
        if (lastname  && lastname.value.trim() === '')  markInvalid(lastname,  'Last name is required.');

        if (email && email.value.trim() === '') {
            markInvalid(email, 'Email is required.');
        } else if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            markInvalid(email, 'Please enter a valid email address.');
        }

        if (phone && phone.value.trim() === '') markInvalid(phone, 'Phone number is required.');

        if (course && course.value === '') markInvalid(course, 'Please select a course.');
        if (year   && year.value   === '') markInvalid(year,   'Please select a year.');
        if (gender && gender.value === '') markInvalid(gender, 'Please select a gender.');

        if (gpa) {
            const gpaVal = parseFloat(gpa.value);
            if (gpa.value === '' || isNaN(gpaVal)) markInvalid(gpa, 'GPA is required.');
            else if (gpaVal < 0 || gpaVal > 4) markInvalid(gpa, 'GPA must be between 0.0 and 4.0.');
        }

        if (dob && dob.value === '') markInvalid(dob, 'Date of birth is required.');

        if (hasError) {
            e.preventDefault(); // Stop form submission
            // Scroll to first error
            const firstError = studentForm.querySelector('.is-invalid');
            if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
}

// ─── Auto-dismiss alerts after 5 seconds ─────────────────────
document.querySelectorAll('.alert').forEach(function (alert) {
    setTimeout(function () {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(function () { alert.remove(); }, 500);
    }, 5000);
});
