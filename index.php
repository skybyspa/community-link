<?php
ob_start();
session_start();
global $dbh;
require_once("connection.php");

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <title>CommLink Home</title>

    <style>
        table, tr, th, td {
            border: 1px black solid;
        }
    </style>
</head>
<body>
<?php if (isset($_SESSION['user_id'])): ?>
    <h1>Community Link</h1>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="./events/events.php">Events</a></li>
            <li><a href="./volunteers/volunteers.php">Volunteers</a></li>
            <li><a href="./organisations/organisations.php">Organisations</a></li>
            <li><a href="./users/users.php">Users</a></li>
            <li><a href="contact_us.php">Contact Us</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <br>
    <p><b>Who We Are</b></p>
    <blockquote>
        At Commlink, we believe that stronger communities are built through connection,
        compassion, and action. We bring together passionate volunteers and dedicated
        partner organisations to create meaningful change across Victoria. From supporting
        local food drives and environmental initiatives to providing hands-on help at community
        events, Commlink is more than a platform—it’s a movement of people working side by side
        to make a positive impact. Whether you’re lending your skills, your time, or your heart,
        you’ll find a place with us to contribute and grow.
    </blockquote>
    <br>

    </body>
    <footer>
        <hr>
        <ul>
            <li>CommunityLink</li>
            <li>© Copyright 2025</li>
            <li><a href="contact_us.php">Contact Us</a></li>
            <li>Powered By: Spa M. & Scott W.</li>
        </ul>
    </footer>
    </html>
<?php else: ?>
    <?php
        header("Location: login.php");
        exit;
    ?>
<?php endif; ?>
