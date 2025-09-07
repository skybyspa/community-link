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
    if (!empty($_POST['username']) && !empty($_POST['password']) && !empty($_POST['email']) && !empty($_POST['full_name']) && !empty($_POST['phone']) && !empty($_POST['skills'])) {
        $dbh->beginTransaction();
        $profilePicturePath = null;
        $filename = null;
        $volunteers_id = null;

        // Handle file upload if provided
        if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
            // Really make sure that it is jpg or png
            $allowed_types = ['image/jpeg', 'image/png'];

            if (in_array($_FILES['file']['type'], $allowed_types)) {

                $filename = basename($_FILES['file']['name']);

                $fileDestination = "volunteers_profiles" . DIRECTORY_SEPARATOR . $_FILES['file']['name'];

                if (move_uploaded_file($_FILES['file']['tmp_name'], $fileDestination)) {
                    echo "<h1>File is uploaded and stored successfully!</h1>";
                    $profilePicturePath = $filename;
                } else {
                    echo "<h1>File cannot be stored to the final destination!</h1>";
                }
            } else {
                echo "<h1 style='color:red'>You must upload a PNG or JPG image!</h1>";
            }
        }


        $stmt2 = $dbh->prepare(
            "INSERT INTO `volunteers`(`full_name`, `email`, `phone`, `skills`, `profile_picture`)
             VALUES (:full_name, :email, :phone, :skills, :profile_picture)"
        );

        if (($stmt2->execute([
                    'full_name' => $_POST['full_name'],
                    'email' => $_POST['email'],
                    'phone' => $_POST['phone'],
                    'skills' => $_POST['skills'],
                    'profile_picture' => $profilePicturePath
                ]))

        ) {
            $volunteers_id = $dbh->lastInsertId();
        } else {
            $dbh->rollback();
            echo "<h1>Cannot register!</h1><div>Error: " . $stmt2->errorInfo()[2] . "</div>";
            exit;
        }

        $stmt = $dbh->prepare(

            "INSERT INTO `users`(`username`, `password`, `role`, `volunteer_id`)
             VALUES (:username, SHA2(:password, 256), 'volunteer', :volunteer_id)");

        if ($stmt->execute([
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'volunteer_id' => $volunteers_id
        ])

        ) {
            $dbh->commit();
            header("Location: login.php");
            exit;
        }else {
            $dbh->rollback();
            echo "<h1>Cannot register!</h1><div>Error: " . $stmt->errorInfo()[2] . "</div>";
            exit;
        }

    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Volunteer Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body class="authentication container my-4">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<h1 class="mb-5">Community Link</h1>
<h3 class="mb-3">Register</h3>
<form method="post" enctype="multipart/form-data" class="bg-body-tertiary p-4 rounded">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <div class="mb-3">
        <label for="full_name" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="full_name" name="full_name" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" id="phone" name="phone" required>
    </div>

    <div class="mb-3">
        <label for="skills" class="form-label">Skills:</label>
        <textarea id="skills" name="skills" rows="5" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label for="file" class="form-label">Profile Picture</label>
        <input type="file" class="form-control" id="file" name="file">
    </div>

    <button type="submit" class="btn btn-primary">Register</button>
</form>
<p class="mt-3">
    <a href="login.php" class="link-secondary">Login with an existing account</a>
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