<?php
global $dbh;

require_once("../authentication.php");
// Delete the record with the given record ID
if (!empty($_GET["user_id"])) {
    $query = "DELETE FROM `users` WHERE `user_id` = :user_id";
    $stmt = $dbh->prepare($query);

    try {
        // Execute the query
        $stmt->execute([
            'user_id' => $_GET["user_id"]
        ]);

        // And send the user back to where we were
        header('Location: users.php');
    } catch (PDOException $e) {
        displayPDOError($e);
    }
}