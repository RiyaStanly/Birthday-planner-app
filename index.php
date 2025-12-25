<?php
// index.php - Landing page
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';
?>

<div class="text-center py-5">
    <h1 class="display-3 fw-bold text-primary mb-3">Plan Unforgettable Birthdays</h1>
    <p class="lead text-muted mb-5">Keep track of every celebration, set reminders, and choose beautiful themes for your loved ones.</p>
    
    <?php if (isLoggedIn()): ?>
        <a href="dashboard.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">Go to Dashboard</a>
    <?php else: ?>
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <a href="auth/register.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">Get Started</a>
            <a href="auth/login.php" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill">Login</a>
        </div>
    <?php endif; ?>
</div>

<div class="row mt-5 g-4 text-center">
    <div class="col-md-4">
        <div class="card h-100 p-4 border-0">
            <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
            <h3>Easy Tracking</h3>
            <p class="text-muted">Manage all your birthday events in one central place.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4 border-0">
            <i class="fas fa-palette fa-3x text-primary mb-3"></i>
            <h3>Beautiful Themes</h3>
            <p class="text-muted">Choose from Classic, Elegant, or Fun themes for each event.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4 border-0">
            <i class="fas fa-bell fa-3x text-primary mb-3"></i>
            <h3>Stay Reminded</h3>
            <p class="text-muted">Never miss a special day with our reminder system.</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
