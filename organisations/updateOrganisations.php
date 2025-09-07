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

// Check if org_id has been provided. If not, take user back
if (empty($_GET['org_id'])) {
    header('Location: organisations.php');
}

// If the user has completed the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
        // Update the record based on the form received
        $query = "UPDATE `organisations` SET 
                  `org_name` = :org_name,
                  `contact_name` = :contact_name,
                  `contact_email` = :contact_email,
                  `contact_phone` = :contact_phone
                  WHERE `org_id` = :org_id";
        $stmt = $dbh->prepare($query);

        $dbh->beginTransaction();

        try {
        // Execute the query
        $stmt->execute([
            'org_name' => $_POST['org_name'],
            'contact_name' => $_POST['contact_name'],
            'contact_email' => $_POST['contact_email'],
            'contact_phone' => $_POST['contact_phone'],
            'org_id' => $_GET['org_id']
        ]);

        $dbh->commit();
        // Redirect back
        header('Location: organisations.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }

else:
    // Otherwise read the record from database with that org id
    $stmt = $dbh->prepare("SELECT * FROM `organisations` WHERE `org_id` = :org_id");
    $stmt->execute(['org_id' => $_GET['org_id']]);

    if ($stmt->rowCount() == 1 && $row = $stmt->fetchObject()): ?>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <title>Update Organisation</title>
        </head>
        <body>
        <h1>Update Organisation (<?= $row->org_name ?>)</h1>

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

        <form method="post">
            <label for="org_name">Organisation Name:</label><br>
            <input type="text" maxlength="150" id="org_name" name="org_name" value="<?= $row->org_name ?>" required><br>

            <label for="contact_name">Contact Name:</label><br>
            <input type="text" maxlength="150" id="contact_name" name="contact_name" required><br>

            <label for="contact_email">Contact Email:</label><br>
            <input type="email" maxlength="255" id="contact_email" name="contact_email" required><br>

            <label for="contact_phone">Contact Phone:</label><br>
            <input type="tel" maxlength="20" id="contact_phone" name="contact_phone" required><br><br>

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
        // If record not found, redirect back to organisations.php
        header('Location: organisations.php');
        exit;
    endif;
endif; ?>