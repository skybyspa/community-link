<?php
global $dbh;
require_once("connection.php");

$orgName      = $_POST['orgName']      ?? '';
$contactName  = $_POST['contactName']  ?? '';
$contactEmail = $_POST['contactEmail'] ?? '';
$contactPhone = $_POST['contactPhone'] ?? '';

if (!empty($orgName) && !empty($contactName)) {
    $query = "INSERT INTO Organisation (org_name, contact_name, contact_email, contact_phone)
              VALUES (:orgName, :contactName, :contactEmail, :contactPhone)";
    $stmt = $dbh->prepare($query);
    $stmt->execute([
        ':orgName' => $orgName,
        ':contactName' => $contactName,
        ':contactEmail' => $contactEmail,
        ':contactPhone' => $contactPhone
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Organisation Form</title>
</head>
<body style="background-color: lightgray">
<form method="post">
    <h3>Enter Organisation Details:</h3>
    <label for="org-name">Organisation Name:</label>
    <input type="text" id="org-name" name="orgName" maxlength="100" required><br>

    <label for="contact-name">Contact Name:</label>
    <input type="text" id="contact-name" name="contactName" maxlength="100" required><br>

    <label for="contact-email">Contact Email:</label>
    <input type="email" id="contact-email" name="contactEmail" maxlength="100"><br>

    <label for="contact-phone">Contact Phone:</label>
    <input type="text" id="contact-phone" name="contactPhone" maxlength="20"><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Clear">
</form>
</body>
</html>
