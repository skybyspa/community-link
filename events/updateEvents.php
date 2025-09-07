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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body class="container my-4">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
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
<h1>Update Event <?=$event->title ?></h1>
<br><br>
<button onclick="history.back();" class="btn btn-secondary">Back </button>
<br><br>

<form method="post" class="bg-body-tertiary p-4 rounded">
    <div class="mb-3">
        <label for="title" class="form-label">Event Name:</label>
        <input type="text" maxlength="128" id="title" name="title"
               value="<?= $event->title ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="location" class="form-label">Location:</label>
        <input type="text" id="location" name="location"
               value="<?= $event->location ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description:</label>
        <textarea id="description" name="description" rows="5"
                  class="form-control"><?= $event->description ?></textarea>
    </div>

    <div class="mb-3">
        <label for="date" class="form-label">Date:</label>
        <input type="date" id="date" name="date" value="<?= $event->date ?>"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="org_id" class="form-label">Organisation:</label>
        <select id="org_id" name="org_id" class="form-select" required>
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
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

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
