<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'warden') {
    header("Location: ../login.php");
    exit;
}
$basePath = "../";
require_once '../config/db.php';
include '../includes/header.php';

$msg = "";

// DELETE Student (Lab 10)
if (isset($_POST['delete_student'])) {
    $sid = (int)$_POST['student_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $sid);
    mysqli_stmt_execute($stmt);
    $msg = '<div class="alert alert-warning">Student deleted!</div>';
}

// UPDATE Room Allocation (Lab 10)
if (isset($_POST['update_room'])) {
    $sid = (int)$_POST['student_id'];
    $new_room = trim($_POST['new_room']);
    $stmt = mysqli_prepare($conn, "UPDATE students SET room_no = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_room, $sid);
    mysqli_stmt_execute($stmt);
    $msg = '<div class="alert alert-success">Room allocation updated!</div>';
}

$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<main class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">All Registered Students</h2>
        <a href="rooms.php" class="btn btn-primary">Back to Rooms</a>
    </div>
    <?php echo $msg; ?>

    <div class="table-responsive">
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Hostel</th>
                    <th>Room No</th>
                    <th>Actions (Update / Delete)</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($s = mysqli_fetch_assoc($students)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($s['roll_no']); ?></td>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td><?php echo htmlspecialchars($s['class']); ?></td>
                    <td><?php echo htmlspecialchars($s['hostel_no']); ?></td>
                    <td><?php echo htmlspecialchars($s['room_no']); ?></td>
                    <td class="d-flex gap-2">
                        <form method="POST" class="d-flex gap-1">
                            <input type="hidden" name="student_id" value="<?php echo $s['id']; ?>">
                            <input type="text" name="new_room" value="<?php echo htmlspecialchars($s['room_no']); ?>" class="form-control form-control-sm" style="width:90px;" required>
                            <button type="submit" name="update_room" class="btn btn-sm btn-warning">Update</button>
                        </form>
                        <form method="POST" onsubmit="return confirm('Delete this student?');">
                            <input type="hidden" name="student_id" value="<?php echo $s['id']; ?>">
                            <button type="submit" name="delete_student" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include '../includes/footer.php'; ?>