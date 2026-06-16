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

// Fetch Announcements
$result = $conn->query("SELECT * FROM announcements_table ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: white;
            color: black;
        }
        .container {
            max-width: 900px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .announcement-card {
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
        }
        .announcement-title {
            color: #007bff;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center text-primary">Latest Announcements</h2>
    <p class="text-center">Stay informed with the latest announcements from the college.</p>

    <div class="announcement-list">
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="announcement-card">
                <h5 class="announcement-title"> <?= $row['title']; ?> </h5>
                <p><?= $row['description']; ?></p>
                <p class="text-muted"><small>Posted on: <?= $row['created_at']; ?></small></p>
            </div>
        <?php } ?>
    </div>

    <a href="index.php" class="btn btn-primary w-100 mt-3">Back to Home</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
