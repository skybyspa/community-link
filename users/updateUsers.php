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
            <title>Update User</title>
        </head>
        <body>
        <h1>Update User (<?= $row->username ?>)</h1>

        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="../events/events.php">Events</a></li>
                <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
                <li><a href="../organisations/organisations.php">Organisations</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../contact_us.php">Contact Us</a></li>
            </ul>
        </nav>

        <br><br>

        <form method="post">
            <label for="username">Username:</label><br>
            <input type="text" maxlength="50" id="username" name="username" value="<?= $row->username ?>" required><br>

            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>

            <input type="submit" value="Update">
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
    <?php else:
        // If the id not found, send user back to users.php
        header('Location: users.php');
        exit;
    endif;
endif; ?>