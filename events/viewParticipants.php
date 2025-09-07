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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Volunteers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 0.5rem;
        }
        th {
            background-color: #f8f9fa;
        }
    </style>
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
        <li class="nav-item ms-auto"><a class="nav-link active" href="../messages/view_messages.php">Messages</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<h1>View Event Participants</h1>

<br><br>
<button onclick="history.back();" class="btn btn-secondary">Back </button>

<br><br>

<?php
global $dbh;
require_once("../authentication.php");

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}

$query = "SELECT * FROM events ORDER BY title";
$stmt = $dbh->prepare($query);
?>

<?php if ($stmt->execute() && $stmt->rowCount() > 0): ?>

    <form class="bg-body-tertiary p-4 rounded">
        <div class="mb-3">
            <label for="event" class="form-label">Select An Event:</label>
            <select name="event_id" id="event" class="form-select" required>
                <option value="">== Please select an event ==</option>
                <?php while ($row = $stmt->fetchObject()): ?>
                    <option value="<?= $row->event_id ?>"
                        <?= (isset($_GET['event_id']) && $_GET['event_id'] == $row->event_id) ? "selected" : "" ?>>
                        <?= $row->title ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Show Volunteers</button>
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
        <div class="table-responsive bg-light p-3">
            <table class="table mb-0">
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Full Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($vol = $volun_stmt->fetchObject()): ?>
                    <tr>
                        <td scope="row"><?= $vol->volunteer_id ?></td>
                        <td><?= $vol->full_name ?></td>
                        <td><?= $vol->email ?></td>
                        <td><?= $vol->phone ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>No volunteers participating in this event.</p>
    <?php }
}
?>
</body>
<br><br>
<footer class="text-center mt-5 pt-3 border-top">
    <ul class="list-inline">
        <li class="list-inline"> Community Link</li>
        <li class="list-inline">© Copyright 2025</li>
        <li class="list-inline"><a href="../contact_us.php">Contact Us</a></li>
        <li class="list-inline">Powered by: Spa M., Scott W.</li>
    </ul>
</footer>
</html>


