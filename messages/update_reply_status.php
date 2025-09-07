<?php
global $dbh;
require_once("../authentication.php");

// Only allow admins
if ($_SESSION['role'] !== 'admin') {
    // Redirect back to index page
    header("Location: ../index.php");
    exit;
}

// Test if message_id has been provided. If not, take user back to the listing page
if (empty($_GET['message_id'])) {
    header('Location: view_messages.php');
}

// If the user has completed the form:
if ($_SERVER['REQUEST_METHOD'] == 'POST'):
    // Update the record based on the form received
    $query = "UPDATE `messages` SET 
                  `replied` = :replied
                  WHERE `message_id` = :message_id";
    $stmt = $dbh->prepare($query);

    $dbh->beginTransaction();

    try {
        // Execute the query
        $stmt->execute([
            'replied' => $_POST['replied'],
            'message_id' => $_GET['message_id']
        ]);

        $dbh->commit();
        // Redirect back to message listing
        header('Location: view_messages.php');
        exit;
    } catch (PDOException $e) {
        $dbh->rollBack();
        displayPDOError($e);
    }

else:
    // Otherwise read the record from database with ID and prefill the form
    $stmt = $dbh->prepare("SELECT * FROM `messages` WHERE `message_id` = :message_id");
    $stmt->execute(['message_id' => $_GET['message_id']]);

    if ($stmt->rowCount() == 1 && $row = $stmt->fetchObject()): ?>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
            <title>Update Status</title>
            <style>
                table {
                    border-collapse: collapse;
                    width: 100%;
                }
                th, td {
                    border: 1px solid #dee2e6;
                    padding: 0.5rem;
                }
                th {
                    background-color: #f8f9fa;
                }
            </style>
        </head>
        <body class="container my-4">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
        <h5 class="mb-4">Community Link</h5>

        <nav class="navbar bg-body-tertiary">
            <ul class="nav nav-pills w-100">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../events/events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="../volunteers/volunteers.php">Volunteers</a></li>
                <li class="nav-item"><a class="nav-link" href="../organisations/organisations.php">Organisations</a></li>
                <li class="nav-item"><a class="nav-link" href="../users/users.php">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="../contact_us.php">Contact Us</a></li>
                <!-- messages, logout right-aligned -->
                <li class="nav-item ms-auto"><a class="nav-link active" href="../messages/view_messages.php">Messages</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <br><br>
        <button onclick="history.back();" class="btn btn-secondary">Back </button>
        <br><br>

        <form method="post" class="mt-3">
            <div class="mb-3">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="Not replied" name="replied" value="Not replied"
                        <?= $row->replied=='Not replied'?'checked':'' ?>>
                    <label class="form-check-label" for="Not replied">Not Replied</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" id="replied" name="replied" value="Replied"
                        <?= $row->replied=='replied'?'checked':'' ?>>
                    <label class="form-check-label" for="replied">Replied</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>

        </body>
        <footer class="text-center mt-5 pt-3 border-top">
            <ul class="list-inline">
                <li class="list-inline"> Community Link</li>
                <li class="list-inline">© Copyright 2025</li>
                <li class="list-inline"><a href="../contact_us.php">Contact Us</a></li>
                <li class="list-inline">Powered by: Spa M., Scott W.</li>
            </ul>
        </footer>
        </html>
    <?php else:
        // If the record is not found, redirect back to organisations listing
        header('Location: view_messages.php');
        exit;
    endif;
endif; ?>