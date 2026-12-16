<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = isset($basePath) ? $basePath : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oakwood Boarding Institute - Home Away From Home</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark oak-navbar">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo $base; ?>index.php">
                <span class="logo-badge me-2">OB</span>
                <div>
                    <div class="brand-title">Oakwood Boarding</div>
                    <small class="tagline">Home Away From Home</small>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>about_hostel.php">About Hostel Life</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>faculty.php">Faculty</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>admission.php">Admissions</a></li>

                    <?php if (isset($_SESSION['role'])): ?>
                        <?php
                        $dashUrl = $base . "login.php";
                        if ($_SESSION['role'] === 'student') $dashUrl = $base . "student_dashboard.php";
                        elseif ($_SESSION['role'] === 'parent') $dashUrl = $base . "parent_dashboard.php";
                        elseif ($_SESSION['role'] === 'warden') $dashUrl = $base . "admin/rooms.php";
                        elseif ($_SESSION['role'] === 'teacher') $dashUrl = $base . "teacher_dashboard.php";
                        ?>
                        <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="<?php echo $dashUrl; ?>">Dashboard</a></li>
                        <li class="nav-item ms-lg-2">
                            <span class="badge bg-warning text-dark">
                                <?php echo htmlspecialchars($_SESSION['name']); ?>
                                <?php if (!empty($_SESSION['hostel_no'])) echo " | " . htmlspecialchars($_SESSION['hostel_no']); ?>
                            </span>
                        </li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-sm btn-outline-light" href="<?php echo $base; ?>logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2"><a class="btn btn-sm btn-warning text-dark fw-semibold" href="<?php echo $base; ?>login.php">Portal Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>