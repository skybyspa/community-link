<?php
/**
 * IMPORTANT Please use the following structure for testing 'http://localhost/ass_3'
 * This is in accordance with ED Post #120
 */
session_start();
//require_once(__DIR__ . "/connection.php");
require_once("connection.php");
global $dbh;

if (isset($_SESSION['user_id']) && !empty($_SESSION['role'])) {
    header("Location: /ass_3/index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {

        $stmt = $dbh->prepare(
            "SELECT `user_id`, `role`, `volunteer_id`  FROM `users` WHERE `username` = ? AND `password` = ?"
        );
        if ($stmt->execute([
                $_POST['username'],
                hash('sha256', $_POST['password'])
            ]) && $stmt->rowCount() > 0) {

            $row = $stmt->fetchObject();
            $_SESSION['user_id']  = $row->user_id;
            $_SESSION['role']  = $row->role;
            $_SESSION['volunteer_id']  = $row->volunteer_id;


            header("Location: /ass_3/index.php");
            exit;

        } else {
            echo "<h3>Either username or password is incorrect!</h3>";
        }
    } else{
        echo "Username and password is required!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="authentication">
<h1>Login</h1>



<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username"/>
    <br>
    <label for="password">Password</label>
    <input type="password" id="password" name="password"/>
    <br>
    <br>
    <input type="submit" value="Login"/>
</form>

<p>
    <a href="register.php">Or, register a new account</a><br>
    <a href="register_as_volunteer.php">Or, register as a volunteer</a>

</p>
</body>
<footer>
    <hr>
    <ul>
        <li>CommunityLink</li>
        <li>© Copyright 2025</li>
        <li><a href="contact_us.php">Contact Us</a></li>
        <li>Powered By: Spa M. & Scott M.</li>
    </ul>
</footer>
</html>
