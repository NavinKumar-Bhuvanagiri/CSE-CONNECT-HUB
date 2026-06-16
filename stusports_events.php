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

// Fetch events from the sports_events table
$sql = "SELECT * FROM sports_events ORDER BY event_time DESC";  
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Club - Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:#fce4ec;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .event-card {
            border-left: 5px solid #007bff;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .event-title {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        .event-time {
            font-size: 14px;
            color: #555;
        }
        .event-description {
            font-size: 16px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2 class="text-center mb-4">Sports Club - Upcoming Events</h2>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="event-card">
                    <div class="event-title"><?php echo htmlspecialchars($row['event_title']); ?></div>
                    <div class="event-time"><?php echo date("F j, Y, g:i A", strtotime($row['event_time'])); ?></div>
                    <div class="event-description"><?php echo nl2br(htmlspecialchars($row['event_description'])); ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No upcoming events.</p>
        <?php endif; ?>

    </div>

</body>
</html>

<?php
$conn->close();
?>
