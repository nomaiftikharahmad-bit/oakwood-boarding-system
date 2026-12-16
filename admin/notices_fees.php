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

// Post New Notice (Live Notice Board on Home Page)
if (isset($_POST['add_notice'])) {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $message = trim($_POST['message']);
    $stmt = mysqli_prepare($conn, "INSERT INTO notices (title, category, message) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $title, $category, $message);
    mysqli_stmt_execute($stmt);
    $msg = '<div class="alert alert-success">Notice published! It is now live on the Home Page.</div>';
}

// Mark Fee as Paid
if (isset($_POST['mark_paid'])) {
    $fee_id = (int)$_POST['fee_id'];
    $stmt = mysqli_prepare($conn, "UPDATE fees SET status = 'Paid' WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $fee_id);
    mysqli_stmt_execute($stmt);
    $msg = '<div class="alert alert-success">Fee marked as Paid! Parent Portal updated.</div>';
}

$fees = mysqli_query($conn, "SELECT f.*, s.name, s.roll_no FROM fees f JOIN students s ON f.student_id = s.id ORDER BY f.id DESC");
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY id DESC LIMIT 10");
?>

<main class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">Warden Panel - Notices &amp; Fees</h2>
        <a href="rooms.php" class="btn btn-primary">Back to Rooms</a>
    </div>
    <?php echo $msg; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-5">
            <div class="card p-3 shadow-sm">
                <h5>Post New Campus Notice</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="Hostel">Hostel</option>
                            <option value="Mess">Mess</option>
                            <option value="Academic">Academic</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" name="add_notice" class="btn btn-primary btn-sm">Publish Notice</button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card p-3 shadow-sm">
                <h5>Student Fees Management</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="table-dark">
                            <tr><th>Student</th><th>Month</th><th>Amount</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($f = mysqli_fetch_assoc($fees)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($f['name'] . " (" . $f['roll_no'] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($f['month']); ?></td>
                                <td>Rs. <?php echo htmlspecialchars($f['amount']); ?></td>
                                <td>
                                    <span class="badge <?php echo $f['status'] === 'Paid' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?php echo htmlspecialchars($f['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($f['status'] === 'Due'): ?>
                                        <form method="POST">
                                            <input type="hidden" name="fee_id" value="<?php echo $f['id']; ?>">
                                            <button type="submit" name="mark_paid" class="btn btn-success btn-sm">Mark Paid</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted small">Cleared</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3 shadow-sm">
        <h5>Recent Published Notices</h5>
        <ul class="list-group list-group-flush">
            <?php while ($n = mysqli_fetch_assoc($notices)): ?>
                <li class="list-group-item">
                    <span class="badge bg-primary me-2"><?php echo htmlspecialchars($n['category']); ?></span>
                    <strong><?php echo htmlspecialchars($n['title']); ?>:</strong> <?php echo htmlspecialchars($n['message']); ?>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</main>

<?php include '../includes/footer.php'; ?>