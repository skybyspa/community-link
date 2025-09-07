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
        <!-- messages, logout right-aligned -->
        <li class="nav-item ms-auto"><a class="nav-link" href="./messages/view_messages.php">Messages</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<h1>Contact Us</h1>
<br><br>

<div class>
    <h2>Email</h2>
    <p class="mb-4">hello@commlink.org.au</p>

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

        // Works in Mac. Causes Warning to show up in Windows but message is still sent through
//        try {
//            $mail = mail(
//                "amy.tan@communitylink.com",
//                "Subject of CommunityLink email",
//                $msg
//            );
//        } catch (PDOException $e) {
//            displayPDOError($e);
//        }

        echo "Message sent!";
    } catch (PDOException $e) {
        displayPDOError($e);
    }
endif;
?>

<h2>Leave Us A Message</h2>

<form method="post" class="bg-body-tertiary p-4 rounded">
    <div class="mb-3">
        <label for="full_name" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="full_name" name="full_name" maxlength="128" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" id="phone" name="phone" maxlength="20" required>
    </div>

    <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" name="message" cols="60" rows="10" maxlength="65535" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Send</button>
</form>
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
