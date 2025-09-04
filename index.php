// Main home page

<?php
ob_start();
session_start();
global $dbh;
require_once("connection.php");

$volun_stmt = $dbh->prepare("SELECT * FROM `volunteer`");
$volun_stmt->execute();

$org_stmt = $dbh->prepare("SELECT * FROM `organisation`");
$org_stmt->execute();

$event_stmt = $dbh->prepare("SELECT * FROM `events`");
$event_stmt->execute();

$user_stmt = $dbh -> prepare("SELECT * FROM `users`");
$user_stmt->execute();

$volunteer_event_stmt = $dbh->prepare(
    "SELECT 
    v.first_name,
    v.last_name,
    e.title AS event_title,
    e.location AS event_location
    FROM volunteer_event ve
    JOIN volunteer v ON ve.volunteer_id = v.volunteer_id
    JOIN events e ON ve.event_id = e.event_id;");
$volunteer_event_stmt->execute();
?>


<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>List Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>

        body, footer {
            background-color: lightgray;
        }
        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            width: 200px;
            background-color: #f8f9fa;
        }
        li a {
            display: block;
            color: #000;
            padding: 8px 16px;
            text-decoration: none;
        }
        /* Change the link color on hover */
        li a:hover {
            background-color: #555;
            color: white;
        }
    </style>
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>


    <div class="py-5 bg-body-tertiary">
        <div class="container">
            <h1>Community Link</h1>

            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="insert_organisation.php">Add Organisation</a></li>
                    <li><a href="insert_volunteer.php">Add Volunteer</a></li>
                    <li><a href="#">Add Event</a></li>
                    <li><a href="#">Add User</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="logout.php">Log out</a></li>
                </ul>
            </nav>

    <!--        <nav class="navbar navbar-expand-lg bg-body-tertiary">-->
    <!--            <div class="container-fluid">-->
    <!--                    <ul class="navbar-nav flex-nowrap">-->
    <!--                        <li class="nav-item">-->
    <!--                            <a class="nav-link" href="#">Home</a>-->
    <!--                        </li>-->
    <!--                        <li class="nav-item">-->
    <!--                            <a class="nav-link" href="insert_organisation.php">Add Organisation</a>-->
    <!--                        </li>-->
    <!--                        <li class="nav-item">-->
    <!--                            <a class="nav-link" href="insert_volunteer.php">Add Volunteer</a>-->
    <!--                        </li>-->
    <!--                        <li class="nav-item">-->
    <!--                            <a class="nav-link" href="#">Add Event</a>-->
    <!--                        </li>-->
    <!--                        <li class="nav-item">-->
    <!--                            <a class="nav-link" href="#">Add User</a>-->
    <!--                        </li>-->
    <!--                        <li class="nav-item">-->
    <!--                            <a class="nav-link" href="#">Contact Us</a>-->
    <!--                        </li>-->
    <!--                    </ul>-->
    <!--            </div>-->
    <!--        </nav>-->
    <!--        <nav class="navbar" style="background-color: #e3f2fd;" data-bs-theme="light">-->
    <!--            <div class="container-fluid">-->
    <!--                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">-->
    <!--                    <a class="nav-link" href="#">Home</a>-->
    <!--                    <a class="nav-link" href="insert_organisation.php">Add Organisation</a>-->
    <!--                    <a class="nav-link" href="insert_volunteer.php">Add Volunteer</a>-->
    <!--                    <a class="nav-link" href="#">Add Event</a>-->
    <!--                    <a class="nav-link" href="#">Add User</a>-->
    <!--                    <a class="nav-link" href="#">Contact Us</a>-->
    <!---->
    <!--                </div>-->
    <!--            </div>-->
    <!---->
    <!--        </nav>-->


            <br><br>

            <table class="table">
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Org Name</th>
                    <th scope="col">Contact Name</th>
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
                    <td><a href="#<?= $row->org_id ?>">Update</a> <br> <a href="#<?=$row->org_id ?>" class="delete-org">Delete</a></td>
                </tr>
                </tbody>
                <?php endwhile; ?>
            </table>

            <br><br>

            <table class="table">
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">First Name</th>
                    <th scope="col">Last Name</th>
                    <th scope="col">DOB</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone/Mobile</th>
                    <th scope="col">Status</th>
                    <th scope="col">Profile Picture</th>
                    <th scope="col">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $volun_stmt->fetchObject()): ?>
                <tr>
                    <th scope="row"><?= $row->volunteer_id ?></th>
                    <td class="first-name"><?= $row->first_name ?></td>
                    <td class="last-name"><?= $row->last_name ?></td>
                    <td><?= $row->dob ?></td>
                    <td><?=$row->email ?></td>
                    <td><?=$row->phone ?></td>
                    <td><?=$row->status ? 'inactive' : 'active' ?></td>
                    <td><?php if (!empty($row->profile_picture)): ?>
                            <img src="volunteers_profiles/<?php echo $row->profile_picture; ?>" width="100">
                        <?php else: ?>
                            <img src="volunteers_profiles/default.jpg" width="100">
                        <?php endif; ?>
                    </td>
                    <td><a href="#<?= $row->volunteer_id ?>">Update</a> <br> <a href="Volunteer/delete.php?volunteer_id=<?=$row->volunteer_id ?>" class="delete-org">Delete</a></td>
                </tr>
                </tbody>
                <?php endwhile; ?>
            </table>

            <br><br>

            <table class="table">
                <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Title</th>
                    <th scope="col">Location</th>
                    <th scope="col">Description</th>
                    <th scope="col">Date</th>
                    <th scope="col">Organisation</th>
                    <th scope="col">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $event_stmt->fetchObject()): ?>
                <tr>
                    <th scope="row"><?= $row->event_id ?></th>
                    <td class="title"><?= $row->title ?></td>
                    <td><?= $row->location ?></td>
                    <td><?= $row->description ?></td>
                    <td><?=$row->date ?></td>
                    <td><?=$row->org_id ?></td>
                    <td><a href="#<?= $row->event_id ?>">Update</a> <br> <a href="#<?=$row->event_id ?>" class="delete-org">Delete</a></td>
                </tr>
                </tbody>
                <?php endwhile; ?>
            </table>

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
                    <td><a href="#<?= $row->user_id ?>">Update</a> <br> <a href="#<?=$row->user_id ?>" class="delete-org">Delete</a></td>
                </tr>
                </tbody>
                <?php endwhile; ?>
            </table>

            <br><br>

            <table class="table">
                <thead>
                <tr>
                    <th scope="col">Volunteer</th>
                    <th scope="col">Event</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $volunteer_event_stmt->fetchObject()): ?>
                <tr>
                    <td><?= $row->first_name . ' ' . $row->last_name ?></td>
                    <td><?= $row->event_title . ' at ' . $row->event_location ?></td>
                    <td><a href="#<?= $row->volunteer_id ?>">Update</a> <br> <a href="#<?=$row->volunteer_id ?>" class="delete-org">Delete</a></td>
                </tr>
                </tbody>
                <?php endwhile; ?>
            </table>

            <!--<script>-->
            <!--    // Add a confirmation box to all delete buttons-->
            <!--    Array.from(document.getElementsByClassName('delete-student')).forEach((element) => {-->
            <!--        element.addEventListener('click', (event) => {-->
            <!--            // Get student full name from the table row-->
            <!--            let buttonParent = event.target.parentNode.parentNode;-->
            <!--            let studentFullName = buttonParent.querySelector('.student-firstname').textContent + " " + buttonParent.querySelector('.student-surname').textContent-->
            <!--            // Render the dialog box-->
            <!--            if (!confirm('Are you sure to delete the student "' + studentFullName + '"?')) event.preventDefault();-->
            <!--        })-->
            <!--    });-->
            <!--</script>-->
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <p class="mt-3">© Copyright 2025</p>
            <p class="mt-3">FIT2104 Assessment 3</p>
            <p class="mt-3">Author: Spa M. & Scott M.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    </body>
    </html>
<?php else: ?>
    <p><a href="./login.php">Login</a></p>
<?php endif; ?>

