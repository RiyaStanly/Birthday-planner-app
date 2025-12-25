<?php
// view.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: /dashboard.php");
    exit;
}

// Fetch event with theme class
$stmt = $pdo->prepare("SELECT e.*, t.name as theme_name, t.css_class 
                     FROM events e 
                     JOIN themes t ON e.theme_id = t.id 
                     WHERE e.id = ? AND e.user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$event = $stmt->fetch();

if (!$event) {
    die("Event not found or access denied.");
}

include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card overflow-hidden">
            <!-- Theme Banner -->
            <div class="theme-banner <?php echo htmlspecialchars($event['css_class']); ?>">
                 <?php echo htmlspecialchars($event['celebrant_name']); ?>'s Birthday
            </div>
            
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-7">
                        <h3 class="fw-bold mb-4">Event Details</h3>
                        
                        <div class="mb-4">
                            <label class="text-muted small text-uppercase fw-bold">Theme</label>
                            <p class="fs-5"><span class="badge bg-secondary"><?php echo htmlspecialchars($event['theme_name']); ?></span></p>
                        </div>

                        <div class="mb-4">
                            <label class="text-muted small text-uppercase fw-bold">Venue</label>
                            <p class="fs-5"><i class="fas fa-map-marker-alt text-primary me-2"></i><?php echo htmlspecialchars($event['venue']); ?></p>
                        </div>

                        <?php if ($event['notes']): ?>
                            <div class="mb-4">
                                <label class="text-muted small text-uppercase fw-bold">Special Notes</label>
                                <div class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($event['notes'])); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-5">
                        <div class="bg-light p-4 rounded text-center mb-4">
                            <h4 class="mb-3">Event Countdown</h4>
                            <div id="countdown-timer" class="display-6 fw-bold text-primary" 
                                 data-date="<?php echo $event['event_date']; ?>" 
                                 data-time="<?php echo $event['event_time']; ?>">
                                 Calculating...
                            </div>
                        </div>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                                <span><i class="far fa-calendar me-2"></i>Date</span>
                                <span class="fw-bold"><?php echo date('F d, Y', strtotime($event['event_date'])); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                                <span><i class="far fa-clock me-2"></i>Time</span>
                                <span class="fw-bold"><?php echo date('h:i A', strtotime($event['event_time'])); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                                <span><i class="fas fa-users me-2"></i>Guest Count</span>
                                <span class="fw-bold"><?php echo htmlspecialchars($event['guests_count']); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                                <span><i class="fas fa-bell me-2"></i>Reminder</span>
                                <span class="badge <?php echo $event['reminder_enabled'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $event['reminder_enabled'] ? 'Enabled' : 'Disabled'; ?>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-top">
                    <a href="/dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                    <a href="/events/edit.php?id=<?php echo $event['id']; ?>" class="btn btn-primary px-4 ms-2">Edit Details</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
