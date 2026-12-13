# Oakwood Boarding Institute Management System
A full-stack residential boarding school management portal built with PHP, MySQL, Bootstrap 5, CSS3, and JavaScript (AJAX / Fetch API).

## Key Features
- **Hostel Allocation (Warden Panel):** Full CRUD for rooms & students with automatic "Room Full" allocation lock.
- **Mess Menu & Campus Life:** Responsive 7-column CSS Grid weekly mess menu with live AJAX day filter and daily routine.
- **Admission & Fees Calculator:** HTML5 + custom JS validation, LocalStorage table, live fee calculator, and MySQL storage.
- **3-Way Role Authentication:** Secure login using PHP Sessions & `password_hash()` for Students, Parents, Wardens, and Teachers.
- **Homework Submission:** Teachers upload PDF assignments; Students download & submit PDF solutions (<2MB).
- **Parent Portal (AJAX):** Real-time attendance and due fees tracking without page reload via JSON REST APIs.

## Security Implemented
- Prepared Statements (`mysqli_prepare`) to prevent SQL Injection.
- Output escaping (`htmlspecialchars()`) to prevent XSS attacks.
- Password hashing (`password_hash` / `password_verify`).

## Tools Used
- HTML5, CSS3, Bootstrap 5, JavaScript (ES6)
- PHP 8+, MySQL (XAMPP), GitHub
