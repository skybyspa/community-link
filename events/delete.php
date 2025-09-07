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

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}
// Delete the record with the given record ID
if (!empty($_GET["event_id"])) {
    $query = "DELETE FROM `events` WHERE `event_id` = :event_id";
    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();
    try {
        // Execute the query
        $stmt->execute([
            'event_id' => $_GET["event_id"]
        ]);
        $dbh->commit();
        // And send the user back to where we were
        header('Location: events.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
}