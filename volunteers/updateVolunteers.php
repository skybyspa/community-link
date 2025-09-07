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
global $dbh;
require_once("../authentication.php");

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}

if (empty($_GET['volunteer_id'])) {
    header('Location: volunteers.php');
}

// Get volunteer with the id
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
                      profile_picture = :profile_picture,
                      status = :status
                  WHERE volunteer_id = :volunteer_id";
        $stmt = $dbh->prepare($query);
        // execute query
        $stmt ->execute([
            ':full_name' => $_POST['fullName'],
            ':email' => $_POST['email'],
            ':phone' => $_POST['phone'],
            ':skills' => $_POST['skills'],
            ':profile_picture' => $filename,
            ':status' => $_POST['status'],
            ':volunteer_id' => $volunteer_id
        ]);
        // commit if success
        $dbh->commit();
        header('Location: volunteers.php');
        exit;
    } catch (PDOException $e) {
        // rollback if fail
        $dbh->rollBack();
        displayPDOError($e);
    }
}
// Get all attributes of the volunteer to be used below
$volun_stmt = $dbh->prepare("SELECT * FROM volunteers WHERE volunteer_id = :volunteer_id");
$volun_stmt->execute(['volunteer_id' => $volunteer_id]);
$row = $volun_stmt->fetchObject();
?>

<!doctype html>
<html lang="en">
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
        <label for="name" class="form-label">Full Name:</label>
        <input type="text" maxlength="128" id="name" name="fullName" value="<?= $row->full_name ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" id="email" name="email" value="<?= $row->email ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Phone:</label>
        <input type="tel" id="phone" name="phone" value="<?= $row->phone ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="skills" class="form-label">Skills:</label>
        <textarea id="skills" name="skills" rows="5" class="form-control" required><?= $row->skills ?></textarea>
    </div>

    <div class="mb-3">
        <label for="file" class="form-label">Profile photo (JPG or PNG):</label>
        <input type="file" id="file" name="file" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Status:</label>

        <div class="form-check">
            <input class="form-check-input" type="radio" id="status_inactive" name="status" value="inactive"
                <?= $row->status == 'inactive' ? 'checked' : '' ?>>
            <label class="form-check-label" for="status_inactive">Inactive</label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="radio" id="status_active" name="status" value="active"
                <?= $row->status == 'active' ? 'checked' : '' ?>>
            <label class="form-check-label" for="status_active">Active</label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

<br><br>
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
