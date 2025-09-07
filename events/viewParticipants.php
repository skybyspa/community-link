<?php
/**
 * @author Spa, Scott
 * @version 1.0
 * @since 2025-07
 * IMPORTANT Please use the following structure for testing 'http://localhost/ass_3'
 * This is in accordance with ED Post #120
 */
?>

<html lang="en_AU">
<head>
    <title>Event Volunteers</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        table, th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>
<h1>View Event Participants</h1>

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

<br><br>

<?php
global $dbh;
require_once("../authentication.php");
$query = "SELECT * FROM events ORDER BY title";
$stmt = $dbh->prepare($query);
?>

<?php if ($stmt->execute() && $stmt->rowCount() > 0): ?>

    <form>
        <!-- drop down list -->
        <label for="event">Select An Event:</label>
        <select name="event_id" id="event" required>
            <option value="">== Please select an event ==</option>
            <?php while ($row = $stmt->fetchObject()): ?>
                <option value="<?= $row->event_id ?>" <?= (isset($_GET['event_id']) && $_GET['event_id'] == $row->event_id) ? "selected" : "" ?>>
                    <?= $row->title ?>
                </option>
            <?php endwhile; ?>
        </select>
        <input type="submit" value="Show Participants"/>
    </form>

<?php endif; ?>

<?php
if (!empty($_GET['event_id'])) {
    // Just display name, email, and phone is enough
    $volun_query = "
        SELECT v.volunteer_id, v.full_name, v.email, v.phone 
        FROM volunteers v
        INNER JOIN volunteer_event ve ON v.volunteer_id = ve.volunteer_id
        WHERE ve.event_id = ?
        ORDER BY v.full_name
    ";
    $volun_stmt = $dbh->prepare($volun_query);

    if ($volun_stmt->execute([$_GET['event_id']]) && $volun_stmt->rowCount() > 0) { ?>
        <p><b>Volunteers participating in this event:</b></p>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($vol = $volun_stmt->fetchObject()): ?>
                <tr>
                    <td><?=$vol->volunteer_id ?></td>
                    <td><?=$vol->full_name ?></td>
                    <td><?=$vol->email ?></td>
                    <td><?=$vol->phone ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>No volunteers participating in this event.</p>
    <?php }
}
?>
</body>
<br><br>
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


