<?php
ob_start();
session_start();
include("connection.php");
global $dbh;

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $stmt = $dbh->prepare(
            "INSERT INTO `users`(`username`, `password`, `role`)
             VALUES (:username, SHA2(:password, 256), 'admin')"
        );
        if ($stmt->execute([

            'username' => $_POST['username'],
            'password' => $_POST['password'],
        ])) {
            header("Location: login.php");
            exit;
        } else {
            echo "<h1>Cannot register!</h1><div>Error: " . $stmt->errorInfo()[2] . "</div>";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>User Register</title></head>
<body class="authentication">
<h1>Please Register</h1>
<form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required/><br>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required/><br>
    <input type="submit" value="Register"/>
</form>
<p><a href="login.php">Or, login with an existing account</a></p>
</body>
</html>
