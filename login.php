<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $table = "";
    if ($role === 'student') $table = "students";
    elseif ($role === 'parent') $table = "parents";
    elseif ($role === 'warden') $table = "wardens";
    elseif ($role === 'teacher') $table = "teachers";

    if ($table) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM $table WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['hostel_no'] = $user['hostel_no'] ?? '';
            $_SESSION['class'] = $user['class'] ?? '';

            if ($role === 'student') header("Location: student_dashboard.php");
            elseif ($role === 'parent') header("Location: parent_dashboard.php");
            elseif ($role === 'warden') header("Location: admin/rooms.php");
            elseif ($role === 'teacher') header("Location: teacher_dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password for selected role.";
        }
    }
}

include 'includes/header.php';
?>

<main class="container my-5" style="max-width: 480px;">
    <div class="card p-4 shadow">
        <h3 class="text-center text-primary mb-3">Portal Login</h3>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label">Select Role</label>
                <select name="role" class="form-select" required>
                    <option value="student">Student</option>
                    <option value="parent">Parent</option>
                    <option value="warden">Warden (Admin)</option>
                    <option value="teacher">Teacher</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3">
            Don't have an account? <a href="register.php" class="fw-semibold">Create Account (Register)</a>
        </div>

        <div class="mt-3 small text-muted border-top pt-2">
            <strong>Demo Warden:</strong> warden@oakwood.edu.pk | Pass: <code>password</code><br>
            <strong>Demo Teacher:</strong> teacher@oakwood.edu.pk | Pass: <code>password</code>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>