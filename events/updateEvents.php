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

if (empty($_GET['event_id'])) {
    header('Location: events.php');
}

$event_id = $_GET['event_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query = "UPDATE events 
        SET title = :title,
        date = :date,
        location = :location,
        description = :description,
        org_id = :org_id
        WHERE event_id = :event_id";

    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();

    try {
        $array = [
            ':title' => $_POST['title'],
            ':date' => $_POST['date'],
            ':location' => $_POST['location'],
            ':description' => $_POST['description'],
            ':org_id' => $_POST['org_id'],
            'event_id' => $event_id
        ];
        $stmt->execute($array);
        $dbh->commit();
        echo "<h2>Update success</h2>";
        header('Location: events.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}
$event_stmt = $dbh->prepare("SELECT * FROM events WHERE event_id = :event_id");
$event_stmt->execute([':event_id' => $event_id]);
$event = $event_stmt->fetchObject();

$org_stmt = $dbh->prepare("SELECT * FROM organisations ORDER BY org_name");
$org_stmt->execute();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Event</title>
</head>
<body>
<h1>Update Event</h1>

<nav>
    <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="../events/events.php">Events</a></li>
        <li><a href="volunteers.php">Volunteers</a></li>
        <li><a href="../organisations/organisations.php">Organisations</a></li>
        <li><a href="../users/users.php">Users</a></li>
        <li><a href="../contact_us.php">Contact Us</a></li>
    </ul>
</nav>

<br><br>

<form method="post">
    <label for="title">Event Name:</label><br>
    <input type="text" maxlength="128" id="title" name="title" value="<?=$event->title ?>" required><br>

    <label for="location">Location:</label><br>
    <input type="text" id="location" name="location" value="<?=$event->location ?>"required><br><br>

    <label for="description">Description:</label><br>
    <textarea id="description" name="description" cols="40" rows="5"><?=$event->description ?></textarea><br><br>

    <label for="date">Date:</label><br>
    <input type="date" id="date" name="date"  value="<?=$event->date ?>"required><br><br>

    <label for="orga_id">Organisation:</label><br>
    <select id="org_id" name="org_id" required>
        <option value="">== Please select an organisation ==</option>
        <?php
        if ($org_stmt->execute() && $org_stmt->rowCount() > 0):
            while ($org = $org_stmt->fetchObject()):
                $selected = (isset($_GET['org_id']) && $_GET['org_id'] == $org->org_id) ? "selected" : "";
                ?>
                <option value="<?= $org->org_id ?>" <?= $selected ?>><?= $org->org_name ?></option>
            <?php
            endwhile;
        endif;
        ?>
    </select><br><br>

    <br>

    <input type="submit" value="Update"><br><br>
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
