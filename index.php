<?php
/**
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

    <title>CommLink Home</title>

    <style>
        table, tr, th, td {
        border: 1px black solid;
        }
    </style>
</head>
<body>

<?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'volunteer' && $volunteer_information):?>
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
    </tr>
    </thead>
    <tbody>

    <tr>
        <th scope="row"><?= $volunteer_information->volunteer_id ?></th>
        <td><?php if (!empty($volunteer_information->profile_picture)): ?>
                <img src="volunteers_profiles/<?php echo $volunteer_information->profile_picture; ?>" width="100">
            <?php else: ?>
                <img src="volunteers_profiles/default.png" width="100">
            <?php endif; ?>
        </td>
        <td class="full-name"><?= $volunteer_information->full_name ?></td>
        <td><?= $volunteer_information->email ?></td>
        <td><?= $volunteer_information->phone ?></td>
        <td><?=$volunteer_information->skills ?></td>
        <td><?=$volunteer_information->status ?></td>

    </tr>
    </tbody>

    </table>
    <p><a href="volunteers/volunteer_edit_profile.php?volunteer_id=<?= $volunteer_information->volunteer_id?>">Edit personal file</a></p>
    <p><a href="logout.php">Logout</a></p>


<?php elseif (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin'):?>

   <h1>Community Link</h1>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="./events/events.php">Events</a></li>
            <li><a href="./volunteers/volunteers.php">Volunteers</a></li>
            <li><a href="./organisations/organisations.php">Organisations</a></li>
            <li><a href="./users/users.php">Users</a></li>
            <li><a href="./messages/view_messages.php">View messages</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
<?php else: ?>
    <p>You haven't logged in</p>
    <p><a href="login.php">Login</a></p>


<?php endif; ?>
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

<br>
<p><b>Why Volunteer?</b></p>
<blockquote>
    "Volunteering at Commlink lets you make a real difference, connect with your community,
    and be part of something meaningful. Find purpose and happiness. Every contribution counts,
    and every volunteer matters."<br>
    <strong>— August Sunlight, CEO of Community Link</strong>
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


