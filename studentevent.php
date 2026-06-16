<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "events";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Events
$result = $conn->query("SELECT * FROM events_table ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: white;
            color: black;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
        }
        .event-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            background: #f9f9f9;
        }
        .event-title {
            color: #007bff;
            font-weight: bold;
            font-size: 20px;
        }
        .event-date {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center text-primary">Upcoming Events</h2>
    <p class="text-center">Stay updated with the latest college events. Participate and make the most of it!</p>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="event-card">
            <h5 class="event-title"> <?= $row['title']; ?> </h5>
            <p class="event-date"> Date: <?= $row['event_date']; ?> </p>
            <p> <?= $row['description']; ?> </p>
        </div>
    <?php } ?>

    <a href="index.php" class="btn btn-primary w-100 mt-3">Back to Home</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>