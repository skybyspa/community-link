<?php
global $dbh;
require_once("../connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query = "UPDATE events 
        SET title = :title,
        event_date = :event_date,
        location = :location,
        description = :description,
        organisation_id = :organisation_id
        WHERE event_id = :event_id";

    $stmt = $dbh->prepare($query);

    if ($stmt->execute([
        ':title' => $_POST['title'],
        ':event_date' => $_POST['event_date'],
        ':location' => $_POST['location'],
        ':description' => $_POST['description'],
        ':organisation_id' => $_POST['organisation_id'],
        ':event_id' => $_POST['event']
    ])){
        echo "<h2>Update success</h2>";
    } else {
        echo "<h2>Update failed</h2>";
    }
}
//$event = null;
//if ($_GET['event_id']) {
//    $stmt = $dbh->prepare("SELECT * FROM events WHERE event_id = :event_id");
//    if ($stmt)
//}