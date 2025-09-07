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

// Test if user_id has been provided. Othewise, take user back to users.php
if (empty($_GET['user_id'])) {
    header('Location: users.php');
}

// If the user has completed the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    // Update the record based on the form received
    $query = "UPDATE `users` SET 
              `username` = :username, 
              `password` = :password
              WHERE `user_id` = :user_id";
    $stmt = $dbh->prepare($query);

    // Hash the password before storing
    $hashed_password = hash('sha256', $_POST['password']);

    // Start transaction
    $dbh->beginTransaction();


    try {// Execute the query
        $stmt->execute([
            'username' => $_POST['username'],
            'password' => $hashed_password,
            'user_id' => $_GET['user_id']
        ]);
        // commit if success
        $dbh->commit();
        header('Location: users.php');
        exit;
    } catch (PDOException $e) {
        // rollback if fail
        $dbh->rollBack();
        displayPDOError($e);
    }

else:
    // Otherwise read the record from database with that user ID
    $stmt = $dbh->prepare("SELECT * FROM `users` WHERE `user_id` = :user_id");
    $stmt->execute(['user_id' => $_GET['user_id']]);

    if ($stmt->rowCount() == 1 && $row = $stmt->fetchObject()): ?>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Update User</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
        </head>
        <body class="container my-4">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
        <h5 class="mb-4">Community Link</h5>

        <nav class="navbar bg-body-tertiary">
            <ul class="nav nav-pills w-100">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../events/events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="../volunteers/volunteers.php">Volunteers</a></li>
                <li class="nav-item"><a class="nav-link" href="../organisations/organisations.php">Organisations</a></li>
                <li class="nav-item"><a class="nav-link active" href="../users/users.php">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="../contact_us.php">Contact Us</a></li>
                <!-- messages, logout right-aligned -->
                <li class="nav-item ms-auto"><a class="nav-link" href="../messages/view_messages.php">Messages</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
            </ul>
        </nav>

        <br><br>
        <h1>Update User (<?= $row->username ?>)</h1>
        
        <br><br>
        <button onclick="history.back();" class="btn btn-secondary">Back </button>
        <br><br>

        <form method="post" class="bg-body-tertiary p-4 rounded">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" maxlength="50" id="username" name="username" value="<?= $row->username ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-control" required>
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
    <?php else:
        // If the id not found, send user back to users.php
        header('Location: users.php');
        exit;
    endif;
endif; ?>