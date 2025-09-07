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
global $dbh;
require_once("../authentication.php");

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}
// If the user has completed the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    // Add new volunteer
    $query = "INSERT INTO `organisations`
        (org_name, contact_name, contact_email, contact_phone) VALUES 
        (:org_name, :contact_name, :contact_email, :contact_phone)";
    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();
    try {
    // Execute the query
    $stmt->execute([
        'org_name' => $_POST['org_name'],
        'contact_name' => $_POST['contact_name'],
        'contact_email' => $_POST['contact_email'],
        'contact_phone' => $_POST['contact_phone']
    ]);
    $dbh->commit();
    // And send the user back to where we were
    header('Location: organisations.php');
    exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }
else:
    ?>

    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Add Organisation</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    </head>
    <body class="container my-4">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <h5 class="mb-4">Community Link</h5>

    <nav class="navbar bg-body-tertiary">
        <ul class="nav nav-pills w-100">
            <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="../events/events.php">Events</a></li>
            <li class="nav-item"><a class="nav-link" href="../volunteers/volunteers.php">Volunteers</a></li>
            <li class="nav-item"><a class="nav-link active" href="../organisations/organisations.php">Organisations</a></li>
            <li class="nav-item"><a class="nav-link" href="../users/users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="../contact_us.php">Contact Us</a></li>
            <!-- messages, logout right-aligned -->
            <li class="nav-item ms-auto"><a class="nav-link" href="../messages/view_messages.php">Messages</a></li>
            <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <br><br>
    <h1>Add New Organisation</h1>

    <br><br>
    <button onclick="history.back();" class="btn btn-secondary">Back </button><br><br>

    <form method="post" class="bg-body-tertiary p-4 rounded">
        <div class="mb-3">
            <label for="org_name" class="form-label">Organisation Name:</label>
            <input type="text" id="org_name" name="org_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact_name" class="form-label">Contact Name:</label>
            <input type="text" id="contact_name" name="contact_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact_email" class="form-label">Contact Email:</label>
            <input type="email" id="contact_email" name="contact_email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact_phone" class="form-label">Contact Phone:</label>
            <input type="tel" id="contact_phone" name="contact_phone" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Add</button>
    </form>

    </body>
    <br><br>
    <footer class="text-center mt-5 pt-3 border-top">
        <ul class="list-inline">
            <li class="list-inline"> Community Link</li>
            <li class="list-inline">© Copyright 2025</li>
            <li class="list-inline"><a href="../contact_us.php">Contact Us</a></li>
            <li class="list-inline">Powered by: Spa M., Scott W.</li>
        </ul>
    </footer>
    </html>
<?php endif; ?>