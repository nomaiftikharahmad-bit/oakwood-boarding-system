<?php
require_once 'config/db.php';
include 'includes/header.php';
$messResult = mysqli_query($conn, "SELECT * FROM mess_menu");
?>

<main class="container my-4">
    <h2 class="text-primary mb-3">About Hostel Life at Oakwood</h2>

    <!-- Lab 04: Flexbox Facility Cards -->
    <section class="mb-5">
        <h4 class="mb-3">Hostel Facilities</h4>
        <div class="facility-flex">
            <div class="facility-card">
                <h5>24/7 Warden Supervision</h5>
                <p>Dedicated wardens ensure student safety, discipline, and health care.</p>
            </div>
            <div class="facility-card">
                <h5>Hygienic Mess & Dining</h5>
                <p>Freshly cooked nutritious meals 3 times a day with weekly menu variety.</p>
            </div>
            <div class="facility-card">
                <h5>Study Halls & High-Speed Wi-Fi</h5>
                <p>Quiet study rooms for evening homework preparation.</p>
            </div>
        </div>
    </section>

    <!-- Lab 13 Task 2: AJAX Mess Menu Filter -->
    <section class="card p-4 shadow-sm mb-5">
        <h4 class="text-primary">Check Specific Day Menu (AJAX)</h4>
        <div class="row align-items-center g-2">
            <div class="col-md-4">
                <select id="daySelect" class="form-select">
                    <option value="">-- Select a Day --</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                    <option value="Sunday">Sunday</option>
                </select>
            </div>
            <div class="col-md-8" id="ajaxMessResult">
                <span class="text-muted">Select a day to load menu without page reload.</span>
            </div>
        </div>
    </section>

    <!-- Lab 04: 7-Column CSS Grid Weekly Mess Menu -->
    <section>
        <h4 class="mb-3">Weekly Mess Menu</h4>
        <div class="mess-grid">
            <?php while ($row = mysqli_fetch_assoc($messResult)): ?>
                <div class="mess-day-card">
                    <h6><?php echo htmlspecialchars($row['day']); ?></h6>
                    <p><strong>Breakfast:</strong> <?php echo htmlspecialchars($row['breakfast']); ?></p>
                    <p><strong>Lunch:</strong> <?php echo htmlspecialchars($row['lunch']); ?></p>
                    <p class="mb-0"><strong>Dinner:</strong> <?php echo htmlspecialchars($row['dinner']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<script>
document.getElementById('daySelect').addEventListener('change', function() {
    const day = this.value;
    const output = document.getElementById('ajaxMessResult');
    if (!day) {
        output.innerHTML = '<span class="text-muted">Select a day to load menu.</span>';
        return;
    }
    fetch('api/get_mess.php?day=' + encodeURIComponent(day))
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                output.innerHTML = `<div class="alert alert-danger mb-0">${data.error}</div>`;
            } else {
                output.innerHTML = `
                    <div class="alert alert-success mb-0">
                        <strong>${data.day}:</strong> Breakfast: ${data.breakfast} | Lunch: ${data.lunch} | Dinner: ${data.dinner}
                    </div>`;
            }
        });
});
</script>

<?php include 'includes/footer.php'; ?>