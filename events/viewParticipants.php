<html lang="en_AU">
<head>
    <title>Event Volunteers</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        table, th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>

<?php
global $dbh;
require_once("../connection.php");
$query = "SELECT * FROM events ORDER BY title";
$stmt = $dbh->prepare($query);

//if ($stmt->execute() && stmt->rowCount() > 0): {
//    <
//}

