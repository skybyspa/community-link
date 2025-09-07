<?php
/**
 * @author Spa, Scott
 * @version 1.0
 * @since 2025-07
 */
?>

<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once("connection.php");

global $dbh;


if (empty($_SESSION['user_id'])) {
    # specify path
    header("Location: /ass_3/login.php");
    exit;
}


$user_stmt = $dbh->prepare("SELECT `user_id`, `role` FROM `users` WHERE `user_id` = ?");
$user_stmt->execute([$_SESSION['user_id']]);

if ($user_stmt->rowCount() == 0) {
    session_unset();
    session_destroy();
    header("Location: /ass_3/login.php");
    exit;
}

$user = $user_stmt->fetch(PDO::FETCH_OBJ);

// store role in session for later use
$_SESSION['role'] = $user->role;