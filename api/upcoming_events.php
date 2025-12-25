<?php
// api/upcoming_events.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    exit("Unauthorized");
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Fetch next 3 upcoming events
$stmt = $pdo->prepare("SELECT e.*, t.name as theme_name 
                     FROM events e 
                     JOIN themes t ON e.theme_id = t.id 
                     WHERE e.user_id = ? AND e.event_date >= ?
                     ORDER BY e.event_date ASC, e.event_time ASC
                     LIMIT 3");
$stmt->execute([$user_id, $today]);
$events = $stmt->fetchAll();

if (empty($events)) {
    echo '<div class="alert alert-light border text-center">No upcoming events soon.</div>';
    exit;
}
?>

<h4 class="mb-3 text-primary"><i class="fas fa-bolt me-2"></i>Upcoming Soon</h4>
<div class="row g-3">
    <?php foreach ($events as $event): ?>
        <?php 
            $days_left = ceil((strtotime($event['event_date']) - time()) / 86400); 
            $badge_class = ($days_left <= 7) ? 'bg-danger' : 'bg-success';
        ?>
        <div class="col-md-4">
            <div class="card bg-white border-primary border-opacity-25 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($event['celebrant_name']); ?></h6>
                        <span class="badge <?php echo $badge_class; ?>">
                            <?php echo ($days_left <= 0) ? 'Today!' : $days_left . ' days left'; ?>
                        </span>
                    </div>
                    <p class="small text-muted mb-0">
                        <i class="far fa-calendar-alt me-1"></i><?php echo date('M d', strtotime($event['event_date'])); ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
