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
    $query = "INSERT INTO `organisations`
        (org_name, contact_name, contact_email, contact_phone) VALUES 
        (:org_name, :contact_name, :contact_email, :contact_phone)";
    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();
    try {
    // Execute the query
    $stmt->execute([
        'org_name' => $_POST['org_name'],
        'contact_name' => $_POST['contact_name'],
        'contact_email' => $_POST['contact_email'],
        'contact_phone' => $_POST['contact_phone']
    ]);
    $dbh->commit();
    // And send the user back to where we were
    header('Location: organisations.php');
    exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
else:
    ?>

    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Add Organisation</title>
    </head>
    <body>
    <h1>Add New User</h1>

    <nav>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../events/events.php">Events</a></li>
            <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
            <li><a href="organisations.php">Organisations</a></li>
            <li><a href="../users/users.php">Users</a></li>
            <li><a href="../contact_us.php">Contact Us</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <br><br>
    <button onclick="history.back();">Back </button><br><br>

    <form method="post">
        <label for="org_name">Organisation Name:</label><br>
        <input type="text" id="org_name" name="org_name" required><br><br>

        <label for="contact_name">Contact Name:</label><br>
        <input type="text" id="contact_name" name="contact_name" required><br><br>

        <label for="contact_email">Contact Email:</label><br>
        <input type="email" id="contact_email" name="contact_email" required><br><br>

        <label for="contact_phone">Contact Phone:</label><br>
        <input type="tel" id="contact_phone" name="contact_phone" required><br><br>

        <input type="submit" value="Add">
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