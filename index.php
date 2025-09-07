<?php
/**
 * @author Spa, Scott
 * @version 1.0
 * @since 2025-07
 * IMPORTANT Please use the following structure for testing 'http://localhost/ass_3'
 * This is in accordance with ED Post #120
 */
ob_start();
session_start();
global $dbh;
require_once("connection.php");

?>
<?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'volunteer'){
    try{
        $stmt = $dbh->prepare("SELECT volunteer_id FROM users WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        $user = $stmt->fetchObject();

        if($user && isset($user->volunteer_id)){
            $volunteer_id = $user->volunteer_id;
            $volunteer = $dbh->prepare("SELECT * FROM volunteers WHERE volunteer_id = :volunteer_id");
            $volunteer->execute(['volunteer_id' => $volunteer_id]);
            $volunteer_information = $volunteer->fetchObject();
        }
    } catch (PDOException $e) {
        echo "Error: ". $e->getMessage();
    }
}
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CommLink Home</title>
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
            <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="./events/events.php">Events</a></li>
            <li class="nav-item"><a class="nav-link" href="./volunteers/volunteers.php">Volunteers</a></li>
            <li class="nav-item"><a class="nav-link" href="./organisations/organisations.php">Organisations</a></li>
            <li class="nav-item"><a class="nav-link" href="./users/users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="contact_us.php">Contact Us</a></li>
            <!-- messages, logout right-aligned -->
            <li class="nav-item ms-auto"><a class="nav-link" href="./messages/view_messages.php">Messages</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <br><br>
    <h1>Bringing Happiness and Belonging</h1>
    <br><br>

<?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'volunteer' && !empty($volunteer_information)):?>

    <h2 class="mb-4">Your Profile</h2>
    <p class="mt-3 mb-4">
        <a href="volunteers/volunteer_edit_profile.php?volunteer_id=<?= $volunteer_information->volunteer_id?>">Edit my profile</a>
    </p>
    <div class="table-responsive bg-body-tertiary p-3 rounded">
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
            </tr>
            </thead>
            <tbody>
            <tr>
                <th scope="row"><?= $volunteer_information->volunteer_id ?></th>
                <td>
                    <?php if (!empty($volunteer_information->profile_picture)): ?>
                        <img src="volunteers_profiles/<?= $volunteer_information->profile_picture ?>" width="100" alt="Profile Picture">
                    <?php else: ?>
                        <img src="volunteers_profiles/default.png" width="100" alt="Default Profile Picture">
                    <?php endif; ?>
                </td>
                <td class="full-name"><?= $volunteer_information->full_name ?></td>
                <td><?= $volunteer_information->email ?></td>
                <td><?= $volunteer_information->phone ?></td>
                <td><?= $volunteer_information->skills ?></td>
                <td><?= $volunteer_information->status ?></td>
            </tr>
            </tbody>
        </table>
    </div>
    <br><br>

<?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin'):?>
<?php else: ?>
    <p class="mt-3">
        <a href="login.php" class="link-secondary">Login with an existing account</a>
    </p>
    <br><br>
<?php endif; ?>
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


