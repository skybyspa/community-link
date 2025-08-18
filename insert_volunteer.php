<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("connection.php");
    /**
     * @var string $db_hostname
     * @var string $db_name
     * @var string $db_username
     * @var string $db_password
     */

    $dsn = "mysql:host=$db_hostname;dbname=$db_name;charset=utf8;";
    $dbh = new PDO($dsn, $db_username, $db_password);

    $firstName = $_POST['firstName'] ?? '';
    $lastName  = $_POST['lastName']  ?? '';
    $dob       = $_POST['dob']       ?? '';
    $email     = $_POST['email']     ?? '';
    $phone     = $_POST['phone']     ?? '';
    $status    = isset($_POST['status']) ? 1 : 0;
    $profile   = $_POST['profile_picture'] ?? 'default.jpg'; // fallback filename

    if (!empty($firstName) && !empty($lastName)) {
        $query = "INSERT INTO Volunteer (first_name, last_name, dob, email, phone, status, profile_picture)
                  VALUES (:firstName, :lastName, :dob, :email, :phone, :status, :profile_picture)";
        $stmt = $dbh->prepare($query);
        $stmt->execute([
            ':firstName' => $firstName,
            ':lastName' => $lastName,
            ':dob' => $dob,
            ':email' => $email,
            ':phone' => $phone,
            ':status' => $status,
            ':profile_picture' => $profile
        ]);
        header("Location: volunteer.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Volunteer Form</title>
</head>
<body style="background-color: lightgray">
<form method="post">
    <h3>Please enter volunteer details:</h3>
    <label for="first-name">First Name:</label>
    <input type="text" id="first-name" name="firstName" maxlength="50" required><br>

    <label for="last-name">Last Name:</label>
    <input type="text" id="last-name" name="lastName" maxlength="50" required><br>

    <label for="dob">Date of Birth:</label>
    <input type="date" id="dob" name="dob"><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" maxlength="100"><br>

    <label for="phone">Phone:</label>
    <input type="text" id="phone" name="phone" maxlength="20"><br>

    <label><input type="checkbox" name="status"> Inactive</label><br>

    <label for="profile_picture">Profile Picture Filename:</label>
    <input type="text" id="profile_picture" name="profile_picture" placeholder="e.g. chloe_smith.jpg"><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Clear">
</form>
</body>
</html>
