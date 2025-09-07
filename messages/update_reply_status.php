<?php
global $dbh;
require_once("../authentication.php");

// Test if message_id has been provided. If not, take user back to the listing page
if (empty($_GET['message_id'])) {
    header('Location: view_messages.php');
}

// If the user has completed the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    // Update the record based on the form received
    $query = "UPDATE `messages` SET 
                  `replied` = :replied
                  WHERE `message_id` = :message_id";
    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();

    try {
        // Execute the query
        $stmt->execute([
            'replied' => $_POST['replied'],
            'message_id' => $_GET['message_id']
        ]);

        $dbh->commit();
        // Redirect back to message listing
        header('Location: view_messages.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }

else:
    // Otherwise read the record from database with ID and prefill the form
    $stmt = $dbh->prepare("SELECT * FROM `messages` WHERE `message_id` = :message_id");
    $stmt->execute(['message_id' => $_GET['message_id']]);

    if ($stmt->rowCount() == 1 && $row = $stmt->fetchObject()): ?>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <title>Update reply status</title>
        </head>
        <body>
        <h1>Update reply status </h1>

        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="../events/events.php">Events</a></li>
                <li><a href="../volunteers/volunteers.php">Volunteers</a></li>
                <li><a href="../organisations/organisations.php">Organisations</a></li>
                <li><a href="../users/users.php">Users</a></li>
                <li><a href="../contact_us.php">Contact Us</a></li>
            </ul>
        </nav>

        <form method="post">
            <label><input type="radio" name="replied" value="unreplied" <?=$row->replied=='unreplied'?'checked':''?>> Unreplied</label>
            <label><input type="radio" name="replied" value="replied" <?=$row->replied=='replied'?'checked':''?>> Replied</label>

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
        // If the record is not found, redirect back to organisations listing
        header('Location: view_messages.php');
        exit;
    endif;
endif; ?>