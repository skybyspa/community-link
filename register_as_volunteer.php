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
<head><meta charset="utf-8"><title>User Register</title></head>
<body class="authentication">
<h1>Please Register</h1>
<form method="post" enctype="multipart/form-data">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required/><br>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required/><br>

    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" required/><br>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required/><br>

    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone" required/><br>

    <label for="skills">Skills</label>
    <input type="text" id="skills" name="skills" required/><br>

    <label for="file">Profile Picture</label>
    <input type="file" id="file" name="file" /><br>

    <input type="submit" value="Register"/>
</form>
<p><a href="login.php">Or, login with an existing account</a></p>
</body>
</html>