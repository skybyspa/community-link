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

$volun_stmt = $dbh->prepare("SELECT * FROM `volunteers`");
$volun_stmt->execute();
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
        <li><a href="../events/events.php">Events</a></li>
        <li><a href="volunteers.php">Volunteers</a></li>
        <li><a href="../organisations/organisations.php">Organisations</a></li>
        <li><a href="../users/users.php">Users</a></li>
        <li><a href="../contact_us.php">Contact Us</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>

<button onclick="history.back();">Back </button>
<button><a href="addVolunteers.php">Add new volunteer</a></button>

<br><br>

<table class="table">
    <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Profile Picture</th>
        <th scope="col">Full Name</th>
        <th scope="col">Email</th>
        <th scope="col">Phone</th>
        <th scope="col">Skills</th>
        <th scope="col">Status</th>
        <th scope="col">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $volun_stmt->fetchObject()): ?>
    <tr>
        <th scope="row"><?= $row->volunteer_id ?></th>
        <td>
            <?php if (!empty($row->profile_picture)): ?>
                <img src="../volunteers_profiles/<?php echo $row->profile_picture; ?>" width="100">
            <?php else: ?>
                <img src="../volunteers_profiles/default.png" width="100">
            <?php endif; ?>
        </td>
        <td class="full-name"><?= $row->full_name ?></td>
        <td><?= $row->email ?></td>
        <td><?= $row->phone ?></td>
        <td><?=$row->skills ?></td>
        <td><?=$row->status ?></td>
        <td><a href="updateVolunteers.php?volunteer_id=<?= $row->volunteer_id ?>">Update</a> <br> <a href="delete.php?volunteer_id=<?=$row->volunteer_id ?>" class="delete-org">Delete</a></td>
    </tr>
    </tbody>
    <?php endwhile;
    $volun_stmt->closeCursor();?>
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
