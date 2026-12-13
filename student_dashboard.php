<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}
require_once 'config/db.php';
include 'includes/header.php';

$student_id = (int)$_SESSION['user_id'];
$msg = "";

// Handle Homework PDF Submission (Lab 12)
if (isset($_POST['submit_hw'])) {
    $hw_id = (int)$_POST['homework_id'];
    $file = $_FILES['sub_pdf'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $msg = '<div class="alert alert-danger">Upload error! Please select a valid PDF file.</div>';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $msg = '<div class="alert alert-danger">Only PDF files allowed!</div>';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $msg = '<div class="alert alert-danger">File must be smaller than 2MB!</div>';
        } else {
            if (!is_dir("homework_submissions")) {
                mkdir("homework_submissions", 0777, true);
            }
            $newName = time() . "_sub_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($file['name']));
            $dest = "homework_submissions/" . $newName;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $stmt = mysqli_prepare($conn, "INSERT INTO submissions (homework_id, student_id, file_path) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iis", $hw_id, $student_id, $dest);
                mysqli_stmt_execute($stmt);
                $msg = '<div class="alert alert-success">Homework submitted successfully!</div>';
            } else {
                $msg = '<div class="alert alert-danger">Could not save file on server.</div>';
            }
        }
    }
}

// Fetch latest student details (including updated Room No)
$stStmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stStmt, "i", $student_id);
mysqli_stmt_execute($stStmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stStmt));

// Fetch Homework for student's class
$hwStmt = mysqli_prepare($conn, "SELECT * FROM homework WHERE class_name = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($hwStmt, "s", $student['class']);
mysqli_stmt_execute($hwStmt);
$homeworks = mysqli_stmt_get_result($hwStmt);
?>

<main class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h2 class="text-primary mb-1">Student Dashboard - <?php echo htmlspecialchars($student['name']); ?></h2>
            <p class="mb-0">
                Roll No: <strong><?php echo htmlspecialchars($student['roll_no']); ?></strong> |
                Class: <strong><?php echo htmlspecialchars($student['class']); ?></strong> |
                Hostel: <strong><?php echo htmlspecialchars($student['hostel_no']); ?></strong> |
                Room: <span class="badge bg-info text-dark"><?php echo htmlspecialchars($student['room_no']); ?></span>
            </p>
        </div>
    </div>

    <?php echo $msg; ?>

    <!-- Assigned Homework & Submission (Lab 12) -->
    <div class="card p-4 shadow-sm mb-4">
        <h4 class="text-primary">Assigned Homework &amp; PDF Submission</h4>
        <div class="table-responsive">
            <table class="table table-bordered mt-3 bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Assignment PDF</th>
                        <th>Upload Your Solution (PDF &lt; 2MB)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($homeworks) === 0): ?>
                        <tr><td colspan="4" class="text-center text-muted">No homework assigned for your class yet.</td></tr>
                    <?php else: ?>
                        <?php while ($hw = mysqli_fetch_assoc($homeworks)):
                            // Check if already submitted
                            $subStmt = mysqli_prepare($conn, "SELECT id FROM submissions WHERE homework_id = ? AND student_id = ? LIMIT 1");
                            mysqli_stmt_bind_param($subStmt, "ii", $hw['id'], $student_id);
                            mysqli_stmt_execute($subStmt);
                            $isSubmitted = mysqli_num_rows(mysqli_stmt_get_result($subStmt)) > 0;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($hw['title']); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($hw['file_path']); ?>" target="_blank" class="btn btn-sm btn-info">Download PDF</a>
                            </td>
                            <td>
                                <form method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                                    <input type="hidden" name="homework_id" value="<?php echo $hw['id']; ?>">
                                    <input type="file" name="sub_pdf" accept="application/pdf" class="form-control form-control-sm" required>
                                    <button type="submit" name="submit_hw" class="btn btn-sm btn-success">Submit</button>
                                </form>
                            </td>
                            <td>
                                <?php if ($isSubmitted): ?>
                                    <span class="badge bg-success">Submitted</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daily Timetable (Scenario Requirement) -->
    <div class="card p-4 shadow-sm">
        <h4 class="text-primary">My Daily Timetable</h4>
        <table class="table table-striped mt-2 mb-0">
            <thead class="table-dark">
                <tr><th>Time</th><th>Schedule</th></tr>
            </thead>
            <tbody>
                <tr><td>6:00 AM - 7:00 AM</td><td>Wakeup, Fajr &amp; Morning Exercise</td></tr>
                <tr><td>7:00 AM - 7:45 AM</td><td>Breakfast in Mess Hall</td></tr>
                <tr><td>8:00 AM - 1:30 PM</td><td>Regular Academic Classes</td></tr>
                <tr><td>5:00 PM - 6:30 PM</td><td>Sports &amp; Playground Activities</td></tr>
                <tr><td>7:00 PM - 8:30 PM</td><td>Evening Prep &amp; Homework</td></tr>
                <tr><td>9:00 PM</td><td>Lights Off</td></tr>
            </tbody>
        </table>
    </div>
</main>

<?php include 'includes/footer.php'; ?>