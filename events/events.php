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

$event_stmt = $dbh->prepare("
    SELECT e.event_id, e.title, e.location, e.description, e.date, o.org_name AS org_name
    FROM events e
    JOIN organisations o ON e.org_id = o.org_id;");
$event_stmt->execute();

// return as associative array
$event = $event_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <title>List Volunteers</title>

    <style>
        table, tr, th, td {
            border: 1px black solid;
        }
    </style>
</head>
<body>

<h1>Community Link</h1>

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

<button onclick="history.back();">Back </button>
<button><a href="addEvents.php">Add new event</a></button>
<button><a href="viewParticipants.php">View participants</a></button>

<br><br>

<h2>Events</h2>
<table class="table">
    <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Title</th>
        <th scope="col">Location</th>
        <th scope="col">Description</th>
        <th scope="col">Date</th>
        <th scope="col">Host Organisation</th>
        <th scope="col">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $event_stmt->fetchObject()): ?>
    <tr>
        <th scope="row"><?= $row->event_id ?></th>
        <td class="title"><?= $row->title ?></td>
        <td><?= $row->location ?></td>
        <td><?= $row->description ?></td>
        <td><?=$row->date ?></td>
        <td><?=$row->org_name ?></td>
        <td><a href="updateEvents.php?event_id=<?= $row->event_id ?>">Update</a> <br> <a href="delete.php?event_id=<?=$row->event_id ?>" class="delete-org">Delete</a> <br> <a href="addEventsVolunteer.php?event_id=<?= $event['event_id'] ?>">Volunteers</a></td>
    </tr>
    </tbody>
    <?php endwhile; ?>
</table>

<br><br>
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

