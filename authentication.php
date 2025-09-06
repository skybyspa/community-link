<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
// Get project root relative to DOCUMENT_ROOT

//require_once(__DIR__ . "/connection.php");
require_once("connection.php");

global $dbh;


if (empty($_SESSION['user_id'])) {
    header("Location: /ass_3/login.php");
    exit;
}


$user_stmt = $dbh->prepare("SELECT `user_id` FROM `users` WHERE `user_id` = ?");
$user_stmt->execute([$_SESSION['user_id']]);

if ($user_stmt->rowCount() == 0) {
    session_unset();
    session_destroy();
    header("Location: /ass_3/login.php");
    exit;
}