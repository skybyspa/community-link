<?php
/**
 * @author Spa, Scott
 * @version 1.0
 * @since 2025-07
 * IMPORTANT Please use the following structure for testing 'http://localhost/ass_3'
 * This is in accordance with ED Post #120
 */
?>

<?php
global $dbh;
require_once("../authentication.php");

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}

// Get  event ID from query string
if (!isset($_GET['event_id']) || empty($_GET['event_id'])) {
    die("No event specified.");
}
$event_id = (int)$_GET['event_id'];

// If form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $dbh->beginTransaction();
        // Remove all existing assignments for this event
        $deleteStmt = $dbh->prepare("DELETE FROM volunteer_event WHERE event_id = :event_id");
        $deleteStmt->execute(['event_id' => $event_id]);

        // Insert new assignments
        if (!empty($_POST['volunteers'])) {
            $insertStmt = $dbh->prepare("INSERT INTO volunteer_event (volunteer_id, event_id) VALUES (:volunteer_id, :event_id)");
            foreach ($_POST['volunteers'] as $volunteer_id) {
                $insertStmt->execute([
                    'volunteer_id' => $volunteer_id,
                    'event_id' => $event_id
                ]);
            }
        }
        $dbh->commit();
        header("Location: events.php");
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}

// Fetch event details
$eventStmt = $dbh->prepare("SELECT title, date FROM events WHERE event_id = :event_id");
$eventStmt->execute(['event_id' => $event_id]);
$event = $eventStmt->fetch(PDO::FETCH_ASSOC);

// Fetch all volunteers
$volStmt = $dbh->query("SELECT volunteer_id, full_name FROM volunteers ORDER BY full_name");

// Fetch assigned volunteers
$assignedStmt = $dbh->prepare("SELECT volunteer_id FROM volunteer_event WHERE event_id = :event_id");
$assignedStmt->execute(['event_id' => $event_id]);
$assigned = $assignedStmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Assign Volunteers to Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

</head>
<body class="container my-4">
<h5 class="mb-4">Community Link</h5>

<nav class="navbar bg-body-tertiary">
    <ul class="nav nav-pills w-100">
        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="../events/events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="../volunteers/volunteers.php">Volunteers</a></li>
        <li class="nav-item"><a class="nav-link" href="../organisations/organisations.php">Organisations</a></li>
        <li class="nav-item"><a class="nav-link" href="../users/users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link" href="../contact_us.php">Contact Us</a></li>
        <!-- messages, logout right-aligned -->
        <li class="nav-item ms-auto"><a class="nav-link" href="../messages/view_messages.php">Messages</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<h1>Assign Volunteers: <?= $event['title'] ?></h1>

<br><br>
<button onclick="history.back();" class="btn btn-secondary">Back </button><br><br>

<form method="post" class="bg-body-tertiary p-4 rounded">
    <fieldset>
        <legend class="h5 mb-3">Select Volunteers</legend>
        <?php while ($vol = $volStmt->fetchObject()): ?>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="volunteers[]"
                       value="<?= $vol->volunteer_id ?>"
                    <?= in_array($vol->volunteer_id, $assigned) ? "checked" : "" ?>
                       id="vol_<?= $vol->volunteer_id ?>">
                <label class="form-check-label" for="vol_<?= $vol->volunteer_id ?>">
                    <?= htmlspecialchars($vol->full_name) ?>
                </label>
            </div>
        <?php endwhile; ?>
    </fieldset>

    <button type="submit" class="btn btn-primary mt-3">Save</button>
</form>

<br><br>
</body>
<footer class="text-center mt-5 pt-3 border-top">
    <ul class="list-inline">
        <li class="list-inline"> Community Link</li>
        <li class="list-inline">© Copyright 2025</li>
        <li class="list-inline"><a href="../contact_us.php">Contact Us</a></li>
        <li class="list-inline">Powered by: Spa M., Scott W.</li>
    </ul>
</footer>
</html>
