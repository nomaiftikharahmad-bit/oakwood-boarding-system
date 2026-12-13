<?php include 'includes/header.php'; ?>

<main class="container my-4">
    <!-- Lab 05: Alerts -->
    <div class="alert alert-danger d-flex justify-content-between align-items-center" role="alert">
        <span><strong>Alert:</strong> Fees Due - Last Date 30th Oct!</span>
        <span class="badge bg-dark">Room Full Notice: Hostel A - Room 102 is Full</span>
    </div>

    <!-- Lab 05: Bootstrap Carousel -->
    <div id="campusCarousel" class="carousel slide mb-4 shadow rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1200&h=400&q=80" class="d-block w-100" alt="Hostel Building">
                <div class="carousel-caption bg-dark bg-opacity-50 rounded">
                    <h5>Modern Residential Hostels in Murree</h5>
                    <p>Safe, heated, and disciplined campus for 500+ students.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1200&h=400&q=80" class="d-block w-100" alt="Classrooms">
                <div class="carousel-caption bg-dark bg-opacity-50 rounded">
                    <h5>Smart Classrooms & Labs</h5>
                    <p>Dedicated academic environment for Grades 5 to 10.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=1200&h=400&q=80" class="d-block w-100" alt="Playground">
                <div class="carousel-caption bg-dark bg-opacity-50 rounded">
                    <h5>Sports & Playground</h5>
                    <p>Daily evening sports for physical fitness and teamwork.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#campusCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#campusCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Lab 14: Notice Board via AJAX Fetch -->
    <section class="mb-5">
        <h3 class="text-primary border-bottom pb-2">Live Campus Notice Board</h3>
        <div id="noticeBoard">Loading notices...</div>
    </section>

    <!-- Lab 01 & 03: Hostels & Room Card (Box Model) -->
    <section class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title text-primary">Our 3 Residential Hostels</h3>
                    <ul class="list-group list-group-flush mt-3">
                        <li class="list-group-item"><strong>1. Hostel A (Chinar Wing)</strong> - Senior Students</li>
                        <li class="list-group-item"><strong>2. Hostel B (Pine Wing)</strong> - Junior Students</li>
                        <li class="list-group-item"><strong>3. Hostel C (Iqbal Wing)</strong> - Honor Scholars</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="room-card">
                <h4 class="text-primary">Sample Room Card: Room 101</h4>
                <p><strong>Capacity:</strong> 3 Students</p>
                <p><strong>Facilities:</strong> Bed, Cupboard, Study Table, Heater</p>
                <a href="admission.php" class="btn btn-primary btn-sm">Apply for Room</a>
            </div>
        </div>
    </section>

    <!-- Lab 01: Daily Routine HTML Table -->
    <section class="mb-4">
        <h3 class="text-primary mb-3">Boarding Daily Routine</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped shadow-sm bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Time</th>
                        <th>Activity</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>6:00 AM</td><td>Wakeup & Morning Prayer</td></tr>
                    <tr><td>7:00 AM</td><td>Breakfast in Mess Hall</td></tr>
                    <tr><td>8:00 AM</td><td>Academic Classes</td></tr>
                    <tr><td>6:00 PM</td><td>Evening Sports & Games</td></tr>
                    <tr><td>9:00 PM</td><td>Lights Off</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>