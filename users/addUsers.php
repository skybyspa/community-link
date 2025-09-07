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

// If the user has completed the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    // Add new volunteer
    $query = "INSERT INTO `users`
            (`username`, password) VALUES 
            (:username, :password)";
    $stmt = $dbh->prepare($query);

    // Start transaction
    $dbh->beginTransaction();

    try {
        // Execute the query
        $stmt->execute([
            'username' => $_POST['username'],
            'password' => $_POST['password'],
        ]);
        $dbh->commit();

        // And send the user back
        header('Location: users.php');
        exit;
    }
    catch (PDOException $e) {
        // rollback if fail
        $dbh->rollBack();
        displayPDOError($e);
    }

else:
    ?>

    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Add Users</title>
    </head>
    <body>
    <h1>Add New User</h1>

    <nav>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../events/events.php">Events</a></li>
            <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
            <li><a href="../organisations/organisations.php">Organisations</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="../contact_us.php">Contact Us</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <br><br>
    <button onclick="history.back();">Back </button><br><br>

    <form method="post">
        <label for="username">Username:</label><br>
        <input type="text" maxlength="16" id="username" name="username" required><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br>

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
<?php endif; ?>