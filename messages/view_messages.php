<?php

global $dbh;
require_once("../authentication.php");

$message_stmt = $dbh->prepare("SELECT * FROM `messages`");
$message_stmt->execute();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <title>Received messages</title>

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
        <li><a href="../users.php">Users</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>


<br><br>

<table class="table">
    <thead>
    <tr>
        <th scope="col">Message number</th>
        <th scope="col">Full name</th>
        <th scope="col">Email</th>
        <th scope="col">Phone</th>
        <th scope="col">Message</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $message_stmt->fetchObject()): ?>
    <tr>
        <th scope="row"><?= $row->message_id?></th>
        <td><?= $row->full_name?></td>
        <td><?= $row->email?></td>
        <td><?= $row->phone?></td>
        <td><?= $row->message?></td>
        <td><?= $row->replied?></td>
        <td><a href="update_reply_status.php?message_id=<?= $row->message_id?>">Update reply status</a> <br> <a href="delete.php?message_id=<?=$row->message_id ?>" class="delete-org">Delete message</a></td>
    </tr>
    </tbody>
    <?php endwhile;
    $message_stmt->closeCursor(); ?>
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
