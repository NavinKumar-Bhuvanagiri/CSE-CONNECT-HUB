<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin"; 
$dbname = "clubs"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch cultural events from the database
$sql = "SELECT event_title, event_description, event_time FROM cultural_events ORDER BY event_time DESC";
$result = $conn->query($sql);
$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cultural Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .event {
            padding: 15px;
            margin-bottom: 10px;
            border-left: 5px solid #dc3545;
            background: #fff3f3;
            border-radius: 5px;
        }
        .event-title {
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
        }
        .event-time {
            font-size: 14px;
            color: #6c757d;
        }
        .event-description {
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center text-danger">Cultural Events</h2>

    <?php if (!empty($events)) { ?>
        <?php foreach ($events as $event) { ?>
            <div class="event">
                <div class="event-title"><?= htmlspecialchars($event['event_title']) ?></div>
                <div class="event-time"><?= date("F j, Y, g:i A", strtotime($event['event_time'])) ?></div>
                <div class="event-description"><?= htmlspecialchars($event['event_description']) ?></div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p class="text-center text-muted">No cultural events available.</p>
    <?php } ?>
</div>

</body>
</html>
