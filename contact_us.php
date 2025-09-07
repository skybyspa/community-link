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
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="./events/events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="./volunteers/volunteers.php">Volunteers</a></li>
        <li class="nav-item"><a class="nav-link" href="./organisations/organisations.php">Organisations</a></li>
        <li class="nav-item"><a class="nav-link" href="./users/users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact_us.php">Contact Us</a></li>
        <li class="nav-item ms-auto"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<h1>Contact Us</h1>
<br><br>
<button onclick="history.back();" class="btn btn-secondary">Back </button>
<br><br>

<div class="mb-5">
    <h2>Email</h2>
    <p class="mb-4">hello@commlink.org.au</p>
<br>
<h2>Email</h2>
<p>hello@commlink.org.au</p>
<br>

    <h2>Phone</h2>
    <p class="mb-4">(+61) 44 123 1999</p>

    <h2>Open Hours</h2>
    <p><strong>Clayton Office</strong></p>
    <p class="mb-2">Mon - Fri (9am to 5pm)</p>
    <p><strong>Geelong Office</strong></p>
    <p class="mb-2">Mon - Fri (9am to 4pm)</p>
</div>
<br><br>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    try {
        // Add new message based on the form received
        $query = "INSERT INTO `messages`
                (`full_name`, `email`, `phone`, `message`) VALUES 
                (:full_name,  :email,  :phone,  :message)";
        $stmt = $dbh->prepare($query);

        // Execute the query
        $stmt->execute([
            'full_name' => $_POST['full_name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'message' => $_POST['message'],
        ]);

        $msg = "Message from: ". $_POST['full_name']."(".$_POST['email'].")"."\nPhone number: ".$_POST['phone']."\nContent: ".$_POST['message'];
        $mail = mail(
            "amy.tan@communitylink.com",
            "Subject of CommunityLink email",
            $msg
        );

        echo "Message sent!";
    } catch (PDOException $e) {
        displayPDOError($e);
    }
endif;
?>


<h1>Enter you contact information and send message to admin if you have any questions</h1>

<form method="post">
    <label for="full_name">FullName:</label><br>
    <input type="text" maxlength="128" id="full_name" name="full_name" required><br>

    <label for="email">Email:</label><br>
    <input type="email"  id="email" name="email" required><br>

    <label for="phone">Phone:</label><br>
    <input type="text" maxlength="20" id="phone" name="phone" required><br>

    <label for="message">Message:</label><br>
    <textarea maxlength="65535" id="message" name="message" cols="60" rows="10" required></textarea>

    <br>

    <input type="submit" value="Send">
</form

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
