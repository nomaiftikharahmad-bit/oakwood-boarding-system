<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'parent') {
    header("Location: login.php");
    exit;
}
require_once 'config/db.php';
include 'includes/header.php';

// Fetch children linked to this parent's email
$pEmail = $_SESSION['email'];
$stmt = mysqli_prepare($conn, "SELECT id, name, roll_no, class, hostel_no, room_no FROM students WHERE parent_email = ?");
mysqli_stmt_bind_param($stmt, "s", $pEmail);
mysqli_stmt_execute($stmt);
$children = mysqli_stmt_get_result($stmt);
?>

<main class="container my-4">
    <h2 class="text-primary mb-3">Parent Portal - Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h2>

    <div class="card p-4 shadow-sm mb-4">
        <label class="form-label fw-bold">Select Child to View Attendance &amp; Fees (AJAX - No Reload)</label>
        <select id="childSelect" class="form-select">
            <option value="">-- Choose Your Child --</option>
            <?php while ($c = mysqli_fetch_assoc($children)): ?>
                <option value="<?php echo $c['id']; ?>">
                    <?php echo htmlspecialchars($c['name'] . " (" . $c['roll_no'] . " | Class: " . $c['class'] . " | " . $c['hostel_no'] . " Room: " . $c['room_no'] . ")"); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm h-100">
                <h5 class="text-primary border-bottom pb-2">Attendance Record</h5>
                <div id="attendanceOutput" class="text-muted">Select a child above.</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow-sm h-100">
                <h5 class="text-primary border-bottom pb-2">Fees Status</h5>
                <div id="feesOutput" class="text-muted">Select a child above.</div>
            </div>
        </div>
    </div>
</main>

<script>
document.getElementById('childSelect').addEventListener('change', function() {
    const sid = this.value;
    const attBox = document.getElementById('attendanceOutput');
    const feeBox = document.getElementById('feesOutput');

    if (!sid) {
        attBox.innerHTML = 'Select a child above.';
        feeBox.innerHTML = 'Select a child above.';
        return;
    }

    // Lab 13: Fetch Attendance via AJAX
    fetch('api/get_attendance.php?student_id=' + encodeURIComponent(sid))
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                attBox.innerHTML = '<p class="text-muted">No attendance records yet.</p>';
                return;
            }
            let html = '<ul class="list-group">';
            data.forEach(a => {
                const badge = a.status === 'Present' ? 'bg-success' : (a.status === 'Leave' ? 'bg-warning text-dark' : 'bg-danger');
                html += `<li class="list-group-item d-flex justify-content-between align-items-center">${a.att_date} <span class="badge ${badge}">${a.status}</span></li>`;
            });
            attBox.innerHTML = html + '</ul>';
        });

    // Lab 14: Fetch Due Fees via AJAX
    fetch('api/get_fees.php?student_id=' + encodeURIComponent(sid))
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                feeBox.innerHTML = '<p class="text-muted">No fee records found.</p>';
                return;
            }
            let html = '<ul class="list-group">';
            data.forEach(f => {
                const badge = f.status === 'Paid' ? 'bg-success' : 'bg-warning text-dark';
                html += `<li class="list-group-item d-flex justify-content-between align-items-center">${f.month} - Rs. ${f.amount} <span class="badge ${badge}">${f.status}</span></li>`;
            });
            feeBox.innerHTML = html + '</ul>';
        });
});
</script>

<?php include 'includes/footer.php'; ?>