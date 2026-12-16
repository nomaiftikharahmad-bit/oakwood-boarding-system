<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';
include 'includes/header.php';

// Secret Campus Staff Code (Sirf Staff ke liye - Student/Outsider is ke baghair Teacher/Warden nahi ban sakta)
$STAFF_SECRET_CODE = "OAKWOOD2026";

$successMsg = "";
$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $staff_code = trim($_POST['staff_code'] ?? '');
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        if ($role === 'warden' || $role === 'teacher') {
            if ($staff_code !== $STAFF_SECRET_CODE) {
                $errorMsg = "Invalid Campus Staff Verification Code! Only authorized Oakwood staff can register as Teacher or Warden.";
            } elseif ($role === 'warden') {
                $stmt = mysqli_prepare($conn, "INSERT INTO wardens (name, email, password_hash) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password_hash);
                mysqli_stmt_execute($stmt);
                $successMsg = "Warden account created successfully! <a href='login.php'>Login Now</a>";
            } else {
                $subject = trim($_POST['subject']);
                $stmt = mysqli_prepare($conn, "INSERT INTO teachers (name, email, subject, password_hash) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $password_hash);
                mysqli_stmt_execute($stmt);
                $successMsg = "Teacher account created successfully! <a href='login.php'>Login Now</a>";
            }
        } elseif ($role === 'parent') {
            $roll_no = trim($_POST['roll_no']);
            $phone = trim($_POST['phone']);

            $sStmt = mysqli_prepare($conn, "SELECT id FROM students WHERE roll_no = ? LIMIT 1");
            mysqli_stmt_bind_param($sStmt, "s", $roll_no);
            mysqli_stmt_execute($sStmt);
            $student = mysqli_fetch_assoc(mysqli_stmt_get_result($sStmt));

            if (!$student) {
                $errorMsg = "No student found with Roll No '" . htmlspecialchars($roll_no) . "'. Please complete Student Admission first.";
            } else {
                $sid = (int)$student['id'];
                $pStmt = mysqli_prepare($conn, "INSERT INTO parents (student_id, name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($pStmt, "issss", $sid, $name, $email, $phone, $password_hash);
                mysqli_stmt_execute($pStmt);

                $uStmt = mysqli_prepare($conn, "UPDATE students SET parent_email = ? WHERE id = ?");
                mysqli_stmt_bind_param($uStmt, "si", $email, $sid);
                mysqli_stmt_execute($uStmt);

                $successMsg = "Parent account created & linked to your child! <a href='login.php'>Login Now</a>";
            }
        }
    } catch (mysqli_sql_exception $e) {
        $errorMsg = "This email is already registered! Please login or use a different email.";
    }
}
?>

<main class="container my-5" style="max-width: 520px;">
    <div class="card p-4 shadow">
        <h3 class="text-center text-primary mb-2">Portal Registration</h3>
        <p class="text-center small text-muted">Students register via the <a href="admission.php">Admissions Form</a>.</p>

        <?php if ($successMsg): ?>
            <div class="alert alert-success"><?php echo $successMsg; ?></div>
        <?php endif; ?>
        <?php if ($errorMsg): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-3">
                <label class="form-label">Select Role *</label>
                <select name="role" id="regRole" class="form-select" required>
                    <option value="parent">Parent</option>
                    <option value="teacher">Teacher (Staff Only)</option>
                    <option value="warden">Warden (Admin Staff Only)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <!-- Staff Secret Code (Only for Teacher & Warden) -->
            <div class="mb-3" id="staffCodeBox" style="display: none;">
                <label class="form-label text-danger fw-semibold">Campus Staff Verification Code *</label>
                <input type="password" name="staff_code" id="staffCodeInput" placeholder="Enter official campus staff code" class="form-control">
                <small class="text-muted">Required to prevent unauthorized staff signups.</small>
            </div>

            <!-- Teacher Extra Field -->
            <div class="mb-3" id="teacherFields" style="display: none;">
                <label class="form-label">Teaching Subject *</label>
                <input type="text" name="subject" id="subjectInput" placeholder="e.g. Mathematics" class="form-control">
            </div>

            <!-- Parent Extra Fields -->
            <div id="parentFields">
                <div class="mb-3">
                    <label class="form-label">Child's Roll No (e.g. oak-2026-12) *</label>
                    <input type="text" name="roll_no" id="rollInput" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone (03XXXXXXXXX) *</label>
                    <input type="tel" name="phone" id="phoneInput" pattern="^03[0-9]{9}$" placeholder="03001234567" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password (Min 6 chars) *</label>
                <input type="password" name="password" minlength="6" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Create Account</button>
        </form>

        <div class="text-center mt-3">
            Already have an account? <a href="login.php">Login Here</a>
        </div>
    </div>
</main>

<script>
const roleSelect = document.getElementById('regRole');
const staffCodeBox = document.getElementById('staffCodeBox');
const staffCodeInput = document.getElementById('staffCodeInput');
const teacherFields = document.getElementById('teacherFields');
const parentFields = document.getElementById('parentFields');
const subjectInput = document.getElementById('subjectInput');
const rollInput = document.getElementById('rollInput');
const phoneInput = document.getElementById('phoneInput');

function toggleRegFields() {
    const role = roleSelect.value;
    if (role === 'teacher') {
        staffCodeBox.style.display = 'block';
        teacherFields.style.display = 'block';
        parentFields.style.display = 'none';
        staffCodeInput.required = true;
        subjectInput.required = true;
        rollInput.required = false;
        phoneInput.required = false;
    } else if (role === 'warden') {
        staffCodeBox.style.display = 'block';
        teacherFields.style.display = 'none';
        parentFields.style.display = 'none';
        staffCodeInput.required = true;
        subjectInput.required = false;
        rollInput.required = false;
        phoneInput.required = false;
    } else {
        staffCodeBox.style.display = 'none';
        teacherFields.style.display = 'none';
        parentFields.style.display = 'block';
        staffCodeInput.required = false;
        subjectInput.required = false;
        rollInput.required = true;
        phoneInput.required = true;
    }
}
roleSelect.addEventListener('change', toggleRegFields);
toggleRegFields();
</script>

<?php include 'includes/footer.php'; ?>