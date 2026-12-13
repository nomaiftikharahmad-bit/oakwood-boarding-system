<?php
require_once 'config/db.php';
include 'includes/header.php';

$successMsg = "";
$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['student_name']);
    $age = (int)$_POST['age'];
    $class = trim($_POST['class_applying']);
    $roll_no = trim($_POST['roll_no']);
    $student_email = trim($_POST['student_email']);
    $prev_school = trim($_POST['previous_school']);
    $hostel_no = trim($_POST['hostel_no']);
    $reason = trim($_POST['reason']);
    $medical = trim($_POST['medical_history']);
    $parent_name = trim($_POST['parent_name']);
    $parent_email = trim($_POST['parent_email']);
    $parent_phone = trim($_POST['parent_phone']);
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        // Insert into students using Prepared Statement
        $stmt = mysqli_prepare($conn, "INSERT INTO students (name, age, class, roll_no, email, hostel_no, previous_school, reason, medical_history, parent_email, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sisssssssss", $name, $age, $class, $roll_no, $student_email, $hostel_no, $prev_school, $reason, $medical, $parent_email, $password_hash);
        mysqli_stmt_execute($stmt);

        $student_id = mysqli_insert_id($conn);

        // Insert into parents table
        $pStmt = mysqli_prepare($conn, "INSERT INTO parents (student_id, name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($pStmt, "issss", $student_id, $parent_name, $parent_email, $parent_phone, $password_hash);
        mysqli_stmt_execute($pStmt);

        // Create initial Due Fee record so Parent Portal has data
        $amount = ($hostel_no === "Hostel A") ? 30000 : 28000;
        $month = date("F Y");
        $fStmt = mysqli_prepare($conn, "INSERT INTO fees (student_id, month, amount, status) VALUES (?, ?, ?, 'Due')");
        mysqli_stmt_bind_param($fStmt, "isd", $student_id, $month, $amount);
        mysqli_stmt_execute($fStmt);

        $successMsg = "Welcome to Oakwood, " . htmlspecialchars($name) . "! Your Hostel: " . htmlspecialchars($hostel_no);
    } catch (mysqli_sql_exception $e) {
        $errorMsg = "Error: Roll No ya Student Email pehle se registered hai! Koi naya Roll No/Email use karein.";
    }
}
?>

<main class="container my-4">
    <h2 class="text-primary mb-3">Boarding Admission Form</h2>

    <?php if ($successMsg): ?>
        <div class="alert alert-success fs-5"><?php echo $successMsg; ?></div>
    <?php endif; ?>
    <?php if ($errorMsg): ?>
        <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <form id="admissionForm" method="POST" action="admission.php" class="card p-4 shadow-sm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Student Name *</label>
                        <input type="text" name="student_name" id="studentName" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Age (8-18) *</label>
                        <input type="number" name="age" min="8" max="18" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Class *</label>
                        <select name="class_applying" id="classApplying" class="form-select" required>
                            <option value="5th">5th</option>
                            <option value="6th">6th</option>
                            <option value="7th">7th</option>
                            <option value="8th">8th</option>
                            <option value="9th">9th</option>
                            <option value="10th">10th</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Roll No (e.g. OAK-2026-001) *</label>
                        <input type="text" name="roll_no" id="rollNo" placeholder="OAK-2026-001" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Student Login Email *</label>
                        <input type="email" name="student_email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Previous School</label>
                        <input type="text" name="previous_school" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">Hostel Preference *</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="hostel_no" value="Hostel A" required>
                            <label class="form-check-label">Hostel A</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="hostel_no" value="Hostel B" required>
                            <label class="form-check-label">Hostel B</label>
                        </div>
                        <div id="roomStatusMsg"></div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Parent Name *</label>
                        <input type="text" name="parent_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Parent Email *</label>
                        <input type="email" name="parent_email" id="parentEmail" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Parent Phone (03XXXXXXXXX) *</label>
                        <input type="tel" name="parent_phone" pattern="^03[0-9]{9}$" placeholder="03001234567" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Why do you want to join boarding? (Max 200 chars)</label>
                        <textarea name="reason" id="reasonTextarea" maxlength="200" rows="2" class="form-control"></textarea>
                        <small id="charCount" class="text-muted">0 / 200 characters</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Medical History</label>
                        <textarea name="medical_history" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Portal Password *</label>
                        <input type="password" name="password" minlength="6" class="form-control" required>
                    </div>
                </div>

                <!-- Lab 07: Fees Calculator Display -->
                <div id="feeEstimate" class="alert alert-secondary mt-3 mb-2"></div>

                <div class="d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-primary">Submit Admission</button>
                    <button type="button" id="checkMessBtn" class="btn btn-outline-warning text-dark">Check Today's Mess Menu</button>
                </div>
                <div id="todayMessResult"></div>
            </form>
        </div>

        <!-- Lab 02: Embedded Video & Murree Google Map -->
        <div class="col-lg-5">
            <div class="card p-3 shadow-sm mb-3">
                <h5>A Day in Boarding School</h5>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/cvQGqk9WvXc" title="A Day in Boarding School" allowfullscreen></iframe>
                </div>
            </div>
            <div class="card p-3 shadow-sm">
                <h5>Campus Location - Murree</h5>
                <div class="ratio ratio-16x9">
                    <iframe src="https://maps.google.com/maps?q=Murree,Pakistan&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Lab 07: LocalStorage Table -->
    <section class="mt-5">
        <h4>Recent Submissions (Saved in LocalStorage)</h4>
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr><th>Name</th><th>Roll No</th><th>Class</th><th>Hostel</th><th>Parent Email</th></tr>
            </thead>
            <tbody id="localAdmissionsBody"></tbody>
        </table>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
