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
ob_start();
global $dbh;
require_once("authentication.php");

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CommLink Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        table, tr, th, td {
        border: 1px black solid;
        }
    </style>
</head>
<body class="container my-4">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <?php if (isset($_SESSION['user_id'])): ?>
    <h5 class="mb-4">Community Link</h5>

    <nav class="navbar bg-body-tertiary">
        <ul class="nav nav-pills w-100">
            <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="./events/events.php">Events</a></li>
            <li class="nav-item"><a class="nav-link" href="./volunteers/volunteers.php">Volunteers</a></li>
            <li class="nav-item"><a class="nav-link" href="./organisations/organisations.php">Organisations</a></li>
            <li class="nav-item"><a class="nav-link" href="./users/users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="contact_us.php">Contact Us</a></li>
            <li class="nav-item ms-auto"><a class="text-danger nav-link" href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <br><br>
    <h1>Bringing happiness and belonging</h1>
    <br><br>
    <!-- Who We Are -->
    <section class="mb-5">
        <h4>Who We Are</h4>
        <blockquote class="blockquote">
            <p>
                At Commlink, we believe that stronger communities are built through connection,
                compassion, and action. We bring together passionate volunteers and dedicated
                partner organisations to create meaningful change across Victoria. From supporting
                local food drives and environmental initiatives to providing hands-on help at community
                events, Commlink is more than a platform—it’s a movement of people working side by side
                to make a positive impact. Whether you’re lending your skills, your time, or your heart,
                you’ll find a place with us to contribute and grow.
            </p>
        </blockquote>
    </section>

    <!-- Why Volunteer -->
    <section class="mb-5">
        <h4>Why Volunteer?</h4>
        <blockquote class="blockquote">
            <p>
                "Volunteering at Commlink lets you make a real difference, connect with your community,
                and be part of something meaningful. Find purpose and happiness. Every contribution counts,
                and every volunteer matters."
            </p>
            <footer class="blockquote-footer">August Sunlight, CEO of Community Link</footer>
        </blockquote>
    </section>
    
<br><br>

</body>
<footer class="text-center mt-5 pt-3 border-top">
    <ul class="list-inline">
        <li class="list-inline"> Community Link</li>
        <li class="list-inline">© Copyright 2025</li>
        <li class="list-inline"><a href="contact_us.php">Contact Us</a></li>
        <li class="list-inline">Powered by: Spa M., Scott W.</li>
    </ul>
</footer>
</html>
<?php endif; ?>

