<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "navin"; // No password for XAMPP
$dbname = "clubs"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch events from the coding_events table
$sql = "SELECT event_title, event_description, event_time FROM coding_events ORDER BY event_time DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coding Events</title>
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
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .event {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            background: #f1f1f1;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .event:last-child {
            border-bottom: none;
        }
        .event-title {
            font-weight: bold;
            font-size: 18px;
        }
        .event-time {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Coding Events</h2>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='event'>";
            echo "<div class='event-title'>" . htmlspecialchars($row["event_title"]) . "</div>";
            echo "<div class='event-time'>📅 " . date("F j, Y, g:i A", strtotime($row["event_time"])) . "</div>";
            echo "<p>" . htmlspecialchars($row["event_description"]) . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p class='text-center'>No events available.</p>";
    }

    $conn->close();
    ?>
</div>

</body>
</html>
