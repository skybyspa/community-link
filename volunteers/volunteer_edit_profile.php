<?php
global $dbh;
ob_start();
session_start();
require_once("../connection.php");

if (empty($_GET['volunteer_id'])) {
    header('Location: ../index.php');
}

$volunteer_id = $_GET['volunteer_id'];
$fileDestination = __DIR__ . '/../volunteers_profiles/';
$filename = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $dbh->beginTransaction();
        $profilePicturePath = null;

        // Handle file upload if provided
        if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
            // Really make sure that it is jpg or png
            $allowed_types = ['image/jpeg', 'image/png'];

            if (in_array($_FILES['file']['type'], $allowed_types)) {

                $filename = basename($_FILES['file']['name']);
                $fileDestination = __DIR__ . '/../volunteers_profiles/' . DIRECTORY_SEPARATOR . $filename;

                if (move_uploaded_file($_FILES['file']['tmp_name'], $fileDestination)) {
                    $profilePicturePath = $filename;
                } else {
                    echo "<h1>File cannot be stored to the final destination!</h1>";
                }
            } else {
                echo "<h1 style='color:red'>You must upload a PNG or JPG image!</h1>";
            }
        }

        $query = "UPDATE volunteers SET 
                      full_name = :full_name, 
                      email = :email,
                      phone = :phone,
                      skills = :skills,
                      profile_picture = :profile_picture
                  WHERE volunteer_id = :volunteer_id";
        $stmt = $dbh->prepare($query);
        $stmt ->execute([
            ':full_name' => $_POST['fullName'],
            ':email' => $_POST['email'],
            ':phone' => $_POST['phone'],
            ':skills' => $_POST['skills'],
            ':profile_picture' => $filename,
            ':volunteer_id' => $volunteer_id
        ]);
        $dbh->commit();
        header('Location: ../index.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}
$volun_stmt = $dbh->prepare("SELECT * FROM volunteers WHERE volunteer_id = :volunteer_id");
$volun_stmt->execute(['volunteer_id' => $volunteer_id]);

$row = $volun_stmt->fetchObject();
?>

<!doctype html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Volunteer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body class="container my-4">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<h5 class="mb-4">Community Link</h5>

<nav class="navbar bg-body-tertiary">
    <ul class="nav nav-pills w-100">
        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="../events/events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link active" href="../volunteers/volunteers.php">Volunteers</a></li>
        <li class="nav-item"><a class="nav-link" href="../organisations/organisations.php">Organisations</a></li>
        <li class="nav-item"><a class="nav-link" href="../users/users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link" href="../contact_us.php">Contact Us</a></li>
        <!-- messages, logout right-aligned -->
        <li class="nav-item ms-auto"><a class="nav-link" href="../messages/view_messages.php">Messages</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
    </ul>
</nav>

<br><br>
<h1>Update Volunteer (<?= $row->full_name ?>)</h1>
<br><br>

<button onclick="history.back();" class="btn btn-secondary">Back </button>
<br><br>

<form method="post" enctype="multipart/form-data" class="bg-body-tertiary p-4 rounded">
    <div class="mb-3">
        <label for="full_name" class="form-label">Full Name:</label>
        <input type="text" maxlength="128" id="full_name" name="fullName"
               value="<?= $row->full_name ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" id="email" name="email"
               value="<?= $row->email ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone:</label>
        <input type="tel" id="phone" name="phone"
               value="<?= $row->phone ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="skills" class="form-label">Skills:</label>
        <textarea id="skills" name="skills" rows="5" class="form-control" required><?= $row->skills ?></textarea>
    </div>

    <div class="mb-3">
        <label for="file" class="form-label">Profile photo (JPG or PNG):</label>
        <input type="file" id="file" name="file" class="form-control">
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="status" name="status" <?= $row->status ? 'checked' : '' ?>>
        <label class="form-check-label" for="status">Inactive</label>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

</body>
<footer class="text-center mt-5 pt-3 border-top">
    <ul class="list-inline">
        <li class="list-inline"> Community Link</li>
        <li class="list-inline">© Copyright 2025</li>
        <li class="list-inline"><a href="../contact_us.php">Contact Us</a></li>
        <li class="list-inline">Powered by: Spa M., Scott W.</li>
    </ul>
</footer>
</html>
