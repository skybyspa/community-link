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

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}

$volun_stmt = $dbh->prepare("SELECT * FROM `volunteers`");
$volun_stmt->execute();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Volunteers List</title>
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
        <li class="nav-item"><a class="nav-link" href="../events/events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link active" href="../volunteers/volunteers.php">Volunteers</a></li>
        <li class="nav-item"><a class="nav-link" href="../organisations/organisations.php">Organisations</a></li>
        <li class="nav-item"><a class="nav-link" href="../users/users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link" href="../contact_us.php">Contact Us</a></li>
        <!-- messages, logout right-aligned -->
        <li class="nav-item ms-auto"><a class="nav-link" href="../messages/view_messages.php">Messages</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<h1>Volunteers List</h1>
<br><br>

<button onclick="history.back();" class="btn btn-secondary">Back </button>
<button class="btn btn-secondary"><a href="addVolunteers.php">Add new volunteer</a></button>

<br><br>

<div class="table-responsive bg-light p-3">
    <table class="table mb-0">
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
                        <img src="../volunteers_profiles/<?= $row->profile_picture ?>" width="100" alt="Profile Picture">
                    <?php else: ?>
                        <img src="../volunteers_profiles/default.png" width="100" alt="Default Profile Picture">
                    <?php endif; ?>
                </td>
                <td><?= $row->full_name ?></td>
                <td><?= $row->email ?></td>
                <td><?= $row->phone ?></td>
                <td><?= $row->skills ?></td>
                <td><?= $row->status ?></td>
                <td>
                    <a href="updateVolunteers.php?volunteer_id=<?= $row->volunteer_id ?>">Update</a><br>
                    <a href="delete.php?volunteer_id=<?= $row->volunteer_id ?>" class="text-danger">Delete</a>
                </td>
            </tr>
        <?php endwhile; $volun_stmt->closeCursor(); ?>
        </tbody>
    </table>
</div>
<br><br>
</body>
<footer class="text-center mt-5 pt-3 border-top">
    <ul class="list-inline">
        <li class="list-inline"> Community Link</li>
        <li class="list-inline">© Copyright 2025</li>
        <li class="list-inline"><a href="../contact_us.php">Contact Us</a></li>
        <li class="list-inline">Powered by: Spa M., Scott W.</li>
    </ul>
</footer>
</html>
