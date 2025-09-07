<?php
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

<h1>Community Link</h1>

<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
    </ul>
</nav>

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
</form>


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
