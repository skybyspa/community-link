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

// If the user has submitted the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    // Add new event
    $query = "INSERT INTO `events` 
              (title, location, description, date, org_id) 
              VALUES (:title, :location, :description, :date, :org_id);";
    $stmt = $dbh->prepare($query);

    // Start transaction
    $dbh->beginTransaction();

    try {

    $stmt->execute([
        'title' => $_POST['title'],
        'location' => $_POST['location'],
        'description' => $_POST['description'],
        'date' => $_POST['date'],
        'org_id' => $_POST['org_id']
    ]);
        // commit if successful
        $dbh->commit();
        // Redirect back to events list
        header('Location: events.php');
        exit;
    } catch (PDOException $e) {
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
        <title>Add Event</title>
    </head>
    <body>
    <h1>Add New Event</h1>

    <nav>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="events.php">Events</a></li>
            <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
            <li><a href="../organisations/organisations.php">Organisations</a></li>
            <li><a href="../users/users.php">Users</a></li>
            <li><a href="../contact_us.php">Contact Us</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <br><br>
    <button onclick="history.back();">Back </button><br><br>

    <form method="post">
        <label for="title">Event Title:</label><br>
        <input type="text" id="title" name="title" required><br><br>

        <label for="location">Location:</label><br>
        <input type="text" id="location" name="location" required><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" cols="40" rows="5"></textarea><br><br>

        <label for="date">Date:</label><br>
        <input type="date" id="date" name="date" required><br><br>

        <label for="org_id">Organisation:</label><br>
        <select id="org_id" name="org_id" required>
            <option value="">== Please select an organisation ==</option>
            <?php
            // Prepare query to fetch all organisations
            $orgStmt = $dbh->prepare("SELECT org_id, org_name FROM organisations ORDER BY org_name");
            if ($orgStmt->execute() && $orgStmt->rowCount() > 0):
                while ($org = $orgStmt->fetchObject()):
                    $selected = (isset($_GET['org_id']) && $_GET['org_id'] == $org->org_id) ? "selected" : "";
                    ?>
                    <option value="<?= $org->org_id ?>" <?= $selected ?>><?= $org->org_name ?></option>
                <?php
                endwhile;
            endif;
            ?>
        </select><br><br>

        <input type="submit" value="Add Event">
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