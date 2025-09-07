<?php
/**
 * @author Spa, Scott
 * @version 1.0
 * @since 2025-07
 */
?>

<?php
global $dbh;
// public facing contact us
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

<h1>Community Link</h1>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="events/events.php">Events</a></li>
        <li><a href="volunteers/volunteers.php">Volunteers</a></li>
        <li><a href="organisations/organisations.php">Organisations</a></li>
        <li><a href="users/users.php">Users</a></li>
        <li><a href="contact_us.php">Contact Us</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
// return to previous page
<button onclick="history.back();">Back </button>
<br><br>

<br>
<h2>Email</h2>
<p>hello@commlink.org.au</p>
<br>

<h2>Phone</h2>
<p>(+61) 44 123 1999</p>
<br>

<h2>Open Hours</h2>
<p><b>Clayton Office</b></p>
<p>Mon - Fri (9am to 5pm)</p>
<p><b>Geelong Office</b></p>
<p>Mon - Fri (9am to 4pm)</p>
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
