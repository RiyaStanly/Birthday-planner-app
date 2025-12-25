<?php
// create.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

requireLogin();

$themes = $pdo->query("SELECT * FROM themes")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'])) {
        die("CSRF validation failed.");
    }

    $name = trim($_POST['celebrant_name'] ?? '');
    $date = $_POST['event_date'] ?? '';
    $time = $_POST['event_time'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $theme_id = $_POST['theme_id'] ?? '';
    $guests = (int)($_POST['guests_count'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $reminder = isset($_POST['reminder_enabled']) ? 1 : 0;

    if (empty($name)) $errors[] = "Celebrant name is required.";
    if (empty($date)) $errors[] = "Date is required.";
    if (empty($venue)) $errors[] = "Venue is required.";
    if (empty($theme_id)) $errors[] = "Please select a theme.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO events (user_id, theme_id, celebrant_name, event_date, event_time, venue, guests_count, notes, reminder_enabled) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        try {
            $stmt->execute([$_SESSION['user_id'], $theme_id, $name, $date, $time, $venue, $guests, $notes, $reminder]);
            header("Location: /dashboard.php?success=Event created successfully!");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Failed to create event: " . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h2 class="mb-4">Create New Birthday Event</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0"><?php foreach($errors as $error) echo "<li>".htmlspecialchars($error)."</li>"; ?></ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <?php csrfInput(); ?>
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Celebrant Name</label>
                        <input type="text" name="celebrant_name" class="form-control" placeholder="Who are we celebrating?" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Date</label>
                        <input type="date" name="event_date" class="form-control" value="<?php echo htmlspecialchars($date ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Time</label>
                        <input type="time" name="event_time" class="form-control" value="<?php echo htmlspecialchars($time ?? '18:00'); ?>" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Venue / Location</label>
                        <input type="text" name="venue" class="form-control" placeholder="Where is it happening?" value="<?php echo htmlspecialchars($venue ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Theme</label>
                        <select name="theme_id" class="form-select" required>
                            <option value="">Select a theme</option>
                            <?php foreach ($themes as $theme): ?>
                                <option value="<?php echo $theme['id']; ?>" <?php echo ($theme_id ?? '') == $theme['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($theme['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Expected Guests</label>
                        <input type="number" name="guests_count" class="form-control" value="<?php echo htmlspecialchars($guests ?? 0); ?>">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($notes ?? ''); ?></textarea>
                    </div>
                    <div class="col-md-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="reminder_enabled" id="reminderRef" <?php echo ($reminder ?? 0) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="reminderRef">Enable Reminder</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Create Event</button>
                    <a href="/dashboard.php" class="btn btn-light ms-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
