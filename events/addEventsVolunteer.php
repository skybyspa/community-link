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
</head>
<body>
<h1>Assign Volunteers to: <?= $event['title'] ?></h1>

<nav>
    <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="events.php">Events</a></li>
        <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
        <li><a href="../organisations/organisations.php">Organisations</a></li>
        <li><a href="../users/users.php">Users</a></li>
        <li><a href="../contact_us.php">Contact Us</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<button onclick="history.back();">Back </button><br><br>

<form method="post">
    <fieldset>
        <legend>Select Volunteers</legend>
        <?php while ($vol = $volStmt->fetchObject()): ?>
            <label>
                <input type="checkbox" name="volunteers[]" value="<?= $vol->volunteer_id ?>"
                    <?= in_array($vol->volunteer_id, $assigned) ? "checked" : "" ?>>
                <?= htmlspecialchars($vol->full_name) ?>
            </label><br>
        <?php endwhile; ?>
    </fieldset>
    <br>
    <input type="submit" value="Save">
</form>
</body>
<footer>
    <hr>
    <ul>
        <li>CommunityLink</li>
        <li>© Copyright 2025</li>
        <li><a href="../contact_us.php">Contact Us</a></li>
        <li>Powered By: Spa M. & Scott W.</li>
    </ul>
</footer>
</html>
