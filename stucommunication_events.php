<?php
$servername = "localhost";
$username = "root";
$password = "navin";
$database = "clubs";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch communication events from the database
$sql = "SELECT * FROM communication_events ORDER BY event_time ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communication Club Events</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7d6e0;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        h2 {
            background: #ff4d6d;
            color: white;
            padding: 15px;
            border-radius: 10px 10px 0 0;
            margin: -20px -20px 20px -20px;
        }
        .event-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #fff;
            text-align: left;
        }
        .event-title {
            font-size: 18px;
            font-weight: bold;
            color: #ff4d6d;
        }
        .event-description {
            margin: 5px 0;
            color: #333;
        }
        .event-time {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Communication Club Events</h2>

    <?php 
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) { 
            echo "<div class='event-box'>";
            echo "<div class='event-title'>" . htmlspecialchars($row['event_title']) . "</div>";
            echo "<div class='event-description'>" . nl2br(htmlspecialchars($row['event_description'])) . "</div>";
            echo "<div class='event-time'><strong>Event Date & Time:</strong> " . $row['event_time'] . "</div>";
            echo "</div>";
        }
    } else {
        echo "<p>No events available.</p>";
    }
    ?>
</div>

</body>
</html>

<?php
$conn->close();
?>
