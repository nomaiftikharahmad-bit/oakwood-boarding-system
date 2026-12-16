<?php
require_once 'config/db.php';
include 'includes/header.php';

$teachers = mysqli_query($conn, "SELECT name, subject, email FROM teachers ORDER BY name ASC");
$hostels = mysqli_query($conn, "SELECT hostel_name, warden_name FROM hostels ORDER BY id ASC");
?>

<main class="container my-5">
    <div class="text-center mb-4">
        <h2 class="text-primary">Our Faculty &amp; Hostel Administration</h2>
        <p class="text-muted">Dedicated teaching faculty and residential wardens at Oakwood Boarding Institute, Murree.</p>
    </div>

    <!-- Teaching Faculty Section -->
    <section class="mb-5">
        <h4 class="border-bottom pb-2 mb-3 text-primary">Academic Teaching Faculty</h4>
        <div class="row g-4">
            <?php while ($t = mysqli_fetch_assoc($teachers)): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-top border-4 border-warning">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?php echo htmlspecialchars($t['name']); ?></h5>
                            <p class="mb-1"><strong>Subject:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($t['subject']); ?></span></p>
                            <p class="mb-0 small text-muted"><strong>Official Email:</strong> <?php echo htmlspecialchars($t['email']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Hostel Wardens Section -->
    <section>
        <h4 class="border-bottom pb-2 mb-3 text-primary">Hostel Wardens</h4>
        <div class="row g-4">
            <?php while ($h = mysqli_fetch_assoc($hostels)): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-start border-4 border-primary">
                        <div class="card-body">
                            <h5 class="card-title text-dark"><?php echo htmlspecialchars($h['warden_name']); ?></h5>
                            <p class="mb-0 text-muted"><strong>Assigned Wing:</strong> <?php echo htmlspecialchars($h['hostel_name']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>