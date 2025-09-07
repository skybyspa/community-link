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
session_start();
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body class="authentication container my-4">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<h1 class="mb-5">Community Link</h1>
<h3 class="mb-3">Login</h3>

<form method="post" class="bg-body-tertiary p-4 rounded">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" />
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" />
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
</form>

    <p class="mt-3">
        <a href="register.php" class="link-secondary">Register as admin</a>
    </p>
    <p class="mt-3">
        <a href="register_as_volunteer.php" class="link-secondary">Register as volunteer</a>
    </p>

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
