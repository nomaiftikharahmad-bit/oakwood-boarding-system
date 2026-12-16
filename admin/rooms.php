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

// Create New Room (Lab 10)
if (isset($_POST['create_room'])) {
    $hostel_id = (int)$_POST['hostel_id'];
    $room_no = trim($_POST['room_no']);
    $capacity = (int)$_POST['capacity'];
    $stmt = mysqli_prepare($conn, "INSERT INTO rooms (hostel_id, room_no, capacity, occupied) VALUES (?, ?, ?, 0)");
    mysqli_stmt_bind_param($stmt, "isi", $hostel_id, $room_no, $capacity);
    mysqli_stmt_execute($stmt);
    $msg = '<div class="alert alert-success">New room created!</div>';
}

// Assign Student to Room (Lab 10)
if (isset($_POST['assign_room'])) {
    $student_id = (int)$_POST['student_id'];
    $room_id = (int)$_POST['room_id'];

    $rStmt = mysqli_prepare($conn, "SELECT r.*, h.hostel_name FROM rooms r JOIN hostels h ON r.hostel_id = h.id WHERE r.id = ?");
    mysqli_stmt_bind_param($rStmt, "i", $room_id);
    mysqli_stmt_execute($rStmt);
    $room = mysqli_fetch_assoc(mysqli_stmt_get_result($rStmt));

    if ($room && $room['occupied'] >= $room['capacity']) {
        $msg = '<div class="alert alert-danger">Room Full! Allocation disabled.</div>';
    } elseif ($room) {
        $uStmt = mysqli_prepare($conn, "UPDATE students SET hostel_no = ?, room_no = ? WHERE id = ?");
        mysqli_stmt_bind_param($uStmt, "ssi", $room['hostel_name'], $room['room_no'], $student_id);
        mysqli_stmt_execute($uStmt);

        $incStmt = mysqli_prepare($conn, "UPDATE rooms SET occupied = occupied + 1 WHERE id = ?");
        mysqli_stmt_bind_param($incStmt, "i", $room_id);
        mysqli_stmt_execute($incStmt);
        $msg = '<div class="alert alert-success">Student assigned to Room ' . htmlspecialchars($room['room_no']) . '!</div>';
    }
}

$hostels = mysqli_query($conn, "SELECT * FROM hostels");
$rooms = mysqli_query($conn, "SELECT r.*, h.hostel_name FROM rooms r JOIN hostels h ON r.hostel_id = h.id");
$roomsDropdown = mysqli_query($conn, "SELECT r.*, h.hostel_name FROM rooms r JOIN hostels h ON r.hostel_id = h.id");
$students = mysqli_query($conn, "SELECT id, name, roll_no, room_no FROM students");
?>

<main class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h2 class="text-primary mb-0">Warden Panel - Room Management</h2>
        <div class="d-flex gap-2">
            <a href="notices_fees.php" class="btn btn-warning text-dark fw-semibold">Notices &amp; Fees</a>
            <a href="view_students.php" class="btn btn-dark">View / Edit / Delete Students</a>
        </div>
    </div>
    <?php echo $msg; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5>Create New Room</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label>Hostel</label>
                        <select name="hostel_id" class="form-select" required>
                            <?php while ($h = mysqli_fetch_assoc($hostels)): ?>
                                <option value="<?php echo $h['id']; ?>"><?php echo htmlspecialchars($h['hostel_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Room No</label>
                        <input type="text" name="room_no" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label>Capacity</label>
                        <input type="number" name="capacity" min="1" value="3" class="form-control" required>
                    </div>
                    <button type="submit" name="create_room" class="btn btn-primary btn-sm">Create Room</button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5>Assign Student to Room</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label>Select Student</label>
                        <select name="student_id" class="form-select" required>
                            <?php while ($s = mysqli_fetch_assoc($students)): ?>
                                <option value="<?php echo $s['id']; ?>">
                                    <?php echo htmlspecialchars($s['name'] . " (" . $s['roll_no'] . ") - Current: " . $s['room_no']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Select Room</label>
                        <select name="room_id" class="form-select" required>
                            <?php while ($rd = mysqli_fetch_assoc($roomsDropdown)):
                                $isFull = ($rd['occupied'] >= $rd['capacity']); ?>
                                <option value="<?php echo $rd['id']; ?>" <?php echo $isFull ? 'disabled' : ''; ?>>
                                    <?php echo htmlspecialchars($rd['hostel_name'] . " - Room " . $rd['room_no'] . " (" . $rd['occupied'] . "/" . $rd['capacity'] . ")"); ?>
                                    <?php echo $isFull ? ' - ROOM FULL' : ''; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="assign_room" class="btn btn-success btn-sm">Assign Room</button>
                </form>
            </div>
        </div>
    </div>

    <h4>All Hostel Rooms</h4>
    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr><th>Hostel</th><th>Room No</th><th>Capacity</th><th>Occupied</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php while ($r = mysqli_fetch_assoc($rooms)): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['hostel_name']); ?></td>
                <td><?php echo htmlspecialchars($r['room_no']); ?></td>
                <td><?php echo $r['capacity']; ?></td>
                <td><?php echo $r['occupied']; ?></td>
                <td>
                    <?php if ($r['occupied'] >= $r['capacity']): ?>
                        <span class="badge bg-danger">Room Full</span>
                    <?php else: ?>
                        <span class="badge bg-success">Available</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>