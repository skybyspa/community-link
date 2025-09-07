<?php
/**
 * @author Spa, Scott
 * @version 1.0
 * @since 2025-07
 */
?>

<?php
$db_hostname = '127.0.0.1';
$db_username = 'commlink';
$db_password = 'commlinkp';
$db_name = 'commlink_system';

$dsn = "mysql:host=$db_hostname;dbname=$db_name";
$dbh = new PDO($dsn, "$db_username", "$db_password");

function displayPDOError(PDOException $exception): void {
    // Set appropriate headers and HTTP response to display error message
    header('HTTP/1.1 400 Bad Request');
    header('Content-Type:text/plain');

    // Show error messages of the exception when execution is failed
    echo $exception->getMessage();
}

