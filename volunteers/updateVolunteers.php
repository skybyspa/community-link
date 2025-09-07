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
            ':status' => isset($_POST['status']) ? 1 : 0,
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
    <title>Update Volunteer</title>
</head>
<body>
<h1>Update Volunteer (<?= $row->full_name ?>)</h1>

<nav>
    <ul>
        <li><a href="../index.php">Home</a></li>
        <li><a href="../events/events.php">Events</a></li>
        <li><a href="volunteers.php">Volunteers</a></li>
        <li><a href="../organisations/organisations.php">Organisations</a></li>
        <li><a href="../users/users.php">Users</a></li>
        <li><a href="../contact_us.php">Contact Us</a></li>
    </ul>
</nav>

<br><br>

<form method="post" enctype="multipart/form-data">
    <label for="name">Full Name:</label><br>
    <input type="text" maxlength="128" id="name" name="fullName" value = "<?= $row->full_name ?>" required><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br>

    <label for="phone">Phone:</label><br>
    <input type="tel" id="phone" name="phone" required><br>

    <label for="skills">Skills:</label><br>
    <textarea id="skills" name="skills" cols="40" rows="5" required></textarea><br>

    <label for="profile-photo">Profile photo (JPG or PNG):</label><br>
    <input type="file" id="file" name="file" required><br><br>

    <label><input type="checkbox" name="status"> Inactive</label><br>

    <br>

    <input type="submit" value="Add"><br><br>
</form>
</body>
<footer>
    <hr>
    <ul>
        <li>CommunityLink</li>
        <li>© Copyright 2025</li>
        <li><a href="../contact_us.php">Contact Us</a></li>
        <li>Powered By: Spa M. & Scott W.</li>
    </ul>
</footer>
</html>
