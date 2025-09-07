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
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit;

