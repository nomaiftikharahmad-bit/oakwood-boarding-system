<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}
require_once 'config/db.php';
include 'includes/header.php';

$teacher_id = (int)$_SESSION['user_id'];
$msg = "";

if (isset($_POST['upload_homework'])) {
    $class_name = $_POST['class_name'];
    $title = trim($_POST['title']);
    $file = $_FILES['hw_pdf'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $msg = '<div class="alert alert-danger">File upload error! Please select a valid PDF.</div>';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $msg = '<div class="alert alert-danger">Only PDF files are allowed!</div>';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $msg = '<div class="alert alert-danger">File size must be less than 2MB!</div>';
        } else {
            $uploadDir = is_dir("homework_assignments") ? "homework_assignments/" : "homework_uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $newName = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($file['name']));
            $dest = $uploadDir . $newName;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $stmt = mysqli_prepare($conn, "INSERT INTO homework (teacher_id, class_name, title, file_path) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "isss", $teacher_id, $class_name, $title, $dest);
                mysqli_stmt_execute($stmt);
                $msg = '<div class="alert alert-success">Homework uploaded successfully!</div>';
            } else {
                $msg = '<div class="alert alert-danger">Failed to save file on server.</div>';
            }
        }
    }
}

if (isset($_POST['mark_attendance'])) {
    $sid = (int)$_POST['student_id'];
    $att_date = $_POST['att_date'];
    $status = $_POST['status'];
    $stmt = mysqli_prepare($conn, "INSERT INTO attendance (student_id, att_date, status) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iss", $sid, $att_date, $status);
    mysqli_stmt_execute($stmt);
    $msg = '<div class="alert alert-success">Attendance marked!</div>';
}

$students = mysqli_query($conn, "SELECT id, name, roll_no, class FROM students");

// Only fetch submissions for THIS teacher's uploaded homework (Privacy)
$subStmt = mysqli_prepare($conn, "
    SELECT sub.file_path, sub.submitted_at, h.title, h.class_name, st.name AS student_name, st.roll_no
    FROM submissions sub
    JOIN homework h ON sub.homework_id = h.id
    JOIN students st ON sub.student_id = st.id
    WHERE h.teacher_id = ?
    ORDER BY sub.submitted_at DESC
");
mysqli_stmt_bind_param($subStmt, "i", $teacher_id);
mysqli_stmt_execute($subStmt);
$submissions = mysqli_stmt_get_result($subStmt);
?>

<main class="container my-4">
    <h2 class="text-primary mb-3">Teacher Dashboard - <?php echo htmlspecialchars($_SESSION['name']); ?></h2>
    <?php echo $msg; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm h-100">
                <h4>Upload Homework (PDF)</h4>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Class</label>
                        <select name="class_name" class="form-select">
                            <option value="5th">5th</option><option value="6th">6th</option>
                            <option value="7th">7th</option><option value="8th">8th</option>
                            <option value="9th">9th</option><option value="10th">10th</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Homework Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select PDF (Max 2MB)</label>
                        <input type="file" name="hw_pdf" accept="application/pdf" class="form-control" required>
                    </div>
                    <button type="submit" name="upload_homework" class="btn btn-primary">Upload Homework</button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 shadow-sm h-100">
                <h4>Mark Student Attendance</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Select Student</label>
                        <select name="student_id" class="form-select" required>
                            <?php while ($s = mysqli_fetch_assoc($students)): ?>
                                <option value="<?php echo $s['id']; ?>">
                                    <?php echo htmlspecialchars($s['name'] . " (" . $s['roll_no'] . " - " . $s['class'] . ")"); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="att_date" value="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                            <option value="Leave">Leave</option>
                        </select>
                    </div>
                    <button type="submit" name="mark_attendance" class="btn btn-success">Save Attendance</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Student Homework Submissions (Only for this teacher) -->
    <div class="card p-4 shadow-sm">
        <h4 class="text-primary">Student Homework Submissions</h4>
        <div class="table-responsive">
            <table class="table table-bordered mt-2 mb-0 bg-white">
                <thead class="table-dark">
                    <tr><th>Student</th><th>Roll No</th><th>Class</th><th>Assignment</th><th>Submitted PDF</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($submissions) === 0): ?>
                        <tr><td colspan="6" class="text-center text-muted">No student submissions received yet.</td></tr>
                    <?php else: ?>
                        <?php while ($sub = mysqli_fetch_assoc($submissions)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($sub['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($sub['roll_no']); ?></td>
                                <td><?php echo htmlspecialchars($sub['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($sub['title']); ?></td>
                                <td><a href="<?php echo htmlspecialchars($sub['file_path']); ?>" target="_blank" class="btn btn-sm btn-primary">View PDF</a></td>
                                <td><?php echo htmlspecialchars($sub['submitted_at']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>