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


$org_stmt = $dbh->prepare("SELECT * FROM `organisations`");
$org_stmt->execute();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <title>List Organisations</title>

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
        <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
        <li><a href="organisations.php">Organisations</a></li>
        <li><a href="../users/users.php">Users</a></li>
        <li><a href="../contact_us.php">Contact Us</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>

<button onclick="history.back();">Back </button>
<button><a href="addOrganisations.php">Add new organisation</a></button>

<br><br>

<table class="table">
    <thead>
    <tr>
        <th scope="col">Organisation ID</th>
        <th scope="col">Organisation Name</th>
        <th scope="col">Contact Person</th>
        <th scope="col">Contact Email</th>
        <th scope="col">Contact Phone</th>
        <th scope="col">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $org_stmt->fetchObject()): ?>
    <tr>
        <th scope="row"><?= $row->org_id ?></th>
        <td class="org-name"><?= $row->org_name ?></td>
        <td class="contact-name"><?= $row->contact_name ?></td>
        <td><?= $row->contact_email ?></td>
        <td><?=$row->contact_phone ?></td>
        <td><a href="updateOrganisations.php?org_id=<?= $row->org_id ?>">Update</a> <br> </brr><a href="delete.php?org_id=<?=$row->org_id ?>" class="delete-org">Delete</a></td>
    </tr>
    </tbody>
    <?php endwhile;
    $org_stmt->closeCursor();
    ?>
</table>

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
