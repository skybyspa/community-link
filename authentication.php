<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include("connection.php");
global $dbh;


if (empty($_SESSION['user_id'])) {
    header("Location: /Lab03_Group02/login.php");
    exit;
}


$user_stmt = $dbh->prepare("SELECT `user_id` FROM `users` WHERE `user_id` = ?");
$user_stmt->execute([$_SESSION['user_id']]);

if ($user_stmt->rowCount() == 0) {
    session_unset();
    session_destroy();
    header("Location: /Lab03_Group02/login.php");
    exit;
}