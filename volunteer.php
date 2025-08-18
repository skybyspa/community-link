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
$stmt = $dbh->prepare("SELECT * FROM Volunteer");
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
        <th>First Name</th>
        <th>Last Name</th>
        <th>DOB</th>
        <th>Email</th>
        <th>Phone/Mobile</th>
        <th>Status</th>
        <th>Profile Picture</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = $stmt->fetch()): ?>
        <tr>
            <td><?php echo $row['volunteer_id']; ?></td>
            <td><?php echo $row['first_name']; ?></td>
            <td><?php echo $row['last_name']; ?></td>
            <td><?php echo $row['dob']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['status'] ? 'inactive' : 'active'; ?></td>
            <td><?php if (!empty($row['profile_picture'])): ?>
                <img src="volunteers_profiles/<?php echo $row['profile_picture']; ?>" width="100">
                <?php else: ?>
                    <img src="volunteers_profiles/default.jpg" width="100">
                <?php endif; ?>
            </td>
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