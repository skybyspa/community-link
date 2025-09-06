<?php
global $dbh;

require_once("../authentication.php");
// Delete the record with the given record ID
if (!empty($_GET["org_id"])) {
    $query = "DELETE FROM `organisations` WHERE `org_id` = :org_id";
    $stmt = $dbh->prepare($query);
    $dbh->beginTransaction();
    try {
        // Execute the query
        $stmt->execute([
            'org_id' => $_GET["org_id"]
        ]);
        $dbh->commit();
        // And send the user back to where we were
        header('Location: organisations.php');
        $dbh->rollBack();
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}