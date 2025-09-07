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

$user_stmt = $dbh->prepare("SELECT * FROM `users`");
$user_stmt->execute();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <title>List Users</title>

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
        <li><a href="../organisations/organisations.php">Organisations</a></li>
        <li><a href="users.php">Users</a></li>
        <li><a href="../contact_us.php">Contact Us</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>

<button onclick="history.back();">Back </button>
<button><a href="addUsers.php">Add new user</a></button>

<br><br>

<table class="table">
    <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Username</th>
        <th scope="col">Password</th>
        <th scope="col">Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $user_stmt->fetchObject()): ?>
    <tr>
        <th scope="row"><?= $row->user_id ?></th>
        <td class="username"><?= $row->username ?></td>
        <td><?= $row->password ?></td>
        <td><a href="updateUsers.php?user_id=<?= $row->user_id ?>">Update</a> <br> <a href="delete.php?user_id=<?=$row->user_id ?>" class="delete-org">Delete</a></td>
    </tr>
    </tbody>
    <?php endwhile;
    $user_stmt->closeCursor(); ?>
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
