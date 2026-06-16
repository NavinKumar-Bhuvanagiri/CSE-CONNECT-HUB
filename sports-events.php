<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin";
$dbname = "clubs";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add event functionality
if (isset($_POST['submit_event'])) {
    $event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
    $event_description = mysqli_real_escape_string($conn, $_POST['event_description']);
    $event_time = mysqli_real_escape_string($conn, $_POST['event_time']);

    // Check for duplicate event (same title and time)
    $check_event_sql = "SELECT * FROM sports_events WHERE event_title = '$event_title' AND event_time = '$event_time'";
    $check_result = $conn->query($check_event_sql);

    if ($check_result->num_rows == 0) {
        // Insert the event into the database if it doesn't exist
        $sql = "INSERT INTO sports_events (event_title, event_description, event_time) 
                VALUES ('$event_title', '$event_description', '$event_time')";

        if ($conn->query($sql) === TRUE) {
            // Redirect to the same page to prevent form resubmission on refresh
            header("Location: " . $_SERVER['PHP_SELF']);
            exit; // Stop further script execution after the redirect
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Event with the same title and time already exists.";
    }
}

// Delete event functionality
if (isset($_GET['delete_event'])) {
    $event_id = $_GET['delete_event'];

    $sql = "DELETE FROM sports_events WHERE id=$event_id";

    if ($conn->query($sql) === TRUE) {
        echo "Event deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Get all events
$sql = "SELECT * FROM sports_events ORDER BY event_time DESC";  // Order by event_time descending
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Sports Event Management</h2>

        <!-- Add Event -->
        <form method="POST">
            <div class="mb-3">
                <input type="text" class="form-control" name="event_title" placeholder="Event Title" required>
            </div>
            <div class="mb-3">
                <textarea class="form-control" name="event_description" placeholder="Event Description" required></textarea>
            </div>
            <div class="mb-3">
                <input type="datetime-local" class="form-control" name="event_time" required>
            </div>
            <button type="submit" name="submit_event" class="btn btn-primary">Add Event</button>
        </form>

        <h3 class="mt-4">Event List</h3>
        <ul class="list-group">
            <?php while($row = $result->fetch_assoc()): ?>
                <li class="list-group-item">
                    <strong><?= $row['event_title'] ?></strong><br>
                    <?= $row['event_description'] ?><br>
                    <small><?= $row['event_time'] ?></small>
                    <a href="?delete_event=<?= $row['id'] ?>" class="btn btn-danger btn-sm float-end">Delete</a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>
