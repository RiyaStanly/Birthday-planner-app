<?php
// dashboard.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Filter and Sort Logic
$search = $_GET['search'] ?? '';
$theme_filter = $_GET['theme'] ?? '';
$sort = $_GET['sort'] ?? 'upcoming';

$query = "SELECT e.*, t.name as theme_name 
          FROM events e 
          JOIN themes t ON e.theme_id = t.id 
          WHERE e.user_id = :user_id";

$params = [':user_id' => $user_id];

if ($search) {
    $query .= " AND (e.celebrant_name LIKE :search OR e.venue LIKE :search)";
    $params[':search'] = "%$search%";
}

if ($theme_filter) {
    $query .= " AND e.theme_id = :theme_id";
    $params[':theme_id'] = $theme_filter;
}

if ($sort === 'upcoming') {
    $query .= " ORDER BY e.event_date ASC, e.event_time ASC";
} else {
    $query .= " ORDER BY e.created_at DESC";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Get themes for filter dropdown
$themes = $pdo->query("SELECT * FROM themes")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">My Dashboard</h2>
    <a href="/events/create.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Create Event</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo htmlspecialchars($_GET['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or venue..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="theme" class="form-select">
                    <option value="">All Themes</option>
                    <?php foreach ($themes as $theme): ?>
                        <option value="<?php echo $theme['id']; ?>" <?php echo $theme_filter == $theme['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($theme['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="upcoming" <?php echo $sort == 'upcoming' ? 'selected' : ''; ?>>Upcoming First</option>
                    <option value="recent" <?php echo $sort == 'recent' ? 'selected' : ''; ?>>Recently Added</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Upcoming Events Real-time Section -->
<div id="upcoming-events-container" class="mb-5">
    <!-- This will be populated by AJAX -->
    <div class="text-center py-4">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

<h3 class="mb-3">All Events</h3>
<div class="row g-4">
    <?php if (empty($events)): ?>
        <div class="col-12 text-center py-5">
            <p class="text-muted">No events found. Start by creating one!</p>
        </div>
    <?php else: ?>
        <?php foreach ($events as $event): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span class="badge bg-info mb-2"><?php echo htmlspecialchars($event['theme_name']); ?></span>
                            <?php if ($event['reminder_enabled']): ?>
                                <i class="fas fa-bell text-warning"></i>
                            <?php endif; ?>
                        </div>
                        <h4 class="card-title fw-bold"><?php echo htmlspecialchars($event['celebrant_name']); ?>'s Birthday</h4>
                        <p class="card-text text-muted mb-1">
                            <i class="far fa-calendar-alt me-2"></i><?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                        </p>
                        <p class="card-text text-muted mb-1">
                            <i class="far fa-clock me-2"></i><?php echo date('h:i A', strtotime($event['event_time'])); ?>
                        </p>
                        <p class="card-text text-muted mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($event['venue']); ?>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 d-flex gap-2">
                        <a href="/events/view.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary flex-grow-1">View</a>
                        <a href="/events/edit.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                        <a href="/events/delete.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this event?')"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
