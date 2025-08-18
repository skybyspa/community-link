<?php
include("connection.php");
/**
 * @var string $db_hostname
 * @var string $db_name
 * @var string $db_username
 * @var string $db_password
 */

$dsn = "mysql:host=$db_hostname;dbname=$db_name;charset=utf8;";
$dbh = new PDO($dsn, $db_username, $db_password);
$stmt = $dbh->prepare("SELECT * FROM Organisation");
$stmt->execute();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>PDO fetch</title>
    <style>
        table, td, th {
            border: black 1px solid;
        }
    </style>
</head>
<body>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Org Name</th>
        <th>Contact Name</th>
        <th>Contact Email</th>
        <th>Contact Phone</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $stmt->fetch()): ?>
        <tr>
            <td><?php echo $row['org_id']; ?></td>
            <td><?php echo $row['org_name']; ?></td>
            <td><?php echo $row['contact_name']; ?></td>
            <td><?php echo $row['contact_email']; ?></td>
            <td><?php echo $row['contact_phone']; ?></td>
            <?php $raw = $row; ?>
        </tr>
    <?php
    endwhile;
    $stmt->closeCursor();
    ?>
    </tbody>
</table>

<pre><?php var_dump($raw);?></pre>
</body>
</html>