<?php
global $dbh;

require_once("../authentication.php");

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}
// Delete the record with the given record ID
if (!empty($_GET["message_id"])) {
    $query = "DELETE FROM `messages` WHERE `message_id` = :message_id";
    $stmt = $dbh->prepare($query);

    // Start transaction
    $dbh->beginTransaction();

    try {
        // Execute the query
        $stmt->execute([
            'message_id' => $_GET["message_id"]
        ]);
        $dbh->commit();
        // And send the user back to where we were
        header('Location: view_messages.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}