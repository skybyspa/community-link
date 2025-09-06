<?php
global $dbh;

require_once("../authentication.php");
// Delete the record with the given record ID
if (!empty($_GET["volunteer_id"])) {
    $query = "DELETE FROM `volunteers` WHERE `volunteer_id` = :volunteer_id";
    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();
    try {
        // Execute the query
        $stmt->execute([
            'volunteer_id' => $_GET["volunteer_id"]
        ]);

        $dbh->commit();
        // And send the user back to where we were
        header('Location: volunteers.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}