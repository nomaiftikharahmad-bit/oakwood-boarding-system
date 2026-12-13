<?php $base = isset($basePath) ? $basePath : ''; ?>
<footer class="oak-footer text-white py-4 mt-5">
    <div class="container text-center">
        <h5 class="text-warning mb-1">Oakwood Boarding Institute, Murree</h5>
        <p class="mb-1 small">"Home Away From Home" | 500+ Residential Students</p>
        <?php if (isset($_SESSION['name'])): ?>
            <p class="small text-info mb-1">
                Logged in as: <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
                (Role: <?php echo htmlspecialchars(ucfirst($_SESSION['role'])); ?>
                <?php if (!empty($_SESSION['hostel_no'])) echo " | Hostel: " . htmlspecialchars($_SESSION['hostel_no']); ?>)
            </p>
        <?php endif; ?>
        <p class="mb-0 small text-secondary">&copy; <?php echo date('Y'); ?> Oakwood Boarding Institute. All Rights Reserved.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS (assets folder ke sath) -->
<script src="<?php echo $base; ?>assets/js/script.js"></script>
</body>
</html>