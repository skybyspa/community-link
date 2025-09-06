<?php
global $dbh;

require_once("../authentication.php");
// Delete the record with the given record ID
if (!empty($_GET["event_id"])) {
    $query = "DELETE FROM `events` WHERE `event_id` = :event_id";
    $stmt = $dbh->prepare($query);

    try {
        // Execute the query
        $stmt->execute([
            'event_id' => $_GET["event_id"]
        ]);

        // And send the user back to where we were
        header('Location: events.php');
    } catch (PDOException $e) {
        displayPDOError($e);
    }
}